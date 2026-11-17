
<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../src/includes/database.php';

function ans($code, $datas) {
    http_response_code($code);
    echo json_encode($datas, JSON_UNESCAPED_UNICODE);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

try {

    // GET : récupérer les utilisateurs actifs
    if ($method === 'GET') {

        $sql = "SELECT
                    idUtilisateur,
                    nomUtilisateur,
                    prenomUtilisateur,
                    emailUtilisateur,
                    dateNaissance,
                    dateCompte,
                    statutCompte,
                    genreUtilisateur,
                    languePrincipale,
                    specificite,
                    idEquipe
                FROM UTILISATEUR
                WHERE statutCompte = 'actif'";

        $requete = $pdo->query($sql);

        ans(200, $requete->fetchAll());
    }

    // POST : créer un utilisateur
    if ($method === 'POST') {

        $datas = json_decode(file_get_contents('php://input'), true);

        $champsObligatoires = [
            'nomUtilisateur',
            'prenomUtilisateur',
            'emailUtilisateur',
            'mdpUtilisateur',
            'dateNaissance',
            'genreUtilisateur',
            'languePrincipale',
            'idEquipe'
        ];
        if (!is_array($datas)) {
            ans(400, ['erreur' => 'JSON invalide']);
        }

        foreach ($champsObligatoires as $champ) {
            if (
                !isset($datas[$champ]) ||
                trim((string)$datas[$champ]) === ''
            ) {
                ans(400, ['erreur' => "Champ manquant : $champ"]);
            }
        }

        if (!filter_var($datas['emailUtilisateur'], FILTER_VALIDATE_EMAIL)) {
            ans(400, ['erreur' => 'Email invalide']);
        }

        // Ne jamais enregistrer un mot de passe en clair
        $motDePasse = password_hash(
            $datas['mdpUtilisateur'],
            PASSWORD_DEFAULT
        );

        $sql = "INSERT INTO UTILISATEUR (
                    nomUtilisateur,
                    prenomUtilisateur,
                    emailUtilisateur,
                    mdpUtilisateur,
                    dateNaissance,
                    dateCompte,
                    statutCompte,
                    genreUtilisateur,
                    languePrincipale,
                    specificite,
                    idEquipe
                ) VALUES (
                    :nom,
                    :prenom,
                    :email,
                    :mdp,
                    :naissance,
                    NOW(),
                    'actif',
                    :genre,
                    :langue,
                    :specificite,
                    :equipe
                )";

        $requete = $pdo->prepare($sql);

        $requete->execute([
            'nom' => trim($datas['nomUtilisateur']),
            'prenom' => trim($datas['prenomUtilisateur']),
            'email' => trim($datas['emailUtilisateur']),
            'mdp' => $motDePasse,
            'naissance' => $datas['dateNaissance'] ?? null,
            'genre' => $datas['genreUtilisateur'] ?? null,
            'langue' => $datas['languePrincipale'] ?? null,
            'specificite' => $datas['specificite'] ?? null,
            'equipe' => $datas['idEquipe'] ?? null
        ]);

        ans(201, [
            'message' => 'Utilisateur créé',
            'id' => (int)$pdo->lastInsertId()
        ]);
    }

    // PUT : modifier un utilisateur
    if ($method === 'PUT') {

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $datas = json_decode(file_get_contents('php://input'), true);

        if (!$id || !is_array($datas)) {
            ans(400, ['erreur' => 'ID ou JSON invalide']);
        }

        $sql = "UPDATE UTILISATEUR
                SET nomUtilisateur = :nom,
                    prenomUtilisateur = :prenom,
                    emailUtilisateur = :email,
                    dateNaissance = :naissance,
                    genreUtilisateur = :genre,
                    languePrincipale = :langue,
                    specificite = :specificite,
                    idEquipe = :equipe
                WHERE idUtilisateur = :id";

        $requete = $pdo->prepare($sql);

        $requete->execute([
            'nom' => $datas['nomUtilisateur'],
            'prenom' => $datas['prenomUtilisateur'],
            'email' => $datas['emailUtilisateur'],
            'naissance' => $datas['dateNaissance'] ?? null,
            'genre' => $datas['genreUtilisateur'] ?? null,
            'langue' => $datas['languePrincipale'] ?? null,
            'specificite' => $datas['specificite'] ?? null,
            'equipe' => $datas['idEquipe'] ?? null,
            'id' => $id
        ]);

        ans(200, ['message' => 'Utilisateur modifié']);
    }

    // DELETE : désactiver un compte
    if ($method === 'DELETE') {

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            ans(400, ['erreur' => 'ID invalide']);
        }

        $sql = "UPDATE UTILISATEUR
                SET statutCompte = 'supprimé'
                WHERE idUtilisateur = :id
                  AND statutCompte = 'actif'";

        $requete = $pdo->prepare($sql);
        $requete->execute(['id' => $id]);

        if ($requete->rowCount() === 0) {
            ans(404, ['erreur' => 'Utilisateur introuvable ou déjà inactif']);
        }

        ans(200, ['message' => 'Compte désactivé']);
    }

    header('Allow: GET, POST, PUT, DELETE');
    ans(405, ['erreur' => 'Méthode non autorisée']);

} catch (PDOException $e) {

    error_log($e->getMessage());

    if ($e->getCode() === '23000') {
        ans(409, ['erreur' => 'Email déjà utilisé ou contrainte non respectée']);
    }

    ans(500, ['erreur' => 'Erreur serveur']);
}


