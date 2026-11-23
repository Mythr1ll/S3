<?php
$currentPage = basename($_SERVER["PHP_SELF"]);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? "LabExp") ?></title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>

<header class="site-header">
    <div class="header-inner">

        <nav class="header-nav" aria-label="Navigation principale">
            <a href="index.php"
               class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">
                Accueil
            </a>

            <a href="mesExpeParticipant.php"
               class="<?= $currentPage === 'mesExpeParticipant.php' || $currentPage === 'vueExpeParticipant.php' ? 'active' : '' ?>">
                Mes expérimentations
            </a>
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
