<?php
$pageTitle = __t('nav.calendar');
$pageCss = 'Planning.css';
?>

<main id="main-content" class="calendar-page" role="main">
    <div class="calendar-container">
        <div class="calendar-toolbar" role="toolbar" aria-label="<?= __t('a11y.open_calendar') ?>">
            <label for="calendar-date" class="visually-hidden"><?= __t('calendar.month_year') ?? 'Mois et année' ?></label>
            <input type="month" id="calendar-date" class="calendar-date" value="<?= htmlspecialchars($currentMonth ?? date('Y-m')) ?>">
        </div>

        <div class="calendar-grid" role="grid" aria-label="<?= __t('calendar.month_view') ?? 'Vue mensuelle' ?>">
            <?php foreach ($weekDays as $day): ?>
                <div class="calendar-day-header" role="columnheader">
                    <?= htmlspecialchars($day) ?>
                </div>
            <?php endforeach; ?>

            <?php foreach ($calendarDays as $day): ?>
                <div class="calendar-day" role="gridcell" aria-label="<?= htmlspecialchars($day['label'] ?? '') ?>">
                    <?php if (!empty($day['isCurrentMonth'])): ?>
                        <span class="calendar-day-number"><?= htmlspecialchars($day['day']) ?></span>
                        <?php if (!empty($day['events'])): ?>
                            <?php foreach ($day['events'] as $event): ?>
                                <article class="calendar-event" tabindex="0" role="button" aria-label="<?= htmlspecialchars($event['title'] . ' - ' . $event['time'] ?? '') ?>">
                                    <h3><?= htmlspecialchars($event['title']) ?></h3>
                                    <?php if (!empty($event['time'])): ?>
                                        <p><?= htmlspecialchars($event['time']) ?></p>
                                    <?php endif; ?>
                                </article>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    <?php else: ?>
                        <span class="calendar-day-number calendar-day-muted"><?= htmlspecialchars($day['day']) ?></span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<script>
(function () {
    var dateInput = document.getElementById('calendar-date');
    if (!dateInput) return;

    dateInput.addEventListener('change', function () {
        var value = this.value; // YYYY-MM
        if (value) {
            window.location.href = '/planning.php?month=' + encodeURIComponent(value);
        }
    });

    // Keyboard navigation for events
    var events = document.querySelectorAll('.calendar-event');
    events.forEach(function (event) {
        event.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                // Could open event details modal here
                console.log('Event clicked:', this.querySelector('h3')?.textContent);
            }
        });
    });
})();
</script>

<style>
/* Additional inline styles for day headers and muted days */
.calendar-day-header {
    padding: 8px 5px;
    text-align: center;
    font-weight: 600;
    font-size: 12px;
    color: var(--s3-surface-text);
    background-color: var(--s3-col-bg);
    border-radius: 7px;
}

.calendar-day-number {
    display: block;
    padding: 4px 6px;
    font-size: 13px;
    font-weight: 500;
    border-radius: 5px;
    margin-bottom: 4px;
}

.calendar-day-muted .calendar-day-number {
    color: var(--s3-text-muted);
    opacity: 0.4;
}

.visually-hidden {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
}
</style>