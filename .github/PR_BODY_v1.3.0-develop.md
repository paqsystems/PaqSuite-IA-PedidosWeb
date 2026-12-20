## Summary

- **SPEC-101-25 — Export comprobantes ERP:** `GET /api/v1/integracion/comprobantes` (auth integración, envelope GEN-20, paginación por cabecera, SP `pq_sp_integracion_export_comprobantes_list`, mapper, OpenAPI, tests PHPUnit + Postman en `docs/06-operacion/postman/`). Cierre F1/F documentado.
- **v1.3.0 carry:** GEN-37 schemas emisión / `clienteCodigo`, GEN-13 (backups/tareas), bumps SDK, CC PQ #20/#22, asistente carga y E2E asociados (commits previos de la rama).

## Deploy (Preview / Forge)

- `composer install` + deploy habitual GEN-34 si aplica.
- **SQL obligatorio export:** `php backend/scripts/deploy-integracion-export-sqlserver.php` en cada BD empresa (CREATE OR ALTER SP; sin migración Laravel nueva para este GEN).
- Smoke: Postman **PedidosWeb - Export comprobantes** o `php artisan test --filter=IntegracionExport`.
- Usuario integración: `php artisan paqsuite:provision-integracion-user --codigo=integracion.erp.mvp` si falta login/token.

## Test plan

- [ ] `php artisan test --filter=IntegracionExport`
- [ ] `php artisan test tests/Feature/OpenApiDocumentationTest.php`
- [ ] Postman: Auth + carpeta Export (éxito) contra Preview
- [ ] GEN-13 / tareas programadas si el entorno usa backups (regresión smoke acordada en rama)

## Trazabilidad

- SPEC: `docs/05-open-spec/101-PedidosWeb/SPEC-101-25-exportacion-comprobantes-erp.md`
- Jira: PIAPEDWEB-54 / 58 / 59 (Finalizado en markdown)