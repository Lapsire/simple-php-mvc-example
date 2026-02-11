<?php

namespace App\ViewComponents;

abstract class BaseComponent
{
    protected function renderView(string $viewPath, array $data = []): string
    {
        extract($data);
        ob_start();
        require dirname(__DIR__) . '/views/components/' . $viewPath . '.php';
        return ob_get_clean();
    }

    abstract public function render(): string;
}

?>