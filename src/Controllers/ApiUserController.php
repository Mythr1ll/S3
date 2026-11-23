<?php

namespace App\Controllers;

use App\Core\Authorization;
use App\Models\User;
use PDOException;

class ApiUserController
{
    private function answer(int $code, array $data): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function handle(): void
    {
        header('Allow: GET, POST, PUT, DELETE');

        try {
            $method = $_SERVER['REQUEST_METHOD'];
            $roles = Authorization::rolesForCurrentUser();
            if (!in_array('Administrateur', $roles, true)) {
                $authenticated = Authorization::isAuthenticated();
                $this->answer(
                    $authenticated ? 403 : 401,
                    ['erreur' => $authenticated ? 'Accès réservé aux administrateurs' : 'Authentification requise']
                );
            }

            if ($method === 'GET') {
                $this->answer(200, (new User())->allActive());
            }

            if ($method === 'POST') {
                $data = json_decode(file_get_contents('php://input'), true);
                if (!is_array($data)) {
                    $this->answer(400, ['erreur' => 'JSON invalide']);
                }

                foreach ([
                    'nomUtilisateur', 'prenomUtilisateur', 'emailUtilisateur', 'mdpUtilisateur',
                    'dateNaissance', 'genreUtilisateur', 'languePrincipale', 'idEquipe',
                ] as $field) {
                    if (!isset($data[$field]) || trim((string) $data[$field]) === '') {
                        $this->answer(400, ['erreur' => "Champ manquant : $field"]);
                    }
                }

                if (!filter_var($data['emailUtilisateur'], FILTER_VALIDATE_EMAIL)) {
                    $this->answer(400, ['erreur' => 'Email invalide']);
                }
                if (!filter_var($data['idEquipe'], FILTER_VALIDATE_INT)) {
                    $this->answer(400, ['erreur' => 'Équipe invalide']);
                }
                if (isset($data['nomRole']) && !is_string($data['nomRole'])) {
                    $this->answer(400, ['erreur' => 'Rôle invalide']);
                }

                $id = (new User())->create([
                    'nomUtilisateur' => trim($data['nomUtilisateur']),
                    'prenomUtilisateur' => trim($data['prenomUtilisateur']),
                    'emailUtilisateur' => trim($data['emailUtilisateur']),
                    'password_hash' => password_hash($data['mdpUtilisateur'], PASSWORD_DEFAULT),
                    'dateNaissance' => $data['dateNaissance'],
                    'genreUtilisateur' => $data['genreUtilisateur'],
                    'languePrincipale' => $data['languePrincipale'],
                    'idEquipe' => (int) $data['idEquipe'],
                    'role' => trim($data['nomRole'] ?? 'Enseignant-chercheur'),
                ]);
                $this->answer(201, ['message' => 'Utilisateur créé', 'id' => $id]);
            }

            if ($method === 'PUT') {
                $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
                $data = json_decode(file_get_contents('php://input'), true);
                if (!$id || !is_array($data)) {
                    $this->answer(400, ['erreur' => 'ID ou JSON invalide']);
                }
                $hasRoleChange = array_key_exists('nomRole', $data);
                if ($hasRoleChange) {
                    if (!is_string($data['nomRole']) || trim($data['nomRole']) === '') {
                        $this->answer(400, ['erreur' => 'Rôle invalide']);
                    }
                    (new User())->setRole((int) $id, trim($data['nomRole']));
                    if (count($data) === 1) {
                        $this->answer(200, ['message' => 'Rôle utilisateur modifié']);
                    }
                }
                (new User())->update((int) $id, $data);
                $this->answer(200, ['message' => 'Utilisateur modifié']);
            }

            if ($method === 'DELETE') {
                $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
                if (!$id) {
                    $this->answer(400, ['erreur' => 'ID invalide']);
                }
                if (!(new User())->deactivate((int) $id)) {
                    $this->answer(404, ['erreur' => 'Utilisateur introuvable ou déjà inactif']);
                }
                $this->answer(200, ['message' => 'Compte désactivé']);
            }

            $this->answer(405, ['erreur' => 'Méthode non autorisée']);
        } catch (\InvalidArgumentException $exception) {
            $this->answer(400, ['erreur' => $exception->getMessage()]);
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $this->answer(
                $exception->getCode() === '23000' ? 409 : 500,
                ['erreur' => $exception->getCode() === '23000'
                    ? 'Email déjà utilisé ou contrainte non respectée'
                    : 'Erreur serveur']
            );
        }
    }
}
