<?php

namespace App\Models;

use App\Core\Database;

class Document
{
    public const MAX_SIZE = 20 * 1024 * 1024; // 20 Mo par fichier

    public function dossiersForExpe(int $idExpe): array
    {
        $statement = Database::getConnection()->prepare(
            'SELECT idDossier, nomDossier, idDossierParent, idUtilisateur, dateCreation
             FROM DOSSIER
             WHERE idExpe = :idExpe
             ORDER BY nomDossier'
        );
        $statement->execute(['idExpe' => $idExpe]);
        return $statement->fetchAll();
    }

    public function dossierPath(int $idDossier): array
    {
        $path = [];
        $current = $idDossier;
        $visited = [];
        while ($current > 0) {
            if (isset($visited[$current])) {
                break;
            }
            $visited[$current] = true;
            $statement = Database::getConnection()->prepare(
                'SELECT idDossier, nomDossier, idDossierParent FROM DOSSIER WHERE idDossier = :idDossier'
            );
            $statement->execute(['idDossier' => $current]);
            $row = $statement->fetch();
            if (!$row) {
                break;
            }
            $path[] = $row;
            $current = (int) ($row['idDossierParent'] ?? 0);
        }
        return array_reverse($path);
    }

    public function createDossier(array $data, int $userId): int
    {
        $connection = Database::getConnection();
        $connection->beginTransaction();

        try {
            $statement = $connection->prepare(
                'INSERT INTO DOSSIER
                    (nomDossier, idExpe, idDossierParent, idUtilisateur, dateCreation)
                 VALUES (:nomDossier, :idExpe, :idDossierParent, :idUtilisateur, :dateCreation)'
            );
            $statement->execute([
                'nomDossier' => $data['nomDossier'],
                'idExpe' => $data['idExpe'],
                'idDossierParent' => $data['idDossierParent'] ?? null,
                'idUtilisateur' => $userId,
                'dateCreation' => date('Y-m-d H:i:s'),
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

    public function deleteDossier(int $idDossier): bool
    {
        $statement = Database::getConnection()->prepare(
            'SELECT COUNT(*) AS total FROM DOSSIER WHERE idDossierParent = :idDossier'
        );
        $statement->execute(['idDossier' => $idDossier]);
        if ((int) $statement->fetch()['total'] > 0) {
            return false;
        }
        $statement = Database::getConnection()->prepare(
            'SELECT COUNT(*) AS total FROM DOCUMENT WHERE idDossier = :idDossier'
        );
        $statement->execute(['idDossier' => $idDossier]);
        if ((int) $statement->fetch()['total'] > 0) {
            return false;
        }
        $statement = Database::getConnection()->prepare(
            'DELETE FROM DOSSIER WHERE idDossier = :idDossier'
        );
        $statement->execute(['idDossier' => $idDossier]);
        return $statement->rowCount() > 0;
    }

    public function documentsForExpe(int $idExpe, int $userId, array $roles, bool $peutGerer, bool $peutLire, ?int $idDossier = null, ?int $idTag = null): array
    {
        if (!$peutGerer && !$peutLire) {
            return [];
        }

        $sql = 'SELECT d.idDocument, d.nomDocument, d.nomFichier, d.typeMime, d.tailleFichier,
                       d.dateAjout, d.visiblePourParticipant, d.idDossier,
                       u.prenomUtilisateur, u.nomUtilisateur
                FROM DOCUMENT d
                JOIN UTILISATEUR u ON u.idUtilisateur = d.idUtilisateur
                WHERE d.idExpe = :idExpe';
        $params = ['idExpe' => $idExpe];

        if ($idDossier !== null) {
            $sql .= ' AND d.idDossier = :idDossier';
            $params['idDossier'] = $idDossier;
        }

        if (!$peutGerer) {
            $sql .= ' AND d.visiblePourParticipant = 1';
        }

        if ($idTag !== null) {
            $sql .= ' AND d.idDocument IN (SELECT idDocument FROM DOCUMENT_TAG WHERE idTag = :idTag)';
            $params['idTag'] = $idTag;
        }

        $sql .= ' ORDER BY d.dateAjout DESC';

        $statement = Database::getConnection()->prepare($sql);
        $statement->execute($params);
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
                    (nomDocument, nomFichier, typeMime, tailleFichier, idExpe, idUtilisateur, dateAjout, visiblePourParticipant, idDossier)
                 VALUES (:nomDocument, :nomFichier, :typeMime, :tailleFichier, :idExpe, :idUtilisateur, :dateAjout, :visiblePourParticipant, :idDossier)'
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
                'idDossier' => $data['idDossier'] ?? null,
            ]);
            $id = (int) $connection->lastInsertId();
            $this->setTags($id, $data['tags'] ?? []);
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

    public function tagsForDocument(int $idDocument): array
    {
        $statement = Database::getConnection()->prepare(
            'SELECT t.idTag, t.nomTag
             FROM TAG t
             JOIN DOCUMENT_TAG dt ON dt.idTag = t.idTag
             WHERE dt.idDocument = :idDocument
             ORDER BY t.nomTag'
        );
        $statement->execute(['idDocument' => $idDocument]);
        return $statement->fetchAll();
    }

    public function allTagsForExpe(int $idExpe): array
    {
        $statement = Database::getConnection()->prepare(
            'SELECT DISTINCT t.idTag, t.nomTag, COUNT(dt.idDocument) AS nbDocs
             FROM TAG t
             JOIN DOCUMENT_TAG dt ON dt.idTag = t.idTag
             JOIN DOCUMENT d ON d.idDocument = dt.idDocument
             WHERE d.idExpe = :idExpe
             GROUP BY t.idTag, t.nomTag
             ORDER BY t.nomTag'
        );
        $statement->execute(['idExpe' => $idExpe]);
        return $statement->fetchAll();
    }

    // Appelé uniquement depuis create() qui gère déjà la transaction — pas de beginTransaction/commit ici.
    private function setTags(int $idDocument, array $tagNames): void
    {
        $connection = Database::getConnection();
        $connection->prepare('DELETE FROM DOCUMENT_TAG WHERE idDocument = :idDocument')
            ->execute(['idDocument' => $idDocument]);
        foreach ($tagNames as $raw) {
            $name = trim($raw);
            if ($name === '') {
                continue;
            }
            $statement = $connection->prepare('SELECT idTag FROM TAG WHERE nomTag = :nomTag');
            $statement->execute(['nomTag' => $name]);
            $row = $statement->fetch();
            if ($row) {
                $idTag = (int) $row['idTag'];
            } else {
                $insert = $connection->prepare('INSERT INTO TAG (nomTag) VALUES (:nomTag)');
                $insert->execute(['nomTag' => $name]);
                $idTag = (int) $connection->lastInsertId();
            }
            $connection->prepare('INSERT IGNORE INTO DOCUMENT_TAG (idDocument, idTag) VALUES (:idDocument, :idTag)')
                ->execute(['idDocument' => $idDocument, 'idTag' => $idTag]);
        }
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
