# F — CC PQ #35 — Tareas programadas

| Campo | Valor |
|-------|-------|
| **Estado** | **Smoke manual OK** 04/12/2026 |
| **F1 agente** | [F1-CC-PQ-35-verificacion-agente.md](./F1-CC-PQ-35-verificacion-agente.md) — 3ª pasada 2026-12-02 — **Aprobado con observaciones** |
| **Evidencia smoke** | [planilla](../../06-operacion/planilla-smoke-manual-cc30-38.md) §4 · **CA-35-04** |

## Automatizado — hecho

- [D](./D-CC-PQ-35-tareas-programadas-sdk.md) implementación + fix routing.
- [E](./E-CC-PQ-35-tests.md) Vitest, PHPUnit, Playwright **9/9**.

## Revisión humana — checklist

1. [x] Menú → **Tareas programadas** → aterrizaje en **Definiciones**.
2. [x] Solapas **Procesos → Definiciones → Ejecuciones → Historial** (clic real).
3. [x] **Nueva** definición BACKUP; guardar; visible en grilla.
4. [x] Ejecución manual y fila en **Historial**.
5. [x] Backup lab local (opcional CC #22/#23).

## Próximo paso

- Actualizar [CC #35](../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-35) a **Finalizado** cuando cierre Parte I.