
<?php

class Dashboard extends Controller
{
    public function index(): void
    {
        // Only administrators can access the dashboard
        if (
            !isset($_SESSION['user_id']) ||
            ($_SESSION['role'] ?? '') !== 'admin'
        ) {
            $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

            header('Location: ' . $basePath . '/auth/login');
            exit;
        }

        // Load dashboard model
        $dashboardModel = $this->model('DashboardModel');

        // Get dashboard statistics
        $data = [
            'title' => 'AttendEase Dashboard',
            'full_name' => $_SESSION['full_name'],
            'role' => $_SESSION['role'],
            'csrfToken' => $this->generateCsrfToken(),

            'totalStudents' => $dashboardModel->countStudents(),
            'totalInstructors' => $dashboardModel->countInstructors(),
            'totalCourses' => $dashboardModel->countCourses(),
            'todayAttendance' => $dashboardModel->countTodayAttendance()
        ];

        // Display dashboard
        $this->view('dashboard/index', $data);
    }
}
