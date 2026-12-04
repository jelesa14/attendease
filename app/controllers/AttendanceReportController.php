
<?php

class AttendanceReportController extends Controller
{
    // Only administrators can access reports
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

    // Display attendance reports
    public function index(): void
    {
        $this->requireAdmin();

        $reportModel = $this->model('AttendanceReportModel');

        $startDate = trim($_GET['start_date'] ?? '');
        $endDate = trim($_GET['end_date'] ?? '');

        // Validate start date
        if ($startDate !== '') {
            $startObject = DateTime::createFromFormat(
                '!Y-m-d',
                $startDate
            );

            if (
                !$startObject ||
                $startObject->format('Y-m-d') !== $startDate
            ) {
                $startDate = '';
            }
        }

        // Validate end date
        if ($endDate !== '') {
            $endObject = DateTime::createFromFormat(
                '!Y-m-d',
                $endDate
            );

            if (
                !$endObject ||
                $endObject->format('Y-m-d') !== $endDate
            ) {
                $endDate = '';
            }
        }

        // Prevent an invalid date range
        if (
            $startDate !== '' &&
            $endDate !== '' &&
            $startDate > $endDate
        ) {
            $startDate = '';
            $endDate = '';
        }

        $summary = $reportModel->getAttendanceSummary(
            $startDate,
            $endDate
        );

        $subjectSummary = $reportModel->getSubjectAttendanceSummary(
            $startDate,
            $endDate
        );

        $details = $reportModel->getAttendanceDetails(
            $startDate,
            $endDate
        );

        $this->view('reports/index', [
            'title' => 'Attendance Reports | AttendEase',
            'startDate' => $startDate,
            'endDate' => $endDate,
            'summary' => $summary,
            'subjectSummary' => $subjectSummary,
            'details' => $details
        ]);
    }
}
