
<?php
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($title) ?></title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            background: #f4f6fb;
            font-family: Arial, sans-serif;
        }

        .page-header {
            background: #172a46;
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .content-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
        }

        .table th {
            background: #172a46;
            color: white;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-present {
            background: #d1e7dd;
            color: #0f5132;
        }

        .status-late {
            background: #fff3cd;
            color: #856404;
        }

        .status-absent {
            background: #f8d7da;
            color: #842029;
        }

        .status-incomplete {
            background: #cfe2ff;
            color: #084298;
        }

        .status-pending {
            background: #e2e3e5;
            color: #41464b;
        }
    </style>
</head>

<body>

<div class="container py-4">

    <div class="page-header">
        <h2 class="mb-2">Class Attendance Monitoring</h2>
        <p class="mb-0">
            View your assigned classes and monitor student attendance.
        </p>
    </div>

    <div class="mb-4">
        <a
            href="<?= htmlspecialchars($basePath . '/dashboard') ?>"
            class="btn btn-outline-secondary"
        >
            Back to Dashboard
        </a>
    </div>

    <?php if (!empty($message)): ?>

        <?php
        $allowedMessageTypes = ['success', 'danger', 'warning', 'info'];

        $alertType = in_array($messageType, $allowedMessageTypes, true)
            ? $messageType
            : 'info';
        ?>

        <div class="alert alert-<?= $alertType ?> alert-dismissible fade show">
            <?= htmlspecialchars($message) ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close"
            ></button>
        </div>

    <?php endif; ?>

    <?php if (empty($schedules)): ?>

        <div class="alert alert-info">
            You currently have no assigned class schedules.
        </div>

    <?php else: ?>

        <div class="content-card">

            <h4 class="mb-3">Select Your Class</h4>

            <form
                method="GET"
                action="<?= htmlspecialchars($basePath . '/instructor-attendance') ?>"
            >

                <div class="row g-3 align-items-end">

                    <div class="col-md-6">
                        <label class="form-label">Class Schedule</label>

                        <select
                            name="schedule_id"
                            class="form-select"
                            required
                        >
                            <option value="">Select a class</option>

                            <?php foreach ($schedules as $schedule): ?>
                                <option
                                    value="<?= (int) $schedule['schedule_id'] ?>"
                                    <?= $selectedScheduleId === (int) $schedule['schedule_id'] ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($schedule['subject_code']) ?>
                                    -
                                    <?= htmlspecialchars($schedule['section_name']) ?>
                                    (<?= htmlspecialchars($schedule['day_of_week']) ?>)
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Attendance Date</label>

                        <input
                            type="date"
                            name="date"
                            class="form-control"
                            value="<?= htmlspecialchars($selectedDate) ?>"
                            required
                        >
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            View
                        </button>
                    </div>

                </div>

            </form>

        </div>

        <?php if ($selectedSchedule): ?>

            <div class="content-card">

                <h4 class="mb-3">
                    <?= htmlspecialchars($selectedSchedule['subject_code']) ?>
                    -
                    <?= htmlspecialchars($selectedSchedule['subject_name']) ?>
                </h4>

                <p class="text-muted mb-1">
                    <strong>Section:</strong>
                    <?= htmlspecialchars($selectedSchedule['section_name']) ?>
                </p>

                <p class="text-muted mb-1">
                    <strong>Day:</strong>
                    <?= htmlspecialchars($selectedSchedule['day_of_week']) ?>
                </p>

                <p class="text-muted mb-4">
                    <strong>Time:</strong>
                    <?= date('h:i A', strtotime($selectedSchedule['start_time'])) ?>
                    -
                    <?= date('h:i A', strtotime($selectedSchedule['end_time'])) ?>
                </p>

                <div class="alert alert-info">
                    Use the button below to process attendance for this class.
                    Students without a recorded attendance may be marked Absent,
                    and eligible unfinished attendance may be marked Incomplete.
                    The system checks the scheduled day and class end time.
                </div>

                <form
                    method="POST"
                    action="<?= htmlspecialchars($basePath . '/instructor-attendance/finalize') ?>"
                    class="mb-4"
                    onsubmit="return confirm('Are you sure you want to update attendance for this class and date?');"
                >

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                    >

                    <input
                        type="hidden"
                        name="schedule_id"
                        value="<?= (int) $selectedScheduleId ?>"
                    >

                    <input
                        type="hidden"
                        name="date"
                        value="<?= htmlspecialchars($selectedDate) ?>"
                    >

                    <button type="submit" class="btn btn-warning">
                        Finalize Attendance
                    </button>

                </form>

                <h5 class="mb-3">Student Attendance</h5>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student Name</th>
                                <th>Email</th>
                                <th>Time In</th>
                                <th>Time Out</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (empty($students)): ?>

                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        No students are enrolled in this class.
                                    </td>
                                </tr>

                            <?php else: ?>

                                <?php foreach ($students as $index => $student): ?>

                                    <?php
                                    $status = $student['status'] ?? 'Not Recorded';

                                    $statusClass = match ($status) {
                                        'Present' => 'status-present',
                                        'Late' => 'status-late',
                                        'Absent' => 'status-absent',
                                        'Incomplete' => 'status-incomplete',
                                        default => 'status-pending'
                                    };
                                    ?>

                                    <tr>
                                        <td><?= $index + 1 ?></td>

                                        <td>
                                            <?= htmlspecialchars($student['full_name']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($student['email']) ?>
                                        </td>

                                        <td>
                                            <?= !empty($student['time_in'])
                                                ? date('h:i A', strtotime($student['time_in']))
                                                : '-' ?>
                                        </td>

                                        <td>
                                            <?= !empty($student['time_out'])
                                                ? date('h:i A', strtotime($student['time_out']))
                                                : '-' ?>
                                        </td>

                                        <td>
                                            <span class="status-badge <?= $statusClass ?>">
                                                <?= htmlspecialchars($status) ?>
                                            </span>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

            <div class="content-card">

                <h4 class="mb-3">Attendance History</h4>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover">

                        <thead>
                            <tr>
                                <th>Student Name</th>
                                <th>Date</th>
                                <th>Time In</th>
                                <th>Time Out</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (empty($history)): ?>

                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        No attendance history found.
                                    </td>
                                </tr>

                            <?php else: ?>

                                <?php foreach ($history as $record): ?>

                                    <?php
                                    $historyStatus = $record['status'];

                                    $historyClass = match ($historyStatus) {
                                        'Present' => 'status-present',
                                        'Late' => 'status-late',
                                        'Absent' => 'status-absent',
                                        'Incomplete' => 'status-incomplete',
                                        default => 'status-pending'
                                    };
                                    ?>

                                    <tr>
                                        <td>
                                            <?= htmlspecialchars($record['full_name']) ?>
                                        </td>

                                        <td>
                                            <?= date('M d, Y', strtotime($record['attendance_date'])) ?>
                                        </td>

                                        <td>
                                            <?= !empty($record['time_in'])
                                                ? date('h:i A', strtotime($record['time_in']))
                                                : '-' ?>
                                        </td>

                                        <td>
                                            <?= !empty($record['time_out'])
                                                ? date('h:i A', strtotime($record['time_out']))
                                                : '-' ?>
                                        </td>

                                        <td>
                                            <span class="status-badge <?= $historyClass ?>">
                                                <?= htmlspecialchars($historyStatus) ?>
                                            </span>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        <?php else: ?>

            <div class="alert alert-info">
                Select one of your class schedules to view student attendance.
            </div>

        <?php endif; ?>

    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
