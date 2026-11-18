
<!DOCTYPE html>
<html lang="fr" prefix="og: https://ogp.me/ns#">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/signin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <meta og:title content="S3">
    <meta og:type content="website">
    <meta og:image content="#">
    <meta og:url content="http://localhost:8000/src/app/signin.php">
    <title>S3 - Sign In</title>
</head>
<body>

    <main class="container">


        <section class="login-box">

            <form action="/signin.php" method="POST">

                <?php if (!empty($error)): ?>
                    <div class="error-message">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <div class="field">
                    <label for="email">Adresse Mail / Identifiant</label>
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
                    <label for="password">Mot de Passe</label>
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
                        Se Connecter
                    </button>

                    <button type="button" class="btn-lmu">
                        <i class="fa-solid fa-building-columns"></i>
                        <a href="https://cas.univ-lemans.fr/cas/login?service=http%3A%2F%2Fmon-ent-etudiant.univ-lemans.fr%2F_authenticate%3FrequestedURL%3D%252Ffr%252Findex.html">
                            Se Connecter avec LMU
                        </a>
                    </button>

                </div>

                <div class="register">
                    Vous n'avez pas de compte ?
                    <a href="/signup.php">Créez-en un.</a>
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

</body>
</html>