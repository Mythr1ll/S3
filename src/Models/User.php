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
                    languePrincipale, specificite, idEquipe
             FROM UTILISATEUR
             WHERE statutCompte = 'actif'"
        );
        return $statement->fetchAll();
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

    public function create(array $data): int
    {
        $statement = Database::getConnection()->prepare(
            "INSERT INTO UTILISATEUR
             (nomUtilisateur, prenomUtilisateur, emailUtilisateur, mdpUtilisateur, dateCompte, statutCompte)
             VALUES (:nom, :prenom, :email, :mdp, NOW(), 'actif')"
        );
        $statement->execute([
            'nom' => $data['lastname'] ?? $data['nomUtilisateur'],
            'prenom' => $data['firstname'] ?? $data['prenomUtilisateur'],
            'email' => $data['email'] ?? $data['emailUtilisateur'],
            'mdp' => $data['password_hash'],
        ]);
        return (int) Database::getConnection()->lastInsertId();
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
