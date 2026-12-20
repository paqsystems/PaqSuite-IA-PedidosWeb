# Infraestructura — pedidosweb2026 (convivencia con legacy)

SoT producto: [SPEC-101-26](../05-open-spec/101-PedidosWeb/SPEC-101-26-deploy-unico-pedidosweb2026.md).

Matriz PARTE R (Forge/Vercel/DNS): [`parte-r-pedidosweb2026-matriz-despliegue.md`](parte-r-pedidosweb2026-matriz-despliegue.md).

## DNS (Route 53)

| Registro | Destino | Notas |
|----------|---------|--------|
| `backend.pedidosweb2026.paqsystems.com` | Sitio Forge **único** prod 2026 | Rama `main` |
| `backend-preview.pedidosweb2026.paqsystems.com` (o nombre acordado) | Sitio Forge **único** preview | Rama `develop` |
| `frontend.pedidosweb2026.paqsystems.com` | Vercel | SPA compartida |
| `*.pedidosweb2026.paqsystems.com` | Redirect 302 → `https://frontend.pedidosweb2026.paqsystems.com/?cliente={subdominio}` | **DESARROLLO** / **demo** según slug |

Legacy (`*.pedidosweb.paqsystems.com`, `*.on-forge.com`) **sin cambios** hasta cutover por tenant.

## Pilotos

| Ambiente | Tenant | BD operativa (ejemplo) |
|----------|--------|-------------------------|
| Preview | `DESARROLLO` | La definida en `EMPRESAS_CONEXION` para `DESARROLLO\|pedidosweb` |
| Production | `DEMO` | `paqsystems_pedidosweb_demo` (o fila diccionario) |

## Forge Environment (sitio único 2026)

```env
PAQSUITE_DEPLOY_MODE=multi_instalacion
PAQSUITE_INSTALACION_RESOLVER=sql
PAQSUITE_TENANCY=single
PAQSUITE_PROYECTO=pedidosweb
PAQSUITE_CENTRAL_CONNECTION=paqsuite_central
PAQSUITE_CENTRAL_DB_DATABASE=PAQSYSTEMS
DB_CONNECTION=sqlsrv
# host/user/pass compartidos; database en EMPRESAS_CONEXION por request
APP_URL=https://backend.pedidosweb2026.paqsystems.com
FRONTEND_URL=https://frontend.pedidosweb2026.paqsystems.com
CLOUDSMITH_READ_TOKEN=***
```

**No** fijar `PAQSUITE_CLIENTE` como único tenant en multi-deploy (solo CLI puntual).

## Vercel

| Variable | Preview | Production |
|----------|---------|------------|
| `VITE_API_BASE_URL` | URL Forge preview 2026 `/api/v1` | `https://backend.pedidosweb2026.paqsystems.com/api/v1` |
| `VITE_TENANT_DEFAULT_CLIENT` | `desarrollo` (solo fallback local) | `demo` |

Actualizar rewrites DX en `frontend/vercel.json` al host backend 2026 del ambiente.

## Diccionario

Script plantilla: [`backend/scripts/sql/seed-empresas-conexion-pedidosweb2026.sql`](../../backend/scripts/sql/seed-empresas-conexion-pedidosweb2026.sql).

Smoke:

```bash
curl -s -H "X-Paq-Cliente: DESARROLLO" https://<backend-2026>/api/v1/health
curl -s -H "X-Paq-Cliente: DEMO" https://<backend-2026>/api/v1/health
```

## Matriz legacy ↔ 2026 (borrador)

| Tenant | Legacy FE | Legacy BE | 2026 entrada |
|--------|-----------|-----------|--------------|
| DESARROLLO | Vercel develop | Forge dev dedicado | `desarrollo.pedidosweb2026` preview |
| DEMO | Vercel main / demo | demopedidosweb.on-forge.com | `demo.pedidosweb2026` prod |
| QUENTO | … | quento Forge | Pendiente Fase 6 |
| ANKAS | … | backankas… | Pendiente Fase 6 |