
<?php
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

$message = $message ?? '';
$error = $error ?? '';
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
    </style>
</head>
<body>

<div class="container-fluid p-4">

    <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h3 class="fw-bold mb-1">Student Enrollment Management</h3>
            <p class="text-muted mb-0">
                Assign students to subjects and sections.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="<?= htmlspecialchars($basePath . '/dashboard') ?>"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Dashboard
            </a>

            <a href="<?= htmlspecialchars($basePath . '/enrollment/create') ?>"
               class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Enroll Student
            </a>
        </div>
    </div>

    <div class="content-card">

        <?php if (!empty($message)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($message) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form method="GET"
              action="<?= htmlspecialchars($basePath . '/enrollment') ?>"
              class="row g-2 mb-4">

            <div class="col-md-6">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search student, email, subject, or section..."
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
                <a href="<?= htmlspecialchars($basePath . '/enrollment') ?>"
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
                        <th>Student</th>
                        <th>Email</th>
                        <th>Subject Code</th>
                        <th>Subject Name</th>
                        <th>Section</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($enrollments)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No enrollments found.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($enrollments as $index => $enrollment): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <strong>
                                        <?= htmlspecialchars($enrollment['student_name']) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= htmlspecialchars($enrollment['student_email']) ?>
                                </td>

                                <td>
                                    <span class="badge bg-primary">
                                        <?= htmlspecialchars($enrollment['subject_code']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= htmlspecialchars($enrollment['subject_name']) ?>
                                </td>

                                <td>
                                    <span class="badge bg-info text-dark">
                                        <?= htmlspecialchars($enrollment['section_name']) ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex gap-2">

                                        <a href="<?= htmlspecialchars($basePath . '/enrollment/edit/' . $enrollment['id']) ?>"
                                           class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil-square"></i>
                                            Edit
                                        </a>

                                        <form
                                            action="<?= htmlspecialchars($basePath . '/enrollment/delete/' . $enrollment['id']) ?>"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this enrollment?');"
                                        >
                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                                            >

                                            <button type="submit" class="btn btn-sm btn-danger">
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
            Total enrollments: <?= count($enrollments) ?>
        </p>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
