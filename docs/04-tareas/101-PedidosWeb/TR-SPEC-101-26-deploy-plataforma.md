# TR-SPEC-101-26 — Cableado plataforma deploy único

HU: [HU-101-060](../../03-historias-usuario/101-PedidosWeb/HU-101-060-deploy-unico-pedidosweb2026.md)

## Alcance técnico

| Capa | Entregable |
|------|------------|
| BE | `PAQSUITE_DEPLOY_MODE`, stack middleware, `paqsuite_central`, extensión `instalaciones`, comando tasks multi-tenant |
| FE | `pedidosWebClienteBootstrap`, `main.tsx`, `AppRoutes` search, `.env.example` |
| Ops | `runbook-deploy-pedidosweb-2026.md`, `infra-pedidosweb2026.md`, `forge/deploy-pedidosweb-unified.sh`, SQL seed diccionario |
| Tests | PHPUnit stack middleware + validación allowlist case-insensitive |

## API / contrato

Sin cambio de endpoints. Health sin middleware tenant (ruta actual).

## Variables `.env`

Ver [`backend/.env.example`](../../../backend/.env.example) sección «Deploy único 2026».

## Verificación

- `php artisan test --filter HealthCheck`
- `php artisan test --filter PaqTenant`
- Smoke manual URLs 2026 (runbook).

## Estado

**Implementado** (código host; infra DNS/Forge = ops humano según runbook).