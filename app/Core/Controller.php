<?php
namespace App\Core;

class Controller {
    protected function view(string $template, array $data = []): void {
        extract($data, EXTR_SKIP);
        $viewFile = __DIR__ . '/../Views/' . $template . '.php';
        $layout   = __DIR__ . '/../Views/layout.php';
        if (!file_exists($viewFile)) {
            throw new \RuntimeException("View $template not found");
        }
        include $layout;
    }

    protected function redirect(string $path): void {
        header('Location: ' . $path);
        exit;
    }
}
