<?php

require_once __DIR__ . '/../includes/database.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $lastname = trim($_POST['lastname'] ?? '');
    $firstname = trim($_POST['firstname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Adresse email invalide.';
    } else {
        try {
            $motDePasse = password_hash($password, PASSWORD_DEFAULT);
            $requete = $pdo->prepare(
                "INSERT INTO UTILISATEUR (
                    nomUtilisateur,
                    prenomUtilisateur,
                    emailUtilisateur,
                    mdpUtilisateur,
                    dateCompte,
                    statutCompte
                ) VALUES (
                    :nom,
                    :prenom,
                    :email,
                    :mdp,
                    NOW(),
                    'actif'
                )"
            );
            $requete->execute([
                'nom' => $lastname,
                'prenom' => $firstname,
                'email' => $email,
                'mdp' => $motDePasse
            ]);

        header('Location: signin.php?registered=1');
        exit;
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $error = $exception->getCode() === '23000'
                ? 'Cette adresse email est déjà utilisée.'
                : "Erreur lors de la création du compte.";
        }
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

                <div class="buttons">
                    <button type="submit" class="btn-signup">
                        <i class="fa-solid fa-user-plus"></i>
                        Créer mon compte
                    </button>
                </div>

                <div class="register">
                    Vous avez déjà un compte ?
                    <a href="signin.php">Connectez-vous.</a>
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

