<?php
/** @var string $theme */
/** @var array $themes */
/** @var string $locale */
/** @var array $locales */
?>
<main id="main-content" class="settings-page">
    <div class="settings-card">
        <h2 class="settings-title"><?= __t('settings.title') ?></h2>

        <form action="/parametres.php" method="post" id="settings-form">
            <div class="settings-theme">
                <h3 for="theme"><?= __t('settings.theme') ?></h3>
                <select id="theme" name="theme">
                    <?php foreach ($themes as $t): ?>
                        <option value="<?= htmlspecialchars($t) ?>" <?= $t === $theme ? 'selected' : '' ?>>
                            <?= __t("settings.theme.$t") ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="settings-theme">
                <h3 for="locale"><?= __t('settings.language') ?></h3>
                <select id="locale" name="locale">
                    <?php foreach ($locales as $code => $label): ?>
                        <option value="<?= htmlspecialchars($code) ?>" <?= $code === $locale ? 'selected' : '' ?>>
                            <?= __t("settings.language.$code") ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <br>
            <button type="submit" class="btn"><?= __t('settings.apply_theme') ?></button>
        </form>

        <div class="settings-links">
            <br>
            <a href="/profilUtilisateur.php" class="btn"><?= __t('settings.personal_info') ?></a>
            <a href="/logout.php" class="btn"><?= __t('settings.logout') ?></a>
        </div>
    </div>
</main>

<script>
    // Auto-submit on change for immediate feedback
    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById('settings-form');
        if (!form) return;

        var selects = form.querySelectorAll('select');
        selects.forEach(function (select) {
            select.addEventListener('change', function () {
                // For theme: use AJAX to avoid reload
                if (select.name === 'theme') {
                    var formData = new FormData();
                    formData.append('theme', select.value);
                    formData.append('locale', document.getElementById('locale').value);
                    fetch('/parametres.php', {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        body: new URLSearchParams(formData)
                    }).then(function (r) { return r.json(); })
                    .then(function (data) {
                        if (data.success) {
                            document.body.className = document.body.className.replace(/theme-\w+/, '');
                            document.body.classList.add('theme-' + data.theme);
                        }
                    });
                } else if (select.name === 'locale') {
                    // For locale: reload page to apply translations
                    var formData = new FormData();
                    formData.append('theme', document.getElementById('theme').value);
                    formData.append('locale', select.value);
                    fetch('/parametres.php', {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        body: new URLSearchParams(formData)
                    }).then(function (r) { return r.json(); })
                    .then(function (data) {
                        if (data.success) {
                            window.location.reload();
                        }
                    });
                }
            });
        });
    });
</script>
