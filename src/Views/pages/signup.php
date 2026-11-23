<!DOCTYPE html>
<html lang="fr" prefix="og: https://ogp.me/ns#">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/signup.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <meta og:title content="S3">
    <meta og:type content="website">
    <meta og:image content="#">
    <meta og:url content="http://localhost:8000/src/Views/pages/signup.php">
    <title>S3</title>
</head>
<body>

    <main class="container">

        <section class="signup-box">
            <h2>
                <i class="fa-solid fa-user-plus"></i>
                Créer un compte
            </h2>

            <form action="/signup.php" method="POST">
                <div class="field">
                    <label for="lastname">
                        <i class="fa-solid fa-user"></i>
                        Nom
                    </label>
                    <input type="text" id="lastname"
                    name="lastname" placeholder="Votre nom" required>
                </div>

                <div class="field">
                    <label for="firstname">
                        <i class="fa-solid fa-user"></i>
                        Prénom
                    </label>
                    <input type="text" id="firstname"
                    name="firstname" placeholder="Votre prénom" required>
                </div>

                <div class="field">
                    <label for="email">
                        <i class="fa-solid fa-envelope"></i>
                        Adresse Mail
                    </label>
                    <input type="email" id="email"
                    name="email" placeholder="john.doe.etu@gmail.com" required>
                </div>

                <div class="field">
                    <label for="password">
                        <i class="fa-solid fa-lock"></i>
                        Mot de passe
                    </label>
                    <input type="password" id="password"
                    name="password" placeholder="Créer un mot de passe" required>
                </div>


                <div class="buttons">
                    <button type="submit" class="btn-signup">
                        <i class="fa-solid fa-user-plus"></i>
                        Créer mon compte
                    </button>
                </div>

                <div class="register">
                    Vous avez déjà un compte ?
                    <a href="/signin.php">Connectez-vous.</a>
                </div>
                <?php if (!empty($error)): ?>
                    <p class="error">
                        <?= htmlspecialchars($error) ?>
                    </p>
                <?php endif; ?>
            </form>

        </section>

    </main>
</body>
</html>

