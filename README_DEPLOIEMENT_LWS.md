# 📘 Déploiement sur LWS - Mairie d'ORODARA

## 🎯 Par où commencer ?

Vous voulez déployer votre site **Mairie d'ORODARA** sur votre hébergement LWS. Ce dossier contient tout ce dont vous avez besoin !

---

## 📁 Fichiers de déploiement disponibles

### 🚀 Pour démarrer rapidement (RECOMMANDÉ)

**→ Lisez ceci en premier :**

📄 **[DEPLOIEMENT_LWS_GUIDE_RAPIDE.md](DEPLOIEMENT_LWS_GUIDE_RAPIDE.md)**
- ⏱️ Temps de lecture : 5 minutes
- 🎯 Ce qu'il contient : Les étapes essentielles en format simple
- 👥 Pour qui : Débutants, ou si vous voulez aller vite
- ✅ Commence par : Exécuter `prepare-lws-deployment.bat`

### 📋 Pour une approche méthodique

📄 **[DEPLOIEMENT_LWS_CHECKLIST.md](DEPLOIEMENT_LWS_CHECKLIST.md)**
- ⏱️ Temps de lecture : 10 minutes
- 🎯 Ce qu'il contient : Checklist complète avec cases à cocher
- 👥 Pour qui : Ceux qui aiment suivre une liste précise
- ✅ Format : Liste de tâches à cocher une par une

### 📖 Pour tous les détails

📄 **[DEPLOYMENT_LWS.md](DEPLOYMENT_LWS.md)**
- ⏱️ Temps de lecture : 20-30 minutes
- 🎯 Ce qu'il contient : Guide complet avec toutes les explications
- 👥 Pour qui : Si vous voulez comprendre chaque étape en profondeur
- ✅ Inclut : Résolution de problèmes, optimisations, sécurité

### 🔧 Scripts automatisés

**Pour Windows :**
📄 **prepare-lws-deployment.bat**
- Double-cliquez pour l'exécuter
- Prépare automatiquement tous vos fichiers pour LWS

**Pour Linux/Mac :**
📄 **prepare-lws-deployment.sh**
- Exécutez : `bash prepare-lws-deployment.sh`
- Même fonction que le fichier .bat

---

## ⚡ Démarrage Ultra-Rapide (3 étapes)

### 1️⃣ Préparez vos fichiers
```cmd
prepare-lws-deployment.bat
```
*Double-cliquez ou exécutez dans l'invite de commandes*

### 2️⃣ Configurez LWS
1. Connectez-vous à https://panel.lws.fr/
2. Configurez PHP 8.1+
3. Créez la base de données MySQL
4. Activez le SSL

### 3️⃣ Uploadez et testez
1. Uploadez les fichiers via FTP (FileZilla)
2. Configurez le fichier `.env`
3. Visitez votre site !

**→ Détails complets dans [DEPLOIEMENT_LWS_GUIDE_RAPIDE.md](DEPLOIEMENT_LWS_GUIDE_RAPIDE.md)**

---

## 📊 Vue d'ensemble du processus

```
┌─────────────────────────────────────────────────────────────┐
│                    DÉPLOIEMENT SUR LWS                       │
└─────────────────────────────────────────────────────────────┘
         │
         ▼
┌─────────────────────────────────────────────────────────────┐
│  1. PRÉPARATION EN LOCAL (5-10 min)                         │
│     • Exécuter prepare-lws-deployment.bat                    │
│     • Résultat : Dossier lws-deployment/ prêt               │
└─────────────────────────────────────────────────────────────┘
         │
         ▼
┌─────────────────────────────────────────────────────────────┐
│  2. CONFIGURATION LWS (10-15 min)                           │
│     • Connexion cPanel                                       │
│     • PHP 8.1+ + extensions                                  │
│     • Base de données MySQL                                  │
│     • Compte email                                           │
└─────────────────────────────────────────────────────────────┘
         │
         ▼
┌─────────────────────────────────────────────────────────────┐
│  3. UPLOAD FICHIERS (15-30 min)                             │
│     • Via FTP : laravel/ et public_html/                    │
│     • Via cPanel : alternative possible                      │
└─────────────────────────────────────────────────────────────┘
         │
         ▼
┌─────────────────────────────────────────────────────────────┐
│  4. CONFIGURATION .ENV (5 min)                              │
│     • Copier .env.example → .env                            │
│     • Renseigner DB, MAIL, APP_URL                          │
└─────────────────────────────────────────────────────────────┘
         │
         ▼
┌─────────────────────────────────────────────────────────────┐
│  5. INSTALLATION (5-10 min)                                 │
│     • Via SSH : artisan commands                            │
│     • Sans SSH : alternatives disponibles                    │
└─────────────────────────────────────────────────────────────┘
         │
         ▼
┌─────────────────────────────────────────────────────────────┐
│  6. SSL & TESTS (5 min)                                     │
│     • Activer Let's Encrypt                                  │
│     • Tester toutes les fonctionnalités                      │
└─────────────────────────────────────────────────────────────┘
         │
         ▼
┌─────────────────────────────────────────────────────────────┐
│                    ✅ SITE EN LIGNE !                        │
└─────────────────────────────────────────────────────────────┘
```

**Temps total estimé : 45-60 minutes**

---

## 🆘 En cas de problème

### Problème pendant la préparation ?
→ Vérifiez que vous avez installé :
- PHP 8.1+ : `php -v`
- Composer : `composer --version`
- Node.js : `node -v`

### Problème sur LWS ?
→ Consultez la section "Problèmes courants" dans chaque guide

