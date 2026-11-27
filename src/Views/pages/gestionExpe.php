<?php
/** @var int $idExpe */
/** @var array|null $expe */
/** @var string $error */
/** @var string $notice */
/** @var array|null $formValues */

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

                    <form action="/documents.php" method="get" class="inline-form">
                        <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">
                        <button type="submit" class="<?= $currentPage === 'documents.php' ? 'active' : '' ?>">
                            Documents
                        </button>
                    </form>
                <?php endif; ?>
            </nav>

            <?php if ($error !== ''): ?>
                <p class="feedback error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php elseif ($notice !== ''): ?>
                <p class="feedback success" role="status"><?= htmlspecialchars($notice, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <section class="gestion-expe">
                <h2><?= __t('part.experiment_details') ?></h2>
                <dl class="gestion-expe-details">
                    <div class="gestion-expe-detail-row">
                        <dt><?= __t('expe.name') ?></dt>
                        <dd><?= htmlspecialchars($expe['nomExpe'], ENT_QUOTES, 'UTF-8') ?></dd>
                    </div>
                    <div class="gestion-expe-detail-row">
                        <dt><?= __t('expe.description') ?></dt>
                        <dd><?= htmlspecialchars($expe['descExpe'] ?? __t('expe.no_summary'), ENT_QUOTES, 'UTF-8') ?></dd>
                    </div>
                    <div class="gestion-expe-detail-row">
                        <dt><?= __t('expe.status') ?></dt>
                        <dd><span class="status status--<?= strtolower(str_replace(' ', '-', $expe['statutExpe'])) ?>"><?= htmlspecialchars($expe['statutExpe'], ENT_QUOTES, 'UTF-8') ?></span></dd>
                    </div>
                    <div class="gestion-expe-detail-row">
                        <dt><?= __t('expe.start_date') ?></dt>
                        <dd><?= htmlspecialchars($expe['dateDebutExpe'], ENT_QUOTES, 'UTF-8') ?></dd>
                    </div>
                    <div class="gestion-expe-detail-row">
                        <dt><?= __t('expe.end_date') ?></dt>
                        <dd><?= htmlspecialchars($expe['dateFinExpe'], ENT_QUOTES, 'UTF-8') ?></dd>
                    </div>
                </dl>

                <form class="experiment-form" action="/gestionExpe.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? bin2hex(random_bytes(32)), ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">

                    <div class="form-grid">
                        <div class="field field-name">
                            <label for="nomExpe"><?= __t('expe.name') ?></label>
                            <input id="nomExpe" name="nomExpe" type="text" maxlength="100" required value="<?= htmlspecialchars($expe['nomExpe'] ?? '', ENT_QUOTES, 'UTF-8') ?>" autocomplete="off">
                        </div>
                        <div class="field">
                            <label for="statutExpe"><?= __t('expe.status') ?></label>
                            <select id="statutExpe" name="statutExpe" required>
                                <?php $statuses = ['En cours', 'Terminée', 'Stoppée']; ?>
                                <?php foreach ($statuses as $status): ?>
                                    <option value="<?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>" <?= ($expe['statutExpe'] ?? '') === $status ? 'selected' : '' ?>><?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="field field-description">
                            <label for="descExpe"><?= __t('expe.description') ?></label>
                            <textarea id="descExpe" name="descExpe" rows="4" placeholder="<?= __t('expe.description_placeholder') ?>"><?= htmlspecialchars($expe['descExpe'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                        </div>
                        <div class="field field-dates">
                            <div class="field">
                                <label for="dateDebutExpe"><?= __t('expe.start_date') ?></label>
                                <input id="dateDebutExpe" name="dateDebutExpe" type="datetime-local" required value="<?= $expe['dateDebutExpe'] ? htmlspecialchars(date('Y-m-d\TH:i', strtotime($expe['dateDebutExpe'])), ENT_QUOTES, 'UTF-8') : '' ?>">
                            </div>
                            <div class="field">
                                <label for="dateFinExpe"><?= __t('expe.end_date') ?></label>
                                <input id="dateFinExpe" name="dateFinExpe" type="datetime-local" required value="<?= $expe['dateFinExpe'] ? htmlspecialchars(date('Y-m-d\TH:i', strtotime($expe['dateFinExpe'])), ENT_QUOTES, 'UTF-8') : '' ?>">
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button class="save-button" type="submit"><?= __t('save') ?></button>
                    </div>
                </form>
            </section>
        <?php else: ?>
            <section class="section-experimentations">
                <h1><?= __t('expe.not_found') ?> n°<?= (int) $idExpe ?></h1>
            </section>
            <p class="empty-state"><?= __t('expe.not_found') ?></p>
        <?php endif; ?>
    </main>
</div>
