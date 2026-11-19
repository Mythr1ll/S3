<?php /** @var array $experimentations */ ?>
<div class="page-content">
    <h1>LabExpe</h1>
    <p class="hero-text">
        Application de gestion des expérimentations de recherche de Le Mans
        Université. Les chercheurs publient leurs études, les participants
        s'inscrivent aux créneaux disponibles.
    </p>
    <a class="btn" href="experimentations.php">Voir les expérimentations</a>

    <div class="section-header">
        <h2>Ouvertes aux inscriptions</h2>
        <a href="experimentations.php">Toutes →</a>
    </div>

    <?php foreach ($experimentations as $expe): ?>
    if(<?= (int) $expe['placesRestantes'] ?> > 0) {
        <article class="card">
            <div class="card-left">
                <h3><?= htmlspecialchars($expe['nomExpe']) ?></h3>
                <p><?= htmlspecialchars($expe['descExpe']) ?></p>
            </div>

            <div class="card-right">
                <span class="places"><?= (int) $expe['placesRestantes'] ?> places</span>
                <a class="btn btn-outline" href="inscriptionExpe.php?id=<?= (int) $expe['idExpe'] ?>">S'inscrire</a>
            </div>
        </article>
    }
    <?php endforeach; ?>

    <?php if (empty($experimentations)): ?>
        <p class="empty-state">Aucune expérimentation ouverte pour le moment.</p>
    <?php endif; ?>
</div>