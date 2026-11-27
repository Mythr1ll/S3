<?php
/** @var array $experimentations */
/** @var array $notifications */
/** @var array $inscriptions */
$isParticipant = in_array('Participant', $_SESSION['roles'] ?? [], true);
?>
<div class="home-page">
    <main id="main-content" class="home-main">
        <section class="section-experimentations">
            <h1>Dernières expérimentations</h1>
            <div class="cards-grid">
                <?php foreach ($experimentations as $expe): ?>
                    <article class="card">
                        <h2><?= htmlspecialchars($expe['nomExpe']) ?></h2>
                        <p><?= htmlspecialchars($expe['descExpe']) ?></p>
                        <div class="card-media"></div>
                        <?php if ($isParticipant): ?>
                            <form action="/mesExpeParticipant.php" method="post" class="inline-form">
                                <input type="hidden" name="idExpe" value="<?= (int) $expe['idExpe'] ?>">
                                <button type="submit" class="btn btn-outline card-link">S'inscrire</button>
                            </form>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>

                <?php if (empty($experimentations)): ?>
                    <p class="empty-state">Aucune expérimentation pour le moment.</p>
                <?php endif; ?>
            </div>
        </section>

        <section class="section-actualites">
            <h1>Actualités</h1>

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
                <p class="empty-state">Aucune actualité pour le moment.</p>
            <?php endif; ?>
        </section>
    </div>

    <aside class="home-sidebar">
        <div class="calendar">
            <div class="calendar-header">
                <button type="button" class="calendar-nav" id="cal-prev" aria-label="Mois précédent">←</button>
                <span class="calendar-title" id="cal-title"></span>
                <button type="button" class="calendar-nav" id="cal-next" aria-label="Mois suivant">→</button>
            </div>

            <div class="calendar-grid calendar-weekdays">
                <span>Lu</span><span>Ma</span><span>Me</span><span>Je</span>
                <span>Ve</span><span>Sa</span><span>Di</span>
            </div>
            <div class="calendar-grid" id="cal-days"></div>
        </div>

        <p class="calendar-status">Aucun évènement en cours</p>
        <hr class="calendar-divider">
        <p class="calendar-status">Évènements à venir</p>

        <div class="sidebar-card">Loading…</div>
    </aside>
</div>

<script>
    (function () {
        const mois = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet',
                    'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];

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