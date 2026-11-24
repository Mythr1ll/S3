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
    public function index(): void
    {
        $experimentations = []; //à commenter si base de données fonctionnelle

        //$experimentations = (new Experimentation())->latestOpen();    //à décommenter si base de données fonctionnelle

        $notifications = [];
        if (isset($_SESSION['idUtilisateur'])) {
            $notifications = (new Notification())->latestForUser((int) $_SESSION['idUtilisateur']);
        }

        $inscriptions = [];
        if (isset($_SESSION['idUtilisateur'])) {
            $inscriptions = (new Inscription())->allForUser((int) $_SESSION['idUtilisateur']);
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
        ), false);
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

    public function mesExpeParticipant(): void
    {
        $experimentations = []; //à commenter si base de données fonctionnelle
        $inscriptions = [];

        //$experimentations = (new Experimentation())->allOpen();   //à décommenter si base de données fonctionnelle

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
        // $experimentation = (new Experimentation())->findById($idExpe);   //à décommenter si base de données fonctionnelle

        $stats = [  //à commenter si base de données fonctionnelle
            // inscriptions par jour (du 25/09 au 03/10)
            'jours'                => ['25/09', '26/09', '28/09', '29/09', '01/10', '03/10'],
            'inscriptionsCumulees' => [1, 3, 5, 6, 8, 9],
            'accepteesCumulees'    => [1, 2, 3, 3, 5, 5],
            'pctAcceptees'         => [100, 66.7, 60, 50, 62.5, 55.6],
            'pctEnAttente'         => [0, 33.3, 20, 33.3, 25, 22.2],

            // rétribution de chaque inscription (total : 130 €)
            'retributionLabels'    => ['#1', '#2', '#3', '#4', '#5', '#6', '#7', '#8', '#9'],
            'retributions'         => [15, 20, 0, 10, 15, 25, 10, 20, 15],

            // inscrits / places max de chaque créneau, en %
            'creneauxLabels'       => ['C1', 'C2', 'C3', 'C4', 'C5', 'C6', 'C7', 'C8', 'C9', 'C10'],
            'remplissage'          => [10, 10, 8.3, 12.5, 16.7, 6.7, 10, 10, 12.5, 0],
        ];

        /*$stats = [    // à décommenter si base de données fonctionnelle
            -- Inscriptions par jour
            SELECT CAST(i.dateInscription AS DATE) AS jour, COUNT(*) AS nb
            FROM INSCRIPTION i
            JOIN CRENEAU c ON c.idCreneau = i.idCreneau
            GROUP BY CAST(i.dateInscription AS DATE)
            ORDER BY jour;

            -- Rétribution de chaque inscription
            SELECT i.idInscription, r.valeurRetribution
            FROM INSCRIPTION i
            JOIN RETRIBUTION r ON r.idInscription = i.idInscription;

            -- Taux de remplissage par créneau
            SELECT c.idCreneau,
                COUNT(i.idInscription) * 100.0 / c.maxParticipantCreneau AS taux
            FROM CRENEAU c
            LEFT JOIN INSCRIPTION i ON i.idCreneau = c.idCreneau
            GROUP BY c.idCreneau, c.maxParticipantCreneau;
        ]*/

        View::render('vueStatsParticipant', [
            'pageTitle' => 'Statistiques expérimentation',
            'idExpe'    => $idExpe,
            'expe'      => $expe,
            'stats'     => $stats,
        ]);
    }
}