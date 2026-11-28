# PARTE R — Matriz despliegue PedidosWeb (pedidosweb2026)

Skill: [`.cursor/skills/Github-deployment-standard/SKILL.md`](../../.cursor/skills/Github-deployment-standard/SKILL.md)  
Producto: [SPEC-101-26](../05-open-spec/101-PedidosWeb/SPEC-101-26-deploy-unico-pedidosweb2026.md)  
**EMPRESAS_CONEXION:** la completa el usuario en `PAQSYSTEMS`.

## Estado relevamiento (2026-11-28)

| Recurso | Estado | Acción |
|---------|--------|--------|
| GitHub `paqsystems/PaqSuite-IA-PedidosWeb` | Existe | Ruleset PR (ver skill §8) |
| Vercel `paq-suite-ia-pedidos-web` | Existe (`prj_EhBJcWVD8zOViBAVABFmzJqAnsR7`) | Dominios 2026 + env piloto **configurados** |
| Forge `pedidosweb-paqsystems` / `-dev` | **Creados (async)** — prod sitio `3525379` | Tras `installed`: Web dir, deploy script, health, `.env`, scheduler |
| Legacy multi-sitio (`demopedidosweb`, `backankas`, …) | Convive | No eliminar sin confirmación |

### Vercel (hecho vía API)

Dominios en proyecto (verificados): `frontend.pedidosweb2026.paqsystems.com`, `pedidosweb2026.paqsystems.com`, `pedidosweb2026-dev.paqsystems.com` (rama `develop`).

`VITE_API_BASE_URL`: production → `https://pedidosweb-paqsystems.on-forge.com/api/v1`; preview → `https://pedidosweb-paqsystems-dev.on-forge.com/api/v1`.

`VITE_TENANT_DEFAULT_CLIENT`: production → `demo`; preview → `desarrollo` (el valor global `development`/`ankasdelsur` legado puede quedar para builds locales).

### Forge API (crear sitio)

Usar `type: laravel`, `domain_mode: on-forge`, `name` **sin** `.on-forge.com` (ej. `pedidosweb-paqsystems`). **No** enviar `web_directory`/`root_directory` en el POST (Forge los arma solo; rutas absolutas en create duplican paths).

Tras `status: installed`, en UI o MCP:

- `directory` = `…/current/backend/public`, `root_path` = `…/current/backend`
- Deploy script (§ abajo), health `/api/v1/health`, push-to-deploy
- `.env` desde [`environment-pedidosweb2026.multi.example.env`](../../backend/scripts/forge/environment-pedidosweb2026.multi.example.env) (prod) o [`environment-pedidosweb2026-dev.multi.example.env`](../../backend/scripts/forge/environment-pedidosweb2026-dev.multi.example.env) (preview)

## Matriz objetivo (único deploy por ambiente)

| Rama | Ambiente | Dominio FE (Vercel) | Backend Forge | Tenant piloto |
|------|----------|---------------------|---------------|---------------|
| `develop` | Preview | `pedidosweb2026-dev.paqsystems.com` + `frontend.pedidosweb2026.paqsystems.com` | `pedidosweb-paqsystems-dev.on-forge.com` → alias `backend-preview.pedidosweb2026.paqsystems.com` | **DESARROLLO** |
| `main` | Production | `pedidosweb2026.paqsystems.com` + `frontend.pedidosweb2026.paqsystems.com` | `pedidosweb-paqsystems.on-forge.com` → alias `backend.pedidosweb2026.paqsystems.com` | **DEMO** |

Entrada tenant: `https://{cliente}.pedidosweb2026.paqsystems.com` → 302 → `https://frontend.pedidosweb2026.paqsystems.com/?cliente={cliente}` (Route 53 / redirect Forge).

## Vercel (`paq-suite-ia-pedidos-web`)

| Setting | Valor |
|---------|--------|
| Root Directory | `frontend` |
| Production Branch | `main` |
| Framework | Vite |

### Variables (sin secretos en Git)

| Variable | Preview (`develop`) | Production (`main`) |
|----------|---------------------|---------------------|
| `CLOUDSMITH_READ_TOKEN` | Secret en UI | Secret en UI |
| `VITE_API_BASE_URL` | `https://pedidosweb-paqsystems-dev.on-forge.com/api/v1` | `https://pedidosweb-paqsystems.on-forge.com/api/v1` |
| `VITE_TENANT_DEFAULT_CLIENT` | `desarrollo` | `demo` |
| `VITE_DEVEXPRESS_LICENSE_KEY` | Vacía hasta que pegues LCP 26.1 | Igual |

Install Command (si hace falta):

```bash
npm config set "@paqsuite:registry" "https://npm.cloudsmith.io/paqsystems/paqsuite-sdk/" && npm config set "//npm.cloudsmith.io/paqsystems/paqsuite-sdk/:_authToken" "${CLOUDSMITH_READ_TOKEN}" && npm ci
```

Dominios a **añadir** en el proyecto (Verify → CNAME Route 53):

