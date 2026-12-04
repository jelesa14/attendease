
<?php

class StudentController extends Controller
{
    // Check if admin is logged in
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

    // Check POST request and CSRF token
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

    // Display student list and search results
    public function index(): void
    {
        $this->requireAdmin();

        $search = trim($_GET['search'] ?? '');

        $studentModel = $this->model('StudentModel');

        $data = [
            'title' => 'Student Management | AttendEase',
            'students' => $studentModel->getAllStudents($search),
            'search' => $search,
            'message' => $_SESSION['student_message'] ?? '',
            'messageType' => $_SESSION['student_message_type'] ?? 'info',
            'csrfToken' => $this->generateCsrfToken()
        ];

        unset(
            $_SESSION['student_message'],
            $_SESSION['student_message_type']
        );

        $this->view('students/index', $data);
    }

    // Show add student form
    public function create(): void
    {
        $this->requireAdmin();

        $studentModel = $this->model('StudentModel');

        $data = [
            'title' => 'Add Student | AttendEase',
            'courses' => $studentModel->getAllCourses(),
            'sections' => $studentModel->getAllSections(),
            'csrfToken' => $this->generateCsrfToken()
        ];

        $this->view('students/create', $data);
    }

    // Save new student
    public function store(): void
    {
        $this->requireAdmin();
        $this->requireValidPost();

        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

        $studentModel = $this->model('StudentModel');

        $result = $studentModel->createStudent($_POST);

        if ($result === true) {
            $_SESSION['student_message'] = 'Student added successfully.';
            $_SESSION['student_message_type'] = 'success';

            header('Location: ' . $basePath . '/student');
            exit;
        }

        $_SESSION['student_message'] = $result;
        $_SESSION['student_message_type'] = 'danger';

        header('Location: ' . $basePath . '/student/create');
        exit;
    }

    // Show edit student form
    public function edit($id = null): void
    {
        $this->requireAdmin();

        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

        if (!is_numeric($id) || (int) $id < 1) {
            header('Location: ' . $basePath . '/student');
            exit;
        }

        $studentModel = $this->model('StudentModel');
        $student = $studentModel->getStudentById((int) $id);

        if (!$student) {
            $_SESSION['student_message'] = 'Student not found.';
            $_SESSION['student_message_type'] = 'danger';

            header('Location: ' . $basePath . '/student');
            exit;
        }

        $this->view('students/edit', [
            'title' => 'Edit Student | AttendEase',
            'student' => $student,
            'error' => $_SESSION['student_error'] ?? '',
            'csrfToken' => $this->generateCsrfToken()
        ]);

        unset($_SESSION['student_error']);
    }

    // Update student information
    public function update($id = null): void
    {
        $this->requireAdmin();
        $this->requireValidPost();

        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

        if (!is_numeric($id) || (int) $id < 1) {
            header('Location: ' . $basePath . '/student');
            exit;
        }

        $studentModel = $this->model('StudentModel');

        $result = $studentModel->updateStudent((int) $id, $_POST);

        if ($result === true) {
            $_SESSION['student_message'] = 'Student updated successfully.';
            $_SESSION['student_message_type'] = 'success';

            header('Location: ' . $basePath . '/student');
            exit;
        }

        $_SESSION['student_error'] = $result;

        header('Location: ' . $basePath . '/student/edit/' . (int) $id);
        exit;
    }

    // Activate or deactivate a student account
    public function changeStatus($id = null): void
    {
        $this->requireAdmin();
        $this->requireValidPost();

        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

        if (!is_numeric($id) || (int) $id < 1) {
            header('Location: ' . $basePath . '/student');
            exit;
        }

        $status = $_POST['account_status'] ?? '';

        if (!in_array($status, ['Active', 'Inactive'], true)) {
            $_SESSION['student_message'] = 'Invalid account status.';
            $_SESSION['student_message_type'] = 'danger';

            header('Location: ' . $basePath . '/student');
            exit;
        }

        $studentModel = $this->model('StudentModel');

        $result = $studentModel->updateStudentStatus(
            (int) $id,
            $status
        );

        $_SESSION['student_message'] = $result
            ? 'Student account status updated successfully.'
            : 'Unable to update student account status.';

        $_SESSION['student_message_type'] = $result
            ? 'success'
            : 'danger';

        header('Location: ' . $basePath . '/student');
        exit;
    }

    // Delete a student account
    public function delete($id = null): void
    {
        $this->requireAdmin();
        $this->requireValidPost();

        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

        if (!is_numeric($id) || (int) $id < 1) {
            $_SESSION['student_message'] = 'Invalid student ID.';
            $_SESSION['student_message_type'] = 'danger';

            header('Location: ' . $basePath . '/student');
            exit;
        }

        $studentModel = $this->model('StudentModel');

        $result = $studentModel->deleteStudent((int) $id);

        $_SESSION['student_message'] = $result === true
            ? 'Student deleted successfully.'
            : $result;

        $_SESSION['student_message_type'] = $result === true
            ? 'success'
            : 'danger';

        header('Location: ' . $basePath . '/student');
        exit;
    }
}
