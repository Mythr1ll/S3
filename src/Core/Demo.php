<?php

namespace App\Core;

/**
 * MODE DÉMO (local uniquement)
 *
 * Actif seulement si un fichier ".demo" existe à la racine du projet (il est dans le .gitignore).
 * Il simule un utilisateur connecté et fournit des données de test pour naviguer sans base de données.
 * Pour le désactiver : supprimer le fichier ".demo". Rien ne change pour les autres développeurs.
 *
 * Changer de rôle : ajouter ?demoRole=Participant, ?demoRole=Enseignant-chercheur
 * ou ?demoRole=Administrateur à n'importe quelle URL.
 */
class Demo
{
    public static function enabled(): bool
    {
        return is_file(dirname(__DIR__, 2) . '/.demo');
    }

    /** Simule un utilisateur connecté (à appeler après session_start()). */
    public static function boot(): void
    {
        if (!self::enabled() || session_status() !== PHP_SESSION_ACTIVE)
            return;

        $rolesDemo = ['Participant', 'Enseignant-chercheur', 'Administrateur'];

        if (isset($_GET['demoRole']) && in_array($_GET['demoRole'], $rolesDemo, true))
            $_SESSION['roles'] = [$_GET['demoRole']];

        if (isset($_GET['demoReset']))
            unset($_SESSION['demoInscriptions']);

        $_SESSION['idUtilisateur']     ??= 1;
        $_SESSION['prenomUtilisateur'] ??= 'Michel';
        $_SESSION['nomUtilisateur']    ??= 'Chrome';
        $_SESSION['roles']             ??= ['Participant'];
    }

    /** Expérimentations de test (idExpe, nomExpe, descExpe). */
    public static function experimentations(): array
    {
        return [
            // Complète, mais le participant est inscrit (En attente) → affichée
            ['idExpe' => 1, 'nomExpe' => 'Exp 1', 'descExpe' => 'Lorem ipsum dolor sit amet consectetur adipiscing elit.', 'placesRestantes' => 0],
            // Places restantes → affichée
            ['idExpe' => 2, 'nomExpe' => 'Exp 2', 'descExpe' => 'Lorem ipsum dolor sit amet consectetur adipiscing elit.', 'placesRestantes' => 5],
            // Complète et inscription refusée → masquée
            ['idExpe' => 3, 'nomExpe' => 'Exp 3', 'descExpe' => 'Lorem ipsum dolor sit amet consectetur adipiscing elit.', 'placesRestantes' => 0],
            // Places restantes, pas encore inscrit → permet de tester l'inscription
            ['idExpe' => 4, 'nomExpe' => 'Exp 4', 'descExpe' => 'Lorem ipsum dolor sit amet consectetur adipiscing elit.', 'placesRestantes' => 8],
        ];
    }

    /** Une expérimentation de test, ou null si l'id n'existe pas dans le jeu de démonstration. */
    public static function experimentation(int $idExpe): ?array
    {
        foreach (self::experimentations() as $expe) {
            if ($expe['idExpe'] === $idExpe)
                return $expe;
        }
        return null;
    }

    /** Statut d'inscription de l'utilisateur, indexé par idExpe (comme dans mesExpeParticipant). */
    public static function inscriptionsParExpe(): array
    {
        return [
            1 => ['statutIncription' => 'En attente'],
            2 => ['statutIncription' => 'Acceptée'],
            3 => ['statutIncription' => 'Refusée'],
        ];
    }

    /** Créneaux avec dates, comme la table CRENEAU, pour la page d'inscription. */
    public static function creneauxPourExpe(int $idExpe): array
    {
        $creneaux = [
            ['idCreneau' => 1,  'idExpe' => 1, 'maxParticipantCreneau' => 10, 'dateDebutCreneau' => '2026-12-02 09:00:00', 'dateFinCreneau' => '2026-12-02 11:00:00'],
            ['idCreneau' => 2,  'idExpe' => 2, 'maxParticipantCreneau' => 10, 'dateDebutCreneau' => '2026-12-03 14:00:00', 'dateFinCreneau' => '2026-12-03 16:00:00'],
            ['idCreneau' => 11, 'idExpe' => 4, 'maxParticipantCreneau' => 8,  'dateDebutCreneau' => '2026-12-08 10:00:00', 'dateFinCreneau' => '2026-12-08 12:00:00'],
            ['idCreneau' => 12, 'idExpe' => 4, 'maxParticipantCreneau' => 8,  'dateDebutCreneau' => '2026-12-10 14:00:00', 'dateFinCreneau' => '2026-12-10 16:00:00'],
        ];

        return array_values(array_filter(
            $creneaux,
            static fn (array $c): bool => $c['idExpe'] === $idExpe
        ));
    }

    /** Inscrit si présent dans le jeu de démo ou inscrit pendant la session. */
    public static function estInscrit(int $idExpe): bool
    {
        return isset(self::inscriptionsParExpe()[$idExpe])
            || isset($_SESSION['demoInscriptions'][$idExpe]);
    }

    /** Enregistre l'inscription en session (pas en base). Vérifie que le créneau appartient bien à l'expé. */
    public static function inscrire(int $idExpe, int $idCreneau): bool
    {
        foreach (self::creneauxPourExpe($idExpe) as $creneau) {
            if ($creneau['idCreneau'] === $idCreneau) {
                $_SESSION['demoInscriptions'][$idExpe] = $idCreneau;
                return true;
            }
        }
        return false;
    }

