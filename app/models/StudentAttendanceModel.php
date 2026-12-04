
<?php

class StudentAttendanceModel extends Model
{
    // Get the student's enrolled class schedules
    public function getStudentSchedules(int $studentId): array
    {
        $sql = "SELECT
                    e.id AS enrollment_id,
                    cs.id AS schedule_id,
                    s.subject_code,
                    s.subject_name,
                    sec.section_name,
                    cs.day_of_week,
                    cs.start_time,
                    cs.end_time,
                    u.full_name AS instructor_name
                FROM enrollments e
                INNER JOIN class_schedules cs
                    ON cs.subject_id = e.subject_id
                    AND cs.section_id = e.section_id
                INNER JOIN subjects s ON s.id = cs.subject_id
                INNER JOIN sections sec ON sec.id = cs.section_id
                INNER JOIN users u ON u.id = cs.instructor_id
                WHERE e.student_id = :student_id
                ORDER BY
                    FIELD(
                        cs.day_of_week,
                        'Monday', 'Tuesday', 'Wednesday',
                        'Thursday', 'Friday', 'Saturday', 'Sunday'
                    ),
                    cs.start_time ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':student_id' => $studentId]);

        return $stmt->fetchAll();
    }

    // Get attendance history
    public function getAttendanceHistory(int $studentId): array
    {
        $sql = "SELECT
                    ca.id,
                    ca.attendance_date,
                    ca.time_in,
                    ca.time_out,
                    ca.status,
                    s.subject_code,
                    s.subject_name,
                    cs.start_time,
                    cs.end_time
                FROM class_attendance ca
                INNER JOIN class_schedules cs
                    ON cs.id = ca.schedule_id
                INNER JOIN subjects s
                    ON s.id = cs.subject_id
                WHERE ca.student_id = :student_id
                ORDER BY ca.attendance_date DESC, ca.time_in DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':student_id' => $studentId]);

        return $stmt->fetchAll();
    }

    // Get today's attendance for a specific class
    public function getTodayAttendance(
        int $studentId,
        int $scheduleId
    ): ?array {
        $sql = "SELECT *
                FROM class_attendance
                WHERE student_id = :student_id
                AND schedule_id = :schedule_id
                AND attendance_date = :attendance_date
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':student_id' => $studentId,
            ':schedule_id' => $scheduleId,
            ':attendance_date' => date('Y-m-d')
        ]);

        $attendance = $stmt->fetch();

        return $attendance ?: null;
    }

    // Verify that the student is enrolled in this scheduled class
    private function getEnrolledSchedule(
        int $studentId,
        int $scheduleId
    ): ?array {
        $sql = "SELECT
                    cs.id,
                    cs.day_of_week,
                    cs.start_time
                FROM enrollments e
                INNER JOIN class_schedules cs
                    ON cs.subject_id = e.subject_id
                    AND cs.section_id = e.section_id
                WHERE e.student_id = :student_id
                AND cs.id = :schedule_id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':student_id' => $studentId,
            ':schedule_id' => $scheduleId
        ]);

        $schedule = $stmt->fetch();

        return $schedule ?: null;
    }

    // Record student Time In
    public function timeIn(
        int $studentId,
        int $scheduleId
    ): bool|string {
        $schedule = $this->getEnrolledSchedule(
            $studentId,
            $scheduleId
        );

        if (!$schedule) {
            return 'You are not enrolled in this class.';
        }

        $now = new DateTimeImmutable('now');
        $today = $now->format('Y-m-d');
        $currentDateTime = $now->format('Y-m-d H:i:s');

        if ($schedule['day_of_week'] !== $now->format('l')) {
            return 'This class is not scheduled for today.';
        }

        $existing = $this->getTodayAttendance(
            $studentId,
            $scheduleId
        );

        if ($existing) {
            return 'You have already recorded your attendance for this class today.';
        }

        $classStart = new DateTimeImmutable(
            $today . ' ' . $schedule['start_time']
        );

        // Students have a 15-minute grace period
        $lateThreshold = $classStart->modify('+15 minutes');

        $status = $now > $lateThreshold ? 'Late' : 'Present';

        try {
            $sql = "INSERT INTO class_attendance
                    (
                        student_id,
                        schedule_id,
                        attendance_date,
                        time_in,
                        status
                    )
                    VALUES
                    (
                        :student_id,
                        :schedule_id,
                        :attendance_date,
                        STR_TO_DATE(:time_in, '%Y-%m-%d %H:%i:%s'),
                        :status
                    )";

            $stmt = $this->db->prepare($sql);

            return $stmt->execute([
                ':student_id' => $studentId,
                ':schedule_id' => $scheduleId,
                ':attendance_date' => $today,
                ':time_in' => $currentDateTime,
                ':status' => $status
            ]);

        } catch (PDOException $e) {
            return 'Unable to record Time In. Please try again.';
        }
    }

    // Record student Time Out
    public function timeOut(
        int $studentId,
        int $scheduleId
    ): bool|string {
        $schedule = $this->getEnrolledSchedule(
            $studentId,
            $scheduleId
        );

        if (!$schedule) {
            return 'You are not enrolled in this class.';
        }

        $attendance = $this->getTodayAttendance(
            $studentId,
            $scheduleId
        );

        if (!$attendance || empty($attendance['time_in'])) {
            return 'You must record Time In before recording Time Out.';
        }

        if (!empty($attendance['time_out'])) {
            return 'You have already recorded Time Out for this class.';
        }

        $sql = "UPDATE class_attendance
                SET time_out = :time_out
                WHERE student_id = :student_id
                AND schedule_id = :schedule_id
                AND attendance_date = :attendance_date
                AND time_in IS NOT NULL
                AND time_out IS NULL";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':time_out' => date('Y-m-d H:i:s'),
            ':student_id' => $studentId,
            ':schedule_id' => $scheduleId,
            ':attendance_date' => date('Y-m-d')
        ]);

        return $stmt->rowCount() === 1
            ? true
            : 'Unable to record Time Out. Please try again.';
    }
}
