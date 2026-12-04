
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

    <style>
        body {
            min-height: 100vh;
            background: #f4f6fb;
            font-family: Arial, sans-serif;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            background: white;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        }

        .brand {
            color: #3457d5;
            font-size: 30px;
            font-weight: bold;
        }

        .login-subtitle {
            color: #777;
            font-size: 14px;
        }

        .form-control {
            padding: 12px;
            border-radius: 9px;
        }

        .btn-login {
            background: #3457d5;
            color: white;
            padding: 12px;
            border-radius: 9px;
            font-weight: bold;
            border: none;
        }

        .btn-login:hover {
            background: #2645b5;
            color: white;
        }

        .footer-text {
            font-size: 12px;
            color: #999;
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="login-card">

        <div class="text-center mb-4">

            <h1 class="brand">AttendEase</h1>

            <p class="login-subtitle">
                College Attendance Monitoring System
            </p>

            <hr>

            <h4 class="fw-bold mt-4">Welcome Back!</h4>

            <p class="text-muted">
                Sign in to access your account.
            </p>

        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="<?= htmlspecialchars($basePath . '/auth/login') ?>"
              method="POST">
              <input
    type="hidden"
    name="csrf_token"
    value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
>

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Email Address
                </label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter your email"
                    autocomplete="username"
                    required
                >

            </div>

            <div class="mb-4">

                <label class="form-label fw-semibold">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >

            </div>

            <button type="submit" class="btn btn-login w-100">
                Sign In
            </button>

        </form>

        <div class="text-center mt-4">

            <p class="footer-text mb-0">
                AttendEase © 2026
            </p>

            <p class="footer-text">
                Secure Attendance Management System
            </p>

        </div>

    </div>

</div>

</body>
</html>
