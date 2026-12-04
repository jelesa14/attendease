
<?php
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Section | AttendEase</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <h3 class="fw-bold mb-2">Edit Section</h3>

                    <p class="text-muted mb-4">
                        Update the section name or assigned course.
                    </p>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <form
                        action="<?= htmlspecialchars($basePath . '/section/update/' . (int) $section['id']) ?>"
                        method="POST"
                    >

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                        >

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Section Name
                            </label>

                            <input
                                type="text"
                                name="section_name"
                                class="form-control"
                                value="<?= htmlspecialchars($section['section_name']) ?>"
                                required
                            >

                        </div>

                        <div class="mb-4">

                            <label class="form-label fw-semibold">
                                Select Course
                            </label>

                            <select name="course_id" class="form-select" required>

                                <option value="">Choose a course</option>

                                <?php foreach ($courses as $course): ?>

                                    <option
                                        value="<?= (int)$course['id'] ?>"
                                        <?= ((int)$section['course_id'] === (int)$course['id']) ? 'selected' : '' ?>
                                    >
                                        <?= htmlspecialchars($course['course_code'] . ' - ' . $course['course_name']) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <div class="d-flex gap-2">

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i>
                                Update Section
                            </button>

                            <a
                                href="<?= htmlspecialchars($basePath . '/section') ?>"
                                class="btn btn-outline-secondary"
                            >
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