### Erreurs après déploiement ?
→ Vérifiez :
1. Le fichier `.env` (configuration correcte ?)
2. Les logs : `laravel/storage/logs/laravel.log`
3. Les permissions des dossiers

### Besoin d'aide humaine ?
**Support LWS :**
- ☎️ +33 (0)1 77 62 30 03
- 📧 support@lws.fr
- 💬 Chat dans l'espace client
- 📚 https://aide.lws.fr/

---

## 🎓 À savoir sur LWS

### ✅ Ce que LWS vous offre :
- Hébergement mutualisé avec cPanel
- PHP configurable (8.1, 8.2, etc.)
- MySQL/MariaDB inclus
- Certificat SSL Let's Encrypt gratuit
- Comptes email illimités
- FTP/SFTP pour uploader vos fichiers
- phpMyAdmin pour gérer la base

### ⚠️ Limitations à connaître :
- Pas d'accès root (hébergement mutualisé)
- SSH limité ou non disponible selon l'offre
- Pas d'installation de Nginx/Apache (géré par LWS)
- Ressources partagées (RAM, CPU)

### 💡 Conseils :
- Utilisez une offre **LWS Performance** minimum pour de meilleures performances
- Activez toujours le SSL (gratuit)
- Configurez les sauvegardes automatiques
- Optimisez les images avant upload

---

## 📦 Contenu du dossier après préparation

```
lws-deployment/
├── laravel/              → À uploader dans ~/laravel/ sur LWS
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── resources/
│   ├── routes/
│   ├── storage/
│   ├── vendor/
│   ├── .env.example
│   ├── .htaccess         (protection)
│   ├── artisan
│   └── composer.json
│
└── public_html/          → À uploader dans ~/public_html/ sur LWS
    ├── build/            (CSS/JS compilés)
    ├── images/
    ├── .htaccess         (configuration Apache)
    └── index.php         (modifié pour LWS)
```

---

## 🔐 Informations sensibles à sauvegarder

**Avant de commencer, préparez un fichier texte avec :**

```
INFORMATIONS LWS
================
Hébergeur : LWS
Offre : _______________
Nom de domaine : _______________

ACCÈS CPANEL
============
URL : https://panel.lws.fr/
Utilisateur : _______________
Mot de passe : _______________

ACCÈS FTP
=========
Hôte : ftp.votre-domaine.com
Utilisateur : _______________
Mot de passe : _______________
Port : 21 (FTP) ou 22 (SFTP)

BASE DE DONNÉES
===============
Nom de la base : _______________
Utilisateur : _______________
Mot de passe : _______________
Hôte : localhost

COMPTE EMAIL
============
Email : noreply@votre-domaine.com
Mot de passe : _______________
Serveur SMTP : mail.votre-domaine.com
Port : 587

ADMIN DU SITE
=============
URL : https://votre-domaine.com/admin
Email : admin@orodara.bf
Mot de passe initial : Admin123!
Nouveau mot de passe : _______________ (À CHANGER !)
```

**⚠️ Gardez ce fichier en sécurité !**

---

## 📚 Ressources utiles

### Documentation Laravel
- Site officiel : https://laravel.com/docs
- Installation : https://laravel.com/docs/10.x/installation
- Déploiement : https://laravel.com/docs/10.x/deployment

### Documentation LWS
- Centre d'aide : https://aide.lws.fr/
- Tutoriels vidéo : https://www.lws.fr/tutoriels.php
- Blog : https://blog.lws-hosting.com/

### Outils recommandés
- **FileZilla** (FTP) : https://filezilla-project.org/
- **HeidiSQL** (Base de données) : https://www.heidisql.com/
- **Visual Studio Code** : https://code.visualstudio.com/

---

## 🎯 Objectif : Site en ligne aujourd'hui !

Avec ces guides, vous devriez pouvoir mettre votre site en ligne en **moins d'une heure**.

**Prêt à commencer ?**

👉 **Étape 1 :** Lisez [DEPLOIEMENT_LWS_GUIDE_RAPIDE.md](DEPLOIEMENT_LWS_GUIDE_RAPIDE.md)

👉 **Étape 2 :** Exécutez `prepare-lws-deployment.bat`

👉 **Étape 3 :** Suivez la checklist dans [DEPLOIEMENT_LWS_CHECKLIST.md](DEPLOIEMENT_LWS_CHECKLIST.md)

---

## 🎉 Après le déploiement

Une fois votre site en ligne :

### ✅ Vérifications post-déploiement
- [ ] Changez le mot de passe admin
- [ ] Testez tous les formulaires
- [ ] Vérifiez l'envoi des emails
- [ ] Testez sur mobile
- [ ] Vérifiez la vitesse : https://pagespeed.web.dev/

### 🔄 Maintenance régulière
- Sauvegardez la base de données chaque semaine
- Vérifiez les logs d'erreurs mensuellement
- Mettez à jour le contenu régulièrement
- Surveillez les demandes des citoyens

### 📈 Améliorations futures
- Ajoutez Google Analytics
- Inscrivez-vous à Google Search Console
- Optimisez les images
- Ajoutez un sitemap XML
- Configurez un système de sauvegarde automatique

---

## ✨ Félicitations !

Vous êtes prêt à mettre en ligne le site de la **Mairie d'ORODARA** ! 🚀

**Bonne chance et bon déploiement ! 🎊**

---

*Dernière mise à jour : Octobre 2024*
*Version Laravel : 10.x*
*Compatible : LWS Performance, LWS Plus, LWS Ultimate*