<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../src/includes/database.php';

function ans($code, $datas) {
    http_response_code($code);
    echo json_encode($datas, JSON_UNESCAPED_UNICODE);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

try {

    // GET : récupérer les utilisateurs actifs
    if ($method === 'GET') {

        $sql = "SELECT
                    idUtilisateur,
                    nomUtilisateur,
                    prenomUtilisateur,
                    emailUtilisateur,
                    dateNaissance,
                    dateCompte,
                    statutCompte,
                    genreUtilisateur,
                    languePrincipale,
                    specificite,
                    idEquipe
                FROM UTILISATEUR
                WHERE statutCompte = 'actif'";

        $requete = $pdo->query($sql);

        ans(200, $requete->fetchAll());
    }

    // POST : créer un utilisateur
    if ($method === 'POST') {

        $datas = json_decode(file_get_contents('php://input'), true);

        $champsObligatoires = [
            'nomUtilisateur',
            'prenomUtilisateur',
            'emailUtilisateur',
            'mdpUtilisateur',
        ];
        if (!is_array($datas)) {
            ans(400, ['erreur' => 'JSON invalide']);
        }

        foreach ($champsObligatoires as $champ) {
            if (
                !isset($datas[$champ]) ||
                trim((string)$datas[$champ]) === ''
            ) {
                ans(400, ['erreur' => "Champ manquant : $champ"]);
            }
        }

        if (!filter_var($datas['emailUtilisateur'], FILTER_VALIDATE_EMAIL)) {
            ans(400, ['erreur' => 'Email invalide']);
        }

        // Ne jamais enregistrer un mot de passe en clair
        $motDePasse = password_hash(
            $datas['mdpUtilisateur'],
            PASSWORD_DEFAULT
        );

        $sql = "INSERT INTO UTILISATEUR (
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
                )";

        $requete = $pdo->prepare($sql);

        $requete->execute([
            'nom' => trim($datas['nomUtilisateur']),
            'prenom' => trim($datas['prenomUtilisateur']),
            'email' => trim($datas['emailUtilisateur']),
            'mdp' => $motDePasse
        ]);
        ans(201, [
            'message' => 'Utilisateur créé',
            'id' => (int)$pdo->lastInsertId()
        ]);
    }

    // PUT : modifier un utilisateur
    if ($method === 'PUT') {

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $datas = json_decode(file_get_contents('php://input'), true);

        if (!$id || !is_array($datas)) {
            ans(400, ['erreur' => 'ID ou JSON invalide']);
        }

        $sql = "UPDATE UTILISATEUR
                SET nomUtilisateur = :nom,
                    prenomUtilisateur = :prenom,
                    emailUtilisateur = :email,
                    dateNaissance = :naissance,
                    genreUtilisateur = :genre,
                    languePrincipale = :langue,
                    specificite = :specificite,
                    idEquipe = :equipe
                WHERE idUtilisateur = :id";

        $requete = $pdo->prepare($sql);

        $requete->execute([
            'nom' => $datas['nomUtilisateur'],
            'prenom' => $datas['prenomUtilisateur'],
            'email' => $datas['emailUtilisateur'],
            'naissance' => $datas['dateNaissance'] ?? null,
            'genre' => $datas['genreUtilisateur'] ?? null,
            'langue' => $datas['languePrincipale'] ?? null,
            'specificite' => $datas['specificite'] ?? null,
            'equipe' => $datas['idEquipe'] ?? null,
            'id' => $id
        ]);

        ans(200, ['message' => 'Utilisateur modifié']);
    }

    // DELETE : désactiver un compte
    if ($method === 'DELETE') {

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            ans(400, ['erreur' => 'ID invalide']);
        }

        $sql = "UPDATE UTILISATEUR
                SET statutCompte = 'supprimé'
                WHERE idUtilisateur = :id
                  AND statutCompte = 'actif'";

        $requete = $pdo->prepare($sql);
        $requete->execute(['id' => $id]);

        if ($requete->rowCount() === 0) {
            ans(404, ['erreur' => 'Utilisateur introuvable ou déjà inactif']);
        }

        ans(200, ['message' => 'Compte désactivé']);
    }

    header('Allow: GET, POST, PUT, DELETE');
    ans(405, ['erreur' => 'Méthode non autorisée']);

} catch (PDOException $e) {

    error_log($e->getMessage());

    if ($e->getCode() === '23000') {
        ans(409, ['erreur' => 'Email déjà utilisé ou contrainte non respectée']);
    }

    ans(500, ['erreur' => 'Erreur serveur']);
}
