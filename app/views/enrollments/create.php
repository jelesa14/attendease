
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
        }

        .form-card {
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            max-width: 750px;
            margin: 35px auto;
            box-shadow: 0 2px 10px rgba(0,0,0,.05);
        }

        .form-label {
            font-weight: 600;
            color: #344054;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="form-card">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Enroll Student</h3>
                <p class="text-muted mb-0">
                    Assign a student to a subject and section.
                </p>
            </div>

            <a href="<?= htmlspecialchars($basePath . '/enrollment') ?>"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Back
            </a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (empty($students) || empty($subjects) || empty($sections)): ?>

            <div class="alert alert-warning">
                You need at least one active student, one subject, and one section before creating an enrollment.
            </div>

        <?php else: ?>

            <form method="POST"
                  action="<?= htmlspecialchars($basePath . '/enrollment/store') ?>">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                >

                <div class="mb-3">
                    <label class="form-label">Student</label>

                    <select name="student_id" class="form-select" required>
                        <option value="">Select Student</option>

                        <?php foreach ($students as $student): ?>
                            <option
                                value="<?= (int) $student['id'] ?>"
                                <?= (($_POST['student_id'] ?? '') == $student['id']) ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($student['full_name']) ?>
                                (<?= htmlspecialchars($student['email']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Subject</label>

                    <select name="subject_id" class="form-select" required>
                        <option value="">Select Subject</option>

                        <?php foreach ($subjects as $subject): ?>
                            <option
                                value="<?= (int) $subject['id'] ?>"
                                <?= (($_POST['subject_id'] ?? '') == $subject['id']) ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($subject['subject_code']) ?>
                                - <?= htmlspecialchars($subject['subject_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label">Section</label>

                    <select name="section_id" class="form-select" required>
                        <option value="">Select Section</option>

                        <?php foreach ($sections as $section): ?>
                            <option
                                value="<?= (int) $section['id'] ?>"
                                <?= (($_POST['section_id'] ?? '') == $section['id']) ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($section['section_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-person-check me-1"></i>
                        Save Enrollment
                    </button>

                    <a href="<?= htmlspecialchars($basePath . '/enrollment') ?>"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>

            </form>

        <?php endif; ?>

    </div>
</div>

</body>
</html>
