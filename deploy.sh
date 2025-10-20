#!/bin/bash

# 🚀 Script de déploiement - Site Mairie d'ORODARA
# Usage: ./deploy.sh

echo "🚀 Déploiement du site Mairie d'ORODARA en cours..."

# Couleurs pour les messages
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Fonction pour afficher les messages
print_status() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Vérification des prérequis
print_status "Vérification des prérequis..."

# Vérifier si on est dans le bon répertoire
if [ ! -f "artisan" ]; then
    print_error "Ce script doit être exécuté depuis la racine du projet Laravel"
    exit 1
fi

# Vérifier Composer
if ! command -v composer &> /dev/null; then
    print_error "Composer n'est pas installé"
    exit 1
fi

# Vérifier PHP
if ! command -v php &> /dev/null; then
    print_error "PHP n'est pas installé"
    exit 1
fi

print_success "Prérequis vérifiés"

# 1. Mise à jour du code (si Git est utilisé)
if [ -d ".git" ]; then
    print_status "Mise à jour du code depuis Git..."
    git pull origin main
    print_success "Code mis à jour"
else
    print_warning "Pas de repository Git détecté"
fi

# 2. Installation des dépendances PHP
print_status "Installation des dépendances PHP..."
composer install --optimize-autoloader --no-dev --no-interaction
if [ $? -eq 0 ]; then
    print_success "Dépendances PHP installées"
else
    print_error "Erreur lors de l'installation des dépendances PHP"
    exit 1
fi

# 3. Installation des dépendances Node.js (si package.json existe)
if [ -f "package.json" ]; then
    print_status "Installation des dépendances Node.js..."
    npm install --silent
    if [ $? -eq 0 ]; then
        print_success "Dépendances Node.js installées"
        
        # Build des assets
        print_status "Compilation des assets..."
        npm run build
        if [ $? -eq 0 ]; then
            print_success "Assets compilés"
        else
            print_warning "Erreur lors de la compilation des assets"
        fi
    else
        print_warning "Erreur lors de l'installation des dépendances Node.js"
    fi
fi

# 4. Configuration de l'environnement
print_status "Configuration de l'environnement..."

# Vérifier si .env existe
if [ ! -f ".env" ]; then
    if [ -f ".env.example" ]; then
        print_status "Création du fichier .env depuis .env.example..."
        cp .env.example .env
    else
        print_error "Fichier .env.example non trouvé"
        exit 1
    fi
fi

# Générer la clé d'application si nécessaire
print_status "Génération de la clé d'application..."
php artisan key:generate --force

# 5. Migration de la base de données
print_status "Exécution des migrations..."
php artisan migrate --force
if [ $? -eq 0 ]; then
    print_success "Migrations exécutées"
else
    print_error "Erreur lors des migrations"
    exit 1
fi

# 6. Seeding de la base de données
print_status "Peuplement de la base de données..."
php artisan db:seed --force
if [ $? -eq 0 ]; then
    print_success "Base de données peuplée"
else
    print_warning "Erreur lors du peuplement de la base de données"
fi

# 7. Optimisation pour la production
print_status "Optimisation pour la production..."

# Vider les caches
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

# Créer les caches optimisés
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimisation générale
php artisan optimize

print_success "Optimisation terminée"

# 8. Gestion des permissions
print_status "Configuration des permissions..."

# Permissions pour les dossiers de stockage
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

print_success "Permissions configurées"

# 9. Test de l'application
print_status "Test de l'application..."

# Vérifier la configuration
php artisan config:show app.name
if [ $? -eq 0 ]; then
    print_success "Configuration valide"
else
    print_error "Problème de configuration"
    exit 1
fi

# 10. Redémarrage des services (si en production)
if [ "$APP_ENV" = "production" ]; then
    print_status "Redémarrage des services..."
    
    # Redémarrer PHP-FPM
    sudo systemctl restart php8.1-fpm 2>/dev/null || sudo systemctl restart php-fpm 2>/dev/null
    
    # Redémarrer Nginx
    sudo systemctl reload nginx 2>/dev/null
    
    print_success "Services redémarrés"
fi

# 11. Création d'un lien symbolique pour le stockage
print_status "Configuration du stockage public..."
php artisan storage:link

# 12. Vérification finale
print_status "Vérification finale..."

# Test de connectivité à la base de données
php artisan tinker --execute="echo 'Connexion DB: ' . (DB::connection()->getPdo() ? 'OK' : 'ERREUR') . PHP_EOL;"

# Test des routes
php artisan route:list --compact

print_success "Vérification terminée"

# 13. Message de fin
echo ""
echo "🎉 ${GREEN}Déploiement terminé avec succès !${NC}"
echo ""
echo "📋 ${BLUE}Informations importantes :${NC}"
echo "   • Site accessible : ${YELLOW}https://votre-domaine.com${NC}"
echo "   • Admin : ${YELLOW}https://votre-domaine.com/admin${NC}"
echo "   • Logs : ${YELLOW}tail -f storage/logs/laravel.log${NC}"
echo ""
echo "🔧 ${BLUE}Commandes utiles :${NC}"
echo "   • Vider les caches : ${YELLOW}php artisan optimize:clear${NC}"
echo "   • Redémarrer : ${YELLOW}sudo systemctl reload nginx${NC}"
echo "   • Logs en temps réel : ${YELLOW}tail -f storage/logs/laravel.log${NC}"
echo ""
echo "✅ ${GREEN}Votre site Mairie d'ORODARA est maintenant en ligne !${NC}"
