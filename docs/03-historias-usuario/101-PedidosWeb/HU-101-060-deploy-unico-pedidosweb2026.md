# HU-101-060 — Deploy único y tenancy pedidosweb2026

SPEC: [SPEC-101-26-deploy-unico-pedidosweb2026.md](../../05-open-spec/101-PedidosWeb/SPEC-101-26-deploy-unico-pedidosweb2026.md)

## Narrativa

Como responsable de operaciones PaqSuite, quiero **un solo deploy** de PedidosWeb (FE+BE) por release con resolución de BD por tenant, conviviendo con la stack actual hasta validar **DESARROLLO** en preview y **DEMO** en producción en dominios `pedidosweb2026`.

## Criterios de aceptación

1. Dado el backend 2026 en modo `multi_instalacion`, cuando llamo `GET /api/v1/health` con `X-Paq-Cliente: DESARROLLO` y con `DEMO`, entonces cada respuesta refleja el tenant esperado sin cruzar datos de BD.
2. Dado `https://desarrollo.pedidosweb2026.paqsystems.com`, cuando abro la SPA, entonces el login envía el header de tenant correcto sin configurar `VITE_TENANT_DEFAULT_CLIENT` en build.
3. Dado un deploy en Forge 2026, cuando termina el script de deploy, entonces se ejecutó `installation:update` para los tenants piloto sin SSH por sitio legacy.
4. Dado un usuario en `demo.pedidosweb.paqsystems.com` (legacy), cuando no migramos el tenant, entonces sigue operando hasta cutover documentado.

## Supuestos

- Filas `EMPRESAS_CONEXION` piloto existen en `PAQSYSTEMS`.
- `CLOUDSMITH_READ_TOKEN` en Forge y Vercel.