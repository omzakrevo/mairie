# ✅ Checklist de Déploiement LWS - Mairie d'ORODARA

## 📝 Liste de vérification étape par étape

### ✅ AVANT LE DÉPLOIEMENT (Sur votre ordinateur)

- [ ] **PHP 8.1+ installé** sur votre machine
- [ ] **Composer installé** sur votre machine
- [ ] **Node.js et npm installés** sur votre machine
- [ ] **Projet fonctionne en local** sans erreur
- [ ] **Client FTP installé** (FileZilla recommandé)

### ✅ PRÉPARATION DES FICHIERS

```bash
# Exécutez ce script sur votre ordinateur
bash prepare-lws-deployment.sh
```

Ou manuellement :

- [ ] `composer install --no-dev --optimize-autoloader`
- [ ] `npm install && npm run build`
- [ ] Créer les archives ou dossiers pour upload

### ✅ CONFIGURATION LWS (Dans cPanel)

#### 1️⃣ Configuration PHP
- [ ] Connexion à cPanel : `https://panel.lws.fr/`
- [ ] Aller dans **"Sélectionner une version de PHP"**
- [ ] Sélectionner **PHP 8.1 ou 8.2**
- [ ] Activer les extensions :
  - [ ] mbstring
  - [ ] openssl
  - [ ] pdo
  - [ ] pdo_mysql
  - [ ] tokenizer
  - [ ] xml
  - [ ] ctype
  - [ ] json
  - [ ] bcmath
  - [ ] curl
  - [ ] fileinfo
  - [ ] zip

#### 2️⃣ Base de données MySQL
- [ ] Aller dans **"Bases de données MySQL"**
- [ ] Créer une base : `mairie_orodara`
- [ ] Noter le nom complet : `_________________`
- [ ] Créer un utilisateur : `mairie_user`
- [ ] Noter le nom complet : `_________________`
- [ ] Générer un mot de passe fort : `_________________`
- [ ] Associer l'utilisateur à la base avec TOUS LES PRIVILÈGES

#### 3️⃣ Compte Email
- [ ] Aller dans **"Comptes de messagerie"**
- [ ] Créer : `noreply@votre-domaine.com`
- [ ] Mot de passe : `_________________`
- [ ] Noter les paramètres SMTP

### ✅ UPLOAD DES FICHIERS

#### Via FTP (Recommandé)

**Informations de connexion :**
- Hôte FTP : `_________________`
- Utilisateur : `_________________`
- Mot de passe : `_________________`
- Port : `21` (FTP) ou `22` (SFTP)

**Upload :**
- [ ] Se connecter via FileZilla
- [ ] Créer le dossier `laravel` à la racine
- [ ] Uploader `lws-deployment/laravel/*` vers `/laravel/`
- [ ] Uploader `lws-deployment/public_html/*` vers `/public_html/`

**Temps estimé :** 15-30 minutes selon votre connexion

#### Via cPanel (Alternative)
- [ ] Uploader `laravel.zip` 
- [ ] Uploader `public_html.zip`
- [ ] Extraire dans les bons dossiers

### ✅ CONFIGURATION DU FICHIER .ENV

- [ ] Dans cPanel, aller dans **Gestionnaire de fichiers**
- [ ] Naviguer vers `/laravel/`
- [ ] Copier `.env.example` → `.env`
- [ ] Éditer le fichier `.env` :

```env
APP_NAME="Mairie d'ORODARA"
APP_ENV=production
APP_KEY=                                    ← À GÉNÉRER
APP_DEBUG=false
APP_URL=https://votre-domaine.com          ← VOTRE DOMAINE

DB_CONNECTION=mysql
DB_HOST=localhost
DB_DATABASE=________________                ← NOM COMPLET BASE
DB_USERNAME=________________                ← NOM COMPLET USER
DB_PASSWORD=________________                ← MOT DE PASSE BASE

MAIL_MAILER=smtp
MAIL_HOST=mail.votre-domaine.com
MAIL_PORT=587
MAIL_USERNAME=noreply@votre-domaine.com
MAIL_PASSWORD=________________              ← MOT DE PASSE EMAIL
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@votre-domaine.com
MAIL_FROM_NAME="Mairie d'ORODARA"
```

### ✅ INSTALLATION VIA SSH (Si disponible)

**Connexion SSH :**
```bash
ssh votre_utilisateur@votre-domaine.com
```

**Commandes à exécuter :**

- [ ] Naviguer vers Laravel :
```bash
cd ~/laravel
```

- [ ] Générer la clé d'application :
```bash
php artisan key:generate --force
```

- [ ] Créer le lien symbolique de stockage :
```bash
php artisan storage:link
```

- [ ] Exécuter les migrations :
```bash
php artisan migrate --force
```

- [ ] Peupler la base de données :
```bash
php artisan db:seed --force
```

- [ ] Optimiser pour la production :
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

- [ ] Vérifier les permissions :
```bash
chmod -R 755 storage bootstrap/cache
```

### ✅ INSTALLATION SANS SSH (Alternative)

Si vous n'avez pas accès SSH :

- [ ] **Option 1 :** Utiliser le terminal de cPanel (si disponible)
- [ ] **Option 2 :** Générer `APP_KEY` en local et le copier dans `.env`
  ```bash
  # Sur votre ordinateur
  php artisan key:generate --show
  # Copier la clé générée dans .env sur le serveur
  ```

