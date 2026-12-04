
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

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
        }

        .form-card {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
            max-width: 850px;
            margin: 30px auto;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="form-card">

        <h3 class="fw-bold mb-1">Add Class Schedule</h3>
        <p class="text-muted mb-4">Enter the details for the new class schedule.</p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST"
              action="<?= htmlspecialchars($basePath . '/class-schedule/store') ?>">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
            >

            <div class="mb-3">
                <label class="form-label fw-semibold">Subject</label>
                <select name="subject_id" class="form-select" required>
                    <option value="">Select Subject</option>

                    <?php foreach ($subjects as $subject): ?>
                        <option value="<?= $subject['id'] ?>"
                            <?= (($_POST['subject_id'] ?? '') == $subject['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($subject['subject_code'] . ' - ' . $subject['subject_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Section</label>
                <select name="section_id" class="form-select" required>
                    <option value="">Select Section</option>

                    <?php foreach ($sections as $section): ?>
                        <option value="<?= $section['id'] ?>"
                            <?= (($_POST['section_id'] ?? '') == $section['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($section['section_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Instructor</label>
                <select name="instructor_id" class="form-select" required>
                    <option value="">Select Instructor</option>

                    <?php foreach ($instructors as $instructor): ?>
                        <option value="<?= $instructor['id'] ?>"
                            <?= (($_POST['instructor_id'] ?? '') == $instructor['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($instructor['full_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Day of Week</label>
                <select name="day_of_week" class="form-select" required>
                    <option value="">Select Day</option>

                    <?php
                    $days = [
                        'Monday', 'Tuesday', 'Wednesday',
                        'Thursday', 'Friday', 'Saturday', 'Sunday'
                    ];
                    ?>

                    <?php foreach ($days as $day): ?>
                        <option value="<?= $day ?>"
                            <?= (($_POST['day_of_week'] ?? '') === $day) ? 'selected' : '' ?>>
                            <?= $day ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Start Time</label>
                    <input
                        type="time"
                        name="start_time"
                        class="form-control"
                        value="<?= htmlspecialchars($_POST['start_time'] ?? '') ?>"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">End Time</label>
                    <input
                        type="time"
                        name="end_time"
                        class="form-control"
                        value="<?= htmlspecialchars($_POST['end_time'] ?? '') ?>"
                        required
                    >
                </div>
            </div>

            <?php if (empty($subjects) || empty($sections) || empty($instructors)): ?>
                <div class="alert alert-warning">
                    Please add at least one subject, one section, and one active instructor before creating a schedule.
                </div>
            <?php endif; ?>

            <div class="d-flex gap-2 mt-4">
                <button
                    type="submit"
                    class="btn btn-primary"
                    <?= (empty($subjects) || empty($sections) || empty($instructors)) ? 'disabled' : '' ?>
                >
                    Save Schedule
                </button>

                <a href="<?= htmlspecialchars($basePath . '/class-schedule') ?>"
                   class="btn btn-outline-secondary">
                    Cancel
                </a>
            </div>

        </form>

    </div>
</div>

</body>
</html>
