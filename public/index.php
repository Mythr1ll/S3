<?php

require_once dirname(__DIR__) . '/vendor/autoload.php';

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (str_starts_with($class, $prefix)) {
        $file = dirname(__DIR__) . '/src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
});

use App\Controllers\ApiUserController;
use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Core\Router;

session_start();

$router = new Router();

$router->get('/', [HomeController::class, 'index']);
$router->get('/index.php', [HomeController::class, 'index']);
$router->get('/experimentations.php', [HomeController::class, 'experimentations']);
$router->post('/experimentations.php', [HomeController::class, 'experimentations']);
$router->get('/àpropos.php', [HomeController::class, 'àpropos']);
$router->get('/contact.php', [HomeController::class, 'contact']);
$router->post('/contact.php', [HomeController::class, 'contact']);
$router->get('/signin.php', [AuthController::class, 'signin']);
$router->post('/signin.php', [AuthController::class, 'signin']);
$router->get('/signup.php', [AuthController::class, 'signup']);
$router->post('/signup.php', [AuthController::class, 'signup']);
$router->get('/api/users', [ApiUserController::class, 'handle']);
$router->post('/api/users', [ApiUserController::class, 'handle']);
$router->put('/api/users', [ApiUserController::class, 'handle']);
$router->delete('/api/users', [ApiUserController::class, 'handle']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
