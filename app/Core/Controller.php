<?php

namespace App\Core;

use App\Helpers\Logger\ILogger;

abstract class Controller 
{
    protected ILogger $logger;

    public function __construct(ILogger $logger)
    {
        $this->logger = $logger;
    }

    protected function render(string $view, array $data = []): void
    {
        // Make the variables accessibles by the views
        extract($data);

        $basePath = dirname(__DIR__) . '/views/';

        $viewFile = $basePath . $view . '.php';

        if (!file_exists($viewFile)) {
            $this->logger->logError("View not found : " . $viewFile);
            throw new \Exception("View not found : $viewFile");
        }

        // Layout
        require $basePath . 'layout/header.php';

        require $viewFile;

        require $basePath . 'layout/footer.php';
    }

    protected function redirect(string $url): void
    {
        if (strpos($url, '/') === 0) {
            $url = BASE_URL . $url;
        }
        
        $this->logger->logInfo('Redirection : ' . $url);
        header('Location: ' . $url);
        exit;
    }

    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function post(string $key, mixed $default = null): mixed
    {
        return $_POST[$key] ?? $default;
    }

    protected function get(string $key, mixed $default = null): mixed
    {
        return $_GET[$key] ?? $default;
    }

    protected function getReferer(string $default): string
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        return !empty($referer) ? $referer : $default;
    }

}

?>