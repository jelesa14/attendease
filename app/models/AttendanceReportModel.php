
<?php

class AttendanceReportModel extends Model
{
    // Get attendance totals by status
    public function getAttendanceSummary(
        string $startDate = '',
        string $endDate = ''
    ): array {
        $sql = "SELECT
                    COUNT(*) AS total_records,
                    SUM(status = 'Present') AS total_present,
                    SUM(status = 'Late') AS total_late,
                    SUM(status = 'Absent') AS total_absent,
                    SUM(status = 'Incomplete') AS total_incomplete
                FROM class_attendance
                WHERE 1 = 1";

        $params = [];

        if ($startDate !== '') {
            $sql .= " AND attendance_date >= :start_date";
            $params[':start_date'] = $startDate;
        }

        if ($endDate !== '') {
            $sql .= " AND attendance_date <= :end_date";
            $params[':end_date'] = $endDate;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        $result = $stmt->fetch();

        return $result ?: [
            'total_records' => 0,
            'total_present' => 0,
            'total_late' => 0,
            'total_absent' => 0,
            'total_incomplete' => 0
        ];
    }

    // Get attendance summary per subject and section
    public function getSubjectAttendanceSummary(
        string $startDate = '',
        string $endDate = ''
    ): array {
        $sql = "SELECT
                    s.subject_code,
                    s.subject_name,
                    sec.section_name,
                    COUNT(ca.id) AS total_records,
                    SUM(ca.status = 'Present') AS total_present,
                    SUM(ca.status = 'Late') AS total_late,
                    SUM(ca.status = 'Absent') AS total_absent,
                    SUM(ca.status = 'Incomplete') AS total_incomplete
                FROM class_attendance ca
                INNER JOIN class_schedules cs
                    ON ca.schedule_id = cs.id
                INNER JOIN subjects s
                    ON cs.subject_id = s.id
                INNER JOIN sections sec
                    ON cs.section_id = sec.id
                WHERE 1 = 1";

        $params = [];

        if ($startDate !== '') {
            $sql .= " AND ca.attendance_date >= :start_date";
            $params[':start_date'] = $startDate;
        }

        if ($endDate !== '') {
            $sql .= " AND ca.attendance_date <= :end_date";
            $params[':end_date'] = $endDate;
        }

        $sql .= " GROUP BY
                    s.id,
                    s.subject_code,
                    s.subject_name,
                    sec.id,
                    sec.section_name
                  ORDER BY s.subject_code, sec.section_name";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    // Get attendance records for the report
    public function getAttendanceDetails(
        string $startDate = '',
        string $endDate = ''
    ): array {
        $sql = "SELECT
                    u.full_name AS student_name,
                    u.email,
                    s.subject_code,
                    s.subject_name,
                    sec.section_name,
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
                WHERE 1 = 1";

        $params = [];

        if ($startDate !== '') {
            $sql .= " AND ca.attendance_date >= :start_date";
            $params[':start_date'] = $startDate;
        }

        if ($endDate !== '') {
            $sql .= " AND ca.attendance_date <= :end_date";
            $params[':end_date'] = $endDate;
        }

        $sql .= " ORDER BY
                    ca.attendance_date DESC,
                    u.full_name ASC
                  LIMIT 1000";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }
}
