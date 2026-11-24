<?php

namespace App\Models;

use App\Core\Database;

class Experimentation
{
    public function latestOpen(int $limit = 3): array
    {
        return $this->findOpen($limit);
    }

    public function allOpen(): array
    {
        return $this->findOpen();
    }

    private function findOpen(?int $limit = null): array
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
            ORDER BY EXPERIMENTATION.dateDebutExpe DESC";

        if ($limit !== null) {
            $sql .= " LIMIT :limit";
        }

        $statement = Database::getConnection()->prepare($sql);

        if ($limit !== null) {
            $statement->bindValue(':limit', $limit, \PDO::PARAM_INT);
        }

        $statement->execute();
        return $statement->fetchAll();
    }

    public function allForOwner(int $ownerId): array
    {
        $statement = Database::getConnection()->prepare(
            'SELECT idExpe, nomExpe, descExpe, statutExpe, dateDebutExpe, dateFinExpe, idUtilisateur
             FROM EXPERIMENTATION
             WHERE idUtilisateur = :owner
             ORDER BY dateDebutExpe DESC, idExpe DESC'
        );
        $statement->execute(['owner' => $ownerId]);
        return $statement->fetchAll();
    }

    public function findForOwner(int $id, int $ownerId): array|false
    {
        $statement = Database::getConnection()->prepare(
            'SELECT idExpe, nomExpe, descExpe, statutExpe, dateDebutExpe, dateFinExpe, idUtilisateur
             FROM EXPERIMENTATION
             WHERE idExpe = :id AND idUtilisateur = :owner'
        );
        $statement->execute(['id' => $id, 'owner' => $ownerId]);
        return $statement->fetch();
    }

    public function findById(int $idExpe): array|false
    {
        $statement = Database::getConnection()->prepare(
            'SELECT idExpe, nomExpe, descExpe, statutExpe, dateDebutExpe, dateFinExpe
            FROM EXPERIMENTATION WHERE idExpe = :idExpe'
        );
        $statement->execute(['idExpe' => $idExpe]);
        return $statement->fetch();
    }

    public function create(array $data, int $ownerId): int
    {
        $connection = Database::getConnection();
        $lockName = 's3_experimentation_id';
        $lock = $connection->prepare('SELECT GET_LOCK(:name, 5)');
        $lock->execute(['name' => $lockName]);

        if ((int) $lock->fetchColumn() !== 1) {
            throw new \RuntimeException('Impossible de réserver un identifiant. Réessayez.');
        }

        try {
            $connection->beginTransaction();
            $id = (int) $connection->query(
                'SELECT COALESCE(MAX(idExpe), 0) + 1 FROM EXPERIMENTATION'
            )->fetchColumn();

            if ($id > 32767) {
                throw new \RuntimeException('La limite d’identifiants d’expérimentation est atteinte.');
            }

            $statement = $connection->prepare(
                'INSERT INTO EXPERIMENTATION
                    (idExpe, nomExpe, descExpe, statutExpe, dateDebutExpe, dateFinExpe, idUtilisateur)
                 VALUES (:id, :name, :description, :status, :start, :end, :owner)'
            );
            $statement->execute([
                'id' => $id,
                'name' => $data['name'],
                'description' => $data['description'],
                'status' => $data['status'],
                'start' => $data['start'],
                'end' => $data['end'],
                'owner' => $ownerId,
            ]);
            $connection->commit();
            return $id;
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

    public function updateForOwner(int $id, int $ownerId, array $data): bool
    {
        $statement = Database::getConnection()->prepare(
            'UPDATE EXPERIMENTATION
             SET nomExpe = :name, descExpe = :description, statutExpe = :status,
                 dateDebutExpe = :start, dateFinExpe = :end
             WHERE idExpe = :id AND idUtilisateur = :owner'
        );
        $statement->execute([
            'name' => $data['name'],
            'description' => $data['description'],
            'status' => $data['status'],
            'start' => $data['start'],
            'end' => $data['end'],
            'id' => $id,
            'owner' => $ownerId,
        ]);
        return $statement->rowCount() > 0;
    }

    public function deleteForOwner(int $id, int $ownerId): bool
    {
        $connection = Database::getConnection();
        $connection->beginTransaction();

        try {
            $owned = $connection->prepare(
                'SELECT idExpe FROM EXPERIMENTATION WHERE idExpe = :id AND idUtilisateur = :owner FOR UPDATE'
            );
            $owned->execute(['id' => $id, 'owner' => $ownerId]);

            if (!$owned->fetchColumn()) {
                $connection->rollBack();
                return false;
            }

            $deleteByExperiment = [
                'DELETE FROM RETRIBUTION WHERE idInscription IN (SELECT idInscription FROM INSCRIPTION WHERE idCreneau IN (SELECT idCreneau FROM CRENEAU WHERE idExpe = :id))',
                'DELETE FROM INSCRIPTION WHERE idCreneau IN (SELECT idCreneau FROM CRENEAU WHERE idExpe = :id)',
                'DELETE FROM CONSENTEMENT WHERE idExpe = :id',
                'DELETE FROM UTILISER WHERE idExpe = :id',
                'DELETE FROM REALISER WHERE idExpe = :id',
                'DELETE FROM NOTIFICATION WHERE idExpe = :id',
                'DELETE FROM CRENEAU WHERE idExpe = :id',
                'DELETE FROM EXPERIMENTATION WHERE idExpe = :id AND idUtilisateur = :owner',
            ];

            foreach ($deleteByExperiment as $sql) {
                $statement = $connection->prepare($sql);
                $statement->execute(str_contains($sql, ':owner')
                    ? ['id' => $id, 'owner' => $ownerId]
                    : ['id' => $id]);
            }

            $connection->commit();
            return true;
        } catch (\Throwable $exception) {
            if ($connection->inTransaction()) {
                $connection->rollBack();
            }
            throw $exception;
        }
    }
}
