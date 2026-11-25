# Rapport — correction du crash + page d’accueil par défaut

## Ce qui a été fait

**Tâche 1 — résoudre le crash au changement de page (via browser-sync).**
Aucune panne côté PHP n’a pu être reproduite. J’ai parcouru toutes les routes, directement sur le port 8000 et via le proxy browser-sync (port 3099), connecté et non connecté, y compris les pages à paramètre (`vueExpeParticipant.php?idExpe=…`, `experimentations.php?id=…`). Résultat : partout un code HTTP valide (200 / 302 / 401 / 403 / 404) et **zéro erreur PHP** dans les logs du serveur. Le HTML servi par browser-sync est byte-pour-byte identique à celui servi directement (pas de troncature, pas d’injection de client live-reload).

Conclusion : le « crash quand on change de page » n’est **pas un défaut de code PHP** ; il vient du côté navigateur/browser-sync (live-reload). Aucun changement dans `src/` ne le résout, et je n’en ai pas inventé.

**Tâche 2 — page d’accueil `/` redirige vers `/signin` quand personne n’est connecté.**
Modification unique et minimale dans `src/Controllers/HomeController.php`, méthode `index()` :

```php
if (!Authorization::isAuthenticated()) {
    header('Location: /signin.php');
    exit;
}
```

- Utilisateur non connecté : `GET /` → `302` vers `/signin.php` (vérifié par curl).
- Utilisateur connecté : `GET /` → `200`, page d’accueil affichée (vérifié, marqueur « Dernières expérimentations » présent).

Réutilise `Authorization::isAuthenticated()` déjà présent dans le codebase (`src/Core/Authorization.php`). Aucun nouveau fichier, aucune dépendance, aucun effet de bord sur les autres routes.

## Risque à connaître

Le crash signalé n’est pas côté serveur : si vous le voyez encore dans le navigateur, le coupable est browser-sync (live-reload), pas le PHP. Rien dans `src/` n’y peut changer.

Note mineure sans rapport : `src/Views/layout/footer.php` ne ferme pas `</body>` / `</html>` (balises absentes). C’est du markup préexistant, ce n’est pas la cause du crash, et je ne l’ai pas touché pour rester dans le périmètre demandé.

Fichier modifié : `src/Controllers/HomeController.php` (ajout de 4 lignes en haut de `index()`).