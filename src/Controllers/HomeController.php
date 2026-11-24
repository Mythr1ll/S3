<?php

namespace App\Controllers;

use App\Core\View;
use App\Core\Authorization;
use App\Models\Experimentation;
use App\Models\Notification;
use App\Models\Inscription;
use PDOException;

class HomeController
{
    private function isDemo(): bool
    {
        return is_file(dirname(__DIR__, 2) . '/.demo');
    }

    public function index(): void
    {
        $inscriptions = [];

        if ($this->isDemo()) {
            $experimentations = [
                ['idExpe' => 1, 'nomExpe' => 'Exp 1', 'descExpe' => 'Lorem ipsum dolor sit amet consectetur adipiscing elit.'],
                ['idExpe' => 2, 'nomExpe' => 'Exp 2', 'descExpe' => 'Lorem ipsum dolor sit amet consectetur adipiscing elit.'],
                ['idExpe' => 3, 'nomExpe' => 'Exp 3', 'descExpe' => 'Lorem ipsum dolor sit amet consectetur adipiscing elit.'],
            ];
            $notifications = [
                ['sujetNotification' => 'Exp 1', 'contenuNotification' => 'Lorem ipsum dolor sit amet consectetur adipiscing elit.', 'dateEnvoi' => '2026-10-01 09:00:00'],
                ['sujetNotification' => 'Exp 2', 'contenuNotification' => 'Lorem ipsum dolor sit amet consectetur adipiscing elit.', 'dateEnvoi' => '2026-10-02 11:00:00'],
                ['sujetNotification' => 'Exp 3', 'contenuNotification' => 'Lorem ipsum dolor sit amet consectetur adipiscing elit.', 'dateEnvoi' => '2026-10-03 14:00:00'],
            ];
        } else {
            $experimentations = [];
            $notifications = [];
            try {
                $experimentations = (new Experimentation())->latestOpen();
                if (isset($_SESSION['idUtilisateur'])) {
                    $id = (int) $_SESSION['idUtilisateur'];
                    $notifications = (new Notification())->latestForUser($id);
                    $inscriptions  = (new Inscription())->allForUser($id);
                }
            } catch (\Throwable $e) {
                error_log($e->getMessage());   // base indisponible : on affiche la page vide
            }
        }

        View::render('home', compact('experimentations', 'notifications', 'inscriptions'));
    }

