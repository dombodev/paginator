#!/usr/bin/env sh
# Local quality gate, run inside the app image. The tests need no database.
set -eu
cd "$(dirname "$0")/.."

docker compose build api_php_apache
docker compose run --rm --no-deps -T -v "$PWD:/src:ro,z" api_php_apache sh -c '
    set -e
    cp -r /src/. /tmp/app && rm -rf /tmp/app/vendor
    cp -r /var/www/html/vendor /tmp/app/vendor
    cd /tmp/app
    composer dump-autoload --quiet
    composer audit
    vendor/bin/phpcs
    vendor/bin/phpstan analyse --no-progress
    vendor/bin/phpunit
'
