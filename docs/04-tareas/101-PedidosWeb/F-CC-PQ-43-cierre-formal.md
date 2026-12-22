# Cierre F — CC PQ #43 — Carga pedidos: catálogo precarga vs búsqueda remota

## Alcance

Verificación **F1 + F** sobre **CC43-01** (parámetro **Búsqueda remota de artículos en carga de pedidos**; rama web sin precarga masiva).

| Artefacto | Ruta |
|-----------|------|
| SPEC-update | [SPEC-101-10-update-cc-pq-43](../../05-open-spec/101-PedidosWeb/SPEC-101-10-update-cc-pq-43-2026-12-22-carga-articulos-catalogo-remoto.md) |
| HU | [HU-101-076](../../03-historias-usuario/101-PedidosWeb/HU-101-076-carga-articulos-busqueda-remota-cc43.md) |
| TR | [TR-SPEC-101-10-cc43](TR-SPEC-101-10-cc43-carga-articulos-busqueda-remota.md) |
| F1 | [F1-VERIFICACION-CC-PQ-43](F1-VERIFICACION-CC-PQ-43-carga-articulos-busqueda-remota.md) |
| D1 | [D1-PLAN-CC-PQ-43](../updates/101-PedidosWeb/D1-PLAN-CC-PQ-43.md) |

**Fecha F/F1:** 22/12/2026  
**OK manual PQ:** Pablo Quarracino — chat («aprobado el testeo manual») + smoke demo búsqueda remota **Sí**  
**Jira:** [PIAPEDWEB-103](https://paqsystems.atlassian.net/browse/PIAPEDWEB-103) · [PIAPEDWEB-104](https://paqsystems.atlassian.net/browse/PIAPEDWEB-104) · [PIAPEDWEB-105](https://paqsystems.atlassian.net/browse/PIAPEDWEB-105)

---

## F1 — Verificación agente

**Resultado F1:** **Aprobado con observaciones menores** (Lacapol prod + `npm run build` no re-corridos en F1).

Detalle: [F1-VERIFICACION-CC-PQ-43](F1-VERIFICACION-CC-PQ-43-carga-articulos-busqueda-remota.md).

---

## F — QA manual PQ

**Responsable:** PQ  
**Entorno:** Local `http://localhost:3010/?cliente=demo` · BD `paqsystems_pedidosweb_quento` · parámetro **Búsqueda remota de artículos en carga de pedidos** = **Sí**

| ID | Caso | Resultado PQ |
|----|------|--------------|
| SM-01 | Carga pedidos sin freeze / sin modal precarga 10k | OK |
| SM-02 | Búsqueda remota artículo operativa | OK |
| SM-03 | Parámetros: fila visible con caption y tooltip | OK |

**Resultado QA manual:** **Aprobado**

---

## F — Verificación documental

**Resultado F:** **Aprobado**

| Documento | Alineado |
|-----------|----------|
| SPEC-update CC43 | Sí — trazabilidad D→I |
| HU-101-076 | Sí — F / Finalizado |
| TR cc43 | Sí — E/F1/F cerrados |
| CC #43 ítem CC43-01 | Sí — criterios marcados |
| Deploy | Seed default **No**; script `alter-pq-pedidosweb-articulos-carga-busqueda-remota.sql`; `paqsuite:seed-deploy` insertMissing |

### Deploy / datos (recordatorio PR)

- Instalaciones nuevas: fila del parámetro con valor **No** vía seed o script ALTER.
- **No** bootstrap destructivo en bases ERP compartidas.
- Lab demo: valor **Sí** solo en BD de prueba (no exigido en Forge prod).

---

## Veredicto final

| Control | F1 | F (agente) | F (manual PQ) | CC43-01 |
|---------|----|------------|---------------|---------|
| CC43-01 | Aprobado con obs. | Aprobado | **Aprobado** | **Cerrado** 22/12/2026 |

**Estado SDD ítem CC43-01:** **F formal cerrado** — Parte **I** aplica metadato **Finalizado** (22/12/2026, solicitud PQ).

---