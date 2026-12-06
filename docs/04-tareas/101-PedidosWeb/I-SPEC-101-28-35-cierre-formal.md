# Cierre I — SPEC-101-28 … SPEC-101-35 (oleada SDK CC #31–#35)

**Fecha unificación:** 04/12/2026  
**Alcance pedido:** Parte **I** del dispatcher sobre numeración de producto **SPEC-101-28** a **SPEC-101-35**.

---

## Ejecutados (unificados al principal)

| SPEC update (eliminado) | CC | GEN | Destino documental | HU / TR promovidos |
|-------------------------|-----|-----|-------------------|-------------------|
| `SPEC-101-28-cc31-carga-pedidos-sdk-update` | #31 | 11 | [SPEC-101-10](../../05-open-spec/101-PedidosWeb/SPEC-101-10-pantalla-carga.md) · [SPEC-101-27](../../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) | [HU-101-066](../../03-historias-usuario/101-PedidosWeb/HU-101-066-adopcion-sdk-carga-grillas-cc31.md) · [TR-101-28](../TR-SPEC-101-28-cc31-carga-pedidos-sdk.md) |
| `SPEC-101-29-cc32-smart-capture-sdk-update` | #32 | 03 | [SPEC-101-19](../../05-open-spec/101-PedidosWeb/SPEC-101-19-asistente-carga-ia-mutaciones.md) · SPEC-101-27 | [HU-101-067](../../03-historias-usuario/101-PedidosWeb/HU-101-067-adopcion-sdk-smart-capture-cc32.md) · [TR-101-29](../TR-SPEC-101-29-cc32-smart-capture-sdk.md) |
| `SPEC-101-30-cc33-parametros-sdk-update` | #33 | 10 | SPEC-101-27 · [integracion-framework-sdk](../../01-arquitectura/integracion-framework-sdk.md) | [HU-101-068](../../03-historias-usuario/101-PedidosWeb/HU-101-068-adopcion-sdk-parametros-cc33.md) · [TR-101-30](../TR-SPEC-101-30-cc33-parametros-sdk.md) |
| `SPEC-101-31-cc34-emission-designer-sdk-update` | #34 | 15 | [SPEC-001-06](../../05-open-spec/001-Generaliddes/SPEC-001-06-emision.md) · SPEC-101-27 | [HU-101-069](../../03-historias-usuario/101-PedidosWeb/HU-101-069-adopcion-sdk-emission-designer-cc34.md) · [TR-101-31](../TR-SPEC-101-31-cc34-emission-designer-sdk.md) |
| `SPEC-101-32-cc35-tareas-programadas-sdk-update` | #35 | 13 | [SPEC-001-09](../../05-open-spec/001-Generaliddes/SPEC-001-09-tareas-programadas.md) · SPEC-101-27 | [HU-101-070](../../03-historias-usuario/101-PedidosWeb/HU-101-070-adopcion-sdk-tareas-programadas-cc35.md) · [TR-101-32](../TR-SPEC-101-32-cc35-tareas-programadas-sdk.md) |

**Evidencia funcional:** smokes batch OK 04/12/2026 — [planilla-smoke-manual-cc30-38.md](../../06-operacion/planilla-smoke-manual-cc30-38.md) §6–§8. Partes F/F1 por CC en `F-CC-PQ-31` … `F-CC-PQ-35`.

**Control de Calidad:** CC **#31–#35** → **Finalizado** (Parte I 04/12/2026). Residual documental CC #19 (emisión desde consultas) y `SPEC-001-06-emision-update` (CC #19) siguen abiertos.

**Jira:** sin transición de columna (acuerdo usuario); issues PIAPEDWEB-70…72 y derivados quedan comentables con puntero a este I.

---

## Inhibidos en el rango 101-33 … 101-35

| Referencia | Motivo |
|------------|--------|
| **SPEC-101-33** | No existe en repo (CC **#36** chat/BYOK — otro trazado). |
| **SPEC-101-34** | No existe (CC **#37**). |
| **SPEC-101-35** | No existe (CC **#38** unificado vía [I-CC-PQ-28-30-38](I-CC-PQ-28-30-38-cierre-formal.md), no numeración 101-35). |

CC **#28**, **#30**, **#38** y documental **#29**: ver [I-CC-PQ-28-30-38](I-CC-PQ-28-30-38-cierre-formal.md).

---

## Archivos `*-update` eliminados (este I)

- `docs/05-open-spec/updates/101-PedidosWeb/SPEC-101-28-cc31-*.md`
- `docs/05-open-spec/updates/101-PedidosWeb/SPEC-101-29-cc32-*.md`
- `docs/05-open-spec/updates/101-PedidosWeb/SPEC-101-30-cc33-*.md`
- `docs/05-open-spec/updates/101-PedidosWeb/SPEC-101-31-cc34-*.md`
- `docs/05-open-spec/updates/101-PedidosWeb/SPEC-101-32-cc35-*.md`
- HU/TR homólogos en `docs/03-historias-usuario/updates/101-PedidosWeb/` y `docs/04-tareas/updates/101-PedidosWeb/` (10 archivos).

---

## Veredicto Parte I

**SPEC-101-28, 101-29 (cc32), 101-30, 101-31, 101-32:** **Finalizado (Parte I 04/12/2026).**  
**SPEC-101-33, 101-34, 101-35:** **inhibidos** (ver tabla).  
**Desplegado** Jira — solo Parte **N** al PR `develop`.