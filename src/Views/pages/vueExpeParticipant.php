<?php
/** @var int $idExpe */
/** @var array|null $expe */
/** @var array $membres */

if (!isset($membres))
    $membres = [];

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

                <form action="/documents.php" method="get" class="inline-form">
                    <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">
                    <button type="submit" class="<?= $currentPage === 'documents.php' ? 'active' : '' ?>">
                        Documents
                    </button>
                </form>
            </nav>
            <section class="vueExpe-description">
                <h2><?= __t('part.description') ?></h2>
                <p><?= htmlspecialchars($expe['descExpe']) ?></p>
                <h3><?= __t('part.members') ?></h3>
                <?php if ($membres): ?>
                    <ul class="vueExpe-members">
                        <?php foreach ($membres as $m): ?>
                            <li class="vueExpe-member">
                                <span>
                                    <?= htmlspecialchars($m['prenomUtilisateur'] . ' ' . $m['nomUtilisateur']) ?>
                                    <?php if (isset($_SESSION['idUtilisateur']) && (int) $m['idUtilisateur'] === (int) $_SESSION['idUtilisateur']): ?>
                                        <a class="vueExpe-member-remove" href="#" aria-label="<?= __t('part.remove_me') ?>">✕</a>
                                    <?php endif; ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="vueExpe-empty"><?= __t('part.no_members') ?></p>
                <?php endif; ?>
            </section>
        <?php else: ?>
            <section class="section-experimentations">
                <h1><?= __t('expe.not_found') ?> n°<?= $idExpe ?></h1>
            </section>
            <nav class="vueExpe-tabs" aria-label="<?= __t('part.experiment_details') ?>">
                <a href="vueExpeParticipant.php?idExpe=<?= (int) $idExpe ?>"
                class="<?= $currentPage === 'vueExpeParticipant.php' ? 'active' : '' ?>">
                    <?= __t('part.global_view') ?>
                </a>
                <a href="vueStatsParticipant.php?idExpe=<?= (int) $idExpe ?>"
                class="<?= $currentPage === 'vueStatsParticipant.php' ? 'active' : '' ?>">
                    <?= __t('part.statistical_view') ?>
                </a>
            </nav>
            <section class="vueExpe-description">
                <h2><?= __t('part.description') ?></h2>
                <p><?= $expe ? htmlspecialchars($expe['descExpe']) : __t('expe.not_found') ?></p>
                <h3><?= __t('part.members') ?></h3>
                <?php if ($membres): ?>
                    <ul class="vueExpe-members">
                        <?php foreach ($membres as $m): ?>
                            <li class="vueExpe-member">
                                <span>
                                    <?= htmlspecialchars($m['prenomUtilisateur'] . ' ' . $m['nomUtilisateur']) ?>
                                    <?php if (isset($_SESSION['idUtilisateur']) && (int) $m['idUtilisateur'] === (int) $_SESSION['idUtilisateur']): ?>
                                        <a class="vueExpe-member-remove" href="#" aria-label="<?= __t('part.remove_me') ?>">✕</a>
                                    <?php endif; ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="vueExpe-empty"><?= __t('part.no_members') ?></p>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </main>
</div>