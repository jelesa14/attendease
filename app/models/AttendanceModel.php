
<?php

class AttendanceModel extends Model
{
    // Get all class attendance records
    public function getClassAttendanceRecords(
        string $search = '',
        string $date = '',
        string $status = ''
    ): array {
        $sql = "SELECT
                    ca.id,
                    u.full_name AS student_name,
                    u.email AS student_email,
                    s.subject_code,
                    s.subject_name,
                    sec.section_name,
                    instructor.full_name AS instructor_name,
                    ca.attendance_date,
                    ca.time_in,
                    ca.time_out,
                    ca.status
                FROM class_attendance ca
                INNER JOIN users u
                    ON ca.student_id = u.id
                INNER JOIN class_schedules cs
                    ON ca.schedule_id = cs.id
                INNER JOIN subjects s
                    ON cs.subject_id = s.id
                INNER JOIN sections sec
                    ON cs.section_id = sec.id
                INNER JOIN users instructor
                    ON cs.instructor_id = instructor.id
                WHERE 1 = 1";

        $params = [];

        if ($search !== '') {
            $sql .= " AND (
                        u.full_name LIKE :search
                        OR u.email LIKE :search
                        OR s.subject_code LIKE :search
                        OR s.subject_name LIKE :search
                        OR sec.section_name LIKE :search
                        OR instructor.full_name LIKE :search
                    )";

            $params[':search'] = '%' . $search . '%';
        }

        if ($date !== '') {
            $sql .= " AND ca.attendance_date = :date";
            $params[':date'] = $date;
        }

        if ($status !== '') {
            $sql .= " AND ca.status = :status";
            $params[':status'] = $status;
        }

        $sql .= " ORDER BY
                    ca.attendance_date DESC,
                    ca.time_in DESC,
                    u.full_name ASC
                  LIMIT 500";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    // Get all daily attendance records
    public function getDailyAttendanceRecords(
        string $search = '',
        string $date = '',
        string $status = ''
    ): array {
        $sql = "SELECT
                    da.id,
                    u.full_name AS student_name,
                    u.email AS student_email,
                    da.attendance_date,
                    da.time_in,
                    da.time_out,
                    da.status
                FROM daily_attendance da
                INNER JOIN users u
                    ON da.student_id = u.id
                WHERE u.role = 'student'";

        $params = [];

        if ($search !== '') {
            $sql .= " AND (
                        u.full_name LIKE :search
                        OR u.email LIKE :search
                    )";

            $params[':search'] = '%' . $search . '%';
        }

        if ($date !== '') {
            $sql .= " AND da.attendance_date = :date";
            $params[':date'] = $date;
        }

        if ($status !== '') {
            $sql .= " AND da.status = :status";
            $params[':status'] = $status;
        }

        $sql .= " ORDER BY
                    da.attendance_date DESC,
                    da.time_in DESC,
                    u.full_name ASC
                  LIMIT 500";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }
}
