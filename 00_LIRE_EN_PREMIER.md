# 👋 Bienvenue - Déploiement sur LWS

## 🎯 Vous êtes au bon endroit !

Vous voulez déployer votre site **Mairie d'ORODARA** sur votre hébergement LWS. Ce dossier contient **tous les guides et outils** nécessaires pour y parvenir.

---

## 📚 Documentation créée pour vous

### 🚀 Pour démarrer (COMMENCEZ ICI)

| Fichier | Description | Temps | Quand l'utiliser |
|---------|-------------|-------|------------------|
| **[README_DEPLOIEMENT_LWS.md](README_DEPLOIEMENT_LWS.md)** | Vue d'ensemble complète | 10 min | Pour comprendre le processus global |
| **[DEPLOIEMENT_LWS_GUIDE_RAPIDE.md](DEPLOIEMENT_LWS_GUIDE_RAPIDE.md)** | Guide rapide en 7 étapes | 5 min | Si vous voulez aller vite |
| **[INFOS_DEPLOIEMENT.txt](INFOS_DEPLOIEMENT.txt)** | Aide-mémoire imprimable | 2 min | À garder sous la main |

### 📋 Pour suivre étape par étape

| Fichier | Description | Pour qui |
|---------|-------------|----------|
| **[DEPLOIEMENT_LWS_CHECKLIST.md](DEPLOIEMENT_LWS_CHECKLIST.md)** | Liste de contrôle détaillée | Ceux qui aiment cocher des cases |
| **[COMMANDES_ESSENTIELLES_LWS.md](COMMANDES_ESSENTIELLES_LWS.md)** | Toutes les commandes utiles | Référence technique |

### 📖 Pour tout comprendre en détail

| Fichier | Description | Contenu |
|---------|-------------|---------|
| **[DEPLOYMENT_LWS.md](DEPLOYMENT_LWS.md)** | Guide complet approfondi | Configuration, sécurité, optimisation, dépannage |

### 🔧 Scripts automatisés

| Fichier | Description | Comment l'utiliser |
|---------|-------------|-------------------|
| **`prepare-lws-deployment.bat`** | Script Windows | Double-cliquez ou exécutez dans l'invite de commandes |
| **`prepare-lws-deployment.sh`** | Script Linux/Mac | `bash prepare-lws-deployment.sh` |

---

## ⚡ Démarrage Express (3 étapes)

### Étape 1 : Préparer vos fichiers
```
Double-cliquez sur : prepare-lws-deployment.bat
```
⏱️ Durée : 5 minutes

### Étape 2 : Suivre le guide rapide
```
Ouvrez : DEPLOIEMENT_LWS_GUIDE_RAPIDE.md
```
⏱️ Durée : 5 minutes de lecture + 40 minutes d'exécution

### Étape 3 : Utiliser la checklist
```
Ouvrez : DEPLOIEMENT_LWS_CHECKLIST.md
```
⏱️ Durée : Cochez au fur et à mesure

---

## 🎓 Quelle documentation pour moi ?

### 👤 Je suis débutant
**Commencez par :**
1. ✅ [README_DEPLOIEMENT_LWS.md](README_DEPLOIEMENT_LWS.md) - Pour comprendre
2. ✅ [DEPLOIEMENT_LWS_GUIDE_RAPIDE.md](DEPLOIEMENT_LWS_GUIDE_RAPIDE.md) - Pour agir
3. ✅ [INFOS_DEPLOIEMENT.txt](INFOS_DEPLOIEMENT.txt) - Pour référence

### 👤 Je veux aller vite
**Allez directement à :**
1. ✅ Exécuter : `prepare-lws-deployment.bat`
2. ✅ Lire : [DEPLOIEMENT_LWS_GUIDE_RAPIDE.md](DEPLOIEMENT_LWS_GUIDE_RAPIDE.md)
3. ✅ Suivre : [DEPLOIEMENT_LWS_CHECKLIST.md](DEPLOIEMENT_LWS_CHECKLIST.md)

