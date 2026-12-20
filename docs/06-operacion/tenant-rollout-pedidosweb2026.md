# Rollout tenants — pedidosweb2026 (Fase 6)

After **DEMO** prod estable y **DESARROLLO** preview OK.

## Orden sugerido

1. QUENTO  
2. EXPCOLOR  
3. LACAPOL  
4. ANKAS (validar BD ERP compartida; sin bootstrap destructivo)

## Checklist por tenant

- [ ] Fila `EMPRESAS_CONEXION` (`cliente`, `proyecto=pedidosweb`) en `PAQSYSTEMS`
- [ ] Entrada en `config/paqsuite.php` → `instalaciones`
- [ ] `php artisan paqsuite:installation:update --cliente={TENANT} --proyecto=pedidosweb --non-interactive`
- [ ] `paqsuite:installation:status` sin errores
- [ ] Smoke: login en `https://{slug}.pedidosweb2026.paqsystems.com`
- [ ] Comunicación usuarios + ventana
- [ ] (Opcional) redirect 301 legacy → 2026
- [ ] Apagar sitio Forge legacy **solo** con aprobación explícita

## Exclusiones

Tenants con **gateway** (`agent_id` + `client_id`): permanecen en Forge dedicado hasta SPEC agente.