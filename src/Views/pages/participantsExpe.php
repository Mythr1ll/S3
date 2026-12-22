<?php
/** @var int $idExpe */
/** @var array|null $expe */
/** @var array $participants */

$currentPage = basename($_SERVER['PHP_SELF']);
$isParticipant = in_array('Participant', $_SESSION['roles'] ?? [], true);
?>

<div class="expe-page">
    <main id="main-content" class="home-main">
        <?php if ($expe): ?>
            <section class="section-experimentations">
                <h1><?= htmlspecialchars($expe['nomExpe']) ?></h1>
            </section>
            <nav class="vueExpe-tabs" aria-label="<?= __t('part.experiment_details') ?>">
                <form action="/vueExpeParticipant.php" method="post" class="inline-form">
                    <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">
                    <button type="submit" class="<?= $currentPage === 'vueExpeParticipant.php' ? 'active' : '' ?>">
                        <?= __t('part.global_view') ?>
                    </button>
                </form>

                <form action="/vueStatsParticipant.php" method="post" class="inline-form">
                    <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">
                    <button type="submit" class="<?= $currentPage === 'vueStatsParticipant.php' ? 'active' : '' ?>">
                        <?= __t('part.statistical_view') ?>
                    </button>
                </form>

                <?php if (!$isParticipant): ?>
                    <form action="/gestionExpe.php" method="post" class="inline-form">
                        <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">
                        <button type="submit" class="<?= $currentPage === 'gestionExpe.php' ? 'active' : '' ?>">
                            <?= __t('part.management') ?>
                        </button>
                    </form>

                    <form action="/participantsExpe.php" method="post" class="inline-form">
                        <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">
                        <button type="submit" class="<?= $currentPage === 'participantsExpe.php' ? 'active' : '' ?>">
                            <?= __t('part.participants') ?>
                        </button>
                    </form>
                <?php endif; ?>
            </nav>

            <section class="participants-expe">
                <h2><?= __t('partmgmt.title') ?></h2>
                <?php if ($participants === []): ?>
                    <p class="empty-state"><?= __t('partmgmt.no_participants') ?></p>
                <?php else: ?>
                    <table class="participants-table">
                        <thead>
                            <tr>
                                <th><?= __t('partmgmt.name') ?></th>
                                <th><?= __t('partmgmt.email') ?></th>
                                <th><?= __t('partmgmt.registration_date') ?></th>
                                <th><?= __t('partmgmt.retribution') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($participants as $p): ?>
                                <?php
                                $statut = $p['statutIncription'] ?? null;
                                if ($statut === 'Acceptée' || $statut === 'valide' || $statut === 'validée') {
                                    $statusClass = 'status--valide';
                                    $statusLabel = '✓ ' . __t('part.status.accepted');
                                } elseif ($statut === 'Refusée' || $statut === 'annule' || $statut === 'annulée') {
                                    $statusClass = 'status--annule';
                                    $statusLabel = '✕ ' . __t('part.status.cancelled');
                                } else {
                                    $statusClass = 'status--attente';
                                    $statusLabel = '◷ ' . __t('part.status.pending');
                                }
                                ?>
                                <tr class="participant-row">
                                    <td class="participant-name">
                                        <?= htmlspecialchars(($p['prenomUtilisateur'] ?? '') . ' ' . ($p['nomUtilisateur'] ?? '')) ?>
                                    </td>
                                    <td class="participant-email">
                                        <?= htmlspecialchars($p['emailUtilisateur'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                    </td>
                                    <td class="participant-date">
                                        <?= htmlspecialchars($p['dateInscription'], ENT_QUOTES, 'UTF-8') ?>
                                    </td>
                                    <td class="participant-retribution">
                                        <?= htmlspecialchars($p['valeurRetribution'] ?? 0, ENT_QUOTES, 'UTF-8') ?> €
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </section>
        <?php else: ?>
            <section class="section-experimentations">
                <h1><?= __t('expe.not_found') ?> n°<?= (int) $idExpe ?></h1>
            </section>
            <p class="empty-state"><?= __t('expe.not_found') ?></p>
        <?php endif; ?>
    </main>
</div>
