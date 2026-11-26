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
}