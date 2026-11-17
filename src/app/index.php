<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/../../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../..');
$dotenv->load();

$host = $_ENV['DB_HOST'];
$dbname = $_ENV['DB_NAME'];
$username = $_ENV['DB_USER'];
$password = $_ENV['DB_PASSWORD'];

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    echo "connected";

} catch (PDOException $e) {
    die("Database connection failed.");
}?>
<!DOCTYPE html>
<html lang="fr" prefix="og: https://ogp.me/ns#">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/src/css/index.css">
    <meta og:title content="S3">
    <meta og:type content="website"> 
    <meta og:image content="#">
    <meta og:url content="http://localhost:8000/src/app/index.php">
    <title>S3</title>
</head>
<body>
    <?php require_once __DIR__ . '/../includes/header.php'; ?>
    <h1>LabExpe</h1>
    <br>
    <p>Application de gestion des expérimentations de recherche de Le Mans<br>
        Université. Les chercheurs publient leurs études, les participants<br>
        s'inscrivent aux créneaux disponibles.</p>
    <br>
    <button><a href="experimentations.php">Voir les expérimentations</a></button>
    <br>
    <br>
    <br>
    <div class="section-header">
        <h2>Ouvertes aux inscriptions</h2>
        <a href="experimentations.php">Toutes →</a>
    </div>
    <article class="card">
        <div class="card-left">
            <h3>Impact du bruit ambiant sur la concentration</h3>
            <p>Étude des effets du bruit ambiant sur les performances cognitives…</p>
        </div>

        <div class="card-right">
            <span class="reward">Chèque cadeau 20€</span>
            <span class="places">29 places</span>
            <button><a href="inscriptionExpe.php">S'inscrire</a></button>
        </div>
    </article>
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>