<?php
/** @var array $user */
/** @var string $error */
?>

<div class="expe-page">
    <main id="main-content" class="home-main">
        <div class="profil-header-section">
            <h2>Modifier mon profil :</h2>
            <a href="/profilUtilisateur.php" class="btn-edit-profil">Annuler</a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="/editerProfil.php" method="post" class="form-profil">
            <div class="form-group">
                <label for="nomUtilisateur">Nom :</label>
                <input type="text" id="nomUtilisateur" name="nomUtilisateur" 
                       value="<?= htmlspecialchars($user['nomUtilisateur'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="prenomUtilisateur">Prénom :</label>
                <input type="text" id="prenomUtilisateur" name="prenomUtilisateur" 
                       value="<?= htmlspecialchars($user['prenomUtilisateur'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="emailUtilisateur">Adresse email :</label>
                <input type="email" id="emailUtilisateur" name="emailUtilisateur" 
                       value="<?= htmlspecialchars($user['emailUtilisateur'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="dateNaissance">Date de naissance :</label>
                <input type="date" id="dateNaissance" name="dateNaissance" 
                       value="<?= htmlspecialchars($user['dateNaissance'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="genreUtilisateur">Genre :</label>
                <select id="genreUtilisateur" name="genreUtilisateur">
                    <option value="Homme" <?= ($user['genreUtilisateur'] ?? '') === 'Homme' ? 'selected' : '' ?>>Homme</option>
                    <option value="Femme" <?= ($user['genreUtilisateur'] ?? '') === 'Femme' ? 'selected' : '' ?>>Femme</option>
                    <option value="Autre" <?= ($user['genreUtilisateur'] ?? '') === 'Autre' ? 'selected' : '' ?>>Autre</option>
                </select>
            </div>

            <div class="form-group">
                <label for="languePrincipale">Langue principale :</label>
                <input type="text" id="languePrincipale" name="languePrincipale" 
                       value="<?= htmlspecialchars($user['languePrincipale'] ?? 'Français') ?>">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit">Enregistrer les modifications</button>
            </div>
        </form>
    </main>
</div>