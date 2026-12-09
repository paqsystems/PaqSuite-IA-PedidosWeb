# HU-101-072 — Carga pedidos: asistente IA fase 1 visual (§5.3)

| Campo | Valor |
|-------|--------|
| **ID** | HU-101-072-ui-profesional-carga-asistente-visual |
| **SPEC origen** | SPEC-001-ui-profesional-paqsuite §5.3 (Framework) + normas §9 |
| **Jira** | [PIAPEDWEB-88](https://paqsystems.atlassian.net/browse/PIAPEDWEB-88) |
| **Épica Framework** | [PIAFRAME-166](https://paqsystems.atlassian.net/browse/PIAFRAME-166) |
| **Oleada** | Host-PW (proceso dominio) |
| **Superficie** | **web** desktop (mobile: policy existente; sin workspace desktop tal cual) |
| **Prioridad** | Must |
| **Estado** | **Pendiente** — B1 enriquecida 2026-12-07 |
| **Decisión A1** | **Q5-A:** fase 1 visual; fase 2 `.ps-row-pending` / bloqueo grabación → TR separada |
| **Dependencias** | [HU-101-071](./HU-101-071-ui-profesional-adopcion-sdk.md); SDK shell/tokens |
| **TR** | fase 1: [TR-SPEC-101-072-fase1](../../../04-tareas/updates/101-PedidosWeb/TR-SPEC-101-072-ui-profesional-carga-asistente-fase1.md) · [PIAPEDWEB-91](https://paqsystems.atlassian.net/browse/PIAPEDWEB-91) · fase 2: [TR-SPEC-101-072-fase2](../../../04-tareas/updates/101-PedidosWeb/TR-SPEC-101-072-ui-profesional-carga-asistente-fase2.md) · [PIAPEDWEB-90](https://paqsystems.atlassian.net/browse/PIAPEDWEB-90) |
| **GEN** | **GEN-01** · dominio PedidosWeb; panel vía SDK/homólogo §5.3 |

## Trazabilidad SPEC

| SPEC | Cobertura HU |
|------|----------------|
| Objetivo 5 · §3.1 Host-PW carga | Alcance fase 1 |
| CA-04 épica | **Fuera** fase 1; TR fase 2 |
| A1 Q5 | Alcance / fuera alcance |
| Normas §9 sticky bar, totales, `.ps-row-pending` | Visual fase 1; pendientes comportamiento fase 2 |
| §4 no recalcular totales en cliente | Regla negocio |

## Narrativa

Como **vendedor en carga de pedidos o presupuestos**, quiero el **workspace visual** del prototipo (cabecera workflow, renglones, panel `.ps-assistant`, barra totales), para operar con claridad **manteniendo** hoy el comportamiento de `pendingChoice` y totales server-side hasta cerrar fase 2.

## Contexto funcional

Piloto visual del asistente IA de PedidosWeb. Reutiliza motor/panel existente (`CargaAsistenteIaSdkPanel` o sucesor); no inventa APIs. **SPEC CA-04** (IA plegada, totales baseline, bloqueo grabación con `.ps-row-pending`) se verifica completo solo en **fase 2** TR.

## Alcance fase 1 (incluido)

- Layout: `.ps-page-workspace`, `.ps-wf-zone`, `.ps-sticky-bar` con totales **leyendo misma fuente** que hoy (host).
- Panel asistente: `.ps-assistant`, chips visuales, estilos §5.3 normas.
- Etiquetas renglón IA cuando el producto ya las expone; estilos `.ps-row-pending` **solo si** ya mapean al mismo concepto sin cambiar API (si no, estilos preparatorios sin bloqueo grabación nuevo — documentar en TR).
- i18n §5.3.4 en 5 locales producto donde SDK no cubra.
- `data-testid` workflow + asistente.

## Fuera de alcance (fase 2)

- Unificar semántica `pendingChoice` ↔ `.ps-row-pending` y bloqueo grabación (SPEC CA-04).
- Cambios envelope, SP, cálculo totales en cliente.
- IA plegada al abrir si requiere cambio de estado no visual (definir en TR fase 2 si aplica).

## Reglas de negocio

1. Totales barra = fuente de verdad actual (normalmente server); no recalcular en cliente salvo TR explícita (normas §9).
2. Servicios IA existentes; sin nuevos endpoints.
3. Desktop only para layout completo §5.3; mobile policy PedidosWeb intacta.

## Criterios de aceptación — fase 1

- [ ] **CA-01 (web):** Pantalla carga/presupuesto usa clases `ps-*` y `--ps-*`; sin CSS host en `.dx-datagrid-rowsview`.
- [ ] **CA-02 (web):** Panel asistente operativo (abrir, enviar mensaje/flujo actual) en desktop.
- [ ] **CA-03:** Smoke grabar pedido y asistente: sin regresión funcional vs baseline pre-épica.
- [ ] **CA-04:** Totales en sticky bar coinciden con valores mostrados antes del rediseño en caso de prueba documentado en TR.
- [ ] **CA-05:** TR o nota **fase 2** enlaza gaps: `pendingChoice`, bloqueo grabación, IA plegada al abrir (SPEC CA-04).
- [ ] **CA-06 (mobile):** Ruta carga en native sigue policy; sin `ps-ia-workspace` desktop completo.

## Escenarios Gherkin

```gherkin
Feature: Carga pedidos UI profesional fase 1

  Scenario: Workspace visible
    Given un vendedor en carga de pedidos desktop
    When carga la pantalla con pin UI profesional
    Then existen zonas ps-page-workspace y ps-assistant
    And la barra de totales muestra importes del host

  Scenario: Asistente sin regresión
    Given flujo asistente IA habitual
    When el vendedor completa una sugerencia y graba pedido
    Then el pedido se persiste como en baseline

  Scenario: Fase 2 diferida
    Given renglones con pendingChoice true
    When fase 1 está activa
    Then no se exige bloqueo grabación nuevo por .ps-row-pending salvo que ya existiera
```

## Supuestos explícitos

- HU-101-071 merged o pin disponible en entorno de prueba.
- Inventario `pendingChoice` en D1 fase 2 (A1 Q5).

## Preguntas abiertas

| ID | Pregunta |
|----|----------|
| PO-09 | ¿Fase 1 incluye estilo visual de filas pendientes aunque no bloqueen grabar? (Default B1: sí estilo si hay mapping claro; bloqueo = fase 2.) |
| PO-10 | ¿Presupuestos comparten misma pantalla/componente que pedidos en scope TR? (Confirmar en C sin ampliar APIs.) |

## Riesgos

- Forzar CA-04 épica en fase 1 cambia negocio sin TR datos.
- Duplicar motor asistente en host viola regla **19**.

## B1 — lista para TR

**Lista para TR: Sí con observaciones** — fase 1 lista para TR adopción visual; **fase 2 obligatoria** para cerrar SPEC CA-04 épica.

## Trazabilidad

Relacionada [HU-101-066-cc31](./HU-101-066-cc31-carga-pedidos-sdk-update.md) en pin previo; esta HU es épica UI profesional.