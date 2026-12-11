# TR-SPEC-101-071 — Adopción UI profesional SDK (piloto)

| Campo | Valor |
|-------|--------|
| **HU** | [HU-101-071](../../../03-historias-usuario/updates/101-PedidosWeb/HU-101-071-ui-profesional-adopcion-sdk.md) |
| **SPEC** | Framework `SPEC-001-ui-profesional-paqsuite` |
| **Jira Story** | [PIAPEDWEB-87](https://paqsystems.atlassian.net/browse/PIAPEDWEB-87) |
| **Jira Task** | [PIAPEDWEB-89](https://paqsystems.atlassian.net/browse/PIAPEDWEB-89) |
| **Estado** | **Especificado** (Parte C 2026-12-07) |
| **Dependencias** | Framework [TR-UI-PROF-sdk-1…3](https://github.com/paqsystems/PaqSuite-IA-FRAMEWORK/blob/develop/docs/04-tareas/updates/001-Generalidades/README-UI-PROF-TR.md) publicados |
| **GEN** | GEN-19, GEN-01, GEN-07, GEN-11, GEN-02 |

## PO-08

Doc operativo: `docs/06-operacion/adopcion-ui-profesional-pedidosweb.md` en **este repo**; enlace al SoT Framework `docs/06-operacion/adopcion-ui-profesional.md`.

## Alcance D

1. **Pin SDK** en `frontend/package.json` / `backend/composer.json` + locks regenerados con `CLOUDSMITH_READ_TOKEN`.
2. **`main.tsx` / bootstrap CSS:** `import '@paqsuite/react-core/paq.css'` tras tema DX; mantener `shell.css` SDK.
3. **Host `applyPsAppearance`:** tras login/`me`, usar export SDK con `theme` empresa sesión (no duplicar mapper).
4. **Eliminar** archivos CSS conflictivos (inventariar en D1: grep `.dx-datagrid-rowsview`, `shellAppearanceBridge`, hex).
5. **Ritual bump:** diff `create-app` misma oleada — `ShellPage`, `i18n.ts` (`registerGridI18nResources`).
6. **Footer:** cumplir regla **46** (`empresa` código, `cliente` nombre instalación).
7. **Smoke:** CA HU-071 (3 apariencias, login, grilla consulta, carga pedidos baseline).
8. **Mobile:** `npm run build:mobile` si tocó `frontend/`.

## Fuera de alcance

- Rediseño `PedidosCargaPage` asistente (TR 072 fase 1).
- ABM empresas (hereda SDK-2 del pin).

## Criterios TR

| ID | Verificación |
|----|----------------|
| TR-CA-01 | Script/grep hex en `frontend/src` |
| TR-CA-02 | Tests i18n/menú existentes + manual FR |
| TR-CA-03 | Evidencia 3 temas en PR/F1 |
| TR-CA-04 | Checklist SPEC CA-07 en preview |

## Tareas

| ID | Tarea |
|----|--------|
| T-PW71-01 | Bump pins + locks |
| T-PW71-02 | CSS bootstrap + applyPsAppearance |
| T-PW71-03 | Limpieza overrides |
| T-PW71-04 | Doc adopción host |
| T-PW71-05 | Smoke + build mobile |

## BD / BE

Sin migrate/seed salvo pin laravel-core sin cambio PHP host.