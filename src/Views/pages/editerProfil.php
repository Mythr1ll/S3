<?php
/** @var array $user */
/** @var string $error */
?>

<div class="expe-page">
    <main id="main-content" class="home-main">
        <div class="profil-header-section">
            <h2><?= __t('profile.edit') ?> :</h2>
            <a href="/profilUtilisateur.php" class="btn-edit-profil"><?= __t('cancel') ?></a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="/editerProfil.php" method="post" class="form-profil">
            <div class="form-group">
                <label for="nomUtilisateur"><?= __t('profile.name') ?> :</label>
                <input type="text" id="nomUtilisateur" name="nomUtilisateur"
                       value="<?= htmlspecialchars($user['nomUtilisateur'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="prenomUtilisateur"><?= __t('profile.firstname') ?> :</label>
                <input type="text" id="prenomUtilisateur" name="prenomUtilisateur"
                       value="<?= htmlspecialchars($user['prenomUtilisateur'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="emailUtilisateur"><?= __t('profile.email') ?> :</label>
                <input type="email" id="emailUtilisateur" name="emailUtilisateur"
                       value="<?= htmlspecialchars($user['emailUtilisateur'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="dateNaissance"><?= __t('profile.birthdate') ?> :</label>
                <input type="date" id="dateNaissance" name="dateNaissance"
                       value="<?= htmlspecialchars($user['dateNaissance'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="genreUtilisateur"><?= __t('profile.gender') ?> :</label>
                <select id="genreUtilisateur" name="genreUtilisateur">
                    <option value="Homme" <?= ($user['genreUtilisateur'] ?? '') === 'Homme' ? 'selected' : '' ?>><?= __t('gender.male') ?></option>
                    <option value="Femme" <?= ($user['genreUtilisateur'] ?? '') === 'Femme' ? 'selected' : '' ?>><?= __t('gender.female') ?></option>
                    <option value="Autre" <?= ($user['genreUtilisateur'] ?? '') === 'Autre' ? 'selected' : '' ?>><?= __t('gender.other') ?></option>
                </select>
            </div>

            <div class="form-group">
                <label for="languePrincipale"><?= __t('profile.language') ?> :</label>
                <input type="text" id="languePrincipale" name="languePrincipale"
                       value="<?= htmlspecialchars($user['languePrincipale'] ?? 'Français') ?>">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit"><?= __t('save') ?></button>
            </div>
        </form>
    </main>
</div>