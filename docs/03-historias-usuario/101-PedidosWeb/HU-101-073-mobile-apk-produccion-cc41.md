# HU-101-073 — APK Capacitor producción Forge (CC #41)

Jira: [PIAPEDWEB-94](https://paqsystems.atlassian.net/browse/PIAPEDWEB-94)

| Campo | Valor |
|-------|--------|
| **ID** | HU-101-073-mobile-apk-produccion-cc41 |
| **SPEC origen** | [SPEC-101-17-update-cc-pq-41](../../05-open-spec/101-PedidosWeb/SPEC-101-17-update-cc-pq-41-2026-12-20-apk-produccion-forge.md) |
| **SPEC base** | [SPEC-101-17-mobile-capacitor-pedidosweb](../../05-open-spec/101-PedidosWeb/SPEC-101-17-mobile-capacitor-pedidosweb.md) |
| **Épica Jira** | [PIAPEDWEB-93](https://paqsystems.atlassian.net/browse/PIAPEDWEB-93) |
| **GEN** | GEN-22, GEN-07, GEN-02 |
| **Superficie** | **mobile** (Capacitor Android Must; iOS Should) |
| **Prioridad** | Must |
| **Estado** | **Pendiente de Revisión** — Parte **D** 20/12/2026 |
| **TR relacionada** | [TR-SPEC-101-17-cc41-mobile-apk-produccion](../../04-tareas/101-PedidosWeb/TR-SPEC-101-17-cc41-mobile-apk-produccion.md) |
| **CC** | [CC #41](../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-41--capacitor-apk-producción-forge-url-licencia-dx-menú) |

## Trazabilidad SPEC → HU

| SPEC (entregable / CA) | Esta HU |
|------------------------|---------|
| CA-41-01 URL Forge sin override | CA-01 |
| CA-41-02 Migración override obsoleto | CA-02 |
| CA-41-03 Sin banner evaluación DX | CA-03 |
| CA-41-04 Menú stock + segundo proceso v3 | CA-04 |
| CA-41-05 Engranaje GEN-22 + restaurar producción | CA-05 |
| Alcance §1 URL API GEN-22 | CA-01, CA-02, CA-05; RN-01…RN-04 |
| Alcance §2 Licencia GEN-02 | CA-03; RN-05…RN-06 |
| Alcance §3 Menú GEN-07 | CA-04; RN-07…RN-08 |
| Alcance §4 Ritual build / manual | CA-06 (documentación smoke; detalle TR) |
| Hosts obsoletos (lista A1) | CA-02; RN-03 |
| AMB-M-41-04 error menú visible | CA-07 |

## Narrativa

Como **usuario de PedidosWeb en app mobile (Capacitor)**,  
quiero **instalar un APK que por defecto use el backend productivo Forge**, con **licencia DevExtreme válida** y **menú lateral operativo**,  
para **operar sin URLs de laboratorio ocultas ni pantallas rotas**.

## Contexto funcional

El producto mobile v1–v3 está cerrado (stock, consultas kardex, carga). Este CC corrige el **empaquetado y cableado** del APK contra `https://pedidosweb-paqsystems.on-forge.com/api/v1`: una sola vía de override (GEN-22), migración de Preferences legacy y shell/menú coherentes con la API correcta.

## Alcance incluido

- Runtime native: base API embebida vía `VITE_MOBILE_API_BASE_URL` y bootstrap antes del primer `apiRequest` / menú.
- Migración one-shot Preferences (copiar clave host legacy → GEN-22; purgar hosts obsoletos de lista SPEC).
- `MobileConfigPopup`: leer/escribir override solo con exports SDK; acción «Restaurar URL de producción».
- Licencia DX: build mobile con `VITE_DEVEXPRESS_LICENSE_KEY` (LCP); init antes de widgets; configuración Capacitor de hostname alineada a Forge (según SPEC/A1).
- Menú: `MenuSidebar` + filtro `pedidosWebMobilePolicy` v3; drawer ☰ usable; feedback si falla la carga (no panel vacío silencioso).
- Ritual build reproducible y nota en manual programador (URL embebida vs override).

## Fuera de alcance

- Nuevos procesos mobile o cambios de policy v3 (salvo regresión).
- Backend Forge, catálogo `pq_menus`, APIs nuevas.
- Play Store / TestFlight.
- Pivot, Excel import, admin seguridad, `openInNewTab` (inalterado SPEC-101-17).

## Reglas de negocio

| ID | Regla |
|----|--------|
| **RN-01** | En native, la URL efectiva para `apiRequest` y `MenuSidebar` debe salir de **GEN-22** (embebida o override SDK), no de una clave Preferences paralela del host. |
| **RN-02** | URL embebida por defecto del APK de producción: `https://pedidosweb-paqsystems.on-forge.com/api/v1`. |
| **RN-03** | Si el override GEN-22 contiene un host obsoleto (`backankas.on-forge.com`, `backquentopedidosweb`, `backend.pedidosweb.paqsystems.com`), la migración lo **elimina** al iniciar la app actualizada. |
| **RN-04** | Si existe `pedidosweb.mobile.apiBaseUrlOverride` sin override SDK, copiar a GEN-22 y borrar la clave host (una vez). |
| **RN-05** | Build `npm run build:mobile` en producción **falla** sin `VITE_DEVEXPRESS_LICENSE_KEY` válida (LCP). |
| **RN-06** | Post-login en native no debe mostrarse el banner naranja de evaluación DevExtreme. |
| **RN-07** | El menú visible respeta exclusiones mobile y rutas `pedidosWebMobilePolicy` v3. |
| **RN-08** | Navegación desde el menú es **in-app** (sin `openInNewTab`). |

## Criterios de aceptación

Etiqueta **mobile** salvo CA-06 (operación).

- [ ] **CA-01 (mobile):** Instalación limpia (sin override GEN-22): «Probar conexión» en engranaje, login y carga de menú usan `https://pedidosweb-paqsystems.on-forge.com/api/v1`.
- [ ] **CA-02 (mobile):** Tras instalar encima de una versión con override `backankas` (u otro host de lista obsoleta), la app **no** vuelve a llamar a ese host.
- [ ] **CA-03 (mobile):** Tras login exitoso, el shell **no** muestra banner naranja de evaluación DevExtreme.
- [ ] **CA-04 (mobile):** Menú ☰ muestra **consulta stock** y **al menos un** segundo proceso permitido en v3 (según permisos del usuario smoke); tap navega in-app a la ruta correspondiente.
- [ ] **CA-05 (mobile):** En engranaje se ve el override real (GEN-22); «Restaurar URL de producción» deja solo la URL embebida del APK (sin override persistente).
- [ ] **CA-06 (común):** Manual del programador (§1.12–§1.14) distingue URL embebida vs override y la única clave GEN-22.
- [ ] **CA-07 (mobile):** Si el menú no puede cargarse (red/401/403), el drawer muestra estado de error o reintento (labels GEN-07), no un panel lateral vacío sin mensaje.

## Escenarios Gherkin

```gherkin
Feature: APK mobile producción Forge (CC 41)

  Scenario: Primera instalación usa Forge embebido
    Given app native PedidosWeb instalada sin override GEN-22
    And build mobile con VITE_MOBILE_API_BASE_URL de producción Forge
    When abro la app y uso Probar conexión en configuración API
    Then la base API efectiva es https://pedidosweb-paqsystems.on-forge.com/api/v1
    When inicio sesión con tenant y credenciales válidas
    Then no veo banner de evaluación DevExtreme
    And el menú lateral lista al menos stock y otro proceso mobile v3

  Scenario: Actualización purga override backankas
    Given Preferences con override GEN-22 apuntando a backankas.on-forge.com
    When abro la versión corregida del APK
    Then el override obsoleto fue eliminado
    And las llamadas API usan la URL embebida Forge

  Scenario: Restaurar URL de producción en engranaje
    Given override GEN-22 guardado apuntando a un servidor de laboratorio no obsoleto
    When elijo Restaurar URL de producción en configuración API
    Then no queda override GEN-22 persistente
    And Probar conexión usa la URL embebida del APK

  Scenario: Menú con fallo de API
    Given sesión autenticada
    And el endpoint de menú no responde o devuelve error
    When abro el menú lateral
    Then veo mensaje de error o acción reintentar
    And no veo un drawer vacío sin explicación
```

## Supuestos explícitos

- Backend Forge productivo accesible desde la red del dispositivo o emulador usado en smoke.
- Usuario de prueba con permiso de stock y al menos otra consulta mobile v3.
- El pin actual de `@paqsuite/react-core` expone lectura/escritura de override API mobile (GEN-22).

## Preguntas abiertas

- Ninguna bloqueante para TR (cierre A1).

## Riesgos de ambigüedad

- Licencia DX podría seguir fallando en WebView pese a hostname; F1 documenta escalación comercial sin relajar CA-03.
- Usuario con override lab **no** obsoleto conserva su URL hasta restaurar manualmente (comportamiento esperado).

## Adopción SDK (no reimplementar)

- `bootstrapApiBaseUrl`, `hydrateApiBaseUrlCache`, `readApiBaseUrlOverride`, `writeApiBaseUrlOverride`, `clearApiBaseUrlOverride` (`@paqsuite/react-core`).
- `MenuSidebar` GEN-07 con `t`, `locale`, `labels` y `onItemsLoaded` según reglas host.

## Cierre B1 (20/12/2026)

| Campo | Valor |
|-------|--------|
| **Método** | Skill `enrich-user-story` |
| **Veredicto** | **Lista para TR: Sí** |
| **Evidencia** | SPEC-101-17-update (A + A1); secciones RN, CA-01…07, Gherkin |

## Veredicto B1

**Lista para TR:** **Sí** — cerrado formalmente junto a Parte **C** (TR publicada).