# Plan de implementación — CC #29 slice C — Catálogos y asistente

Jira: [PIAPEDWEB-68](https://paqsystems.atlassian.net/browse/PIAPEDWEB-68)

| Campo | Valor |
|-------|--------|
| **TR** | [TR-SPEC-101-27-cc29-acceso-sp-agente](TR-SPEC-101-27-cc29-acceso-sp-agente.md) § slice C |
| **D1 global** | [D1-PLAN-CC-PQ-29](D1-PLAN-CC-PQ-29.md) |
| **Estado** | **C-1…C-4 completos** — 05/12/2026 |

## Alcance

Migrar lecturas de **catálogos** usados en carga y asistente hacia SP (`PedidosWebSpCaller`), reutilizando adapters en tools del asistente cuando aplique.

**Superficies TR:** `ArticuloRepository`, `ArticuloCargaLookupService`, `ClienteRepository`, herramientas `CargaAsistente/*`.

## Sub-slices

| # | Entregable | SP / adapter | Estado |
|---|------------|--------------|--------|
| **C-1** | Resolución unitaria artículo (código, precio lista, stock, dto cantidad) | `pq_sp_pedidosweb_articulo_*_get` · `PedidosWebSpArticuloRepository` | **D** — [evidencia](D-CC-PQ-29-slice-C-1-articulo-repository-sp.md) |
| **C-2** | `ArticuloCargaLookupService` búsqueda paginada | SP lookup carga (OPENJSON códigos / texto) | **D** — [evidencia](D-CC-PQ-29-slice-C-2-articulo-carga-lookup-sp.md) |
| **C-3** | `ClienteRepository` lecturas | SP get cliente + direcciones | **D** — [evidencia](D-CC-PQ-29-slice-C-3-cliente-repository-sp.md) |
| **C-4** | Tools asistente sin SQL directo | Reuso adapters C-1/C-2/C-3 + consultas slice A | **D** — [evidencia](D-CC-PQ-29-slice-C-4-carga-asistente-sp.md) |

## Gateway

Sin operación agente genérica para `pq_pedidosweb_*` — gap explícito (igual slices A/B).