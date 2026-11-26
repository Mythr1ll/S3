<?php
$currentPage = basename($_SERVER["PHP_SELF"]);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? "LabExp") ?></title>
    <link rel="stylesheet" href="/css/style.css">
    <?php
    // Feuille CSS propre à la page (ex: public/css/foo.css pour foo.php). Accepte aussi une liste
    // d'URLs (fichiers locaux ou CDN) pour les pages qui en ont besoin.
    $pageCss = $pageCss ?? (basename($currentPage, '.php') . '.css');
    foreach ((array) $pageCss as $cssFile):
        $href = is_file(__DIR__ . '/../../../public/css/' . $cssFile)
            ? '/css/' . $cssFile
            : $cssFile; ?>
        <link rel="stylesheet" href="<?= htmlspecialchars($href) ?>">
    <?php endforeach; ?>
</head>
<body>

<?php
$roles = $_SESSION['roles'] ?? [];
$isParticipant = in_array('Participant', $roles, true);
$canManageExperiments = $canManageExperiments ?? in_array('Enseignant-chercheur', $roles, true);
$canManageUsers = $canManageUsers ?? in_array('Administrateur', $roles, true);
$isAdmin = $isAdmin ?? in_array('Administrateur', $roles, true);

$notifications = [];
$unreadCount = 0;
if (isset($_SESSION['idUtilisateur'])) {
    $id = (int) $_SESSION['idUtilisateur'];
    try {
        $notifications = (new \App\Models\Notification())->allForUser($id);
        $unreadCount = count(array_filter($notifications, fn ($n) => (int) ($n['estLue'] ?? 1) === 0));
    } catch (\Throwable $e) {
        error_log($e->getMessage());
    }
}
?>

<header class="site-header">
    <div class="header-inner">

        <nav class="header-nav" aria-label="Navigation principale">
            <a href="/"
               class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">
                Accueil
            </a>

            <?php if ($canManageExperiments): ?>
                <a href="/experimentations.php"
                   class="<?= $currentPage === 'experimentations.php' ? 'active' : '' ?>">
                    Mes expérimentations
                </a>
            <?php endif; ?>

            <?php if ($isParticipant): ?>
                <a href="/inscriptions.php"
                   class="<?= $currentPage === 'inscriptions.php' ? 'active' : '' ?>">
                    Mes inscriptions
                </a>
                <a href="/mesExpeParticipant.php"
                   class="<?= $currentPage === 'mesExpeParticipant.php' ? 'active' : '' ?>">
                    Mes expérimentations
                </a>
            <?php endif; ?>

            <?php if ($canManageUsers): ?>
                <a href="/utilisateurs.php"
                   class="<?= $currentPage === 'utilisateurs.php' ? 'active' : '' ?>">
                    Utilisateurs
                </a>
            <?php endif; ?>

            <?php if ($isAdmin): ?>
                <a href="/admin.php"
                   class="<?= $currentPage === 'admin.php' ? 'active' : '' ?>">
                    Administration
                </a>
            <?php endif; ?>

            <?php if (isset($_SESSION['idUtilisateur'])): ?>
                <a href="/logout.php"
                   class="<?= $currentPage === 'logout.php' ? 'active' : '' ?>">
                    Déconnexion
                </a>
            <?php else: ?>
                <a href="/signin.php"
                   class="<?= $currentPage === 'signin.php' ? 'active' : '' ?>">
                    Connexion
                </a>
                <a href="/signup.php"
                   class="<?= $currentPage === 'signup.php' ? 'active' : '' ?>">
                    Créer un compte
                </a>
            <?php endif; ?>
        </nav>

        <div class="header-actions">

            <button type="button" class="header-icon notification-toggle" aria-label="Notifications" aria-expanded="false" aria-controls="notifications-panel">
                <?php if ($unreadCount > 0): ?>
                    <span class="notification-badge" aria-hidden="true"><?= (int) $unreadCount ?></span>
                <?php endif; ?>
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M18 16a6 6 0 0 0-6-6c0-1.1-.9-2-2-2s-2 .9-2 2a6 6 0 0 0-6 6v1h24v-1Z" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M12 22V20" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>

            <div id="notifications-panel" class="notifications-panel" hidden>
                <h3 class="notifications-title">Notifications</h3>
                <?php if (empty($notifications)): ?>
                    <p class="notifications-empty">Aucune notification.</p>
                <?php else: ?>
                    <ul class="notifications-list">
                        <?php foreach ($notifications as $notif): ?>
                            <li class="notification-item<?= (int) $notif['estLue'] === 0 ? ' notification-unread' : '' ?>">
                                <strong><?= htmlspecialchars($notif['sujetNotification']) ?></strong>
                                <p><?= htmlspecialchars($notif['contenuNotification']) ?></p>
                                <time><?= htmlspecialchars((new DateTime($notif['dateEnvoi']))->format('d/m/Y H:i')) ?></time>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <button type="button" class="header-icon" aria-label="Calendrier">
            </button>

            <span class="header-username"><?= htmlspecialchars($_SESSION['prenomUtilisateur'] ?? 'Utilisateur') ?> <?= htmlspecialchars($_SESSION['nomUtilisateur'] ?? '') ?></span>

            <div class="header-avatar" aria-label="Profil utilisateur">
                <?= strtoupper(substr($_SESSION['prenomUtilisateur'] ?? 'U', 0, 1) . (substr($_SESSION['nomUtilisateur'] ?? '', 0, 1))) ?>
            </div>

            <button type="button" class="header-icon" aria-label="Paramètres">
            </button>

        </div>

    </div>
</header>

<script>
    (function () {
        var toggle = document.querySelector('.notification-toggle');
        var panel = document.getElementById('notifications-panel');
        if (!toggle || !panel) return;

        function setOpen(open) {
            toggle.setAttribute('aria-expanded', String(open));
            if (open) {
                panel.removeAttribute('hidden');
            } else {
                panel.setAttribute('hidden', '');
            }
        }

        toggle.addEventListener('click', function (event) {
            event.stopPropagation();
            setOpen(!panel.hasAttribute('hidden'));
        });

        panel.addEventListener('click', function (event) {
            event.stopPropagation();
        });

        document.addEventListener('click', function () {
            setOpen(false);
        });
    })();
</script>
