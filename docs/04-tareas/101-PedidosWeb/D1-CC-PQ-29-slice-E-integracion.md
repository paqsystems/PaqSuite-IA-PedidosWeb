# Plan de implementación — CC #29 slice E — Integración ERP

Jira: [PIAPEDWEB-68](https://paqsystems.atlassian.net/browse/PIAPEDWEB-68)

| Campo | Valor |
|-------|--------|
| **TR** | [TR-SPEC-101-27-cc29-acceso-sp-agente](TR-SPEC-101-27-cc29-acceso-sp-agente.md) § slice E |
| **Estado** | **Cerrado** — 05/12/2026 |

## Alcance

Consolidar adapters de **integración** (maestros GEN-36, transacciones, export comprobantes, logs) en `Repositories/Sp`, conservando contratos SP existentes y documentando el **gap gateway** agente.

**Sin** reescritura de handlers, motor GEN-36 ni scripts SP de instalación (ya desplegados por TR-22/23/25).

## Superficies

| Superficie | Adapter SP | Fachada legacy |
|------------|------------|----------------|
| Maestros `apply` / `finalize` | `PedidosWebSpIntegracionMaestroRepository` | `MaestroSpRepository` |
| Transacciones `apply` / `finalize` | `PedidosWebSpIntegracionTransaccionRepository` | `TransaccionSpRepository` |
| Export `GET integracion/comprobantes` | `PedidosWebSpIntegracionExportComprobantesRepository` | `StoredProcedureExportComprobantesRepository` |
| Logs integración | `PedidosWebSpLogIntegracionRepository` | `LogIntegracionService` (slice 0) |

Ejecución dinámica: `PedidosWebSpCaller::callProcedurePositional` (whitelist nombre `^[A-Za-z0-9_]+$`, parámetros ligados).

## Gateway agente

| Modo | Estado |
|------|--------|
| SQL local (`sqlsrv` sin agente) | **Operativo** — adapters anteriores |
| Agente-gateway (`agent_id` + `client_id`) | **Gap** — sin contrato Framework para familia `pq_sp_integracion_*` / dominio `pq_pedidosweb_*`; matriz en [evidencia D](D-CC-PQ-29-slice-E-integracion.md) |

No inventar envío de SQL libre al agente.

## Contratos (referencia)

- Maestros: `config/integracion_maestros.php` → claves `apply` / `finalize`
- Transacciones: `config/integracion_transacciones.php`
- Export: `pq_sp_integracion_export_comprobantes_list`
- Logs: `pq_sp_pedidosweb_log_integracion_*` (migración 2026_12_04_100000)

## Checklist E

- [x] Repositorios SP bajo `Repositories/Sp`
- [x] Fachadas sin `DB::select` directo
- [x] Registro en `PedidosWebGenCapabilitiesServiceProvider`
- [x] Tests unitarios adapter + auditoría
- [x] Matriz gateway documentada
- [ ] Smokes integración — **diferidos** (cierre CC #29)