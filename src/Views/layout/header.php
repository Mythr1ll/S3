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
<body class="theme-<?= htmlspecialchars($_SESSION['theme'] ?? 'light') ?>">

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

            <?php if (!isset($_SESSION['idUtilisateur'])): ?>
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

            <?php /* Chaque icône existe en 2 versions : .icon-light (foncée, thème clair) et
                     .icon-dark (blanche, tous les autres thèmes). Le choix est fait en CSS (header.scss). */ ?>
            <button type="button" class="header-icon notification-toggle" aria-label="Notifications"
                    aria-expanded="false" aria-controls="notifications-panel">
                <img class="icon-light" src="/icons/bell.svg" alt="cloche de notification">
                <img class="icon-dark" src="/icons/bell-white.png" alt="cloche de notification">
                <?php if ($unreadCount > 0): ?>
                    <span class="notification-badge"><?= (int) $unreadCount ?></span>
                <?php endif; ?>
            </button>

            <div id="notifications-panel" class="notifications-panel" hidden>
                <h3 class="notifications-title">Notifications</h3>
                <?php if (empty($notifications)): ?>
                    <p class="notifications-empty">rien a lire.</p>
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
                <img class="icon-light" src="/icons/calendrier-noir.png" alt="calendrier">
                <img class="icon-dark" src="/icons/calendrier-blanc.png" alt="calendrier">
            </button>

            <button type="button" class="header-icon theme-toggle" aria-label="Basculer le thème"
                    data-theme="<?= htmlspecialchars($_SESSION['theme'] ?? 'light') ?>">
                <img class="icon-light theme-icon-sun" src="/icons/sun.svg" alt="soleil" style="display:none;">
                <img class="icon-dark theme-icon-sun" src="/icons/sun-white.png" alt="soleil" style="display:none;">
                <img class="icon-light theme-icon-moon" src="/icons/moon.svg" alt="lune">
                <img class="icon-dark theme-icon-moon" src="/icons/moon-white.png" alt="lune">
            </button>

            <a class="card-link" href="/profilUtilisateur.php">
                <span class="header-username"><?= htmlspecialchars($_SESSION['prenomUtilisateur'] ?? 'Utilisateur') ?> <?= htmlspecialchars($_SESSION['nomUtilisateur'] ?? '') ?></span>
            </a>
            <div class="header-avatar" aria-label="Profil utilisateur">
                <?= strtoupper(substr($_SESSION['prenomUtilisateur'] ?? 'U', 0, 1) . (substr($_SESSION['nomUtilisateur'] ?? '', 0, 1))) ?>
            </div>

            <a href="/parametres.php" class="header-icon" aria-label="Paramètres">
                <img class="icon-light" src="/icons/parametre-noir.svg" alt="roue crantée">
                <img class="icon-dark" src="/icons/parametre-blanc.png" alt="roue crantée">
            </a>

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
            setOpen(panel.hasAttribute('hidden'));
        });

        panel.addEventListener('click', function (event) {
            event.stopPropagation();
        });

        document.addEventListener('click', function () {
            setOpen(false);
        });
    })();

    // Theme toggle
    (function () {
        var btn = document.querySelector('.theme-toggle');
        if (!btn) return;

        var sunIcons = btn.querySelectorAll('.theme-icon-sun');
        var moonIcons = btn.querySelectorAll('.theme-icon-moon');
        var currentTheme = btn.dataset.theme || 'light';
        var isDark = currentTheme !== 'light' && currentTheme !== 'catppuccin';

        function updateIcons() {
            sunIcons.forEach(function (img) { img.style.display = isDark ? 'inline' : 'none'; });
            moonIcons.forEach(function (img) { img.style.display = isDark ? 'none' : 'inline'; });
            btn.setAttribute('aria-label', isDark ? 'Activer le mode clair' : 'Activer le mode sombre');
        }

        function applyTheme(theme) {
            document.body.className = document.body.className.replace(/theme-\w+/, '');
            document.body.classList.add('theme-' + theme);
            btn.dataset.theme = theme;
            currentTheme = theme;
            isDark = theme !== 'light' && theme !== 'catppuccin';
            updateIcons();
        }

        // Initial
        updateIcons();

        btn.addEventListener('click', function () {
            var nextTheme = isDark ? 'light' : 'dark';
            applyTheme(nextTheme);

            // Persist via fetch
            fetch('/parametres.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: 'theme=' + encodeURIComponent(nextTheme)
            }).catch(function () {
                // Silencieux : le thème est déjà appliqué visuellement
            });
        });
    })();
</script>