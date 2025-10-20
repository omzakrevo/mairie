# ⚡ Commandes Essentielles - Déploiement LWS

## 📋 Aide-mémoire rapide

### 🔧 Sur votre ordinateur (Avant l'upload)

#### Préparation automatique (RECOMMANDÉ)
```cmd
# Windows
prepare-lws-deployment.bat

# Linux/Mac
bash prepare-lws-deployment.sh
```

#### Préparation manuelle
```bash
# Installer les dépendances de production
composer install --optimize-autoloader --no-dev

# Compiler les assets
npm install
npm run build

# Générer une clé d'application (noter pour plus tard)
php artisan key:generate --show
```

---

### 🌐 Sur le serveur LWS (Via SSH)

#### Connexion SSH
```bash
ssh votre_utilisateur@votre-domaine.com
# Ou l'hôte SSH fourni par LWS
```

#### Première installation
```bash
# Aller dans le dossier Laravel
cd ~/laravel

# Générer la clé d'application
php artisan key:generate --force

# Créer le lien symbolique de stockage
php artisan storage:link

# Exécuter les migrations
php artisan migrate --force

# Peupler la base de données
php artisan db:seed --force

# Optimiser pour la production
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# Permissions
chmod -R 755 storage bootstrap/cache
```

#### Vider les caches (en cas de problème)
```bash
cd ~/laravel

php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

#### Re-optimiser après modification
```bash
cd ~/laravel

php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### Consulter les logs
```bash
# Logs Laravel (dernières lignes)
tail -f ~/laravel/storage/logs/laravel.log

# Logs Laravel (100 dernières lignes)
tail -n 100 ~/laravel/storage/logs/laravel.log
```

#### Mettre à jour le site
```bash
cd ~/laravel

# Si vous utilisez Git
git pull origin main

# Installer les nouvelles dépendances
composer install --optimize-autoloader --no-dev

# Exécuter les nouvelles migrations
php artisan migrate --force

# Re-optimiser
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

### 💾 Base de données

#### Via SSH (mysqldump)
```bash
# Sauvegarder la base de données
mysqldump -u votre_user -p votre_database > backup_$(date +%Y%m%d).sql

# Restaurer la base de données
mysql -u votre_user -p votre_database < backup_20241018.sql
```

#### Via cPanel (phpMyAdmin)
1. Connexion à cPanel → **phpMyAdmin**
2. Sélectionner votre base de données
3. **Exporter** → Format SQL → Télécharger
4. **Importer** → Choisir le fichier → Exécuter

---

### 📧 Configuration Email

#### Gmail (pour tests)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-email@gmail.com
MAIL_PASSWORD=mot_de_passe_application_google
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=votre-email@gmail.com
MAIL_FROM_NAME="Mairie d'ORODARA"
```

**Note :** Créez un "Mot de passe d'application" dans Google :
https://myaccount.google.com/apppasswords

#### Email LWS (serveur de votre domaine)
```env
MAIL_MAILER=smtp
MAIL_HOST=mail.votre-domaine.com
MAIL_PORT=587
MAIL_USERNAME=noreply@votre-domaine.com
MAIL_PASSWORD=mot_de_passe_du_compte_email
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@votre-domaine.com
MAIL_FROM_NAME="Mairie d'ORODARA"
```

#### Tester l'envoi d'email
```bash
cd ~/laravel

# Via artisan tinker
php artisan tinker

# Dans tinker, tapez :
Mail::raw('Test email', function($msg) { $msg->to('votre-email@test.com')->subject('Test'); });

# Si ça retourne "null", c'est bon ! Vérifiez votre boîte email.
```

---

### 🔐 Permissions

#### Permissions recommandées
```bash
cd ~/

# Dossiers Laravel
chmod -R 755 laravel
chmod -R 775 laravel/storage
chmod -R 775 laravel/bootstrap/cache

# Fichiers spécifiques
chmod 644 laravel/.env
chmod 644 public_html/.htaccess
chmod 644 public_html/index.php
```

#### En cas d'erreur de permission
```bash
# Solution d'urgence (si vous avez les droits)
cd ~/
chown -R $USER:$USER laravel
chmod -R 755 laravel
chmod -R 775 laravel/storage laravel/bootstrap/cache
```

---

### 🔍 Diagnostic et dépannage

#### Vérifier la configuration PHP
```bash
php -v                    # Version de PHP
php -m                    # Modules PHP installés
php artisan --version     # Version de Laravel
```

#### Vérifier la connexion à la base de données
```bash
cd ~/laravel

php artisan tinker

# Dans tinker :
DB::connection()->getPdo();

# Si ça ne génère pas d'erreur, la connexion est OK
```

#### Tester les routes
```bash
cd ~/laravel

# Lister toutes les routes
php artisan route:list

# Version compacte
php artisan route:list --compact
```

#### Vérifier les logs en temps réel
```bash
cd ~/laravel

# Logs Laravel en temps réel
tail -f storage/logs/laravel.log

# Filtrer les erreurs
tail -f storage/logs/laravel.log | grep ERROR
```

