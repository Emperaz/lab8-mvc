<?php

class Controller
{
    protected function render(string $view, array $data = []): void
    {
        extract($data);
        $viewFile = __DIR__ . '/../Views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            die("Представление $view не найдено");
        }
        require __DIR__ . '/../Views/layout_header.php';
        require $viewFile;
        require __DIR__ . '/../Views/layout_footer.php';
    }

    protected function redirect(string $url): void
    {
        header("Location: $url");
        exit;
    }
}