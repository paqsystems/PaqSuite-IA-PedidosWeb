# Fragmento canónico para el deployment script del sitio Forge (ZDT).
# Copiar el contenido entre BEGIN/END al editor Deployment Script de Forge.

# --- BEGIN forge-deploy-cloudsmith ---
SITE_ROOT="$(dirname "$(dirname "$FORGE_RELEASE_DIRECTORY")")"
SITE_ENV_FILE="$SITE_ROOT/.env"

ln -sfn "$SITE_ENV_FILE" "$FORGE_RELEASE_DIRECTORY/.env"
ln -sfn "$SITE_ENV_FILE" "$FORGE_RELEASE_DIRECTORY/backend/.env"

cd "$FORGE_RELEASE_DIRECTORY/backend"

if [ -z "${CLOUDSMITH_READ_TOKEN:-}" ] && [ -r "$SITE_ENV_FILE" ]; then
  CLOUDSMITH_READ_TOKEN="$(awk -F= '
    /^[[:space:]]*CLOUDSMITH_READ_TOKEN[[:space:]]*=/ {
      v = substr($0, index($0, "=") + 1)
      gsub(/^[[:space:]]+|[[:space:]]+$/, "", v)
      gsub(/^"|"$/, "", v)
      gsub(/^'\''|'\''$/, "", v)
      gsub(/\r$/, "", v)
      if (v != "") last = v
    }
    END { if (last != "") print last }
  ' "$SITE_ENV_FILE")"
  export CLOUDSMITH_READ_TOKEN
fi

if [ -z "${CLOUDSMITH_READ_TOKEN:-}" ]; then
  echo "ERROR: CLOUDSMITH_READ_TOKEN vacío (SITE_ENV=$SITE_ENV_FILE)." >&2
  exit 1
fi
# --- END forge-deploy-cloudsmith ---