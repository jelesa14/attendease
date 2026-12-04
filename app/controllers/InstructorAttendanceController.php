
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

    public function index(): void
    {
        $this->requireInstructor();

        $instructorId = (int) $_SESSION['user_id'];

        $attendanceModel = $this->model(
            'InstructorAttendanceModel'
        );

        $schedules = $attendanceModel->getInstructorSchedules(
            $instructorId
        );

        $selectedScheduleId = (int) (
            $_GET['schedule_id'] ?? 0
        );

        $selectedDate = $_GET['date'] ?? date('Y-m-d');

        // Validate the selected date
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
                (int) $schedule['schedule_id'] ===
                $selectedScheduleId
            ) {
                $selectedSchedule = $schedule;
                break;
            }
        }

        $students = [];
        $history = [];

       if ($selectedSchedule) {

    // Automatically mark absent students after class ends
    $attendanceModel->markAbsentStudents(
        $selectedScheduleId,
        $instructorId,
        $selectedDate
    );

    // Get updated student attendance
    $students = $attendanceModel->getClassStudents(
        $selectedScheduleId,
        $instructorId,
        $selectedDate
    );

    // Get updated attendance history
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
            'history' => $history
        ]);
    }
}
