# 🚀 Guide de Déploiement - Site Mairie d'ORODARA

## 📋 Prérequis

### Serveur VPS/Cloud
- **RAM** : Minimum 2GB (recommandé 4GB)
- **Stockage** : 20GB minimum
- **OS** : Ubuntu 20.04/22.04 LTS (recommandé)
- **CPU** : 2 vCPU minimum

### Services requis
- **Web Server** : Nginx ou Apache
- **Base de données** : MySQL 8.0+
- **PHP** : 8.1+ avec extensions
- **SSL** : Certificat Let's Encrypt

## 🔧 Installation sur le serveur

### 1. Mise à jour du système
```bash
sudo apt update && sudo apt upgrade -y
```

### 2. Installation des dépendances
```bash
# PHP 8.1+ et extensions
sudo apt install -y php8.1-fpm php8.1-mysql php8.1-xml php8.1-gd php8.1-curl php8.1-zip php8.1-mbstring php8.1-intl php8.1-bcmath

# Nginx
sudo apt install -y nginx

# MySQL
sudo apt install -y mysql-server

# Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Node.js (pour Vite)
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt install -y nodejs
```

### 3. Configuration MySQL
```bash
sudo mysql_secure_installation
```

Créer la base de données :
```sql
CREATE DATABASE mairie_orodara;
CREATE USER 'mairie_user'@'localhost' IDENTIFIED BY 'votre_mot_de_passe_fort';
GRANT ALL PRIVILEGES ON mairie_orodara.* TO 'mairie_user'@'localhost';
FLUSH PRIVILEGES;
```

## 📁 Déploiement du code

### 1. Cloner le projet
```bash
cd /var/www
sudo git clone https://github.com/votre-repo/mairie-orodara.git
sudo chown -R www-data:www-data mairie-orodara
cd mairie-orodara
```

### 2. Installation des dépendances
```bash
# Dépendances PHP
composer install --optimize-autoloader --no-dev

# Dépendances Node.js
npm install
npm run build
```

### 3. Configuration environnement
```bash
cp .env.example .env
nano .env
```

Configuration `.env` pour production :
```env
APP_NAME="Mairie d'ORODARA"
APP_ENV=production
APP_KEY=base64:VOTRE_CLE_APP
APP_DEBUG=false
APP_URL=https://votre-domaine.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mairie_orodara
DB_USERNAME=mairie_user
DB_PASSWORD=votre_mot_de_passe_fort

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-email@gmail.com
MAIL_PASSWORD=votre_mot_de_passe_app
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@orodara.bf
MAIL_FROM_NAME="Mairie d'ORODARA"
```

### 4. Génération de la clé d'application
```bash
php artisan key:generate
```

### 5. Migration et données de test
```bash
php artisan migrate --force
php artisan db:seed --force
```

### 6. Optimisation pour la production
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

## 🌐 Configuration Nginx

### 1. Fichier de configuration
```bash
sudo nano /etc/nginx/sites-available/mairie-orodara
```

Contenu :
```nginx
server {
    listen 80;
    server_name votre-domaine.com www.votre-domaine.com;
    root /var/www/mairie-orodara/public;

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

### 2. Activer le site
```bash
sudo ln -s /etc/nginx/sites-available/mairie-orodara /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

## 🔒 Configuration SSL (Let's Encrypt)

### 1. Installation Certbot
```bash
sudo apt install -y certbot python3-certbot-nginx
```

### 2. Obtenir le certificat SSL
```bash
sudo certbot --nginx -d votre-domaine.com -d www.votre-domaine.com
```

## 📧 Configuration Email

### Option 1: Gmail SMTP
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-email@gmail.com
MAIL_PASSWORD=votre_mot_de_passe_app
MAIL_ENCRYPTION=tls
```

### Option 2: Service email professionnel
- **SendGrid** : Service email professionnel
- **Mailgun** : Alternative robuste
- **Amazon SES** : Solution AWS

## 🔧 Configuration finale

### 1. Permissions
```bash
sudo chown -R www-data:www-data /var/www/mairie-orodara
sudo chmod -R 755 /var/www/mairie-orodara
sudo chmod -R 775 /var/www/mairie-orodara/storage
sudo chmod -R 775 /var/www/mairie-orodara/bootstrap/cache
```

### 2. Cron pour les tâches planifiées
```bash
sudo crontab -e
```

Ajouter :
```bash
* * * * * cd /var/www/mairie-orodara && php artisan schedule:run >> /dev/null 2>&1
```

### 3. Redémarrage des services
```bash
sudo systemctl restart nginx
sudo systemctl restart php8.1-fpm
sudo systemctl restart mysql
```

## 🚀 Déploiement automatisé

### Script de déploiement
```bash
#!/bin/bash
# deploy.sh

echo "🚀 Déploiement du site Mairie d'ORODARA..."

# Mise à jour du code
git pull origin main

# Installation des dépendances
composer install --optimize-autoloader --no-dev
npm install && npm run build

# Optimisation
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# Redémarrage
sudo systemctl reload nginx

echo "✅ Déploiement terminé !"
```

## 📊 Monitoring et maintenance

### 1. Logs
```bash
# Logs Nginx
sudo tail -f /var/log/nginx/access.log
sudo tail -f /var/log/nginx/error.log

# Logs Laravel
tail -f /var/www/mairie-orodara/storage/logs/laravel.log
```

### 2. Sauvegarde base de données
```bash
#!/bin/bash
# backup.sh
mysqldump -u mairie_user -p mairie_orodara > backup_$(date +%Y%m%d_%H%M%S).sql
```

### 3. Mise à jour automatique
```bash
# Mise à jour système
sudo apt update && sudo apt upgrade -y

# Mise à jour dépendances
composer update
npm update
```

## 🌍 Domaines recommandés

### Options de domaine
- **orodara.bf** (domaine national)
- **mairie-orodara.bf**
- **orodara-mairie.com**
- **commune-orodara.bf**

### Hébergement recommandé
- **OVH** : Serveurs VPS en France
- **DigitalOcean** : Droplets performants
- **AWS** : Solution cloud complète
- **Hetzner** : Rapport qualité/prix excellent

## 🔐 Sécurité

### 1. Firewall
```bash
sudo ufw enable
sudo ufw allow 22
sudo ufw allow 80
sudo ufw allow 443
```

### 2. Fail2ban
```bash
sudo apt install -y fail2ban
sudo systemctl enable fail2ban
```

### 3. Sauvegarde automatique
```bash
# Script de sauvegarde quotidienne
0 2 * * * /path/to/backup.sh
```

## 📱 Test final

### Checklist de déploiement
- [ ] Site accessible via HTTPS
- [ ] Formulaire de contact fonctionnel
- [ ] Envoi d'emails opérationnel
- [ ] Base de données connectée
- [ ] Images et fichiers statiques
- [ ] Performance optimisée
- [ ] SSL valide
- [ ] Mobile responsive

## 🆘 Support

En cas de problème :
1. Vérifier les logs : `tail -f storage/logs/laravel.log`
2. Tester la configuration : `php artisan config:clear`
3. Redémarrer les services : `sudo systemctl restart nginx php8.1-fpm`
4. Vérifier les permissions : `sudo chown -R www-data:www-data /var/www/mairie-orodara`

---

**🎉 Félicitations ! Votre site Mairie d'ORODARA est maintenant en ligne !**
