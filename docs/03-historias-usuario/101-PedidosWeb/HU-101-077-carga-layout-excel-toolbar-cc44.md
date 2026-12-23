# HU-101-077 — Carga pedidos: layout toolbar Excel e hint (CC #44)

Jira: [PIAPEDWEB-107](https://paqsystems.atlassian.net/browse/PIAPEDWEB-107)

| Campo | Valor |
|-------|--------|
| **ID** | HU-101-077-carga-layout-excel-toolbar-cc44 |
| **SPEC origen** | [SPEC-101-10-update-cc-pq-44](../../05-open-spec/101-PedidosWeb/SPEC-101-10-update-cc-pq-44-2026-12-23-carga-layout-excel-toolbar.md) |
| **SPEC base** | [SPEC-101-10-pantalla-carga](../../05-open-spec/101-PedidosWeb/SPEC-101-10-pantalla-carga.md) · [SPEC-101-16](../../05-open-spec/101-PedidosWeb/SPEC-101-16-importacion-pedido-individual-excel.md) |
| **Épica Jira** | [PIAPEDWEB-106](https://paqsystems.atlassian.net/browse/PIAPEDWEB-106) |
| **GEN** | GEN-14 (`ExcelImportToolbar`), GEN-03 (Captura IA), GEN-01 (cabecera proceso) |
| **Superficie** | **web** (`PedidosCargaPage` / `/pedidos/carga`; pedido y presupuesto si comparten componente) |
| **Prioridad** | Should (UX / coherencia producto) |
| **Estado** | **Finalizado** (23/12/2026) |
| **TR relacionada** | [TR-SPEC-101-10-cc44-carga-layout-excel-toolbar](../../04-tareas/101-PedidosWeb/TR-SPEC-101-10-cc44-carga-layout-excel-toolbar.md) · [PIAPEDWEB-108](https://paqsystems.atlassian.net/browse/PIAPEDWEB-108) |
| **CC** | [CC #44](../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-44--carga-pedidos-layout-toolbar-excel-e-hint) — CC44-01 |

## Trazabilidad SPEC → HU

| SPEC (CA / decisión / A1) | Esta HU |
|---------------------------|---------|
| CA-44-01 botones izquierda sobre hint | CA-01 |
| CA-44-02 misma banda Captura IA | CA-02 |
| CA-44-03 espacio hint → cabecera | CA-03 |
| CA-44-04 testid + i18n | CA-04 |
| CA-44-05 responsive | CA-05 |
| CA-44-06 regresión funcional import/IA | CA-06 |
| readonly masiva / sin bloque Excel | CA-07, RN-08 |
| Tipografía wrapper `--ps-font-body` | CA-08 |
| Composición bloque vertical Excel | RN-01 |
| Franja bajo ProcessPageHead | RN-02, AMB-M-44-01 |
| Wrapper `pedidos-carga-excel-toolbar` | RN-03, AMB-M-44-02 |
| Tipo comprobante columna derecha con IA | RN-04, AMB-M-44-03 |
| Espaciado ≤ `--ps-pad` | RN-05, AMB-M-44-04 |
| `align-items: flex-start` banda | RN-06, AMB-M-44-05 |
| Visibilidad Excel flag actual | RN-07, RN-08 |
| `isImportacionMasivaReadonly` sin bloque Excel | RN-08, CA-07 |
| `isNativeApp()` sin bloque Excel | Fuera de alcance / RN-07 |
| AMB-M-44-06 variante headActions vs grid | Entregables TR; RN-09 |
| Supersede layout TR-101-16 §6 | Contexto TR |
| Hipótesis H-01 dispersión DOM | Contexto; CA-01/02 |
| Hipótesis H-02 gap 1.25rem | RN-05, CA-03 |
| Evidencia CC44 captura | CA-03, F1 |
| Sin cambio toolbar Grabar/Cancelar | Fuera de alcance |
| Mobile / Capacitor | Fuera de alcance |
| Sin cambio API/motor GEN-14 | Fuera de alcance |

## Narrativa

Como **usuario que carga pedidos en PedidosWeb (web)** con importación Excel individual habilitada,  
quiero **ver los botones de planilla y el texto guía alineados a la izquierda y a la altura de Captura IA**, con **menos espacio vacío** antes de la cabecera,  
para **entender el flujo de importación y operar la pantalla sin desorden visual**.

## Contexto funcional

Tras CC #38, la pantalla monta `ExcelImportToolbar` (GEN-14) en `headActions` y el hint en el cuerpo, generando desalineación y hueco vertical (evidencia CC44). La corrección es **solo presentación host**; importación y asistente IA conservan comportamiento.

Estado técnico actual (diciembre 2026): `cargaHeadActions` agrupa tipo comprobante, Excel y `CargaAsistenteIaSdkPanel`; el hint vive como hermano suelto en `pedidosCargaPage` con `gap: 1.25rem` en el contenedor. CSS `pedidosCargaExcelToolbar*` existe pero no envuelve toolbar + hint. TR-101-16 orientaba zona Excel **antes** de cabecera; este update **supersede** solo la disposición visual web actual.

## Alcance incluido

- Reorganizar markup/CSS de `PedidosCargaPage` + `PedidosCargaPage.css` (y cableado shell acotado si la TR lo exige).
- Franja superior: bloque izquierdo (Descargar + Importar → hint) + columna derecha (Captura IA + etiqueta tipo comprobante cuando Excel visible).
- Compactar espaciado entre bloque Excel+hint y toolbar de grabación / sección Cabecera.
- Conservar `data-testid` e i18n acordados en SPEC A1.
- Smoke visual y regresión manual (o test de montaje) import + Captura IA.
- Tipografía del nuevo wrapper/banda: `font-family: var(--ps-font-body)`, `font-size: var(--ps-font)` en bloque no `.dx-widget` (regla UI **47**).
- Artefactos FE de referencia: `PedidosCargaPage.tsx`, `PedidosCargaPage.css`, `PedidosWebProcessPageShell` / `headActions`; componentes `ExcelImportToolbar`, `CargaAsistenteIaSdkPanel`; `EXCEL_PROCESO_PEDIDO_INDIVIDUAL`; flag `excelImportEnabled` desde `fetchPublicConfig()`.

## Fuera de alcance

- Capacitor / `isNativeApp()` (Excel excluido en mobile).
- Plantilla Excel, validación de filas, `excelImportEnabled` backend, `processCode`.
- Reubicación del toolbar Cancelar / Grabar presupuesto / Grabar pedido (solo evitar solapamiento).
- Fork de `ExcelImportToolbar`, Smart Capture SDK o CSS GEN duplicado.
- Cambios OpenAPI/backend.

## Reglas de negocio

| ID | Regla |
|----|--------|
| **RN-01** | Con `excelImportEnabled && !isImportacionMasivaReadonly && !isNativeApp()`, mostrar bloque Excel: **botones GEN-14 arriba**, **párrafo hint debajo**, alineados a la **izquierda** del contenido. |
| **RN-02** | El bloque Excel+hint vive en **franja full-width** bajo `ProcessPageHead` dentro de `pedidosCargaPage`; **prohibido** el patrón actual (Excel en `headActions`, hint suelto en body). |
| **RN-03** | `data-testid="pedidos-carga-excel-toolbar"` en el **wrapper** que contiene botones e hint (único contenedor). |
| **RN-04** | Con Excel visible, `label-tipo-comprobante` en **columna derecha** de la banda junto a Captura IA. Sin Excel, layout de tipo comprobante **igual que antes de CC44**. |
| **RN-05** | Entre el fin del bloque Excel+hint y el siguiente bloque (toolbar grabación o Cabecera), separación visual ≤ **`var(--ps-pad)`** (tokens `--ps-*`). |
| **RN-06** | La fila de la banda usa alineación vertical **`flex-start`** entre columna izquierda y Captura IA. |
| **RN-07** | Si Excel no aplica (flag off, readonly masiva, native), **no** mostrar bloque Excel; Captura IA y resto sin regresión funcional. |
| **RN-08** | En **`isImportacionMasivaReadonly`**, la banda Excel **no** se monta (igual que hoy); no introducir hueco vacío donde antes no había bloque. |
| **RN-09** | La TR documenta **una** variante de composición (grid unificado bajo head **o** columna derecha en `headActions` + izquierda en body) que cumpla RN-02 y diagrama SPEC; no mantener dos implementaciones divergentes. |

## Criterios de aceptación

Etiqueta **web**.

- [ ] **CA-01 (web):** Importación habilitada — **Descargar** e **Importar** a la **izquierda**, **encima** del texto `pedidos.carga.excelImport.toolbarHint`.
- [ ] **CA-02 (web):** **Captura IA** comparte **banda horizontal** con el bloque Excel (no desfasada en esquina superior derecha lejos del hint).
- [ ] **CA-03 (web):** Distancia hint → inicio **Cabecera** menor que evidencia CC44 (23/12/2026); toolbar Grabar/Cancelar/Pedido visible y usable.
- [ ] **CA-04 (web):** `data-testid="pedidos-carga-excel-toolbar"` en wrapper; testids GEN-14 y asistente estables; textos vía i18n `pedidos.carga.excelImport.*`.
- [ ] **CA-05 (web):** Viewport ≥1280px y ~1024px: bloque legible; Captura IA accesible sin scroll adicional atribuible solo a esta franja.
- [ ] **CA-06 (web):** Importar planilla válida y abrir Captura IA producen el **mismo** resultado funcional que antes del cambio (solo cambió layout).
- [ ] **CA-07 (web):** En modo **consulta importación masiva** (`isImportacionMasivaReadonly`): sin bloque Excel/hint; sin regresión de Captura IA ni toolbar volver/cerrar existente.
- [ ] **CA-08 (web):** El wrapper de la banda Excel (si no es solo `.dx-widget`) declara tipografía `--ps-font-body` / `--ps-font` coherente con densidad activa.

## Escenarios Gherkin

```gherkin
Feature: Layout zona Excel en carga de pedidos (CC 44)

  Background:
    Given la importación Excel individual está habilitada en la instalación
    And estoy en la pantalla de carga de pedidos en web

  Scenario: Bloque Excel alineado a la izquierda
    When visualizo la franja superior de importación
    Then los botones Descargar planilla e Importar están a la izquierda del contenido
    And el texto guía de importación está debajo de esos botones
    And el contenedor tiene data-testid "pedidos-carga-excel-toolbar"

  Scenario: Captura IA en la misma banda
    When visualizo la franja superior
    Then Captura IA está en la misma fila lógica que el bloque de planilla Excel
    And no está solo en la esquina superior derecha desacoplada del hint

  Scenario: Espaciado compacto hacia cabecera
    When el bloque Excel y el hint están visibles
    Then el espacio hasta la sección Cabecera es reducido respecto al diseño anterior
    And los botones Cancelar y Grabar pedido siguen visibles

  Scenario: Sin importación Excel no se muestra el bloque
    Given la importación Excel individual está deshabilitada
    When abro la carga de pedidos
    Then no veo el bloque de planilla Excel ni su hint
    And Captura IA sigue disponible como antes

  Scenario: Regresión funcional de importación
    Given importación Excel habilitada
    When importo una planilla válida
    Then la cabecera y los renglones se precargan como antes del cambio de layout

  Scenario: Consulta importación masiva sin banda Excel
    Given estoy en carga en modo solo lectura de importación masiva
    When visualizo la pantalla
    Then no aparece el bloque de planilla Excel ni su hint
    And la navegación de consulta masiva sigue operativa

  Scenario: Captura IA tras layout
    Given importación Excel habilitada
    When abro el panel de Captura IA desde la banda superior
    Then el asistente responde como antes del cambio de layout
```

## Entregables esperados (TR)

| Área | Entregable |
|------|------------|
| Frontend | `PedidosCargaPage.tsx` — franja grid/flex; `PedidosCargaPage.css` — clases `pedidosCargaExcelToolbar*` cableadas |
| Shell | Ajuste acotado `headActions` vs contenido (documentado en TR/D1) |
| Tests | Vitest montaje con `excelImportEnabled=true`: wrapper único con `pedidos-carga-excel-toolbar`; sin hint fuera del wrapper; mock `fetchPublicConfig`; regresión manual import/IA |
| Docs | Nota en `pantalla-carga-comprobante-ui.md` § zona Excel (cierre F o TR); referencia supersede TR-101-16 §6 layout |
| Verificación | F1: comparar con `docs/00-ControlCalidad/evidencia/CC44-2026-12-23-carga-layout-excel-hint.png` |

## Supuestos explícitos

- `ExcelImportToolbar` y `CargaAsistenteIaSdkPanel` se reutilizan sin modificar props de negocio.
- La misma página sirve pedido y presupuesto.
- F1 comparará layout con captura `CC44-2026-12-23-carga-layout-excel-hint.png`.
- Tests E2E existentes que usan `pedidos-carga-excel-toolbar` siguen encontrando el nodo tras mover el wrapper.
- `readOnly` de comprobante no fuerza bloque Excel si el flag de importación individual está off.
- D1 de la TR fija la variante DOM (grid vs `headActions` parcial) sin ambigüedad de implementación.

## Preguntas abiertas

- Ninguna bloqueante (A1 cerró AMB-M-44-06 en TR/D1).

## Riesgos de ambigüedad

- Límite del slot `actions` del SDK (mitigación: franja bajo head — RN-09; D1 documenta variante).
- Wrap en viewports estrechos (CA-05): botones Excel pueden pasar a segunda línea dentro de columna izquierda sin ocultar Captura IA.
- Regresión visual en tema claro/oscuro si se usan colores fijos en lugar de `--ps-*` (mitigar en CSS host).
- Confundir reducción de gap con eliminar toolbar Grabar/Cancelar (fuera de alcance — CA-03).

## Adopción SDK (no reimplementar)

- **GEN-14** `ExcelImportToolbar` — composición host, sin fork parser/modal.
- **GEN-03** panel Captura IA existente.
- Tokens `--ps-pad` vía UI profesional (regla **47**).

## Cierre B1 (23/12/2026)

| Campo | Valor |
|-------|--------|
| **Método** | Skill `enrich-user-story` |
| **Evidencia** | SPEC-101-10-update CC44 (A + A1); HU RN-01…09 / CA-01…08; 7 escenarios Gherkin |
| **Veredicto** | **Lista para TR: Sí** |

## Veredicto B1

**Lista para TR:** **Sí**

## Historial

| Fecha | Evento |
|-------|--------|
| 23/12/2026 | **Parte B** — HU creada desde SPEC CC44 (A + A1) |
| 23/12/2026 | **Parte B1** — enriquecida; CA-07/08; RN-08/09; veredicto lista para C |
| 23/12/2026 | **Parte C** — TR-SPEC-101-10-cc44 · PIAPEDWEB-108 |