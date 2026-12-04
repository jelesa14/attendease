
<?php
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Edit Instructor') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
        }

        .main-content {
            max-width: 850px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .form-card {
            background: #fff;
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.05);
        }

        .page-title {
            font-weight: 700;
            color: #17243a;
        }

        .btn-primary {
            background: #243b64;
            border-color: #243b64;
        }

        .btn-primary:hover {
            background: #172b4d;
            border-color: #172b4d;
        }
    </style>
</head>

<body>

<div class="main-content">

    <div class="mb-4">
        <a href="<?= htmlspecialchars($basePath . '/instructor') ?>"
           class="btn btn-outline-secondary btn-sm mb-3">
            <i class="bi bi-arrow-left me-1"></i> Back to Instructors
        </a>

        <h2 class="page-title mb-1">Edit Instructor</h2>
        <p class="text-muted">Update the instructor's account information.</p>
    </div>

    <div class="form-card p-4">

        <form method="POST"
              action="<?= htmlspecialchars($basePath . '/instructor/update/' . (int) $instructor['id']) ?>">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
            >

            <div class="mb-3">
                <label class="form-label fw-semibold">Full Name</label>

                <input
                    type="text"
                    name="full_name"
                    class="form-control"
                    value="<?= htmlspecialchars($instructor['full_name']) ?>"
                    maxlength="150"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Email Address</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="<?= htmlspecialchars($instructor['email']) ?>"
                    maxlength="150"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">New Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Leave blank to keep the current password"
                    minlength="8"
                >

                <small class="text-muted">
                    Only enter a password if you want to change it.
                </small>
            </div>

            <div class="d-flex justify-content-end gap-2">

                <a href="<?= htmlspecialchars($basePath . '/instructor') ?>"
                   class="btn btn-light border">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>
