
<?php

class StudentAttendanceController extends Controller
{
    private function requireStudent(): void
    {
        if (
            !isset($_SESSION['user_id']) ||
            ($_SESSION['role'] ?? '') !== 'student'
        ) {
            $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
            header('Location: ' . $basePath . '/auth/login');
            exit;
        }
    }

    // Validate POST request and CSRF token
    private function requireValidPost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('405 - Method Not Allowed.');
        }

        if (!$this->validateCsrfToken()) {
            http_response_code(403);
            exit('Invalid or expired form submission. Please go back and try again.');
        }
    }

    // Display student attendance page
    public function index(): void
    {
        $this->requireStudent();

        $studentId = (int) $_SESSION['user_id'];

        $attendanceModel = $this->model('StudentAttendanceModel');

        $schedules = $attendanceModel->getStudentSchedules($studentId);
        $history = $attendanceModel->getAttendanceHistory($studentId);

        $todayAttendance = [];

        foreach ($schedules as $schedule) {
            $todayAttendance[$schedule['schedule_id']] =
                $attendanceModel->getTodayAttendance(
                    $studentId,
                    (int) $schedule['schedule_id']
                );
        }

        $this->view('student_attendance/index', [
            'title' => 'My Attendance | AttendEase',
            'schedules' => $schedules,
            'history' => $history,
            'todayAttendance' => $todayAttendance,
            'csrfToken' => $this->generateCsrfToken(),
            'message' => $_SESSION['attendance_message'] ?? '',
            'messageType' => $_SESSION['attendance_message_type'] ?? 'info'
        ]);

        unset(
            $_SESSION['attendance_message'],
            $_SESSION['attendance_message_type']
        );
    }

    // Process Time In
    public function timeIn(): void
    {
        $this->requireStudent();
        $this->requireValidPost();

        $scheduleId = (int) ($_POST['schedule_id'] ?? 0);

        if ($scheduleId <= 0) {
            $this->setMessage('Invalid class schedule.', 'danger');
            $this->redirectToAttendance();
        }

        $attendanceModel = $this->model('StudentAttendanceModel');

        $result = $attendanceModel->timeIn(
            (int) $_SESSION['user_id'],
            $scheduleId
        );

        if ($result === true) {
            $this->setMessage('Time In recorded successfully!', 'success');
        } else {
            $this->setMessage($result, 'danger');
        }

        $this->redirectToAttendance();
    }

    // Process Time Out
    public function timeOut(): void
    {
        $this->requireStudent();
        $this->requireValidPost();

        $scheduleId = (int) ($_POST['schedule_id'] ?? 0);

        if ($scheduleId <= 0) {
            $this->setMessage('Invalid class schedule.', 'danger');
            $this->redirectToAttendance();
        }

        $attendanceModel = $this->model('StudentAttendanceModel');

        $result = $attendanceModel->timeOut(
            (int) $_SESSION['user_id'],
            $scheduleId
        );

        if ($result === true) {
            $this->setMessage('Time Out recorded successfully!', 'success');
        } else {
            $this->setMessage($result, 'danger');
        }

        $this->redirectToAttendance();
    }

    private function setMessage(string $message, string $type): void
    {
        $_SESSION['attendance_message'] = $message;
        $_SESSION['attendance_message_type'] = $type;
    }

    private function redirectToAttendance(): void
    {
        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

        header('Location: ' . $basePath . '/student-attendance');
        exit;
    }
}
