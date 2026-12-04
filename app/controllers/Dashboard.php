
<?php

class Dashboard extends Controller
{
    public function index(): void
    {
        // Check if the user is logged in
        if (!isset($_SESSION['user_id'])) {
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

            'totalStudents' => $dashboardModel->countStudents(),
            'totalInstructors' => $dashboardModel->countInstructors(),
            'totalCourses' => $dashboardModel->countCourses(),
            'todayAttendance' => $dashboardModel->countTodayAttendance()
        ];

        // Display dashboard
        $this->view('dashboard/index', $data);
    }
}
