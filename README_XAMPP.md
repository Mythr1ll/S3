# Lancer le projet S3 LabExp sur XAMPP (Windows)

## Prérequis
- XAMPP installé (Apache + MySQL/MariaDB + PHP 8.0+)
- Composer (fourni avec XAMPP : `C:\xampp\php\composer.bat`)

## 1. Démarrer les services XAMPP
Ouvrez le panneau de contrôle XAMPP et démarrez :
- **Apache**
- **MySQL**

## 2. Créer la base de données
### Option A : Via phpMyAdmin (recommandé)
1. Ouvrez http://localhost/phpmyadmin
2. Créez une base nommée `SAE3` (collation `utf8mb4_unicode_ci`)
3. Importez le fichier `database_schema.sql`

### Option B : En ligne de commande
```bash
cd /c/xampp/htdocs/SAE/S3
"C:\xampp\mysql\bin\mysql.exe" -u root -e "CREATE DATABASE SAE3 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
"C:\xampp\mysql\bin\mysql.exe" -u root SAE3 < database_schema.sql
```

## 3. Configurer l'environnement
```bash
cd /c/xampp/htdocs/SAE/S3
copy .env.example .env
```
Éditez `.env` si nécessaire (par défaut : `DB_USER=root`, `DB_PASSWORD=` vide, `DB_NAME=SAE3`).

## 4. Installer les dépendances PHP
```bash
cd /c/xampp/htdocs/SAE/S3
C:\xampp\php\composer.bat install
```

## 5. Compiler les SCSS (optionnel, CSS déjà compilés)
```bash
cd /c/xampp/htdocs/SAE/S3
npx sass public/scss:public/css --style=compressed --no-source-map
```

## 6. Lancer le serveur de développement
### Option A : Serveur PHP intégré (recommandé pour dev)
```bash
cd /c/xampp/htdocs/SAE/S3
php -S localhost:8000 -t public public/index.php
```
Puis ouvrez http://localhost:8000

### Option B : Via Apache (Virtual Host)
Ajoutez dans `C:\xampp\apache\conf\extra\httpd-vhosts.conf` :
```
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs/SAE/S3/public"
    ServerName labexp.local
    <Directory "C:/xampp/htdocs/SAE/S3/public">
        Require all granted
        AllowOverride All
    </Directory>
</VirtualHost>
```
Ajoutez `127.0.0.1 labexp.local` dans `C:\Windows\System32\drivers\etc\hosts`, redémarrez Apache, puis ouvrez http://labexp.local

## Comptes de démo (créés par le schéma SQL)
| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Administrateur | admin@labexp.local | password123 |
| Enseignant-chercheur | lucas.bernard@example.test | password123 |
| Participant | chloe.petit@example.test | password123 |

## Dépannage
- **CSS/JS ne chargent pas** : Utilisez le serveur PHP (`php -S`) ou configurez un Virtual Host. Les chemins absolus (`/css/...`) ne fonctionnent pas directement sous `http://localhost/SAE/S3/public/`.
- **Erreur PDO "could not find driver"** : Vérifiez que `extension=pdo_mysql` est décommenté dans `C:\xampp\php\php.ini`.
- **Erreur "Table doesn't exist"** : Réimportez `database_schema.sql`.
- **Mot de passe incorrect** : Les mots de passe sont `password123` (hashés en BCRYPT dans la BDD).
