<?php
/** @var array $experimentations */
/** @var array $notifications */
/** @var array $inscriptions */
/** @var string $csrfToken */
$isParticipant = in_array('Participant', $_SESSION['roles'] ?? [], true);
$expesDejaInscrit = array_map('intval', array_column($inscriptions, 'idExpe'));
?>
<div class="home-page">
    <main id="main-content" class="home-main">
        <section class="section-experimentations">
            <h1><?= __t('home.latest_experiments') ?></h1>
            <div class="cards-grid">
                <?php foreach ($experimentations as $expe): ?>
                    <article class="card">
                        <h2><?= htmlspecialchars($expe['nomExpe']) ?></h2>
                        <p><?= htmlspecialchars($expe['descExpe']) ?></p>
                        <div class="card-media"></div>
                        <?php if ($isParticipant && !in_array((int) $expe['idExpe'], $expesDejaInscrit, true)): ?>
                            <form action="/inscriptionsExpe.php" method="post" class="inline-form">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="idExpe" value="<?= (int) $expe['idExpe'] ?>">
                                <button type="submit" class="btn btn-outline card-link"><?= __t('home.register_btn') ?></button>
                            </form>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>

                <?php if (empty($experimentations)): ?>
                    <p class="empty-state"><?= __t('home.no_experiments') ?></p>
                <?php endif; ?>
            </div>
        </section>

        <section class="section-actualites">
            <h1><?= __t('home.news') ?></h1>

            <?php foreach ($notifications as $notif): ?>
                <article class="carte-actualite">
                    <h3>
                        <?= htmlspecialchars($notif['sujetNotification']) ?>
                        - <?= (new DateTime($notif['dateEnvoi']))->format('d/m/Y') ?>
                    </h3>
                    <p><?= htmlspecialchars($notif['contenuNotification']) ?></p>
                </article>
            <?php endforeach; ?>

            <?php if (empty($notifications)): ?>
                <p class="empty-state"><?= __t('home.no_news') ?></p>
            <?php endif; ?>
        </section>
    </main>

    <aside class="home-sidebar">
        <div class="calendar">
            <div class="calendar-header">
                <button type="button" class="calendar-nav" id="cal-prev" aria-label="<?= __t('a11y.open_calendar') ?>">←</button>
                <span class="calendar-title" id="cal-title"></span>
                <button type="button" class="calendar-nav" id="cal-next" aria-label="<?= __t('a11y.open_calendar') ?>">→</button>
            </div>

            <div class="calendar-grid calendar-weekdays">
                <span data-i18n="calendar.mon">Lu</span><span data-i18n="calendar.tue">Ma</span><span data-i18n="calendar.wed">Me</span><span data-i18n="calendar.thu">Je</span>
                <span data-i18n="calendar.fri">Ve</span><span data-i18n="calendar.sat">Sa</span><span data-i18n="calendar.sun">Di</span>
            </div>
            <div class="calendar-grid" id="cal-days"></div>
        </div>

        <p class="calendar-status" data-i18n="calendar.no_events"><?= __t('calendar.no_events') ?></p>
        <hr class="calendar-divider">
        <p class="calendar-status" data-i18n="calendar.upcoming"><?= __t('calendar.upcoming') ?></p>

        <div class="sidebar-card" data-i18n="home.loading">Loading…</div>
    </aside>
</div>

<script>
    (function () {
        // Get translated month names from data attributes or inline script
        var mois = [];
        var monthEls = document.querySelectorAll('[data-i18n^="calendar.month."]');
        if (monthEls.length === 12) {
            monthEls.forEach(function (el) { mois.push(el.textContent); });
        } else {
            // Fallback: use inline translations from PHP
            mois = <?= json_encode([
                __t('calendar.jan'), __t('calendar.feb'), __t('calendar.mar'), __t('calendar.apr'),
                __t('calendar.may'), __t('calendar.jun'), __t('calendar.jul'), __t('calendar.aug'),
                __t('calendar.sep'), __t('calendar.oct'), __t('calendar.nov'), __t('calendar.dec')
            ], JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) ?>;
        }

        const title = document.getElementById('cal-title');
        const daysEl = document.getElementById('cal-days');
        const current = new Date();
        current.setDate(1);

        function sameDay(a, b) {
            return a.getFullYear() === b.getFullYear()
                && a.getMonth() === b.getMonth()
                && a.getDate() === b.getDate();
        }

        function render() {
            const year = current.getFullYear();
            const month = current.getMonth();
            title.textContent = mois[month] + ' ' + year;
            daysEl.innerHTML = '';

            // getDay() : dimanche = 0. On décale pour que la semaine commence le lundi.
            const firstDay = (new Date(year, month, 1).getDay() + 6) % 7;
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const total = Math.ceil((firstDay + daysInMonth) / 7) * 7;
            const start = new Date(year, month, 1 - firstDay);
            const today = new Date();

            for (let i = 0; i < total; i++) {
                const d = new Date(start.getFullYear(), start.getMonth(), start.getDate() + i);
                const cell = document.createElement('span');
                cell.className = 'calendar-day';
                cell.textContent = d.getDate();

                if (d.getMonth() !== month) cell.classList.add('is-other');
                if (sameDay(d, today)) cell.classList.add('is-today');

                daysEl.appendChild(cell);
            }
        }

        document.getElementById('cal-prev').addEventListener('click', function () {
            current.setMonth(current.getMonth() - 1);
            render();
        });
        document.getElementById('cal-next').addEventListener('click', function () {
            current.setMonth(current.getMonth() + 1);
            render();
        });

        render();
    })();
</script>