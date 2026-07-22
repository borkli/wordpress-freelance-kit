#!/usr/bin/env bash
set -euo pipefail

PROJECT_ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
PHP_BIN="${PHP_BIN:-/opt/homebrew/opt/php@8.3/bin/php}"
WP_ROOT="${WP_ROOT:-$PROJECT_ROOT/local/wordpress-kit}"
PORT="${PORT:-8084}"

cd "$WP_ROOT"
exec "$PHP_BIN" -S "localhost:${PORT}"
