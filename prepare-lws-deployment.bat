@echo off
REM Script de préparation pour déploiement LWS - Windows
REM Site Mairie d'ORODARA

echo ========================================
echo Preparation des fichiers pour LWS
echo Site Mairie d'ORODARA
echo ========================================
echo.

REM Créer le dossier de déploiement
echo [INFO] Creation du dossier de deploiement...
if exist lws-deployment rmdir /s /q lws-deployment
mkdir lws-deployment
mkdir lws-deployment\laravel
mkdir lws-deployment\public_html

echo [INFO] Installation des dependances de production...
call composer install --optimize-autoloader --no-dev --no-interaction

REM Compiler les assets si package.json existe
if exist package.json (
    echo [INFO] Compilation des assets...
    call npm install
    call npm run build
    echo [SUCCESS] Assets compiles
)

echo [INFO] Copie des fichiers de l'application...

REM Copier tous les fichiers SAUF public dans laravel/
xcopy /s /e /y /i /q app lws-deployment\laravel\app
xcopy /s /e /y /i /q bootstrap lws-deployment\laravel\bootstrap
xcopy /s /e /y /i /q config lws-deployment\laravel\config
xcopy /s /e /y /i /q database lws-deployment\laravel\database
xcopy /s /e /y /i /q resources lws-deployment\laravel\resources
xcopy /s /e /y /i /q routes lws-deployment\laravel\routes
xcopy /s /e /y /i /q storage lws-deployment\laravel\storage
xcopy /s /e /y /i /q vendor lws-deployment\laravel\vendor

REM Copier les fichiers à la racine
copy /y artisan lws-deployment\laravel\artisan
copy /y composer.json lws-deployment\laravel\composer.json
copy /y composer.lock lws-deployment\laravel\composer.lock
copy /y package.json lws-deployment\laravel\package.json

echo [INFO] Copie des fichiers publics...

REM Copier le contenu de public dans public_html/
xcopy /s /e /y /i /q public\* lws-deployment\public_html\

echo [INFO] Creation du fichier index.php modifie pour LWS...

REM Créer le fichier index.php adapté pour LWS
(
echo ^<?php
echo.
echo use Illuminate\Http\Request;
echo.
echo define^('LARAVEL_START', microtime^(true^)^);
echo.
echo // Détermine si l'application est en maintenance
echo if ^(file_exists^($maintenance = __DIR__.'/../laravel/storage/framework/maintenance.php'^)^) {
echo     require $maintenance;
echo }
echo.
echo // Autoloader Composer
echo require __DIR__.'/../laravel/vendor/autoload.php';
echo.
echo // Bootstrap Laravel
echo $app = require_once __DIR__.'/../laravel/bootstrap/app.php';
echo.
echo $kernel = $app-^>make^(Illuminate\Contracts\Http\Kernel::class^);
echo.
echo $response = $kernel-^>handle^(
echo     $request = Request::capture^(^)
echo ^)-^>send^(^);
echo.
echo $kernel-^>terminate^($request, $response^);
) > lws-deployment\public_html\index.php

echo [INFO] Creation du fichier .htaccess optimise...

REM Créer le .htaccess
(
echo ^<IfModule mod_rewrite.c^>
echo     ^<IfModule mod_negotiation.c^>
echo         Options -MultiViews -Indexes
echo     ^</IfModule^>
echo.
echo     RewriteEngine On
echo.
echo     # Forcer HTTPS
echo     RewriteCond %%{HTTPS} off
echo     RewriteRule ^^(.*)$ https://%%{HTTP_HOST}%%{REQUEST_URI} [L,R=301]
echo.
echo     # Gerer les dossiers de demandes d'autorisation
echo     RewriteCond %%{REQUEST_URI} !^^/\.well-known/
echo     RewriteCond %%{REQUEST_FILENAME} !-d
echo     RewriteCond %%{REQUEST_FILENAME} !-f
echo     RewriteRule ^^ index.php [L]
echo ^</IfModule^>
echo.
echo # Proteger les fichiers sensibles
echo ^<FilesMatch "^^\.'^>
echo     Order allow,deny
echo     Deny from all
echo ^</FilesMatch^>
echo.
echo # Desactiver le listage des repertoires
echo Options -Indexes
) > lws-deployment\public_html\.htaccess

echo [INFO] Creation d'un .htaccess de protection pour le dossier laravel...

REM Protéger le dossier laravel
(
echo # Bloquer tout acces direct au dossier laravel
echo Order deny,allow
echo Deny from all
) > lws-deployment\laravel\.htaccess

echo [INFO] Creation du fichier .env.example pour LWS...

REM Créer un fichier .env.example adapté
(
echo APP_NAME="Mairie d'ORODARA"
echo APP_ENV=production
echo APP_KEY=
echo APP_DEBUG=false
echo APP_URL=https://votre-domaine.com
echo.
echo LOG_CHANNEL=stack
echo LOG_DEPRECATIONS_CHANNEL=null
echo LOG_LEVEL=error
echo.
echo DB_CONNECTION=mysql
echo DB_HOST=localhost
echo DB_PORT=3306
echo DB_DATABASE=votre_prefix_mairie_orodara
echo DB_USERNAME=votre_prefix_mairie_user
echo DB_PASSWORD=votre_mot_de_passe
echo.
echo BROADCAST_DRIVER=log
echo CACHE_DRIVER=file
echo FILESYSTEM_DISK=local
echo QUEUE_CONNECTION=sync
echo SESSION_DRIVER=file
echo SESSION_LIFETIME=120
echo.
echo MAIL_MAILER=smtp
echo MAIL_HOST=mail.votre-domaine.com
echo MAIL_PORT=587
echo MAIL_USERNAME=noreply@votre-domaine.com
echo MAIL_PASSWORD=votre_mot_de_passe_email
echo MAIL_ENCRYPTION=tls
echo MAIL_FROM_ADDRESS=noreply@votre-domaine.com
echo MAIL_FROM_NAME="Mairie d'ORODARA"
) > lws-deployment\laravel\.env.example

echo.
echo ========================================
echo [SUCCESS] Preparation terminee !
echo ========================================
echo.
echo Vous avez maintenant :
echo   - lws-deployment\laravel\ - A uploader dans laravel/
echo   - lws-deployment\public_html\ - A uploader dans public_html/
echo.
echo Prochaines etapes :
echo   1. Connectez-vous a votre FTP LWS avec FileZilla
echo   2. Uploadez le contenu de 'laravel\' dans ~/laravel/
echo   3. Uploadez le contenu de 'public_html\' dans ~/public_html/
echo   4. Creez le fichier .env dans ~/laravel/
echo   5. Suivez le guide DEPLOYMENT_LWS.md
echo.
echo Pour plus d'informations, consultez :
echo   - DEPLOYMENT_LWS.md (guide complet)
echo   - DEPLOIEMENT_LWS_CHECKLIST.md (checklist)
echo.
pause

