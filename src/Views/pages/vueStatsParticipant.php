<?php
/** @var int $idExpe */
/** @var array|null $expe */
/** @var array $stats */

$currentPage = basename($_SERVER['PHP_SELF']);
$titre = $expe ? $expe['nomExpe'] : __t('expe.not_found') . ' n°' . (int) $idExpe;
$isParticipant = in_array('Participant', $_SESSION['roles'] ?? [], true);
?>

<div class="expe-page">
    <main id="main-content" class="home-main">
        <section class="section-experimentations">
            <h1><?= htmlspecialchars($titre) ?></h1>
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

        <section class="vueExpe-description">
            <h2><?= __t('stats.title') ?></h2>

            <div class="vueStats-charts">
                <figure class="vueStats-figure">
                    <figcaption><?= __t('stats.cumulative_registrations') ?></figcaption>
                    <div class="vueStats-chart"><canvas id="chart-aire"></canvas></div>
                </figure>
                <figure class="vueStats-figure">
                    <figcaption><?= __t('stats.retribution_per_registration') ?></figcaption>
                    <div class="vueStats-chart"><canvas id="chart-barres"></canvas></div>
                </figure>
                <figure class="vueStats-figure">
                    <figcaption><?= __t('stats.fill_rate_per_slot') ?></figcaption>
                    <div class="vueStats-chart"><canvas id="chart-ligne"></canvas></div>
                </figure>
                <figure class="vueStats-figure">
                    <figcaption><?= __t('stats.distribution_over_time') ?></figcaption>
                    <div class="vueStats-chart"><canvas id="chart-pourcent"></canvas></div>
                </figure>
            </div>
        </section>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    if (typeof Chart === 'undefined') return;

    const stats = <?= json_encode($stats, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) ?>;

    const bleuClair = '#93C5FD';
    const bleu = '#3B82F6';
    const police = { size: 10 };

    const legende = {
        position: 'bottom',
        labels: { boxWidth: 8, boxHeight: 8, usePointStyle: true, font: police }
    };
    const grille = { color: '#e5e5e5' };
    const pourcent = function (v) { return v + '%'; };

    // 1. Aires : inscriptions cumulées (total / acceptées)
    new Chart(document.getElementById('chart-aire'), {
        type: 'line',
        data: {
            labels: stats.jours,
            datasets: [
                { label: '<?= __t('stats.cumulative_registrations') ?>', data: stats.inscriptionsCumulees, fill: true, tension: 0.4,
                  borderColor: '#BFDBFE', backgroundColor: 'rgba(191, 219, 254, 0.7)' },
                { label: '<?= __t('stats.accepted_registrations') ?>', data: stats.accepteesCumulees, fill: true, tension: 0.4,
                  borderColor: '#60A5FA', backgroundColor: 'rgba(96, 165, 250, 0.7)' }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: legende },
            scales: {
                x: { grid: { display: false }, ticks: { font: police } },
                y: { beginAtZero: true, grid: grille, ticks: { font: police, stepSize: 1 } }
            }
        }
    });

    // 2. Barres : rétribution de chaque inscription
    new Chart(document.getElementById('chart-barres'), {
        type: 'bar',
        data: {
            labels: stats.retributionLabels,
            datasets: [{ label: '<?= __t('stats.retribution_per_registration') ?>', data: stats.retributions, backgroundColor: bleu,
                         barPercentage: 0.6 }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { font: police } },
                y: { beginAtZero: true, grid: grille, ticks: { font: police } }
            }
        }
    });

    // 3. Courbe : taux de remplissage de chaque créneau
    new Chart(document.getElementById('chart-ligne'), {
        type: 'line',
        data: {
            labels: stats.creneauxLabels,
            datasets: [{ label: '<?= __t('stats.fill_rate_per_slot') ?>', data: stats.remplissage, tension: 0.4,
                         borderWidth: 1.5, borderColor: bleuClair, backgroundColor: bleuClair }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { font: police } },
                y: { min: 0, max: 100, grid: grille, ticks: { font: police, callback: pourcent } }
            }
        }
    });

    // 4. Pourcentages : part des inscriptions acceptées / en attente
    new Chart(document.getElementById('chart-pourcent'), {
        type: 'line',
        data: {
            labels: stats.jours,
            datasets: [
                { label: '<?= __t('stats.accepted_pct') ?>', data: stats.pctAcceptees, tension: 0.3,
                  borderColor: bleuClair, backgroundColor: bleuClair },
                { label: '<?= __t('stats.pending_pct') ?>', data: stats.pctEnAttente, tension: 0.3,
                  borderColor: bleu, backgroundColor: bleu }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: legende },
            scales: {
                x: { grid: grille, ticks: { font: police } },
                y: { min: 0, max: 100, grid: grille, ticks: { font: police, stepSize: 10, callback: pourcent } }
            }
        }
    });
})();
</script>