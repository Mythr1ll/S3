<?php

namespace App\Models;

use App\Core\Database;

class Notification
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
            SELECT NOTIFICATION.idNotification, NOTIFICATION.sujetNotification,
                   NOTIFICATION.contenuNotification, NOTIFICATION.dateEnvoi,
                   NOTIFICATION.estLue
            FROM NOTIFICATION
            WHERE NOTIFICATION.idUtilisateur = :idUtilisateur
            ORDER BY NOTIFICATION.dateEnvoi DESC";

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