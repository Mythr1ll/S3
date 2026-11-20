<?php /** @var array $experimentations */ ?>
<div class="page-content">
    <h1>Expérimentations</h1>
    <p class="hero-text">Le Mans Université · LIUM</p>

    <?php if( isset($_GET['filtre']) && $_GET['filtre'] === 'toutes') {?>
        <div class="filter-tabs">
            <a class="filter-tab filter-tab--gris" href="experimentations.php">Ouvertes aux inscriptions</a>
            <a class="filter-tab filter-tab--rose" href="experimentations.php?filtre=toutes">Toutes</a>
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
    <?php endforeach;
    } else {?>
        <div class="filter-tabs">
            <a class="filter-tab filter-tab--rose" href="experimentations.php">Ouvertes aux inscriptions</a>
            <a class="filter-tab filter-tab--gris" href="experimentations.php?filtre=toutes">Toutes</a>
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
        <?php endforeach;
    }

    if (empty($experimentations)): ?>
        <p class="empty-state">Aucune expérimentation pour le moment.</p>
    <?php endif; ?>
</div>