- `frontend.pedidosweb2026.paqsystems.com` (Production)
- `pedidosweb2026.paqsystems.com` (Production, opcional alias SPA)
- `pedidosweb2026-dev.paqsystems.com` (Preview)

## Forge (servidor `485400`, org `paqsystems`)

### Sitios a crear (nomenclatura Tango/Partes)

| Sitio | Rama Git | Health check |
|-------|----------|--------------|
| `pedidosweb-paqsystems.on-forge.com` | `main` | `https://pedidosweb-paqsystems.on-forge.com/api/v1/health` |
| `pedidosweb-paqsystems-dev.on-forge.com` | `develop` | `https://pedidosweb-paqsystems-dev.on-forge.com/api/v1/health` |

Repo: `https://github.com/paqsystems/PaqSuite-IA-PedidosWeb`  
Zero-downtime: **sí** · `web_directory`: `…/current/backend/public` · `root_directory`: `…/current/backend`  
`shared_paths`: `storage` → `storage`

### Deploy script (canónico Partes)

```bash
$CREATE_RELEASE()

cd $FORGE_RELEASE_DIRECTORY/backend
if [ -z "${CLOUDSMITH_READ_TOKEN:-}" ]; then
    export CLOUDSMITH_READ_TOKEN="$($FORGE_PHP -r 'foreach (array_slice($argv, 1) as $f) { if (!is_file($f)) { continue; } if (preg_match("/^CLOUDSMITH_READ_TOKEN=(.*)$/m", file_get_contents($f), $m)) { echo trim($m[1], "\x22\x27 \r\n"); exit(0); } }' "$FORGE_RELEASE_DIRECTORY/.env" "$FORGE_SITE_PATH/.env" ".env")"
fi
bash scripts/forge-composer-install.sh
$FORGE_PHP artisan optimize
$FORGE_PHP artisan storage:link
if [ -f "$FORGE_RELEASE_DIRECTORY/scripts/forge/post-deploy.sh" ]; then
  bash "$FORGE_RELEASE_DIRECTORY/scripts/forge/post-deploy.sh"
else
  echo "ERROR: falta scripts/forge/post-deploy.sh" >&2
  exit 1
fi

$ACTIVATE_RELEASE()

$RESTART_QUEUES()
```

Post-deploy en repo: [`scripts/forge/post-deploy.sh`](../../scripts/forge/post-deploy.sh) → [`backend/scripts/forge/deploy-pedidosweb-unified.sh`](../../backend/scripts/forge/deploy-pedidosweb-unified.sh).

### Environment

Plantilla: [`backend/scripts/forge/environment-pedidosweb2026.multi.example.env`](../../backend/scripts/forge/environment-pedidosweb2026.multi.example.env).

| Preview | `PAQSUITE_INSTALL_TENANTS=DESARROLLO` |
| Production | `PAQSUITE_INSTALL_TENANTS=DEMO` |

**No** usar `PAQSUITE_CLIENTE` fijo en multi_instalacion (salvo CLI puntual).

Integraciones obligatorias por sitio:

- [ ] Laravel Scheduler (minutely `schedule:run` en `current/backend/artisan`)
- [ ] Health check `/api/v1/health`
- [ ] Dominio alias `backend(.|-preview).pedidosweb2026.paqsystems.com` + SSL

## Route 53

| Registro | Destino |
|----------|---------|
| CNAME `frontend.pedidosweb2026` | Vercel (valor de verificación) |
| CNAME `pedidosweb2026` / `pedidosweb2026-dev` | Vercel |
| CNAME `backend.pedidosweb2026` | Forge prod |
| CNAME `backend-preview.pedidosweb2026` | Forge dev |
| Wildcard `*.pedidosweb2026` | Redirect 302 a `frontend…?cliente=` (regla Forge/nginx o ALB) |

## Smoke (post alta)

```bash
curl -s -H "X-Paq-Cliente: DESARROLLO" https://pedidosweb-paqsystems-dev.on-forge.com/api/v1/health
curl -s -H "X-Paq-Cliente: DEMO" https://pedidosweb-paqsystems.on-forge.com/api/v1/health
```

Navegador: `https://frontend.pedidosweb2026.paqsystems.com/?cliente=demo` (prod) o `desarrollo` (preview).

## Pendiente manual (usuario)

1. Poblar `EMPRESAS_CONEXION` (`DESARROLLO`, `DEMO`, …) — **vos**.
2. `CLOUDSMITH_READ_TOKEN` + credenciales `DB_*` / central en **ambos** Forge (Vercel token ya existe).
3. Cuando el sitio Forge pase a **installed**: pegar deploy script, Environment, scheduler, alias SSL `backend(.|-preview).pedidosweb2026.paqsystems.com`.
4. Route 53: CNAMEs a Vercel/Forge si aún no apuntan a los hostnames 2026.
5. No borrar sitios legacy hasta [tenant-rollout-pedidosweb2026.md](tenant-rollout-pedidosweb2026.md).