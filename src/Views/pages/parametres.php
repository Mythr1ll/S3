<?php
/** @var string $theme */
/** @var array $themes */
?>
<div class="settings-page">
    <div class="settings-card">
        <h2 class="settings-title">Paramètres du compte</h2>

        <form action="/parametres.php" method="post">
            <div class="settings-theme">
                <label for="theme">Thème</label>
                <select id="theme" name="theme">
                    <?php foreach ($themes as $t): ?>
                        <option value="<?= htmlspecialchars($t) ?>" <?= $t === $theme ? 'selected' : '' ?>>
                            <?= match ($t) {
                                'light' => 'Clair (par défaut)',
                                'catppuccin' => 'Catppuccin',
                                'gruvbox' => 'Gruvbox',
                                'dark' => 'Sombre classique',
                                default => $t,
                            } ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn">Appliquer le thème</button>
        </form>

        <div class="settings-links">
            <a href="/logout.php" class="btn">Déconnexion</a>
        </div>
    </div>
</div>
