#!/usr/bin/env bash
# Run Composer without a local PHP or Composer, through the composer:2 image.
# CI runs Composer natively on PHP 8.3; this wrapper is for the local bench.
#   tools/composer.sh install
#   tools/composer.sh test
set -euo pipefail
cd "$(dirname "$0")/.."

if command -v composer >/dev/null 2>&1 && command -v php >/dev/null 2>&1; then
  exec composer "$@"
fi

exec docker run --rm -u "$(id -u):$(id -g)" -e COMPOSER_HOME=/tmp/composer \
  -v "$PWD":/app -w /app composer:2 "$@"
