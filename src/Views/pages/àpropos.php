<?php
$pageTitle = __t('about.title') . ' - ' . __t('app.name');
?>

<main id="main-content" class="about-page">

    <section class="about-main">
        <div class="about-content">

            <span class="about-label"><?= __t('about.title') ?></span>

            <h1><?= __t('about.mission') ?></h1>

            <p>
                <?= __t('home.description') ?>
            </p>

            <a href="#mission" class="about-button">
                <?= __t('view') ?>
            </a>

        </div>
    </section>

    <section class="about-mission" id="mission">
        <div class="about-container">

            <h2><?= __t('about.mission') ?></h2>

            <p>
                <?= __t('about.mission') ?>
            </p>

        </div>
    </section>

    <section class="about-features">
        <div class="about-container">

            <h2><?= __t('about.features') ?></h2>

            <p class="section-description">
                <?= __t('about.features') ?>
            </p>

            <div class="features-grid">

                <article class="feature-card">
                    <h3><?= __t('expe.title') ?></h3>
                    <p>
                        <?= __t('expe.description_placeholder') ?>
                    </p>
                </article>

                <article class="feature-card">
                    <h3><?= __t('partmgmt.title') ?></h3>
                    <p>
                        Consultez les membres associés
                        à chaque expérimentation et
                        suivez leur participation.
                    </p>
                </article>

                <article class="feature-card">
                    <h3>Gestion des événements</h3>
                    <p>
                        Organisez les événements et
                        consultez les créneaux associés
                        à vos expérimentations.
                    </p>
                </article>

                <article class="feature-card">
                    <h3><?= __t('stats.title') ?></h3>
                    <p>
                        Accédez aux données et aux
                        statistiques pour suivre
                        vos expérimentations.
                    </p>
                </article>

            </div>
        </div>
    </section>

</main>