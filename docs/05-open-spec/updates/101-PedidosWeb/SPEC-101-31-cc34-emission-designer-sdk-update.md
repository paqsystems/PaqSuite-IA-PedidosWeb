# SPEC-101-31-update CC #34 — Diseñador de reportes con SDK

Jira: [PIAPEDWEB-71](https://paqsystems.atlassian.net/browse/PIAPEDWEB-71)

| Campo | Valor |
|-------|-------|
| **SPEC origen** | [SPEC-101-27-adopcion-sdk-framework](../../101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) |
| **CC origen** | [Control de Calidad #34](../../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-34) |
| **Estado** | **Especificado** (Parte G 02/12/2026) |
| **Alcance** | Proceso diseñador de reportes (`/general/diseniador-reportes`) |
| **HU relacionada** | [HU-101-069-cc34-emission-designer-sdk-update](../../../03-historias-usuario/updates/101-PedidosWeb/HU-101-069-cc34-emission-designer-sdk-update.md) |
| **TR relacionada** | [TR-SPEC-101-31-cc34-emission-designer-sdk-update](../../../04-tareas/updates/101-PedidosWeb/TR-SPEC-101-31-cc34-emission-designer-sdk-update.md) |

## Objetivo

Confirmar adopción **GEN-15**: shell `EmissionReportDesignerPage` del SDK, panel
de diseño host (`DxReportDesignerPanel` / DXXRD), catálogo de procesos/reportes
del host, reporte estándar `<Original>` y exclusión mobile. Sin clonar el
diseñador DX en PedidosWeb.

## Evidencia inicial (auditoría G)

| Ítem | Estado host |
|------|-------------|
| Ruta `/general/diseniador-reportes` | `DiseniadorReportesPage` monta `EmissionReportDesignerPage` |
| Diseño DX | `renderDesigner` → `DxReportDesignerPanel` (ASP.NET host documentado) |
| Permisos diseño | `Supervisor` o `accesoTotal` |
| Mobile | `isNativeApp()` → SDK no monta diseñador; policy excluye ruta |
| Reporte `<Original>` | `PedidosWebEmissionPilotSeeder` + tests API |
| Comunicación dirigida | `hasNotificationServiceAdmin={false}`; sin SMTP paralelo en esta pantalla |

## Revisión A1

| Eje | Resolución |
|-----|------------|
| UI shell | Mantener wrapper mínimo: token, `platform`, `t`, `renderDesigner`. |
| Catálogo | API/controlador emissions del host; sin fork de listados SDK. |
| GEN-30 | Fuera de alcance salvo habilitar admin NS en el diseñador; hoy explícitamente `false`. |
| Tests | Agregar Vitest de montaje wrapper; conservar tests BE emissions existentes. |
| Smoke | Abrir diseñador, elegir proceso/reporte, guardar, persistir contexto (CA-34-04). |

### Veredicto A1

**Apto.** El cableado principal ya existe; el CC valida contrato, tests de regresión
y smoke manual. No se reimplementa GEN-15 en el host.

## Criterios de aceptación

- **CA-34-01:** ruta usa `EmissionReportDesignerPage`.
- **CA-34-02:** sin motor SMTP/plantilla paralelo en el diseñador.
- **CA-34-03:** reportes estándar nombrados `<Original>`; proceso no usa ese nombre como caption.
- **CA-34-04:** smoke manual pendiente (unificar con CC #30–#33).

## Fuera de alcance

- Redefinir SPEC Framework GEN-15 global.
- Migrar informes de emisión de consultas (CC #30).
- Habilitar Notification Service admin desde el diseñador sin épica GEN-30.

## Derivación SDD

Parte **G → A1 → B → B1 → C → C1** — 02/12/2026. **Listo para D1** (auditoría + tests + documentación D/E/F).