    public function experimentations(): void
    {
        if (!in_array('Enseignant-chercheur', Authorization::rolesForCurrentUser(), true)) {
            Authorization::denyPageAccess();
            return;
        }

        $model = new Experimentation();
        $ownerId = (int) ($_SESSION['idUtilisateur'] ?? 0);
        $error = '';
        $formValues = null;
        $creating = isset($_GET['new']);
        $selectedId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $statuses = ['En cours', 'Terminée', 'Stoppée'];

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        $csrfToken = $_SESSION['csrf_token'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $postedToken = $_POST['csrf_token'] ?? '';
            $selectedId = (int) ($_POST['idExpe'] ?? 0);
            $creating = $action === 'create';

            if (!is_string($postedToken) || !hash_equals($csrfToken, $postedToken)) {
                $error = 'Votre session a expiré. Rechargez la page et réessayez.';
            } elseif ($ownerId < 1) {
                $error = 'Connectez-vous pour gérer vos expérimentations.';
            } elseif ($action === 'delete') {
                try {
                    if ($selectedId < 1 || !$model->deleteForOwner($selectedId, $ownerId)) {
                        $error = 'Cette expérimentation est introuvable ou ne vous appartient pas.';
                    } else {
                        header('Location: /experimentations.php?deleted=1');
                        exit;
                    }
                } catch (PDOException $exception) {
                    error_log($exception->getMessage());
                    $error = 'La suppression a échoué. Les données liées sont restées intactes.';
                }
            } elseif ($action === 'create' || $action === 'update') {
                $formValues = [
                    'nomExpe' => trim($_POST['nomExpe'] ?? ''),
                    'descExpe' => trim($_POST['descExpe'] ?? ''),
                    'statutExpe' => $_POST['statutExpe'] ?? '',
                    'dateDebutExpe' => $_POST['dateDebutExpe'] ?? '',
                    'dateFinExpe' => $_POST['dateFinExpe'] ?? '',
                ];
                $start = $this->parseExperimentDate($formValues['dateDebutExpe']);
                $end = $this->parseExperimentDate($formValues['dateFinExpe']);

                if ($formValues['nomExpe'] === '' || mb_strlen($formValues['nomExpe'], 'UTF-8') > 100) {
                    $error = 'Le nom est obligatoire et ne peut pas dépasser 100 caractères.';
                } elseif (!in_array($formValues['statutExpe'], $statuses, true)) {
                    $error = 'Sélectionnez un statut valide.';
                } elseif ($start === null || $end === null || $end <= $start) {
                    $error = 'Renseignez des dates valides et une fin postérieure au début.';
                } elseif ($action === 'update' && ($selectedId < 1 || !$model->findForOwner($selectedId, $ownerId))) {
                    $error = 'Cette expérimentation est introuvable ou ne vous appartient pas.';
                } else {
                    $data = [
                        'name' => $formValues['nomExpe'],
                        'description' => $formValues['descExpe'] === '' ? null : $formValues['descExpe'],
                        'status' => $formValues['statutExpe'],
                        'start' => $start,
                        'end' => $end,
                    ];

                    try {
                        if ($action === 'create') {
                            $selectedId = $model->create($data, $ownerId);
                        } else {
                            $model->updateForOwner($selectedId, $ownerId, $data);
                        }
                        header('Location: /experimentations.php?id=' . $selectedId . '&saved=1');
                        exit;
                    } catch (PDOException $exception) {
                        error_log($exception->getMessage());
                        $error = $exception->getCode() === '23000'
                            ? 'Une expérimentation porte déjà ce nom.'
                            : 'L’enregistrement a échoué. Vérifiez les informations puis réessayez.';
                    } catch (\RuntimeException $exception) {
                        $error = $exception->getMessage();
                    }
                }
            } else {
                $error = 'Action non reconnue.';
            }
        }

        $experimentations = $ownerId > 0 ? $model->allForOwner($ownerId) : [];
        $search = trim($_GET['q'] ?? '');
        if ($search !== '') {
            $experimentations = array_values(array_filter(
                $experimentations,
                static fn (array $experiment): bool => stripos($experiment['nomExpe'], $search) !== false
                    || stripos($experiment['descExpe'] ?? '', $search) !== false
            ));
        }

        $selected = null;
        if (!$creating && $selectedId > 0 && $ownerId > 0) {
            $selected = $model->findForOwner($selectedId, $ownerId) ?: null;
        } elseif (!$creating && $experimentations !== []) {
            $selected = $experimentations[0];
            $selectedId = (int) $selected['idExpe'];
        }

        if ($formValues !== null && $selectedId > 0 && $action === 'update') {
            $selected = array_merge($selected ?? [], $formValues);
        }

        $notice = isset($_GET['saved']) ? 'Expérimentation enregistrée.' : (isset($_GET['deleted']) ? 'Expérimentation supprimée.' : '');
        View::render('experimentations', compact(
            'experimentations', 'selected', 'selectedId', 'creating', 'formValues', 'error', 'notice', 'search', 'ownerId', 'csrfToken', 'statuses'
        ));
    }

    private function parseExperimentDate(string $value): ?string
    {
        $date = \DateTime::createFromFormat('!Y-m-d\TH:i', $value);
        return $date !== false && $date->format('Y-m-d\TH:i') === $value
            ? $date->format('Y-m-d H:i:s')
            : null;
    }

    public function inscriptions(): void
    {
        if (!in_array('Participant', Authorization::rolesForCurrentUser(), true)) {
            Authorization::denyPageAccess();
            return;
        }
        View::render('inscriptions', ['pageTitle' => 'S3 - Mes inscriptions']);
    }

    public function utilisateurs(): void
    {
        if (!in_array('Administrateur', Authorization::rolesForCurrentUser(), true)) {
            Authorization::denyPageAccess();
            return;
        }
        $users = (new \App\Models\User())->allActive();
        View::render('utilisateurs', [
            'pageTitle' => 'S3 - Utilisateurs',
            'users' => $users,
        ]);
    }

