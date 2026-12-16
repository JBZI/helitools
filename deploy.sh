#!/usr/bin/env bash

# ==========================================
# Déploiement automatique ServiceSAG
# ==========================================

set -Eeuo pipefail

# Se placer à la racine du projet
cd "$(dirname "$0")"

echo ""
echo "=================================="
echo "   DEPLOIEMENT SERVEURSAG"
echo "=================================="

# Vérification des fichiers essentiels
if [[ ! -f "composer.json" || ! -f "bin/console" ]]; then
    echo "ERREUR : racine Symfony introuvable."
    exit 1
fi

# Vérification de l'environnement
export APP_ENV=prod
export APP_DEBUG=0

echo ""
echo "[1/5] Installation des dépendances..."
composer install --no-dev --optimize-autoloader --no-interaction

echo ""
echo "[2/5] Vérification de la configuration..."
php bin/console about --env=prod

# Migrations uniquement si demandé
if [[ "${1:-}" == "--migrate" ]]; then
    echo ""
    echo "[3/5] Exécution des migrations Doctrine..."
    php bin/console doctrine:migrations:migrate --env=prod --no-interaction
else
    echo ""
    echo "[3/5] Migrations ignorées."
fi

echo ""
echo "[4/5] Nettoyage du cache..."
php bin/console cache:clear --env=prod

echo ""
echo "[5/5] Réchauffement du cache..."
php bin/console cache:warmup --env=prod

echo ""
echo "=================================="
echo "   DEPLOIEMENT TERMINE !"
echo "=================================="
echo ""