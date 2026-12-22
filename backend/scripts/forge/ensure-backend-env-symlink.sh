#!/usr/bin/env bash
# Forge ZDT: Laravel lee backend/.env; Forge persiste el archivo en $FORGE_SITE_PATH/.env.
set -euo pipefail

backendDir="$(cd "$(dirname "$0")/../.." && pwd)"
sitePath="${FORGE_SITE_PATH:-}"

if [ -z "$sitePath" ] || [ ! -f "$sitePath/.env" ]; then
  echo "WARN: FORGE_SITE_PATH/.env no disponible; backend usa .env local si existe" >&2
  exit 0
fi

ln -sfn "$sitePath/.env" "$backendDir/.env"
echo "OK: backend/.env -> $sitePath/.env"