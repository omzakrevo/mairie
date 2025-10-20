#!/bin/bash

# 🚀 Script de préparation pour déploiement LWS
# Site Mairie d'ORODARA

echo "🚀 Préparation des fichiers pour déploiement sur LWS..."

# Couleurs
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

print_status() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

# Créer un dossier temporaire pour le déploiement
DEPLOY_DIR="lws-deployment"
mkdir -p $DEPLOY_DIR

print_status "Création de la structure pour LWS..."

# Créer les dossiers
mkdir -p $DEPLOY_DIR/laravel
mkdir -p $DEPLOY_DIR/public_html

print_status "Installation des dépendances de production..."

# Installer les dépendances sans dev
composer install --optimize-autoloader --no-dev --no-interaction

# Compiler les assets
if [ -f "package.json" ]; then
    print_status "Compilation des assets..."
    npm install
    npm run build
    print_success "Assets compilés"
fi

print_status "Copie des fichiers de l'application..."

# Copier tous les fichiers SAUF public dans laravel/
rsync -av --progress \
    --exclude='node_modules' \
    --exclude='.git' \
    --exclude='.env' \
    --exclude='public' \
    --exclude='storage/logs/*' \
    --exclude='storage/framework/cache/*' \
    --exclude='storage/framework/sessions/*' \
    --exclude='storage/framework/views/*' \
    --exclude='tests' \
    --exclude='*.md' \
    --exclude='phpunit.xml' \
    --exclude='lws-deployment' \
    --exclude='deploy.sh' \
    . $DEPLOY_DIR/laravel/

print_status "Copie des fichiers publics..."

# Copier le contenu de public dans public_html/
cp -r public/* $DEPLOY_DIR/public_html/

print_status "Création du fichier index.php modifié pour LWS..."

# Créer le fichier index.php adapté pour LWS
cat > $DEPLOY_DIR/public_html/index.php << 'EOF'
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
EOF

print_status "Création du fichier .htaccess optimisé..."

# Créer le .htaccess
cat > $DEPLOY_DIR/public_html/.htaccess << 'EOF'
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
EOF

print_status "Création d'un .htaccess de protection pour le dossier laravel..."

# Protéger le dossier laravel
cat > $DEPLOY_DIR/laravel/.htaccess << 'EOF'
# Bloquer tout accès direct au dossier laravel
Order deny,allow
Deny from all
EOF

print_status "Création du fichier .env.example pour LWS..."

# Créer un fichier .env.example adapté
cat > $DEPLOY_DIR/laravel/.env.example << 'EOF'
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
DB_PASSWORD=votre_mot_de_passe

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
EOF

print_status "Création des archives de déploiement..."

# Créer les archives
cd $DEPLOY_DIR
zip -r ../laravel.zip laravel/ -q
zip -r ../public_html.zip public_html/ -q
cd ..

print_success "Préparation terminée !"

echo ""
echo "📦 ${GREEN}Fichiers prêts pour le déploiement${NC}"
echo ""
echo "Vous avez maintenant :"
echo "  📁 ${BLUE}$DEPLOY_DIR/laravel/${NC} - Dossier à uploader dans laravel/"
echo "  📁 ${BLUE}$DEPLOY_DIR/public_html/${NC} - Dossier à uploader dans public_html/"
echo "  📦 ${BLUE}laravel.zip${NC} - Archive du dossier Laravel"
echo "  📦 ${BLUE}public_html.zip${NC} - Archive du dossier public"
echo ""
echo "📋 ${YELLOW}Prochaines étapes :${NC}"
echo "  1. Connectez-vous à votre FTP LWS"
echo "  2. Uploadez le contenu de 'laravel/' dans ~/laravel/"
echo "  3. Uploadez le contenu de 'public_html/' dans ~/public_html/"
echo "  4. Créez le fichier .env dans ~/laravel/"
echo "  5. Suivez le guide DEPLOYMENT_LWS.md"
echo ""
echo "💡 ${BLUE}Astuce :${NC} Vous pouvez aussi uploader les fichiers .zip et les extraire via cPanel"
echo ""

