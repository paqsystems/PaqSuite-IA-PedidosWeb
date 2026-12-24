# HU-101-078 — Capacitor carga: parámetro búsqueda remota artículos (CC #45)

Jira: [PIAPEDWEB-111](https://paqsystems.atlassian.net/browse/PIAPEDWEB-111)

| Campo | Valor |
|-------|--------|
| **ID** | HU-101-078-mobile-carga-articulos-busqueda-remota-cc45 |
| **SPEC origen** | [SPEC-101-17-update-cc-pq-45](../../05-open-spec/101-PedidosWeb/SPEC-101-17-update-cc-pq-45-2026-12-23-mobile-carga-articulos-busqueda-remota.md) |
| **SPEC base** | [SPEC-101-17-mobile-capacitor-pedidosweb](../../05-open-spec/101-PedidosWeb/SPEC-101-17-mobile-capacitor-pedidosweb.md) · [SPEC-101-10-update CC43](../../05-open-spec/101-PedidosWeb/SPEC-101-10-update-cc-pq-43-2026-12-22-carga-articulos-catalogo-remoto.md) (parámetro/motor web) |
| **Épica Jira** | [PIAPEDWEB-110](https://paqsystems.atlassian.net/browse/PIAPEDWEB-110) |
| **GEN** | GEN-22 (Capacitor), GEN-10 (parámetro), GEN-11 (SelectBox) |
| **Superficie** | **mobile** (`isNativeApp()` — wizard `PedidosCargaMobilePage` / `usePedidosCargaMobile`) |
| **Prioridad** | Must (Lacapol / CC42-03 freeze) |
| **Estado** | **Pendiente** |
| **TR relacionada** | [TR-SPEC-101-17-cc45](../../04-tareas/101-PedidosWeb/TR-SPEC-101-17-cc45-mobile-carga-articulos-busqueda-remota.md) · [PIAPEDWEB-112](https://paqsystems.atlassian.net/browse/PIAPEDWEB-112) |
| **CC** | [CC #45](../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-45--capacitor-carga-parámetro-búsqueda-remota-artículos) — CC45-01 |

## Trazabilidad SPEC → HU

| SPEC (CA / decisión / A1) | Esta HU |
|---------------------------|---------|
| CA-45-01 default precarga mobile | CA-01 |
| CA-45-02 sin precarga 10k al montar (remoto) | CA-02 |
| CA-45-03 combo remoto sin catálogo completo | CA-03 |
| CA-45-04 lista precios + agregar renglón | CA-04 |
| CA-45-05 Vitest política mount | CA-05 |
| CA-45-06 build:mobile + smoke true/false | CA-06 |
| Política `pedidosCargaCatalogoMountPolicy` | RN-02, RN-03, alcance |
| Reuso `useArticulosCargaDataSource` | Alcance; entregables TR |
| Orden efectos parametros antes stock | RN-01, AMB-M-45-02 |
| Gates wizard sin bloqueo remoto | RN-04, AMB-M-45-03 |
| `PedidosCargaArticuloSelectRemoto` preferido | Alcance TR; AMB-M-45-01 |
| Umbral 4 + teclas (CC43) | RN-08 |
| Hint CA-43-09 en paso Artículos | CA-07, AMB-M-45-08 |
| Flag al montar wizard | RN-06, AMB-M-45-04 |
| `shouldPrecargarArticulosPreciosPorLista` remoto | RN-05 |
| CC42-03 freeze | Objetivo; CA-02/06 |
| Sin SP/API nuevos | Fuera de alcance BE |
| Web CC43 | Fuera de alcance (ya cerrado) |

## Narrativa

Como **usuario que carga pedidos en la app mobile PedidosWeb (Capacitor)**,  
quiero **que la app respete el mismo parámetro de búsqueda remota de artículos que la versión web**,  
para **no congelar el dispositivo con catálogos grandes (Lacapol) y seguir usando precarga local donde el catálogo es chico**.

## Contexto funcional

CC #43 cerró el modo **precarga vs búsqueda remota** en **web**. El wizard mobile sigue precargando ~10 000 artículos siempre y bloquea pasos con `PedidosCargaArticulosStockLoadPanel`. CC45-01 cablea el **mismo booleano** `articulosCargaBusquedaRemota` reutilizando policies y hooks FE ya probados en web, sin cambiar backend.

## Alcance incluido

- **API:** leer `articulosCargaBusquedaRemota` desde `fetchParametrosCarga` en `usePedidosCargaMobile` (default **`false`** si falla API o campo ausente).
- **Mount:** aplicar `shouldPrecargarArticulosStockEnMount`, `shouldPrecargarArticulosPreciosPorLista`, `shouldBloquearClientePorPrecargaStock`, `shouldMostrarPanelPrecargaStock` — **no** duplicar reglas en el hook.
- **Secuencia:** resolver parámetros **antes** de disparar `loadArticulosStock` (RN-01).
- **Paso Artículos:** modo precarga = `SelectBox` + `articulosOrdenados` actual; modo remoto = `useArticulosCargaDataSource` / `PedidosCargaArticuloSelectRemoto` (o envoltorio mínimo TR) con CustomStore y política `articulosCargaLoadPolicy`.
- **Wizard:** `canAdvanceFromStep` y visibilidad del panel de precarga alineados a policies (remoto no espera stock masivo).
- **i18n / testid:** `pedidos.carga.*` existentes; **`data-testid="carga-mobile-step-articulos"`** estable; hint remoto paridad web.
- **Tests:** Vitest mount mobile + policies compartidas; reutilizar tests `articulosCargaLoadPolicy` / remote load donde aplique.
- **Verificación:** `npm run build:mobile` + smoke emulador/dispositivo tenant **true** y **false** (CA-06).

## Fuera de alcance

- Cambios backend, seed, SQL o OpenAPI (CC43 ya entregado).
- `PedidosCargaPage` web.
- Pivot, Excel import, admin seguridad mobile.
- Sustituir wizard completo por kardex.
- Heurística automática por tamaño de catálogo.

## Reglas de negocio

| ID | Regla |
|----|--------|
| **RN-01** | No ejecutar `loadArticulosStock` hasta que `fetchParametrosCarga` haya resuelto (éxito o fallo); en fallo, flag efectivo **`false`**. |
| **RN-02** | **`articulosCargaBusquedaRemota !== true`**: mantener precarga stock al montar, precios por lista, panel `PedidosCargaArticulosStockLoadPanel` y `articulosOrdenados` en SelectBox (regresión Quento/Ankas). |
| **RN-03** | **`articulosCargaBusquedaRemota === true`**: **no** precarga stock 10k al montar; **no** panel bloqueante por precarga masiva; **no** `dataSource` con catálogo completo en combo vacío. |
| **RN-04** | Modo remoto: avance de pasos **no** depende de `articulosStockPrecargaPendiente` (gates vía policies mount). |
| **RN-05** | Modo remoto: **no** precarga masiva de precios por lista cuando `shouldPrecargarArticulosPreciosPorLista` es false; precio/disponible del ítem desde búsqueda/lookup puntual (paridad CC43). |
| **RN-06** | Flag leído al **montar** el wizard; cambio en GEN-10 requiere **reentrar** a carga. |
| **RN-07** | Sin lista de precios válida en cabecera, combobox artículo **deshabilitado** (precarga y remoto). |
| **RN-08** | Modo remoto: umbral **4** caracteres; disparo **Tab, Enter, ArrowDown, ArrowUp**; `q` en servidor; `page_size` ≤ 1000. |
| **RN-09** | Modo remoto: **Agregar renglón** sigue reglas equivalentes a web (`shouldEnableAgregarRenglonArticulos` o helper portado — TR). |
| **RN-10** | `readOnly` / edición / copia: aplicar mismas políticas de precarga que web cuando corresponda (TR detalla modos del wizard). |

## Criterios de aceptación

Etiqueta **mobile** salvo regresión explícita.

- [ ] **CA-01 (mobile):** Parámetro **inactivo** (demo/Quento o mock): wizard carga — precarga stock, paso Artículos con selección y agregar renglón **sin regresión**.
- [ ] **CA-02 (mobile):** Parámetro **activo**: al abrir carga native **no** se observa `fetchArticulosStockCatalogoCarga` / request equivalente `page_size=10000` al montar; wizard **no** queda bloqueado por panel precarga masiva.
- [ ] **CA-03 (mobile):** Parámetro activo, paso Artículos: abrir combo sin búsqueda — **sin** miles de ítems en memoria/DOM; UI usable para tipear.
- [ ] **CA-04 (mobile):** Parámetro activo: sin lista válida → combo deshabilitado; con lista, ≥4 chars + Enter/Tab/flechas → API con `q`; agregar renglón habilitado según RN-09.
- [ ] **CA-05 (mobile):** Vitest: hook mobile no llama precarga stock si flag true (mock `parametrosCarga`); policies mount sin fork.
- [ ] **CA-06 (mobile):** `npm run build:mobile` OK; smoke en al menos un tenant/fixture con parámetro **true** y uno **false** (emulador o dispositivo).
- [ ] **CA-07 (mobile):** Modo remoto muestra hint i18n equivalente a web (≥4 caracteres, confirmación tecla).

## Escenarios Gherkin

```gherkin
Feature: Catálogo artículos en carga mobile (CC 45)

  Scenario: Catálogo chico mantiene precarga en Capacitor
    Given la app nativa PedidosWeb
    And el parámetro ArticulosCargaBusquedaRemota está inactivo
    When abro el wizard de carga de pedidos
    Then se precarga el catálogo de stock como hoy
    And puedo elegir artículo en el paso Artículos y agregar renglón

  Scenario: Lacapol evita precarga masiva en mobile
    Given el parámetro ArticulosCargaBusquedaRemota está activo
    When abro el wizard de carga de pedidos
    Then no se descarga el catálogo completo al montar
    And no veo el panel bloqueante de precarga de diez mil artículos

  Scenario: Búsqueda remota en paso Artículos
    Given búsqueda remota activa en mobile
    And tengo lista de precios válida en cabecera
    When avanzo al paso Artículos
    And escribo "TABL" y confirmo con Enter
    Then el sistema consulta artículos con q "TABL" en el servidor
    And puedo seleccionar un resultado y agregarlo al comprobante

  Scenario: Parámetros antes de precarga
    Given búsqueda remota activa
    When inicio el wizard
    Then el sistema espera parametros-carga antes de decidir precarga de stock
```

## Entregables esperados (TR)

| Área | Entregable |
|------|------------|
| FE mobile | `usePedidosCargaMobile.ts` — secuencia parametros + ramas mount; gates wizard |
| FE mobile | `PedidosCargaMobilePage.tsx` — paso Artículos precarga vs remoto |
| FE compartido | Import policies + `useArticulosCargaDataSource` / `PedidosCargaArticuloSelectRemoto` |
| Tests | Vitest mount mobile; extensión tests policy si falta cobertura |
| Verificación | `build:mobile`; smoke true/false; nota relación CC42-03 en F1 |
| Docs | TR enlaza SPEC-101-17-update CC45 + esta HU |

## Supuestos explícitos

- Backend y parámetro ERP ya desplegables (CC43); Lacapol puede activar `Valor_Bool=1` por SQL/ABM.
- `isNativeApp()` detecta Capacitor en APK (SDK + override E2E).
- Hooks web de búsqueda remota son SoT de política (umbral 4, teclas, cooldown).
- Edición/copia en mobile siguen rutas ya soportadas por el wizard; TR confirma `readOnly`.

## Preguntas abiertas

- Ninguna bloqueante para TR (A1 + B1).

## Riesgos de ambigüedad

- CC42-03 residual si freeze no desaparece del todo (F1 documenta).
- Layout del combo remoto dentro del wizard (TR elige mount de componente sin duplicar motor).
- Race si usuario avanza muy rápido antes de parametros (mitigar RN-01 en TR + test).

## Adopción SDK (no reimplementar)

- **GEN-22** — solo rama `isNativeApp()`; no fork shell web.
- **GEN-11** — SelectBox DevExtreme; CustomStore del hook existente.
- Parámetro vía API existente (**GEN-10** ya en CC43); sin ABM nuevo.

## Cierre B1 (23/12/2026)

| Campo | Valor |
|-------|--------|
| **Método** | Skill `enrich-user-story` |
| **Evidencia** | SPEC CC45 (A + A1); RN-01…10 / CA-01…07; 4 escenarios Gherkin |
| **Veredicto** | **Lista para TR: Sí** |

## Veredicto B1

**Lista para TR:** **Sí**

## Historial

| Fecha | Evento |
|-------|--------|
| 23/12/2026 | **Parte B** — HU desde SPEC CC45 |
| 23/12/2026 | **Parte B1** — enriquecida; lista para C |
| 23/12/2026 | **Parte C** — TR-SPEC-101-17-cc45 · PIAPEDWEB-112 |