# Plan de implementación — CC #29 slice B — Carga

Jira: [PIAPEDWEB-68](https://paqsystems.atlassian.net/browse/PIAPEDWEB-68)

| Campo | Valor |
|-------|--------|
| **TR** | [TR-SPEC-101-27-cc29-acceso-sp-agente](TR-SPEC-101-27-cc29-acceso-sp-agente.md) § slice B |
| **HU** | [HU-101-064-adopcion-audit-sp-gateway-cc29](../../03-historias-usuario/101-PedidosWeb/HU-101-064-adopcion-audit-sp-gateway-cc29.md) |
| **D1 global** | [D1-PLAN-CC-PQ-29](D1-PLAN-CC-PQ-29.md) |
| **Visibilidad** | Reutiliza A-0 (`pq_sp_pedidosweb_assert_commercial_profile` / visible clientes) donde aplique |
| **Estado** | **Slice B completo (B-1…B-6)** — 05/12/2026 |

## Alcance

Migrar lecturas y persistencia de **carga de comprobantes** desde Eloquent/Query Builder hacia adapters SP (`PedidosWebSpCaller`), sin cambiar contratos API, envelopes ni reglas de negocio en PHP (totales, permisos, mail, visibilidad previa al SP).

**Superficies TR:** `PedidoService`, `PedidoDetalleRepository`, `CabeceraInicialService`, `ComprobanteGrabacionValidator`.

**Fuera de este slice:** catálogos asistente/artículos (slice C), dashboard (D).

**Contrato funcional pantalla (SoT programador):** [TR-SPEC-101-10-pantalla-carga.md](TR-SPEC-101-10-pantalla-carga.md) §5 (API, permisos `pw_*`, capa SP §5.3).

## Decisiones D1 (slice B)

| ID | Decisión |
|----|----------|
| **B-01** | Visibilidad comercial antes del SP en PHP (`PedidosWebVisibilityGuard`) cuando el contrato lo exija (cabecera inicial por cliente). |
| **B-02** | Validaciones de negocio de grabación (`ComprobanteGrabacionValidator`, totales, estados) permanecen en PHP; el SP valida existencia/habilitación de FKs cuando el validator migre a SP. |
| **B-03** | Transacciones de grabación: un SP transaccional por operación atómica o secuencia SP documentada dentro de `SqlServerIsolation::transaction` — no mezclar Eloquent write en el mismo camino migrado. |
| **B-04** | Gateway agente: gap Framework; adapters sqlsrv locales en D. |

## Sub-slices

| # | Entregable | SP / adapter | Estado |
|---|------------|--------------|--------|
| **B-1** | Catálogos referenciales carga (`listPerfiles`, `listCondicionesVenta`, `listTransportes`, `listListasPrecios`, `listDireccionesEntrega`) | `pq_sp_pedidosweb_carga_*_list` · `PedidosWebSpCargaCatalogoRepository` | **D** — [evidencia](D-CC-PQ-29-slice-B-1-carga-catalogos-sp.md) |
| **B-2** | Cabecera inicial por cliente (`buildForCliente` lectura maestro) | `pq_sp_pedidosweb_cabecera_inicial_cliente_get` · `PedidosWebSpCabeceraInicialRepository` | **D** — [evidencia](D-CC-PQ-29-slice-B-2-cabecera-inicial-cliente-sp.md) |
| **B-3** | `ComprobanteGrabacionValidator` lecturas FK | `pq_sp_pedidosweb_grabacion_cabecera_refs_check` · `PedidosWebSpGrabacionValidacionRepository` | **D** — [evidencia](D-CC-PQ-29-slice-B-3-grabacion-validacion-refs-sp.md) |
| **B-4** | Lectura comprobante (`PedidoRepository::find*`) | `pq_sp_pedidosweb_pedido_*_get/list` · `PedidosWebSpPedidoReadRepository` | **D** — [evidencia](D-CC-PQ-29-slice-B-4-pedido-read-sp.md) |
| **B-5** | Alta/edición/baja cabecera y detalle | `pq_sp_pedidosweb_pedido_*` write · `PedidosWebSpPedidoWriteRepository` | **D** — [evidencia](D-CC-PQ-29-slice-B-5-pedido-write-sp.md) |
| **B-6** | `PedidoService` orquestación sin Eloquent residual en rutas migradas | nro_visible + cierre presupuesto SP · reload mail | **D** — [evidencia](D-CC-PQ-29-slice-B-6-pedido-service-sp-wiring.md) |

Cada sub-slice: SQL + migración deploy + repo + service + tests + inventario + doc `D-CC-PQ-29-slice-B-*`.

## Tests mínimos por oleada

```text
php artisan test --filter=PedidosWebSpCargaCatalogoRepositoryTest
php artisan test --filter=CabeceraInicialServicePerfilTest
php artisan test --filter=PedidoServiceTest
php artisan test --filter=BusinessAccessAuditScannerTest
```

## Gateway

Sin operación agente genérica para `pq_pedidosweb_*` — gap explícito (igual slice A).