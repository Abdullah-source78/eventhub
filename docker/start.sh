#!/usr/bin/env bash
# Starts the local test environment (PHP 8.2 + Apache, MariaDB) with plain docker.
# Open http://localhost:8088 afterwards. Stop with: docker/stop.sh
set -e
ROOT="$(cd "$(dirname "$0")/.." && pwd)"

docker build -q -t webtech-eventhub-php "$ROOT/docker" >/dev/null
docker network inspect webtech-eventhub-net >/dev/null 2>&1 || docker network create webtech-eventhub-net >/dev/null

if ! docker ps -a --format '{{.Names}}' | grep -qx webtech-eventhub-db; then
  docker run -d --name webtech-eventhub-db --network webtech-eventhub-net \
    -e MARIADB_ROOT_PASSWORD=rootpass -e MARIADB_DATABASE=eventhub \
    -e MARIADB_USER=eventhub -e MARIADB_PASSWORD=eventhub \
    -v webtech-eventhub-data:/var/lib/mysql \
    -v "$ROOT/eventhub/sql/schema.sql:/docker-entrypoint-initdb.d/01-schema.sql:ro" \
    mariadb:10.11 >/dev/null
else
  docker start webtech-eventhub-db >/dev/null
fi

if ! docker ps -a --format '{{.Names}}' | grep -qx webtech-eventhub-web; then
  docker run -d --name webtech-eventhub-web --network webtech-eventhub-net \
    -p 127.0.0.1:8088:80 \
    -e DB_HOST=webtech-eventhub-db -e DB_NAME=eventhub -e DB_USER=eventhub -e DB_PASS=eventhub \
    -v "$ROOT/eventhub:/var/www/html" \
    webtech-eventhub-php >/dev/null
else
  docker start webtech-eventhub-web >/dev/null
fi

chmod 777 "$ROOT/eventhub/uploads"   # let Apache (www-data) save uploaded images
echo "EventHub running at http://localhost:8088"