    public function admin(): void
    {
        if (!in_array('Administrateur', Authorization::rolesForCurrentUser(), true)) {
            Authorization::denyPageAccess();
            return;
        }
        View::render('admin', ['pageTitle' => 'S3 - Administration']);
    }

    public function about(): void
    {
        View::render('àpropos', ['pageTitle' => 'À propos']);
    }

    public function contact(): void
    {
        $success = $_SERVER['REQUEST_METHOD'] === 'POST';
        View::render('contact', ['pageTitle' => 'Contact', 'success' => $success]);
    }

    public function mentionsLegal(): void
    {
        View::render('mentionslegal', ['pageTitle' => 'Mentions légales']);
    }

    public function mesExpeParticipant(): void
    {
        $_SESSION['roles'] = ['Participant'];
        error_log('ROLES = ' . print_r($_SESSION['roles'] ?? 'non défini', true));
        if (!in_array('Participant', Authorization::rolesForCurrentUser(), true)) {
            Authorization::denyPageAccess();
            return;
        }

        if ($this->isDemo()) {
            $experimentations = [
                ['idExpe' => 1, 'nomExpe' => 'Exp 1', 'descExpe' => 'Lorem ipsum dolor sit amet consectetur adipiscing elit.'],
                ['idExpe' => 2, 'nomExpe' => 'Exp 2', 'descExpe' => 'Lorem ipsum dolor sit amet consectetur adipiscing elit.'],
                ['idExpe' => 3, 'nomExpe' => 'Exp 3', 'descExpe' => 'Lorem ipsum dolor sit amet consectetur adipiscing elit.'],
            ];
            $inscriptions = [
                1 => ['statutIncription' => 'En attente'],
                2 => ['statutIncription' => 'Acceptée'],
                3 => ['statutIncription' => 'Refusée'],
            ];
        } else {
            $experimentations = [];
            $inscriptions = [];
            try {
                // $experimentations = (new Experimentation())->allOpen();   // allOpen() n'existe plus dans ton modèle actuel
                $raw = (new Inscription())->allForUser((int) ($_SESSION['idUtilisateur'] ?? 0));
                foreach ($raw as $row) {
                    $inscriptions[(int) $row['idExpe']] = ['statutIncription' => $row['statutIncription']];
                }
            } catch (\Throwable $e) {
                error_log($e->getMessage());
            }
        }

        View::render('mesExpeParticipant', [
            'pageTitle' => 'Mes expérimentations',
            'experimentations' => $experimentations,
            'inscriptions' => $inscriptions,
        ]);
    }

    public function vueExpeParticipant(): void
    {
        $idExpe = filter_var($_GET['idExpe'] ?? null, FILTER_VALIDATE_INT);

        if ($idExpe === false || $idExpe < 1) {
            header('Location: /mesExpeParticipant.php');
            exit;
        }

        $expe = null; //à commenter si base de données fonctionnelle
        // $experimentation = (new Experimentation())->findById($idExpe);   //à décommenter si base de données fonctionnelle

        $membres = [    //à commenter si base de données fonctionnelle
            ['idUtilisateur' => 1, 'prenomUtilisateur' => 'Michel', 'nomUtilisateur' => 'Chrome'],
            ['idUtilisateur' => 2, 'prenomUtilisateur' => 'Phil',   'nomUtilisateur' => 'Conteyner'],
        ];

        View::render('vueExpeParticipant', [
            'pageTitle' => 'Expérimentation',
            'idExpe' => $idExpe,
            'expe' => $expe,
            'membres' => $membres,
        ]);
    }

