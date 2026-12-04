<?php
declare(strict_types=1);
// minor polish

require __DIR__ . '/../vendor/autoload.php';

use App\Router;

// Simple front controller
$router = new Router();
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);