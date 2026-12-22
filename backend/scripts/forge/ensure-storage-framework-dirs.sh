#!/usr/bin/env bash
# Forge ZDT: storage/ es path compartido; sin framework/views el mail Blade falla con "valid cache path".
set -euo pipefail

backendDir="$(cd "$(dirname "$0")/../.." && pwd)"
cd "$backendDir"

mkdir -p \
  storage/framework/sessions \
  storage/framework/views \
  storage/framework/cache/data \
  storage/logs \
  bootstrap/cache

chmod -R ug+rwx storage bootstrap/cache 2>/dev/null || true