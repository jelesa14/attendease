
<?php
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$error = $error ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($title ?? 'Edit Student | AttendEase') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fb;
            font-family: Arial, sans-serif;
        }

        .main-content {
            max-width: 850px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .form-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
        }

        .form-label {
            font-weight: 600;
        }
    </style>
</head>

<body>

<div class="main-content">

    <div class="mb-4">
        <h2 class="fw-bold">Edit Student</h2>
        <p class="text-muted">
            Update the student's account information.
        </p>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="form-card">

        <form action="<?= htmlspecialchars($basePath . '/student/update/' . (int) $student['id']) ?>"
              method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
            >

            <div class="mb-3">
                <label class="form-label">Full Name</label>

                <input
                    type="text"
                    name="full_name"
                    class="form-control"
                    maxlength="150"
                    value="<?= htmlspecialchars($student['full_name']) ?>"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    maxlength="150"
                    value="<?= htmlspecialchars($student['email']) ?>"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="form-label">New Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    minlength="8"
                    placeholder="Leave blank to keep the current password"
                >

                <small class="text-muted">
                    Only enter a password if you want to change it.
                </small>
            </div>

            <div class="d-flex gap-2">

                <button type="submit" class="btn btn-primary">
                    Save Changes
                </button>

                <a href="<?= htmlspecialchars($basePath . '/student') ?>"
                   class="btn btn-outline-secondary">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>
