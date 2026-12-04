
<?php

class InstructorAttendanceModel extends Model
{
    // Get all class schedules assigned to an instructor
    public function getInstructorSchedules(int $instructorId): array
    {
        $sql = "SELECT
                    cs.id AS schedule_id,
                    s.subject_code,
                    s.subject_name,
                    sec.section_name,
                    cs.day_of_week,
                    cs.start_time,
                    cs.end_time
                FROM class_schedules cs
                INNER JOIN subjects s ON cs.subject_id = s.id
                INNER JOIN sections sec ON cs.section_id = sec.id
                WHERE cs.instructor_id = :instructor_id
                ORDER BY
                    FIELD(
                        cs.day_of_week,
                        'Monday', 'Tuesday', 'Wednesday',
                        'Thursday', 'Friday', 'Saturday', 'Sunday'
                    ),
                    cs.start_time ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':instructor_id' => $instructorId
        ]);

        return $stmt->fetchAll();
    }

    // Get enrolled students and their attendance
    public function getClassStudents(
        int $scheduleId,
        int $instructorId,
        string $date
    ): array {
        $sql = "SELECT
                    u.id AS student_id,
                    u.full_name,
                    u.email,
                    e.section_id,
                    ca.id AS attendance_id,
                    ca.attendance_date,
                    ca.time_in,
                    ca.time_out,
                    ca.status
                FROM class_schedules cs
                INNER JOIN enrollments e
                    ON e.subject_id = cs.subject_id
                    AND e.section_id = cs.section_id
                INNER JOIN users u ON u.id = e.student_id
                LEFT JOIN class_attendance ca
                    ON ca.student_id = u.id
                    AND ca.schedule_id = cs.id
                    AND ca.attendance_date = :attendance_date
                WHERE cs.id = :schedule_id
                AND cs.instructor_id = :instructor_id
                AND u.role = 'student'
                AND u.account_status = 'Active'
                ORDER BY u.full_name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':attendance_date' => $date,
            ':schedule_id' => $scheduleId,
            ':instructor_id' => $instructorId
        ]);

        return $stmt->fetchAll();
    }

    // Get attendance history for an instructor's class
    public function getClassAttendanceHistory(
        int $scheduleId,
        int $instructorId
    ): array {
        $sql = "SELECT
                    u.full_name,
                    ca.attendance_date,
                    ca.time_in,
                    ca.time_out,
                    ca.status
                FROM class_attendance ca
                INNER JOIN users u ON ca.student_id = u.id
                INNER JOIN class_schedules cs
                    ON ca.schedule_id = cs.id
                WHERE cs.id = :schedule_id
                AND cs.instructor_id = :instructor_id
                ORDER BY
                    ca.attendance_date DESC,
                    u.full_name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':schedule_id' => $scheduleId,
            ':instructor_id' => $instructorId
        ]);

        return $stmt->fetchAll();
    }

    // Automatically finalize attendance after class ends
    public function markAbsentStudents(
        int $scheduleId,
        int $instructorId,
        string $date
    ): bool {
        // Verify that this schedule belongs to the instructor
        $checkSql = "SELECT end_time, day_of_week
                     FROM class_schedules
                     WHERE id = :schedule_id
                     AND instructor_id = :instructor_id
                     LIMIT 1";

        $check = $this->db->prepare($checkSql);
        $check->execute([
            ':schedule_id' => $scheduleId,
            ':instructor_id' => $instructorId
        ]);

        $schedule = $check->fetch();

        if (!$schedule) {
            return false;
        }

        // Only process dates matching the scheduled class day
        $dateObject = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $date
        );

        if (
            !$dateObject ||
            $dateObject->format('Y-m-d') !== $date ||
            $dateObject->format('l') !== $schedule['day_of_week']
        ) {
            return false;
        }

        // Do not finalize attendance before class ends
        $classEnd = new DateTimeImmutable(
            $date . ' ' . $schedule['end_time']
        );

        $now = new DateTimeImmutable('now');

        if ($now < $classEnd) {
            return false;
        }

        // Insert Absent records for students without Time In
        $sql = "INSERT IGNORE INTO class_attendance
                    (
                        student_id,
                        schedule_id,
                        attendance_date,
                        status
                    )
                SELECT
                    e.student_id,
                    cs.id,
                    :attendance_date,
                    'Absent'
                FROM class_schedules cs
                INNER JOIN enrollments e
                    ON e.subject_id = cs.subject_id
                    AND e.section_id = cs.section_id
                INNER JOIN users u ON u.id = e.student_id
                WHERE cs.id = :schedule_id
                AND cs.instructor_id = :instructor_id
                AND u.role = 'student'
                AND u.account_status = 'Active'
                AND NOT EXISTS (
                    SELECT 1
                    FROM class_attendance ca
                    WHERE ca.student_id = e.student_id
                    AND ca.schedule_id = cs.id
                    AND ca.attendance_date = :check_date
                )";

        $stmt = $this->db->prepare($sql);

        $result = $stmt->execute([
            ':attendance_date' => $date,
            ':schedule_id' => $scheduleId,
            ':instructor_id' => $instructorId,
            ':check_date' => $date
        ]);

        if (!$result) {
            return false;
        }

        // Mark students Incomplete if they timed in but did not time out
        $incompleteSql = "UPDATE class_attendance
                          SET status = 'Incomplete'
                          WHERE schedule_id = :schedule_id
                          AND attendance_date = :attendance_date
                          AND time_in IS NOT NULL
                          AND time_out IS NULL
                          AND status IN ('Present', 'Late')";

        $incompleteStmt = $this->db->prepare($incompleteSql);

        return $incompleteStmt->execute([
            ':schedule_id' => $scheduleId,
            ':attendance_date' => $date
        ]);
    }
}