### 👤 Je veux tout comprendre
**Lisez dans l'ordre :**
1. ✅ [README_DEPLOIEMENT_LWS.md](README_DEPLOIEMENT_LWS.md)
2. ✅ [DEPLOYMENT_LWS.md](DEPLOYMENT_LWS.md)
3. ✅ [COMMANDES_ESSENTIELLES_LWS.md](COMMANDES_ESSENTIELLES_LWS.md)

### 👤 J'ai un problème spécifique
**Consultez :**
- Section "Problèmes courants" dans [DEPLOYMENT_LWS.md](DEPLOYMENT_LWS.md)
- Section "🆘 En cas de problème" dans [DEPLOIEMENT_LWS_CHECKLIST.md](DEPLOIEMENT_LWS_CHECKLIST.md)
- [COMMANDES_ESSENTIELLES_LWS.md](COMMANDES_ESSENTIELLES_LWS.md) - Section "Diagnostic"

---

## 📋 Ordre de lecture recommandé

```
1. Ce fichier (vous y êtes !) 
   └─> 00_LIRE_EN_PREMIER.md
        │
        ▼
2. Vue d'ensemble
   └─> README_DEPLOIEMENT_LWS.md (10 min)
        │
        ▼
3. Préparation
   └─> Exécuter prepare-lws-deployment.bat
        │
        ▼
4. Action !
   └─> DEPLOIEMENT_LWS_GUIDE_RAPIDE.md (5 min lecture)
        │
        ▼
5. Checklist
   └─> DEPLOIEMENT_LWS_CHECKLIST.md (cocher au fur et à mesure)
        │
        ▼
6. Référence technique
   └─> COMMANDES_ESSENTIELLES_LWS.md (à garder ouvert)
        │
        ▼
7. En cas de besoin
   └─> DEPLOYMENT_LWS.md (documentation complète)
```

---

## 🛠️ Outils nécessaires

### Avant de commencer, assurez-vous d'avoir :

✅ **Sur votre ordinateur :**
- PHP 8.1+ : `php -v`
- Composer : `composer --version`
- Node.js : `node -v`

✅ **À télécharger :**
- FileZilla : https://filezilla-project.org/

✅ **Informations LWS :**
- Accès à votre espace client : https://panel.lws.fr/
- Identifiants FTP
- Nom de domaine

---

## ⏱️ Temps estimé

| Étape | Durée |
|-------|-------|
| Lecture documentation | 15-20 min |
| Préparation fichiers | 5-10 min |
| Configuration LWS | 10-15 min |
| Upload fichiers | 15-30 min |
| Configuration .env | 5 min |
| Installation finale | 5-10 min |
| Tests | 5 min |
| **TOTAL** | **60-90 min** |

---

## 💡 Conseils avant de commencer

### ✅ Faites ça AVANT :
1. Lisez au moins le guide rapide en entier
2. Préparez un fichier texte pour noter vos informations (voir INFOS_DEPLOIEMENT.txt)
3. Assurez-vous que votre site fonctionne en local
4. Téléchargez FileZilla

### ❌ Ne faites PAS ça :
1. Sauter les étapes de préparation
2. Oublier de noter vos mots de passe
3. Modifier directement en production sans test
4. Ignorer les messages d'erreur

---

## 🎯 Objectif de cette documentation

Vous permettre de déployer votre site sur LWS **en moins d'une heure**, même si :
- ❌ C'est votre premier déploiement
- ❌ Vous ne connaissez pas LWS
- ❌ Vous n'êtes pas expert technique

---

## 📞 Support

### Support LWS
- ☎️ **Téléphone** : +33 (0)1 77 62 30 03
- 📧 **Email** : support@lws.fr
- 💬 **Chat** : Dans l'espace client
- 📚 **Aide** : https://aide.lws.fr/

### Documentation Laravel
- 📖 **Docs officielles** : https://laravel.com/docs
- 🎓 **Tutoriels** : https://laracasts.com

---

## 🚀 Prêt à commencer ?

### Méthode Rapide (recommandée)
1. **Double-cliquez** sur `prepare-lws-deployment.bat`
2. **Ouvrez** [DEPLOIEMENT_LWS_GUIDE_RAPIDE.md](DEPLOIEMENT_LWS_GUIDE_RAPIDE.md)
3. **Suivez** les instructions

