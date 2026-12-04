
<?php

class SubjectController extends Controller
{
    // Make sure only administrators can access this module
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

    // Display all subjects
    public function index(): void
    {
        $this->requireAdmin();

        $subjectModel = $this->model('SubjectModel');

        $search = trim($_GET['search'] ?? '');

        $subjects = $subjectModel->getAllSubjects($search);

        $this->view('subjects/index', [
            'title' => 'Subject Management | AttendEase',
            'subjects' => $subjects,
            'search' => $search
        ]);
    }

    // Show add subject form
    public function create(): void
    {
        $this->requireAdmin();

        $this->view('subjects/create', [
            'title' => 'Add Subject | AttendEase',
            'error' => ''
        ]);
    }

    // Save new subject
    public function store(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('405 - Method Not Allowed.');
        }

        $subjectModel = $this->model('SubjectModel');

        $result = $subjectModel->createSubject($_POST);

        if ($result === true) {
            $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
            header('Location: ' . $basePath . '/subject');
            exit;
        }

        $this->view('subjects/create', [
            'title' => 'Add Subject | AttendEase',
            'error' => $result
        ]);
    }

    // Show edit subject form
    public function edit(int $id): void
    {
        $this->requireAdmin();

        $subjectModel = $this->model('SubjectModel');

        $subject = $subjectModel->getSubjectById($id);

        if (!$subject) {
            http_response_code(404);
            exit('404 - Subject not found.');
        }

        $this->view('subjects/edit', [
            'title' => 'Edit Subject | AttendEase',
            'subject' => $subject,
            'error' => ''
        ]);
    }

    // Update existing subject
    public function update(int $id): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('405 - Method Not Allowed.');
        }

        $subjectModel = $this->model('SubjectModel');

        $subject = $subjectModel->getSubjectById($id);

        if (!$subject) {
            http_response_code(404);
            exit('404 - Subject not found.');
        }

        $result = $subjectModel->updateSubject($id, $_POST);

        if ($result === true) {
            $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
            header('Location: ' . $basePath . '/subject');
            exit;
        }

        $subject['subject_code'] = trim($_POST['subject_code'] ?? '');
        $subject['subject_name'] = trim($_POST['subject_name'] ?? '');

        $this->view('subjects/edit', [
            'title' => 'Edit Subject | AttendEase',
            'subject' => $subject,
            'error' => $result
        ]);
    }
}
