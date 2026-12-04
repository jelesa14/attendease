
<?php
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($title ?? 'Student Management | AttendEase') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fb;
            font-family: Arial, sans-serif;
        }

        .main-content {
            padding: 35px;
        }

        .content-card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
        }
    </style>
</head>

<body>

<div class="main-content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Student Management</h2>
            <p class="text-muted mb-0">
                Manage registered student accounts.
            </p>
        </div>

        <a href="<?= $basePath ?>/student/create"
           class="btn btn-primary">
            + Add Student
        </a>
    </div>

    <?php if (!empty($_SESSION['student_message'])): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($_SESSION['student_message']) ?>
        </div>
        <?php unset($_SESSION['student_message']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['student_error'])): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($_SESSION['student_error']) ?>
        </div>
        <?php unset($_SESSION['student_error']); ?>
    <?php endif; ?>

    <div class="content-card">

        <form method="GET"
              action="<?= $basePath ?>/student"
              class="row g-2 mb-4">

            <div class="col-md-6">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search by student name or email..."
                    value="<?= htmlspecialchars($search ?? '') ?>"
                >
            </div>

            <div class="col-auto">
                <button type="submit" class="btn btn-primary">
                    Search
                </button>
            </div>

            <div class="col-auto">
                <a href="<?= $basePath ?>/student"
                   class="btn btn-outline-secondary">
                    Clear
                </a>
            </div>

        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Student</th>
                        <th>Email Address</th>
                        <th>Date Registered</th>
                        <th>Account Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($students)): ?>

                        <?php foreach ($students as $student): ?>

                            <?php
                            $isActive = $student['account_status'] === 'Active';
                            ?>

                            <tr>
                                <td class="fw-semibold">
                                    <?= htmlspecialchars($student['full_name']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($student['email']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($student['created_at']) ?>
                                </td>

                                <td>
                                    <?php if ($isActive): ?>
                                        <span class="badge bg-success">
                                            Active
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">
                                            Inactive
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <div class="d-flex gap-2">

                                        <a
                                            href="<?= $basePath ?>/student/edit/<?= (int) $student['id'] ?>"
                                            class="btn btn-sm btn-outline-primary"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="<?= $basePath ?>/student/changeStatus/<?= (int) $student['id'] ?>"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to <?= $isActive ? 'deactivate' : 'activate' ?> this student account?');"
                                        >

                                            <input
                                                type="hidden"
                                                name="account_status"
                                                value="<?= $isActive ? 'Inactive' : 'Active' ?>"
                                            >

                                            <?php if ($isActive): ?>
                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                >
                                                    Deactivate
                                                </button>
                                            <?php else: ?>
                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-outline-success"
                                                >
                                                    Activate
                                                </button>
                                            <?php endif; ?>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No students found.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>
        </div>

        <p class="text-muted mb-0">
            Total students: <?= count($students) ?>
        </p>

    </div>

    <div class="mt-3">
        <a href="<?= $basePath ?>/dashboard"
           class="btn btn-outline-secondary">
            Back to Dashboard
        </a>
    </div>

</div>

</body>
</html>
