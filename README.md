# Site Web - Mairie d'ORODARA

Site web officiel de la mairie d'ORODARA développé avec Laravel.

## Fonctionnalités

### Pages Publiques
- **Accueil** : Message du maire, actualités récentes, accès rapides
- **À propos** : Présentation de la commune, historique, équipe municipale
- **Actualités / Journal** : Articles avec filtres et recherche
- **Offres / Appels d'offres** : Liste téléchargeable avec détails
- **Services en ligne** : Formulaires pour demandes d'actes
- **Contact** : Formulaire de contact et carte Google Maps

### Demande d'Extrait de Naissance
- Formulaire complet avec validation
- Upload de pièces jointes (PDF, JPG, PNG)
- Génération de numéro de dossier unique
- Notifications email automatiques
- Suivi de demande en ligne

### Espace Administration
- Gestion des utilisateurs avec rôles (Admin, Secrétaire, Lecteur)
- Gestion des articles et actualités
- Gestion des offres et appels d'offres
- Traitement des demandes d'actes
- Tableau de bord avec statistiques
- Export des données (CSV, Excel, PDF)

## Installation

1. Cloner le projet
2. Copier `.env.example` vers `.env`
3. Configurer la base de données dans `.env`
4. Installer les dépendances :
   ```bash
   composer install
   npm install
   ```
5. Générer la clé d'application :
   ```bash
   php artisan key:generate
   ```
6. Créer la base de données et exécuter les migrations :
   ```bash
   php artisan migrate --seed
   ```
7. Créer le lien symbolique pour le stockage :
   ```bash
   php artisan storage:link
   ```
8. Compiler les assets :
   ```bash
   npm run dev
   ```
9. Lancer le serveur :
   ```bash
   php artisan serve
   ```

## Comptes par défaut

- **Admin** : admin@orodara.bf / password
- **Secrétaire** : secretaire@orodara.bf / password

## Technologies

- Laravel 10
- MySQL
- Blade Templates
- TailwindCSS
- Alpine.js

## Sécurité

- HTTPS obligatoire en production
- Protection CSRF, XSS et injection SQL
- Validation stricte des formulaires
- Limite de taille des fichiers (5 MB)
- Authentification forte avec possibilité 2FA
- Journalisation des actions admin

## Auteur

SOME ZACHARI - Octobre 2025

