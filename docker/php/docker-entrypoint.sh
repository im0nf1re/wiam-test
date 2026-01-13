#!/bin/bash
set -e

# Wait for PostgreSQL to be ready
echo "Waiting for PostgreSQL..."
until PGPASSWORD=password psql -h postgres -U user -d loans -c '\q' 2>/dev/null; do
  echo "PostgreSQL is unavailable - sleeping"
  sleep 2
done

echo "PostgreSQL is ready!"

# Install dependencies if vendor directory doesn't exist
if [ ! -d "/var/www/html/vendor" ]; then
    echo "Installing Composer dependencies..."
    cd /var/www/html
    composer config --no-plugins allow-plugins.yiisoft/yii2-composer true
    composer install --no-interaction --prefer-dist
fi

# Run migrations
echo "Running database migrations..."
cd /var/www/html
php yii migrate --interactive=0

exec "$@"
