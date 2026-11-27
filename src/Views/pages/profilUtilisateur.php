<?php
/** @var int $idUtilisateur */
?>

<div class="expe-page">
    <main id="main-content" class="home-main">
            <div class="profil-avatar">
                <?= strtoupper(substr($user['prenomUtilisateur'] ?? 'U', 0, 1) . substr($user['nomUtilisateur'] ?? '', 0, 1)) ?>
            </div>
            <section class="vueExpe-description">
                <h2>Informations détaillées :</h2>
                <a href="/editerProfil.php" class="btn-edit-profil">
                    <?php /* Le bouton a un fond clair (couleur d'accent) dans tous les thèmes : crayon foncé partout. */ ?>
                    <img src="/icons/pencil-noir.png" alt="crayon">
                    <span>Modifier le profil</span>
                </a>
                <h3>NOM Prénom :</h3>
                <br>
                <p><?= htmlspecialchars(mb_strtoupper($user['nomUtilisateur'] ?? '') . ' ' . ($user['prenomUtilisateur'] ?? '')) ?></p>
                <h3>Âge :</h3>
                <br>
                <?php if ($age !== null): ?>
                    <p><?= (int) $age ?> ans</p>
                <?php else: ?>
                    <p>Non renseigné</p>
                <?php endif; ?>
                <h3>Genre :</h3>
                <br>
                <p><?= $user['genreUtilisateur'] ?? '' ?></p>
                <h3>Langue Principale :</h3>
                <br>
                <p><?= $user['languePrincipale'] ?? '' ?></p>
                <h3>Adresse mail :</h3>
                <br>
                <p><?= htmlspecialchars($user['emailUtilisateur'] ?? '') ?></p>
                <h3>Rôle(s) :</h3>
                <br>
                <p><?= !empty($roles) ? htmlspecialchars(implode(', ', $roles)) : 'Aucun rôle attribué' ?></p>
            </section>
        </div>
    </main>
</div>
