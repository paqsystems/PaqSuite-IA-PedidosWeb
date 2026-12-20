# Runbook — deploy único PedidosWeb 2026 (GEN-34 + GEN-35)

Complementa [Migraciones-en-forge.md](../Migraciones-en-forge.md). Épica: CC #24 · [SPEC-101-26](../05-open-spec/101-PedidosWeb/SPEC-101-26-deploy-unico-pedidosweb2026.md).

## Cuándo usar

Sitio Forge **único** con `PAQSUITE_DEPLOY_MODE=multi_instalacion` (preview y prod 2026).

## Deploy Script (Forge)

Usar [`backend/scripts/forge/deploy-pedidosweb-unified.sh`](../../backend/scripts/forge/deploy-pedidosweb-unified.sh) dentro de `backend/` tras `git pull`.

Resumen:

1. `bash scripts/forge-composer-install.sh`
2. `php artisan migrate --force`
3. Por cada tenant activo (piloto: preview=`DESARROLLO`, prod=`DEMO`):  
   `php artisan paqsuite:installation:update --cliente={TENANT} --proyecto=pedidosweb --non-interactive`
4. `php artisan paqsuite:seed-deploy` (si aplica al pin)
5. `php artisan config:cache` · `route:cache` · `view:cache`
6. `php artisan paqsuite:installation:status --cliente={TENANT} --proyecto=pedidosweb`
7. `php artisan paqsuite:tasks:validate-catalog` (GEN-13)

## Tenants en loop (variable Forge)

```bash
PAQSUITE_INSTALL_TENANTS="DESARROLLO"   # preview
PAQSUITE_INSTALL_TENANTS="DEMO"         # prod
```

Múltiples: `DESARROLLO,DEMO` solo en entornos que realmente hospeden ambos.

## Smoke post-deploy

| Paso | Comando / acción |
|------|------------------|
| Health DESARROLLO | `curl -H "X-Paq-Cliente: DESARROLLO" …/api/v1/health` |
| Health DEMO | `curl -H "X-Paq-Cliente: DEMO" …/api/v1/health` |
| Login FE | `frontend.pedidosweb2026` con `?cliente=demo` |
| GEN-13 | Verificar combo backup en admin tareas |

## Rollback

Cambiar `PAQSUITE_DEPLOY_MODE=legacy_single_db` y redeploy **solo** si el sitio volvió a modelo 1-tenant; en convivencia, preferir tráfico DNS a legacy.

## Legacy multi-sitio

Los Forge por cliente existentes **no** usan este runbook hasta migración; siguen [Migraciones-en-forge.md](../Migraciones-en-forge.md).