# TR-SPEC-101-072 — Carga asistente IA fase 2 (comportamiento §5.3)

| Campo | Valor |
|-------|--------|
| **HU** | [HU-101-072](../../../03-historias-usuario/updates/101-PedidosWeb/HU-101-072-ui-profesional-carga-asistente-visual.md) |
| **SPEC** | SPEC-001-ui-profesional **CA-04** · A1 **Q5** |
| **Jira Story** | [PIAPEDWEB-88](https://paqsystems.atlassian.net/browse/PIAPEDWEB-88) |
| **Jira Task** | [PIAPEDWEB-90](https://paqsystems.atlassian.net/browse/PIAPEDWEB-90) |
| **Estado** | **Especificado** (Parte C 2026-12-07) |
| **Dependencias** | [TR fase 1](./TR-SPEC-101-072-ui-profesional-carga-asistente-fase1.md) **F1**; inventario `pendingChoice` en D1 |
| **Bloquea cierre** | SPEC CA-04 épica |

## Alcance D

1. **Inventario** (D1 obligatorio): mapeo fila grid ↔ `pendingChoice` ↔ renglón API; gap documentado.
2. IA **plegada** al abrir pantalla si no lo hace fase 1 (estado UI + UX SPEC CA-04).
3. Filas `.ps-row-pending` alineadas semántica acordada; **bloqueo grabar** con pendientes sin resolver (mismo mensaje i18n producto).
4. Totales: confirmar paridad baseline SPEC (sin recalcular en cliente salvo ya existente).
5. Tests: unit/e2e mínimo bloqueo grabar + al menos un caso pendiente.

## Fuera de alcance

- Nuevo motor IA / endpoints.

## Criterios TR

| ID | Criterio |
|----|----------|
| TR-CA-01 | SPEC CA-04 checklist completo |
| TR-CA-02 | No regresión fase 1 visual |
| TR-CA-03 | OpenSpec update o nota en HU si contrato API cambia |

## Tareas

T-PW72F2-01 inventario D1 · T-PW72F2-02 UI pendientes · T-PW72F2-03 bloqueo grabar · T-PW72F2-04 tests · T-PW72F2-05 F1 épica CA-04.

**No iniciar D hasta fase 1 en Verificando/F1.**