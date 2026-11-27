<?php
$pageCss = 'consentement.css';
?>
<main id="main-content" class="container">
    <nav class="breadcrumb" aria-label="<?= __t('a11y.breadcrumb') ?>">
        <a href="/mesExpeParticipant.php"><?= __t('nav.my_experiments') ?></a>
        <span aria-hidden="true">›</span>
        <a href="/vueExpeParticipant.php?idExpe=<?= (int) $idExpe ?>"><?= htmlspecialchars($expe['nomExpe'] ?? '') ?></a>
        <span aria-hidden="true">›</span>
        <span><?= __t('consent.title') ?></span>
    </nav>

    <header class="page-header">
        <h1><?= __t('consent.title') ?></h1>
        <p><?= __t('consent.description') ?> : <strong><?= htmlspecialchars($expe['nomExpe'] ?? '') ?></strong></p>
    </header>

    <?php if ($error): ?>
        <div class="alert alert-error" role="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($notice): ?>
        <div class="alert alert-success" role="alert"><?= htmlspecialchars($notice) ?></div>
    <?php endif; ?>

    <?php if ($expe): ?>
        <section class="consent-section" aria-labelledby="desc-title">
            <h2 id="desc-title"><?= __t('consent.description') ?></h2>
            <div class="consent-content">
                <?= nl2br(htmlspecialchars($expe['descExpe'] ?? '')) ?>
            </div>
        </section>

        <section class="consent-section" aria-labelledby="purpose-title">
            <h2 id="purpose-title"><?= __t('consent.purpose') ?></h2>
            <div class="consent-content">
                <p><?= __t('consent.purpose_desc') ?></p>
            </div>
        </section>

        <section class="consent-section" aria-labelledby="procedure-title">
            <h2 id="procedure-title"><?= __t('consent.procedure') ?></h2>
            <div class="consent-content">
                <p><?= __t('consent.procedure_desc') ?></p>
            </div>
        </section>

        <section class="consent-section" aria-labelledby="duration-title">
            <h2 id="duration-title"><?= __t('consent.duration') ?></h2>
            <div class="consent-content">
                <p><?= __t('consent.duration_desc') ?></p>
            </div>
        </section>

        <section class="consent-section" aria-labelledby="risks-title">
            <h2 id="risks-title"><?= __t('consent.risks') ?></h2>
            <div class="consent-content">
                <p><?= __t('consent.risks_desc') ?></p>
            </div>
        </section>

        <section class="consent-section" aria-labelledby="benefits-title">
            <h2 id="benefits-title"><?= __t('consent.benefits') ?></h2>
            <div class="consent-content">
                <p><?= __t('consent.benefits_desc') ?></p>
            </div>
        </section>

        <section class="consent-section" aria-labelledby="data-title">
            <h2 id="data-title"><?= __t('consent.data') ?></h2>
            <div class="consent-content">
                <p><?= __t('consent.data_desc') ?></p>
            </div>
        </section>

        <section class="consent-section" aria-labelledby="rights-title">
            <h2 id="rights-title"><?= __t('consent.rights') ?></h2>
            <div class="consent-content">
                <ul>
                    <li><?= __t('consent.rights_access') ?></li>
                    <li><?= __t('consent.rights_rectify') ?></li>
                    <li><?= __t('consent.rights_erase') ?></li>
                    <li><?= __t('consent.rights_restrict') ?></li>
                    <li><?= __t('consent.rights_portability') ?></li>
                    <li><?= __t('consent.rights_object') ?></li>
                    <li><?= __t('consent.rights_withdraw') ?></li>
                </ul>
                <p><?= __t('consent.rights_contact') ?> : <a href="mailto:dpo@labo.example.fr">dpo@labo.example.fr</a></p>
            </div>
        </section>

        <?php if ($consentement && (int) $consentement['statutConsentement'] === 1): ?>
            <div class="consent-status consent-accepted" role="status">
                <h3><?= __t('consent.already_signed') ?></h3>
                <p><strong><?= __t('consent.signature') ?> :</strong> <?= htmlspecialchars($_SESSION['prenomUtilisateur'] ?? '') ?> <?= htmlspecialchars($_SESSION['nomUtilisateur'] ?? '') ?></p>
                <p><strong><?= __t('consent.date') ?> :</strong> <?= date('d/m/Y H:i', strtotime($consentement['dateConsentement'])) ?></p>
            </div>

        <?php elseif ($consentement && (int) $consentement['statutConsentement'] === 0): ?>
            <div class="consent-status consent-refused" role="status">
                <h3><?= __t('consent.refused') ?></h3>
                <p>Vous avez refusé de participer à cette expérimentation.</p>
                <?php if ($peutSigner): ?>
                    <p>Vous pouvez changer d'avis en cochant la case ci-dessous et en validant.</p>
                <?php endif; ?>
            </div>

        <?php else: ?>
            <div class="consent-status consent-pending" role="status">
                <h3><?= __t('consent.pending') ?></h3>
                <p>Vous n'avez pas encore donné votre avis sur cette expérimentation.</p>
            </div>
        <?php endif; ?>

        <?php if ($peutSigner): ?>
            <form method="post" class="consent-form" novalidate>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                <input type="hidden" name="action" value="signer">
                <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">

                <fieldset>
                    <legend><?= __t('consent.decision') ?></legend>

                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" name="accepte" value="1" required
                                   <?= ($consentement && (int) $consentement['statutConsentement'] === 1) ? 'checked' : '' ?>
                                   aria-required="true">
                            <span class="checkbox-custom"></span>
                            <span><?= __t('consent.agree') ?></span>
                        </label>
                    </div>

                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" name="accepte" value="0"
                                   <?= ($consentement && (int) $consentement['statutConsentement'] === 0) ? 'checked' : '' ?>
                                   data-opposite="accepte_yes">
                            <span class="checkbox-custom"></span>
                            <span><?= __t('consent.disagree') ?></span>
                        </label>
                    </div>
                </fieldset>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <?= $consentement ? __t('consent.update') : __t('consent.submit') ?>
                    </button>
                    <a href="/vueExpeParticipant.php?idExpe=<?= (int) $idExpe ?>" class="btn btn-secondary"><?= __t('back') ?></a>
                </div>
            </form>
        <?php else: ?>
            <div class="form-actions">
                <a href="/vueExpeParticipant.php?idExpe=<?= (int) $idExpe ?>" class="btn btn-secondary"><?= __t('back') ?></a>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <p><?= __t('error.404') ?></p>
    <?php endif; ?>
</main>

<script>
    // Mutual exclusion for accept/refuse checkboxes
    document.addEventListener('DOMContentLoaded', function() {
        var agree = document.querySelector('input[name="accepte"][value="1"]');
        var disagree = document.querySelector('input[name="accepte"][value="0"]');
        if (agree && disagree) {
            agree.addEventListener('change', function() { if (this.checked) disagree.checked = false; });
            disagree.addEventListener('change', function() { if (this.checked) agree.checked = false; });
        }
    });
</script>