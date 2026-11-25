<?php

namespace App\Core;

use App\Models\User;

class Authorization
{
    public static function rolesForCurrentUser(): array
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        // Mode démo : rôles simulés en session, sans base de données
        if (Demo::enabled() && isset($_SESSION['roles'])) {
            return $_SESSION['roles'];
        }

        $userId = (int) ($_SESSION['idUtilisateur'] ?? 0);
        if ($userId < 1) {
            $_SESSION['roles'] = [];
            return [];
        }

        $roles = (new User())->getRoles($userId);
        $_SESSION['roles'] = $roles;
        return $roles;
    }

    public static function isAuthenticated(): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        return (int) ($_SESSION['idUtilisateur'] ?? 0) > 0;
    }

    public static function denyPageAccess(): void
    {
        $authenticated = self::isAuthenticated();
        http_response_code($authenticated ? 403 : 401);
        echo $authenticated
            ? '<h1>403</h1><p>Vous n’avez pas le rôle requis pour accéder à cette page.</p>'
            : '<h1>401</h1><p>Connectez-vous pour accéder à cette page.</p>';
    }
}