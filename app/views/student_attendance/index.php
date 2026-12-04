
<?php
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($title) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fb;
            font-family: Arial, sans-serif;
        }

        .page-header {
            background: #172554;
            color: white;
            padding: 30px;
            border-radius: 14px;
            margin-bottom: 25px;
        }

        .attendance-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,.04);
            height: 100%;
        }

        .schedule-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e0e7ff;
            color: #3457d5;
            border-radius: 12px;
            font-size: 20px;
        }

        .content-container {
            max-width: 1200px;
            margin: auto;
            padding: 30px 20px;
        }
    </style>
</head>

<body>

<div class="content-container">

    <!-- Header -->
    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">

        <div>
            <h2 class="fw-bold mb-2">
                <i class="bi bi-calendar-check me-2"></i>
                My Attendance
            </h2>

            <p class="mb-0 text-white-50">
                View your class schedules and attendance records.
            </p>
        </div>

        <div>
            <span class="badge bg-light text-primary px-3 py-2">
                <?= htmlspecialchars($_SESSION['full_name'] ?? 'Student') ?>
            </span>
        </div>

    </div>

    <!-- Class Schedules -->
    <h4 class="fw-bold mb-3">My Class Schedules</h4>

    <div class="row g-4 mb-5">

        <?php if (empty($schedules)): ?>

            <div class="col-12">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    You don't have any enrolled class schedules yet.
                    Please contact your administrator.
                </div>
            </div>

        <?php else: ?>

            <?php foreach ($schedules as $schedule): ?>

                <?php
                $attendance = $todayAttendance[$schedule['schedule_id']] ?? null;
                ?>

                <div class="col-md-6 col-xl-4">

                    <div class="card attendance-card">

                        <div class="card-body p-4">

                            <div class="d-flex align-items-center gap-3 mb-3">

                                <div class="schedule-icon">
                                    <i class="bi bi-book"></i>
                                </div>

                                <div>
                                    <h5 class="fw-bold mb-1">
                                        <?= htmlspecialchars($schedule['subject_code']) ?>
                                    </h5>

                                    <small class="text-muted">
                                        <?= htmlspecialchars($schedule['subject_name']) ?>
                                    </small>
                                </div>

                            </div>

                            <hr>

                            <p class="mb-2">
                                <i class="bi bi-people me-2 text-primary"></i>
                                <?= htmlspecialchars($schedule['section_name']) ?>
                            </p>

                            <p class="mb-2">
                                <i class="bi bi-person-badge me-2 text-primary"></i>
                                <?= htmlspecialchars($schedule['instructor_name']) ?>
                            </p>

                            <p class="mb-2">
                                <i class="bi bi-calendar3 me-2 text-primary"></i>
                                <?= htmlspecialchars($schedule['day_of_week']) ?>
                            </p>

                            <p class="mb-3">
                                <i class="bi bi-clock me-2 text-primary"></i>

                                <?= date('h:i A', strtotime($schedule['start_time'])) ?>
                                -
                                <?= date('h:i A', strtotime($schedule['end_time'])) ?>
                            </p>

                            <hr>

                            <!-- Today's Attendance -->
                            <h6 class="fw-bold mb-3">Today's Attendance</h6>

                            <?php if (!$attendance): ?>

                                <span class="badge bg-secondary-subtle text-secondary px-3 py-2">
                                    Not yet recorded
                                </span>

                                <form method="POST"
                                      action="<?= htmlspecialchars($basePath . '/student-attendance/timeIn') ?>"
                                      class="mt-3">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                                    <input type="hidden"
                                           name="schedule_id"
                                           value="<?= (int) $schedule['schedule_id'] ?>">

                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="bi bi-box-arrow-in-right me-2"></i>
                                        Time In
                                    </button>

                                </form>

                            <?php else: ?>

                                <span class="badge bg-success-subtle text-success px-3 py-2">
                                    <?= htmlspecialchars($attendance['status']) ?>
                                </span>

                                <div class="mt-3 small">

                                    <p class="mb-2">
                                        <strong>Time In:</strong>

                                        <?= $attendance['time_in']
                                            ? date('h:i A', strtotime($attendance['time_in']))
                                            : 'Not recorded' ?>
                                    </p>

                                    <p class="mb-3">
                                        <strong>Time Out:</strong>

                                        <?= $attendance['time_out']
                                            ? date('h:i A', strtotime($attendance['time_out']))
                                            : 'Not recorded' ?>
                                    </p>

                                </div>

                                <?php if (empty($attendance['time_out'])): ?>

                                    <form method="POST"
                                          action="<?= htmlspecialchars($basePath . '/student-attendance/timeOut') ?>">

                                        <input type="hidden"
                                               name="csrf_token"
                                               value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                                        <input type="hidden"
                                               name="schedule_id"
                                               value="<?= (int) $schedule['schedule_id'] ?>">

                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="bi bi-box-arrow-right me-2"></i>
                                            Time Out
                                        </button>

                                    </form>

                                <?php else: ?>

                                    <button class="btn btn-secondary w-100" disabled>
                                        <i class="bi bi-check-circle me-2"></i>
                                        Attendance Completed
                                    </button>

                                <?php endif; ?>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

    <!-- Attendance History -->
    <h4 class="fw-bold mb-3">Attendance History</h4>

    <div class="card attendance-card">

        <div class="card-body p-4">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Subject</th>
                            <th>Time In</th>
                            <th>Time Out</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (empty($history)): ?>

                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No attendance records available yet.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($history as $record): ?>

                                <tr>
                                    <td>
                                        <?= date('M d, Y', strtotime($record['attendance_date'])) ?>
                                    </td>

                                    <td>
                                        <strong>
                                            <?= htmlspecialchars($record['subject_code']) ?>
                                        </strong>
                                        <br>
                                        <small class="text-muted">
                                            <?= htmlspecialchars($record['subject_name']) ?>
                                        </small>
                                    </td>

                                    <td>
                                        <?= $record['time_in']
                                            ? date('h:i A', strtotime($record['time_in']))
                                            : '-' ?>
                                    </td>

                                    <td>
                                        <?= $record['time_out']
                                            ? date('h:i A', strtotime($record['time_out']))
                                            : '-' ?>
                                    </td>

                                    <td>
                                        <?php
                                        $statusClass = match ($record['status']) {
                                            'Present' => 'success',
                                            'Late' => 'warning',
                                            'Absent' => 'danger',
                                            default => 'secondary'
                                        };
                                        ?>

                                        <span class="badge bg-<?= $statusClass ?>-subtle text-<?= $statusClass ?>">
                                            <?= htmlspecialchars($record['status']) ?>
                                        </span>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- Logout -->
    <div class="text-end mt-4">

        <form action="<?= htmlspecialchars($basePath . '/auth/logout') ?>"
              method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <button type="submit" class="btn btn-outline-danger">
                <i class="bi bi-box-arrow-right me-2"></i>
                Logout
            </button>

        </form>

    </div>

</div>

</body>
</html>
