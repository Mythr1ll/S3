<?php
/** @var array $experimentations */
/** @var array $inscriptions  (indexé par idExpe) */

if (!function_exists('badgeStatut')) {
    function badgeStatut(?string $statut): array {
        return match ($statut) {
            'Acceptée', 'valide', 'validée' => ['status--valide', '✓ Participation validée'],
            'Refusée', 'annule', 'annulée'  => ['status--annule', '✕ Expérimentation annulée'],
            default                         => ['status--attente', '◷ En attente de réponse'],
        };
    }
}
?>
<div class="expe-page">
    <div class="expe-top">
        <h1>Mes expérimentations</h1>
        <div class="expe-actions">
            <input type="search" class="expe-search" placeholder="Rechercher une expérimentation...">
        </div>
    </div>

    <div class="expe-list">
        <?php foreach ($experimentations as $expe):
            $statut = $inscriptions[$expe['idExpe']]['statutIncription'] ?? null;
            [$classe, $libelle] = badgeStatut($statut); ?>
            <a class="card-link" href="vueExpeParticipant.php?idExpe=<?= (int) $expe['idExpe'] ?>">
                <article class="expe-card">
                    <div class="expe-card-text">
                        <span class="expe-card-name"><?= htmlspecialchars($expe['nomExpe']) ?></span>
                        <p><?= htmlspecialchars($expe['descExpe']) ?></p>
                    </div>
                    <div class="expe-card-side">
                        <span class="status <?= $classe ?>"><?= $libelle ?></span>
                    </div>
                </article>
            </a>
        <?php endforeach; ?>

        <?php if (empty($experimentations)): ?>
            <p class="empty-state">Aucune expérimentation pour le moment.</p>
        <?php endif; ?>
    </div>
</div>