
<?php

class CourseController extends Controller
{
    // Only administrators can manage courses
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

    // Validate POST requests and CSRF tokens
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

    // Display all courses
    public function index(): void
    {
        $this->requireAdmin();

        $search = trim($_GET['search'] ?? '');

        $courseModel = $this->model('CourseModel');

        $courses = $courseModel->getAllCourses($search);

        $this->view('courses/index', [
            'title' => 'Course Management | AttendEase',
            'courses' => $courses,
            'search' => $search,
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    // Show course registration form
    public function create(): void
    {
        $this->requireAdmin();

        $this->view('courses/create', [
            'title' => 'Add Course | AttendEase',
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    // Save a new course
    public function store(): void
    {
        $this->requireAdmin();
        $this->requireValidPost();

        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

        $courseModel = $this->model('CourseModel');

        $result = $courseModel->createCourse($_POST);

        if ($result === true) {
            $_SESSION['course_message'] = 'Course registered successfully.';
        } else {
            $_SESSION['course_error'] = $result;
        }

        header('Location: ' . $basePath . '/course');
        exit;
    }

    // Show course edit form
    public function edit($id = null): void
    {
        $this->requireAdmin();

        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

        if (!is_numeric($id) || (int) $id < 1) {
            header('Location: ' . $basePath . '/course');
            exit;
        }

        $courseModel = $this->model('CourseModel');

        $course = $courseModel->getCourseById((int) $id);

        if (!$course) {
            header('Location: ' . $basePath . '/course');
            exit;
        }

        $this->view('courses/edit', [
            'title' => 'Edit Course | AttendEase',
            'course' => $course,
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    // Update course information
    public function update($id = null): void
    {
        $this->requireAdmin();
        $this->requireValidPost();

        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

        if (!is_numeric($id) || (int) $id < 1) {
            $_SESSION['course_error'] = 'Invalid course ID.';
            header('Location: ' . $basePath . '/course');
            exit;
        }

        $courseModel = $this->model('CourseModel');

        $result = $courseModel->updateCourse((int) $id, $_POST);

        if ($result === true) {
            $_SESSION['course_message'] = 'Course information updated successfully.';
        } else {
            $_SESSION['course_error'] = $result;
        }

        header('Location: ' . $basePath . '/course');
        exit;
    }

    // Safely delete a course
    public function delete($id = null): void
    {
        $this->requireAdmin();
        $this->requireValidPost();

        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

        if (!is_numeric($id) || (int) $id < 1) {
            $_SESSION['course_error'] = 'Invalid course ID.';
            header('Location: ' . $basePath . '/course');
            exit;
        }

        $courseModel = $this->model('CourseModel');

        $result = $courseModel->deleteCourse((int) $id);

        if ($result === true) {
            $_SESSION['course_message'] = 'Course deleted successfully.';
        } else {
            $_SESSION['course_error'] = $result;
        }

        header('Location: ' . $basePath . '/course');
        exit;
    }
}
