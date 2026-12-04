
<?php

class DashboardModel extends Model
{
    // Count all students
    public function countStudents(): int
    {
        $sql = "SELECT COUNT(*) FROM users WHERE role = 'student'";

        return (int) $this->db->query($sql)->fetchColumn();
    }

    // Count all instructors
    public function countInstructors(): int
    {
        $sql = "SELECT COUNT(*) FROM users WHERE role = 'instructor'";

        return (int) $this->db->query($sql)->fetchColumn();
    }

    // Count all courses
    public function countCourses(): int
    {
        $sql = "SELECT COUNT(*) FROM courses";

        return (int) $this->db->query($sql)->fetchColumn();
    }

    // Count today's attendance records
    public function countTodayAttendance(): int
    {
        $sql = "SELECT COUNT(*) FROM daily_attendance
                WHERE attendance_date = CURDATE()";

        return (int) $this->db->query($sql)->fetchColumn();
    }
}
