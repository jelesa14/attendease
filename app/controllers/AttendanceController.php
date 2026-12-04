
<?php

class AttendanceController extends Controller
{
    // Only administrators can access this page
    private function requireAdmin(): void
    {
        if (
            !isset($_SESSION['user_id']) ||
            ($_SESSION['role'] ?? '') !== 'admin'
        ) {
            $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

            header('Location: ' . $basePath . '/auth/login');
            exit;
        }
    }

    // Display attendance records
    public function index(): void
    {
        $this->requireAdmin();

        $attendanceModel = $this->model('AttendanceModel');

        // Choose attendance type
        $type = $_GET['type'] ?? 'class';

        if (!in_array($type, ['class', 'daily'], true)) {
            $type = 'class';
        }

        // Get search and filter values
        $search = trim($_GET['search'] ?? '');
        $date = trim($_GET['date'] ?? '');
        $status = trim($_GET['status'] ?? '');

        // Validate date
        if ($date !== '') {
            $dateObject = DateTime::createFromFormat('!Y-m-d', $date);

            if (
                !$dateObject ||
                $dateObject->format('Y-m-d') !== $date
            ) {
                $date = '';
            }
        }

        // Validate attendance status
        $allowedStatuses = $type === 'class'
            ? ['Present', 'Late', 'Absent', 'Incomplete']
            : ['Present', 'Late', 'Incomplete'];

        if (
            $status !== '' &&
            !in_array($status, $allowedStatuses, true)
        ) {
            $status = '';
        }

        // Load the selected attendance records
        if ($type === 'class') {
            $records = $attendanceModel->getClassAttendanceRecords(
                $search,
                $date,
                $status
            );
        } else {
            $records = $attendanceModel->getDailyAttendanceRecords(
                $search,
                $date,
                $status
            );
        }

        $this->view('attendance/index', [
            'title' => 'Attendance Monitoring | AttendEase',
            'type' => $type,
            'search' => $search,
            'date' => $date,
            'status' => $status,
            'records' => $records
        ]);
    }
}
