#!/usr/bin/env bash
# php -l over first-party PHP (plugin, theme, tools, tests). Skips vendor/.
# Works without a local PHP: falls back to the wordpress:cli-php8.3 image.
set -euo pipefail
cd "$(dirname "$0")/.."

roots=(wordpress/wp-content tools tests)

if [ -z "$(find "${roots[@]}" -name '*.php' -not -path '*/vendor/*' -print -quit 2>/dev/null)" ]; then
  echo "php-lint: no first-party PHP files found, refusing to pass vacuously" >&2
  exit 1
fi

if command -v php >/dev/null 2>&1; then
  find "${roots[@]}" -name '*.php' -not -path '*/vendor/*' -print0 | xargs -0 -n1 php -l >/dev/null
else
  docker run --rm -v "$PWD":/repo -w /repo wordpress:cli-php8.3 \
    sh -c "find wordpress/wp-content tools tests -name '*.php' -not -path '*/vendor/*' -print0 | xargs -0 -n1 php -l >/dev/null"
fi

echo "php-lint: OK"
