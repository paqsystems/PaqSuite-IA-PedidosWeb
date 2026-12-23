#!/usr/bin/env bash
# Deploy unificado PedidosWeb 2026 — GEN-34 loop + GEN-35 Cloudsmith
set -euo pipefail

cd "$(dirname "$0")/../.."

read_env_var_from_dotenv() {
  local key="$1"
  if [ -n "${!key:-}" ]; then
    return 0
  fi
  if [ ! -f .env ]; then
    return 0
  fi
  local val
  val="$(grep -E "^[[:space:]]*${key}=" .env | tail -n1 | cut -d= -f2- | tr -d '\r' | sed -e 's/^["'\'']//' -e 's/["'\'']$//' -e 's/[[:space:]]*$//')"
  if [ -n "$val" ]; then
    export "${key}=${val}"
  fi
}

read_env_var_from_dotenv CLOUDSMITH_READ_TOKEN
read_env_var_from_dotenv PAQSUITE_INSTALL_TENANTS

if [ -z "${CLOUDSMITH_READ_TOKEN:-}" ]; then
  echo "CLOUDSMITH_READ_TOKEN no definido en Environment Forge ni en .env" >&2
  exit 1
fi

bash scripts/forge-composer-install.sh

php artisan migrate --force

TENANTS_RAW="${PAQSUITE_INSTALL_TENANTS:-DESARROLLO}"
IFS=',' read -ra TENANT_LIST <<< "${TENANTS_RAW}"

for TENANT in "${TENANT_LIST[@]}"; do
  TENANT_TRIM="$(echo "$TENANT" | xargs)"
  [ -z "$TENANT_TRIM" ] && continue
  echo "==> installation:update ${TENANT_TRIM}|pedidosweb"
  php artisan paqsuite:installation:update \
    --cliente="${TENANT_TRIM}" \
    --proyecto=pedidosweb \
    --non-interactive
done

if php artisan list 2>/dev/null | grep -q 'paqsuite:seed-deploy'; then
  php artisan paqsuite:seed-deploy
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

for TENANT in "${TENANT_LIST[@]}"; do
  TENANT_TRIM="$(echo "$TENANT" | xargs)"
  [ -z "$TENANT_TRIM" ] && continue
  php artisan paqsuite:installation:status \
    --cliente="${TENANT_TRIM}" \
    --proyecto=pedidosweb || true
done

if php artisan list 2>/dev/null | grep -q 'paqsuite:tasks:validate-catalog'; then
  php artisan paqsuite:tasks:validate-catalog || true
fi

echo "Deploy pedidosweb2026 unified OK"