- [ ] **Migrations :** Utiliser phpMyAdmin pour importer les migrations :
  - [ ] Exporter la base locale via phpMyAdmin
  - [ ] Importer dans la base LWS via phpMyAdmin

### ✅ CONFIGURATION SSL

- [ ] Dans cPanel, aller dans **"SSL/TLS Status"**
- [ ] Sélectionner votre domaine
- [ ] Cliquer sur **"Installer le certificat SSL"**
- [ ] Attendre l'installation (2-5 minutes)
- [ ] Vérifier que le cadenas vert apparaît

### ✅ VÉRIFICATIONS FINALES

#### Tests de base
- [ ] ✅ Site accessible : `https://votre-domaine.com`
- [ ] ✅ HTTPS fonctionne (cadenas vert)
- [ ] ✅ Page d'accueil se charge
- [ ] ✅ Images s'affichent correctement
- [ ] ✅ CSS appliqué correctement
- [ ] ✅ Navigation fonctionne

#### Tests des fonctionnalités
- [ ] ✅ **Articles** : `https://votre-domaine.com/actualites`
- [ ] ✅ **Offres d'emploi** : `https://votre-domaine.com/offres-emploi`
- [ ] ✅ **Contact** : Formulaire s'envoie
- [ ] ✅ **Email** : Réception des emails de test
- [ ] ✅ **Acte de naissance** : Formulaire fonctionne
- [ ] ✅ **Admin** : Connexion fonctionne (`/admin`)

#### Tests de performance
- [ ] ✅ Temps de chargement < 3 secondes
- [ ] ✅ Mobile responsive (tester sur téléphone)
- [ ] ✅ Formulaires fonctionnent sur mobile

### ✅ OPTIMISATIONS POST-DÉPLOIEMENT

- [ ] Configurer Google Analytics (optionnel)
- [ ] Ajouter le site à Google Search Console
- [ ] Tester la vitesse : https://pagespeed.web.dev/
- [ ] Vérifier le SSL : https://www.ssllabs.com/ssltest/
- [ ] Configurer les sauvegardes automatiques

### ✅ MAINTENANCE ET SUIVI

#### Sauvegarde hebdomadaire
- [ ] Sauvegarder la base de données (phpMyAdmin → Exporter)
- [ ] Télécharger les fichiers uploadés (`storage/app/public`)

#### Vérifications mensuelles
- [ ] Vérifier les logs d'erreurs : `laravel/storage/logs/laravel.log`
- [ ] Tester les formulaires
- [ ] Vérifier la réception des emails
- [ ] Mettre à jour le contenu si nécessaire

---

## 🆘 EN CAS DE PROBLÈME

### Erreur 500 - Erreur serveur interne
1. ✅ Vérifier `.env` (toutes les valeurs sont correctes ?)
2. ✅ Vérifier les permissions : `chmod -R 755 storage bootstrap/cache`
3. ✅ Consulter les logs : `laravel/storage/logs/laravel.log`
4. ✅ Vider les caches (si SSH disponible)

### Page blanche
1. ✅ Vérifier `public_html/index.php` (chemin correct ?)
2. ✅ Vérifier `APP_KEY` dans `.env` (généré ?)
3. ✅ Vérifier la version PHP (8.1+ ?)

### CSS/JS ne se chargent pas
1. ✅ Vérifier `APP_URL` dans `.env`
2. ✅ Vérifier que `public_html/build/` existe
3. ✅ Vider le cache du navigateur (Ctrl+F5)
4. ✅ Vérifier les chemins dans `public_html/index.php`

### Emails ne partent pas
1. ✅ Tester avec Gmail :
   ```env
   MAIL_HOST=smtp.gmail.com
   MAIL_PORT=587
   MAIL_USERNAME=votre-email@gmail.com
   MAIL_PASSWORD=mot_de_passe_application
   ```
2. ✅ Vérifier les logs Laravel
3. ✅ Contacter le support LWS

### Base de données ne se connecte pas
1. ✅ Vérifier le nom complet de la base (avec préfixe)
2. ✅ Vérifier le nom d'utilisateur (avec préfixe)
3. ✅ Vérifier le mot de passe
4. ✅ Tester avec phpMyAdmin
5. ✅ Vérifier que l'utilisateur a TOUS les privilèges

---

## 📞 CONTACTS SUPPORT

### Support LWS
- ☎️ **Téléphone** : +33 (0)1 77 62 30 03
- 📧 **Email** : support@lws.fr
- 💬 **Chat** : Dans l'espace client
- 📚 **Aide** : https://aide.lws.fr/

### Informations à avoir sous la main
- Nom de domaine : `_________________`
- Nom d'utilisateur LWS : `_________________`
- Offre LWS : `_________________`
- Version PHP : `8.1` ou `8.2`

---

## ✅ DÉPLOIEMENT RÉUSSI !

Une fois toutes les cases cochées, votre site **Mairie d'ORODARA** est officiellement en ligne ! 🎉

**N'oubliez pas de :**
- ✅ Annoncer le lancement sur les réseaux sociaux
- ✅ Former le personnel à l'utilisation de l'espace admin
- ✅ Mettre à jour régulièrement le contenu
- ✅ Répondre aux demandes des citoyens via le formulaire

**Bonne continuation ! 🚀**

