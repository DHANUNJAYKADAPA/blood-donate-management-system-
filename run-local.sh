#!/bin/sh
set -eu
if ! command -v php >/dev/null 2>&1; then
  echo "PHP was not found. Install PHP with the mysqli extension, then run this script again." >&2
  exit 1
fi
echo "Starting the app at http://127.0.0.1:8000/bloodhome.html"
echo "Keep this terminal open. MySQL must be started separately."
exec php -S 127.0.0.1:8000 -t .
