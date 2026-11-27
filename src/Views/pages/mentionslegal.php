
<?php
$pageTitle = __t('footer.legal') . ' - ' . __t('app.name');
?>

<main id="main-content" class="legal-page">

    <section class="legal-hero">
        <h1><?= __t('footer.legal') ?></h1>
    </section>

    <section class="legal-content">

        <article class="legal-section-hebergement" id="legal-section-hebergement">
            <h2>2. <?= __t('footer.hosted_by') ?></h2>

            <p><?= __t('footer.hosted_by') ?> :</p>

            <p><strong><?= __t('footer.hosted_by') ?> :</strong> LIUM du Mans</p>
            <p><strong>Adresse :</strong> IUT de Laval, 52 Rue des Docteurs Calmette et Guérin, 53000 Laval</p>
            <p>
                <strong>Site internet :</strong>
                <a href="https://lium.univ-lemans.fr" target="_blank" rel="noopener noreferrer">
                    Site du Mans
                </a>
            </p>
        </article>

        <article class="legal-section-propriete">
            <h2>3. Propriété intellectuelle</h2>

            <p>
                L'ensemble des éléments présents sur le site LabExp,
                notamment les textes, les éléments graphiques,
                les logos et la structure du site, sont protégés
                par les dispositions relatives à la propriété
                intellectuelle, selon les droits applicables.
            </p>

            <p>
                <strong>
                    Toute reproduction ou utilisation sans autorisation
                    des éléments protégés est susceptible d'être interdite.
                </strong>
            </p>
        </article>

        <article class="legal-section-donnees">
            <h2>4. <?= __t('footer.privacy') ?></h2>

            <p>
                Les informations collectées sur le site LabExp
                sont utilisées uniquement dans le cadre de la
                gestion des expérimentations et ne sont pas
                partagées avec des tiers.
            </p>

            <p>
                Pour toute question concernant les données personnelles,
                vous pouvez contacter le responsable du site à l'adresse
                indiquée dans la rubrique
                <a href="#legal-section-hebergement"><?= __t('footer.hosted_by') ?></a>.
            </p>
        </article>

        <article class="legal-section-cookies">
            <h2>5. <?= __t('footer.cookies') ?></h2>

            <p>
                Le site peut utiliser des cookies ou autres traceurs
                selon les fonctionnalités mises en place.
                Les éventuels cookies utilisés et leurs finalités
                doivent être précisés ici.
            </p>
        </article>

        <article class="legal-section-responsabilite">
            <h2>6. Responsabilité</h2>

            <p>
                Les informations présentées sur LabExp sont fournies
                à titre informatif. L'équipe du projet s'efforce
                de maintenir des informations exactes et à jour.
            </p>
        </article>

        <article class="legal-section-contact">
            <h2>7. <?= __t('footer.contact') ?></h2>

            <p>
                Pour toute question concernant le site,
                vous pouvez consulter notre page Contact.
            </p>

            <a href="/contact.php" class="legal-button">
                <?= __t('contact.form.send') ?>
            </a>
        </article>

    </section>

</main>

