<?php 

use App\Core\Router;
use App\Helpers\Logger\FileLogger;

// Import autoloader
require_once dirname(__DIR__) . '/vendor/autoload.php';

// Loading configuration
require_once dirname(__DIR__) . '/app/Core/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$logger = new FileLogger();

$router = new Router();

require_once dirname(__DIR__) . '/app/routes.php';

$router->run();

?>