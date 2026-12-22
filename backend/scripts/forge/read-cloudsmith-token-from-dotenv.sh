#!/usr/bin/env bash
# Lee el último CLOUDSMITH_READ_TOKEN no vacío desde un .env (Forge deploy).
set -euo pipefail

dotenvFile="${1:-}"
if [[ ! -r "$dotenvFile" ]]; then
    exit 0
fi

while IFS= read -r line || [[ -n "$line" ]]; do
    if [[ "$line" =~ ^[[:space:]]*CLOUDSMITH_READ_TOKEN[[:space:]]*=(.*)$ ]]; then
        value="${BASH_REMATCH[1]}"
        value="${value//$'\r'/}"
        value="${value#\"}"
        value="${value%\"}"
        value="${value#\'}"
        value="${value%\'}"
        value="$(echo -n "$value" | sed -e 's/[[:space:]]*$//')"
        lastNonEmpty="$value"
    fi
done <"$dotenvFile"

if [[ -n "${lastNonEmpty:-}" ]]; then
    echo -n "$lastNonEmpty"
fi