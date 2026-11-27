<?php

namespace App\Models;

use App\Core\Database;

class Document
{
    public const MAX_SIZE = 20 * 1024 * 1024; // 20 Mo par fichier

    public function documentsForExpe(int $idExpe, int $userId, array $roles, bool $peutGerer, bool $peutLire): array
    {
        if (!$peutGerer && !$peutLire) {
            return [];
        }

        $sql = 'SELECT d.idDocument, d.nomDocument, d.nomFichier, d.typeMime, d.tailleFichier,
                       d.dateAjout, d.visiblePourParticipant,
                       u.prenomUtilisateur, u.nomUtilisateur
                FROM DOCUMENT d
                JOIN UTILISATEUR u ON u.idUtilisateur = d.idUtilisateur
                WHERE d.idExpe = :idExpe';

        if (!$peutGerer) {
            $sql .= ' AND d.visiblePourParticipant = 1';
        }

        $sql .= ' ORDER BY d.dateAjout DESC';

        $statement = Database::getConnection()->prepare($sql);
        $statement->execute(['idExpe' => $idExpe]);
        return $statement->fetchAll();
    }

    public function find(int $idDocument): array|false
    {
        $statement = Database::getConnection()->prepare(
            'SELECT * FROM DOCUMENT WHERE idDocument = :idDocument'
        );
        $statement->execute(['idDocument' => $idDocument]);
        return $statement->fetch();
    }

    public function create(array $data, int $uploaderId): int
    {
        $connection = Database::getConnection();
        $connection->beginTransaction();

        try {
            $statement = $connection->prepare(
                'INSERT INTO DOCUMENT
                    (nomDocument, nomFichier, typeMime, tailleFichier, idExpe, idUtilisateur, dateAjout, visiblePourParticipant)
                 VALUES (:nomDocument, :nomFichier, :typeMime, :tailleFichier, :idExpe, :idUtilisateur, :dateAjout, :visiblePourParticipant)'
            );
            $statement->execute([
                'nomDocument' => $data['nomDocument'],
                'nomFichier' => $data['nomFichier'],
                'typeMime' => $data['typeMime'],
                'tailleFichier' => (int) $data['tailleFichier'],
                'idExpe' => $data['idExpe'],
                'idUtilisateur' => $uploaderId,
                'dateAjout' => date('Y-m-d H:i:s'),
                'visiblePourParticipant' => (int) ($data['visiblePourParticipant'] ?? 1),
            ]);
            $id = (int) $connection->lastInsertId();
            $connection->commit();
            return $id;
        } catch (\Throwable $exception) {
            if ($connection->inTransaction()) {
                $connection->rollBack();
            }
            throw $exception;
        }
    }

    public function setVisibility(int $idDocument, bool $visible): bool
    {
        $statement = Database::getConnection()->prepare(
            'UPDATE DOCUMENT SET visiblePourParticipant = :visible WHERE idDocument = :idDocument'
        );
        $statement->execute(['visible' => (int) $visible, 'idDocument' => $idDocument]);
        return $statement->rowCount() > 0;
    }

    public function delete(int $idDocument): bool
    {
        $statement = Database::getConnection()->prepare(
            'DELETE FROM DOCUMENT WHERE idDocument = :idDocument'
        );
        $statement->execute(['idDocument' => $idDocument]);
        return $statement->rowCount() > 0;
    }

    public function storageDir(): string
    {
        return dirname(__DIR__, 2) . '/storage/uploads';
    }

    public function filePath(int $idExpe, string $nomFichier): string
    {
        return $this->storageDir() . '/' . $idExpe . '/' . $nomFichier;
    }
}
