
<?php

class Controller
{
    // Load a model
    protected function model(string $modelName)
    {
        $modelFile = __DIR__ .
            '/../models/' . $modelName . '.php';

        if (!file_exists($modelFile)) {
            throw new Exception('Model not found: ' . $modelName);
        }

        require_once $modelFile;

        return new $modelName();
    }

    // Load a view
    protected function view(string $viewName, array $data = []): void
    {
        $viewFile = __DIR__ .
            '/../views/' . $viewName . '.php';

        if (!file_exists($viewFile)) {
            throw new Exception('View not found: ' . $viewName);
        }

        extract($data, EXTR_SKIP);

        require $viewFile;
    }

    // Generate or retrieve a CSRF token
    protected function generateCsrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    // Validate submitted CSRF token
    protected function validateCsrfToken(): bool
    {
        $submittedToken = $_POST['csrf_token'] ?? '';
        $sessionToken = $_SESSION['csrf_token'] ?? '';

        return is_string($submittedToken)
            && is_string($sessionToken)
            && $sessionToken !== ''
            && hash_equals($sessionToken, $submittedToken);
    }
}
