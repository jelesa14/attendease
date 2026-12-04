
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
            'search' => $search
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
            'error' => ''
        ]);
    }

    // Save new section
    public function store(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('405 - Method Not Allowed.');
        }

        $sectionModel = $this->model('SectionModel');

        $result = $sectionModel->createSection($_POST);

        if ($result === true) {
            $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

            header('Location: ' . $basePath . '/section');
            exit;
        }

        $courses = $sectionModel->getAllCourses();

        $this->view('sections/create', [
            'title' => 'Add Section | AttendEase',
            'courses' => $courses,
            'error' => $result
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
            'error' => ''
        ]);
    }

    // Update section
    public function update(int $id): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('405 - Method Not Allowed.');
        }

        $sectionModel = $this->model('SectionModel');

        $section = $sectionModel->getSectionById($id);

        if (!$section) {
            http_response_code(404);
            exit('404 - Section not found.');
        }

        $result = $sectionModel->updateSection($id, $_POST);

        if ($result === true) {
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
            'error' => $result
        ]);
    }
}
