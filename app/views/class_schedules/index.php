
<?php
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

$message = $_SESSION['schedule_message'] ?? '';
$messageType = $_SESSION['schedule_message_type'] ?? 'info';

unset(
    $_SESSION['schedule_message'],
    $_SESSION['schedule_message_type']
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
        }

        .page-header {
            background: #fff;
            padding: 24px;
            border-radius: 12px;
            margin-bottom: 24px;
        }

        .content-card {
            background: #fff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
        }

        .table th {
            background: #f1f3f8;
            color: #344054;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        .schedule-time {
            white-space: nowrap;
            font-weight: 600;
        }

        .action-buttons {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>

<div class="container-fluid p-4">

    <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h3 class="fw-bold mb-1">Class Schedule Management</h3>
            <p class="text-muted mb-0">Create and manage class schedules.</p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="<?= htmlspecialchars($basePath . '/dashboard') ?>"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Dashboard
            </a>

            <a href="<?= htmlspecialchars($basePath . '/class-schedule/create') ?>"
               class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Add Class Schedule
            </a>
        </div>
    </div>

    <?php if ($message !== ''): ?>
        <div class="alert alert-<?= htmlspecialchars($messageType) ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($message) ?>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="content-card">

        <form method="GET"
              action="<?= htmlspecialchars($basePath . '/class-schedule') ?>"
              class="row g-2 mb-4">

            <div class="col-md-6">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search subject, section, instructor, or day..."
                    value="<?= htmlspecialchars($search) ?>"
                >
            </div>

            <div class="col-auto">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i>
                    Search
                </button>
            </div>

            <div class="col-auto">
                <a href="<?= htmlspecialchars($basePath . '/class-schedule') ?>"
                   class="btn btn-outline-secondary">
                    <i class="bi bi-x-circle me-1"></i>
                    Clear
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Subject</th>
                        <th>Section</th>
                        <th>Instructor</th>
                        <th>Day</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($schedules)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                No class schedules found.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($schedules as $index => $schedule): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <strong>
                                        <?= htmlspecialchars($schedule['subject_code']) ?>
                                    </strong>
                                    <br>
                                    <small class="text-muted">
                                        <?= htmlspecialchars($schedule['subject_name']) ?>
                                    </small>
                                </td>

                                <td>
                                    <?= htmlspecialchars($schedule['section_name']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($schedule['instructor_name']) ?>
                                </td>

                                <td>
                                    <span class="badge bg-info text-dark">
                                        <?= htmlspecialchars($schedule['day_of_week']) ?>
                                    </span>
                                </td>

                                <td class="schedule-time">
                                    <?= htmlspecialchars(date('h:i A', strtotime($schedule['start_time']))) ?>
                                </td>

                                <td class="schedule-time">
                                    <?= htmlspecialchars(date('h:i A', strtotime($schedule['end_time']))) ?>
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <a href="<?= htmlspecialchars($basePath . '/class-schedule/edit/' . $schedule['id']) ?>"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil-square"></i>
                                            Edit
                                        </a>

                                        <form
                                            method="POST"
                                            action="<?= htmlspecialchars($basePath . '/class-schedule/delete/' . $schedule['id']) ?>"
                                            onsubmit="return confirm('Are you sure you want to delete this class schedule? Schedules with attendance records cannot be deleted.');"
                                        >
                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                                            >

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <p class="text-muted small mb-0">
            Total schedules: <?= count($schedules) ?>
        </p>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
