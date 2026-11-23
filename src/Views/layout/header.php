
<?php
$currentPage = basename($_SERVER["PHP_SELF"]);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? "LabExp") ?></title>
    <link rel="stylesheet" href="/SAE/S3/public/css/style.css">
</head>
<body>
<?php
$roles = $_SESSION['roles'] ?? [];
$canManageExperiments = in_array('Enseignant-chercheur', $roles, true);
$canManageUsers = in_array('Administrateur', $roles, true);
$isAdmin = in_array('Administrateur', $roles, true);
$isParticipant = in_array('Participant', $roles, true);
?>

<header class="site-header">
    <div class="header-inner">

        <nav class="header-nav" aria-label="Navigation principale">
            <a href="index.php"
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
        </nav>

        <div class="header-actions">

            <button type="button" class="header-icon" aria-label="Notifications">
            </button>

            <button type="button" class="header-icon" aria-label="Calendrier">
            </button>

            <span class="header-username">Michel Chrome</span>

            <div class="header-avatar" aria-label="Profil utilisateur">
                MC
            </div>

            <button type="button" class="header-icon" aria-label="Paramètres">
            </button>

        </div>

    </div>
</header>
