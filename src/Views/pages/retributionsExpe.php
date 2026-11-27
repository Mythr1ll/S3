<?php
$pageCss = 'retributionsExpe.css';

function getRetributionStatusBadge(int $statut): string
{
    return match ($statut) {
        1 => 'badge-warning',
        2 => 'badge-success',
        default => 'badge-secondary',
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

function getRetributionStatusOptions(int $current): string
{
    $options = [
        0 => __t('retr.status.pending'),
        1 => __t('retr.status.sent'),
        2 => __t('retr.status.paid'),
    ];
    $html = '';
    foreach ($options as $value => $label) {
        $selected = $value === $current ? 'selected' : '';
        $html .= "<option value=\"$value\" $selected>$label</option>";
    }
    return $html;
}
?>
<main id="main-content" class="container">
    <nav class="breadcrumb" aria-label="<?= __t('a11y.breadcrumb') ?>">
        <a href="/experimentations.php"><?= __t('nav.experiments') ?></a>
        <span aria-hidden="true">›</span>
        <a href="/gestionExpe.php?idExpe=<?= (int) $idExpe ?>"><?= htmlspecialchars($expe['nomExpe'] ?? '') ?></a>
        <span aria-hidden="true">›</span>
        <span><?= __t('retr.management') ?></span>
    </nav>

    <header class="page-header">
        <h1><?= __t('retr.management') ?></h1>
        <p><?= htmlspecialchars($expe['nomExpe'] ?? '') ?></p>
    </header>

    <?php if ($error): ?>
        <div class="alert alert-error" role="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($notice): ?>
        <div class="alert alert-success" role="alert"><?= htmlspecialchars($notice) ?></div>
    <?php endif; ?>

    <section class="retribution-stats" aria-labelledby="stats-title">
        <h2 id="stats-title"><?= __t('retr.statistics') ?></h2>
        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-number"><?= (int)($stats['total'] ?? 0) ?></span>
                <span class="stat-label"><?= __t('retr.total_count') ?></span>
            </div>
            <div class="stat-card">
                <span class="stat-number"><?= number_format($stats['totalAmount'] ?? 0, 2, ',', ' ') ?> €</span>
                <span class="stat-label"><?= __t('retr.total_amount') ?></span>
            </div>
            <div class="stat-card">
                <span class="stat-number"><?= (int)($stats['pending'] ?? 0) ?></span>
                <span class="stat-label"><?= __t('retr.status.pending') ?></span>
            </div>
            <div class="stat-card">
                <span class="stat-number"><?= (int)($stats['sent'] ?? 0) ?></span>
                <span class="stat-label"><?= __t('retr.status.sent') ?></span>
            </div>
            <div class="stat-card">
                <span class="stat-number"><?= (int)($stats['paid'] ?? 0) ?></span>
                <span class="stat-label"><?= __t('retr.status.paid') ?></span>
            </div>
            <div class="stat-card">
                <span class="stat-number"><?= number_format($stats['paidAmount'] ?? 0, 2, ',', ' ') ?> €</span>
                <span class="stat-label"><?= __t('retr.paid_amount') ?></span>
            </div>
        </div>
    </section>

    <section class="create-retribution-section" aria-labelledby="create-title">
        <h2 id="create-title"><?= __t('retr.create_new') ?></h2>
        <form method="post" class="retribution-form" novalidate>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
            <input type="hidden" name="action" value="create">
            <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">

            <div class="form-row">
                <div class="form-group">
                    <label for="idInscription"><?= __t('retr.participant') ?></label>
                    <select name="idInscription" id="idInscription" required>
                        <option value=""><?= __t('retr.select_participant') ?></option>
                        <?php
                        // Build a map of existing retributions by inscription id
                        $retributionMap = [];
                        foreach ($retributions as $r) {
                            $retributionMap[(int)$r['idInscription']] = $r;
                        }
                        foreach ($inscrits as $inscrit):
                            $idInsc = (int)($inscrit['idInscription'] ?? 0);
                            if (isset($retributionMap[$idInsc])) continue; // Skip if already has retribution
                        ?>
                            <option value="<?= $idInsc ?>">
                                <?= htmlspecialchars($inscrit['prenomUtilisateur'] ?? '') ?>
                                <?= htmlspecialchars($inscrit['nomUtilisateur'] ?? '') ?>
                                (<?= htmlspecialchars($inscrit['emailUtilisateur'] ?? '') ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="valeurRetribution"><?= __t('retr.amount') ?> (€)</label>
                    <input type="number" name="valeurRetribution" id="valeurRetribution" step="0.01" min="0" required>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><?= __t('retr.create') ?></button>
            </div>
        </form>
    </section>

    <section class="retributions-section" aria-labelledby="list-title">
        <h2 id="list-title"><?= __t('retr.existing') ?></h2>

        <?php if (empty($retributions)): ?>
            <p class="empty-state"><?= __t('retr.none') ?></p>
        <?php else: ?>
            <div class="table-wrapper">
                <table class="retributions-table" aria-describedby="list-title">
                    <thead>
                        <tr>
                            <th scope="col"><?= __t('retr.participant') ?></th>
                            <th scope="col"><?= __t('retr.email') ?></th>
                            <th scope="col"><?= __t('retr.registration_date') ?></th>
                            <th scope="col"><?= __t('retr.amount') ?></th>
                            <th scope="col"><?= __t('retr.status') ?></th>
                            <th scope="col"><?= __t('actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($retributions as $r): ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($r['prenomUtilisateur'] ?? '') ?>
                                        <?= htmlspecialchars($r['nomUtilisateur'] ?? '') ?></strong>
                                </td>
                                <td><?= htmlspecialchars($r['emailUtilisateur'] ?? '') ?></td>
                                <td><?= date('d/m/Y', strtotime($r['dateInscription'] ?? '')) ?></td>
                                <td><?= number_format($r['valeurRetribution'], 2, ',', ' ') ?> €</td>
                                <td>
                                    <span class="badge <?= getRetributionStatusBadge((int)($r['statutEnvoi'] ?? 0)) ?>">
                                        <?= getRetributionStatusLabel((int)($r['statutEnvoi'] ?? 0)) ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="post" class="inline-form" novalidate>
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="idRetribution" value="<?= (int)$r['idRetribution'] ?>">
                                        <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">
                                        <input type="number" name="valeurRetribution" step="0.01" min="0" value="<?= number_format($r['valeurRetribution'], 2, '.', '') ?>" style="width: 80px;" required>
                                        <select name="statutEnvoi" style="width: 120px;">
                                            <?= getRetributionStatusOptions((int)($r['statutEnvoi'] ?? 0)) ?>
                                        </select>
                                        <button type="submit" class="btn btn-small btn-secondary"><?= __t('retr.update') ?></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <div class="form-actions">
        <a href="/gestionExpe.php?idExpe=<?= (int) $idExpe ?>" class="btn btn-secondary"><?= __t('back') ?></a>
        <a href="/participantsExpe.php?idExpe=<?= (int) $idExpe ?>" class="btn btn-secondary"><?= __t('retr.view_participants') ?></a>
    </div>
</main>