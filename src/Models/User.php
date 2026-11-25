<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    public function allActive(): array
    {
        $statement = Database::getConnection()->query(
            "SELECT idUtilisateur, nomUtilisateur, prenomUtilisateur, emailUtilisateur,
                    dateNaissance, dateCompte, statutCompte, genreUtilisateur,
                    languePrincipale, specificite, idEquipe,
                    (SELECT GROUP_CONCAT(ROLE.nomRole ORDER BY ROLE.nomRole SEPARATOR ', ')
                     FROM ETRE JOIN ROLE ON ROLE.idRole = ETRE.idRole
                     WHERE ETRE.idUtilisateur = UTILISATEUR.idUtilisateur) AS roles
             FROM UTILISATEUR
             WHERE statutCompte = 'actif'"
        );
        return $statement->fetchAll();
    }

    public function findById(int $id): array|false
    {
        $statement = Database::getConnection()->prepare(
            'SELECT idUtilisateur, nomUtilisateur, prenomUtilisateur, emailUtilisateur,
                    dateNaissance, dateCompte, statutCompte, genreUtilisateur,
                    languePrincipale, specificite, idEquipe
             FROM UTILISATEUR
             WHERE idUtilisateur = :id'
        );
        $statement->execute(['id' => $id]);
        return $statement->fetch();
    }

    public function findByEmail(string $email): array|false
    {
        $statement = Database::getConnection()->prepare(
            'SELECT idUtilisateur, nomUtilisateur, prenomUtilisateur, emailUtilisateur,
                    mdpUtilisateur, statutCompte
             FROM UTILISATEUR
             WHERE emailUtilisateur = :email'
        );
        $statement->execute(['email' => $email]);
        return $statement->fetch();
    }

    public function allTeams(): array
    {
        return Database::getConnection()->query(
            'SELECT idEquipe, NomEquipe FROM EQUIPE_RECHERCHE ORDER BY NomEquipe'
        )->fetchAll();
    }

    public function create(array $data): int
    {
        $connection = Database::getConnection();
        $lockName = 's3_user_id';
        $lock = $connection->prepare('SELECT GET_LOCK(:name, 5)');
        $lock->execute(['name' => $lockName]);

        if ((int) $lock->fetchColumn() !== 1) {
            throw new \RuntimeException('Impossible de réserver un identifiant. Réessayez.');
        }

        try {
            $connection->beginTransaction();
            $userId = (int) $connection->query(
                'SELECT COALESCE(MAX(idUtilisateur), 0) + 1 FROM UTILISATEUR'
            )->fetchColumn();

            if ($userId > 32767) {
                throw new \RuntimeException('La limite de comptes est atteinte.');
            }

            $statement = $connection->prepare(
                "INSERT INTO UTILISATEUR
                 (idUtilisateur, nomUtilisateur, prenomUtilisateur, emailUtilisateur, mdpUtilisateur,
                  dateNaissance, dateCompte, statutCompte, genreUtilisateur, languePrincipale, specificite, idEquipe)
                 VALUES (:id, :nom, :prenom, :email, :mdp, :naissance, NOW(), 'actif', :genre, :langue, :specificite, :equipe)"
            );
            $statement->execute([
                'id' => $userId,
                'nom' => $data['lastname'] ?? $data['nomUtilisateur'],
                'prenom' => $data['firstname'] ?? $data['prenomUtilisateur'],
                'email' => $data['email'] ?? $data['emailUtilisateur'],
                'mdp' => $data['password_hash'],
                'naissance' => $data['dateNaissance'] ?? $data['birth_date'] ?? null,
                'genre' => $data['genreUtilisateur'] ?? $data['gender'] ?? null,
                'langue' => $data['languePrincipale'] ?? $data['language'] ?? null,
                'specificite' => $data['specificite'] ?? null,
                'equipe' => $data['idEquipe'] ?? $data['team_id'] ?? null,
            ]);
            $this->replaceRole($connection, $userId, $data['role'] ?? 'Enseignant-chercheur');
            $connection->commit();

            return $userId;
        } catch (\Throwable $exception) {
            if ($connection->inTransaction()) {
                $connection->rollBack();
            }
            throw $exception;
        } finally {
            $release = $connection->prepare('SELECT RELEASE_LOCK(:name)');
            $release->execute(['name' => $lockName]);
        }
    }

    public function update(int $id, array $data): bool
    {
        $statement = Database::getConnection()->prepare(
            'UPDATE UTILISATEUR
             SET nomUtilisateur = :nom, prenomUtilisateur = :prenom,
                 emailUtilisateur = :email, dateNaissance = :naissance,
                 genreUtilisateur = :genre, languePrincipale = :langue,
                 specificite = :specificite, idEquipe = :equipe
             WHERE idUtilisateur = :id'
        );
        return $statement->execute([
            'nom' => $data['nomUtilisateur'],
            'prenom' => $data['prenomUtilisateur'],
            'email' => $data['emailUtilisateur'],
            'naissance' => $data['dateNaissance'] ?? null,
            'genre' => $data['genreUtilisateur'] ?? null,
            'langue' => $data['languePrincipale'] ?? null,
            'specificite' => $data['specificite'] ?? null,
            'equipe' => $data['idEquipe'] ?? null,
            'id' => $id,
        ]);
    }

    public function getRole(int $id): ?string
    {
        return $this->getRoles($id)[0] ?? null;
    }

    public function getRoles(int $id): array
    {
        $statement = Database::getConnection()->prepare(
              'SELECT ROLE.nomRole
               FROM ETRE
               JOIN ROLE ON ROLE.idRole = ETRE.idRole
               JOIN UTILISATEUR ON UTILISATEUR.idUtilisateur = ETRE.idUtilisateur
               WHERE ETRE.idUtilisateur = :id AND UTILISATEUR.statutCompte = \'actif\'
             ORDER BY ROLE.nomRole'
        );
        $statement->execute(['id' => $id]);
        return array_column($statement->fetchAll(), 'nomRole');
    }

    public function setRole(int $id, string $role): void
    {
        $connection = Database::getConnection();
        $connection->beginTransaction();

        try {
            $this->replaceRole($connection, $id, $role);
            $connection->commit();
        } catch (\Throwable $exception) {
            if ($connection->inTransaction()) {
                $connection->rollBack();
            }
            throw $exception;
        }
    }

    private function replaceRole(\PDO $connection, int $userId, string $role): void
    {
        $userStatement = $connection->prepare(
            "SELECT idUtilisateur FROM UTILISATEUR
             WHERE idUtilisateur = :id AND statutCompte = 'actif'"
        );
        $userStatement->execute(['id' => $userId]);
        if ($userStatement->fetchColumn() === false) {
            throw new \InvalidArgumentException('Utilisateur introuvable ou compte inactif.');
        }

        $roleStatement = $connection->prepare('SELECT idRole FROM ROLE WHERE nomRole = :role');
        $roleStatement->execute(['role' => $role]);
        $roleId = $roleStatement->fetchColumn();
        if ($roleId === false) {
            throw new \InvalidArgumentException('Rôle inexistant.');
        }

        $deleteStatement = $connection->prepare('DELETE FROM ETRE WHERE idUtilisateur = :id');
        $deleteStatement->execute(['id' => $userId]);

        $insertStatement = $connection->prepare(
            'INSERT INTO ETRE (idUtilisateur, idRole) VALUES (:userId, :roleId)'
        );
        $insertStatement->execute(['userId' => $userId, 'roleId' => $roleId]);
    }

    public function deactivate(int $id): bool
    {
        $statement = Database::getConnection()->prepare(
            "UPDATE UTILISATEUR SET statutCompte = 'supprimé'
             WHERE idUtilisateur = :id AND statutCompte = 'actif'"
        );
        $statement->execute(['id' => $id]);
        return $statement->rowCount() > 0;
    }
}
