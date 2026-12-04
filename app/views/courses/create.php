
<?php
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course | AttendEase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <h3 class="fw-bold mb-2">Add New Course</h3>
                    <p class="text-muted mb-4">Register a new academic course.</p>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= htmlspecialchars($basePath . '/course/store') ?>" method="POST">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                        >

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Course Code</label>
                            <input
                                type="text"
                                name="course_code"
                                class="form-control"
                                placeholder="Example: BSIT"
                                value="<?= htmlspecialchars($_POST['course_code'] ?? '') ?>"
                                required
                            >
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Course Name</label>
                            <input
                                type="text"
                                name="course_name"
                                class="form-control"
                                placeholder="Example: Bachelor of Science in Information Technology"
                                value="<?= htmlspecialchars($_POST['course_name'] ?? '') ?>"
                                required
                            >
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                Save Course
                            </button>

                            <a href="<?= htmlspecialchars($basePath . '/course') ?>" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
