<php?>
    $pageTitle = "Contact - LabExp";
    require_once __DIR__ . '/../layout/header.php'; 
</php>

<main class="contact-main">

    <section class="contact-hero">
        <h1>Contactez-nous</h1>
        <p>
            Une question ou besoin d'informations ?
            N'hésitez pas à nous écrire grâce au formulaire ci-dessous.
        </p>
    </section>

    <section class="contact-section">
        <div class="contact-container">

            <div class="contact-intro">
                <h2>Envoyez-nous un message</h2>
                <p>
                    Remplissez les champs suivants pour nous faire parvenir
                    votre demande.
                </p>
            </div>

            <form class="contact-form" method="POST" action="contact.php">

                <div class="form-group">
                    <label for="name">Nom complet</label>
                    <input type="texte" id="name" name="name"
                           placeholder="Votre nom" required>
                </div>

                <div class="form-group">
                    <label for="email">Adresse e-mail</label>
                    <input type="email" id="email" name="email"
                           placeholder="VotreNom@AdresseEmail.com" required>
                </div>

                <div class="form-group">
                    <label for="subject">Sujet</label>
                    <input type="text" id="subject" name="subject"
                           placeholder="Objet de votre demande" required>
                </div>

                <div class="form-group">
                    <label for="message">Votre message</label>
                    <textarea id="message" name="message" rows="6"
                              placeholder="Écrivez votre message ici..."
                              required></textarea>
                </div>

                <button type="submit" class="contact-button">
                    Envoyer le message
                </button>

                <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
                    <p class="form-success">
                        Merci ! Votre formulaire a bien été rempli.
                    </p>
                <?php endif; ?>

            </form>
        </div>
    </section>

</main>
<php?>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
</php>


