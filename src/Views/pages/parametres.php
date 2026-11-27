<?php
/** @var string $theme */
/** @var array $themes */
?>
<main id="main-content" class="settings-page">
    <div class="settings-card">
        <h2 class="settings-title">Paramètres du compte</h2>

        <form action="/parametres.php" method="post">
            <div class="settings-theme">
                <h3 for="theme">Thème</h3>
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
            <br>
            <button type="submit" class="btn">Appliquer le thème</button>
        </form>

        <div class="settings-links">
            <br>
            <a href="profilUtilisateur.php" class="btn">Voir mes informations personnelles</a>
            <a href="/logout.php" class="btn">Déconnexion</a>
        </div>
    </div>
</main>
