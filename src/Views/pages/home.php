<?php /** @var array $experimentations */ ?>
<h1>LabExpe</h1>
<br>
<p>Application de gestion des expérimentations de recherche de Le Mans<br>
    Université. Les chercheurs publient leurs études, les participants<br>
    s'inscrivent aux créneaux disponibles.</p>
<br>
<button><a href="experimentations.php">Voir les expérimentations</a></button>
<br><br><br>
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
