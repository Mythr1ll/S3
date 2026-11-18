<?php

namespace App\Controllers;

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

            if ($method === 'GET') {
                $this->answer(200, (new User())->allActive());
            }

            if ($method === 'POST') {
                $data = json_decode(file_get_contents('php://input'), true);
                if (!is_array($data)) {
                    $this->answer(400, ['erreur' => 'JSON invalide']);
                }

                foreach (['nomUtilisateur', 'prenomUtilisateur', 'emailUtilisateur', 'mdpUtilisateur'] as $field) {
                    if (!isset($data[$field]) || trim((string) $data[$field]) === '') {
                        $this->answer(400, ['erreur' => "Champ manquant : $field"]);
                    }
                }

                if (!filter_var($data['emailUtilisateur'], FILTER_VALIDATE_EMAIL)) {
                    $this->answer(400, ['erreur' => 'Email invalide']);
                }

                $id = (new User())->create([
                    'nomUtilisateur' => trim($data['nomUtilisateur']),
                    'prenomUtilisateur' => trim($data['prenomUtilisateur']),
                    'emailUtilisateur' => trim($data['emailUtilisateur']),
                    'password_hash' => password_hash($data['mdpUtilisateur'], PASSWORD_DEFAULT),
                ]);
                $this->answer(201, ['message' => 'Utilisateur créé', 'id' => $id]);
            }

            if ($method === 'PUT') {
                $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
                $data = json_decode(file_get_contents('php://input'), true);
                if (!$id || !is_array($data)) {
                    $this->answer(400, ['erreur' => 'ID ou JSON invalide']);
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
