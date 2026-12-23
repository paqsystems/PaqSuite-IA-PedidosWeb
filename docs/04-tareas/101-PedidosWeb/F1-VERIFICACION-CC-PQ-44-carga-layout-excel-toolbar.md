# F1 — Verificación CC PQ #44 (layout toolbar Excel e hint en carga)

| Campo | Valor |
|-------|--------|
| **Ítem CC** | CC44-01 |
| **SPEC** | [SPEC-101-10-update-cc-pq-44](../../05-open-spec/101-PedidosWeb/SPEC-101-10-update-cc-pq-44-2026-12-23-carga-layout-excel-toolbar.md) |
| **HU** | [HU-101-077](../../03-historias-usuario/101-PedidosWeb/HU-101-077-carga-layout-excel-toolbar-cc44.md) |
| **TR** | [TR-SPEC-101-10-cc44](TR-SPEC-101-10-cc44-carga-layout-excel-toolbar.md) |
| **Jira** | [PIAPEDWEB-106](https://paqsystems.atlassian.net/browse/PIAPEDWEB-106) · [107](https://paqsystems.atlassian.net/browse/PIAPEDWEB-107) · [108](https://paqsystems.atlassian.net/browse/PIAPEDWEB-108) |
| **F formal** | [F-CC-PQ-44-cierre-formal](F-CC-PQ-44-cierre-formal.md) |
| **Fecha F1** | 23/12/2026 |
| **Estado F1** | **Apto F** — OK PQ manual + automatizado |

## Verificación automatizada (E)

| Comando | Resultado |
|---------|-----------|
| `npm test -- PedidosCargaImportBand` | **1/1 OK** |
| `npx playwright test pedidos-excel-import-gen.spec.ts` (CI=1, `VITE_API_BASE_URL=/api/v1`) | **3/3 OK** |
| Script overlap DOM (franja vs toolbar, duplicados tipo/IA) | **1 tipo, 1 IA, 0 headerEnd, sin solape** |

## Smoke manual PQ (23/12/2026)

| ID | Caso | Resultado |
|----|------|-----------|
| SM-01 | Local `localhost:3010` + `EXCEL_IMPORT_ENABLED=true` + `frontend/.env` `/api/v1` — banda Excel visible | **OK** (confirmación PQ) |
| SM-02 | Descargar / Importar + Captura IA en misma banda | **OK** |
| SM-03 | Layout vs captura [CC44 evidencia](../../00-ControlCalidad/evidencia/CC44-2026-12-23-carga-layout-excel-hint.png) | **OK** (cualitativo PQ) |

## Matriz CA ↔ F1

| CA | Estado F1 |
|----|-----------|
| CA-01…CA-06 layout + regresión import/IA | OK (E2E oleada 3-5) |
| CA-07 masiva readonly | OK (código + política existente) |
| CA-08 tokens tipografía | OK (CSS `--ps-*` en `.pedidosCargaImportBand`) |

**Veredicto F1:** **Aprobado** — habilitar Parte **F** / **I**.