    public static function mesInscriptions(): array
    {
        $liste = [];

        // Inscriptions déjà présentes dans le jeu de démo
        foreach (self::inscriptionsParExpe() as $idExpe => $ins) {
            $creneau = self::creneauxPourExpe($idExpe)[0] ?? null;
            $liste[] = [
                'idExpe'           => $idExpe,
                'nomExpe'          => self::experimentation($idExpe)['nomExpe'] ?? 'Exp ' . $idExpe,
                'statutIncription' => $ins['statutIncription'],
                'dateDebutCreneau' => $creneau['dateDebutCreneau'] ?? null,
                'dateFinCreneau'   => $creneau['dateFinCreneau'] ?? null,
            ];
        }

        // Inscriptions faites en cliquant sur « Choisir ce créneau »
        foreach ($_SESSION['demoInscriptions'] ?? [] as $idExpe => $idCreneau) {
            $creneau = null;
            foreach (self::creneauxPourExpe($idExpe) as $c) {
                if ($c['idCreneau'] === $idCreneau) {
                    $creneau = $c;
                }
            }
            $liste[] = [
                'idExpe'           => $idExpe,
                'nomExpe'          => self::experimentation($idExpe)['nomExpe'] ?? 'Exp ' . $idExpe,
                'statutIncription' => 'En attente',
                'dateDebutCreneau' => $creneau['dateDebutCreneau'] ?? null,
                'dateFinCreneau'   => $creneau['dateFinCreneau'] ?? null,
            ];
        }

        return $liste;
    }

    public static function membres(): array
    {
        return [
            ['idUtilisateur' => 1, 'prenomUtilisateur' => 'Michel', 'nomUtilisateur' => 'Chrome'],
            ['idUtilisateur' => 2, 'prenomUtilisateur' => 'Phil',   'nomUtilisateur' => 'Conteyner'],
        ];
    }

    public static function notifications(): array
    {
        return [
            ['idNotification' => 1, 'sujetNotification' => 'Inscription acceptée',
             'contenuNotification' => 'Votre inscription a été acceptée.', 'dateEnvoi' => '2026-10-01 10:00:00'],
            ['idNotification' => 2, 'sujetNotification' => 'Rappel expérimentation',
             'contenuNotification' => 'Votre session approche.', 'dateEnvoi' => '2026-10-03 12:00:00'],
        ];
    }

    /** Inscriptions (valeurs du script SQL) : une ligne par inscription, avec son idExpe. */
    public static function inscriptionsStats(): array
    {
        return [
            ['idInscription' => 1, 'idExpe' => 1, 'idCreneau' => 1, 'dateInscription' => '2026-09-25', 'statut' => 'Acceptée',   'retribution' => 15],
            ['idInscription' => 2, 'idExpe' => 2, 'idCreneau' => 2, 'dateInscription' => '2026-09-26', 'statut' => 'Acceptée',   'retribution' => 20],
            ['idInscription' => 3, 'idExpe' => 3, 'idCreneau' => 3, 'dateInscription' => '2026-09-26', 'statut' => 'En attente', 'retribution' => 0],
            ['idInscription' => 4, 'idExpe' => 4, 'idCreneau' => 4, 'dateInscription' => '2026-09-28', 'statut' => 'Refusée',    'retribution' => 10],
            ['idInscription' => 5, 'idExpe' => 5, 'idCreneau' => 5, 'dateInscription' => '2026-09-28', 'statut' => 'Acceptée',   'retribution' => 15],
            ['idInscription' => 6, 'idExpe' => 6, 'idCreneau' => 6, 'dateInscription' => '2026-09-29', 'statut' => 'En attente', 'retribution' => 25],
            ['idInscription' => 7, 'idExpe' => 7, 'idCreneau' => 7, 'dateInscription' => '2026-10-01', 'statut' => 'Acceptée',   'retribution' => 10],
            ['idInscription' => 8, 'idExpe' => 8, 'idCreneau' => 8, 'dateInscription' => '2026-10-01', 'statut' => 'Acceptée',   'retribution' => 20],
            ['idInscription' => 9, 'idExpe' => 9, 'idCreneau' => 9, 'dateInscription' => '2026-10-03', 'statut' => 'Refusée',    'retribution' => 15],
        ];
    }

    /** Créneaux (valeurs du script SQL) avec leur nombre de places maximum. */
    public static function creneaux(): array
    {
        return [
            ['idCreneau' => 1,  'idExpe' => 1,  'max' => 10],
            ['idCreneau' => 2,  'idExpe' => 2,  'max' => 10],
            ['idCreneau' => 3,  'idExpe' => 3,  'max' => 12],
            ['idCreneau' => 4,  'idExpe' => 4,  'max' => 8],
            ['idCreneau' => 5,  'idExpe' => 5,  'max' => 6],
            ['idCreneau' => 6,  'idExpe' => 6,  'max' => 15],
            ['idCreneau' => 7,  'idExpe' => 7,  'max' => 10],
            ['idCreneau' => 8,  'idExpe' => 8,  'max' => 10],
            ['idCreneau' => 9,  'idExpe' => 9,  'max' => 8],
            ['idCreneau' => 10, 'idExpe' => 10, 'max' => 12],
        ];
    }
}