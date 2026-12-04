
<?php

class InstructorAttendanceController extends Controller
{
    private function requireInstructor(): void
    {
        if (
            !isset($_SESSION['user_id']) ||
            ($_SESSION['role'] ?? '') !== 'instructor'
        ) {
            $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
            header('Location: ' . $basePath . '/auth/login');
            exit;
        }
    }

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

    // Display attendance page without changing records
    public function index(): void
    {
        $this->requireInstructor();

        $instructorId = (int) $_SESSION['user_id'];

        $attendanceModel = $this->model('InstructorAttendanceModel');

        $schedules = $attendanceModel->getInstructorSchedules(
            $instructorId
        );

        $selectedScheduleId = (int) (
            $_GET['schedule_id'] ?? 0
        );

        $selectedDate = $_GET['date'] ?? date('Y-m-d');

        $dateObject = DateTime::createFromFormat(
            'Y-m-d',
            $selectedDate
        );

        if (
            !$dateObject ||
            $dateObject->format('Y-m-d') !== $selectedDate
        ) {
            $selectedDate = date('Y-m-d');
        }

        $selectedSchedule = null;

        foreach ($schedules as $schedule) {
            if (
                (int) $schedule['schedule_id'] === $selectedScheduleId
            ) {
                $selectedSchedule = $schedule;
                break;
            }
        }

        $students = [];
        $history = [];

        if ($selectedSchedule) {
            $students = $attendanceModel->getClassStudents(
                $selectedScheduleId,
                $instructorId,
                $selectedDate
            );

            $history = $attendanceModel->getClassAttendanceHistory(
                $selectedScheduleId,
                $instructorId
            );
        }

        $this->view('instructor_attendance/index', [
            'title' => 'Class Attendance | AttendEase',
            'schedules' => $schedules,
            'selectedSchedule' => $selectedSchedule,
            'selectedScheduleId' => $selectedScheduleId,
            'selectedDate' => $selectedDate,
            'students' => $students,
            'history' => $history,
            'csrfToken' => $this->generateCsrfToken(),
            'message' => $_SESSION['instructor_attendance_message'] ?? '',
            'messageType' => $_SESSION['instructor_attendance_message_type'] ?? 'info'
        ]);

        unset(
            $_SESSION['instructor_attendance_message'],
            $_SESSION['instructor_attendance_message_type']
        );
    }

    // Process attendance through a protected POST request
    public function finalize(): void
    {
        $this->requireInstructor();
        $this->requireValidPost();

        $instructorId = (int) $_SESSION['user_id'];

        $scheduleId = (int) ($_POST['schedule_id'] ?? 0);
        $selectedDate = $_POST['date'] ?? '';

        $dateObject = DateTime::createFromFormat(
            'Y-m-d',
            $selectedDate
        );

        if (
            !is_string($selectedDate) ||
            !$dateObject ||
            $dateObject->format('Y-m-d') !== $selectedDate
        ) {
            http_response_code(400);
            exit('Invalid attendance date.');
        }

        $attendanceModel = $this->model('InstructorAttendanceModel');

        // Verify schedule ownership
        $schedules = $attendanceModel->getInstructorSchedules(
            $instructorId
        );

        $scheduleExists = false;

        foreach ($schedules as $schedule) {
            if ((int) $schedule['schedule_id'] === $scheduleId) {
                $scheduleExists = true;
                break;
            }
        }

        if (!$scheduleExists || $scheduleId <= 0) {
            http_response_code(403);
            exit('You are not authorized to update attendance for this class.');
        }

        // Process attendance
        $updated = $attendanceModel->markAbsentStudents(
            $scheduleId,
            $instructorId,
            $selectedDate
        );

        if ($updated) {
            $_SESSION['instructor_attendance_message'] =
                'Attendance has been updated successfully.';

            $_SESSION['instructor_attendance_message_type'] = 'success';
        } else {
            $_SESSION['instructor_attendance_message'] =
                'Attendance was not updated. Make sure the selected date matches the class schedule and the class has ended.';

            $_SESSION['instructor_attendance_message_type'] = 'warning';
        }

        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

        header(
            'Location: ' . $basePath . '/instructor-attendance?' .
            http_build_query([
                'schedule_id' => $scheduleId,
                'date' => $selectedDate
            ])
        );

        exit;
    }
}
