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
$router->get('/mesExpeParticipant.php', [HomeController::class,'mesExpeParticipant']);
$router->get('/àpropos.php', [HomeController::class, 'about']);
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

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$publicDir = realpath(__DIR__);
$targetFile = realpath(__DIR__ . '/' . ltrim($requestPath, '/'));

if (
    $requestPath !== '/'
    && $requestPath !== '/index.php'
    && $publicDir !== false
    && $targetFile !== false
    && str_starts_with($targetFile, $publicDir . DIRECTORY_SEPARATOR)
    && is_file($targetFile)
) {
    $ext = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    $mimeTypes = [
        'css' => 'text/css; charset=utf-8',
        'js' => 'application/javascript; charset=utf-8',
        'svg' => 'image/svg+xml',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'webp' => 'image/webp',
        'woff2' => 'font/woff2',
    ];
    if (isset($mimeTypes[$ext])) {
        header('Content-Type: ' . $mimeTypes[$ext]);
    }
    readfile($targetFile);
    exit;
}

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
