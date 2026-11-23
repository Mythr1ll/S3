<?php /** @var array $experimentations */ ?>
<?php $canManageExperiments = in_array('Enseignant-chercheur', $_SESSION['roles'] ?? [], true); ?>
<div class="page-content">
    <h1>LabExpe</h1>
    <p class="hero-text">
        Application de gestion des expérimentations de recherche de Le Mans
        Université. Les chercheurs publient leurs études, les participants
        s'inscrivent aux créneaux disponibles.
    </p>
    <?php if ($canManageExperiments): ?>
        <a class="btn" href="/experimentations.php">Gérer mes expérimentations</a>
    <?php endif; ?>

    <div class="section-header">
        <h2>Ouvertes aux inscriptions</h2>
        <?php if ($canManageExperiments): ?>
            <a href="/experimentations.php">Toutes →</a>
        <?php endif; ?>
    </div>

    <?php foreach ($experimentations as $expe): ?>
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
    <?php endforeach; ?>

    <?php if (empty($experimentations)): ?>
        <p class="empty-state">Aucune expérimentation ouverte pour le moment.</p>
    <?php endif; ?>
</div>