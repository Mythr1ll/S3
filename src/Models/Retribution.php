<?php

namespace App\Models;

use App\Core\Database;

class Retribution
{
    public function findByInscription(int $idInscription): array|false
    {
        $statement = Database::getConnection()->prepare(
            'SELECT r.idRetribution, r.statutEnvoi, r.valeurRetribution, r.idInscription,
                    i.idExpe, i.idUtilisateur
             FROM RETRIBUTION r
             JOIN INSCRIPTION i ON i.idInscription = r.idInscription
             WHERE r.idInscription = :idInscription'
        );
        $statement->execute(['idInscription' => $idInscription]);
        return $statement->fetch();
    }

    public function findByExpe(int $idExpe): array
    {
        $statement = Database::getConnection()->prepare(
            'SELECT r.idRetribution, r.statutEnvoi, r.valeurRetribution, r.idInscription,
                    i.idExpe, i.idUtilisateur, i.dateInscription,
                    u.nomUtilisateur, u.prenomUtilisateur, u.emailUtilisateur,
                    e.nomExpe
             FROM RETRIBUTION r
             JOIN INSCRIPTION i ON i.idInscription = r.idInscription
             JOIN UTILISATEUR u ON u.idUtilisateur = i.idUtilisateur
             JOIN EXPERIMENTATION e ON e.idExpe = i.idExpe
             WHERE i.idExpe = :idExpe
             ORDER BY r.idRetribution DESC'
        );
        $statement->execute(['idExpe' => $idExpe]);
        return $statement->fetchAll();
    }

    public function findByUser(int $idUtilisateur): array
    {
        $statement = Database::getConnection()->prepare(
            'SELECT r.idRetribution, r.statutEnvoi, r.valeurRetribution, r.idInscription,
                    i.idExpe, i.dateInscription,
                    e.nomExpe
             FROM RETRIBUTION r
             JOIN INSCRIPTION i ON i.idInscription = r.idInscription
             JOIN EXPERIMENTATION e ON e.idExpe = i.idExpe
             WHERE i.idUtilisateur = :idUtilisateur
             ORDER BY r.idRetribution DESC'
        );
        $statement->execute(['idUtilisateur' => $idUtilisateur]);
        return $statement->fetchAll();
    }

    public function create(int $idInscription, float $valeur): int
    {
        $connection = Database::getConnection();
        $statement = $connection->prepare(
            'INSERT INTO RETRIBUTION (statutEnvoi, valeurRetribution, idInscription)
             VALUES (0, :valeur, :idInscription)'
        );
        $statement->execute([
            'valeur' => $valeur,
            'idInscription' => $idInscription,
        ]);
        return (int) $connection->lastInsertId();
    }

    public function update(int $idRetribution, float $valeur): bool
    {
        $statement = Database::getConnection()->prepare(
            'UPDATE RETRIBUTION SET valeurRetribution = :valeur
             WHERE idRetribution = :id'
        );
        $statement->execute(['valeur' => $valeur, 'id' => $idRetribution]);
        return $statement->rowCount() > 0;
    }

    public function updateStatus(int $idRetribution, int $statutEnvoi): bool
    {
        $statement = Database::getConnection()->prepare(
            'UPDATE RETRIBUTION SET statutEnvoi = :statut
             WHERE idRetribution = :id'
        );
        $statement->execute(['statut' => $statutEnvoi, 'id' => $idRetribution]);
        return $statement->rowCount() > 0;
    }

    public function getStatsByExpe(int $idExpe): array
    {
        $statement = Database::getConnection()->prepare(
            'SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN r.statutEnvoi = 1 THEN 1 ELSE 0 END) as sent,
                SUM(CASE WHEN r.statutEnvoi = 2 THEN 1 ELSE 0 END) as paid,
                SUM(CASE WHEN r.statutEnvoi = 0 THEN 1 ELSE 0 END) as pending,
                SUM(r.valeurRetribution) as totalAmount,
                SUM(CASE WHEN r.statutEnvoi = 2 THEN r.valeurRetribution ELSE 0 END) as paidAmount
             FROM RETRIBUTION r
             JOIN INSCRIPTION i ON i.idInscription = r.idInscription
             WHERE i.idExpe = :idExpe'
        );
        $statement->execute(['idExpe' => $idExpe]);
        return $statement->fetch();
    }
}