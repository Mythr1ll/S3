<?php

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $lastname = trim($_POST['lastname'] ?? '');
    $firstname = trim($_POST['firstname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm-password'] ?? '';

    if ($password !== $confirmPassword) {

        $error = "Les mots de passe ne correspondent pas.";

    } else {

        $datas = [
            'nomUtilisateur' => $lastname,
            'prenomUtilisateur' => $firstname,
            'emailUtilisateur' => $email,
            'mdpUtilisateur' => $password
        ];

        $ch = curl_init(
            'http://localhost:8000/src/public/api/users.php'
        );

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($datas),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json'
            ],
            CURLOPT_RETURNTRANSFER => true
        ]);

        $response = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        $result = json_decode($response, true);

        if ($status === 201) {
            header('Location: login.php?registered=1');
            exit;
        }

        $error = $result['erreur'] ?? "Erreur lors de la création du compte.";
    }
}

?>

<!DOCTYPE html>
<html lang="fr" prefix="og: https://ogp.me/ns#">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/src/css/signup.css">
    <meta og:title content="S3">
    <meta og:type content="website">
    <meta og:image content="#">
    <meta og:url content="http://localhost:8000/src/app/signup.php">
    <title>S3</title>
</head>
<body>

    <main class="container">
        <header class="header">
            <div class="logo-placeholder"></div>
        </header>

        <section class="signup-box">
            <h2>
                <i class="fa-solid fa-user-plus"></i>
                Créer un compte
            </h2>

            <form action="" method="POST">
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

                <div class="field">
                    <label for="confirm-password">
                        <i class="fa-solid fa-shield-halved"></i>
                        Confirmer le mot de passe
                    </label>
                    <input type="password" id="confirm-password"
                    name="confirm-password"
                    placeholder="Confirmer le mot de passe" required>
                </div>

                <div class="buttons">
                    <button type="submit" class="btn-signup">
                        <i class="fa-solid fa-user-plus"></i>
                        Créer mon compte
                    </button>
                </div>

                <div class="register">
                    Vous avez déjà un compte ?
                    <a href="login.html">Connectez-vous.</a>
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

