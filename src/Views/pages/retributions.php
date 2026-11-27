<?php
$pageCss = 'retributions.css';

function getRetributionStatusBadge(int $statut): string
{
    return match ($statut) {
        1 => 'badge-warning',   // Sent
        2 => 'badge-success',   // Paid
        default => 'badge-secondary', // Pending
    };
}

function getRetributionStatusLabel(int $statut): string
{
    return match ($statut) {
        1 => __t('retr.status.sent'),
        2 => __t('retr.status.paid'),
        default => __t('retr.status.pending'),
    };
}
?>
<main id="main-content" class="container">
    <nav class="breadcrumb" aria-label="<?= __t('a11y.breadcrumb') ?>">
        <a href="/mesExpeParticipant.php"><?= __t('nav.my_experiments') ?></a>
        <span aria-hidden="true">›</span>
        <span><?= __t('retr.title') ?></span>
    </nav>

    <header class="page-header">
        <h1><?= __t('retr.title') ?></h1>
    </header>

    <?php if ($error): ?>
        <div class="alert alert-error" role="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <section class="retributions-section" aria-labelledby="retr-list-title">
        <h2 id="retr-list-title"><?= __t('retr.my_retributions') ?></h2>

        <?php if (empty($retributions)): ?>
            <p class="empty-state"><?= __t('retr.none') ?></p>
        <?php else: ?>
            <div class="table-wrapper">
                <table class="retributions-table" aria-describedby="retr-list-title">
                    <thead>
                        <tr>
                            <th scope="col"><?= __t('retr.experiment') ?></th>
                            <th scope="col"><?= __t('retr.amount') ?></th>
                            <th scope="col"><?= __t('retr.status') ?></th>
                            <th scope="col"><?= __t('retr.date') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($retributions as $r): ?>
                            <tr>
                                <td><?= htmlspecialchars($r['nomExpe'] ?? '') ?></td>
                                <td><?= number_format($r['valeurRetribution'], 2, ',', ' ') ?> €</td>
                                <td>
                                    <span class="badge <?= getRetributionStatusBadge((int)($r['statutEnvoi'] ?? 0)) ?>">
                                        <?= getRetributionStatusLabel((int)($r['statutEnvoi'] ?? 0)) ?>
                                    </span>
                                </td>
                                <td><?= date('d/m/Y', strtotime($r['dateInscription'] ?? '')) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <div class="form-actions">
        <a href="/mesExpeParticipant.php" class="btn btn-secondary"><?= __t('back') ?></a>
    </div>
</main>