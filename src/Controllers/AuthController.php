<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\User;
use PDOException;

class AuthController
{
    public function signin(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            try {
                $user = (new User())->findByEmail($email);

                if (!$user) {
                    $error = 'Aucun utilisateur trouvé avec cette adresse email.';
                } elseif (!password_verify($password, $user['mdpUtilisateur'])) {
                    $error = 'Mot de passe incorrect.';
                } elseif ($user['statutCompte'] !== 'actif') {
                    $error = "Votre compte n'est pas actif.";
                } else {
                    $roles = (new User())->getRoles((int) $user['idUtilisateur']);
                    if ($roles === []) {
                        $error = 'Aucun rôle ne vous est attribué. Contactez un administrateur.';
                    } else {
                        session_regenerate_id(true);
                        $_SESSION['idUtilisateur'] = $user['idUtilisateur'];
                        $_SESSION['nomUtilisateur'] = $user['nomUtilisateur'];
                        $_SESSION['prenomUtilisateur'] = $user['prenomUtilisateur'];
                        $_SESSION['emailUtilisateur'] = $user['emailUtilisateur'];
                        $_SESSION['roles'] = $roles;
                        header('Location: /');
                        exit;
                    }
                }
            } catch (PDOException $exception) {
                error_log($exception->getMessage());
                $error = 'Une erreur est survenue lors de la connexion.';
            }
        }

        View::render('signin', [
            'pageTitle' => 'S3 - Connexion',
            'error' => $error,
            'pageCss' => [
                'signin.css',
                'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css',
            ],
        ]);
    }

    public function signout(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']);
        }
        session_destroy();
        header('Location: /');
        exit;
    }

    public function signup(): void
    {
        $error = '';
        $userModel = new User();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $lastname = trim($_POST['lastname'] ?? '');
            $firstname = trim($_POST['firstname'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            if ($lastname === '' || $firstname === '' || $password === '' || $email === '') {
                $error = 'Tous les champs sont obligatoires.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Adresse email invalide.';
            } else {
                try {
                    $userModel->create([
                        'lastname' => $lastname,
                        'firstname' => $firstname,
                        'email' => $email,
                        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                        'role' => 'Participant',
                    ]);
                    header('Location: /signin.php?registered=1');
                    exit;
                } catch (\Throwable $exception) {
                    error_log($exception->getMessage());
                    $error = $exception->getCode() === '23000'
                        ? 'Cette adresse email est déjà utilisée.'
                        : 'Erreur lors de la création du compte.';
                }
            }
        }

        View::render('signup', [
            'pageTitle' => 'S3 - Inscription',
            'error' => $error,
            'pageCss' => [
                'signup.css',
                'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css',
            ],
        ]);
    }
}
