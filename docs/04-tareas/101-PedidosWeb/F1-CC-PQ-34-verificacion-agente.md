# Verificación del agente — CC #34 Diseñador SDK

**Repaso profundo:** 2026-12-02. Skill: `agent-verification-guide` (8 ejes + plantilla extendida).

## Resultado

**Aprobado con observaciones.**

No **No aprobado** porque el contrato GEN-15 está cableado desde CC #19 y la TR #34 solo exige validación + regresión; lo pendiente es evidencia integración BE/smoke, no ausencia de implementación.

---

## Evidencia revisada

| Artefacto | Ruta |
|-----------|------|
| CC PQ | `docs/00-ControlCalidad/00-ControlCalidad-PQ.md` §#34 |
| SPEC | [SPEC-001-06](../../05-open-spec/001-Generaliddes/SPEC-001-06-emision.md) (+ SPEC-101-27) |
| HU | [HU-101-069-adopcion-sdk-emission-designer-cc34](../../03-historias-usuario/101-PedidosWeb/HU-101-069-adopcion-sdk-emission-designer-cc34.md) |
| TR | [TR-SPEC-101-31-cc34-emission-designer-sdk](TR-SPEC-101-31-cc34-emission-designer-sdk.md) |
| D / D1 | `D-CC-PQ-34-emission-designer-sdk.md`, `D1-PLAN-CC-PQ-34.md` |
| E | `E-CC-PQ-34-tests.md` |
| Commit oleada | `d5c4e9a` (SDD #33+#34; #34 = test Vitest + documentación, BE ya existente) |

### Código contrastado (lectura explícita)

| Área | Archivo | Qué comprueba |
|------|---------|---------------|
| Wrapper FE | `frontend/src/features/gen/pages/DiseniadorReportesPage.tsx` | Único punto de montaje `EmissionReportDesignerPage`; permiso Supervisor/accesoTotal; `hasNotificationServiceAdmin={false}`; `renderDesigner` → `DxReportDesignerPanel` |
| Panel host | `frontend/src/features/emissions/DxReportDesignerPanel.tsx` | Inyección DXXRD; estados `hostMissing` / loading i18n; sin fork del shell SDK |
| Rutas | `frontend/src/routes/pedidosWebRoutes.tsx` | Lazy `/general/diseniador-reportes` |
| Mobile | `pedidosWebMobilePolicy.ts` + SDK `isNative` | Doble barrera: menú filtrado + SDK `emission.design.mobileExcluded` |
| Menú MVP | `backend/config/paqsuite_mvp.php` | `pw_diseniadorreportes`, orden 63, ruta alineada |
| Permisos GEN | `PedidosWebMenuProcedimientoChecker.php` | `emission.design` → `pw_diseniadorreportes` |
| API GEN-15 | `PedidosWebEmissionsController.php` | Catálogo; `resolveProcessDisplayName` evita `<Original>` como caption de proceso |
| Seeder | `PedidosWebEmissionPilotSeeder.php` | 8 procesos; reporte estándar `name => '<Original>'` |
| Rutas API | `routes/genCapabilities.php` | design reports / layout / principal |
| GEN bind | `PedidosWebGenCapabilitiesServiceProvider.php` | Ports nulos mail/notification; orquestador emisión sin SMTP paralelo en host |
| Schemas | `database/emission-designer-schemas/*.json` | 8 informes + validador canonical SDK |

**TR-CA-01:** no hay segunda página “diseñador” en `frontend/src/features` fuera de `DiseniadorReportesPage` + carpeta `emissions/*` (componentes **host** del panel DX, no shell GEN).

---

## Criterios de aceptación (CC / SPEC / HU)

| ID | Enunciado | Evidencia automatizada | Evidencia manual / integración | Veredicto |
|----|-----------|------------------------|--------------------------------|-----------|
| CA-34-01 / AC-01 | Ruta usa `EmissionReportDesignerPage` | Vitest FE-01..07; código wrapper | Smoke SM-01 | **Cumple** (automation); smoke abierto |
| CA-34-02 / AC-02 | Sin SMTP/plantilla paralela; GEN-30 cuando corresponda | `hasNotificationServiceAdmin={false}`; `PedidosWebNullEmissionMailPort` / `PedidosWebNullEmissionNotificationPort` | Revisar en smoke que no aparezca admin NS en UI | **Cumple** diseño producto |
| CA-34-03 / AC-03 | Reporte `<Original>`; proceso no usa ese nombre | Seeder + API verificados en `testStandardReportsAreNamedOriginal` + catálogo | Catálogo visible en diseñador | **Cumple** (BE certificado) |
| CA-34-04 / AC-05 | Guardar/seleccionar sin perder contexto | No automatizable sin DXXRD | `F-CC-PQ-34-verificacion.md` | **Pendiente** |
| AC-04 mobile | Exclusión native | FE-07/08/09; SDK líneas `isNative` en `EmissionReportDesignerPage` | Menú en dispositivo | **Cumple** contrato |

---

## Hallazgos críticos

*Ninguno* que invalide el cableado GEN-15 documentado. El riesgo principal es **operativo**: sin sidecar DXXRD o modo fake documentado, el usuario ve `emissions.designer.hostMissing` aunque el shell SDK esté bien montado (comportamiento esperado según `DxReportDesignerPanel`).

---

## Advertencias

1. **Re-ejecutar BE** en otra PC: repetir sync `SEED_MVP_REFRESH_PASSWORDS` si `Hash::check` falla vs `TestSeedPassword123` (`scripts/diagnose-login-now.php`). No activar `SEED_MVP_REFRESH_PASSWORDS` en `phpunit.xml` global (puede disparar `SeedConflictException` en ERP compartido).
2. **i18n diseñador SDK:** el host pasa `t` de `react-i18next`; claves `emission.design.*` del SDK pueden mostrar fallback ES embebido si no están en JSON host (aceptable MVP; mejora futura alinear con `registerEmission*` si el bump SDK lo exporta).
3. **Paquetes DX reporting:** mensajes `emissions.designer.packagesPending` en 5 locales documentan adopción incompleta de widgets pesados; no contradice CC #34 pero condiciona CA-34-04.
4. **CC #34 ≠ implementación nueva:** revisar que stakeholders no esperen diff BE grande; el valor del CC es **cerrar SDD** sobre trabajo #19.

---

## Sugerencias

1. Añadir job CI opcional que ejecute al menos `EmissionDesignerSchemaGen37Test` + Vitest diseñador (no requiere SQL login).
2. En smoke batch, anotar modo DX activo (`paqsuiteCapabilities.emissions.dxReporting.mode`) en la hoja de evidencia.
3. Considerar un test PHPUnit “solo seeder” in-memory/sqlite si el equipo quiere desacoplar `<Original>` del login (fuera de alcance TR actual).

---

## Tests (salida agente 2026-12-02)

```text
# Frontend — OK (11 tests)
npm test -- --run src/features/gen/pages/DiseniadorReportesPage.test.tsx
npm test -- --run src/features/mobile/pedidosWebMobilePolicy.test.ts

# Backend — OK
php artisan test tests/Unit/Emission/EmissionDesignerSchemaGen37Test.php
→ 8 passed (546 assertions)

php artisan test tests/Feature/Emission/PedidosWebEmissionPilotApiTest.php
→ 5 passed (88 assertions), ~12 min (RDS)
```

---

## Pendientes

- [x] Smoke SM-01 — **OK** 04/12/2026 ([planilla](../../06-operacion/planilla-smoke-manual-cc30-38.md) §3).
- [x] `PedidosWebEmissionPilotApiTest` completo (02/12/2026 en RDS demo).
- [ ] Marcar CA en `00-ControlCalidad-PQ.md` solo cuando smoke cierre (política PQ).

---

## Recomendación final

Mantener CC **#34** en **Verificando** hasta smoke DXXRD y una corrida verde de **BE pilot** en entorno integración. Desde **auditoría de código + FE + schemas**, el repaso F1 **sostiene** “Aprobado con observaciones”. El repaso anterior fue demasiado breve en contraste SPEC↔archivos y en cobertura Vitest; esta versión corrige ese gap ampliando tests FE y documentación E/F1.