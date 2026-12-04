
<?php
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($title) ?></title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet"
    >

    <style>
        body {
            background: #f4f6fb;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #172554;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 15px;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 40px;
            padding-left: 12px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 13px 15px;
            margin-bottom: 8px;
            border-radius: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #3457d5;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .stat-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 22px;
        }

        .welcome-text {
            color: #64748b;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar">

        <div class="brand">
            <i class="bi bi-mortarboard-fill"></i>
            AttendEase
        </div>

        <small class="text-uppercase text-secondary px-3">
            Main Menu
        </small>

        <a href="<?= htmlspecialchars($basePath . '/dashboard') ?>"
           class="active">
            <i class="bi bi-grid me-2"></i>
            Dashboard
        </a>

        <a href="<?= htmlspecialchars($basePath . '/student') ?>">
            <i class="bi bi-people me-2"></i>
            Students
        </a>

        <a href="<?= htmlspecialchars($basePath . '/instructor') ?>">
            <i class="bi bi-person-badge me-2"></i>
            Instructors
        </a>

        <a href="<?= htmlspecialchars($basePath . '/course') ?>">
            <i class="bi bi-book me-2"></i>
            Courses
        </a>

        <a href="<?= htmlspecialchars($basePath . '/section') ?>">
            <i class="bi bi-diagram-3 me-2"></i>
            Sections
        </a>

        <a href="<?= htmlspecialchars($basePath . '/subject') ?>">
            <i class="bi bi-journal-bookmark me-2"></i>
            Subjects
        </a>

        <a href="<?= htmlspecialchars($basePath . '/class-schedule') ?>">
            <i class="bi bi-calendar-week me-2"></i>
            Class Schedules
        </a>

        <a href="<?= htmlspecialchars($basePath . '/enrollment') ?>">
            <i class="bi bi-person-check me-2"></i>
            Student Enrollments
        </a>

        <a href="<?= htmlspecialchars($basePath . '/instructor-attendance') ?>">
            <i class="bi bi-clipboard-check me-2"></i>
            Instructor Attendance
        </a>

        <!-- Admin Attendance Monitoring -->
        <a href="<?= htmlspecialchars($basePath . '/attendance') ?>">
            <i class="bi bi-calendar-check me-2"></i>
            Attendance
        </a>

       <a href="<?= htmlspecialchars($basePath . '/attendance-reports') ?>">
    <i class="bi bi-journal-text me-2"></i>
    Reports
</a>

        <hr class="border-secondary">
<form action="<?= htmlspecialchars($basePath . '/auth/logout') ?>"
      method="POST">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
    >

    <button
        type="submit"
        class="btn w-100 text-start text-light"
        style="padding: 13px 15px; border: none; background: transparent;"
    >
        <i class="bi bi-box-arrow-right me-2"></i>
        Logout
    </button>

</form>

    </aside>

    <!-- Main Content -->
    <main class="main-content">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h2 class="fw-bold mb-1">Dashboard</h2>

                <p class="welcome-text mb-0">
                    Welcome back,
                    <?= htmlspecialchars($full_name) ?>!
                </p>
            </div>

            <div class="text-end">
                <span class="badge bg-primary px-3 py-2">
                    <?= htmlspecialchars(ucfirst($role)) ?>
                </span>
            </div>

        </div>

        <!-- Statistics -->
        <div class="row g-4 mb-4">

            <!-- Total Students -->
            <div class="col-md-6 col-xl-3">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center gap-3">

                        <div class="stat-icon bg-primary-subtle text-primary">
                            <i class="bi bi-people-fill"></i>
                        </div>

                        <div>
                            <p class="text-muted mb-1">Total Students</p>
                            <h3 class="fw-bold mb-0">
                                <?= number_format($totalStudents) ?>
                            </h3>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Instructors -->
            <div class="col-md-6 col-xl-3">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center gap-3">

                        <div class="stat-icon bg-success-subtle text-success">
                            <i class="bi bi-person-badge-fill"></i>
                        </div>

                        <div>
                            <p class="text-muted mb-1">Instructors</p>
                            <h3 class="fw-bold mb-0">
                                <?= number_format($totalInstructors) ?>
                            </h3>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Total Courses -->
            <div class="col-md-6 col-xl-3">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center gap-3">

                        <div class="stat-icon bg-warning-subtle text-warning">
                            <i class="bi bi-book-fill"></i>
                        </div>

                        <div>
                            <p class="text-muted mb-1">Total Courses</p>
                            <h3 class="fw-bold mb-0">
                                <?= number_format($totalCourses) ?>
                            </h3>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Attendance Today -->
            <div class="col-md-6 col-xl-3">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center gap-3">

                        <div class="stat-icon bg-info-subtle text-info">
                            <i class="bi bi-calendar-check-fill"></i>
                        </div>

                        <div>
                            <p class="text-muted mb-1">Attendance Today</p>
                            <h3 class="fw-bold mb-0">
                                <?= number_format($todayAttendance) ?>
                            </h3>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        <!-- Welcome Panel -->
        <div class="card stat-card mb-4">
            <div class="card-body p-4">

                <h4 class="fw-bold">Welcome to AttendEase!</h4>

                <p class="text-muted mb-0">
                    Manage student records, instructors, courses,
                    sections, subjects, class schedules, enrollments,
                    and attendance in one place.
                </p>

            </div>
        </div>

        <!-- Recent Activity -->
        <div class="card stat-card">

            <div class="card-body p-4">

                <h5 class="fw-bold mb-3">
                    Recent Attendance Activity
                </h5>

                <div class="text-center py-5">

                    <i class="bi bi-clipboard-data text-secondary"
                       style="font-size: 45px;"></i>

                    <p class="text-muted mt-3 mb-0">
                        View the Attendance page to monitor all student
                        attendance records.
                    </p>

                    <a
                        href="<?= htmlspecialchars($basePath . '/attendance') ?>"
                        class="btn btn-primary mt-3"
                    >
                        <i class="bi bi-calendar-check me-2"></i>
                        View Attendance
                    </a>

                </div>

            </div>

        </div>

        <p class="text-muted text-center mt-4 small">
            AttendEase © 2026 | College Attendance Monitoring System
        </p>

    </main>

</body>
</html>
