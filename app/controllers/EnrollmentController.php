
<?php

class EnrollmentController extends Controller
{
    // Only administrators can manage enrollments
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

    // Display enrollments
    public function index(): void
    {
        $this->requireAdmin();

        $enrollmentModel = $this->model('EnrollmentModel');

        $search = trim($_GET['search'] ?? '');

        $enrollments = $enrollmentModel->getAllEnrollments($search);

        $this->view('enrollments/index', [
            'title' => 'Student Enrollment Management | AttendEase',
            'enrollments' => $enrollments,
            'search' => $search
        ]);
    }

    // Show enrollment form
    public function create(): void
    {
        $this->requireAdmin();

        $enrollmentModel = $this->model('EnrollmentModel');

        $this->view('enrollments/create', [
            'title' => 'Enroll Student | AttendEase',
            'students' => $enrollmentModel->getAllStudents(),
            'subjects' => $enrollmentModel->getAllSubjects(),
            'sections' => $enrollmentModel->getAllSections(),
            'error' => ''
        ]);
    }

    // Save enrollment
    public function store(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('405 - Method Not Allowed.');
        }

        $enrollmentModel = $this->model('EnrollmentModel');

        $result = $enrollmentModel->createEnrollment($_POST);

        if ($result === true) {
            $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
            header('Location: ' . $basePath . '/enrollment');
            exit;
        }

        $this->view('enrollments/create', [
            'title' => 'Enroll Student | AttendEase',
            'students' => $enrollmentModel->getAllStudents(),
            'subjects' => $enrollmentModel->getAllSubjects(),
            'sections' => $enrollmentModel->getAllSections(),
            'error' => $result
        ]);
    }
}
