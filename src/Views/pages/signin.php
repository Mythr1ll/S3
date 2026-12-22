<main id="main-content" class="container">

    <section class="login-box">

        <form action="/signin.php" method="POST">

            <?php if (!empty($error)): ?>
                <div class="error-message">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <div class="field">
                <label for="email"><?= __t('auth.email') ?></label>
                <input
                    type="text"
                    id="email"
                    name="email"
                    placeholder="john.doe.etu@univ-lemans.fr / IXXXXXXX"
                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                    required
                >
            </div>

            <div class="field">
                <label for="password"><?= __t('auth.password') ?></label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                >
            </div>

            <div class="buttons">

                <button type="submit" class="btn-login">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    <?= __t('auth.submit_login') ?>
                </button>

                <button type="button" class="btn-lmu">
                    <i class="fa-solid fa-building-columns"></i>
                    <a href="https://cas.univ-lemans.fr/cas/login?service=http%3A%2F%2Fmon-ent-etudiant.univ-lemans.fr%2F_authenticate%3FrequestedURL%3D%252Ffr%252Findex.html">
                        <?= __t('auth.submit_login') ?> avec LMU
                    </a>
                </button>

            </div>

            <div class="register">
                <?= __t('auth.no_account') ?>
                <a href="/signup.php"><?= __t('auth.register_here') ?></a>
            </div>

        </form>


    </section>

</main>

<style>
    .error-message {
        background-color: #ffe5e5;
        color: #c62828;
        border: 1px solid #ef9a9a;
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 15px;
        text-align: center;
        font-size: 14px;
    }
</style>
