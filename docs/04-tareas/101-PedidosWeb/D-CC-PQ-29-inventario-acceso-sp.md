# Evidencia D — CC #29 — Inventario de acceso SP/gateway

Jira: [PIAPEDWEB-68](https://paqsystems.atlassian.net/browse/PIAPEDWEB-68)

| Campo | Valor |
|-------|--------|
| **TR** | [TR-SPEC-101-27-cc29-acceso-sp-agente](TR-SPEC-101-27-cc29-acceso-sp-agente.md) |
| **D1** | [D1-PLAN-CC-PQ-29](D1-PLAN-CC-PQ-29.md) |
| **Comando** | `php artisan pedidosweb:audit-business-access --json` |
| **Fecha** | 01/12/2026 |
| **Resultado** | 258 accesos identificados; 208 requieren revisión; 50 clasificados como infraestructura permitida o adapter SP |

## Criterio del inventario

El comando busca en `backend/app` los patrones:

- `DB::table()`;
- `DB::select()`;
- `DB::statement()`;
- `Model::query()`;
- `whereIn()`.

Cada hallazgo queda clasificado como:

- `review`: acceso que debe migrarse o justificarse;
- `spAdapter`: adapter que ya ejecuta un contrato SP;
- `allowedInfrastructure`: plumbing de tenancy, SQL auxiliar o bootstrap
  permitido por la TR.

La clasificación es una señal de auditoría, no una aprobación automática. Cada
hallazgo de dominio debe cruzarse con la matriz SP/gateway antes de cerrar el
CC.

## Hallazgos principales

| Familia | Archivos observados | Estado |
|---------|---------------------|--------|
| Consultas (slice A) | Servicios CC29 → `Repositories/Sp/*` (incl. `ConsultaListadoService` listados comprobante) | **Migrado slice A** — ver filas A-1…A-7 |
| Carga | `PedidoService`, `PedidoDetalleRepository`, `CabeceraInicialService`, `ComprobanteGrabacionValidator` | Requieren contrato SP transaccional |
| Catálogos/asistente | `ArticuloRepository`, `ArticuloCargaLookupService`, `CargaAsistente/*`, parámetros | Requieren adapter compartido |
| Visibilidad API (slice D-2) | `VisibilityDataService` → `PedidosWebSpVisibilityDataRepository` | **Migrado** — [D D-2](D-CC-PQ-29-slice-D-2-visibility-api-sp.md) |
| Integración ERP (slice E) | `PedidosWebSpIntegracion*Repository` + fachadas maestros/transacciones/export | **Consolidado** — [D E](D-CC-PQ-29-slice-E-integracion.md); gap gateway documentado |
| Logs integración (slice 0) | `LogIntegracionService` → `PedidosWebSpLogIntegracionRepository` | **Migrado** — ver [D slice](D-CC-PQ-29-slice-log-integracion-sp.md) |
| Deuda (slice A-1) | `DeudaConsultaService` → `PedidosWebSpDeudaConsultaRepository` | **Migrado** — [D A-1](D-CC-PQ-29-slice-A-1-deuda-sp.md) |
| Cheques (slice A-2) | `ChequesConsultaService` → `PedidosWebSpChequesConsultaRepository` | **Migrado** — [D A-2](D-CC-PQ-29-slice-A-2-cheques-sp.md) |
| Historial ventas (slice A-3) | `HistorialVentasConsultaService` → `PedidosWebSpHistorialVentasConsultaRepository` | **Migrado** — [D A-3](D-CC-PQ-29-slice-A-3-historial-ventas-sp.md) |
| Stock (slice A-4) | `StockConsultaService` → `PedidosWebSpStockConsultaRepository` | **Migrado** — [D A-4](D-CC-PQ-29-slice-A-4-stock-sp.md) |
| Comprobantes listado (slice A-5) | `ConsultaListadoService` (ingresados/pendientes/presupuesto) → `PedidosWebSpComprobanteConsultaRepository` | **Migrado** — [D A-5](D-CC-PQ-29-slice-A-5-comprobante-sp.md) |
| Detalle pedidos (slice A-6) | `DetallePedidosConsultaService` → `PedidosWebSpDetallePedidosConsultaRepository` | **Migrado** — [D A-6](D-CC-PQ-29-slice-A-6-detalle-pedidos-sp.md) |
| Limpieza slice A (A-7) | Eliminado `ConsultaRepository` Eloquent; sin `mapComprobanteItem` en `ConsultaListadoService` | **Hecho** — [D A-7](D-CC-PQ-29-slice-A-7-limpieza-consulta-repository.md) |
| Carga catálogos (slice B-1) | `CabeceraInicialService` listados → `PedidosWebSpCargaCatalogoRepository` | **Migrado** — [D B-1](D-CC-PQ-29-slice-B-1-carga-catalogos-sp.md) |
| Cabecera inicial cliente (slice B-2) | `CabeceraInicialService::buildForCliente` → `PedidosWebSpCabeceraInicialRepository` | **Migrado** — [D B-2](D-CC-PQ-29-slice-B-2-cabecera-inicial-cliente-sp.md) |
| Validación refs grabación (slice B-3) | `ComprobanteGrabacionValidator` → `PedidosWebSpGrabacionValidacionRepository` | **Migrado** — [D B-3](D-CC-PQ-29-slice-B-3-grabacion-validacion-refs-sp.md) |
| Lectura comprobante carga (slice B-4) | `PedidoRepository::findWithDetalle` / `findByCodPedido` (sin lock) → `PedidosWebSpPedidoReadRepository` | **Migrado** — [D B-4](D-CC-PQ-29-slice-B-4-pedido-read-sp.md) |
| Grabación cabecera/detalle (slice B-5) | `PedidoRepository` / `PedidoDetalleRepository` writes → `PedidosWebSpPedidoWriteRepository` | **Migrado** — [D B-5](D-CC-PQ-29-slice-B-5-pedido-write-sp.md) |
| Orquestación carga (slice B-6) | `PedidoService` sin query directa a `pq_pedidosweb_pedidoscabecera`; nro_visible/cierre SP | **Migrado** — [D B-6](D-CC-PQ-29-slice-B-6-pedido-service-sp-wiring.md) |
| Artículo unitario (slice C-1) | `ArticuloRepository` → `PedidosWebSpArticuloRepository` | **Migrado** — [D C-1](D-CC-PQ-29-slice-C-1-articulo-repository-sp.md) |
| Dashboard operativo (slice D-1) | `DashboardOperativoService` → `PedidosWebSpDashboardRepository` | **Migrado** — [D D-1](D-CC-PQ-29-slice-D-1-dashboard-sp.md) |
| GEN | `PedidosWebGenCapabilitiesServiceProvider` | Mantener bindings del SDK; no duplicar |

## Decisión de implementación

El inventario y el guard quedan implementados para impedir que la auditoría
dependa de una inspección manual no reproducible. Los 208 hallazgos de revisión
no se convierten automáticamente en `DB::statement()` ni en operaciones
gateway inventadas: cada familia requiere contrato SP, resultsets y operación
de agente disponibles.

## Resultado

## Evidencia E

Comandos ejecutados:

```text
php -l app/Support/PedidosWeb/BusinessAccessAuditScanner.php
php -l app/Console/Commands/AuditPedidosWebBusinessAccessCommand.php
php artisan test --filter=BusinessAccessAuditScannerTest
php artisan pedidosweb:audit-business-access --json
```

Resultado:

- Sintaxis PHP: OK.
- `BusinessAccessAuditScannerTest`: **2 tests, 2 assertions, PASS**.
- Auditoría reproducible: **258** hallazgos; **208** requieren revisión;
  **50** clasificados como infraestructura/adapters SP.
- No se ejecutaron migraciones, seeds, bootstrap destructivo ni consultas de
  escritura contra la base configurada.

## Veredicto técnico

**Pendiente de revisión / no apto para cierre funcional:** la evidencia
confirma el gap de adopción de SP en dominio PedidosWeb. El CC no puede pasar a
`Finalizado` mientras las familias de dominio no tengan contratos SP/gateway y
evidencia local/agente. El guard implementado evita que el gap quede oculto en
revisiones futuras.
