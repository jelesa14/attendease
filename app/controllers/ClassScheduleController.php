
<?php

class ClassScheduleController extends Controller
{
    // Restrict access to administrators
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

    // Display all class schedules
    public function index(): void
    {
        $this->requireAdmin();

        $scheduleModel = $this->model('ClassScheduleModel');

        $search = trim($_GET['search'] ?? '');

        $schedules = $scheduleModel->getAllSchedules($search);

        $this->view('class_schedules/index', [
            'title' => 'Class Schedule Management | AttendEase',
            'schedules' => $schedules,
            'search' => $search,
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    // Show the add schedule form
    public function create(): void
    {
        $this->requireAdmin();

        $scheduleModel = $this->model('ClassScheduleModel');

        $this->view('class_schedules/create', [
            'title' => 'Add Class Schedule | AttendEase',
            'subjects' => $scheduleModel->getAllSubjects(),
            'sections' => $scheduleModel->getAllSections(),
            'instructors' => $scheduleModel->getAllInstructors(),
            'error' => '',
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    // Save a new schedule
    public function store(): void
    {
        $this->requireAdmin();
        $this->requireValidPost();

        $scheduleModel = $this->model('ClassScheduleModel');

        $result = $scheduleModel->createSchedule($_POST);

        if ($result === true) {
            $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
            header('Location: ' . $basePath . '/class-schedule');
            exit;
        }

        $this->view('class_schedules/create', [
            'title' => 'Add Class Schedule | AttendEase',
            'subjects' => $scheduleModel->getAllSubjects(),
            'sections' => $scheduleModel->getAllSections(),
            'instructors' => $scheduleModel->getAllInstructors(),
            'error' => $result,
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    // Show the edit schedule form
    public function edit(int $id): void
    {
        $this->requireAdmin();

        $scheduleModel = $this->model('ClassScheduleModel');

        $schedule = $scheduleModel->getScheduleById($id);

        if (!$schedule) {
            http_response_code(404);
            exit('404 - Class schedule not found.');
        }

        $this->view('class_schedules/edit', [
            'title' => 'Edit Class Schedule | AttendEase',
            'schedule' => $schedule,
            'subjects' => $scheduleModel->getAllSubjects(),
            'sections' => $scheduleModel->getAllSections(),
            'instructors' => $scheduleModel->getAllInstructors(),
            'error' => '',
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    // Update an existing schedule
    public function update(int $id): void
    {
        $this->requireAdmin();
        $this->requireValidPost();

        $scheduleModel = $this->model('ClassScheduleModel');

        $schedule = $scheduleModel->getScheduleById($id);

        if (!$schedule) {
            http_response_code(404);
            exit('404 - Class schedule not found.');
        }

        $result = $scheduleModel->updateSchedule($id, $_POST);

        if ($result === true) {
            $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
            header('Location: ' . $basePath . '/class-schedule');
            exit;
        }

        $schedule['subject_id'] = $_POST['subject_id'] ?? $schedule['subject_id'];
        $schedule['section_id'] = $_POST['section_id'] ?? $schedule['section_id'];
        $schedule['instructor_id'] = $_POST['instructor_id'] ?? $schedule['instructor_id'];
        $schedule['day_of_week'] = $_POST['day_of_week'] ?? $schedule['day_of_week'];
        $schedule['start_time'] = $_POST['start_time'] ?? $schedule['start_time'];
        $schedule['end_time'] = $_POST['end_time'] ?? $schedule['end_time'];

        $this->view('class_schedules/edit', [
            'title' => 'Edit Class Schedule | AttendEase',
            'schedule' => $schedule,
            'subjects' => $scheduleModel->getAllSubjects(),
            'sections' => $scheduleModel->getAllSections(),
            'instructors' => $scheduleModel->getAllInstructors(),
            'error' => $result,
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    // Delete a class schedule
    public function delete(int $id): void
    {
        $this->requireAdmin();
        $this->requireValidPost();

        $scheduleModel = $this->model('ClassScheduleModel');

        $result = $scheduleModel->deleteSchedule($id);

        $_SESSION['schedule_message'] = $result === true
            ? 'Class schedule deleted successfully!'
            : $result;

        $_SESSION['schedule_message_type'] = $result === true
            ? 'success'
            : 'danger';

        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

        header('Location: ' . $basePath . '/class-schedule');
        exit;
    }
}
