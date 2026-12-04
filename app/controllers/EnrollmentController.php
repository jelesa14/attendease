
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

    // Require POST request and valid CSRF token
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

    // Redirect to enrollment list
    private function redirectToIndex(): void
    {
        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        header('Location: ' . $basePath . '/enrollment');
        exit;
    }

    // Display enrollments
    public function index(): void
    {
        $this->requireAdmin();

        $enrollmentModel = $this->model('EnrollmentModel');

        $search = trim($_GET['search'] ?? '');

        $enrollments = $enrollmentModel->getAllEnrollments($search);

        $message = $_SESSION['enrollment_message'] ?? '';
        $error = $_SESSION['enrollment_error'] ?? '';

        unset($_SESSION['enrollment_message'], $_SESSION['enrollment_error']);

        $this->view('enrollments/index', [
            'title' => 'Student Enrollment Management | AttendEase',
            'enrollments' => $enrollments,
            'search' => $search,
            'message' => $message,
            'error' => $error,
            'csrfToken' => $this->generateCsrfToken()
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
            'error' => '',
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    // Save enrollment
    public function store(): void
    {
        $this->requireAdmin();
        $this->requireValidPost();

        $enrollmentModel = $this->model('EnrollmentModel');

        $result = $enrollmentModel->createEnrollment($_POST);

        if ($result === true) {
            $_SESSION['enrollment_message'] = 'Student enrolled successfully!';
            $this->redirectToIndex();
        }

        $this->view('enrollments/create', [
            'title' => 'Enroll Student | AttendEase',
            'students' => $enrollmentModel->getAllStudents(),
            'subjects' => $enrollmentModel->getAllSubjects(),
            'sections' => $enrollmentModel->getAllSections(),
            'error' => $result,
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    // Show edit enrollment form
    public function edit(int $id): void
    {
        $this->requireAdmin();

        if ($id <= 0) {
            $_SESSION['enrollment_error'] = 'Invalid enrollment ID.';
            $this->redirectToIndex();
        }

        $enrollmentModel = $this->model('EnrollmentModel');

        $enrollment = $enrollmentModel->getEnrollmentById($id);

        if (!$enrollment) {
            $_SESSION['enrollment_error'] = 'Enrollment not found.';
            $this->redirectToIndex();
        }

        $this->view('enrollments/edit', [
            'title' => 'Edit Enrollment | AttendEase',
            'enrollment' => $enrollment,
            'students' => $enrollmentModel->getAllStudents(),
            'subjects' => $enrollmentModel->getAllSubjects(),
            'sections' => $enrollmentModel->getAllSections(),
            'error' => '',
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    // Update enrollment
    public function update(int $id): void
    {
        $this->requireAdmin();
        $this->requireValidPost();

        if ($id <= 0) {
            $_SESSION['enrollment_error'] = 'Invalid enrollment ID.';
            $this->redirectToIndex();
        }

        $enrollmentModel = $this->model('EnrollmentModel');

        $result = $enrollmentModel->updateEnrollment($id, $_POST);

        if ($result === true) {
            $_SESSION['enrollment_message'] = 'Enrollment updated successfully!';
            $this->redirectToIndex();
        }

        $enrollment = $enrollmentModel->getEnrollmentById($id);

        if (!$enrollment) {
            $_SESSION['enrollment_error'] = 'Enrollment not found.';
            $this->redirectToIndex();
        }

        $this->view('enrollments/edit', [
            'title' => 'Edit Enrollment | AttendEase',
            'enrollment' => $enrollment,
            'students' => $enrollmentModel->getAllStudents(),
            'subjects' => $enrollmentModel->getAllSubjects(),
            'sections' => $enrollmentModel->getAllSections(),
            'error' => $result,
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    // Delete enrollment
    public function delete(int $id): void
    {
        $this->requireAdmin();
        $this->requireValidPost();

        if ($id <= 0) {
            $_SESSION['enrollment_error'] = 'Invalid enrollment ID.';
            $this->redirectToIndex();
        }

        $enrollmentModel = $this->model('EnrollmentModel');

        $result = $enrollmentModel->deleteEnrollment($id);

        if ($result === true) {
            $_SESSION['enrollment_message'] = 'Enrollment deleted successfully!';
        } else {
            $_SESSION['enrollment_error'] = $result;
        }

        $this->redirectToIndex();
    }
}
