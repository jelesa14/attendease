
<?php
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

$message = $_SESSION['subject_message'] ?? '';
$error = $_SESSION['subject_error'] ?? '';

unset($_SESSION['subject_message'], $_SESSION['subject_error']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($title ?? 'Subject Management | AttendEase') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fb;
            font-family: Arial, sans-serif;
        }

        .main-content {
            padding: 35px;
        }

        .content-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }

        .table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 13px;
            text-transform: uppercase;
        }

        .table td {
            vertical-align: middle;
        }
    </style>
</head>

<body>

<main class="main-content">
    <div class="container-fluid">

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Subject Management</h2>
                <p class="text-muted mb-0">
                    Manage academic subjects.
                </p>
            </div>

            <div class="d-flex gap-2 mt-3 mt-md-0">
                <a href="<?= htmlspecialchars($basePath . '/dashboard') ?>"
                   class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Dashboard
                </a>

                <a href="<?= htmlspecialchars($basePath . '/subject/create') ?>"
                   class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>
                    Add Subject
                </a>
            </div>
        </div>

        <!-- Notifications -->
        <?php if ($message): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= htmlspecialchars($message) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card content-card">
            <div class="card-body p-4">

                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-2">Registered Subjects</h5>

                    <form method="GET"
                          action="<?= htmlspecialchars($basePath . '/subject') ?>"
                          class="d-flex flex-wrap gap-2">

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search subjects..."
                            value="<?= htmlspecialchars($search ?? '') ?>"
                        >

                        <button type="submit" class="btn btn-dark">
                            <i class="bi bi-search me-1"></i>
                            Search
                        </button>

                        <a href="<?= htmlspecialchars($basePath . '/subject') ?>"
                           class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle me-1"></i>
                            Clear
                        </a>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Subject Code</th>
                                <th>Subject Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($subjects)): ?>
                                <?php foreach ($subjects as $index => $subject): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>

                                        <td>
                                            <span class="badge bg-primary-subtle text-primary">
                                                <?= htmlspecialchars($subject['subject_code']) ?>
                                            </span>
                                        </td>

                                        <td class="fw-semibold">
                                            <?= htmlspecialchars($subject['subject_name']) ?>
                                        </td>

                                        <td>
                                            <div class="d-flex gap-2 flex-wrap">

                                                <a
                                                    href="<?= htmlspecialchars($basePath . '/subject/edit/' . (int)$subject['id']) ?>"
                                                    class="btn btn-sm btn-outline-primary"
                                                >
                                                    <i class="bi bi-pencil-square me-1"></i>
                                                    Edit
                                                </a>

                                                <form
                                                    method="POST"
                                                    action="<?= htmlspecialchars($basePath . '/subject/delete/' . (int)$subject['id']) ?>"
                                                    onsubmit="return confirm('Are you sure you want to delete this subject?');"
                                                >
                                                    <input
                                                        type="hidden"
                                                        name="csrf_token"
                                                        value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                                                    >

                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="bi bi-trash me-1"></i>
                                                        Delete
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <i class="bi bi-journal-x text-secondary"
                                           style="font-size: 40px;"></i>

                                        <p class="text-muted mt-3 mb-0">
                                            No subjects found.
                                        </p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <p class="text-muted small mb-0">
                    Total Subjects: <?= count($subjects) ?>
                </p>

            </div>
        </div>

        <p class="text-muted text-center mt-4 small">
            AttendEase © 2026 | College Attendance Monitoring System
        </p>

    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
