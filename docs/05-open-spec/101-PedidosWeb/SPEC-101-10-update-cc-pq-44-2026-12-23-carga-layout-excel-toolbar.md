# SPEC-101-10-update — CC PQ #44 — Carga pedidos: layout toolbar Excel e hint

| Campo | Valor |
|-------|--------|
| **Origen CC** | [CC #44](../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-44--carga-pedidos-layout-toolbar-excel-e-hint) · ítem **CC44-01** |
| **SPEC base** | [SPEC-101-10-pantalla-carga](SPEC-101-10-pantalla-carga.md) · importación individual [SPEC-101-16](SPEC-101-16-importacion-pedido-individual-excel.md) |
| **SoT UI** | [pantalla-carga-comprobante-ui.md](../../02-producto/PedidosWeb/pantalla-carga-comprobante-ui.md) |
| **GEN** | **GEN-14** (`ExcelImportToolbar`), **GEN-03** (Captura IA / asistente), **GEN-01** (`ProcessPageLayout` / cabecera proceso) |
| **Estado** | **Finalizado** (F/F1/I 23/12/2026) |
| **Jira** | [PIAPEDWEB-106](https://paqsystems.atlassian.net/browse/PIAPEDWEB-106) |
| **Revisión A1** | **Apto con observaciones** |
| **HU** | [HU-101-077-carga-layout-excel-toolbar-cc44](../../03-historias-usuario/101-PedidosWeb/HU-101-077-carga-layout-excel-toolbar-cc44.md) · [PIAPEDWEB-107](https://paqsystems.atlassian.net/browse/PIAPEDWEB-107) |
| **TR** | [TR-SPEC-101-10-cc44-carga-layout-excel-toolbar](../../04-tareas/101-PedidosWeb/TR-SPEC-101-10-cc44-carga-layout-excel-toolbar.md) · [PIAPEDWEB-108](https://paqsystems.atlassian.net/browse/PIAPEDWEB-108) |

## Enunciado canónico (host)

```text
Carga de pedidos web (CC44): adoptar GEN-14 ExcelImportToolbar y GEN-03 Captura IA sin cambiar motor de importación.
Reorganizar layout: bloque izquierdo (Descargar + Importar sobre hint Excel), misma banda que Captura IA;
reducir espacio vertical hint → cabecera. Solo presentación host (PedidosCargaPage + CSS). Mobile excluido.
SoT: CC #44 + SPEC-101-10 + TR-101-16 layout histórico.
```

## Objetivo

Corregir la **presentación** de la franja superior de `/pedidos/carga` cuando la importación Excel individual está habilitada: alinear controles de planilla y texto guía con el botón **Captura IA** y eliminar el **hueco vertical** innecesario antes del bloque **Cabecera**, sin alterar el comportamiento funcional de importación ni del asistente.

## Problema (síntoma CC44-01)

En pruebas PQ (23/12/2026), con `excelImportEnabled`:

1. **Descargar planilla** e **Importar** (`ExcelImportToolbar`) se renderizan en `headActions` del proceso, alineados a la **derecha** (`pedidosCargaPage__headerEnd`, `justify-content: flex-end`).
2. El párrafo guía *«Importe una planilla Excel para precargar cabecera y renglones.»* (`pedidos.carga.excelImport.toolbarHint`, `data-testid="pedidos-carga-excel-toolbar"`) aparece **debajo** del título de proceso, a la **izquierda**, **desacoplado** de los botones.
3. **Captura IA** comparte `headActions` con Excel pero no forma una **banda horizontal** coherente (Excel/hint vs IA).
4. Hay **espacio en blanco** excesivo entre el hint y el inicio de la cabecera (gap de `pedidosCargaPage`, toolbar Grabar/Cancelar intermedio).

Evidencia: [CC44 captura](../../00-ControlCalidad/evidencia/CC44-2026-12-23-carga-layout-excel-hint.png).

## Análisis de causa (SoT técnico — Parte A)

### Estado actual en código (diciembre 2026)

| Capa | Artefacto | Comportamiento |
|------|-----------|----------------|
| FE | `PedidosCargaPage.tsx` | `ExcelImportToolbar` dentro de `cargaHeadActions` → `PedidosWebProcessPageShell` `headActions`; hint como `<p>` separado en el body |
| FE | `PedidosCargaPage.css` | Clases `pedidosCargaExcelToolbar*` diseñadas para fila unificada, pero el **markup** no agrupa toolbar + hint; `margin-left: auto` en toolbar dentro de header |
| FE | `PedidosWebProcessPageHead` / `HostProcessPageHead` | Slot `actions` a la derecha del título de proceso |
| Producto | TR-101-16 §6 | Zona `pedidosCargaExcelToolbar` **antes** de cabecera (orientación B1); implementación actual **diverge** |

### Hipótesis validadas

| ID | Hipótesis | Evidencia |
|----|-----------|-----------|
| H-01 | Desalineación = toolbar en `headActions` + hint en body | Código + captura CC44 |
| H-02 | Hueco vertical = hint suelto + `gap: 1.25rem` en `.pedidosCargaPage` + toolbar grabación | Inspección layout |
| H-03 | No requiere cambio GEN-14 ni API | CC #38 cerrado; solo composición host |

### Fuera de causa (no ampliar sin acuerdo)

- Plantilla Excel, validación de filas, `processCode` PEDIDO_INDIVIDUAL.
- Flag `excelImportEnabled` / `fetchPublicConfig`.
- Rama **Capacitor** (Excel excluido por política mobile **80**).
- Cambio de posición del toolbar Grabar/Cancelar/Presupuesto/Pedido (solo no **solapar**).

## Decisiones humanas (23/12/2026 — Parte A)

| Tema | Decisión |
|------|----------|
| **Composición** | Bloque **izquierdo** vertical: fila botones GEN-14 → párrafo hint (orden: botones **encima**, texto **debajo**). |
| **Banda superior** | **Misma fila lógica** que **Captura IA**: grid o flex de dos columnas — **izq.** bloque Excel+hint, **der.** Captura IA (+ etiqueta tipo comprobante si se mantiene en cabecera). |
| **Ubicación DOM** | **Cerrado A1:** franja full-width **dentro** de `pedidosCargaPage`, **inmediatamente debajo** de `ProcessPageHead` (primer hijo del contenido). Columna **derecha** (Captura IA + etiqueta tipo comprobante) puede vivir en `headActions` **o** en la misma franja grid — la TR elige una sola variante; **prohibido** dejar Excel en `headActions` y hint en body como hoy. |
| **Espaciado** | **Cerrado A1:** entre el borde inferior del bloque Excel+hint y el **siguiente** bloque hermano (toolbar Grabar/Cancelar o sección Cabecera si no hay toolbar intermedio), `gap` / `margin` ≤ **`var(--ps-pad)`** (no usar `1.25rem` fijo si contradice densidad). Comparativa F1 vs captura CC44. |
| **Etiqueta tipo comprobante** | **Cerrado A1:** con Excel habilitado, `label-tipo-comprobante` en **columna derecha** de la banda (junto a Captura IA). Sin Excel: **sin cambio** respecto al layout previo a CC44. |
| **Alineación vertical IA** | **Cerrado A1:** `align-items: flex-start` en la fila de la banda (alineación superior entre bloque izquierdo y Captura IA). |
| **SDK** | **No** fork `ExcelImportToolbar` ni modal GEN-14; **no** copiar CSS GEN al host salvo puente de dominio acotado (regla **47**). |
| **testid / i18n** | **Cerrado A1:** `data-testid="pedidos-carga-excel-toolbar"` en el **wrapper** que agrupa botones GEN-14 **y** párrafo hint (un solo nodo contenedor). Claves `pedidos.carga.excelImport.*` sin cambio semántico. |
| **Condición visibilidad** | Igual que hoy: `excelImportEnabled && !isImportacionMasivaReadonly && !isNativeApp()`. |
| **Backend / OpenAPI** | **Sin** cambios. |

## Alcance

| Incluye | Excluye |
|---------|---------|
| Layout `PedidosCargaPage.tsx` + `PedidosCargaPage.css` (y cabecera shell si acotado) | Cambios motor importación CC #38 |
| Alineación Captura IA + bloque Excel en una banda | Mobile native |
| Compactar espacio hint → cabecera | Nuevo texto de producto salvo ajuste de hint existente |
| Actualización puntual SoT UI § zona Excel (TR o cierre F) | Fork SDK Excel o Smart Capture |
| Smoke visual web + regresión importar planilla / Captura IA | E2E nuevo salvo que TR lo exija mínimo |

## Comportamiento UI objetivo

### Cuando importación Excel habilitada (web)

```
┌─ Process head (título) ─────────────────────────────────────────┐
│ [opcional: eyebrow / título proceso]                             │
├──────────────────────────────────────────────────────────────────┤
│  [Descargar planilla] [Importar]     │  [Captura IA]  (tipo?)  │
│  Importe una planilla Excel…         │                         │
├──────────────────────────────────────────────────────────────────┤
│  (espacio reducido)                                              │
│  [Cancelar] … [Grabar presupuesto] [Grabar pedido]               │
│  Cabecera — cliente, lista, …                                    │
└──────────────────────────────────────────────────────────────────┘
```

- Columna izquierda: **botones** y **hint** apilados.
- Columna derecha: **Captura IA** alineada verticalmente con la banda del bloque Excel (centro o top según TR; perceptible al usuario).
- Distancia hint → inicio cabecera **menor** que el estado 23/12/2026.

### Cuando importación deshabilitada

Sin regresión: no mostrar bloque Excel; Captura IA y resto de la página sin cambio de comportamiento.

## Criterios de aceptación

| ID | Criterio |
|----|----------|
| **CA-44-01** | Importación habilitada: **Descargar** e **Importar** a la **izquierda**, **encima** del hint. |
| **CA-44-02** | **Captura IA** en la **misma banda horizontal** que el bloque Excel (no Excel arriba-derecha e IA desfasada). |
| **CA-44-03** | Espacio hint → inicio **Cabecera** reducido vs. 23/12/2026; toolbar Grabar/Cancelar/Pedido **visible** y usable. |
| **CA-44-04** | `data-testid` públicos conservados (`pedidos-carga-excel-toolbar`, toolbar GEN-14, asistente); i18n `pedidos.carga.excelImport.*`. |
| **CA-44-05** | Viewport ≥1280px y ancho medio: bloque legible; Captura IA accesible sin scroll extra solo por esta franja. |
| **CA-44-06** | Importar planilla y Captura IA: **misma** funcionalidad que antes del cambio (solo layout). |

## Riesgos y mitigaciones

| Riesgo | Mitigación |
|--------|------------|
| Slot `actions` del SDK no admite layout de dos columnas en head | Franja full-width bajo head solo en carga; TR documenta markup |
| Regresión responsive | TR: wrap controlado; CA-44-05 |
| Confusión con TR-101-16 B1 | Este update **supersede** la disposición visual de §6 TR-101-16 para web actual |

## Dependencias

| Artefacto | Relación |
|-----------|----------|
| CC #38 / SPEC-101-16 | Motor GEN-14 operativo |
| SPEC-101-10 | Pantalla carga base |
| CC #44 evidencia | Síntoma |

## Trazabilidad SDD

| Paso | Artefacto | Estado |
|------|-----------|--------|
| CC | CC #44 — CC44-01 | Registrado 23/12/2026 |
| A0 | [PIAPEDWEB-106](https://paqsystems.atlassian.net/browse/PIAPEDWEB-106) | **Cerrado** 23/12/2026 |
| **A** | Este SPEC-update | **Cerrado** 23/12/2026 |
| A1 | Revisión ambigüedad | **Cerrado** 23/12/2026 — **Apto con observaciones** |
| B | [HU-101-077](../../03-historias-usuario/101-PedidosWeb/HU-101-077-carga-layout-excel-toolbar-cc44.md) | **Cerrado** 23/12/2026 · [PIAPEDWEB-107](https://paqsystems.atlassian.net/browse/PIAPEDWEB-107) |
| B1 | HU enriquecida | **Cerrado** 23/12/2026 — lista para TR |
| C | [TR-SPEC-101-10-cc44](../../04-tareas/101-PedidosWeb/TR-SPEC-101-10-cc44-carga-layout-excel-toolbar.md) | **Cerrado** 23/12/2026 · [PIAPEDWEB-108](https://paqsystems.atlassian.net/browse/PIAPEDWEB-108) |
| C1 | Revisión TR | **Cerrado** 23/12/2026 — apto con observaciones (TR §11) |
| D…I | Implementación / cierre | Pendiente |

## Historial

| Fecha | Parte | Nota |
|-------|-------|------|
| 23/12/2026 | **A0** | Epic Jira PIAPEDWEB-106 |
| 23/12/2026 | **A** | SPEC-update CC44 layout Excel + hint |
| 23/12/2026 | **A1** | Revisión ambigüedad — apto con observaciones |
| 23/12/2026 | **B** | HU-101-077 · PIAPEDWEB-107 |
| 23/12/2026 | **B1** | HU enriquecida — lista para TR |
| 23/12/2026 | **C** | TR-SPEC-101-10-cc44 + D1 borrador · PIAPEDWEB-108 |
| 23/12/2026 | **C1** | TR apta para D1/D — Epic → Especificado (SDD) |

---

## Revisión A1 — cierre (23/12/2026)

### Resultado general

| Campo | Valor |
|-------|--------|
| **Veredicto** | **Apto con observaciones** |
| **Puede pasar a Parte B (HU)** | **Sí** |
| **Puede pasar a Parte D sin B/C** | **No** |
| **Bloqueantes documentales** | Ninguno |
| **Método** | Skill `spec-ambiguity-review` |

### Checklist A1 (10 ejes)

| # | Eje | Estado | Notas |
|---|-----|--------|-------|
| 1 | Alcance | OK | Solo layout web carga; Excel+IA; mobile excluido; sin API |
| 2 | Actores | OK | Usuario con carga e import habilitada por config; sin permiso nuevo |
| 3 | Flujo | OK | Mismos flujos import/IA; solo reorden visual |
| 4 | Reglas | OK | Visibilidad Excel flag existente; decisiones DOM/espaciado cerradas en tabla § Decisiones |
| 5 | Datos | OK | Sin entidades nuevas |
| 6 | UI | Obs. | CA-44-03 cualitativo vs captura CC44 — F1 comparativo |
| 7 | APIs | OK | Sin cambios |
| 8 | Especiales | OK | `isImportacionMasivaReadonly`, Excel off → sin regresión Captura IA |
| 9 | CA | OK | CA-44-01…06 testeables (06 regresión funcional manual/Vitest layout si TR define) |
| 10 | Trazabilidad | OK | CC44-01, PIAPEDWEB-106, SPEC-101-10/16 |

### Ambigüedades críticas

| ID | Tema | Resolución A1 |
|----|------|---------------|
| — | Ninguna | — |

### Ambigüedades menores (cerradas en SPEC / remiten a TR)

| ID | Tema | Resolución A1 |
|----|------|---------------|
| **AMB-M-44-01** | ¿Excel en `headActions` vs cuerpo? | **Cerrado:** bloque Excel+hint en franja bajo head; no patrón actual disperso. |
| **AMB-M-44-02** | ¿Dónde va `data-testid="pedidos-carga-excel-toolbar"`? | **Cerrado:** wrapper botones + hint. |
| **AMB-M-44-03** | ¿Etiqueta tipo comprobante? | **Cerrado:** columna derecha con IA si Excel visible. |
| **AMB-M-44-04** | ¿Cuánto “menos espacio”? | **Cerrado:** gap/margin ≤ `var(--ps-pad)` al siguiente bloque; F1 vs evidencia CC44. |
| **AMB-M-44-05** | ¿Alineación vertical Captura IA? | **Cerrado:** `flex-start` en banda. |
| **AMB-M-44-06** | ¿headActions vs grid único? | **Remite TR:** una variante documentada en D1; ambas cumplen SPEC si respetan diagrama § Comportamiento UI. |

### Supuestos detectados

- `PedidosWebProcessPageShell` / `HostProcessPageHead` permiten franja full-width bajo el título sin fork SDK (si no, TR documenta excepción acotada).
- Toolbar Grabar/Cancelar/Pedido **no** se reubica en esta oleada (solo no solapar).

### Preguntas para decisión humana

Ninguna pendiente para B.

### Veredicto

**Puede pasar a HU:** **Sí**.