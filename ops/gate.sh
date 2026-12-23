#!/usr/bin/env sh
# Local quality gate, run inside the app image. The database tests use a throwaway
# MySQL server on its own network, never the development database.
set -eu
cd "$(dirname "$0")/.."

name="paginator-gate-$$"
cleanup() {
    docker rm -f "$name" >/dev/null 2>&1 || true
    docker network rm "$name" >/dev/null 2>&1 || true
}
trap cleanup EXIT
trap 'exit 1' INT TERM

docker network create "$name" >/dev/null
docker run -d --name "$name" --network "$name" --tmpfs /var/lib/mysql \
    -e MYSQL_ROOT_PASSWORD=gate-only -e MYSQL_DATABASE=paginator_test mysql:8.4 >/dev/null

docker compose build api_php_apache

# Over TCP, which MySQL opens only once its setup is finished
tries=0
until docker exec "$name" mysqladmin ping -h 127.0.0.1 -u root -pgate-only >/dev/null 2>&1; do
    tries=$((tries + 1))
    if [ "$tries" -ge 60 ]; then
        echo "The test database did not start." >&2
        exit 1
    fi
    sleep 1
done

docker run --rm --network "$name" --env-file .env.example \
    -e TEST_DB_HOST="$name" -e TEST_DB_PASSWORD=gate-only \
    -v "$PWD:/src:ro,z" api_php_apache sh -c '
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
