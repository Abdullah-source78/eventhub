#!/usr/bin/env bash
# Stops the test containers. Add --reset to also delete the database (it is re-created from schema.sql).
docker stop webtech-eventhub-web webtech-eventhub-db >/dev/null 2>&1
if [ "$1" = "--reset" ]; then
  docker rm webtech-eventhub-web webtech-eventhub-db >/dev/null 2>&1
  docker volume rm webtech-eventhub-data >/dev/null 2>&1
  echo "Stopped and reset."
else
  echo "Stopped."
fi
