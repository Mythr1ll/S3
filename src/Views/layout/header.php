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
        $href = is_file(__DIR__ . '/../../public/css/' . $cssFile)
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

            <button type="button" class="header-icon" aria-label="Notifications">
                <img src="/icons/bell.svg" alt="cloche de notification">
            </button>

            <button type="button" class="header-icon" aria-label="Calendrier">
                <img src="/icons/calendar4-week.svg" alt="calendrier">
            </button>

            <a class="card-link" href="profilUtilisateur.php?idUtilisateur=<?= (int) $_SESSION['idUtilisateur'] ?>">
                <span class="header-username"><?= htmlspecialchars($_SESSION['prenomUtilisateur'] ?? 'Utilisateur') ?> <?= htmlspecialchars($_SESSION['nomUtilisateur'] ?? '') ?></span>
            </a>
            <div class="header-avatar" aria-label="Profil utilisateur">
                <?= strtoupper(substr($_SESSION['prenomUtilisateur'] ?? 'U', 0, 1) . (substr($_SESSION['nomUtilisateur'] ?? '', 0, 1))) ?>
            </div>

            <button type="button" class="header-icon" aria-label="Paramètres">
                <img src="/icons/gear.svg" alt="roue crantée">
            </button>

        </div>

    </div>
</header>
