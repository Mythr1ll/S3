<?php
require_once __DIR__ . '/../includes/database.php';
<<<<<<< HEAD

$sql = "
    SELECT EXPERIMENTATION.idExpe, EXPERIMENTATION.nomExpe, EXPERIMENTATION.descExpe,
        (
            SELECT COALESCE(SUM(CRENEAU.maxParticipantCreneau), 0) FROM CRENEAU
            WHERE CRENEAU.idExpe = EXPERIMENTATION.idExpe AND CRENEAU.dateFinCreneau > NOW()
        ) - (
            SELECT COUNT(*) FROM INSCRIPTION
            JOIN CRENEAU ON CRENEAU.idCreneau = INSCRIPTION.idCreneau
            WHERE CRENEAU.idExpe = EXPERIMENTATION.idExpe
              AND CRENEAU.dateFinCreneau > NOW()
              AND INSCRIPTION.statutInscription IN ('Acceptée', 'En attente')
        ) AS placesRestantes
    FROM EXPERIMENTATION
    WHERE EXPERIMENTATION.statutExpe = 'En cours'
    ORDER BY EXPERIMENTATION.dateDebutExpe DESC
    LIMIT 3";

$experimentations = $pdo->query($sql)->fetchAll();
=======
>>>>>>> main
?>
<!DOCTYPE html>
<html lang="fr" prefix="og: https://ogp.me/ns#">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/src/css/index.css">
    <meta og:title content="S3">
    <meta og:type content="website">
    <meta og:image content="#">
    <meta og:url content="http://localhost:8000/src/app/index.php">
    <title>S3</title>
</head>
<body>
<<<<<<< HEAD
    <?php require_once __DIR__ . '/../includes/header.php'; ?>
    <h1>LabExpe</h1>
    <br>
    <p>Application de gestion des expérimentations de recherche de Le Mans<br>
        Université. Les chercheurs publient leurs études, les participants<br>
        s'inscrivent aux créneaux disponibles.</p>
    <br>
    <button><a href="experimentations.php">Voir les expérimentations</a></button>
    <br>
    <br>
    <br>
    <div class="section-header">
        <h2>Ouvertes aux inscriptions</h2>
        <a href="experimentations.php">Toutes →</a>
    </div>

    <?php foreach ($experimentations as $expe): ?>
        <article class="card">
            <div class="card-left">
                <h3><?= htmlspecialchars($expe['nomExpe']) ?></h3>
                <p><?= htmlspecialchars($expe['descExpe']) ?></p>
            </div>

            <div class="card-right">
                <span class="places"><?= (int) $expe['placesRestantes'] ?> places</span>
                <button><a href="inscriptionExpe.php?id=<?= (int) $expe['idExpe'] ?>">S'inscrire</a></button>
            </div>
        </article>
    <?php endforeach; ?>

    <?php if (empty($experimentations)): ?>
        <p>Aucune expérimentation ouverte pour le moment.</p>
    <?php endif; ?>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
=======

>>>>>>> main
</body>
</html>