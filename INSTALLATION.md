# Guide d'installation - Site Mairie d'ORODARA

## Prérequis

Avant de commencer l'installation, assurez-vous d'avoir les éléments suivants installés sur votre système :

- **PHP** >= 8.1
- **Composer** (gestionnaire de dépendances PHP)
- **Node.js** et **npm** (pour les assets front-end)
- **MySQL** ou **MariaDB** (base de données)
- **Apache** ou **Nginx** (serveur web)

## Étape 1 : Installation des dépendances PHP

Ouvrez un terminal dans le dossier du projet et exécutez :

```bash
composer install
```

Cette commande va installer tous les packages PHP nécessaires définis dans `composer.json`.

## Étape 2 : Configuration de l'environnement

Le fichier `.env` est déjà présent avec une configuration de base. Modifiez-le selon votre environnement :

```bash
# Configurez votre base de données
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mairie_orodara
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe

# Configuration email (exemple avec Gmail)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre_email@gmail.com
MAIL_PASSWORD=votre_mot_de_passe_app
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=mairie@orodara.bf
MAIL_FROM_NAME="Mairie ORODARA"
```

## Étape 3 : Génération de la clé d'application

```bash
php artisan key:generate
```

Cette commande génère une clé de chiffrement unique pour votre application.

## Étape 4 : Création de la base de données

Créez une base de données MySQL :

```sql
CREATE DATABASE mairie_orodara CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## Étape 5 : Exécution des migrations et seeders

```bash
php artisan migrate --seed
```

Cette commande va :
- Créer toutes les tables nécessaires
- Insérer les données de test (utilisateurs, articles, offres)

## Étape 6 : Création du lien symbolique pour le stockage

```bash
php artisan storage:link
```

Cette commande crée un lien symbolique entre `public/storage` et `storage/app/public` pour accéder aux fichiers uploadés.

## Étape 7 : Installation des dépendances JavaScript

```bash
npm install
```

## Étape 8 : Compilation des assets

Pour le développement :
```bash
npm run dev
```

Pour la production :
```bash
npm run build
```

## Étape 9 : Démarrer le serveur de développement

```bash
php artisan serve
```

Le site sera accessible à l'adresse : **http://localhost:8000**

## Comptes de test

Après l'exécution des seeders, vous pouvez vous connecter avec :

### Administrateur
- **Email** : admin@orodara.bf
- **Mot de passe** : password

### Secrétaire
- **Email** : secretaire@orodara.bf
- **Mot de passe** : password

### Lecteur
- **Email** : lecteur@orodara.bf
- **Mot de passe** : password

## Configuration pour la production

### 1. Optimisation

```bash
# Optimiser l'autoloader
composer install --optimize-autoloader --no-dev

# Mettre en cache la configuration
php artisan config:cache

# Mettre en cache les routes
php artisan route:cache

# Mettre en cache les vues
php artisan view:cache
```

### 2. Permissions des fichiers

```bash
# Linux/Mac
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Windows : Donnez les droits d'écriture sur ces dossiers
```

### 3. Configuration du serveur web

#### Apache (.htaccess déjà présent)
Assurez-vous que `mod_rewrite` est activé :
```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

#### Nginx
Exemple de configuration :
```nginx
server {
    listen 80;
    server_name votre-domaine.com;
    root /chemin/vers/projet/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 4. SSL/HTTPS

Pour la production, installez un certificat SSL avec Let's Encrypt :

```bash
sudo certbot --nginx -d votre-domaine.com
```

### 5. Configuration de la tâche planifiée (Cron)

Si vous utilisez des tâches planifiées Laravel :

```bash
* * * * * cd /chemin/vers/projet && php artisan schedule:run >> /dev/null 2>&1
```

## Dépannage

### Erreur : "No application encryption key has been specified"
```bash
php artisan key:generate
```

### Erreur : "The stream or file could not be opened"
```bash
chmod -R 775 storage bootstrap/cache
```

### Erreur de connexion à la base de données
Vérifiez les paramètres dans `.env` et assurez-vous que MySQL est en cours d'exécution.

### Les images ne s'affichent pas
```bash
php artisan storage:link
```

## Support

Pour toute question ou problème :
- Email : mairie@orodara.bf
- Téléphone : +226 XX XX XX XX

## Sécurité

Pour signaler une vulnérabilité de sécurité, veuillez envoyer un email à : security@orodara.bf

---

**Développé par SOME ZACHARI - Octobre 2025**

