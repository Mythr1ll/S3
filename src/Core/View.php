<?php

namespace App\Core;

class View
{
    public static function render(string $view, array $data = [], bool $withLayout = true): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = dirname(__DIR__) . '/Views/pages/' . $view . '.php';

        if (!is_file($viewFile)) {
            throw new \RuntimeException("Vue introuvable : $view");
        }

        if (!$withLayout) {
            require $viewFile;
            return;
        }

        require dirname(__DIR__) . '/Views/layout/header.php';
        require $viewFile;
        require dirname(__DIR__) . '/Views/layout/footer.php';
    }
}
