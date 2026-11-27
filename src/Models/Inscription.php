<?php

namespace App\Models;

use App\Core\Database;

class Inscription
{
    public function latestForUser(int $idUtilisateur, int $limit = 5): array
    {
        return $this->findForUser($idUtilisateur, $limit);
    }

    public function allForUser(int $idUtilisateur): array
    {
        return $this->findForUser($idUtilisateur);
    }

    public function allForExpe(int $idExpe): array
    {
        $statement = Database::getConnection()->prepare("
            SELECT INSCRIPTION.idInscription, INSCRIPTION.idUtilisateur, INSCRIPTION.idCreneau,
                   INSCRIPTION.statutIncription, INSCRIPTION.dateInscription,
                   RETRIBUTION.valeurRetribution,
                   UTILISATEUR.nomUtilisateur, UTILISATEUR.prenomUtilisateur, UTILISATEUR.emailUtilisateur
            FROM INSCRIPTION
            JOIN CRENEAU ON CRENEAU.idCreneau = INSCRIPTION.idCreneau
            JOIN UTILISATEUR ON UTILISATEUR.idUtilisateur = INSCRIPTION.idUtilisateur
            LEFT JOIN RETRIBUTION ON RETRIBUTION.idInscription = INSCRIPTION.idInscription
            WHERE CRENEAU.idExpe = :idExpe
            ORDER BY INSCRIPTION.dateInscription DESC
        ");
        $statement->execute(['idExpe' => $idExpe]);
        return $statement->fetchAll();
    }

    private function findForUser(int $idUtilisateur, ?int $limit = null): array
    {
        $sql = "
            SELECT INSCRIPTION.statutIncription, CRENEAU.idExpe
            FROM INSCRIPTION
            JOIN CRENEAU ON CRENEAU.idCreneau = INSCRIPTION.idCreneau
            WHERE INSCRIPTION.idUtilisateur = :idUtilisateur
            ORDER BY INSCRIPTION.dateInscription DESC";

        if ($limit !== null) {
            $sql .= " LIMIT :limit";
        }

        $statement = Database::getConnection()->prepare($sql);
        $statement->bindValue(':idUtilisateur', $idUtilisateur, \PDO::PARAM_INT);

        if ($limit !== null) {
            $statement->bindValue(':limit', $limit, \PDO::PARAM_INT);
        }

        $statement->execute();
        return $statement->fetchAll();
    }

    public function listForUser(int $idUtilisateur): array
    {
        $statement = Database::getConnection()->prepare("
            SELECT EXPERIMENTATION.idExpe, EXPERIMENTATION.nomExpe,
                INSCRIPTION.statutIncription,
                CRENEAU.dateDebutCreneau, CRENEAU.dateFinCreneau
            FROM INSCRIPTION
            JOIN CRENEAU ON CRENEAU.idCreneau = INSCRIPTION.idCreneau
            JOIN EXPERIMENTATION ON EXPERIMENTATION.idExpe = CRENEAU.idExpe
            WHERE INSCRIPTION.idUtilisateur = :idUtilisateur
            ORDER BY CRENEAU.dateDebutCreneau
        ");
        $statement->execute(['idUtilisateur' => $idUtilisateur]);
        return $statement->fetchAll();
    }

    public function create(int $idUtilisateur, int $idCreneau): int
    {
        $pdo = Database::getConnection();
        $statement = $pdo->prepare("
            INSERT INTO INSCRIPTION (idUtilisateur, idCreneau, statutIncription, dateInscription)
            VALUES (:idUtilisateur, :idCreneau, 'En attente', NOW())
        ");
        $statement->execute([
            'idUtilisateur' => $idUtilisateur,
            'idCreneau'     => $idCreneau,
        ]);
        return (int) $pdo->lastInsertId();
    }

    // Pour empêcher quelqu'un de s'inscrire deux fois à la même expérimentation
    public function existsForUserAndExpe(int $idUtilisateur, int $idExpe): bool
    {
        $statement = Database::getConnection()->prepare("
            SELECT COUNT(*)
            FROM INSCRIPTION
            JOIN CRENEAU ON CRENEAU.idCreneau = INSCRIPTION.idCreneau
            WHERE INSCRIPTION.idUtilisateur = :idUtilisateur
            AND CRENEAU.idExpe = :idExpe
        ");
        $statement->execute(['idUtilisateur' => $idUtilisateur, 'idExpe' => $idExpe]);
        return (int) $statement->fetchColumn() > 0;
    }

    public function creneauxForExpe(int $idExpe): array
    {
        $statement = Database::getConnection()->prepare("
            SELECT * FROM CRENEAU WHERE idExpe = :idExpe
        ");
        $statement->execute(['idExpe' => $idExpe]);
        return $statement->fetchAll();
    }
}