### Méthode Détaillée
1. **Lisez** [README_DEPLOIEMENT_LWS.md](README_DEPLOIEMENT_LWS.md)
2. **Exécutez** `prepare-lws-deployment.bat`
3. **Suivez** [DEPLOIEMENT_LWS_CHECKLIST.md](DEPLOIEMENT_LWS_CHECKLIST.md)

---

## 📦 Ce qui sera créé après préparation

Après avoir exécuté `prepare-lws-deployment.bat`, vous aurez :

```
votre_projet/
├── lws-deployment/
│   ├── laravel/          → À uploader dans ~/laravel/ sur LWS
│   └── public_html/      → À uploader dans ~/public_html/ sur LWS
│
└── [Tous les fichiers de documentation]
```

---

## ✨ Points clés à retenir

### 🔑 LWS est différent d'un VPS
- Hébergement mutualisé avec limitations
- Pas d'accès root complet
- Configuration via cPanel
- SSH limité ou non disponible selon l'offre

### 🔑 Structure spéciale pour Laravel
```
~/laravel/        ← Application Laravel (privée)
~/public_html/    ← Point d'entrée web (publique)
```

### 🔑 Fichiers critiques
- `.env` : Configuration (base de données, email, etc.)
- `public_html/index.php` : Point d'entrée (modifié pour LWS)
- `public_html/.htaccess` : Configuration Apache

---

## 🎉 Après le déploiement

Une fois votre site en ligne :

✅ **Immédiatement :**
- Changez le mot de passe admin
- Testez tous les formulaires
- Vérifiez l'envoi des emails

✅ **Dans la semaine :**
- Configurez les sauvegardes automatiques
- Ajoutez Google Analytics (optionnel)
- Inscrivez-vous à Google Search Console

✅ **Régulièrement :**
- Sauvegardez la base de données
- Vérifiez les logs d'erreurs
- Mettez à jour le contenu

---

## 📊 Tableau récapitulatif des fichiers

| Fichier | Type | Usage | Priorité |
|---------|------|-------|----------|
| 00_LIRE_EN_PREMIER.md | Guide | Orientation générale | ⭐⭐⭐ |
| README_DEPLOIEMENT_LWS.md | Guide | Vue d'ensemble | ⭐⭐⭐ |
| DEPLOIEMENT_LWS_GUIDE_RAPIDE.md | Guide | Actions rapides | ⭐⭐⭐ |
| DEPLOIEMENT_LWS_CHECKLIST.md | Checklist | Suivi étape par étape | ⭐⭐⭐ |
| DEPLOYMENT_LWS.md | Guide | Documentation complète | ⭐⭐ |
| COMMANDES_ESSENTIELLES_LWS.md | Référence | Commandes techniques | ⭐⭐ |
| INFOS_DEPLOIEMENT.txt | Aide-mémoire | Référence rapide | ⭐⭐⭐ |
| prepare-lws-deployment.bat | Script | Automatisation Windows | ⭐⭐⭐ |
| prepare-lws-deployment.sh | Script | Automatisation Linux/Mac | ⭐⭐ |

**Légende :**
- ⭐⭐⭐ = Essentiel
- ⭐⭐ = Important
- ⭐ = Optionnel

---

## 🎓 Ressources supplémentaires

### Vidéos YouTube (recherchez)
- "Déployer Laravel sur hébergement mutualisé"
- "Configuration cPanel pour Laravel"
- "Tutoriel FileZilla"

### Articles de blog
- Blog LWS : https://blog.lws-hosting.com/
- Laravel News : https://laravel-news.com/

---

## ✅ Prêt ? C'est parti !

**Prochaine étape : [README_DEPLOIEMENT_LWS.md](README_DEPLOIEMENT_LWS.md)**

Ou si vous êtes pressé : **Exécutez `prepare-lws-deployment.bat` maintenant !**

---

**Bonne chance pour votre déploiement ! 🚀**

*Vous déployez le site de la Mairie d'ORODARA - un projet important pour votre communauté. Prenez votre temps, suivez les étapes, et n'hésitez pas à consulter le support LWS si besoin.*

---

**🎊 Félicitations d'avoir choisi de mettre en ligne le site de votre mairie ! 🎊**

