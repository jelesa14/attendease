
<?php

class InstructorController extends Controller
{
    // Only administrators can access instructor management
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

    // Require POST request and validate CSRF token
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

    // Display all instructors
    public function index(): void
    {
        $this->requireAdmin();

        $search = trim($_GET['search'] ?? '');

        $instructorModel = $this->model('InstructorModel');

        $instructors = $instructorModel->getAllInstructors($search);

        $this->view('instructors/index', [
            'title' => 'Instructor Management | AttendEase',
            'instructors' => $instructors,
            'search' => $search,
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    // Show instructor registration form
    public function create(): void
    {
        $this->requireAdmin();

        $this->view('instructors/create', [
            'title' => 'Add Instructor | AttendEase',
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    // Save a new instructor
    public function store(): void
    {
        $this->requireAdmin();
        $this->requireValidPost();

        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

        $instructorModel = $this->model('InstructorModel');

        $result = $instructorModel->createInstructor($_POST);

        if ($result === true) {
            $_SESSION['instructor_message'] = 'Instructor registered successfully.';
        } else {
            $_SESSION['instructor_error'] = $result;
        }

        header('Location: ' . $basePath . '/instructor');
        exit;
    }

    // Show instructor edit form
    public function edit($id = null): void
    {
        $this->requireAdmin();

        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

        if (!is_numeric($id) || (int) $id < 1) {
            header('Location: ' . $basePath . '/instructor');
            exit;
        }

        $instructorModel = $this->model('InstructorModel');

        $instructor = $instructorModel->getInstructorById((int) $id);

        if (!$instructor) {
            header('Location: ' . $basePath . '/instructor');
            exit;
        }

        $this->view('instructors/edit', [
            'title' => 'Edit Instructor | AttendEase',
            'instructor' => $instructor,
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    // Update instructor information
    public function update($id = null): void
    {
        $this->requireAdmin();
        $this->requireValidPost();

        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

        if (!is_numeric($id) || (int) $id < 1) {
            header('Location: ' . $basePath . '/instructor');
            exit;
        }

        $instructorModel = $this->model('InstructorModel');

        $result = $instructorModel->updateInstructor((int) $id, $_POST);

        if ($result === true) {
            $_SESSION['instructor_message'] = 'Instructor information updated successfully.';
        } else {
            $_SESSION['instructor_error'] = $result;
        }

        header('Location: ' . $basePath . '/instructor');
        exit;
    }

    // Activate or deactivate an instructor
    public function changeStatus($id = null): void
    {
        $this->requireAdmin();
        $this->requireValidPost();

        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

        if (!is_numeric($id) || (int) $id < 1) {
            header('Location: ' . $basePath . '/instructor');
            exit;
        }

        $status = $_POST['account_status'] ?? '';

        if (!in_array($status, ['Active', 'Inactive'], true)) {
            $_SESSION['instructor_error'] = 'Invalid account status.';
            header('Location: ' . $basePath . '/instructor');
            exit;
        }

        $instructorModel = $this->model('InstructorModel');

        $result = $instructorModel->updateInstructorStatus(
            (int) $id,
            $status
        );

        $_SESSION['instructor_message'] = $result
            ? 'Instructor account status updated successfully.'
            : 'Unable to update instructor account status.';

        header('Location: ' . $basePath . '/instructor');
        exit;
    }

    // Delete an instructor account
    public function delete($id = null): void
    {
        $this->requireAdmin();
        $this->requireValidPost();

        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

        if (!is_numeric($id) || (int) $id < 1) {
            $_SESSION['instructor_error'] = 'Invalid instructor ID.';
            header('Location: ' . $basePath . '/instructor');
            exit;
        }

        $instructorModel = $this->model('InstructorModel');

        $result = $instructorModel->deleteInstructor((int) $id);

        if ($result === true) {
            $_SESSION['instructor_message'] = 'Instructor deleted successfully.';
        } else {
            $_SESSION['instructor_error'] = $result;
        }

        header('Location: ' . $basePath . '/instructor');
        exit;
    }
}