    public function vueStatsParticipant(): void
    {
        $idExpe = filter_var($_GET['idExpe'] ?? null, FILTER_VALIDATE_INT);

        if ($idExpe === false || $idExpe < 1) {
            header('Location: /mesExpeParticipant.php');
            exit;
        }

        $expe = null; //à commenter si base de données fonctionnelle
        // $expe = (new Experimentation())->findById($idExpe);   //à décommenter si base de données fonctionnelle
  
        /*  -- $inscriptions    //à décommenter si base de données fonctionnelle
            SELECT c.idExpe, i.idInscription, i.idCreneau,
                   CAST(i.dateInscription AS DATE) AS dateInscription,
                   i.statutIncription AS statut,
                   COALESCE(r.valeurRetribution, 0) AS retribution
            FROM INSCRIPTION i
            JOIN CRENEAU c ON c.idCreneau = i.idCreneau
            LEFT JOIN RETRIBUTION r ON r.idInscription = i.idInscription
            WHERE c.idExpe = :idExpe;
        
            -- $creneaux
            SELECT idCreneau, idExpe, maxParticipantCreneau AS max
            FROM CRENEAU
            WHERE idExpe = :idExpe;*/

        $inscriptions = [   //à commenter si base de données fonctionnelle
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

        $creneaux = [   //à commenter si base de données fonctionnelle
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

        View::render('vueStatsParticipant', [
            'pageTitle' => 'Statistiques expérimentation',
            'idExpe'    => $idExpe,
            'expe'      => $expe,
            'stats'     => $this->buildStats($idExpe, $inscriptions, $creneaux),
        ]);
    }

    /**
     * Calcule les statistiques d'UNE expérimentation à partir de lignes brutes.
     *
     * @param int   $idExpe        expérimentation affichée
     * @param array $inscriptions  toutes les inscriptions (on garde seulement celles de $idExpe)
     * @param array $creneaux      tous les créneaux (on garde seulement ceux de $idExpe)
     * @return array               tableau lu par la vue (JSON envoyé à Chart.js)
     */
    private function buildStats(int $idExpe, array $inscriptions, array $creneaux): array
    {
        $lignes = array_values(array_filter(
            $inscriptions,
            fn (array $i): bool => (int) $i['idExpe'] === $idExpe
        ));
        usort($lignes, fn (array $a, array $b): int => strcmp($a['dateInscription'], $b['dateInscription']));

        $stats = [
            'jours'                => [],
            'inscriptionsCumulees' => [],   // graphique 1
            'accepteesCumulees'    => [],   // graphique 1
            'pctAcceptees'         => [],   // graphique 4
            'pctEnAttente'         => [],   // graphique 4
            'retributionLabels'    => [],   // graphique 2
            'retributions'         => [],   // graphique 2
            'creneauxLabels'       => [],   // graphique 3
            'remplissage'          => [],   // graphique 3
        ];

        // Graphiques 1 et 4 :
        $parJour = [];
        foreach ($lignes as $ligne) {
            $parJour[$ligne['dateInscription']][] = $ligne['statut'];
        }
        ksort($parJour);

        $total = 0;
        $acceptees = 0;
        $enAttente = 0;

        foreach ($parJour as $jour => $statuts) {
            foreach ($statuts as $statut) {
                $total++;
                if ($statut === 'Acceptée') {
                    $acceptees++;
                } elseif ($statut === 'En attente') {
                    $enAttente++;
                }
            }

            $stats['jours'][]                = date('d/m', strtotime($jour));
            $stats['inscriptionsCumulees'][] = $total;
            $stats['accepteesCumulees'][]    = $acceptees;

            $stats['pctAcceptees'][]         = round($acceptees * 100 / $total, 1);
            $stats['pctEnAttente'][]         = round($enAttente * 100 / $total, 1);
        }

        // Graphique 2 :
        foreach ($lignes as $ligne) {
            $stats['retributionLabels'][] = '#' . $ligne['idInscription'];
            $stats['retributions'][]      = $ligne['retribution'];
        }

        // Graphique 3 :
        foreach ($creneaux as $creneau) {
            if ((int) $creneau['idExpe'] !== $idExpe) {
                continue;   // créneau d'une autre expérimentation : on l'ignore
            }

            $inscrits = count(array_filter(
                $lignes,
                fn (array $l): bool => (int) $l['idCreneau'] === (int) $creneau['idCreneau']
            ));

            $stats['creneauxLabels'][] = 'C' . $creneau['idCreneau'];
            $stats['remplissage'][]    = round($inscrits * 100 / $creneau['max'], 1);
        }

        return $stats;
    }
}