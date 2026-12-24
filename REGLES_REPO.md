# Règles du repository — LabExp/S3

## 1. Conventions de nommage

### Routes
- Format : `/<page-name>.php` (ex: `/experimentations.php`, `/mesExpeParticipant.php`)
- Toutes les routes sont enregistrées dans `public/index.php` via `$router->get/post/put/delete`
- Le `Router` normalise les chemins : slash initial, suppression du slash final, décodage URL
- Une route inconnue retourne une 404

### Contrôleurs
- Namespace : `App\Controllers`
- Fichier : `src/Controllers/<Nom>Controller.php`
- Méthodes publiques retournant `void`, nommées selon l'action (index, experimentations, inscriptionsExpe, utilisateurs, admin, about, contact, mentionsLegal, mesExpeParticipant)
- Chaque contrôleur reçoit les modèles et le View via injection manuelle (pas de conteneur DI)

### Vues
- Fichier : `src/Views/pages/<nom>.php` (nom en minuscules, sans accents pour le fichier, accents autorisés dans le titre)
- Rendu via `View::render('nom', $data, $withLayout = true)`
- Avec layout (`$withLayout = true`) : la vue est enveloppée par `header.php` + `footer.php`
- Sans layout (`$withLayout = false`) : la vue est une page HTML complète (utilisé pour signin.php, signup.php)
- Une vue avec layout ne doit PAS inclure header.php ou footer.php elle-même (View::render s'en charge)
- `$pageTitle` est transmis via le tableau de données de `View::render`, pas défini dans la vue

### Modèles
- Namespace : `App\Models`
- Fichier : `src/Models/<Nom>.php`
- PDO avec transactions et `GET_LOCK` pour les opérations critiques
- Une rôle par utilisateur (table de jonction ETRE/ROLE via `replaceRole()`)

## 2. Contrôle d'accès par rôle

### Rôles disponibles
- `Participant` — utilisateur standard, peut s'inscrire aux expérimentations
- `Enseignant-chercheur` — peut créer/modifier/supprimer des expérimentations
- `Administrateur` — gère les utilisateurs et l'administration système

Le rôle `Gestionnaire` a été supprimé et ne doit pas être référencé.

### Vérification des rôles
```php
use App\Core\Authorization;

$roles = Authorization::rolesForCurrentUser(); // retourne $_SESSION['roles'] ?? []
if (!in_array('Administrateur', $roles, true)) {
    Authorization::denyPageAccess();
    return;
}
```

### `Authorization::denyPageAccess()`
Envoie une réponse 403 et arrête l'exécution de la page. À appeler en début de contrôleur si le rôle requis est absent.

### Visibilité dans le header (`header.php`)
Les liens de navigation sont conditionnels selon `$_SESSION['roles']` :
- Enseignant-chercheur → lien "Mes expérimentations" (`/experimentations.php`)
- Participant → liens "Mes inscriptions" (`/inscriptionsExpe.php`) et "Mes expérimentations" (`/mesExpeParticipant.php`)
- Administrateur → liens "Utilisateurs" (`/utilisateurs.php`) et "Administration" (`/admin.php`)
- Connecté → lien "Déconnexion" (`/logout.php`)
- Non connecté → liens "Connexion" (`/signin.php`) et "Créer un compte" (`/signup.php`)

## 3. Structure d'une page

### Page avec layout (la majorité)
Le contrôleur appelle `View::render('page', $data)`. La vue contient uniquement le contenu `<main>...</main>`. Le layout (DOCTYPE, `<html>`, `<head>`, `<header>`, `<footer>`) est fourni par `header.php` et `footer.php`.

### Page sans layout (auth uniquement)
`signin.php` et `signup.php` utilisent `View::render('page', $data, false)` et contiennent leur propre HTML complet (`<!DOCTYPE html>`, `<head>`, `<body>`).

## 4. Ajout d'une nouvelle page

1. Créer la route dans `public/index.php` :
   ```php
   $router->get('/nouvellepage.php', [HomeController::class, 'nouvellePage']);
   ```

2. Ajouter la méthode dans `src/Controllers/HomeController.php` :
   ```php
   public function nouvellePage(): void
   {
       // contrôle d'accès si nécessaire
       if (!in_array('Rôle', Authorization::rolesForCurrentUser(), true)) {
           Authorization::denyPageAccess();
           return;
       }
       View::render('nouvellepage', ['pageTitle' => 'Titre']);
   }
   ```

3. Créer la vue `src/Views/pages/nouvellepage.php` (contenu `<main>` uniquement si avec layout)

4. Ajouter le lien de navigation dans `src/Views/layout/header.php` (conditionnel selon le rôle si nécessaire)

5. Ajouter le lien dans `src/Views/layout/footer.php` si pertinent

6. Toutes les URLs dans les vues doivent être absolues (commencer par `/`)

## 5. Sessions et authentification

- `session_start()` est appelé dans `public/index.php` (sauf pour `/adminer.php`)
- Les rôles sont stockés dans `$_SESSION['roles']` (tableau de chaînes, ex: `['Participant']`)
- L'identifiant utilisateur est dans `$_SESSION['idUtilisateur']`
- La déconnexion (`/logout.php`) détruit la session et redirige vers `/`
- Les comptes avec `statutCompte !== 'actif'` ne peuvent pas se connecter

## 6. CSRF

- Un token CSRF est généré dans `$_SESSION['csrf_token']` pour les formulaires protégés
- Vérifié via `hash_equals()` dans les contrôleurs qui traitent des POST

## 7. Syntaxe PHP

- Toutes les balises PHP doivent être `<?php ... ?>` (pas de `<php?>`, `<?= ` est autorisé pour l'affichage)
- Les vues utilisent la syntaxe alternative `<?php foreach ... endforeach; ?>` pour les boucles HTML
- Les chaînes affichées doivent être échappées avec `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`

## 8. Base de données

- PDO MySQL, configuration dans `src/Core/Database.php`
- Une rôle par utilisateur (table ETRE liant Utilisateur et ROLE)
- `statutCompte` : 'actif' ou 'supprimé'
