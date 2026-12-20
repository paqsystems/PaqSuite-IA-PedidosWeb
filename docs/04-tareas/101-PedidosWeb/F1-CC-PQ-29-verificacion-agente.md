# Verificación del agente — CC #29

Jira: [PIAPEDWEB-68](https://paqsystems.atlassian.net/browse/PIAPEDWEB-68)

## Resultado

**No aprobado para cierre funcional.**

## Evidencia revisada

- [SPEC-101-27-cc29-acceso-sp-agente-update](../../05-open-spec/updates/101-PedidosWeb/SPEC-101-27-cc29-acceso-sp-agente-update.md)
- [HU-101-064-cc29-acceso-sp-agente-update](../../03-historias-usuario/updates/101-PedidosWeb/HU-101-064-cc29-acceso-sp-agente-update.md)
- [TR-SPEC-101-27-cc29-acceso-sp-agente-update](../updates/101-PedidosWeb/TR-SPEC-101-27-cc29-acceso-sp-agente-update.md)
- [D1-PLAN-CC-PQ-29](D1-PLAN-CC-PQ-29.md)
- [D-CC-PQ-29-inventario-acceso-sp](D-CC-PQ-29-inventario-acceso-sp.md)
- `backend/app/Support/PedidosWeb/BusinessAccessAuditScanner.php`
- `backend/app/Console/Commands/AuditPedidosWebBusinessAccessCommand.php`
- `backend/tests/Unit/Support/PedidosWeb/BusinessAccessAuditScannerTest.php`

## Hallazgos críticos

- El inventario detecta **208** accesos que requieren revisión/migración.
- Las consultas y grabaciones de dominio no tienen en este repositorio un
  contrato SP/gateway completo para poder afirmar compatibilidad con agente.
- El SDK instalado sí provee adapters DualPath para capacidades GEN, pero eso no
  cubre automáticamente las tablas de dominio `pq_pedidosweb_*`.
- No se debe inventar una operación gateway ni mantener Query Builder bajo un
  adapter con nombre SP.

## Advertencias

- La clasificación estática es un guard y no reemplaza la revisión semántica de
  cada operación.
- El conteo incluye comandos de provisión y otras superficies que deben
  distinguirse de runtime en la siguiente iteración del inventario.
- No se ejecutó prueba contra una instalación real en modo agente porque no hay
  contrato/endpoint de agente de dominio disponible en este repo.

## Tests

- `php -l app/Support/PedidosWeb/BusinessAccessAuditScanner.php` — OK.
- `php -l app/Console/Commands/AuditPedidosWebBusinessAccessCommand.php` — OK.
- `php artisan test --filter=BusinessAccessAuditScannerTest` — **2 passed**.
- `php artisan pedidosweb:audit-business-access --json` — inventario generado.
- No se ejecutaron operaciones destructivas ni tests que requieran escribir en la
  base definida en `backend/.env`.

## Pendientes

1. Definir y desplegar, en el contrato Framework/Agent correspondiente, los SP
   de consultas, carga, catálogos, dashboard y visibilidad.
2. Implementar los adapters local/gateway por familia.
3. Agregar pruebas de equivalencia SQL local versus gateway real/fake.
4. Repetir la auditoría con alcance runtime separado de comandos de instalación.
5. Ejecutar smoke manual completo antes del cierre del conjunto de CC.

## Recomendación final

Mantener CC #29 abierto en **Verificando / Pendiente de Revisión**. No iniciar
CC #30 hasta que el usuario decida cómo proveer los contratos SP/gateway de
dominio y se complete la evidencia faltante.
