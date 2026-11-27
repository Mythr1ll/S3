<?php

namespace App\Models;

use App\Core\Database;

class ModeleExperimentation
{
    public function all(): array
    {
        $statement = Database::getConnection()->prepare(
            'SELECT idModele, nomModele, descModele, statutDefaut, dateDebutDefaut, dateFinDefaut
             FROM MODELE_EXPERIMENTATION
             ORDER BY nomModele'
        );
        $statement->execute();
        return $statement->fetchAll();
    }

    public function findById(int $id): array|false
    {
        $statement = Database::getConnection()->prepare(
            'SELECT idModele, nomModele, descModele, statutDefaut, dateDebutDefaut, dateFinDefaut
             FROM MODELE_EXPERIMENTATION
             WHERE idModele = :id'
        );
        $statement->execute(['id' => $id]);
        return $statement->fetch();
    }

    public function create(array $data): int
    {
        $connection = Database::getConnection();
        $statement = $connection->prepare(
            'INSERT INTO MODELE_EXPERIMENTATION
                (nomModele, descModele, statutDefaut, dateDebutDefaut, dateFinDefaut)
             VALUES (:name, :description, :status, :start, :end)'
        );
        $statement->execute([
            'name' => $data['name'],
            'description' => $data['description'],
            'status' => $data['status'],
            'start' => $data['start'],
            'end' => $data['end'],
        ]);
        return (int) $connection->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $statement = Database::getConnection()->prepare(
            'UPDATE MODELE_EXPERIMENTATION
             SET nomModele = :name, descModele = :description, statutDefaut = :status,
                 dateDebutDefaut = :start, dateFinDefaut = :end
             WHERE idModele = :id'
        );
        $statement->execute([
            'name' => $data['name'],
            'description' => $data['description'],
            'status' => $data['status'],
            'start' => $data['start'],
            'end' => $data['end'],
            'id' => $id,
        ]);
        return $statement->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $statement = Database::getConnection()->prepare(
            'DELETE FROM MODELE_EXPERIMENTATION WHERE idModele = :id'
        );
        $statement->execute(['id' => $id]);
        return $statement->rowCount() > 0;
    }
}