<?php

if (PHP_SAPI === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $file = __DIR__ . $path;
    if ($path !== '/' && is_file($file) && pathinfo($file, PATHINFO_EXTENSION) !== 'php') {
        return false;
    }
}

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

require_once __DIR__ . '/../src/Core/helpers.php';

use App\Controllers\ApiUserController;
use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Core\Router;
use App\Core\I18n;

if (parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) !== '/adminer.php') {
    session_start();
}

// Mode démo local (actif seulement si le fichier ".demo" existe à la racine) : voir src/Core/Demo.php
\App\Core\Demo::boot();

// Initialize i18n (language) - after session_start
I18n::init();

$router = new Router();

$router->get('/', [HomeController::class, 'index']);
$router->get('/index.php', [HomeController::class, 'index']);
$router->get('/mesExpeParticipant.php', [HomeController::class, 'mesExpeParticipant']);
$router->post('/mesExpeParticipant.php', [HomeController::class, 'mesExpeParticipant']);
$router->get('/vueExpeParticipant.php', [HomeController::class, 'vueExpeParticipant']);
$router->post('/vueExpeParticipant.php', [HomeController::class, 'vueExpeParticipant']);
$router->get('/vueStatsParticipant.php', [HomeController::class, 'vueStatsParticipant']);
$router->post('/vueStatsParticipant.php', [HomeController::class, 'vueStatsParticipant']);
$router->get('/experimentations.php', [HomeController::class,'experimentations']);
$router->post('/experimentations.php', [HomeController::class, 'experimentations']);
$router->get('/profilUtilisateur.php', [HomeController::class,'profilUtilisateur']);
$router->get('/editerProfil.php', [HomeController::class, 'editerProfil']);
$router->post('/editerProfil.php', [HomeController::class, 'editerProfil']);
$router->get('/àpropos.php', [HomeController::class, 'about']);
$router->get('/contact.php', [HomeController::class, 'contact']);
$router->post('/contact.php', [HomeController::class, 'contact']);
$router->get('/signin.php', [AuthController::class, 'signin']);
$router->post('/signin.php', [AuthController::class, 'signin']);
$router->get('/signup.php', [AuthController::class, 'signup']);
$router->post('/signup.php', [AuthController::class, 'signup']);
$router->get('/adminer.php', static function (): void {
    require dirname(__DIR__) . '/adminer.php';
});
$router->post('/adminer.php', static function (): void {
    require dirname(__DIR__) . '/adminer.php';
});
$router->get('/api/users', [ApiUserController::class, 'handle']);
$router->post('/api/users', [ApiUserController::class, 'handle']);
$router->put('/api/users', [ApiUserController::class, 'handle']);
$router->delete('/api/users', [ApiUserController::class, 'handle']);

$router->get('/inscriptions.php', static function (): void {
    header('Location: /inscriptionsExpe.php', true, 301);
    exit;
});
$router->get('/inscriptionsExpe.php', [HomeController::class, 'inscriptionsExpe']);
$router->post('/inscriptionsExpe.php', [HomeController::class, 'inscriptionsExpe']);
$router->get('/utilisateurs.php', [HomeController::class, 'utilisateurs']);
$router->get('/admin.php', [HomeController::class, 'admin']);
$router->get('/logout.php', [AuthController::class, 'signout']);
$router->get('/parametres.php', [HomeController::class, 'parametres']);
$router->post('/parametres.php', [HomeController::class, 'parametres']);
$router->get('/mentionslegal.php', [HomeController::class, 'mentionsLegal']);
$router->get('/planning.php', [HomeController::class, 'planning']);
$router->get('/gestionExpe.php', [HomeController::class, 'gestionExpe']);
$router->post('/gestionExpe.php', [HomeController::class, 'gestionExpe']);
$router->get('/participantsExpe.php', [HomeController::class, 'participantsExpe']);
$router->post('/participantsExpe.php', [HomeController::class, 'participantsExpe']);
$router->get('/documents.php', [HomeController::class, 'documents']);
$router->post('/documents.php', [HomeController::class, 'documents']);

$router->get('/consentement.php', [HomeController::class, 'consentement']);
$router->post('/consentement.php', [HomeController::class, 'consentement']);
$router->get('/consentementsExpe.php', [HomeController::class, 'consentementsExpe']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);