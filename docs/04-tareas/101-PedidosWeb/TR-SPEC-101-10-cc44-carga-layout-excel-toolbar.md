# TR-SPEC-101-10 — CC #44 Carga pedidos: layout toolbar Excel e hint

Jira: [PIAPEDWEB-108](https://paqsystems.atlassian.net/browse/PIAPEDWEB-108)

| Campo | Valor |
|-------|--------|
| **TR origen** | CC #44 CC44-01 / SPEC-update layout Excel |
| **HU relacionada** | [HU-101-077-carga-layout-excel-toolbar-cc44](../../03-historias-usuario/101-PedidosWeb/HU-101-077-carga-layout-excel-toolbar-cc44.md) |
| **SPEC relacionada** | [SPEC-101-10-update-cc-pq-44](../../05-open-spec/101-PedidosWeb/SPEC-101-10-update-cc-pq-44-2026-12-23-carga-layout-excel-toolbar.md) |
| **Story Jira** | [PIAPEDWEB-107](https://paqsystems.atlassian.net/browse/PIAPEDWEB-107) |
| **Épica Jira** | [PIAPEDWEB-106](https://paqsystems.atlassian.net/browse/PIAPEDWEB-106) |
| **GEN** | GEN-14, GEN-03, GEN-01 |
| **Superficie** | **web** (`PedidosCargaPage`); mobile **excluido** |
| **Prioridad** | Should |
| **Estado** | **Finalizado** (23/12/2026) — [F1](F1-VERIFICACION-CC-PQ-44-carga-layout-excel-toolbar.md) · [F](F-CC-PQ-44-cierre-formal.md) |
| **Plan D1** | [D1-PLAN-CC-PQ-44.md](../updates/101-PedidosWeb/D1-PLAN-CC-PQ-44.md) |
| **CC** | [CC #44](../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-44--carga-pedidos-layout-toolbar-excel-e-hint) |
| **Revisión C1** | **Apto con observaciones** (23/12/2026) — §11 |

Adoptar **GEN-14** `ExcelImportToolbar` y **GEN-03** `CargaAsistenteIaSdkPanel` en composición host. **Prohibido** fork del toolbar Excel, cambio de `processCode` / handler import, cambios API, CSS GEN duplicado.

---

## 1) HU refinada (resumen)

| Ítem | Detalle |
|------|---------|
| Narrativa | Operador web ve planilla Excel + hint alineados a la izquierda y Captura IA en la misma banda; menos hueco hasta cabecera |
| CA huella | CA-01…CA-08 ↔ HU-101-077 / SPEC CA-44-01…06 + extensiones B1 |
| Superficie | Solo web; visibilidad `excelImportEnabled && !isImportacionMasivaReadonly && !isNativeApp()` |

---

## 2) Criterios de aceptación (verificación TR)

| HU CA | Cómo verificar (D / F1) |
|-------|-------------------------|
| CA-01 | Con import ON: inspección visual / screenshot — Descargar+Importar **izquierda**, hint **debajo** de botones |
| CA-02 | Captura IA en misma fila que bloque Excel (no solo esquina superior derecha del head) |
| CA-03 | Comparar distancia hint → Cabecera con `docs/00-ControlCalidad/evidencia/CC44-2026-12-23-carga-layout-excel-hint.png`; toolbar Grabar visible |
| CA-04 | `getByTestId('pedidos-carga-excel-toolbar')` envuelve hint; GEN-14 testids heredados; i18n sin literales nuevos en JSX |
| CA-05 | Viewport 1280 y ~1024 — sin overflow que oculte IA |
| CA-06 | Flujo import planilla válida + abrir panel IA — mismo resultado funcional pre-CC44 |
| CA-07 | Ruta consulta masiva readonly — sin nodo `pedidos-carga-excel-toolbar` |
| CA-08 | DevTools — wrapper banda usa `var(--ps-font-body)` / `--ps-font` si es bloque HTML propio |

**Smoke Should:** tenant con `excelImportEnabled=true`. **Regresión:** import deshabilitada (sin bloque Excel).

---

## 3) Reglas de negocio (implementación)

| ID | Implementación |
|----|----------------|
| RN-01 | Render condicional igual que hoy; dentro del bloque: `ExcelImportToolbar` arriba, `<p>` hint abajo, alineación izquierda |
| RN-02 | Contenedor `data-testid="pedidos-carga-excel-toolbar"` agrupa toolbar + hint |
| RN-03 | **No** montar Excel en `headActions` mientras el hint quede fuera |
| RN-04 | `label-tipo-comprobante` en columna derecha de la banda cuando Excel visible; si Excel off, restaurar ubicación pre-CC44 |
| RN-05 | `margin`/`gap` posterior del bloque ≤ `var(--ps-pad)` hacia toolbar grabación o Cabecera |
| RN-06 | Fila banda: `display: grid` o flex con `align-items: flex-start` |
| RN-07 | `isNativeApp()` → sin cambios (sin bloque Excel) |
| RN-08 | `isImportacionMasivaReadonly` → no banda Excel |
| RN-09 | **Una** variante DOM (grid unificado — §4) |

### Props / handlers sin cambio

| Componente | Mantener |
|------------|----------|
| `ExcelImportToolbar` | `processCode={EXCEL_PROCESO_PEDIDO_INDIVIDUAL}`, `capabilityEnabled`, `disabled={excelImportDisabled}`, `onComplete`, `t` |
| `CargaAsistenteIaSdkPanel` | Mismos callbacks asistente / grabar / imagen |
| Flag | `fetchPublicConfig()` → `excelImportEnabled` en mount |

---

## 4) Decisión de layout (C1 TR)

**Variante única:** franja `pedidosCargaImportBand` como **primer hijo** de `.pedidosCargaPage` (inmediatamente bajo `PedidosWebProcessPageShell` head).

```text
PedidosWebProcessPageShell
  headActions={null | solo acciones sin Excel}   // ver nota
  children:
    .pedidosCargaPage
      .pedidosCargaImportBand          [data-testid="pedidos-carga-excel-toolbar"]  si excel visible
        .pedidosCargaImportBand__left
          ExcelImportToolbar
          p.pedidosCargaExcelToolbar__hint
        .pedidosCargaImportBand__right   // columna flex vertical, align flex-end
          p label-tipo-comprobante      (si aplica; arriba)
          CargaAsistenteIaSdkPanel       (debajo del tipo)
      ... toolbar grabar / cabecera ...
```

**Grid sugerido:**

```css
.pedidosCargaImportBand {
  display: grid;
  grid-template-columns: 1fr auto;
  align-items: flex-start;
  gap: var(--ps-pad);
  font-family: var(--ps-font-body);
  font-size: var(--ps-font);
}
.pedidosCargaImportBand__left {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  gap: calc(var(--ps-pad) * 0.5);
}
```

- Reutilizar / ajustar clases existentes `pedidosCargaExcelToolbar*` donde encaje.
- Reducir `.pedidosCargaPage { gap: 1.25rem }` entre franja y siguiente bloque → `var(--ps-pad)` o valor token equivalente **solo** para el espacio entre franja import y toolbar/cabecera (no colapsar toda la página).

**Nota `headActions`:** retirar `ExcelImportToolbar`, tipo e IA de `cargaHeadActions`; moverlos a la banda. Si el shell exige `headActions` no vacío en otros modos, dejar `null` o acciones residuales documentadas en D.

---

## 5) Impacto en datos

| Artefacto | Cambio |
|-----------|--------|
| BD / API | **Ninguno** |
| OpenAPI | **Ninguno** |
| `fetchPublicConfig` | Sin cambio contrato |

---

## 6) Cambios por capa

### Frontend — `PedidosCargaPage.tsx`

| Cambio | Detalle |
|--------|---------|
| Refactor `cargaHeadActions` | Eliminar Excel, hint suelto, IA y tipo del bundle actual `pedidosCargaPage__headerEnd` |
| Nueva sección | `renderPedidosCargaImportBand()` condicionado a visibilidad Excel |
| Hint | Mover dentro del wrapper `pedidos-carga-excel-toolbar` |
| Orden JSX | Banda antes de toolbar grabación y cabecera |
| Sin Excel | `CargaAsistenteIaSdkPanel` y tipo: comportamiento/layout **pre-CC44** (revertir solo posición, no props) |

### Frontend — `PedidosCargaPage.css`

| Cambio | Detalle |
|--------|---------|
| `.pedidosCargaImportBand*` | Grid/flex banda |
| Eliminar / ajustar | `pedidosCargaPage__headerEnd` empuje Excel a la derecha cuando ya no viva ahí |
| Espaciado | Gap hint → cabecera |

### Documentación producto

| Archivo | Cuándo |
|---------|--------|
| `pantalla-carga-comprobante-ui.md` § zona Excel | Cierre F o mismo PR si hay § dedicado |

---

## 7) Pruebas (Parte E — plan)

| Prueba | Comando / criterio |
|--------|-------------------|
| Vitest | Montaje `PedidosCargaPage` con mock `excelImportEnabled: true` → un solo `pedidos-carga-excel-toolbar` contiene hint |
| E2E existente | `frontend/tests/e2e/pedidosweb/pedidos-excel-import-gen.spec.ts` — `pedidos-carga-excel-toolbar` visible |
| Manual | Import + Captura IA; comparar screenshot CA-03 |

**Backend PHPUnit:** no aplica.

---

## 8) Plan de tareas (D)

Ver [D1-PLAN-CC-PQ-44.md](../updates/101-PedidosWeb/D1-PLAN-CC-PQ-44.md) — T1…T6.

| ID | Entregable |
|----|------------|
| T1–T2 | Markup banda + limpieza `headActions` |
| T3–T4 | CSS tokens |
| T5 | Vitest |
| T6 | E2E / smoke PQ |

---

## 9) Trazabilidad SDD (TR)

| Paso | Estado |
|------|--------|
| C | **Cerrado** 23/12/2026 |
| C1 | **Cerrado** 23/12/2026 — apto §11 |
| D1 | Cerrado 23/12/2026 (plan aplicado) |
| D | **Cerrado** 23/12/2026 — §12 |
| E | **Cerrado** 23/12/2026 — §13 |

---

## 10) Historial

| Fecha | Evento |
|-------|--------|
| 23/12/2026 | **Parte C** — TR creada desde SPEC + HU (B1) |
| 23/12/2026 | **Parte C1** — revisión ambigüedad; apto con observaciones |
| 23/12/2026 | **Parte D** — FE banda CC44 + Vitest |

---

## 12) Cierre D (23/12/2026)

| Ítem | Entregable |
|------|------------|
| T1–T2 | `PedidosCargaImportBand` + cableo `PedidosCargaPage` (`showPedidosCargaExcelImport`; `headActions` solo sin Excel) |
| T3–T4 | `PedidosCargaPage.css` — grid `pedidosCargaImportBand*`, gap compacto hacia toolbar |
| T5 | `PedidosCargaImportBand.test.tsx` |
| T6 | E2E `pedidos-excel-import-gen.spec.ts` (3/3) — §13 |

---

## 13) Cierre E (23/12/2026)

| Prueba | Comando | Resultado |
|--------|---------|-----------|
| Vitest banda | `cd frontend && npm test -- PedidosCargaImportBand` | **OK** (1 test) |
| E2E GEN-14 carga | Ver abajo | **OK** (3 tests, ~54s) |

**E2E (PowerShell):**

```powershell
Set-Location frontend
$env:CI = '1'
$env:VITE_API_BASE_URL = '/api/v1'
$env:VITE_E2E_FORCE_NATIVE = ''
npx playwright test tests/e2e/pedidosweb/pedidos-excel-import-gen.spec.ts
```

**Nota entorno:** con `reuseExistingServer` (dev sin `CI=1`), un `npm run dev` en `:3010` que apunte API Forge o con `VITE_E2E_FORCE_NATIVE=true` hace fallar el `login()` del spec **antes** de carga (no regresión CC44). Usar comando anterior o cerrar el dev server ajeno.

| CA TR | Evidencia E |
|-------|-------------|
| CA-04 | Oleada 1: `pedidos-carga-excel-toolbar` + testids GEN-14 visibles |
| CA-06 | Oleada 3-5: importar → hidratar grilla |
| CA-03 / CA-07 / CA-08 | Pendiente F1 manual / screenshot |

| Paso | Estado |
|------|--------|
| E | **Cerrado** 23/12/2026 |

---

## 11) Revisión C1 (ambigüedad)

| Campo | Valor |
|-------|--------|
| Skill | `tr-ambiguity-review` |
| Entradas | TR + [HU-101-077](../../03-historias-usuario/101-PedidosWeb/HU-101-077-carga-layout-excel-toolbar-cc44.md) + [SPEC CC44](../../05-open-spec/101-PedidosWeb/SPEC-101-10-update-cc-pq-44-2026-12-23-carga-layout-excel-toolbar.md) |
| Código referencia | `PedidosCargaPage.tsx` L1373–1443 (estado pre-D) |

### Resultado general

**Apto con observaciones.** TR ⊆ HU ⊆ SPEC; una variante DOM (grid `pedidosCargaImportBand`); sin API/BD. Dos implementadores convergerían en el mismo markup.

### Críticas (bloqueantes)

*Ninguna.*

### Menores / observaciones

| ID | Tema | Nota |
|----|------|------|
| O-01 | `data-testid` | Hoy el testid está en el `<p>` del hint; D debe moverlo al **wrapper** sin romper E2E (mismo id, ancestro incluye toolbar GEN-14). |
| O-02 | RN-05 / gap | Acotar en D el selector: `margin-bottom` en `.pedidosCargaImportBand` **o** regla adyacente franja→`pedidosCargaPage__toolbar`/cabecera; no reducir `gap` global de toda `.pedidosCargaPage` si afecta otros bloques. |
| O-03 | Vitest | `PedidosCargaPage` es pesado; T5 puede usar `render` parcial del bloque extraído **o** mock mínimo de shell + `fetchPublicConfig` — documentar en commit D. |
| O-04 | CA-03 | Sigue **cualitativo** vs captura CC44; F1 comparativo obligatorio. |
| O-05 | HU RN-09 | HU aún menciona dos variantes; **SoT implementación = TR §4 grid único** (alineado SPEC diagrama). |

### Contradicciones

*Ninguna TR ↔ SPEC.* HU RN-09 textualmente dual; resuelto por TR RN-09 + §4 (grid).

### Supuestos validados

- Visibilidad Excel: `excelImportEnabled && !isImportacionMasivaReadonly && !isNativeApp()`.
- Sin Excel: `cargaHeadActions` conserva tipo + IA como hoy (L1373–1414).
- `headActions` puede ser `null` o vacío cuando la banda absorbe tipo+IA+Excel.

### Preguntas al usuario

*Ninguna* para iniciar D.

### Recomendaciones pre-D

1. Extraer `renderPedidosCargaImportBand()` (o componente local) para T5 testeable.
2. Smoke: tenant con import ON + OFF en la misma sesión de regresión.

### Veredicto

**Puede pasar a D1/D: Sí**