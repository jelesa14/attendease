
<?php

class SectionController extends Controller
{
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

    // Display all sections
    public function index(): void
    {
        $this->requireAdmin();

        $sectionModel = $this->model('SectionModel');

        $search = trim($_GET['search'] ?? '');

        $sections = $sectionModel->getAllSections($search);

        $this->view('sections/index', [
            'title' => 'Section Management | AttendEase',
            'sections' => $sections,
            'search' => $search,
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    // Show create section form
    public function create(): void
    {
        $this->requireAdmin();

        $sectionModel = $this->model('SectionModel');

        $courses = $sectionModel->getAllCourses();

        $this->view('sections/create', [
            'title' => 'Add Section | AttendEase',
            'courses' => $courses,
            'error' => '',
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    // Save new section
    public function store(): void
    {
        $this->requireAdmin();
        $this->requireValidPost();

        $sectionModel = $this->model('SectionModel');

        $result = $sectionModel->createSection($_POST);

        if ($result === true) {
            $_SESSION['section_message'] = 'Section added successfully!';

            $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

            header('Location: ' . $basePath . '/section');
            exit;
        }

        $courses = $sectionModel->getAllCourses();

        $this->view('sections/create', [
            'title' => 'Add Section | AttendEase',
            'courses' => $courses,
            'error' => $result,
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    // Show edit section form
    public function edit(int $id): void
    {
        $this->requireAdmin();

        $sectionModel = $this->model('SectionModel');

        $section = $sectionModel->getSectionById($id);

        if (!$section) {
            http_response_code(404);
            exit('404 - Section not found.');
        }

        $courses = $sectionModel->getAllCourses();

        $this->view('sections/edit', [
            'title' => 'Edit Section | AttendEase',
            'section' => $section,
            'courses' => $courses,
            'error' => '',
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    // Update section
    public function update(int $id): void
    {
        $this->requireAdmin();
        $this->requireValidPost();

        $sectionModel = $this->model('SectionModel');

        $section = $sectionModel->getSectionById($id);

        if (!$section) {
            http_response_code(404);
            exit('404 - Section not found.');
        }

        $result = $sectionModel->updateSection($id, $_POST);

        if ($result === true) {
            $_SESSION['section_message'] = 'Section updated successfully!';

            $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

            header('Location: ' . $basePath . '/section');
            exit;
        }

        $courses = $sectionModel->getAllCourses();

        $section['section_name'] = trim($_POST['section_name'] ?? '');
        $section['course_id'] = (int)($_POST['course_id'] ?? 0);

        $this->view('sections/edit', [
            'title' => 'Edit Section | AttendEase',
            'section' => $section,
            'courses' => $courses,
            'error' => $result,
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    // Safely delete section
    public function delete(int $id): void
    {
        $this->requireAdmin();
        $this->requireValidPost();

        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

        if ($id <= 0) {
            $_SESSION['section_error'] = 'Invalid section ID.';
            header('Location: ' . $basePath . '/section');
            exit;
        }

        $sectionModel = $this->model('SectionModel');

        $result = $sectionModel->deleteSection($id);

        if ($result === true) {
            $_SESSION['section_message'] = 'Section deleted successfully!';
        } else {
            $_SESSION['section_error'] = $result;
        }

        header('Location: ' . $basePath . '/section');
        exit;
    }
}
