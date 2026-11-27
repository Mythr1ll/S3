<?php
/** @var array $experimentations */
/** @var array $inscriptions  (indexé par idExpe) */

if (!function_exists('badgeStatut')) {
    function badgeStatut(?string $statut): array {
        return match ($statut) {
            'Acceptée', 'valide', 'validée' => ['status--valide', __t('part.status.accepted')],
            'Refusée', 'annule', 'annulée'  => ['status--annule', __t('part.status.rejected')],
            default                         => ['status--attente', __t('part.status.pending')],
        };
    }
}
?>
<div class="expe-page">
    <main id="main-content">
    <div class="expe-top">
        <h1><?= __t('part.my_experiments') ?></h1>
        <div class="expe-actions">
            <input type="search" class="expe-search" placeholder="<?= __t('expe.search_placeholder') ?>">
        </div>
    </div>

    <div class="expe-list">
        <?php foreach ($experimentations as $expe):
            $statut = $inscriptions[$expe['idExpe']]['statutIncription'] ?? null;
            [$classe, $libelle] = badgeStatut($statut); ?>
            <form action="/vueExpeParticipant.php" method="post" class="card-form">
                <input type="hidden" name="idExpe" value="<?= (int) $expe['idExpe'] ?>">
                <button type="submit" class="card-link card-link--full">
                    <article class="expe-card">
                        <div class="expe-card-text">
                            <span class="expe-card-name"><?= htmlspecialchars($expe['nomExpe']) ?></span>
                            <p><?= htmlspecialchars($expe['descExpe']) ?></p>
                        </div>
                        <div class="expe-card-side">
                            <span class="status <?= $classe ?>"><?= $libelle ?></span>
                        </div>
                    </article>
                </button>
            </form>
        <?php endforeach; ?>

        <?php if (empty($experimentations)): ?>
            <p class="empty-state"><?= __t('home.no_experiments') ?></p>
        <?php endif; ?>
    </div>
    </main>
</div>