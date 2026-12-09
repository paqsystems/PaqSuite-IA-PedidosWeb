# TR-SPEC-101-072 — Carga asistente IA fase 1 (visual)

| Campo | Valor |
|-------|--------|
| **HU** | [HU-101-072](../../../03-historias-usuario/updates/101-PedidosWeb/HU-101-072-ui-profesional-carga-asistente-visual.md) |
| **SPEC** | Framework SPEC-001-ui-profesional §5.3 (normas §9) |
| **Jira Story** | [PIAPEDWEB-88](https://paqsystems.atlassian.net/browse/PIAPEDWEB-88) |
| **Jira Task** | [PIAPEDWEB-91](https://paqsystems.atlassian.net/browse/PIAPEDWEB-91) |
| **Estado** | **Especificado** (Parte C 2026-12-07) |
| **Dependencias** | [TR-SPEC-101-071](./TR-SPEC-101-071-ui-profesional-adopcion-sdk.md) |
| **GEN** | GEN-01 (dominio) |

## Cierres B1 → C

| PO | Decisión |
|----|----------|
| PO-09 | Aplicar clase visual `.ps-row-pending` solo donde `pendingChoice` o flag host ya true; **no** nuevo bloqueo grabar en fase 1. |
| PO-10 | Alcance: **carga pedidos** pantalla principal + **presupuestos** si comparten `PedidosCargaPage` / wrapper; si ruta distinta, misma TR segunda sub-tarea sin API nueva. |

## Alcance D

1. Refactor markup `PedidosCargaPage` (y presupuesto si aplica): `.ps-page-workspace`, `.ps-wf-zone`, `.ps-sticky-bar` (totales desde estado/API **actual**).
2. Panel: reutilizar `CargaAsistenteIaSdkPanel` dentro `.ps-assistant`; solo clases/tokens.
3. i18n `pedidos.carga.workspace.*` / §5.3.4 en 5 JSON host.
4. `data-testid`: `pedidosCargaWorkflow`, `pedidosCargaAssistant`, `pedidosCargaStickyTotals`.
5. Sin cambios servicios IA / SP / envelope.

## Fuera de alcance (fase 2)

Ver [TR-SPEC-101-072-fase2](./TR-SPEC-101-072-ui-profesional-carga-asistente-fase2.md) — SPEC CA-04 épica.

## Criterios TR

TR-CA-01 tokens sin override grilla · TR-CA-02 asistente usable desktop · TR-CA-03 smoke grabar pedido · TR-CA-04 totales iguales caso prueba documentado · TR-CA-05 mobile policy.

## Tareas

T-PW72-01 layout workspace · T-PW72-02 asistente skin · T-PW72-03 i18n · T-PW72-04 smoke · T-PW72-05 enlace TR fase 2 en PR.