<?php
$currentPage = basename($_SERVER["PHP_SELF"]);
$locale = \App\Core\I18n::getCurrentLocale();
$locales = \App\Core\I18n::getAvailableLocales();
?>
<!DOCTYPE html>
<html lang="<?= $locale === 'fr' ? 'fr' : 'en' ?>">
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

    <nav class="skip-links" aria-label="<?= __t('a11y.skip_main') ?>">
        <a href="#main-content" class="skip-link"><?= __t('a11y.skip_main') ?></a>
        <a href="#header-nav" class="skip-link"><?= __t('a11y.skip_nav') ?></a>
        <a href="#header-actions" class="skip-link"><?= __t('a11y.skip_actions') ?></a>
    </nav>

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

        <nav class="header-nav" aria-label="<?= __t('nav.home') ?>" id="header-nav">
            <a href="/"
               class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">
                <?= __t('nav.home') ?>
            </a>

            <?php if ($canManageExperiments): ?>
                <a href="/experimentations.php"
                   class="<?= $currentPage === 'experimentations.php' ? 'active' : '' ?>">
                    <?= __t('nav.experiments') ?>
                </a>
            <?php endif; ?>

            <?php if ($isParticipant): ?>
                <a href="/inscriptionsExpe.php"
                   class="<?= $currentPage === 'inscriptionsExpe.php' ? 'active' : '' ?>">
                    <?= __t('nav.my_registrations') ?>
                </a>
                <a href="/mesExpeParticipant.php"
                   class="<?= $currentPage === 'mesExpeParticipant.php' ? 'active' : '' ?>">
                    <?= __t('nav.my_experiments') ?>
                </a>
            <?php endif; ?>

            <?php if ($canManageUsers): ?>
                <a href="/utilisateurs.php"
                   class="<?= $currentPage === 'utilisateurs.php' ? 'active' : '' ?>">
                    <?= __t('nav.users') ?>
                </a>
            <?php endif; ?>

            <?php if ($isAdmin): ?>
                <a href="/admin.php"
                   class="<?= $currentPage === 'admin.php' ? 'active' : '' ?>">
                    <?= __t('nav.admin') ?>
                </a>
            <?php endif; ?>

            <?php if (!isset($_SESSION['idUtilisateur'])): ?>
                <a href="/signin.php"
                   class="<?= $currentPage === 'signin.php' ? 'active' : '' ?>">
                    <?= __t('nav.login') ?>
                </a>
                <a href="/signup.php"
                   class="<?= $currentPage === 'signup.php' ? 'active' : '' ?>">
                    <?= __t('nav.register') ?>
                </a>
            <?php endif; ?>
        </nav>

        <div class="header-actions" id="header-actions">

            <?php /* Chaque icône existe en 2 versions : .icon-light (foncée, thème clair) et
                     .icon-dark (blanche, tous les autres thèmes). Le choix est fait en CSS (header.scss). */ ?>
            <button type="button" class="header-icon notification-toggle" aria-label="<?= __t('notif.title') ?>"
                    aria-expanded="false" aria-controls="notifications-panel"
                    data-theme-light="<?= __t('theme.activate_light') ?>"
                    data-theme-dark="<?= __t('theme.activate_dark') ?>">
                <img class="icon-light" src="/icons/bell.svg" alt="<?= __t('icon.bell') ?>">
                <img class="icon-dark" src="/icons/bell-white.png" alt="<?= __t('icon.bell') ?>">
                <?php if ($unreadCount > 0): ?>
                    <span class="notification-badge"><?= (int) $unreadCount ?></span>
                <?php endif; ?>
            </button>

            <div id="notifications-panel" class="notifications-panel" hidden>
                <h3 class="notifications-title"><?= __t('notif.title') ?></h3>
                <?php if (empty($notifications)): ?>
                    <p class="notifications-empty"><?= __t('notif.empty') ?></p>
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

            <a href="/planning.php" class="header-icon" aria-label="<?= __t('nav.calendar') ?>">
                <img class="icon-light" src="/icons/calendrier-noir.png" alt="<?= __t('icon.calendar') ?>">
                <img class="icon-dark" src="/icons/calendrier-blanc.png" alt="<?= __t('icon.calendar') ?>">
            </a>

            <button type="button" class="header-icon theme-toggle" aria-label="<?= __t('a11y.toggle_theme') ?>"
                    data-theme="<?= htmlspecialchars($_SESSION['theme'] ?? 'light') ?>"
                    data-activate-light="<?= __t('theme.activate_light') ?>"
                    data-activate-dark="<?= __t('theme.activate_dark') ?>">
                <img class="icon-light theme-icon-sun" src="/icons/sun.svg" alt="<?= __t('icon.sun') ?>" style="display:none;">
                <img class="icon-dark theme-icon-sun" src="/icons/sun-white.png" alt="<?= __t('icon.sun') ?>" style="display:none;">
                <img class="icon-light theme-icon-moon" src="/icons/moon.svg" alt="<?= __t('icon.moon') ?>">
                <img class="icon-dark theme-icon-moon" src="/icons/moon-white.png" alt="<?= __t('icon.moon') ?>">
            </button>

            <button type="button" class="header-icon lang-toggle" aria-label="<?= __t('settings.language') ?>"
                    data-locale="<?= htmlspecialchars($_SESSION['locale'] ?? 'fr') ?>"
                    data-switch-en="<?= __t('lang.switch_to_en') ?>"
                    data-switch-fr="<?= __t('lang.switch_to_fr') ?>">
                <img class="icon-light" src="/icons/flag-fr.svg" alt="<?= __t('icon.flag.fr') ?>" style="display:none;">
                <img class="icon-dark" src="/icons/flag-fr-white.svg" alt="<?= __t('icon.flag.fr') ?>" style="display:none;">
                <img class="icon-light" src="/icons/flag-en.svg" alt="<?= __t('icon.flag.en') ?>">
                <img class="icon-dark" src="/icons/flag-en-white.svg" alt="<?= __t('icon.flag.en') ?>">
            </button>

            <a class="card-link" href="/profilUtilisateur.php">
                <span class="header-username"><?= htmlspecialchars($_SESSION['prenomUtilisateur'] ?? 'Utilisateur') ?> <?= htmlspecialchars($_SESSION['nomUtilisateur'] ?? '') ?></span>
            </a>
            <div class="header-avatar" aria-label="<?= __t('a11y.user_profile') ?>">
                <?= strtoupper(substr($_SESSION['prenomUtilisateur'] ?? 'U', 0, 1) . (substr($_SESSION['nomUtilisateur'] ?? '', 0, 1))) ?>
            </div>

            <a href="/parametres.php" class="header-icon" aria-label="<?= __t('nav.settings') ?>">
                <img class="icon-light" src="/icons/parametre-noir.svg" alt="<?= __t('icon.settings') ?>">
                <img class="icon-dark" src="/icons/parametre-blanc.png" alt="<?= __t('icon.settings') ?>">
            </a>

        </div>

    </div>
