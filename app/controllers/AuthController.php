
<?php

class AuthController extends Controller
{
    // Show login page and process login
    public function login(): void
    {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($email === '' || $password === '') {
                $error = 'Please enter your email and password.';
            } else {
                $userModel = $this->model('User');
                $user = $userModel->findByEmail($email);

                if ($user && password_verify($password, $user['password'])) {

                    // Block inactive student and instructor accounts
                    if (
                        in_array($user['role'], ['student', 'instructor'], true) &&
                        $user['account_status'] !== 'Active'
                    ) {
                        $error = 'Your account is inactive. Please contact the administrator.';
                    } else {

                        session_regenerate_id(true);

                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['full_name'] = $user['full_name'];
                        $_SESSION['email'] = $user['email'];
                        $_SESSION['role'] = $user['role'];

                        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

if ($user['role'] === 'student') {
    header('Location: ' . $basePath . '/student-attendance');
} elseif ($user['role'] === 'instructor') {
    header('Location: ' . $basePath . '/instructor-attendance');
} else {
    header('Location: ' . $basePath . '/dashboard');
}

exit;
                    }

                } else {
                    $error = 'Invalid email or password.';
                }
            }
        }

        $this->view('auth/login', [
            'title' => 'Login | AttendEase',
            'error' => $error
        ]);
    }

    // Log out the current user
    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

        header('Location: ' . $basePath . '/auth/login');
        exit;
    }
}
