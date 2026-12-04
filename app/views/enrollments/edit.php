
<?php
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Enrollment | AttendEase</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <h3 class="fw-bold mb-2">Edit Enrollment</h3>

                    <p class="text-muted mb-4">
                        Update the student's enrollment information.
                    </p>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <form
                        action="<?= htmlspecialchars($basePath . '/enrollment/update/' . $enrollment['id']) ?>"
                        method="POST"
                    >

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                        >

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Student</label>

                            <select name="student_id" class="form-select" required>
                                <option value="">Select Student</option>

                                <?php foreach ($students as $student): ?>
                                    <option
                                        value="<?= (int) $student['id'] ?>"
                                        <?= (int) $student['id'] === (int) $enrollment['student_id'] ? 'selected' : '' ?>
                                    >
                                        <?= htmlspecialchars($student['full_name']) ?>
                                        (<?= htmlspecialchars($student['email']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Subject</label>

                            <select name="subject_id" class="form-select" required>
                                <option value="">Select Subject</option>

                                <?php foreach ($subjects as $subject): ?>
                                    <option
                                        value="<?= (int) $subject['id'] ?>"
                                        <?= (int) $subject['id'] === (int) $enrollment['subject_id'] ? 'selected' : '' ?>
                                    >
                                        <?= htmlspecialchars($subject['subject_code']) ?>
                                        - <?= htmlspecialchars($subject['subject_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Section</label>

                            <select name="section_id" class="form-select" required>
                                <option value="">Select Section</option>

                                <?php foreach ($sections as $section): ?>
                                    <option
                                        value="<?= (int) $section['id'] ?>"
                                        <?= (int) $section['id'] === (int) $enrollment['section_id'] ? 'selected' : '' ?>
                                    >
                                        <?= htmlspecialchars($section['section_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                Update Enrollment
                            </button>

                            <a
                                href="<?= htmlspecialchars($basePath . '/enrollment') ?>"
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
