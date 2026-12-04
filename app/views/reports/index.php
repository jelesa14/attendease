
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
            color: #263248;
        }

        .page-header {
            background: #101c32;
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .report-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        }

        .summary-card {
            border-left: 5px solid #64748b;
        }

        .summary-card.present {
            border-left-color: #10b981;
        }

        .summary-card.late {
            border-left-color: #f59e0b;
        }

        .summary-card.absent {
            border-left-color: #ef4444;
        }

        .summary-card.incomplete {
            border-left-color: #8b5cf6;
        }

        .summary-number {
            font-size: 30px;
            font-weight: bold;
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

        .section-title {
            font-weight: bold;
            margin-bottom: 18px;
        }

        @media print {
            body {
                background: white;
            }

            .no-print {
                display: none !important;
            }

            .page-header {
                background: white !important;
                color: black !important;
                padding: 0;
            }

            .report-card {
                box-shadow: none;
                border: 1px solid #ddd;
            }

            .table thead th {
                background: #eee !important;
                color: black !important;
            }

            .container-fluid {
                padding: 0 !important;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid py-4 px-3 px-md-4">

    <!-- Header -->
    <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h3 class="fw-bold mb-1">Attendance Reports</h3>
            <p class="mb-0 text-white-50">
                View attendance summaries and generate reports.
            </p>
        </div>

        <div class="d-flex gap-2 no-print">
            <a
                href="<?= htmlspecialchars($basePath . '/dashboard') ?>"
                class="btn btn-outline-light"
            >
                Back to Dashboard
            </a>

            <button
                type="button"
                onclick="window.print()"
                class="btn btn-warning"
            >
                Print Report
            </button>
        </div>
    </div>

    <!-- Date Filter -->
    <div class="card report-card mb-4 no-print">
        <div class="card-body">

            <h5 class="section-title">Filter Report by Date</h5>

            <form method="GET" action="<?= htmlspecialchars($basePath . '/attendance-reports') ?>">

                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            Start Date
                        </label>

                        <input
                            type="date"
                            name="start_date"
                            class="form-control"
                            value="<?= htmlspecialchars($startDate) ?>"
                        >
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            End Date
                        </label>

                        <input
                            type="date"
                            name="end_date"
                            class="form-control"
                            value="<?= htmlspecialchars($endDate) ?>"
                        >
                    </div>

                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Generate Report
                        </button>

                        <a
                            href="<?= htmlspecialchars($basePath . '/attendance-reports') ?>"
                            class="btn btn-outline-secondary"
                        >
                            Clear
                        </a>
                    </div>

                </div>

            </form>

        </div>
    </div>

    <!-- Report Information -->
    <div class="mb-3">
        <h5 class="fw-bold">Attendance Summary</h5>

        <p class="text-muted small">
            <?php if ($startDate !== '' || $endDate !== ''): ?>
                Report period:
                <?= $startDate !== '' ? date('M d, Y', strtotime($startDate)) : 'Beginning' ?>
                -
                <?= $endDate !== '' ? date('M d, Y', strtotime($endDate)) : 'Present' ?>
            <?php else: ?>
                Showing all available attendance records.
            <?php endif; ?>
        </p>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">

        <div class="col-md-6 col-xl-3">
            <div class="card report-card summary-card">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Records</p>
                    <div class="summary-number">
                        <?= number_format((int) $summary['total_records']) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card report-card summary-card present">
                <div class="card-body">
                    <p class="text-muted mb-1">Present</p>
                    <div class="summary-number text-success">
                        <?= number_format((int) $summary['total_present']) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card report-card summary-card late">
                <div class="card-body">
                    <p class="text-muted mb-1">Late</p>
                    <div class="summary-number text-warning">
                        <?= number_format((int) $summary['total_late']) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card report-card summary-card absent">
                <div class="card-body">
                    <p class="text-muted mb-1">Absent</p>
                    <div class="summary-number text-danger">
                        <?= number_format((int) $summary['total_absent']) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card report-card summary-card incomplete">
                <div class="card-body">
                    <p class="text-muted mb-1">Incomplete</p>
                    <div class="summary-number" style="color: #8b5cf6;">
                        <?= number_format((int) $summary['total_incomplete']) ?>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Subject Summary -->
    <div class="card report-card mb-4">

        <div class="card-body">

            <h5 class="section-title">
                Attendance Summary by Subject and Section
            </h5>

            <div class="table-responsive">

                <table class="table table-hover">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Subject</th>
                            <th>Section</th>
                            <th>Total Records</th>
                            <th>Present</th>
                            <th>Late</th>
                            <th>Absent</th>
                            <th>Incomplete</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($subjectSummary)): ?>

                            <?php foreach ($subjectSummary as $index => $row): ?>

                                <tr>
                                    <td><?= $index + 1 ?></td>

                                    <td>
                                        <strong><?= htmlspecialchars($row['subject_code']) ?></strong>
                                        <br>
                                        <small class="text-muted">
                                            <?= htmlspecialchars($row['subject_name']) ?>
                                        </small>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['section_name']) ?>
                                    </td>

                                    <td><?= number_format((int) $row['total_records']) ?></td>
                                    <td class="text-success fw-semibold"><?= number_format((int) $row['total_present']) ?></td>
                                    <td class="text-warning fw-semibold"><?= number_format((int) $row['total_late']) ?></td>
                                    <td class="text-danger fw-semibold"><?= number_format((int) $row['total_absent']) ?></td>
                                    <td style="color: #8b5cf6;" class="fw-semibold"><?= number_format((int) $row['total_incomplete']) ?></td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    No subject attendance records found.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- Detailed Attendance -->
    <div class="card report-card">

        <div class="card-body">

            <h5 class="section-title">
                Detailed Attendance Records
            </h5>

            <div class="table-responsive">

                <table class="table table-hover">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Student Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Section</th>
                            <th>Date</th>
                            <th>Time In</th>
                            <th>Time Out</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($details)): ?>

                            <?php foreach ($details as $index => $record): ?>

                                <tr>
                                    <td><?= $index + 1 ?></td>

                                    <td class="fw-semibold">
                                        <?= htmlspecialchars($record['student_name']) ?>
                                    </td>

                                    <td><?= htmlspecialchars($record['email']) ?></td>

                                    <td>
                                        <?= htmlspecialchars($record['subject_code']) ?>
                                        <br>
                                        <small class="text-muted">
                                            <?= htmlspecialchars($record['subject_name']) ?>
                                        </small>
                                    </td>

                                    <td><?= htmlspecialchars($record['section_name']) ?></td>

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
                                        <strong>
                                            <?= htmlspecialchars($record['status']) ?>
                                        </strong>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    No attendance records found.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <p class="text-muted text-center small mt-4">
        AttendEase © 2026 | College Attendance Monitoring System
    </p>

</div>

</body>
</html>
