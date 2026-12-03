# SPEC-101-29 — CC #38 Importación Excel GEN-14 (PedidosWeb)

| Campo | Valor |
|-------|--------|
| **Origen** | [CC #38](../../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-38) · Epic [PIAPEDWEB-77](https://paqsystems.atlassian.net/browse/PIAPEDWEB-77) |
| **GEN** | **GEN-14** — `ExcelImportToolbar` + API `/api/v1/excel-import/batches` |
| **Estado** | En implementación (oleada 1: carga individual) |

## Problema

PedidosWeb expone importación Excel **host** (`/procesos`, `/lotes`, `guidImportacion`) con toolbar/modal propios. El SDK usa **GEN-14** (`/processes/{code}/template`, `/batches`, `batchId`). CC #31 derivó Excel aquí para evitar fork de grilla + Excel.

## Decisión CA-38-02 (contrato explícito, sin remapeo oculto)

| Aspecto | Decisión |
|---------|----------|
| API nueva UI | Rutas **GEN-14** documentadas en OpenAPI (conviven con legacy solo para historial y rollout). |
| Staging | Tablas **`pq_excel_batches`**, **`pq_excel_batch_rows`**, **`pq_excel_batch_row_errors`** (migración host). |
| Catálogo procesos | Se **reutiliza** `pq_excel_procesos` / `pq_excel_procesos_campos` (columnas legacy); el repository GEN **mapea** a DTO `ExcelImportProcess`. |
| Historial legacy | `pq_excel_importaciones*` y rutas `/lotes/*` **no** se eliminan en oleada 1; sin proxy oculto batches→lotes. |
| `batchId` vs `guidImportacion` | Son identificadores **distintos**; imports nuevos vía SDK usan solo `batchId`. |

## Alcance oleada 1

- **PEDIDO_INDIVIDUAL** en `PedidosCargaPage`: `ExcelImportToolbar` SDK; hidratación cabecera/renglones desde `onComplete.data.rows`.
- Backend: `PedidosWebSpExcelImportRepository`, handlers GEN, rutas batches.
- **Fuera:** importación masiva (`PEDIDO_MASIVO`) — oleada 2; mobile (no montar).

## Criterios de aceptación

- **CA-38-01** Carga de pedidos usa `ExcelImportToolbar` (no `ExcelImportHostToolbar`).
- **CA-38-02** Contrato batches documentado (este SPEC); sin adapter HTTP que traduzca lotes en silencio.
- **CA-38-03** Validación de negocio y enriquecimiento de filas reuse `PedidoIndividualRowResolver` / coherencia de cabecera.
- **CA-38-04** `isNativeApp()` no monta toolbar Excel.

## Referencias

- Partes: `SpExcelImportRepository`, `ExcelImportController`, `CargaDiariaPage`.
- PedidosWeb: SPEC-101-16, SPEC-101-21 (procesos host).