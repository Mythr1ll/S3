<?php
$pageTitle = "Contact - LabExp";
?>

<main id="main-content" class="contact-main">

    <section class="contact-hero">
        <h1><?= __t('contact.title') ?></h1>
        <p>
            <?= __t('contact.form.message') ?>
        </p>
    </section>

    <section class="contact-section">
        <div class="contact-container">

            <div class="contact-intro">
                <h2><?= __t('contact.form.send') ?></h2>
                <p>
                    <?= __t('contact.form.message') ?>
                </p>
            </div>

            <form class="contact-form" method="POST" action="/contact.php">

                <div class="form-group">
                    <label for="name"><?= __t('contact.form.name') ?></label>
                    <input type="text" id="name" name="name"
                           placeholder="<?= __t('contact.form.name') ?>" required>
                </div>

                <div class="form-group">
                    <label for="email"><?= __t('contact.form.email') ?></label>
                    <input type="email" id="email" name="email"
                           placeholder="VotreNom@AdresseEmail.com" required>
                </div>

                <div class="form-group">
                    <label for="subject"><?= __t('contact.form.subject') ?></label>
                    <input type="text" id="subject" name="subject"
                           placeholder="<?= __t('contact.form.subject') ?>" required>
                </div>

                <div class="form-group">
                    <label for="message"><?= __t('contact.form.message') ?></label>
                    <textarea id="message" name="message" rows="6"
                              placeholder="<?= __t('contact.form.message') ?>"
                              required></textarea>
                </div>

                <button type="submit" class="contact-button">
                    <?= __t('contact.form.send') ?>
                </button>

                <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
                    <p class="form-success">
                        <?= __t('contact.form.sent') ?>
                    </p>
                <?php endif; ?>

            </form>
        </div>
    </section>

</main>


