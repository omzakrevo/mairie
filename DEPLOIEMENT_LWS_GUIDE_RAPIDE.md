# 🚀 Guide Rapide - Déployer sur LWS

## 📖 Résumé en 5 minutes

Vous voulez déployer votre site **Mairie d'ORODARA** sur votre hébergement LWS ? Voici les étapes essentielles.

---

## 🎯 Méthode Rapide (Recommandée)

### Étape 1 : Préparer les fichiers (5 min)

Sur votre ordinateur Windows, ouvrez PowerShell ou l'invite de commandes dans le dossier du projet et exécutez :

```cmd
prepare-lws-deployment.bat
```

Ce script va :
- ✅ Installer les dépendances de production
- ✅ Compiler les assets (CSS/JS)
- ✅ Créer la structure de dossiers pour LWS
- ✅ Générer les fichiers de configuration nécessaires

**Résultat :** Un dossier `lws-deployment` avec tout ce qu'il faut.

---

### Étape 2 : Configurer LWS (10 min)

#### A. Connexion à cPanel
1. Allez sur https://panel.lws.fr/
2. Connectez-vous avec vos identifiants LWS
3. Cliquez sur **"Gérer"** pour votre hébergement

#### B. Configurer PHP 8.1+
1. Dans cPanel, cherchez **"Sélectionner une version de PHP"**
2. Choisissez **PHP 8.1** ou **8.2**
3. Activez ces extensions (cochez les cases) :
   - mbstring
   - openssl
   - pdo, pdo_mysql
   - tokenizer, xml, ctype, json
   - bcmath, curl, fileinfo, zip
4. Cliquez sur **"Enregistrer"**

#### C. Créer la base de données
1. Dans cPanel, allez dans **"Bases de données MySQL"**
2. **Créer une base de données :**
   - Nom : `mairie_orodara`
   - LWS ajoutera automatiquement un préfixe (ex: `votrecompte_mairie_orodara`)
   - **Notez le nom complet !** 📝
3. **Créer un utilisateur :**
   - Nom : `mairie_user`
   - Mot de passe : **GÉNÉREZ UN MOT DE PASSE FORT** et notez-le ! 📝
4. **Associer l'utilisateur à la base :**
   - Sélectionnez l'utilisateur et la base
   - Cochez **"Tous les privilèges"**
   - Cliquez sur **"Ajouter"**

---

### Étape 3 : Uploader les fichiers (15-30 min)

#### Option A : Via FileZilla (Recommandé)

