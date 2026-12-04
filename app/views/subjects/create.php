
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
    </style>
</head>

<body>

<main class="main-content">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Add Subject</h2>
        <p class="text-muted mb-0">
            Register a new subject in AttendEase.
        </p>
    </div>

    <div class="card content-card">
        <div class="card-body p-4">

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form action="<?= htmlspecialchars($basePath . '/subject/store') ?>"
                  method="POST">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                >

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Subject Code
                    </label>

                    <input
                        type="text"
                        name="subject_code"
                        class="form-control"
                        placeholder="Example: CC104"
                        value="<?= htmlspecialchars($_POST['subject_code'] ?? '') ?>"
                        maxlength="30"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Subject Name
                    </label>

                    <input
                        type="text"
                        name="subject_name"
                        class="form-control"
                        placeholder="Example: Information Management"
                        value="<?= htmlspecialchars($_POST['subject_name'] ?? '') ?>"
                        maxlength="150"
                        required
                    >
                </div>

                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Save Subject
                    </button>

                    <a href="<?= htmlspecialchars($basePath . '/subject') ?>"
                       class="btn btn-secondary">
                        Cancel
                    </a>

                </div>

            </form>

        </div>
    </div>

</main>

</body>
</html>
