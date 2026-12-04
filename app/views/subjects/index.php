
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

        .main-content {
            padding: 30px;
        }

        .content-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }

        .btn-primary {
            background: #3457d5;
            border-color: #3457d5;
        }

        .table th {
            color: #64748b;
            font-size: 13px;
            text-transform: uppercase;
        }
    </style>
</head>

<body>

<main class="main-content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Subject Management</h2>
            <p class="text-muted mb-0">
                Manage and organize your college subjects.
            </p>
        </div>

        <a href="<?= htmlspecialchars($basePath . '/subject/create') ?>"
           class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Add Subject
        </a>
    </div>

    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($_SESSION['success']) ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <div class="card content-card mb-4">
        <div class="card-body">

            <form method="GET"
                  action="<?= htmlspecialchars($basePath . '/subject') ?>"
                  class="row g-2">

                <div class="col-md-8">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search subject code or name..."
                        value="<?= htmlspecialchars($search ?? '') ?>"
                    >
                </div>

                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>
                        Search
                    </button>
                </div>

                <div class="col-md-2 d-grid">
                    <a href="<?= htmlspecialchars($basePath . '/subject') ?>"
                       class="btn btn-secondary">
                        <i class="bi bi-x-circle me-1"></i>
                        Clear
                    </a>
                </div>

            </form>

        </div>
    </div>

    <div class="card content-card">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Subject List</h5>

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

                            <?php foreach ($subjects as $subject): ?>
                                <tr>
                                    <td><?= (int) $subject['id'] ?></td>

                                    <td>
                                        <span class="badge bg-primary-subtle text-primary">
                                            <?= htmlspecialchars($subject['subject_code']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($subject['subject_name']) ?>
                                    </td>

                                    <td>
                                        <a
                                            href="<?= htmlspecialchars($basePath . '/subject/edit/' . $subject['id']) ?>"
                                            class="btn btn-sm btn-warning"
                                        >
                                            <i class="bi bi-pencil-square"></i>
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    No subjects found.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>
            </div>

            <p class="text-muted small mb-0">
                Total subjects: <?= count($subjects) ?>
            </p>

        </div>
    </div>

    <p class="text-muted text-center mt-4 small">
        AttendEase © 2026 | College Attendance Monitoring System
    </p>

</main>

</body>
</html>
