# Cierre I — CC PQ #28, #30, #38 (+ documental #29)

**Fecha:** 04/12/2026  
**Complementa:** [I-SPEC-101-28-35](I-SPEC-101-28-35-cierre-formal.md) (CC #31–#35).

---

## Unificados y Finalizado (PQ)

| CC | Update eliminado | Destino | HU / TR promovidos |
|----|------------------|---------|-------------------|
| **#28** | `SPEC-101-27-cc28-shell-menu-footer-update` | [SPEC-101-27](../../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) · [SPEC-101-09](../../05-open-spec/101-PedidosWeb/SPEC-101-09-frontend-base.md) | [HU-101-071](../../03-historias-usuario/101-PedidosWeb/HU-101-071-shell-menu-footer-cc28.md) · [TR cc28](TR-SPEC-101-27-cc28-shell-menu-footer.md) |
| **#30** | `SPEC-101-27-cc30-informes-sdk-update` | [SPEC-101-11](../../05-open-spec/101-PedidosWeb/SPEC-101-11-consultas-ui.md) · SPEC-101-27 | [HU-101-065](../../03-historias-usuario/101-PedidosWeb/HU-101-065-adopcion-sdk-informes-cc30.md) · [TR cc30](TR-SPEC-101-27-cc30-informes-sdk.md) |
| **#38** | `SPEC-101-29-cc38-excel-import-sdk-update` | [SPEC-101-16](../../05-open-spec/101-PedidosWeb/SPEC-101-16-importacion-pedido-individual-excel.md) · [SPEC-101-10](../../05-open-spec/101-PedidosWeb/SPEC-101-10-pantalla-carga.md) | Oleada 1 GEN-14 — TR existente [TR-16b](TR-SPEC-101-16-importacion-excel-pantalla-carga.md) / [HU-101-030](../../03-historias-usuario/101-PedidosWeb/HU-101-030-importacion-excel-pantalla-carga.md) |

**Obs. CC #28:** expansión visual del menú queda trazada al **Framework** (`MenuSidebar`); el host aporta cableado, `labelKey`, pie sin tenant duplicado y parches de navegación (ver código `ShellLayout` / rutas). Smoke visual no bloqueó cierre documental.

**Obs. CC #38:** oleada 1 **PEDIDO_INDIVIDUAL**; `PEDIDO_MASIVO` y mobile quedan fuera. Histórico legacy `/lotes` coexist sin proxy oculto.

**Evidencia:** [planilla-smoke-manual-cc30-38.md](../../06-operacion/planilla-smoke-manual-cc30-38.md) §5 (informes), §9 (Excel). F: `F-CC-PQ-30`, commits `feat(cc38)`.

---

## CC #29 — Parte I documental sin Finalizado PQ

| Campo | Valor |
|-------|--------|
| Update eliminado | `SPEC-101-27-cc29-acceso-sp-agente-update` |
| Destino | SPEC-101-27 § auditoría SP |
| HU / TR | [HU-101-064](../../03-historias-usuario/101-PedidosWeb/HU-101-064-adopcion-audit-sp-gateway-cc29.md) · [TR cc29](TR-SPEC-101-27-cc29-acceso-sp-agente.md) |
| **PQ** | Permanece **Pendiente / Verificando** — [F-CC-PQ-29](F-CC-PQ-29-verificacion.md): F1 **no aprobado** (258 hallazgos SP/gateway) |

No se marca CC #29 como **Finalizado** hasta cerrar slices de migración acordados en la TR.

---

## Archivos `*-update` eliminados (este I)

- SPEC: `SPEC-101-27-cc28-*`, `SPEC-101-27-cc29-*`, `SPEC-101-27-cc30-*`, `SPEC-101-29-cc38-*`
- HU/TR homólogos en `updates/101-PedidosWeb/` (10 archivos).

---

## Veredicto

| CC | Estado PQ tras I |
|----|------------------|
| #28, #30, #38 | **Finalizado** (04/12/2026) |
| #29 | **Pendiente** (documental unificado; cierre funcional abierto) |