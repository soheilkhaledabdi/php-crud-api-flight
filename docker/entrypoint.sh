#!/bin/sh
set -e

cd /var/www/html

if [ ! -f vendor/autoload.php ]; then
  composer install --prefer-dist --no-interaction
else
  composer dump-autoload --optimize >/dev/null 2>&1 || true
fi

mkdir -p storage/logs storage/rate-limits
chmod -R 775 storage || true

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
  echo "Waiting for MySQL..."
  i=0
  until php -r "
    try {
      new PDO(
        sprintf('mysql:host=%s;port=%s', getenv('DB_HOST') ?: 'mysql', getenv('DB_PORT') ?: '3306'),
        getenv('DB_USER') ?: 'flight',
        getenv('DB_PASSWORD') ?: 'secret'
      );
      exit(0);
    } catch (Throwable \$e) {
      exit(1);
    }
  "; do
    i=$((i + 1))
    if [ "$i" -gt 60 ]; then
      echo "MySQL did not become ready in time"
      exit 1
    fi
    sleep 2
  done

  echo "Running migrations..."
  vendor/bin/phinx migrate -e development

  echo "Running seeds..."
  vendor/bin/phinx seed:run -e development || true
fi

exec "$@"