</header>

<script>
    (function () {
        var toggle = document.querySelector('.notification-toggle');
        var panel = document.getElementById('notifications-panel');
        if (!toggle || !panel) return;

        var lastFocusedElement = null;
        var focusableElementsSelector = 'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])';

        function getFocusableElements() {
            return Array.from(panel.querySelectorAll(focusableElementsSelector)).filter(function (el) {
                return el.offsetWidth > 0 || el.offsetHeight > 0;
            });
        }

        function setOpen(open) {
            toggle.setAttribute('aria-expanded', String(open));
            if (open) {
                panel.removeAttribute('hidden');
                lastFocusedElement = document.activeElement;
                var focusable = getFocusableElements();
                if (focusable.length > 0) {
                    focusable[0].focus();
                }
                document.addEventListener('keydown', trapFocus);
            } else {
                panel.setAttribute('hidden', '');
                document.removeEventListener('keydown', trapFocus);
                if (lastFocusedElement) {
                    lastFocusedElement.focus();
                }
            }
        }

        function trapFocus(event) {
            if (event.key !== 'Tab') return;
            var focusable = getFocusableElements();
            if (focusable.length === 0) return;
            var first = focusable[0];
            var last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }

        toggle.addEventListener('click', function (event) {
            event.stopPropagation();
            setOpen(panel.hasAttribute('hidden'));
        });

        toggle.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                setOpen(panel.hasAttribute('hidden'));
            } else if (event.key === 'Escape') {
                setOpen(false);
            }
        });

        panel.addEventListener('click', function (event) {
            event.stopPropagation();
        });

        panel.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                setOpen(false);
            }
        });

        document.addEventListener('click', function () {
            setOpen(false);
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !panel.hasAttribute('hidden')) {
                setOpen(false);
            }
        });
    })();
    (function () {
        var btn = document.querySelector('.theme-toggle');
        if (!btn) return;

        var sunIcons = btn.querySelectorAll('.theme-icon-sun');
        var moonIcons = btn.querySelectorAll('.theme-icon-moon');
        var currentTheme = btn.dataset.theme || 'light';
        var isDark = currentTheme !== 'light' && currentTheme !== 'catppuccin';
        var activateLight = btn.dataset.activateLight || 'Enable light mode';
        var activateDark = btn.dataset.activateDark || 'Enable dark mode';

        function updateIcons() {
            sunIcons.forEach(function (img) { img.style.display = isDark ? 'inline' : 'none'; });
            moonIcons.forEach(function (img) { img.style.display = isDark ? 'none' : 'inline'; });
            btn.setAttribute('aria-label', isDark ? activateLight : activateDark);
        }

        function applyTheme(theme) {
            document.body.className = document.body.className.replace(/theme-\w+/, '');
            document.body.classList.add('theme-' + theme);
            btn.dataset.theme = theme;
            currentTheme = theme;
            isDark = theme !== 'light' && theme !== 'catppuccin';
            updateIcons();
        }

        function toggleTheme() {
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
               
            });
        }

        updateIcons();

        btn.addEventListener('click', toggleTheme);

        btn.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                toggleTheme();
            }
        });
    })();

    (function () {
        document.addEventListener('keydown', function (event) {
            if (event.altKey && !event.ctrlKey && !event.metaKey) {
                if (event.key === 't' || event.key === 'T') {
                    event.preventDefault();
                    var themeBtn = document.querySelector('.theme-toggle');
                    if (themeBtn) themeBtn.click();
                } else if (event.key === 'n' || event.key === 'N') {
                    event.preventDefault();
                    var notifBtn = document.querySelector('.notification-toggle');
                    if (notifBtn) notifBtn.click();
                }
            }
        });
    })();

    (function () {
        var body = document.body;
        var hadKeyboardEvent = false;
        var keyboardModalityWhitelist = ['Tab', 'ArrowUp', 'ArrowDown', 'ArrowLeft', 'ArrowRight', 'Enter', 'Space', 'Escape', 'Home', 'End', 'PageUp', 'PageDown'];

        function onKeydown(event) {
            if (keyboardModalityWhitelist.indexOf(event.key) !== -1) {
                hadKeyboardEvent = true;
                body.classList.add('keyboard-nav');
            }
        }

        function onMousedown() {
            hadKeyboardEvent = false;
            body.classList.remove('keyboard-nav');
        }

        document.addEventListener('keydown', onKeydown, true);
        document.addEventListener('mousedown', onMousedown, true);
    })();

    // Language toggle
    (function () {
        var btn = document.querySelector('.lang-toggle');
        if (!btn) return;

        var frIcons = btn.querySelectorAll('[src*="flag-fr"]');
        var enIcons = btn.querySelectorAll('[src*="flag-en"]');
        var currentLocale = btn.dataset.locale || 'fr';
        var switchToEn = btn.dataset.switchEn || 'Switch to English';
        var switchToFr = btn.dataset.switchFr || 'Switch to French';

        function updateIcons() {
            var isFr = currentLocale === 'fr';
            frIcons.forEach(function (img) { img.style.display = isFr ? 'inline' : 'none'; });
            enIcons.forEach(function (img) { img.style.display = isFr ? 'none' : 'inline'; });
            btn.setAttribute('aria-label', isFr ? switchToEn : switchToFr);
        }

        function applyLocale(locale) {
            currentLocale = locale;
            btn.dataset.locale = locale;
            updateIcons();

            // Update HTML lang attribute
            document.documentElement.lang = locale === 'fr' ? 'fr' : 'en';
        }

        function toggleLocale() {
            var nextLocale = currentLocale === 'fr' ? 'en' : 'fr';
            applyLocale(nextLocale);

            // Persist via fetch
            fetch('/parametres.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: 'locale=' + encodeURIComponent(nextLocale)
            }).then(function (response) {
                return response.json();
            }).then(function (data) {
                if (data.success) {
                    // Reload page to apply translations
                    window.location.reload();
                }
            }).catch(function () {
                // Silencieux : reload anyway
                window.location.reload();
            });
        }

        // Initial
        updateIcons();

        btn.addEventListener('click', toggleLocale);

        btn.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                toggleLocale();
            }
        });
    })();

    // Global keyboard shortcuts: Alt+L for language
    (function () {
        document.addEventListener('keydown', function (event) {
            if (event.altKey && !event.ctrlKey && !event.metaKey) {
                if (event.key === 'l' || event.key === 'L') {
                    event.preventDefault();
                    var langBtn = document.querySelector('.lang-toggle');
                    if (langBtn) langBtn.click();
                }
            }
        });
    })();
</script>