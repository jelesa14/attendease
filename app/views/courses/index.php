
<?php
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

$message = $_SESSION['course_message'] ?? '';
$error = $_SESSION['course_error'] ?? '';

unset($_SESSION['course_message'], $_SESSION['course_error']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Course Management') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
        }

        .main-content {
            padding: 35px;
        }

        .page-title {
            font-weight: 700;
            color: #17243a;
        }

        .content-card {
            background: #fff;
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.05);
        }

        .table thead th {
            background: #f8f9fc;
            color: #687386;
            font-size: 13px;
            text-transform: uppercase;
            padding: 16px;
        }

        .table tbody td {
            padding: 16px;
            vertical-align: middle;
        }

        .btn-primary {
            background: #243b64;
            border-color: #243b64;
        }

        .btn-primary:hover {
            background: #172b4d;
            border-color: #172b4d;
        }

        .course-code {
            font-weight: 700;
            color: #243b64;
        }
    </style>
</head>

<body>

<div class="container-fluid main-content">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="page-title mb-1">Course Management</h2>
            <p class="text-muted mb-0">Manage the courses offered by the institution.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="<?= htmlspecialchars($basePath . '/dashboard') ?>"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Dashboard
            </a>

            <a href="<?= htmlspecialchars($basePath . '/course/create') ?>"
               class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Add Course
            </a>
        </div>
    </div>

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

    <div class="content-card p-4">

        <form method="GET"
              action="<?= htmlspecialchars($basePath . '/course') ?>"
              class="row g-2 mb-4">

            <div class="col-md-5">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search by course code or name..."
                    value="<?= htmlspecialchars($search ?? '') ?>"
                >
            </div>

            <div class="col-auto">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i> Search
                </button>
            </div>

            <div class="col-auto">
                <a href="<?= htmlspecialchars($basePath . '/course') ?>"
                   class="btn btn-outline-secondary">
                    Clear
                </a>
            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Course Code</th>
                        <th>Course Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (!empty($courses)): ?>

                    <?php foreach ($courses as $course): ?>

                        <tr>
                            <td>#<?= (int) $course['id'] ?></td>

                            <td class="course-code">
                                <?= htmlspecialchars($course['course_code']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($course['course_name']) ?>
                            </td>

                            <td>
                                <div class="d-flex gap-2 flex-wrap">

                                    <a href="<?= htmlspecialchars($basePath . '/course/edit/' . (int) $course['id']) ?>"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>

                                    <form method="POST"
                                          action="<?= htmlspecialchars($basePath . '/course/delete/' . (int) $course['id']) ?>"
                                          onsubmit="return confirm('Are you sure you want to delete this course?');">

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                                        >

                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4" class="text-center text-muted py-5">
                            <i class="bi bi-journal-x fs-2 d-block mb-2"></i>
                            No courses found.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

        <div class="text-muted small">
            Total courses: <?= count($courses) ?>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
