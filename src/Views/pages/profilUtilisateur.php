<?php
/** @var int $idUtilisateur */
?>

<div class="expe-page">
    <main id="main-content" class="home-main">
            <div class="profil-avatar">
                <?= strtoupper(substr($user['prenomUtilisateur'] ?? 'U', 0, 1) . substr($user['nomUtilisateur'] ?? '', 0, 1)) ?>
            </div>
            <section class="vueExpe-description">
                <h2><?= __t('profile.detailed_info') ?></h2>
                <a href="/editerProfil.php" class="btn-edit-profil">
                    <?php /* Le bouton a un fond clair (couleur d'accent) dans tous les thèmes : crayon foncé partout. */ ?>
                    <img src="/icons/pencil-noir.png" alt="crayon">
                    <span><?= __t('profile.edit') ?></span>
                </a>
                <h3><?= __t('profile.name') ?> <?= __t('profile.firstname') ?> :</h3>
                <br>
                <p><?= htmlspecialchars(mb_strtoupper($user['nomUtilisateur'] ?? '') . ' ' . ($user['prenomUtilisateur'] ?? '')) ?></p>
                <h3><?= __t('profile.age') ?> :</h3>
                <br>
                <?php if ($age !== null): ?>
                    <p><?= (int) $age ?> <?= __t('profile.years_old') ?></p>
                <?php else: ?>
                    <p><?= __t('profile.not_specified') ?></p>
                <?php endif; ?>
                <h3><?= __t('profile.gender') ?> :</h3>
                <br>
                <p><?= $user['genreUtilisateur'] ?? '' ?></p>
                <h3><?= __t('profile.language') ?> :</h3>
                <br>
                <p><?= $user['languePrincipale'] ?? '' ?></p>
                <h3><?= __t('profile.email') ?> :</h3>
                <br>
                <p><?= htmlspecialchars($user['emailUtilisateur'] ?? '') ?></p>
                <h3><?= __t('profile.roles') ?> :</h3>
                <br>
                <p><?= !empty($roles) ? htmlspecialchars(implode(', ', $roles)) : __t('profile.no_roles') ?></p>
            </section>
        </div>
    </main>
</div>
