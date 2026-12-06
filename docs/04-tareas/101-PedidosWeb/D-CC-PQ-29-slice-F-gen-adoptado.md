# Evidencia D — CC #29 slice F — GEN adoptado

| Campo | Valor |
|-------|--------|
| **Plan** | [D1 slice F](D1-CC-PQ-29-slice-F-gen-adoptado.md) |

## Cambios de código

- `PedidosWebParameterService` — inyección opcional de `ParametroRepository`; lectura ERP vía `pq_sp_pedidosweb_parametros_list` (tipos legacy N/D mapeados en adapter).
- `PedidosWebSpExcelImportRepository` — `findActiveProcesoWithCampos`, `countStagedRowsByValidity`.
- `PedidoIndividualGenExcelImportHandler` / `PedidosWebExcelImportValidationOrchestrator` — delegan catálogo/staging al adapter SP.

## Sin migración nueva

Deploy checklist **280000** (slices A–D) + integración E sin DDL adicional. Slice F solo PHP.

## Tests (sin smoke E2E en esta corrida)

```text
php artisan test --filter=PedidosWebParameterServiceTest
php artisan test --filter=BusinessAccessAuditScannerTest
```

## Deploy

Sin pasos migrate/seed adicionales por slice F. Ver [checklist v1.4.0](D-CC-PQ-29-deploy-checklist-v1.4.0.md).