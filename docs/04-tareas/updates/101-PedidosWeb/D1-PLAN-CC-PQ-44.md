# Plan de implementación — TR-SPEC-101-10-cc44 (CC PQ #44)

| Campo | Valor |
|-------|--------|
| **TR** | [TR-SPEC-101-10-cc44-carga-layout-excel-toolbar.md](../../101-PedidosWeb/TR-SPEC-101-10-cc44-carga-layout-excel-toolbar.md) |
| **HU** | [HU-101-077-carga-layout-excel-toolbar-cc44.md](../../../03-historias-usuario/101-PedidosWeb/HU-101-077-carga-layout-excel-toolbar-cc44.md) |
| **SPEC** | [SPEC-101-10-update-cc-pq-44](../../../05-open-spec/101-PedidosWeb/SPEC-101-10-update-cc-pq-44-2026-12-23-carga-layout-excel-toolbar.md) |
| **Jira** | [PIAPEDWEB-108](https://paqsystems.atlassian.net/browse/PIAPEDWEB-108) · Story [PIAPEDWEB-107](https://paqsystems.atlassian.net/browse/PIAPEDWEB-107) · Epic [PIAPEDWEB-106](https://paqsystems.atlassian.net/browse/PIAPEDWEB-106) |
| **Superficie** | **web** (`PedidosCargaPage`); mobile **excluido** |
| **Precondición** | C1 apto 23/12/2026 (TR §11) |
| **Estado D1** | **Cerrado** 23/12/2026 |
| **Método** | Derivado TR Parte C |

---

## Alcance entendido

Reorganizar **solo layout** de la franja Excel + Captura IA en `/pedidos/carga`:

- Bloque **izquierdo**: `ExcelImportToolbar` + hint (`pedidos.carga.excelImport.toolbarHint`).
- Bloque **derecho**: `CargaAsistenteIaSdkPanel` + `label-tipo-comprobante`.
- Franja **debajo** de `ProcessPageHead`, dentro de `pedidosCargaPage`.
- Espaciado hasta toolbar Grabar / Cabecera ≤ `var(--ps-pad)`.

**Variante elegida (C1):** grid unificado `pedidosCargaImportBand` — **no** dejar Excel en `headActions` con hint suelto.

**Fuera de D:** backend, GEN-14 internals, mobile, reubicar toolbar Grabar/Cancelar.

---

## Tareas (orden D)

| ID | Tarea | Archivos |
|----|-------|----------|
| T1 | Extraer franja `pedidosCargaImportBand` y mover Excel+hint fuera de `cargaHeadActions` | `PedidosCargaPage.tsx` |
| T2 | `headActions` reducido o vacío cuando Excel visible; tipo + IA en columna derecha del grid | `PedidosCargaPage.tsx` |
| T3 | CSS grid/flex, `--ps-pad`, tipografía wrapper, reuso `pedidosCargaExcelToolbar*` | `PedidosCargaPage.css` |
| T4 | Ajustar `gap` de `.pedidosCargaPage` entre franja y toolbar/cabecera | `PedidosCargaPage.css` |
| T5 | Test Vitest montaje (wrapper testid) | `PedidosCargaPage*.test.tsx` nuevo o existente |
| T6 | Smoke manual + E2E `pedidos-excel-import-gen.spec.ts` si aplica | — |

---

## Riesgos D

| Riesgo | Mitigación |
|--------|------------|
| E2E busca `pedidos-carga-excel-toolbar` | Mantener en wrapper que incluye hint |
| Doble montaje Captura IA | Una sola instancia; quitar de `headActions` si pasa al grid |

---

## Verificación rápida post-D

1. Import habilitada → botones izq., hint debajo, IA misma banda.
2. Comparar captura vs `CC44-2026-12-23-carga-layout-excel-hint.png`.
3. Importar planilla + abrir Captura IA (regresión CA-06).