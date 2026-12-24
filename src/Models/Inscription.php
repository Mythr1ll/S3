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

        if ($limit !== null)
            $sql .= " LIMIT :limit";

        $statement = Database::getConnection()->prepare($sql);
        $statement->bindValue(':idUtilisateur', $idUtilisateur, \PDO::PARAM_INT);

        if ($limit !== null)
            $statement->bindValue(':limit', $limit, \PDO::PARAM_INT);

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
                AND CRENEAU.dateFinCreneau > NOW()
                AND INSCRIPTION.statutIncription <> 'Refusée'
            ORDER BY CRENEAU.dateDebutCreneau
        ");
        $statement->execute(['idUtilisateur' => $idUtilisateur]);
        return $statement->fetchAll();
    }

    public function create(int $idUtilisateur, int $idExpe, int $idCreneau): int
    {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try
        {
            $statement = $pdo->prepare("
                SELECT statutExpe FROM EXPERIMENTATION WHERE idExpe = :idExpe FOR UPDATE
            ");
            $statement->execute(['idExpe' => $idExpe]);
            if ($statement->fetchColumn() !== 'En cours')
                throw new \DomainException('Cette expérimentation n’accepte pas d’inscription.');

            $statement = $pdo->prepare("
                SELECT maxParticipantCreneau, dateDebutCreneau > NOW() AS estAVenir
                FROM CRENEAU
                WHERE idCreneau = :idCreneau AND idExpe = :idExpe
            ");
            $statement->execute(['idCreneau' => $idCreneau, 'idExpe' => $idExpe]);
            $creneau = $statement->fetch();
            if (!$creneau)
                throw new \DomainException('Ce créneau n’existe pas pour cette expérimentation.');
            
            if ((int) $creneau['estAVenir'] !== 1)
                throw new \DomainException('Ce créneau est déjà passé.');

            $statut = $this->statutForUserAndExpe($idUtilisateur, $idExpe);
            if ($statut !== null)
                throw new \DomainException(self::messageDejaInscrit($statut));

            $statement = $pdo->prepare("
                SELECT COUNT(*) FROM INSCRIPTION
                WHERE idCreneau = :idCreneau AND statutIncription <> 'Refusée'
            ");
            $statement->execute(['idCreneau' => $idCreneau]);
            if ((int) $statement->fetchColumn() >= (int) $creneau['maxParticipantCreneau'])
                throw new \DomainException('Ce créneau est complet.');

            $statement = $pdo->prepare("
                INSERT INTO INSCRIPTION (idUtilisateur, idCreneau, statutIncription, dateInscription)
                VALUES (:idUtilisateur, :idCreneau, 'En attente', NOW())
            ");
            $statement->execute([
                'idUtilisateur' => $idUtilisateur,
                'idCreneau'     => $idCreneau,
            ]);
            $idInscription = (int) $pdo->lastInsertId();

            $pdo->commit();
            return $idInscription;
        }
        catch (\Throwable $exception)
        {
            if ($pdo->inTransaction())
                $pdo->rollBack();

            throw $exception;
        }
    }

    public function statutForUserAndExpe(int $idUtilisateur, int $idExpe): ?string
    {
        $statement = Database::getConnection()->prepare("
            SELECT INSCRIPTION.statutIncription
            FROM INSCRIPTION
            JOIN CRENEAU ON CRENEAU.idCreneau = INSCRIPTION.idCreneau
            WHERE INSCRIPTION.idUtilisateur = :idUtilisateur
              AND CRENEAU.idExpe = :idExpe
            ORDER BY INSCRIPTION.dateInscription DESC
            LIMIT 1
        ");
        $statement->execute(['idUtilisateur' => $idUtilisateur, 'idExpe' => $idExpe]);
        $statut = $statement->fetchColumn();
        
        if ($statut === false)
            return null;
        else
            return $statut;
    }

    public static function messageDejaInscrit(string $statut): string
    {
        if($statut === 'Refusée')
            return 'Votre inscription à cette expérimentation a été refusée, vous ne pouvez pas vous réinscrire.';
        
        return 'Vous êtes déjà inscrit(e) à cette expérimentation.';
    }

    public function creneauxForExpe(int $idExpe): array
    {
        $statement = Database::getConnection()->prepare("
            SELECT CRENEAU.idCreneau, CRENEAU.dateDebutCreneau, CRENEAU.dateFinCreneau,
                CRENEAU.maxParticipantCreneau - (
                    SELECT COUNT(*) FROM INSCRIPTION
                    WHERE INSCRIPTION.idCreneau = CRENEAU.idCreneau
                      AND INSCRIPTION.statutIncription <> 'Refusée'
                ) AS placesRestantes
            FROM CRENEAU
            JOIN EXPERIMENTATION ON EXPERIMENTATION.idExpe = CRENEAU.idExpe
            WHERE CRENEAU.idExpe = :idExpe
              AND EXPERIMENTATION.statutExpe = 'En cours'
              AND CRENEAU.dateDebutCreneau > NOW()
            HAVING placesRestantes > 0
            ORDER BY CRENEAU.dateDebutCreneau
        ");
        $statement->execute(['idExpe' => $idExpe]);
        return $statement->fetchAll();
    }
}