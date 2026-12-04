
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
            background: #f4f6fa;
            color: #263248;
        }

        .page-header {
            background: #101c32;
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .content-card {
            background: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
        }

        .table thead th {
            background: #101c32;
            color: white;
            white-space: nowrap;
            font-size: 13px;
        }

        .table td {
            vertical-align: middle;
            font-size: 14px;
        }

        .filter-label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .nav-pills .nav-link {
            color: #101c32;
            font-weight: 600;
        }

        .nav-pills .nav-link.active {
            background: #101c32;
        }

        .status-badge {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-present {
            background: #d1fae5;
            color: #047857;
        }

        .status-late {
            background: #fef3c7;
            color: #b45309;
        }

        .status-absent {
            background: #fee2e2;
            color: #b91c1c;
        }

        .status-incomplete {
            background: #ede9fe;
            color: #6d28d9;
        }

        .empty-state {
            padding: 45px 15px;
            text-align: center;
            color: #64748b;
        }
    </style>
</head>

<body>

<div class="container-fluid py-4 px-3 px-md-4">

    <!-- Page Header -->
    <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h3 class="fw-bold mb-1">Attendance Monitoring</h3>
            <p class="mb-0 text-white-50">
                View and monitor student attendance records.
            </p>
        </div>

        <a
            href="<?= $basePath ?>/dashboard"
            class="btn btn-outline-light"
        >
            Back to Dashboard
        </a>
    </div>

    <!-- Attendance Type -->
    <div class="card content-card mb-4">
        <div class="card-body">

            <ul class="nav nav-pills gap-2">
                <li class="nav-item">
                    <a
                        class="nav-link <?= $type === 'class' ? 'active' : '' ?>"
                        href="<?= $basePath ?>/attendance?type=class"
                    >
                        Class Attendance
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link <?= $type === 'daily' ? 'active' : '' ?>"
                        href="<?= $basePath ?>/attendance?type=daily"
                    >
                        Daily Attendance
                    </a>
                </li>
            </ul>

        </div>
    </div>

    <!-- Filters -->
    <div class="card content-card mb-4">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Search and Filter</h5>

            <form method="GET" action="<?= $basePath ?>/attendance">

                <input
                    type="hidden"
                    name="type"
                    value="<?= htmlspecialchars($type) ?>"
                >

                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label class="filter-label">Search</label>

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Student, subject, section..."
                            value="<?= htmlspecialchars($search) ?>"
                        >
                    </div>

                    <div class="col-md-3">
                        <label class="filter-label">Attendance Date</label>

                        <input
                            type="date"
                            name="date"
                            class="form-control"
                            value="<?= htmlspecialchars($date) ?>"
                        >
                    </div>

                    <div class="col-md-3">
                        <label class="filter-label">Status</label>

                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="Present" <?= $status === 'Present' ? 'selected' : '' ?>>
                                Present
                            </option>
                            <option value="Late" <?= $status === 'Late' ? 'selected' : '' ?>>
                                Late
                            </option>

                            <?php if ($type === 'class'): ?>
                                <option value="Absent" <?= $status === 'Absent' ? 'selected' : '' ?>>
                                    Absent
                                </option>
                            <?php endif; ?>

                            <option value="Incomplete" <?= $status === 'Incomplete' ? 'selected' : '' ?>>
                                Incomplete
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            Search
                        </button>

                        <a
                            href="<?= $basePath ?>/attendance?type=<?= htmlspecialchars($type) ?>"
                            class="btn btn-outline-secondary"
                        >
                            Clear
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>

    <!-- Attendance Records -->
    <div class="card content-card">

        <div class="card-body">

            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">

                <h5 class="fw-bold mb-0">
                    <?= $type === 'class' ? 'Class Attendance Records' : 'Daily Attendance Records' ?>
                </h5>

                <span class="badge bg-dark">
                    <?= count($records) ?> Records
                </span>

            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Student Name</th>
                            <th>Email</th>

                            <?php if ($type === 'class'): ?>
                                <th>Subject</th>
                                <th>Section</th>
                                <th>Instructor</th>
                            <?php endif; ?>

                            <th>Date</th>
                            <th>Time In</th>
                            <th>Time Out</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($records)): ?>

                            <?php foreach ($records as $index => $record): ?>

                                <?php
                                $statusClass = match ($record['status']) {
                                    'Present' => 'status-present',
                                    'Late' => 'status-late',
                                    'Absent' => 'status-absent',
                                    'Incomplete' => 'status-incomplete',
                                    default => ''
                                };
                                ?>

                                <tr>
                                    <td><?= $index + 1 ?></td>

                                    <td class="fw-semibold">
                                        <?= htmlspecialchars($record['student_name']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($record['student_email']) ?>
                                    </td>

                                    <?php if ($type === 'class'): ?>
                                        <td>
                                            <strong><?= htmlspecialchars($record['subject_code']) ?></strong>
                                            <br>
                                            <small class="text-muted">
                                                <?= htmlspecialchars($record['subject_name']) ?>
                                            </small>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($record['section_name']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($record['instructor_name']) ?>
                                        </td>
                                    <?php endif; ?>

                                    <td>
                                        <?= date('M d, Y', strtotime($record['attendance_date'])) ?>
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
                                        <span class="status-badge <?= $statusClass ?>">
                                            <?= htmlspecialchars($record['status']) ?>
                                        </span>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td
                                    colspan="<?= $type === 'class' ? 10 : 7 ?>"
                                    class="empty-state"
                                >
                                    No attendance records found.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
