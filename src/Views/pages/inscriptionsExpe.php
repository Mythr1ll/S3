<?php
/** @var int $idExpe */
/** @var array $creneaux */
/** @var array $mesInscriptions */
/** @var string $error */
/** @var bool $success */
/** @var string $csrfToken */
?>

<main id="main-content" class="page-content">
    <h1>Mes inscriptions</h1>
    <p>Gérez vos inscriptions aux créneaux expérimentaux.</p>

    <?php if (!empty($success)): ?>
        <p class="form-success">Votre inscription a bien été enregistrée.</p>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <p class="form-errors"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if (!empty($creneaux)): ?>
        <h2>Choisissez un créneau</h2>
        <?php foreach ($creneaux as $creneau): ?>
            <form action="/inscriptionsExpe.php" method="post" class="creneau-item">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">
                <input type="hidden" name="idCreneau" value="<?= (int) $creneau['idCreneau'] ?>">
                <p>
                    Le <?= (new DateTime($creneau['dateDebutCreneau']))->format('d/m/Y') ?>
                    de <?= (new DateTime($creneau['dateDebutCreneau']))->format('H:i') ?>
                    à <?= (new DateTime($creneau['dateFinCreneau']))->format('H:i') ?>
                    (<?= (int) $creneau['placesRestantes'] ?> place(s) restante(s))
                </p>
                <button type="submit" class="btn btn-outline">Choisir ce créneau</button>
            </form>
        <?php endforeach; ?>
    <?php elseif (!empty($idExpe) && empty($error)): ?>
        <p class="empty-state">Aucun créneau disponible pour cette expérimentation.</p>
    <?php endif; ?>

    <h2>Mes inscriptions en cours</h2>
    <?php if (empty($mesInscriptions)): ?>
        <p class="empty-state">Aucune inscription pour le moment</p>
    <?php else: ?>
        <ul class="inscriptions-list">
            <?php foreach ($mesInscriptions as $ins): ?>
                <li>
                    <strong><?= htmlspecialchars($ins['nomExpe'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <?php if (!empty($ins['dateDebutCreneau'])): ?>
                        — le <?= (new DateTime($ins['dateDebutCreneau']))->format('d/m/Y') ?>
                        de <?= (new DateTime($ins['dateDebutCreneau']))->format('H:i') ?>
                        à <?= (new DateTime($ins['dateFinCreneau']))->format('H:i') ?>
                    <?php endif; ?>
                    <?php $classe = match ($ins['statutIncription']) {
                        'Acceptée' => 'status--valide',
                        'Refusée'  => 'status--annule',
                        default    => 'status--attente',
                    }; ?>
                    — <span class="status <?= $classe ?>"><?= htmlspecialchars($ins['statutIncription'], ENT_QUOTES, 'UTF-8') ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</main>