1. **Téléchargez FileZilla** : https://filezilla-project.org/
2. **Connectez-vous :**
   - Hôte : `ftp.votre-domaine.com` (ou l'adresse FTP de LWS)
   - Nom d'utilisateur : votre identifiant LWS
   - Mot de passe : votre mot de passe LWS
   - Port : 21

3. **Structure à créer sur le serveur :**
   ```
   /home/votrecompte/
   ├── laravel/          ← Créez ce dossier
   └── public_html/      ← Existe déjà
   ```

4. **Uploader les fichiers :**
   - Glissez-déposez tout le contenu de `lws-deployment/laravel/` vers `/laravel/`
   - Glissez-déposez tout le contenu de `lws-deployment/public_html/` vers `/public_html/`

#### Option B : Via cPanel

1. Dans cPanel, ouvrez **"Gestionnaire de fichiers"**
2. Créez un dossier `laravel` à la racine
3. Uploadez les fichiers dans les bons dossiers

---

### Étape 4 : Configurer .env (5 min)

1. Dans cPanel → **Gestionnaire de fichiers**
2. Naviguez vers `/laravel/`
3. Copiez le fichier `.env.example` et renommez-le en `.env`
4. Éditez `.env` et remplacez ces valeurs :

```env
APP_URL=https://votre-domaine-reel.com

DB_DATABASE=votreprefix_mairie_orodara    ← Nom complet de la base
DB_USERNAME=votreprefix_mairie_user        ← Nom complet de l'utilisateur
DB_PASSWORD=votre_mot_de_passe_mysql       ← Mot de passe de la base

MAIL_HOST=mail.votre-domaine-reel.com
MAIL_USERNAME=noreply@votre-domaine-reel.com
MAIL_PASSWORD=mot_de_passe_de_votre_email
```

**Important :** Laissez `APP_KEY=` vide pour l'instant, on va le générer à l'étape suivante.

---

### Étape 5 : Installation finale (5 min)

#### Si vous avez SSH (recommandé) :

Connectez-vous en SSH et exécutez :

```bash
cd ~/laravel
php artisan key:generate --force
php artisan storage:link
php artisan migrate --force
php artisan db:seed --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
chmod -R 755 storage bootstrap/cache
```

#### Si vous N'AVEZ PAS SSH :

1. **Générer APP_KEY** sur votre ordinateur :
   ```bash
   php artisan key:generate --show
   ```
   Copiez la clé générée et collez-la dans `.env` sur le serveur.

2. **Importer la base de données** :
   - Sur votre ordinateur : Exportez votre base de données via phpMyAdmin
   - Sur LWS : Dans cPanel → phpMyAdmin → Importez le fichier SQL

---

### Étape 6 : Activer SSL (2 min)

1. Dans cPanel, allez dans **"SSL/TLS Status"** ou **"Let's Encrypt SSL"**
2. Sélectionnez votre domaine
3. Cliquez sur **"Activer SSL"** ou **"Installer"**
4. Attendez 2-5 minutes

---

### Étape 7 : Tester ! (2 min)

Visitez votre site : **https://votre-domaine.com**

**Checklist rapide :**
- ✅ Le site s'affiche
- ✅ HTTPS actif (cadenas vert)
- ✅ Images visibles
- ✅ CSS appliqué
- ✅ Navigation fonctionne

**Test admin :**
- URL : https://votre-domaine.com/admin
- Email : `admin@orodara.bf`
- Mot de passe : `Admin123!`

⚠️ **IMPORTANT** : Changez le mot de passe admin immédiatement après la première connexion !

---

## 🎉 Félicitations !

Votre site est en ligne ! 🚀

---

## ⚠️ Problèmes courants

### Erreur 500
**Causes fréquentes :**
- `.env` mal configuré (vérifiez le nom de la base)
- `APP_KEY` manquant (générez-le)
- Permissions incorrectes

**Solutions :**
1. Vérifiez chaque ligne de `.env`
2. Consultez les logs : `laravel/storage/logs/laravel.log`

### Page blanche
**Solution :** Vérifiez que `public_html/index.php` pointe bien vers `../laravel/`

### CSS/JS ne s'affichent pas
**Solutions :**
1. Vérifiez `APP_URL` dans `.env`
2. Videz le cache de votre navigateur (Ctrl+F5)
3. Vérifiez que `public_html/build/` existe

### Emails ne partent pas
**Solution rapide avec Gmail :**
```env
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-email@gmail.com
MAIL_PASSWORD=mot_de_passe_application
MAIL_ENCRYPTION=tls
```

---

## 📚 Documentation complète

Pour plus de détails, consultez :

1. **DEPLOYMENT_LWS.md** - Guide complet avec toutes les explications
2. **DEPLOIEMENT_LWS_CHECKLIST.md** - Checklist détaillée étape par étape
3. **Support LWS** :
   - ☎️ Téléphone : +33 (0)1 77 62 30 03
   - 📧 Email : support@lws.fr
   - 💬 Chat : Dans l'espace client
   - 📚 Aide : https://aide.lws.fr/

---

## 🔐 Informations importantes à noter

**Base de données MySQL :**
- Nom de la base : `_______________________`
- Utilisateur : `_______________________`
- Mot de passe : `_______________________`

**Email :**
- Compte : `_______________________`
- Mot de passe : `_______________________`

**Admin du site :**
- URL : `https://votre-domaine.com/admin`
- Email : `admin@orodara.bf`
- Mot de passe : `_______________________` (à changer !)

---

## 📞 Besoin d'aide ?

Si vous êtes bloqué à une étape, consultez la checklist détaillée ou contactez le support LWS.

**Bonne mise en ligne ! 🎊**

