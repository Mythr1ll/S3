<?php

namespace App\Controllers;

use App\Core\View;
use App\Core\Authorization;
use App\Core\Demo;
use App\Models\Document;
use App\Models\Experimentation;
use App\Models\Notification;
use App\Models\Inscription;
use PDOException;

class HomeController
{
    public function index(): void
    {
        $inscriptions = [];
        $experimentations = [];
        $notifications = [];
        $roles = [];
        $id = (int) ($_SESSION['idUtilisateur'] ?? 0);

        try {
            $roles = Authorization::rolesForCurrentUser();

            if ($id > 0)
            {
                $notifications = (new Notification())->latestForUser($id);

                if (in_array('Participant', $roles, true))
                {
                    $inscriptions = (new Inscription())->allForUser($id);
                    $experimentations = (new Experimentation())->allOpen();
                }
                if (in_array('Enseignant-chercheur', $roles, true))
                    $experimentations = (new Experimentation())->allForOwner($id);
            }
        }
        catch (\Throwable $e)
        {
            error_log($e->getMessage());
        }

        // Mode démo : données de test quel que soit le rôle
        if (Demo::enabled())
            {
            if ($experimentations === [])
            {
                $experimentations = Demo::experimentations();
                $inscriptions = Demo::mesInscriptions();
            }
            if ($notifications === [])
                $notifications = Demo::notifications();
        }

        // Participant : uniquement les expés où il est inscrit, ou qui ont encore des places
        if (in_array('Participant', $roles, true) && !in_array('Enseignant-chercheur', $roles, true))
            $experimentations = $this->filtrerPourParticipant($experimentations, $inscriptions);

        $csrfToken = $this->csrfToken();
        View::render('home', compact('experimentations', 'notifications', 'inscriptions', 'csrfToken'));
    }

