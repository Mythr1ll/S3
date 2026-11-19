<?php

namespace App\Models;

use App\Core\Database;

class Experimentation
{
    public function latestOpen(int $limit = 3): array
    {
        $sql = "
            SELECT EXPERIMENTATION.idExpe, EXPERIMENTATION.nomExpe, EXPERIMENTATION.descExpe,
                (
                    SELECT COALESCE(SUM(CRENEAU.maxParticipantCreneau), 0) FROM CRENEAU
                    WHERE CRENEAU.idExpe = EXPERIMENTATION.idExpe AND CRENEAU.dateFinCreneau > NOW()
                ) - (
                    SELECT COUNT(*) FROM INSCRIPTION
                    JOIN CRENEAU ON CRENEAU.idCreneau = INSCRIPTION.idCreneau
                    WHERE CRENEAU.idExpe = EXPERIMENTATION.idExpe
                      AND CRENEAU.dateFinCreneau > NOW()
                      AND INSCRIPTION.statutIncription IN ('Acceptée', 'En attente')
                ) AS placesRestantes
            FROM EXPERIMENTATION
            WHERE EXPERIMENTATION.statutExpe = 'En cours'
            ORDER BY EXPERIMENTATION.dateDebutExpe DESC
            LIMIT :limit";

        $statement = Database::getConnection()->prepare($sql);
        $statement->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetchAll();
    }
}
