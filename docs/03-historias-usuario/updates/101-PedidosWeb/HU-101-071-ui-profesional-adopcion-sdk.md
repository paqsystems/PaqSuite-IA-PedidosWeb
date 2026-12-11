# HU-101-071 — Adopción UI profesional SDK (piloto)

| Campo | Valor |
|-------|--------|
| **ID** | HU-101-071-ui-profesional-adopcion-sdk |
| **SPEC origen** | `PaqSuite-IA-FRAMEWORK` → `docs/05-open-spec/updates/001-Generalidades/SPEC-001-ui-profesional-paqsuite.md` |
| **Normas** | Framework `docs/02-producto/ui-professional/00-normas-confeccion-ui-profesional.md` |
| **Jira** | [PIAPEDWEB-87](https://paqsystems.atlassian.net/browse/PIAPEDWEB-87) |
| **Épica Framework** | [PIAFRAME-166](https://paqsystems.atlassian.net/browse/PIAFRAME-166) |
| **Oleada** | Host-PW (adopción transversal) |
| **Superficie** | web + **mobile** smoke build (sin nuevas UIs desktop excluidas) |
| **Prioridad** | Must |
| **Estado** | **Pendiente** — B1 enriquecida 2026-12-07 |
| **Dependencias** | Publicación SDK oleadas sdk-1…sdk-3 (Framework) |
| **TR** | [TR-SPEC-101-071](../../../04-tareas/updates/101-PedidosWeb/TR-SPEC-101-071-ui-profesional-adopcion-sdk.md) · [PIAPEDWEB-89](https://paqsystems.atlassian.net/browse/PIAPEDWEB-89) |
| **GEN** | **GEN-19** · **GEN-01** · **GEN-07** · **GEN-11** · **GEN-02** · footer **46** |

## Trazabilidad SPEC

| SPEC | Cobertura HU |
|------|----------------|
| §3.1 Host-PW | Alcance imports/limpieza |
| CA-01 épica (3 apariencias) | CA-03 |
| CA-05 hex host | CA-01 |
| CA-07 checklist piloto | CA-04 |
| Objetivo 7 §Fase 6 parcial | CA-03 ampliado |
| Normas §10 checklist host | CA-01…04 |

## Narrativa

Como **usuario de PedidosWeb**, quiero la aplicación **heredando shell, login y grillas** del pin SDK UI profesional, para ser el **primer host** que valida el rediseño en preview/develop **sin** regresiones de carga pedidos ni CSS que pisen tokens.

## Contexto funcional

**Host piloto** obligatorio del SPEC (§1, §3.1). No implementa picker empresas (SDK-2) ni panel carga §5.3 (HU-101-072); solo adopción transversal y limpieza. Ritual bump y Cloudsmith (**45**) aplican.

## Alcance incluido

- Pin `@paqsuite/react-core` / `paqsuite/laravel-core` oleada épica; `npm ci` / `composer install` con locks.
- Diff template `create-app` (**43**): imports CSS, bootstrap i18n grilla/menú.
- Orden carga §3.3 normas.
- Retirar overrides documentados (superficie grilla/pivot, shellAppearanceBridge, hex locales).
- Smoke: login logo, menú FR/EN, footer `empresa`≠`cliente` (**46**), consulta con grilla + booleano si existe.
- `npm run build:mobile` sin error; policy **80** sin rutas nuevas excluidas.
- Doc `docs/06-operacion/adopcion-ui-profesional-pedidosweb.md` (o sección runbook) en TR si aplica entregable SPEC §5.

## Fuera de alcance

- Rediseño pantalla carga asistente (HU-101-072).
- ABM empresas / selector 24 (SDK-2 en Framework; host solo hereda tras bump).
- Cambios APIs pedidos.

## Reglas de negocio

1. Sin `themes.current` ni `data-ps-*` seteados en host fuera de callbacks SDK.
2. Carga pedidos funcional idéntica pre/post adopt visual (smoke manual).
3. Mobile: no portar `ps-ia-workspace` (normas P-07).

## Criterios de aceptación

- [ ] **CA-01 (web/mobile build):** Grep `frontend/src`: sin `#RRGGBB` nuevo salvo excepciones TR listadas (SPEC CA-05 en host).
- [ ] **CA-02:** `registerGridI18nResources` + `MenuSidebar` `t`/`locale` sin regresión.
- [ ] **CA-03 (web):** Smoke **≥3 apariencias** empresa (`paqsuite.*`): al menos 2 claras + 1 oscura, densidad `estandar` (SPEC CA-01).
- [ ] **CA-04:** Login + un proceso con grilla OK en preview/develop (SPEC CA-07 piloto).
- [ ] **CA-05:** Carga pedidos smoke: grabar/consultar sin error nuevo en consola atribuible a CSS.
- [ ] **CA-06 (mobile):** `build:mobile` + `cap sync` según runbook producto si hubo touch `frontend/`.

## Escenarios Gherkin

```gherkin
Feature: Piloto PedidosWeb — adopción SDK UI profesional

  Scenario: Shell con tokens nuevos
    Given empresa con tema paqsuite.violet.generic
    When el usuario inicia sesión en PedidosWeb preview
    Then el shell muestra estilos ps-* y data-ps-theme coherente
    And el footer muestra código tenant y nombre instalación distintos

  Scenario: Grilla sin override host
    When abro consulta stock con ProcessDataGrid
    Then no hay reglas CSS host en .dx-datagrid-rowsview que fijen background

  Scenario: Sin regresión carga pedidos
    Given un pedido de prueba
    When completo flujo grabar habitual
    Then el pedido queda guardado como antes del cambio visual
```

## Supuestos explícitos

- Forge/Vercel tienen `CLOUDSMITH_READ_TOKEN` para el pin (**45**).
- SDK-1…3 publicados antes del merge TR PedidosWeb.

## Preguntas abiertas

| ID | Pregunta |
|----|----------|
| PO-08 | ¿Ruta exacta del doc operativo host en repo PW vs solo Framework `adopcion-ui-profesional.md`? (TR define.) |

## Riesgos

- Pin SDK sin sdk-3 deja shell viejo y falla percepción piloto.
- Olvidar quitar overrides locales anula tokens GEN-19.

## B1 — lista para TR

**Lista para TR: Sí** (PO-08 en TR adopción).

## Trazabilidad

Índice Framework: `docs/03-historias-usuario/updates/001-Generalidades/README-UI-PROF.md`.