<main id="main-content" class="container">

    <section class="signup-box">
        <h2>
            <i class="fa-solid fa-user-plus"></i>
            <?= __t('auth.register') ?>
        </h2>

        <form action="/signup.php" method="POST">
            <div class="field">
                <label for="lastname">
                    <i class="fa-solid fa-user"></i>
                    <?= __t('auth.lastname') ?>
                </label>
                <input type="text" id="lastname"
                name="lastname" placeholder="<?= __t('auth.lastname') ?>" required>
            </div>

            <div class="field">
                <label for="firstname">
                    <i class="fa-solid fa-user"></i>
                    <?= __t('auth.firstname') ?>
                </label>
                <input type="text" id="firstname"
                name="firstname" placeholder="<?= __t('auth.firstname') ?>" required>
            </div>

            <div class="field">
                <label for="email">
                    <i class="fa-solid fa-envelope"></i>
                    <?= __t('auth.email') ?>
                </label>
                <input type="email" id="email"
                name="email" placeholder="john.doe.etu@gmail.com" required>
            </div>

            <div class="field">
                <label for="password">
                    <i class="fa-solid fa-lock"></i>
                    <?= __t('auth.password') ?>
                </label>
                <input type="password" id="password"
                name="password" placeholder="<?= __t('auth.password') ?>" required>
            </div>


            <div class="buttons">
                <button type="submit" class="btn-signup">
                    <i class="fa-solid fa-user-plus"></i>
                    <?= __t('auth.submit_register') ?>
                </button>
            </div>

            <div class="register">
                <?= __t('auth.has_account') ?>
                <a href="/signin.php"><?= __t('auth.login_here') ?></a>
            </div>
            <?php if (!empty($error)): ?>
                <p class="error">
                    <?= htmlspecialchars($error) ?>
                </p>
            <?php endif; ?>
        </form>

    </section>

</main>