    /** Retourne le token CSRF de la session (créé s'il n'existe pas encore). */
    private function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token']))
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        return $_SESSION['csrf_token'];
    }

    /**
     * Garde une expérimentation si le participant y est inscrit (inscription non refusée)
     * ou s'il reste des places. Limite à 3 pour l'accueil.
     */
    private function filtrerPourParticipant(array $experimentations, array $inscriptions, int $limite = 3): array
    {
        $expesInscrit = [];
        foreach ($inscriptions as $ins)
        {
            if ($ins['statutIncription'] !== 'Refusée')
                $expesInscrit[(int) $ins['idExpe']] = true;
        }

        $resultat = array_filter(
            $experimentations,
            static fn (array $expe): bool => isset($expesInscrit[(int) $expe['idExpe']])
                || (int) ($expe['placesRestantes'] ?? 0) > 0
        );

        return array_slice(array_values($resultat), 0, $limite);
    }

    public function experimentations(): void
    {
        if (!in_array('Enseignant-chercheur', Authorization::rolesForCurrentUser(), true))
        {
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

        if (empty($_SESSION['csrf_token']))
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        
        $csrfToken = $_SESSION['csrf_token'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            $action = $_POST['action'] ?? '';
            $postedToken = $_POST['csrf_token'] ?? '';
            $selectedId = (int) ($_POST['idExpe'] ?? 0);
            $creating = $action === 'create';

            if (!is_string($postedToken) || !hash_equals($csrfToken, $postedToken))
                $error = 'Votre session a expiré. Rechargez la page et réessayez.';
            else
                if ($ownerId < 1)
                    $error = 'Connectez-vous pour gérer vos expérimentations.';
                else
                    if ($action === 'delete')
                    {
                        try
                        {
                            if ($selectedId < 1 || !$model->deleteForOwner($selectedId, $ownerId))
                                $error = 'Cette expérimentation est introuvable ou ne vous appartient pas.';
                            else
                            {
                                header('Location: /experimentations.php?deleted=1');
                                exit;
                            }  
                        }
                        catch (PDOException $exception)
                        {
                            error_log($exception->getMessage());
                            $error = 'La suppression a échoué. Les données liées sont restées intactes.';
                        }
                    }
                    else
                        if ($action === 'create' || $action === 'update')
                        {
                            $formValues = [
                                'nomExpe' => trim($_POST['nomExpe'] ?? ''),
                                'descExpe' => trim($_POST['descExpe'] ?? ''),
                                'statutExpe' => $_POST['statutExpe'] ?? '',
                                'dateDebutExpe' => $_POST['dateDebutExpe'] ?? '',
                                'dateFinExpe' => $_POST['dateFinExpe'] ?? '',
                            ];
                            $start = $this->parseExperimentDate($formValues['dateDebutExpe']);
                            $end = $this->parseExperimentDate($formValues['dateFinExpe']);

                            if ($formValues['nomExpe'] === '' || mb_strlen($formValues['nomExpe'], 'UTF-8') > 100)
                                $error = 'Le nom est obligatoire et ne peut pas dépasser 100 caractères.';
                            else
                                if (!in_array($formValues['statutExpe'], $statuses, true))
                                    $error = 'Sélectionnez un statut valide.';
                                else
                                    if ($start === null || $end === null || $end <= $start)
                                        $error = 'Renseignez des dates valides et une fin postérieure au début.';
                                    else
                                        if ($action === 'update' && ($selectedId < 1 || !$model->findForOwner($selectedId, $ownerId)))
                                            $error = 'Cette expérimentation est introuvable ou ne vous appartient pas.';
                                        else
                                        {
                                            $data = [
                                                'name' => $formValues['nomExpe'],
                                                'description' => $formValues['descExpe'] === '' ? null : $formValues['descExpe'],
                                                'status' => $formValues['statutExpe'],
                                                'start' => $start,
                                                'end' => $end,
                                            ];

                                            try
                                            {
                                                if ($action === 'create')
                                                    $selectedId = $model->create($data, $ownerId);
                                                else
                                                    $model->updateForOwner($selectedId, $ownerId, $data);
                                            
                                                header('Location: /experimentations.php?id=' . $selectedId . '&saved=1');
                                                exit;
                                            }
                                            catch (PDOException $exception)
                                            {
                                                error_log($exception->getMessage());
                                                $error = $exception->getCode() === '23000'
                                                    ? 'Une expérimentation porte déjà ce nom.'
                                                    : 'L’enregistrement a échoué. Vérifiez les informations puis réessayez.';
                                            }
                                            catch (\RuntimeException $exception)
                                            {
                                                $error = $exception->getMessage();
                                            }
                                        }
                            }
                            else
                                $error = 'Action non reconnue.';
        }

        $experimentations = [];
        try
        {
            $experimentations = $ownerId > 0 ? $model->allForOwner($ownerId) : [];
        }
        catch (\Throwable $e)
        {
            error_log($e->getMessage());
            $error = 'Impossible de charger les expérimentations (base de données indisponible).';
        }

        if (Demo::enabled() && $experimentations === [])
        {
            // la vue a besoin de statutExpe et des dates, absents des données de démo
            $experimentations = array_map(static fn (array $e): array => $e + [
                'statutExpe' => 'En cours',
                'dateDebutExpe' => '2026-10-01 09:00:00',
                'dateFinExpe' => '2026-12-01 18:00:00',
            ], Demo::experimentations());
        }
        
        $search = trim($_GET['q'] ?? '');
        if ($search !== '')
        {
            $experimentations = array_values(array_filter(
                $experimentations,
                static fn (array $experiment): bool => stripos($experiment['nomExpe'], $search) !== false
                    || stripos($experiment['descExpe'] ?? '', $search) !== false
            ));
        }

        $selected = null;
        if (!$creating && $selectedId > 0 && $ownerId > 0)
            $selected = $model->findForOwner($selectedId, $ownerId) ?: null;
        else
            if (!$creating && $experimentations !== [])
            {
                $selected = $experimentations[0];
                $selectedId = (int) $selected['idExpe'];
            }

        if ($formValues !== null && $selectedId > 0 && $action === 'update')
            $selected = array_merge($selected ?? [], $formValues);

        $notice = isset($_GET['saved']) ? 'Expérimentation enregistrée.' : (isset($_GET['deleted']) ? 'Expérimentation supprimée.' : '');
        View::render('experimentations', compact(
            'experimentations', 'selected', 'selectedId', 'creating', 'formValues', 'error', 'notice', 'search', 'ownerId', 'csrfToken', 'statuses'
        ) + ['pageCss' => 'expe.css']);
    }

    private function parseExperimentDate(string $value): ?string
    {
        $date = \DateTime::createFromFormat('!Y-m-d\TH:i', $value);
        return $date !== false && $date->format('Y-m-d\TH:i') === $value
            ? $date->format('Y-m-d H:i:s')
            : null;
    }

    public function inscriptionsExpe(): void
    {
        if (!in_array('Participant', Authorization::rolesForCurrentUser(), true))
        {
            Authorization::denyPageAccess();
            return;
        }

        $model = new Inscription();
        $idUtilisateur = (int) ($_SESSION['idUtilisateur'] ?? 0);
        $csrfToken = $this->csrfToken();
        $idExpe = 0;
        $creneaux = [];
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            $postedToken = $_POST['csrf_token'] ?? '';
            $idExpe = (int) filter_var($_POST['idExpe'] ?? 0, FILTER_VALIDATE_INT);
            $idCreneau = (int) filter_var($_POST['idCreneau'] ?? 0, FILTER_VALIDATE_INT);

            if (!is_string($postedToken) || !hash_equals($csrfToken, $postedToken))
                $error = 'Votre session a expiré. Rechargez la page et réessayez.';
            else
                if ($idExpe < 1 || $idUtilisateur < 1)
                    $error = 'Expérimentation invalide.';
                else
                {
                    try
                    {
                        $statut = Demo::enabled()
                            ? Demo::statutInscription($idExpe)
                            : $model->statutForUserAndExpe($idUtilisateur, $idExpe);

                        if ($statut !== null)
                            // Déjà une inscription (même refusée) : on ne peut pas se réinscrire
                            $error = Inscription::messageDejaInscrit($statut);
                        else
                            if ($idCreneau > 0) {
                                // Étape 2 : le créneau est choisi, on inscrit
                                if (Demo::enabled())
                                    Demo::inscrire($idExpe, $idCreneau);
                                else
                                    $model->create($idUtilisateur, $idExpe, $idCreneau);
                                
                                header('Location: /inscriptionsExpe.php?ok=1');
                                exit;
                            }
                            else
                            {
                                // Étape 1 : on propose les créneaux disponibles
                                $creneaux = Demo::enabled()
                                    ? Demo::creneauxPourExpe($idExpe)
                                    : $model->creneauxForExpe($idExpe);
                            }
                    }
                    catch (\DomainException $e)
                    {
                        // Inscription refusée par une règle métier : le message est fait pour l'utilisateur
                        $error = $e->getMessage();
                    }
                    catch (\Throwable $e)
                    {
                        error_log($e->getMessage());
                        $error = 'Une erreur technique est survenue. Réessayez plus tard.';
                    }
                }
        }

        $mesInscriptions = [];
        if (Demo::enabled())
            $mesInscriptions = Demo::mesInscriptions();
        else
        {
            try
            {
                $mesInscriptions = $model->listForUser($idUtilisateur);
            }
            catch (\Throwable $e)
            {
                error_log($e->getMessage());
                $error = $error ?: 'Impossible de charger vos inscriptions.';
            }
        }

        View::render('inscriptionsExpe', [
            'pageTitle'       => 'S3 - Mes inscriptions',
            'idExpe'          => $idExpe,
            'creneaux'        => $creneaux,
            'mesInscriptions' => $mesInscriptions,
            'error'           => $error,
            'success'         => isset($_GET['ok']),
            'csrfToken'       => $csrfToken,
        ]);
    }

    public function utilisateurs(): void
    {
        if (!in_array('Administrateur', Authorization::rolesForCurrentUser(), true))
        {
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
        if (!in_array('Administrateur', Authorization::rolesForCurrentUser(), true))
        {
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

    public function planning(): void
    {
        if (!Authorization::isAuthenticated())
        {
            header('Location: /signin.php');
            exit;
        }

        $monthParam = $_GET['month'] ?? date('Y-m');
        $month = \DateTime::createFromFormat('Y-m', $monthParam);
        
        if (!$month)
            $month = new \DateTime('first day of this month');
        else
            $month = $month->modify('first day of this month');

        $weekDays = [];
        $locale = \App\Core\I18n::getCurrentLocale();
        $formatter = new \IntlDateFormatter(
            $locale === 'fr' ? 'fr_FR' : 'en_US',
            \IntlDateFormatter::NONE,
            \IntlDateFormatter::NONE,
            null,
            null,
            'EEEE'
        );

        for ($i = 1; $i <= 7; $i++)
        {
            $day = clone $month;
            $day->modify('monday this week')->modify('+' . ($i - 1) . ' days');
            $weekDays[] = mb_strtoupper($formatter->format($day));
        }

        $startOfMonth = clone $month;
        $endOfMonth = clone $month;
        $endOfMonth->modify('last day of this month')->modify('+6 days');
        $startOfCalendar = clone $startOfMonth;
        $startOfCalendar->modify('monday this week');

        $calendarDays = [];
        $current = clone $startOfCalendar;
        $today = new \DateTime('today');
        $today->setTime(0, 0, 0);

        $events = $this->getEventsForMonth($month);

        while ($current <= $endOfMonth)
        {
            $isCurrentMonth = $current->format('Y-m') === $month->format('Y-m');
            $isToday = $current->format('Y-m-d') === $today->format('Y-m-d');
            $dayEvents = $events[$current->format('Y-m-d')] ?? [];

            $calendarDays[] = [
                'day' => (int) $current->format('d'),
                'label' => $current->format('Y-m-d'),
                'isCurrentMonth' => $isCurrentMonth,
                'isToday' => $isToday,
                'events' => $dayEvents,
            ];

            $current->modify('+1 day');
        }

        View::render('planning', [
            'pageTitle' => __t('nav.calendar'),
            'currentMonth' => $month->format('Y-m'),
            'weekDays' => $weekDays,
            'calendarDays' => $calendarDays,
            'pageCss' => 'Planning.css',
        ]);
    }

    private function getEventsForMonth(\DateTime $month): array
    {
        $events = [];
        $userId = (int) ($_SESSION['idUtilisateur'] ?? 0);

        try
        {
            $inscriptions = (new \App\Models\Inscription())->allForUser($userId);
            foreach ($inscriptions as $inscription)
            {
                $expe = (new \App\Models\Experimentation())->findById((int) $inscription['idExpe']);
                if ($expe && !empty($expe['dateDebutExpe']) && !empty($expe['dateFinExpe']))
                {
                    $start = new \DateTime($expe['dateDebutExpe']);
                    $end = new \DateTime($expe['dateFinExpe']);
                    $current = clone $start;
                    while ($current <= $end)
                    {
                        $key = $current->format('Y-m-d');
                        if (!isset($events[$key]))
                            $events[$key] = [];
                        
                        $events[$key][] = [
                            'title' => $expe['nomExpe'],
                            'time' => $current->format('H:i'),
                        ];
                        $current->modify('+1 day');
                    }
                }
            }
        }
        catch (\Throwable $e)
        {
            error_log($e->getMessage());
        }

        return $events;
    }

    public function mesExpeParticipant(): void
    {
        if (!in_array('Participant', Authorization::rolesForCurrentUser(), true))
        {
            Authorization::denyPageAccess();
            return;
        }

        $experimentations = [];
        $inscriptions = [];
        try
        {
            $userId = (int) ($_SESSION['idUtilisateur'] ?? 0);
            $raw = (new Inscription())->allForUser($userId);
            foreach ($raw as $row)
                $inscriptions[(int) $row['idExpe']] = ['statutIncription' => $row['statutIncription']];
            
            $experimentations = (new Experimentation())->latestOpen();
        }
        catch (\Throwable $e)
        {
            error_log($e->getMessage());
        }

        if (Demo::enabled() && $experimentations === [])
        {
            $experimentations = Demo::experimentations();
            $inscriptions = Demo::inscriptionsParExpe();
        }

        View::render('mesExpeParticipant', [
            'pageTitle' => 'Mes expérimentations',
            'experimentations' => $experimentations,
            'inscriptions' => $inscriptions,
        ]);
    }

    public function vueExpeParticipant(): void
    {
        $rawId = $_POST['idExpe'] ?? $_SESSION['idExpeCourante'] ?? null;
        $idExpe = filter_var($rawId, FILTER_VALIDATE_INT);

        if ($idExpe === false || $idExpe < 1)
        {
            header('Location: /mesExpeParticipant.php');
            exit;
        }

        $_SESSION['idExpeCourante'] = $idExpe;

        $expe = null;
        $membres = [];

        try
        {
            $expe = (new Experimentation())->findById($idExpe);
            // $membres = (new Experimentation())->findMembersByExpe($idExpe);
        }
        catch (\Throwable $e)
        {
            error_log($e->getMessage());
        }

        if (Demo::enabled() && !$expe)
        {
            $expe = Demo::experimentation($idExpe);
            $membres = Demo::membres();
        }

        View::render('vueExpeParticipant', [
            'pageTitle' => 'Expérimentation',
            'idExpe'    => $idExpe,
            'expe'      => $expe,
            'membres'   => $membres,
        ]);
    }

    public function vueStatsParticipant(): void
    {
        $rawId = $_POST['idExpe'] ?? $_SESSION['idExpeCourante'] ?? null;
        $idExpe = filter_var($rawId, FILTER_VALIDATE_INT);

        if ($idExpe === false || $idExpe < 1)
        {
            header('Location: /mesExpeParticipant.php');
            exit;
        }

        $_SESSION['idExpeCourante'] = $idExpe;

        $expe = null;
        $inscriptions = [];
        $creneaux = [];

        try
        {
            $expe = (new Experimentation())->findById($idExpe);
            // $inscriptions = (new Inscription())->allForStats($idExpe);
            // $creneaux = (new Creneau())->allForExpe($idExpe);
        }
        catch (\Throwable $e)
        {
            error_log($e->getMessage());
        }

        if (Demo::enabled() && $inscriptions === [])
        {
            $expe = $expe ?: Demo::experimentation($idExpe);
            $inscriptions = Demo::inscriptionsStats();
            $creneaux = Demo::creneaux();
        }

        View::render('vueStatsParticipant', [
            'pageTitle' => 'Statistiques expérimentation',
            'idExpe'    => $idExpe,
            'expe'      => $expe,
            'stats'     => $this->buildStats($idExpe, $inscriptions, $creneaux),
        ]);
    }

    private function buildStats(int $idExpe, array $inscriptions, array $creneaux): array
    {
        $lignes = array_values(array_filter(
            $inscriptions,
            fn (array $i): bool => (int) $i['idExpe'] === $idExpe
        ));
        usort($lignes, fn (array $a, array $b): int => strcmp($a['dateInscription'], $b['dateInscription']));

        $stats = [
            'jours'                => [],
            'inscriptionsCumulees' => [],
            'accepteesCumulees'    => [],
            'pctAcceptees'         => [],
            'pctEnAttente'         => [],
            'retributionLabels'    => [],
            'retributions'         => [],
            'creneauxLabels'       => [],
            'remplissage'          => [],
        ];

        $parJour = [];
        foreach ($lignes as $ligne)
            $parJour[$ligne['dateInscription']][] = $ligne['statut'];
        
        ksort($parJour);

        $total = 0;
        $acceptees = 0;
        $enAttente = 0;

        foreach ($parJour as $jour => $statuts)
        {
            foreach ($statuts as $statut)
            {
                $total++;
                if ($statut === 'Acceptée')
                    $acceptees++;
                else
                    if ($statut === 'En attente')
                        $enAttente++;
            }

            $stats['jours'][]                = date('d/m', strtotime($jour));
            $stats['inscriptionsCumulees'][] = $total;
            $stats['accepteesCumulees'][]    = $acceptees;
            $stats['pctAcceptees'][]         = round($acceptees * 100 / $total, 1);
            $stats['pctEnAttente'][]         = round($enAttente * 100 / $total, 1);
        }

        foreach ($lignes as $ligne)
        {
            $stats['retributionLabels'][] = '#' . $ligne['idInscription'];
            $stats['retributions'][]      = $ligne['retribution'];
        }

        foreach ($creneaux as $creneau)
        {
            if ((int) $creneau['idExpe'] !== $idExpe)
                continue;
    
            $inscrits = count(array_filter(
                $lignes,
                fn (array $l): bool => (int) $l['idCreneau'] === (int) $creneau['idCreneau']
            ));

            $stats['creneauxLabels'][] = 'C' . $creneau['idCreneau'];
            $stats['remplissage'][]    = round($inscrits * 100 / $creneau['max'], 1);
        }

        return $stats;
    }

    public function profilUtilisateur(): void
    {
        if (!Authorization::isAuthenticated())
        {
            header('Location: /signin.php');
            exit;
        }

        $idUtilisateur = filter_var($_SESSION['idUtilisateur'] ?? null, FILTER_VALIDATE_INT);

        if ($idUtilisateur === false || $idUtilisateur < 1)
        {
            header('Location: /');
            exit;
        }

        $user = null;

        try
        {
            $user = (new \App\Models\User())->findById($idUtilisateur);
        }
        catch (\Throwable $e)
        {
            error_log($e->getMessage());
        }

        if (Demo::enabled() && !$user)
        {
            $user = [
                'idUtilisateur'     => $idUtilisateur,
                'nomUtilisateur'    => $_SESSION['nomUtilisateur'] ?? 'Chrome',
                'prenomUtilisateur' => $_SESSION['prenomUtilisateur'] ?? 'Michel',
                'dateNaissance'     => $_SESSION['dateNaissance'] ?? '2005-08-20',
                'genreUtilisateur'  => $_SESSION['genreUtilisateur'] ?? 'Homme',
                'languePrincipale'  => $_SESSION['languePrincipale'] ?? 'Français',
                'emailUtilisateur'  => $_SESSION['emailUtilisateur'] ?? 'michel.chrome@labo-lemans.fr',
                'roles'             => $_SESSION['roles'] ?? ['Participant'],
            ];
        }

        if (!$user)
        {
            header('Location: /');
            exit;
        }

        $age = $this->calculerAge($user['dateNaissance'] ?? null);

        $rolesUtilisateur = [];

        try
        {
            $rolesUtilisateur = (new \App\Models\User())->getRoles($idUtilisateur);
        }
        catch (\Throwable $e)
        {
            error_log($e->getMessage());
        }

        if (Demo::enabled() && $rolesUtilisateur === [] && (int) $idUtilisateur === (int) ($_SESSION['idUtilisateur'] ?? 0))
            $rolesUtilisateur = $_SESSION['roles'] ?? ['Participant'];

        View::render('profilUtilisateur', [
            'pageTitle'     => 'Profil utilisateur',
            'idUtilisateur' => $idUtilisateur,
            'user'          => $user,
            'age'           => $age,
            'roles'         => $rolesUtilisateur,
            'pageCss'       => 'profil.css',
        ]);
    }

    private function calculerAge(?string $dateNaissance): ?int
    {
        if (empty($dateNaissance))
            return null;

        try
        {
            $naissance = new \DateTimeImmutable($dateNaissance);
            $aujourdhui = new \DateTimeImmutable('today');

            if ($naissance > $aujourdhui)
                return null;

            return $naissance->diff($aujourdhui)->y;
        }
        catch (\Exception)
        {
            return null;
        }
    }

    public function editerProfil(): void
    {
        if (!Authorization::isAuthenticated())
        {
            header('Location: /signin.php');
            exit;
        }

        $idUtilisateur = filter_var($_SESSION['idUtilisateur'] ?? null, FILTER_VALIDATE_INT);

        if ($idUtilisateur === false || $idUtilisateur < 1)
        {
            header('Location: /');
            exit;
        }

        $userModel = new \App\Models\User();
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            $nom           = trim($_POST['nomUtilisateur'] ?? '');
            $prenom        = trim($_POST['prenomUtilisateur'] ?? '');
            $email         = trim($_POST['emailUtilisateur'] ?? '');
            $dateNaissance = $_POST['dateNaissance'] ?? null;
            $genre         = $_POST['genreUtilisateur'] ?? null;
            $langue        = $_POST['languePrincipale'] ?? null;

            if ($nom === '' || $prenom === '' || $email === '')
                $error = 'Le nom, le prénom et l’adresse email sont obligatoires.';
            else
                if (!filter_var($email, FILTER_VALIDATE_EMAIL))
                    $error = 'Adresse email invalide.';
                else
                {
                    try {
                        $userModel->update($idUtilisateur, [
                            'nomUtilisateur'    => $nom,
                            'prenomUtilisateur' => $prenom,
                            'emailUtilisateur'  => $email,
                            'dateNaissance'     => $dateNaissance,
                            'genreUtilisateur'  => $genre,
                            'languePrincipale'  => $langue,
                        ]);

                        $_SESSION['nomUtilisateur']    = $nom;
                        $_SESSION['prenomUtilisateur'] = $prenom;
                        $_SESSION['emailUtilisateur']  = $email;
                        $_SESSION['dateNaissance']     = $dateNaissance;
                        $_SESSION['genreUtilisateur']  = $genre;
                        $_SESSION['languePrincipale']  = $langue;

                        header('Location: /profilUtilisateur.php?updated=1');
                        exit;
                    }
                    catch (\Throwable $e)
                    {
                        error_log($e->getMessage());
                        $error = 'Erreur lors de la mise à jour du profil.';
                    }
                }
        }

        $user = null;
        try
        {
            $user = $userModel->findById($idUtilisateur);
        }
        catch (\Throwable $e)
        {
            error_log($e->getMessage());
        }

        if (Demo::enabled() && !$user)
        {
            $user = [
                'idUtilisateur'     => $idUtilisateur,
                'nomUtilisateur'    => $_SESSION['nomUtilisateur'] ?? 'Chrome',
                'prenomUtilisateur' => $_SESSION['prenomUtilisateur'] ?? 'Michel',
                'emailUtilisateur'  => $_SESSION['emailUtilisateur'] ?? 'michel.chrome@labo-lemans.fr',
                'dateNaissance'     => $_SESSION['dateNaissance'] ?? '2005-08-20',
                'genreUtilisateur'  => $_SESSION['genreUtilisateur'] ?? 'Homme',
                'languePrincipale'  => $_SESSION['languePrincipale'] ?? 'Français',
            ];
        }

        View::render('editerProfil', [
            'pageTitle' => 'Modifier mon profil',
            'user'      => $user,
            'error'     => $error,
            'pageCss'   => 'profil.css',
        ]);
    }

    public function parametres(): void
    {
        if (!Authorization::isAuthenticated())
        {
            header('Location: /signin.php');
            exit;
        }

        $themes = ['light', 'catppuccin', 'gruvbox', 'dark'];
        $locales = \App\Core\I18n::getAvailableLocales();
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest';

        if ($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            $theme = $_POST['theme'] ?? '';
            $locale = $_POST['locale'] ?? '';

            $changed = false;
            if (in_array($theme, $themes, true))
            {
                $_SESSION['theme'] = $theme;
                $changed = true;
            }
            
            if (array_key_exists($locale, $locales))
            {
                $_SESSION['locale'] = $locale;
                \App\Core\I18n::setLocale($locale);
                $changed = true;
            }

            if ($isAjax)
            {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => $changed,
                    'theme' => $_SESSION['theme'] ?? 'light',
                    'locale' => $_SESSION['locale'] ?? 'fr',
                ]);
                exit;
            }
            header('Location: /parametres.php');
            exit;
        }

        View::render('parametres', [
            'pageTitle' => 'Paramètres',
            'theme'     => $_SESSION['theme'] ?? 'light',
            'themes'    => $themes,
            'locale'    => $_SESSION['locale'] ?? 'fr',
            'locales'   => $locales,
        ]);
    }

    public function gestionExpe(): void
    {
        if (!in_array('Enseignant-chercheur', Authorization::rolesForCurrentUser(), true))
        {
            Authorization::denyPageAccess();
            return;
        }

        $rawId = $_GET['idExpe'] ?? $_POST['idExpe'] ?? $_SESSION['idExpeCourante'] ?? null;
        $idExpe = filter_var($rawId, FILTER_VALIDATE_INT);

        if ($idExpe === false || $idExpe < 1)
        {
            header('Location: /mesExpeParticipant.php');
            exit;
        }

        $_SESSION['idExpeCourante'] = $idExpe;

        if (empty($_SESSION['csrf_token']))
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        
        $csrfToken = $_SESSION['csrf_token'];

        $model = new Experimentation();
        $expe = null;
        $error = '';
        $notice = '';

        try
        {
            $expe = $model->findById($idExpe);
            if (!$expe)
                $error = 'Expérimentation introuvable.';
            
        }
        catch (\Throwable $e)
        {
            error_log($e->getMessage());
            $error = 'Erreur lors du chargement de l’expérimentation.';
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $expe)
        {
            $postedToken = $_POST['csrf_token'] ?? '';
            if (!is_string($postedToken) || !hash_equals($csrfToken, $postedToken))
                $error = 'Votre session a expiré. Rechargez la page et réessayez.';
            else
            {
                $action = $_POST['action'] ?? '';
                if ($action === 'update')
                {
                    $nom = trim($_POST['nomExpe'] ?? '');
                    $desc = trim($_POST['descExpe'] ?? '');
                    $statut = $_POST['statutExpe'] ?? '';
                    $start = $this->parseExperimentDate($_POST['dateDebutExpe'] ?? '');
                    $end = $this->parseExperimentDate($_POST['dateFinExpe'] ?? '');

                    $statuses = ['En cours', 'Terminée', 'Stoppée'];

                    if ($nom === '' || mb_strlen($nom, 'UTF-8') > 100)
                        $error = 'Le nom est obligatoire et ne peut pas dépasser 100 caractères.';
                    else
                        if (!in_array($statut, $statuses, true))
                            $error = 'Sélectionnez un statut valide.';
                        else
                            if ($start === null || $end === null || $end <= $start)
                                $error = 'Renseignez des dates valides et une fin postérieure au début.';
                            else
                            {
                                try
                                {
                                    $model->updateForOwner($idExpe, (int) ($_SESSION['idUtilisateur'] ?? 0), [
                                        'name' => $nom,
                                        'description' => $desc === '' ? null : $desc,
                                        'status' => $statut,
                                        'start' => $start,
                                        'end' => $end,
                                    ]);
                                    $notice = 'Expérimentation enregistrée.';
                                    $expe = $model->findById($idExpe) ?: $expe;
                                }
                                catch (\Throwable $e)
                                {
                                    error_log($e->getMessage());
                                    $error = 'L’enregistrement a échoué. Vérifiez les informations puis réessayez.';
                                }
                            }
                }
            }
        }

        View::render('gestionExpe', [
            'pageTitle' => 'Gestion de l’expérimentation',
            'idExpe'    => $idExpe,
            'expe'      => $expe,
            'error'     => $error,
            'notice'    => $notice,
        ]);
    }

    public function participantsExpe(): void
    {
        if (!in_array('Enseignant-chercheur', Authorization::rolesForCurrentUser(), true))
        {
            Authorization::denyPageAccess();
            return;
        }

        $rawId = $_GET['idExpe'] ?? $_POST['idExpe'] ?? $_SESSION['idExpeCourante'] ?? null;
        $idExpe = filter_var($rawId, FILTER_VALIDATE_INT);

        if ($idExpe === false || $idExpe < 1)
        {
            header('Location: /mesExpeParticipant.php');
            exit;
        }

        $_SESSION['idExpeCourante'] = $idExpe;

        $expe = null;
        $participants = [];

        try
        {
            $expe = (new Experimentation())->findById($idExpe);
            $participants = (new Inscription())->allForExpe($idExpe);
        }
        catch (\Throwable $e)
        {
            error_log($e->getMessage());
        }

        View::render('participantsExpe', [
            'pageTitle'   => 'Participants de l’expérimentation',
            'idExpe'      => $idExpe,
            'expe'        => $expe,
            'participants' => $participants,
        ]);
    }

    public function documents(): void
    {
        if (!Authorization::isAuthenticated())
        {
            header('Location: /signin.php');
            exit;
        }

        $rawId = $_GET['idExpe'] ?? $_POST['idExpe'] ?? $_SESSION['idExpeCourante'] ?? null;
        $idExpe = filter_var($rawId, FILTER_VALIDATE_INT);

        if ($idExpe === false || $idExpe < 1)
        {
            header('Location: /mesExpeParticipant.php');
            exit;
        }

        $_SESSION['idExpeCourante'] = $idExpe;

        $userId = (int) ($_SESSION['idUtilisateur'] ?? 0);
        $roles = Authorization::rolesForCurrentUser();
        $isAdmin = in_array('Administrateur', $roles, true);
        $isTeacher = in_array('Enseignant-chercheur', $roles, true);
        $isParticipant = in_array('Participant', $roles, true);

        $documentModel = new Document();
        $expeModel = new Experimentation();
        $inscriptionModel = new Inscription();

        $expe = null;
        $isOwner = false;
        $isInscrit = false;
        $error = '';
        $notice = '';

        try
        {
            $expe = $expeModel->findById($idExpe);
            if ($expe === false || $expe === null)
                $error = 'Expérimentation introuvable.';
            else
                if ($isTeacher)
                    $isOwner = $expeModel->findForOwner($idExpe, $userId) !== false;
                else
                    if ($isParticipant)
                    {
                        foreach ($inscriptionModel->allForUser($userId) as $inscription)
                        {
                            if ((int) ($inscription['idExpe'] ?? 0) === $idExpe)
                            {
                                $isInscrit = true;
                                break;
                            }
                        }
                    }
        }
        catch (\Throwable $e)
        {
            error_log($e->getMessage());
            $error = 'Erreur lors du chargement de l’expérimentation.';
        }

        $canManage = $isAdmin || ($isTeacher && $isOwner);
        $peutLire = $canManage || ($isParticipant && $isInscrit);

        $idDossier = filter_var($_GET['idDossier'] ?? $_POST['idDossier'] ?? null, FILTER_VALIDATE_INT);
        $idDossier = $idDossier === false ? null : $idDossier;
        $idTag = filter_var($_GET['idTag'] ?? null, FILTER_VALIDATE_INT);
        $idTag = $idTag === false ? null : $idTag;

        if (!$peutLire)
        {
            Authorization::denyPageAccess();
            return;
        }

        if (isset($_GET['id'], $_GET['download']) || isset($_GET['id'], $_GET['preview']))
        {
            $this->servirDocument($documentModel, $idExpe, $peutLire, $isAdmin, $isTeacher, $isParticipant, $isInscrit, $isOwner);
            return;
        }

        if (empty($_SESSION['csrf_token']))
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        
        $csrfToken = $_SESSION['csrf_token'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            $postedToken = $_POST['csrf_token'] ?? '';
            if (!is_string($postedToken) || !hash_equals($csrfToken, $postedToken))
                $error = 'Votre session a expiré. Rechargez la page et réessayez.';
            else
            {
                $action = $_POST['action'] ?? '';
                try
                {
                    if ($action === 'upload')
                    {
                        if (!$canManage)
                            $error = 'Vous n’avez pas le droit d’importer des documents sur cette expérimentation.';
                        else
                        {
                            $postedDossier = $_POST['idDossier'] ?? null;
                            $postedDossier = $postedDossier === '' || $postedDossier === null ? null : (int) $postedDossier;
                            $this->importerDocument($documentModel, $idExpe, $userId, $postedDossier, $_POST['tags'] ?? '');
                            $notice = 'Document importé.';
                        }
                    }
                    else
                        if ($action === 'createDossier')
                        {
                            if (!$canManage)
                                $error = 'Vous n’avez pas le droit de créer un dossier.';
                            else
                            {
                                $nomDossier = trim($_POST['nomDossier'] ?? '');
                                if ($nomDossier === '' || mb_strlen($nomDossier, 'UTF-8') > 100)
                                    $error = 'Le nom du dossier est obligatoire et ne peut pas dépasser 100 caractères.';
                                else
                                {
                                    try
                                    {
                                        $documentModel->createDossier([
                                            'nomDossier' => $nomDossier,
                                            'idExpe' => $idExpe,
                                            'idDossierParent' => $idDossier,
                                        ], $userId);

                                        $notice = 'Dossier créé.';
                                    }
                                    catch (\Throwable $e)
                                    {
                                        error_log($e->getMessage());
                                        $error = 'La création du dossier a échoué.';
                                    }
                                }
                            }
                        }
                        else
                            if ($action === 'deleteDossier')
                            {
                                if (!$canManage)
                                    $error = 'Vous n’avez pas le droit de supprimer un dossier.';
                                else
                                {
                                    $idDossierDel = (int) ($_POST['idDossierDel'] ?? 0);
                                    if (!$documentModel->deleteDossier($idDossierDel))
                                        $error = 'Le dossier est introuvable, non vide ou ne vous appartient pas.';
                                    else
                                        $notice = 'Dossier supprimé.';
                                }
                            }
                            else
                                if ($action === 'delete')
                                {
                                    if (!$canManage)
                                        $error = 'Vous n’avez pas le droit de supprimer ce document.';
                                    else
                                    {
                                        $idDocument = (int) ($_POST['idDocument'] ?? 0);
                                        $document = $documentModel->find($idDocument);
                                        if (!$document || (int) $document['idExpe'] !== $idExpe)
                                            $error = 'Ce document est introuvable.';
                                        else
                                            if (!$isAdmin && ((int) $document['idUtilisateur'] !== $userId || !$isOwner))
                                                $error = 'Vous ne pouvez supprimer que vos propres documents.';
                                            else
                                            {
                                                $chemin = $documentModel->filePath((int) $idExpe, $document['nomFichier']);
                                                if (is_file($chemin))
                                                    @unlink($chemin);
                                            }
                                            $documentModel->delete($idDocument);
                                            $notice = 'Document supprimé.';
                                    }
                                }
                                else
                                    if ($action === 'visibility')
                                    {
                                        if (!$canManage)
                                            $error = 'Vous n’avez pas le droit de modifier la visibilité de ce document.';
                                        else
                                        {
                                            $idDocument = (int) ($_POST['idDocument'] ?? 0);
                                            $visible = (int) ($_POST['visible'] ?? 0) === 1;
                                            $document = $documentModel->find($idDocument);
                                            if (!$document || (int) $document['idExpe'] !== $idExpe)
                                                $error = 'Ce document est introuvable.';
                                            else
                                                if (!$documentModel->setVisibility($idDocument, $visible))
                                                    $error = 'La visibilité n’a pas pu être modifiée.';
                                                else
                                                    $notice = 'Visibilité mise à jour.';
                                        }
                                    }
                                    else
                                        $error = 'Action non reconnue.';
                }
                catch (\Throwable $e)
                {
                    error_log($e->getMessage());
                    $error = 'L’action a échoué. Réessayez.';
                }
            }
        }

        $documents = $documentModel->documentsForExpe($idExpe, $userId, $roles, $canManage, $peutLire && !$canManage, $idDossier, $idTag);

        $dossiers = $documentModel->dossiersForExpe($idExpe);
        $dossierPath = $idDossier !== null ? $documentModel->dossierPath($idDossier) : [];
        $allTags = $documentModel->allTagsForExpe($idExpe);

        View::render('documents', compact(
            'idExpe', 'expe', 'documents', 'dossiers', 'dossierPath', 'idDossier', 'allTags', 'idTag', 'documentModel',
            'userId', 'roles', 'isAdmin', 'isTeacher', 'isParticipant',
            'canManage', 'isOwner', 'isInscrit', 'csrfToken', 'error', 'notice'
        ) + ['pageCss' => 'documents.css']);
    }

    private function importerDocument(Document $documentModel, int $idExpe, int $userId, $idDossier = null, string $tags = ''): void
    {
        $file = $_FILES['fichier'] ?? null;
        if (!$file || !is_uploaded_file($file['tmp_name']))
            throw new \RuntimeException('Aucun fichier reçu.');

        if ($file['error'] !== UPLOAD_ERR_OK)
            throw new \RuntimeException('Erreur lors de l’importation du fichier.');
        
        if ($file['size'] > Document::MAX_SIZE)
            throw new \RuntimeException('Le fichier est trop lourd (20 Mo maximum).');

        $mime = mime_content_type($file['tmp_name']);
        $nomOriginal = basename($file['name']);
        $nomDisque = bin2hex(random_bytes(6)) . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $nomOriginal);
        $directory = $documentModel->storageDir() . '/' . $idExpe;
        if (!is_dir($directory) && !@mkdir($directory, 0770, true) && !is_dir($directory))
            throw new \RuntimeException('Impossible de créer le dossier de stockage.');
        
        $destination = $directory . '/' . $nomDisque;
        if (!move_uploaded_file($file['tmp_name'], $destination))
            throw new \RuntimeException('Échec de l’écriture du fichier.');

        // create() gère déjà sa propre transaction — ne pas l'emballer ici (évite "already an active transaction")
        $documentModel->create([
            'nomDocument' => $nomOriginal,
            'nomFichier' => $nomDisque,
            'typeMime' => $mime,
            'tailleFichier' => (int) $file['size'],
            'idExpe' => $idExpe,
            'idDossier' => $idDossier,
            'visiblePourParticipant' => isset($_POST['visiblePourParticipant']) ? 1 : 0,
            'tags' => array_filter(array_map('trim', explode(',', $tags))),
        ], $userId);
    }

    private function servirDocument(Document $documentModel, int $idExpe, bool $peutLire, bool $isAdmin, bool $isTeacher, bool $isParticipant, bool $isInscrit, bool $isOwner): void
    {
        $idDocument = (int) ($_GET['id'] ?? 0);
        $document = $documentModel->find($idDocument);

        if (!$document || (int) $document['idExpe'] !== $idExpe)
        {
            http_response_code(404);
            echo 'Document introuvable.';
            return;
        }

        $autorise = $peutLire
            && ($isAdmin || !$isParticipant || ((int) $document['visiblePourParticipant'] === 1 && $isInscrit));

        if (!$autorise)
        {
            http_response_code(403);
            echo 'Accès interdit.';
            return;
        }

        $chemin = $documentModel->filePath((int) $idExpe, $document['nomFichier']);
        if (!is_file($chemin))
        {
            http_response_code(404);
            echo 'Fichier introuvable sur le serveur.';
            return;
        }

        $nom = str_replace(['"', "\r", "\n"], '', $document['nomDocument']);
        header('Content-Type: ' . $document['typeMime']);
        header('Content-Disposition: ' . (isset($_GET['download']) ? 'attachment' : 'inline') . '; filename="' . $nom . '"');
        header('Content-Length: ' . $document['tailleFichier']);
        header('Cache-Control: private, max-age=0');
        readfile($chemin);
        exit;
    }

    // =========================================================================
    // CONSENTEMENT (RGPD)
    // =========================================================================

    public function consentement(): void
    {
        if (!Authorization::isAuthenticated())
        {
            header('Location: /signin.php');
            exit;
        }

        $rawId = $_GET['idExpe'] ?? $_POST['idExpe'] ?? $_SESSION['idExpeCourante'] ?? null;
        $idExpe = filter_var($rawId, FILTER_VALIDATE_INT);

        if ($idExpe === false || $idExpe < 1)
        {
            header('Location: /mesExpeParticipant.php');
            exit;
        }

        $_SESSION['idExpeCourante'] = $idExpe;

        $userId = (int) ($_SESSION['idUtilisateur'] ?? 0);
        $roles = Authorization::rolesForCurrentUser();
        $isParticipant = in_array('Participant', $roles, true);
        $isTeacher = in_array('Enseignant-chercheur', $roles, true);
        $isAdmin = in_array('Administrateur', $roles, true);

        $consentementModel = new \App\Models\Consentement();
        $expeModel = new \App\Models\Experimentation();
        $inscriptionModel = new \App\Models\Inscription();

        $expe = null;
        $isOwner = false;
        $isInscrit = false;
        $error = '';
        $notice = '';

        try
        {
            $expe = $expeModel->findById($idExpe);
            if (!$expe)
                $error = 'Expérimentation introuvable.';
            else
                if ($isTeacher)
                    $isOwner = $expeModel->findForOwner($idExpe, $userId) !== false;
                else
                    if ($isParticipant)
                    {
                        foreach ($inscriptionModel->allForUser($userId) as $inscription)
                        {
                            if ((int) ($inscription['idExpe'] ?? 0) === $idExpe)
                            {
                                $isInscrit = true;
                                break;
                            }
                        }
                    }
        }
        catch (\Throwable $e)
        {
            error_log($e->getMessage());
            $error = 'Erreur lors du chargement de l\'expérimentation.';
        }

        // Participant can view/sign if registered, Teacher can view if owner
        $peutVoir = $isAdmin || ($isTeacher && $isOwner) || ($isParticipant && $isInscrit);
        $peutSigner = $isParticipant && $isInscrit;

        if (!$peutVoir)
        {
            Authorization::denyPageAccess();
            return;
        }

        // Get existing consentement
        $consentement = null;
        try
        {
            $consentement = $consentementModel->findByExpeAndUser($idExpe, $userId);
        }
        catch (\Throwable $e)
        {
            error_log($e->getMessage());
        }

        // Handle consent submission (participant only)
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $peutSigner)
        {
            if (empty($_SESSION['csrf_token']))
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            $csrfToken = $_SESSION['csrf_token'];
            $postedToken = $_POST['csrf_token'] ?? '';

            if (!is_string($postedToken) || !hash_equals($csrfToken, $postedToken))
                $error = 'Votre session a expiré. Rechargez la page et réessayez.';
            else
            {
                $action = $_POST['action'] ?? '';
                if ($action === 'signer')
                {
                    $accepte = isset($_POST['accepte']) && $_POST['accepte'] === '1';
                    try
                    {
                        if ($consentement)
                            $consentementModel->update((int) $consentement['idConsentement'], $accepte);
                        else
                            $consentementModel->create($idExpe, $userId, $accepte);
                        
                        $notice = $accepte ? __t('consent.signed') : 'Consentement refusé.';
                        $consentement = ['statutConsentement' => $accepte ? 1 : 0, 'dateConsentement' => date('Y-m-d H:i:s')];
                    }
                    catch (\Throwable $e)
                    {
                        error_log($e->getMessage());
                        $error = 'L\'enregistrement du consentement a échoué.';
                    }
                }
            }
        }

        if (empty($_SESSION['csrf_token']))
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        
        $csrfToken = $_SESSION['csrf_token'];

        View::render('consentement', [
            'pageTitle' => __t('consent.title'),
            'idExpe' => $idExpe,
            'expe' => $expe,
            'consentement' => $consentement,
            'peutSigner' => $peutSigner,
            'csrfToken' => $csrfToken,
            'error' => $error,
            'notice' => $notice,
            'isTeacher' => $isTeacher && $isOwner,
        ]);
    }

    public function consentementsExpe(): void
    {
        if (!in_array('Enseignant-chercheur', Authorization::rolesForCurrentUser(), true))
        {
            Authorization::denyPageAccess();
            return;
        }

        $rawId = $_GET['idExpe'] ?? $_POST['idExpe'] ?? $_SESSION['idExpeCourante'] ?? null;
        $idExpe = filter_var($rawId, FILTER_VALIDATE_INT);

        if ($idExpe === false || $idExpe < 1)
        {
            header('Location: /experimentations.php');
            exit;
        }

        $_SESSION['idExpeCourante'] = $idExpe;

        $userId = (int) ($_SESSION['idUtilisateur'] ?? 0);
        $consentementModel = new \App\Models\Consentement();
        $expeModel = new \App\Models\Experimentation();

        $expe = null;
        $isOwner = false;
        $error = '';

        try
        {
            $expe = $expeModel->findById($idExpe);
            if (!$expe)
                $error = 'Expérimentation introuvable.';
            else
                $isOwner = $expeModel->findForOwner($idExpe, $userId) !== false;
            
        }
        catch (\Throwable $e)
        {
            error_log($e->getMessage());
            $error = 'Erreur lors du chargement de l\'expérimentation.';
        }

        if (!$isOwner)
        {
            Authorization::denyPageAccess();
            return;
        }

        $consentements = [];
        try
        {
            $consentements = $consentementModel->findByExpe($idExpe);
        }
        catch (\Throwable $e)
        {
            error_log($e->getMessage());
        }

        // Get all registered participants for this experiment
        $inscrits = [];
        try
        {
            $inscrits = (new \App\Models\Inscription())->allForExpe($idExpe);
        }
        catch (\Throwable $e)
        {
            error_log($e->getMessage());
        }

        View::render('consentementsExpe', [
            'pageTitle' => 'Consentements - ' . ($expe['nomExpe'] ?? ''),
            'idExpe' => $idExpe,
            'expe' => $expe,
            'consentements' => $consentements,
            'inscrits' => $inscrits,
            'error' => $error,
        ]);
    }
}