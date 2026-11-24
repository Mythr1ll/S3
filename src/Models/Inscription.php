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