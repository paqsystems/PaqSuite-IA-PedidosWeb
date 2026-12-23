# Forge — sitio producción pedidosweb-paqsystems.on-forge.com (ramas main).
# Copiar al Deployment Script del sitio en Forge (zero-downtime).
# post-deploy → scripts/forge/post-deploy.sh → deploy-pedidosweb-unified.sh (migrate, GEN-34, seed-deploy).

$CREATE_RELEASE()

SITE_ROOT="$(dirname "$(dirname "$FORGE_RELEASE_DIRECTORY")")"
SITE_ENV_FILE="$SITE_ROOT/.env"

ln -sfn "$SITE_ENV_FILE" "$FORGE_RELEASE_DIRECTORY/.env"
ln -sfn "$SITE_ENV_FILE" "$FORGE_RELEASE_DIRECTORY/backend/.env"

cd "$FORGE_RELEASE_DIRECTORY/backend"

if [ -z "${CLOUDSMITH_READ_TOKEN:-}" ] && [ -r "$SITE_ENV_FILE" ]; then
    CLOUDSMITH_READ_TOKEN="$($FORGE_PHP "$FORGE_RELEASE_DIRECTORY/backend/scripts/forge/read-cloudsmith-token-from-dotenv.php" "$SITE_ENV_FILE" 2>/dev/null || true)"
    if [ -z "${CLOUDSMITH_READ_TOKEN:-}" ]; then
        CLOUDSMITH_READ_TOKEN="$(grep -E '^[[:space:]]*CLOUDSMITH_READ_TOKEN=' "$SITE_ENV_FILE" | tail -n1 | cut -d= -f2- | tr -d '\r' | sed -e 's/^["'\'']//' -e 's/["'\'']$//' -e 's/[[:space:]]*$//')"
    fi
    export CLOUDSMITH_READ_TOKEN
fi

if [ -z "${CLOUDSMITH_READ_TOKEN:-}" ]; then
    echo "ERROR: CLOUDSMITH_READ_TOKEN vacío (SITE_ENV=$SITE_ENV_FILE)." >&2
    exit 1
fi

bash scripts/forge-composer-install.sh
$FORGE_PHP artisan config:clear
$FORGE_PHP artisan storage:link

if [ ! -f "$FORGE_RELEASE_DIRECTORY/scripts/forge/post-deploy.sh" ]; then
    echo "ERROR: falta scripts/forge/post-deploy.sh en el release." >&2
    exit 1
fi

bash "$FORGE_RELEASE_DIRECTORY/scripts/forge/post-deploy.sh"

$ACTIVATE_RELEASE()

$RESTART_QUEUES()