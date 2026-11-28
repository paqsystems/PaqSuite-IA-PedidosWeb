# SPEC-101-26 — Deploy único, tenancy SDK y convivencia pedidosweb2026

Jira: [PIAPEDWEB-53](https://paqsystems.atlassian.net/browse/PIAPEDWEB-53) (CC #24)

| Campo | Valor |
|-------|--------|
| **SPEC madre** | [PedidosWeb_SPEC_MVP.md](PedidosWeb_SPEC_MVP.md) |
| **Relacionado** | [SPEC-101-01-backend-base.md](SPEC-101-01-backend-base.md) · Framework SPEC-001-34 · SPEC-001-19 |
| **Estado** | **Especificado** (2026-11-27) |
| **Épica PQ** | CC #24 — modelo deploy Partes/Tango |

## Objetivo

Un **release** de frontend (Vercel) y **un release** de backend (Forge) atienden **todos** los clientes PedidosWeb MONO. El tenant se deriva de **`X-Paq-Cliente`** (header) y/o subdominio / query en la SPA; la base operativa se resuelve vía **`EMPRESAS_CONEXION`** (GEN-19 + `SqlInstalacionResolver`) sin N clones de sitio Forge por tenant.

La transición **no** reemplaza de golpe la stack legacy (`*.pedidosweb.paqsystems.com` y Forge por cliente): convive hasta smoke OK en **`*.pedidosweb2026.paqsystems.com`**.

## Pilotos

| Ambiente | Rama Git típica | Tenant inicial | URL entrada (objetivo) |
|----------|-----------------|----------------|-------------------------|
| **Preview** | `develop` | **DESARROLLO** | `https://desarrollo.pedidosweb2026.paqsystems.com` |
| **Production** | `main` | **DEMO** | `https://demo.pedidosweb2026.paqsystems.com` |

SPA compartida: `https://frontend.pedidosweb2026.paqsystems.com/?cliente={cliente}` (puente GEN-19).

API única: `https://backend.pedidosweb2026.paqsystems.com/api/v1`.

## Adopción Framework

| GEN | Rol |
|-----|-----|
| **GEN-19** | Headers, puente `bootstrapClienteFromWindow`, middleware instalación |
| **GEN-34** | `paqsuite:installation:update` por tenant en deploy |
| **GEN-35** | Cloudsmith + `forge-composer-install.sh` |
| **GEN-20** | Envelope en respuestas de infraestructura tenancy |

No copiar ritual Partes al host: consumir comandos y middleware del SDK.

## Modos de deploy (`PAQSUITE_DEPLOY_MODE`)

| Valor | Uso |
|-------|-----|
| `legacy_single_db` | **Default hoy.** Un sitio Forge = una BD fija en `.env`; middleware `ValidatePaqTenant` (allowlist). |
| `multi_instalacion` | Sitio único 2026: middleware `paqsuite.instalacion` + `paqsuite.instalacion.db`; resolver `sql` o `config`. |

## Backend — MUST

1. `PAQSUITE_INSTALACION_RESOLVER=sql` en Forge 2026 (preview/prod) cuando el diccionario esté poblado.
2. Conexión `paqsuite_central` → BD diccionario (`PAQSYSTEMS`).
3. Catálogo `config/paqsuite.php` → `instalaciones` con todos los tenants activos del manifiesto GEN-34.
4. Prioridad de middleware instalación antes de `auth:sanctum` (SDK `registerInstalacionMiddlewarePriority`).
5. GEN-13 scheduler: en `multi_instalacion`, `pedidosweb:tasks-run-due` itera tenants de `instalaciones`.

## Frontend — MUST

1. `bootstrapClienteFromWindow` en `main.tsx` **antes** del Router.
2. Subdominio `*.pedidosweb2026.paqsystems.com` → código cliente antes del bootstrap SDK.
3. `<Navigate to="/login">` conserva `location.search`.
4. Un `VITE_API_BASE_URL` por ambiente apuntando al backend 2026.

## Fuera de alcance

- Apagar Forge legacy sin checklist ([runbook tenant rollout](../06-operacion/tenant-rollout-pedidosweb2026.md)).
- Tenants **gateway** (`agent_id`+`client_id`) en el mono-backend (permanecen N-sitios).
- Bootstrap destructivo en bases ERP compartidas.

## HU / TR

- [HU-101-060](../../03-historias-usuario/101-PedidosWeb/HU-101-060-deploy-unico-pedidosweb2026.md)
- [TR-SPEC-101-26-deploy-plataforma.md](../../04-tareas/101-PedidosWeb/TR-SPEC-101-26-deploy-plataforma.md)

## Criterios de aceptación (épica)

- [ ] **CA-26-01** Preview DESARROLLO: login + health con `X-Paq-Cliente` en backend 2026 preview.
- [ ] **CA-26-02** Prod DEMO: mismo smoke en dominio 2026 prod.
- [ ] **CA-26-03** Deploy script único ejecuta migrate + `installation:update` por tenant piloto.
- [ ] **CA-26-04** Legacy sigue operativo; matriz URL documentada.
- [ ] **CA-26-05** Sin fork de middleware GEN; flags permiten rollback a `legacy_single_db`.