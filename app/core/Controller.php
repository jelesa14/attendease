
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
}
