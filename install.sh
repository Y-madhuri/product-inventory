#!/bin/bash
# ═══════════════════════════════════════════════════════════
#  Product Inventory Manager — One-Command Installer
#  Usage:  bash install.sh
# ═══════════════════════════════════════════════════════════

set -e

echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "  Product Inventory Manager — Laravel Setup"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""

# 1. Install PHP dependencies
echo "► Installing Composer dependencies..."
composer install --no-interaction --prefer-dist --optimize-autoloader

# 2. Copy .env if not present
if [ ! -f ".env" ]; then
    echo "► Copying .env.example → .env"
    cp .env.example .env
fi

# 3. Generate app key
echo "► Generating application key..."
php artisan key:generate --ansi

# 4. Set storage permissions
echo "► Setting storage permissions..."
chmod -R 775 storage bootstrap/cache

# 5. Ensure products.json exists
if [ ! -f "storage/app/products.json" ]; then
    echo "► Creating empty products.json..."
    echo "[]" > storage/app/products.json
fi

echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "  ✅  Setup complete!"
echo ""
echo "  Optional — load demo data:"
echo "    php artisan db:seed --class=ProductSeeder"
echo ""
echo "  Start the server:"
echo "    php artisan serve"
echo ""
echo "  Then open:  http://127.0.0.1:8000"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""
