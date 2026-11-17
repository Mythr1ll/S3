
<?php
$pageTitle = "À propos";
include 'header.php';
?>

<main class="about-page">

    <!-- Présentation -->
    <section class="about-main">
        <div class="about-content">

            <span class="about-label">À PROPOS DE LabExp</span>

            <h1>Découvrez notre plateforme</h1>

            <p>
                Une solution dédiée à la gestion,
                au suivi et à l'organisation
                des expérimentations.
            </p>

            <a href="#mission" class="about-button">
                En savoir plus
            </a>

        </div>
    </section>

    <!-- Objectif -->
    <section class="about-mission" id="mission">
        <div class="about-container">

            <h2>Notre objectif</h2>

            <p>
                Notre plateforme a pour objectif de faciliter
                la gestion des expérimentations en regroupant
                les informations essentielles dans un espace
                unique et organisé. Elle permet aux utilisateurs
                de suivre l'évolution de leurs expérimentations,
                de gérer les participants et de consulter
                les informations associées.
            </p>

        </div>
    </section>

    <!-- Fonctionnalités -->
    <section class="about-features">
        <div class="about-container">

            <h2>Nos fonctionnalités</h2>

            <p class="section-description">
                Découvrez les principales possibilités
                offertes par notre plateforme.
            </p>

            <div class="features-grid">

                <article class="feature-card">
                    <h3>Gestion des expérimentations</h3>
                    <p>
                        Créez, consultez et gérez vos
                        expérimentations depuis un espace
                        centralisé.
                    </p>
                </article>

                <article class="feature-card">
                    <h3>Suivi des participants</h3>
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
                    <h3>Statistiques</h3>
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

<?php include 'footer.php'; ?>
