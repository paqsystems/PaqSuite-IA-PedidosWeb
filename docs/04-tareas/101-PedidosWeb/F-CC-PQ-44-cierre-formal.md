# Cierre F — CC PQ #44 — Layout toolbar Excel e hint (carga web)

## Alcance

**CC44-01** — solo presentación host (GEN-14 + GEN-03); sin cambio de contrato importación.

| Artefacto | Ruta |
|-----------|------|
| SPEC-update | [SPEC-101-10-update-cc-pq-44](../../05-open-spec/101-PedidosWeb/SPEC-101-10-update-cc-pq-44-2026-12-23-carga-layout-excel-toolbar.md) |
| HU | [HU-101-077](../../03-historias-usuario/101-PedidosWeb/HU-101-077-carga-layout-excel-toolbar-cc44.md) |
| TR | [TR-SPEC-101-10-cc44](TR-SPEC-101-10-cc44-carga-layout-excel-toolbar.md) |
| F1 | [F1-VERIFICACION-CC-PQ-44](F1-VERIFICACION-CC-PQ-44-carga-layout-excel-toolbar.md) |

**Fecha F:** 23/12/2026  
**OK manual PQ:** Pablo Quarracino — chat («parece funcionar»)  
**Jira:** [PIAPEDWEB-106](https://paqsystems.atlassian.net/browse/PIAPEDWEB-106) · [107](https://paqsystems.atlassian.net/browse/PIAPEDWEB-107) · [108](https://paqsystems.atlassian.net/browse/PIAPEDWEB-108)

## Veredicto

| Control | F1 | F manual PQ | CC44-01 |
|---------|----|-------------|---------|
| Layout Excel + hint + IA | Aprobado | **Aprobado** | **Cerrado** 23/12/2026 |

## Deploy

| Ítem | Requerido |
|------|-----------|
| migrate | **No** |
| seed / SQL | **No** |
| `.env` nuevo / verificar | **`EXCEL_IMPORT_ENABLED=true`** en preview/prod si se espera toolbar (ya documentado en `.env.example`) |
| Solo código FE | **Sí** |

**Smoke post-deploy:** `/pedidos/carga?modo=nuevo` — franja Excel + hint izquierda; `config/public` → `excelImportEnabled` según flag del sitio.

**Estado SDD:** **Finalizado** — Parte **I**; release **v1.4.1** (preview `develop` → prod `main`).