---

### 🚀 Optimisation des performances

#### Optimisation complète
```bash
cd ~/laravel

# Optimisation Laravel
php artisan optimize

# Cache de configuration
php artisan config:cache

# Cache des routes
php artisan route:cache

# Cache des vues
php artisan view:cache

# Optimiser Composer autoload
composer dump-autoload -o
```

#### Nettoyer tout et recommencer
```bash
cd ~/laravel

# Nettoyer tous les caches
php artisan optimize:clear

# Ou individuellement :
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

---

### 📁 Gestion des fichiers

#### Via FileZilla (FTP)
- **Télécharger** : Glisser depuis le panneau de droite (serveur) vers la gauche (local)
- **Uploader** : Glisser depuis la gauche (local) vers la droite (serveur)
- **Éditer** : Clic droit sur un fichier → Voir/Éditer

#### Via cPanel
- **Gestionnaire de fichiers** → Naviguer → Éditer/Télécharger

#### Via SSH (ligne de commande)
```bash
# Naviguer
cd ~/laravel
ls -la                    # Lister les fichiers
pwd                       # Afficher le chemin actuel

# Éditer un fichier
nano .env                 # Ctrl+X pour quitter, Y pour sauvegarder
vim .env                  # :wq pour sauvegarder et quitter

# Copier
cp fichier.txt copie.txt

# Déplacer/Renommer
mv ancien.txt nouveau.txt

# Supprimer (ATTENTION !)
rm fichier.txt
rm -rf dossier/          # Supprime le dossier et son contenu
```

---

### 🔄 Mise à jour du site

#### Méthode simple (upload FTP)
1. Modifiez les fichiers en local
2. Uploadez via FTP les fichiers modifiés
3. Videz les caches (voir ci-dessus)

#### Méthode Git (si configuré)
```bash
cd ~/laravel
git pull origin main
composer install --no-dev
php artisan migrate --force
php artisan optimize
```

---

### 🆘 Commandes d'urgence

#### Le site est cassé !
```bash
cd ~/laravel

# 1. Vider tous les caches
php artisan optimize:clear

# 2. Vérifier les permissions
chmod -R 755 storage bootstrap/cache

# 3. Régénérer les caches
php artisan optimize

# 4. Consulter les logs
tail -n 50 storage/logs/laravel.log
```

#### Réinitialiser la base de données (⚠️ DANGER)
```bash
cd ~/laravel

# Attention : supprime toutes les données !
php artisan migrate:fresh --force
php artisan db:seed --force
```

#### Mode maintenance
```bash
cd ~/laravel

# Activer le mode maintenance
php artisan down --message="Maintenance en cours" --retry=60

# Désactiver le mode maintenance
php artisan up
```

---

### 📊 Surveillance et monitoring

#### Espace disque
```bash
# Espace disque utilisé
df -h

# Taille d'un dossier
du -sh ~/laravel
du -sh ~/laravel/storage
```

#### Vérifier les processus
```bash
# Processus en cours
top

# Processus PHP
ps aux | grep php
```

---

## 🎓 Raccourcis utiles

### Alias à ajouter (optionnel)
Si vous avez accès à `.bashrc` ou `.bash_profile` :

```bash
# Ouvrir le fichier
nano ~/.bashrc

# Ajouter ces lignes à la fin :
alias artisan='php artisan'
alias l='cd ~/laravel'
alias p='cd ~/public_html'
alias logs='tail -f ~/laravel/storage/logs/laravel.log'
alias optimize='cd ~/laravel && php artisan optimize'
alias clear-cache='cd ~/laravel && php artisan optimize:clear'

# Recharger
source ~/.bashrc
```

Maintenant vous pouvez simplement taper :
- `l` pour aller dans laravel/
- `logs` pour voir les logs
- `optimize` pour optimiser
- `clear-cache` pour vider les caches

---

## 📝 Notes importantes

### ⚠️ À NE JAMAIS FAIRE :
- ❌ `php artisan migrate:fresh` en production (sauf si vous savez ce que vous faites)
- ❌ `rm -rf *` (supprime tout !)
- ❌ Modifier `.env` sans backup
- ❌ `chmod 777` (dangereuse faille de sécurité)
- ❌ Commit `.env` dans Git

### ✅ Bonnes pratiques :
- ✅ Toujours tester en local avant
- ✅ Faire des sauvegardes régulières
- ✅ Consulter les logs en cas d'erreur
- ✅ Utiliser Git pour versionner votre code
- ✅ Documenter vos changements

---

## 🔗 Liens rapides

- **cPanel LWS** : https://panel.lws.fr/
- **Documentation Laravel** : https://laravel.com/docs
- **Support LWS** : https://aide.lws.fr/
- **FileZilla** : https://filezilla-project.org/

---

**💡 Conseil :** Imprimez cette page et gardez-la à portée de main !

---

*Aide-mémoire créé pour le déploiement du site Mairie d'ORODARA sur LWS*

