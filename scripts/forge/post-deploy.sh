#!/usr/bin/env bash
# PedidosWeb — post-deploy Forge (zero-downtime). Invocado desde el Deploy Script del sitio.
set -euo pipefail

cd "$FORGE_RELEASE_DIRECTORY/backend"

if [ -z "${CLOUDSMITH_READ_TOKEN:-}" ]; then
    export CLOUDSMITH_READ_TOKEN="$($FORGE_PHP -r 'foreach (array_slice($argv, 1) as $f) { if (!is_file($f)) { continue; } if (preg_match("/^CLOUDSMITH_READ_TOKEN=(.*)$/m", file_get_contents($f), $m)) { echo trim($m[1], "\x22\x27 \r\n"); exit(0); } }' "$FORGE_RELEASE_DIRECTORY/.env" "$FORGE_SITE_PATH/.env" ".env")"
fi

bash scripts/forge/deploy-pedidosweb-unified.sh