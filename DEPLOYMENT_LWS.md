# 🚀 Guide de Déploiement sur LWS - Site Mairie d'ORODARA

## 📋 Prérequis LWS

### Hébergement requis
- **Offre recommandée** : LWS Performance ou supérieur
- **PHP** : Version 8.1 ou 8.2 (configurable dans cPanel)
- **Base de données** : MySQL inclus
- **SSL** : Certificat gratuit Let's Encrypt (inclus)
- **Accès** : FTP/SFTP et cPanel

### Ce qui diffère d'un VPS classique
⚠️ Sur LWS (hébergement mutualisé), vous N'AVEZ PAS :
- Accès SSH complet (ou limité selon l'offre)
- Installation de Nginx/Apache (géré par LWS)
- Accès root
- Installation de packages système

✅ Ce que vous AVEZ :
- cPanel pour la gestion
- PHP avec extensions (configurable)
- Composer (accessible via SSH limité ou terminal cPanel)
- MySQL/MariaDB
- Gestionnaire de fichiers
- Certificat SSL gratuit

## 🔧 Étape 1 : Préparation en local

### 1.1 Vérifier la version PHP
```bash
php -v
# Doit être 8.1 ou supérieur
```

### 1.2 Installer les dépendances en production
```bash
# Dans votre projet local
composer install --optimize-autoloader --no-dev
npm install
npm run build
```

### 1.3 Créer l'archive de déploiement
```bash
# Exclure les fichiers inutiles
zip -r mairie-orodara.zip . \
  -x "*.git*" \
  -x "*node_modules*" \
  -x "*.env" \
  -x "*storage/logs/*" \
  -x "*storage/framework/cache/*" \
  -x "*storage/framework/sessions/*" \
  -x "*storage/framework/views/*" \
  -x "*tests/*" \
  -x "*.md" \
  -x "*phpunit.xml"
```

**Alternative plus simple (recommandé)** :
Créez un fichier `.zipignore` avec le contenu suivant, puis utilisez un outil de compression :
```
.git
.env
node_modules
tests
storage/logs/*
storage/framework/cache/*
storage/framework/sessions/*
storage/framework/views/*
*.md
phpunit.xml
.editorconfig
.gitignore
deploy.sh
```

## 🌐 Étape 2 : Configuration sur LWS

### 2.1 Connexion à cPanel
1. Connectez-vous à votre espace client LWS : https://panel.lws.fr/
2. Accédez à cPanel de votre hébergement

### 2.2 Configuration PHP
1. Dans cPanel, cherchez **"Sélectionner une version de PHP"** ou **"PHP Selector"**
2. Sélectionnez **PHP 8.1** ou **8.2**
3. Activez les extensions suivantes :
   - ✅ mbstring
   - ✅ openssl
   - ✅ pdo
   - ✅ pdo_mysql
   - ✅ tokenizer
   - ✅ xml
   - ✅ ctype
   - ✅ json
   - ✅ bcmath
   - ✅ curl
   - ✅ fileinfo
   - ✅ zip

4. Cliquez sur **"Enregistrer"**

### 2.3 Créer la base de données
1. Dans cPanel, allez dans **"Bases de données MySQL"**
2. Créez une nouvelle base de données :
   - Nom : `mairie_orodara` (LWS ajoutera automatiquement un préfixe)
3. Créez un utilisateur :
   - Nom d'utilisateur : `mairie_user`
   - Mot de passe : **Utilisez un mot de passe fort** (notez-le !)
4. Associez l'utilisateur à la base de données avec **TOUS LES PRIVILÈGES**
5. **Notez** les informations :
   - Nom de la base : `votre_prefix_mairie_orodara`
   - Nom d'utilisateur : `votre_prefix_mairie_user`
   - Mot de passe : `votre_mot_de_passe`
   - Hôte : `localhost` (ou celui indiqué par LWS)

## 📁 Étape 3 : Upload des fichiers

### 3.1 Structure requise sur LWS
Sur LWS, votre domaine pointe vers le dossier `public_html` ou `www`. Pour Laravel, nous devons adapter la structure :

```
/home/votre_compte/
├── public_html/          ← Racine web (visible publiquement)
│   ├── .htaccess
│   └── index.php         ← Point d'entrée Laravel
├── laravel/              ← Application Laravel (hors racine web)
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── resources/
│   ├── routes/
│   ├── storage/
│   ├── vendor/
│   └── ...
```

### 3.2 Upload via FTP
1. Connectez-vous en FTP avec un client (FileZilla recommandé)
   - Hôte : `ftp.votre-domaine.com` ou l'adresse fournie par LWS
   - Utilisateur : votre nom d'utilisateur LWS
   - Mot de passe : votre mot de passe LWS
   - Port : 21 (ou 22 pour SFTP)

2. **Créez un dossier `laravel`** à la racine de votre compte (au même niveau que `public_html`)

3. **Uploadez tous les fichiers** SAUF le dossier `public` dans le dossier `laravel/`

4. **Uploadez le contenu du dossier `public`** de Laravel dans `public_html/`

### 3.3 Via le Gestionnaire de fichiers cPanel
1. Dans cPanel, ouvrez **"Gestionnaire de fichiers"**
2. Uploadez l'archive `mairie-orodara.zip`
3. Sélectionnez l'archive et cliquez sur **"Extraire"**
4. Réorganisez les fichiers selon la structure indiquée ci-dessus

## 🔧 Étape 4 : Configuration de l'application

### 4.1 Créer le fichier .env
1. Dans le dossier `laravel/`, copiez `.env.example` en `.env`
2. Éditez le fichier `.env` avec les valeurs suivantes :

```env
APP_NAME="Mairie d'ORODARA"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://votre-domaine.com

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=votre_prefix_mairie_orodara
DB_USERNAME=votre_prefix_mairie_user
DB_PASSWORD=votre_mot_de_passe_fort

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

MAIL_MAILER=smtp
MAIL_HOST=mail.votre-domaine.com
MAIL_PORT=587
MAIL_USERNAME=noreply@votre-domaine.com
MAIL_PASSWORD=votre_mot_de_passe_email
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@votre-domaine.com
MAIL_FROM_NAME="Mairie d'ORODARA"
```

### 4.2 Modifier le fichier index.php
Éditez le fichier `public_html/index.php` pour pointer vers le bon dossier Laravel :

```php
<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Détermine si l'application est en maintenance
if (file_exists($maintenance = __DIR__.'/../laravel/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Autoloader Composer
require __DIR__.'/../laravel/vendor/autoload.php';

// Bootstrap Laravel
$app = require_once __DIR__.'/../laravel/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
```

### 4.3 Configurer .htaccess
Créez/modifiez le fichier `public_html/.htaccess` :

```apache
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Forcer HTTPS
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

    # Gérer les dossiers de demandes d'autorisation
    RewriteCond %{REQUEST_URI} !^/\.well-known/
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>

# Protéger les fichiers sensibles
<FilesMatch "^\.">
    Order allow,deny
    Deny from all
</FilesMatch>

# Désactiver le listage des répertoires
Options -Indexes

# Compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/plain
    AddOutputFilterByType DEFLATE text/html
    AddOutputFilterByType DEFLATE text/xml
    AddOutputFilterByType DEFLATE text/css
    AddOutputFilterByType DEFLATE application/xml
    AddOutputFilterByType DEFLATE application/xhtml+xml
    AddOutputFilterByType DEFLATE application/rss+xml
    AddOutputFilterByType DEFLATE application/javascript
    AddOutputFilterByType DEFLATE application/x-javascript
</IfModule>

# Cache navigateur
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType image/gif "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/pdf "access plus 1 month"
    ExpiresByType text/javascript "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
    ExpiresByType application/x-javascript "access plus 1 month"
</IfModule>
```

## ⚙️ Étape 5 : Installation via SSH (si disponible)

### 5.1 Connexion SSH
Si votre offre LWS inclut SSH :
```bash
ssh votre_utilisateur@votre-domaine.com
```

### 5.2 Installation Composer (si pas déjà fait)
```bash
cd laravel
php composer.phar install --optimize-autoloader --no-dev
```

Si Composer n'est pas disponible, téléchargez `composer.phar` en local et uploadez-le via FTP.

### 5.3 Générer la clé d'application
```bash
cd ~/laravel
php artisan key:generate --force
```

### 5.4 Lien symbolique pour le stockage
```bash
php artisan storage:link
```

### 5.5 Exécuter les migrations
```bash
php artisan migrate --force
php artisan db:seed --force
```

### 5.6 Optimisation
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

## 🔐 Étape 6 : Configuration SSL

### 6.1 Activer SSL dans cPanel
1. Dans cPanel, allez dans **"SSL/TLS Status"** ou **"Let's Encrypt SSL"**
2. Sélectionnez votre domaine
3. Cliquez sur **"Installer"** ou **"Activer SSL"**
4. LWS générera automatiquement un certificat Let's Encrypt gratuit

### 6.2 Forcer HTTPS
Le `.htaccess` ci-dessus force déjà HTTPS. Vérifiez que la ligne suivante est présente :
```apache
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

## 📧 Étape 7 : Configuration Email

### 7.1 Créer un compte email
1. Dans cPanel, allez dans **"Comptes de messagerie"**
2. Créez un compte : `noreply@votre-domaine.com`
3. Notez le mot de passe

### 7.2 Configurer .env
```env
MAIL_MAILER=smtp
MAIL_HOST=mail.votre-domaine.com
MAIL_PORT=587
MAIL_USERNAME=noreply@votre-domaine.com
MAIL_PASSWORD=le_mot_de_passe_du_compte
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@votre-domaine.com
MAIL_FROM_NAME="Mairie d'ORODARA"
```

## 🔒 Étape 8 : Sécurité et permissions

### 8.1 Permissions des dossiers
Si vous avez accès SSH :
```bash
cd ~/laravel
chmod -R 755 storage bootstrap/cache
```

### 8.2 Protéger les fichiers sensibles
Créez un fichier `.htaccess` dans `laravel/` :
```apache
# Bloquer tout accès direct
Order deny,allow
Deny from all
```

### 8.3 Désactiver le mode debug
Vérifiez dans `.env` :
```env
APP_DEBUG=false
APP_ENV=production
```

## 📊 Étape 9 : Vérifications finales

### 9.1 Checklist
- [ ] Site accessible via HTTPS : `https://votre-domaine.com`
- [ ] Page d'accueil se charge correctement
- [ ] Images et CSS appliqués
- [ ] Formulaire de contact fonctionne
- [ ] Emails s'envoient correctement
- [ ] Espace admin accessible : `https://votre-domaine.com/admin`
- [ ] Certificat SSL valide (cadenas vert)
- [ ] Mobile responsive

### 9.2 Test des fonctionnalités
1. **Page d'accueil** : `https://votre-domaine.com`
2. **Articles** : `https://votre-domaine.com/actualites`
3. **Offres d'emploi** : `https://votre-domaine.com/offres-emploi`
4. **Contact** : `https://votre-domaine.com/contact`
5. **Acte de naissance** : `https://votre-domaine.com/demande-acte-naissance`
6. **Admin** : `https://votre-domaine.com/admin` (login: admin@orodara.bf / password: Admin123!)

## 🛠️ Étape 10 : Maintenance

### 10.1 Mise à jour du site
Pour mettre à jour votre site :
1. Modifiez les fichiers en local
2. Uploadez uniquement les fichiers modifiés via FTP
3. Videz les caches (si accès SSH) :
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### 10.2 Sauvegardes
1. **Base de données** : Dans cPanel → **phpMyAdmin** → Exporter
2. **Fichiers** : Téléchargez régulièrement via FTP

### 10.3 Logs
Consultez les logs Laravel :
```bash
tail -f ~/laravel/storage/logs/laravel.log
```

Ou téléchargez le fichier via FTP : `laravel/storage/logs/laravel.log`

## ⚠️ Problèmes courants

### Erreur 500
- Vérifiez les permissions : `chmod -R 755 storage bootstrap/cache`
- Vérifiez `.env` (base de données correcte ?)
- Consultez les logs : `laravel/storage/logs/laravel.log`

### Page blanche
- Vérifiez le chemin dans `public_html/index.php`
- Vérifiez que `APP_KEY` est généré dans `.env`

### CSS/JS ne se chargent pas
- Vérifiez `APP_URL` dans `.env`
- Vérifiez que les fichiers sont dans `public_html/build/`
- Videz le cache du navigateur

### Emails ne s'envoient pas
- Vérifiez les paramètres SMTP dans `.env`
- Testez avec un compte Gmail si le serveur LWS bloque :
```env
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-email@gmail.com
MAIL_PASSWORD=mot_de_passe_application
```

## 📞 Support

### Support LWS
- **Téléphone** : +33 (0)1 77 62 30 03
- **Email** : support@lws.fr
- **Chat** : Disponible dans l'espace client
- **Tutoriels** : https://aide.lws.fr/

### Support Laravel
- **Documentation** : https://laravel.com/docs
- **Forum** : https://laracasts.com/discuss

## 🎉 Félicitations !

Votre site **Mairie d'ORODARA** est maintenant en ligne sur LWS ! 

**Prochaines étapes recommandées** :
1. Configurez une sauvegarde automatique
2. Ajoutez Google Analytics pour suivre le trafic
3. Optimisez les images pour des performances optimales
4. Configurez un CDN si nécessaire

---

**Développé avec ❤️ pour la Mairie d'ORODARA**

