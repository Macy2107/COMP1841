<?php
namespace App\Core;

class Controller
{
    protected function renderView(string $path, array $data = []): void
    {
        extract($data, EXTR_SKIP);

        $viewFile = dirname(__DIR__) . '/Views/' . $path . '.php';
        if (!is_file($viewFile)) {
            http_response_code(500);
            exit('View not found: ' . htmlspecialchars($path, ENT_QUOTES, 'UTF-8'));
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require dirname(__DIR__) . '/Views/layout/main.php';
    }
