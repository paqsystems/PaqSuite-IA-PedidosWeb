# F — CC PQ #35 — Tareas programadas

| Campo | Valor |
|-------|-------|
| **Estado** | **Pendiente de revisión humana** |
| **F1 agente** | [F1-CC-PQ-35-verificacion-agente.md](./F1-CC-PQ-35-verificacion-agente.md) — 3ª pasada 2026-12-02 — **Aprobado con observaciones** |
| **Bloqueo cierre** | Smoke **CA-35-04** (batch CC #30–#37, responsable usuario) |

## Automatizado — hecho

- [D](./D-CC-PQ-35-tareas-programadas-sdk.md) implementación + fix routing.
- [E](./E-CC-PQ-35-tests.md) Vitest, PHPUnit, Playwright **9/9**.

## Revisión humana — checklist

1. Menú → **Tareas programadas** → aterrizaje en **Definiciones** (redirect desde índice).
2. Solapas **Procesos → Definiciones → Ejecuciones → Historial** (clic real, no solo URL).
3. **Nueva** definición BACKUP desde toolbar; guardar; aparece en grilla.
4. Ejecución manual y fila en **Historial**.
5. Backup real / scheduler (opcional en este cierre; cubierto por CC #22/#23 si aplica).

## Tras smoke OK

- Actualizar estado en [CC #35](../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-35) a **Finalizado** (o observaciones documentadas).
- Parte **I** / merge según política del batch.