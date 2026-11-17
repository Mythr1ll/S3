<?php
require_once __DIR__ . '/../includes/database.php';
?>
<html lang="fr" prefix="og: https://ogp.me/ns#">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/src/css/signin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <meta og:title content="S3">
    <meta og:type content="website">
    <meta og:image content="#">
    <meta og:url content="http://localhost:8000/src/app/signin.php">
    <title>S3 - Sign In</title>
</head>
<body>

    <main class="container">

        <header class="header">

            <!-- Emplacement de l'image du logo -->
            <div class="logo-placeholder"></div>

        </header>

        <section class="login-box">

            <form>

                <div class="field">
                    <label for="email">Adresse Mail / Identifiant</label>
                    <input
                        type="text"
                        id="email"
                        placeholder="john.doe.etu@univ-lemans.fr / IXXXXXXX"
                    >
                </div>

                <div class="field">
                    <label for="password">Mot de Passe</label>
                    <input
                        type="password"
                        id="password"
                    >
                </div>

                <div class="buttons">
                    <button type="submit" class="btn-login">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        Se Connecter
                    </button>

                    <button type="button" class="btn-lmu">
                        <i class="fa-solid fa-building-columns"></i>
                        Se Connecter avec LMU
                    </button>
                </div>

                <div class="register">
                    Vous n'avez pas de compte ?
                    <a href="signup.php">Créez-en un.</a>
                </div>

            </form>

        </section>

    </main>

</body>
</html>
</html>