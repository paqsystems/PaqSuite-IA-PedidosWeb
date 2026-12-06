# Cierre I — CC PQ #29 (SP/gateway)

**Fecha:** 06/12/2026  
**Complementa:** [I-CC-PQ-28-30-38](I-CC-PQ-28-30-38-cierre-formal.md) (cierre documental previo sin Finalizado funcional #29).

---

## Finalizado (PQ)

| Campo | Valor |
|-------|--------|
| **CC** | [Control de Calidad #29](../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-29) |
| **Release** | `v1.4.0` → `develop` (PR #91 merge 06/12/2026) |
| **SPEC** | [SPEC-101-27](../../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) § CC #29 |
| **HU / TR** | [HU-101-064](../../03-historias-usuario/101-PedidosWeb/HU-101-064-adopcion-audit-sp-gateway-cc29.md) · [TR cc29](TR-SPEC-101-27-cc29-acceso-sp-agente.md) |
| **Jira** | [PIAPEDWEB-68](https://paqsystems.atlassian.net/browse/PIAPEDWEB-68) |

### Alcance cerrado

Migración por **slices A–F**: consultas, carga, catálogos/asistente, dashboard/visibilidad, integración y adopción GEN (parámetros, Excel); inventario + guard `pedidosweb:audit-business-access`; despliegue SP hasta migración **280000**.

### Evidencia

| Artefacto | Referencia |
|-----------|------------|
| F1 agente (post-slices) | [F1-CC-PQ-29-verificacion-agente-2026-12-06](F1-CC-PQ-29-verificacion-agente-2026-12-06.md) — **Aprobado con observaciones** |
| F documental | [F-CC-PQ-29-verificacion](F-CC-PQ-29-verificacion.md) — **Aprobado** 06/12/2026 |
| Smoke manual PQ | [D-CC-PQ-29-deploy-checklist-v1.4.0](D-CC-PQ-29-deploy-checklist-v1.4.0.md) §5 + validación manual entorno local 06/12/2026 |
| E2E focal CC #29 | 13/13 OK (bundle acordado) |
| Tests | `BusinessAccessAuditScannerTest` 24/24 OK |

### Observaciones no bloqueantes (deuda explícita)

1. **Gateway agente** para familias `pq_sp_pedidosweb_*` en instalaciones con `agent_id` + `client_id` — sin paridad runtime hasta contrato Framework/Agente ([D slice E](D-CC-PQ-29-slice-E-integracion.md)).
2. **PHPUnit** `PedidosWebSpVisibleClientsRepositoryTest` — alinear seed comercial en BD de test (no bloquea cierre PQ).
3. Deuda suite E2E transversal → [CC #39](../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-39).

---

## CC #30–#38 — reconfirmación PQ (06/12/2026)

Los CC **#30–#38** permanecen **Finalizado** desde Parte I **04/12/2026** ([planilla smoke](../../06-operacion/planilla-smoke-manual-cc30-38.md)).

La validación manual global del **06/12/2026** (entorno local + flujos CC #29) **reconfirma** smoke y criterios de los CC **#30–#38** sin incidencias bloqueantes reportadas por PQ.

---

## Veredicto

| CC | Estado PQ tras I |
|----|------------------|
| **#29** | **Finalizado** (06/12/2026) |
| **#30–#38** | **Finalizado** (04/12/2026; reconfirmado 06/12/2026) |