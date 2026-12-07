# Control de Calidad — ST

| Campo | Valor |
|-------|--------|
| **ID archivo** | `00-ControlCalidad-ST` |
| **Responsable** | Sebastian (ST) — smoke manual post-cierre CC #29 / #19 |
| **Alcance** | Incidencias reproducidas en entorno local tras validación manual (dic 2026) |
| **Metodología** | Open-Spec / SDD — [`_OPEN-SPEC-METODOLOGIA.md`](../_base/_OPEN-SPEC-METODOLOGIA.md) |
| **Dispatcher** | Parte **G** cuando se autorice: `Corrige los errores del 06/12/2026 de ST` (por CC o lote) |
| **Jira** | A0 embebido 06/12/2026 — Epic `[CC-ST-#N]` por control (tablero PIAPEDWEB) |

## Índice de controles

| # | Fecha | Estado | Resumen |
|---|-------|--------|---------|
| 9 | 06/12/2026 | **Pendiente de Revisión** | Preferencias / LLM BYOK — modal Cerrar, puente GEN-16 chat/carga · [CC #9](#control-de-calidad-9--preferencias--llm) · [PIAPEDWEB-86](https://paqsystems.atlassian.net/browse/PIAPEDWEB-86) |
| 8 | 06/12/2026 | **Pendiente de Revisión** | Toggle «Abrir en pestaña nueva» — race GET/PATCH preferencias · [CC #8](#control-de-calidad-8--abrir-en-pestaña-nueva) · [PIAPEDWEB-84](https://paqsystems.atlassian.net/browse/PIAPEDWEB-84) |
| 7 | 06/12/2026 | **Pendiente de Revisión** | Excel import — manifest GEN-14, i18n transport, comentarios plantilla · [CC #7](#control-de-calidad-7--excel-import-carga-pedidos) · [PIAPEDWEB-85](https://paqsystems.atlassian.net/browse/PIAPEDWEB-85) |
| 6 | 06/12/2026 | **Pendiente de Revisión** | Carga pedidos — Smart Capture i18n `genSmartCapture` · [CC #6](#control-de-calidad-6--smart-capture-carga-pedidos) · [PIAPEDWEB-83](https://paqsystems.atlassian.net/browse/PIAPEDWEB-83) |
| 5 | 06/12/2026 | **Pendiente de Revisión** | Diseñador informes — panel piloto fake + i18n `emission.design.*` · [CC #5](#control-de-calidad-5--diseñador-de-informes) · [PIAPEDWEB-82](https://paqsystems.atlassian.net/browse/PIAPEDWEB-82) |
| 4 | 06/12/2026 | **Pendiente de Revisión** | ABM roles — `infra.transport`; atributos sin opciones de menú · [CC #4](#control-de-calidad-4--abm-roles-y-atributos) · [PIAPEDWEB-81](https://paqsystems.atlassian.net/browse/PIAPEDWEB-81) |
| 3 | 06/12/2026 | **Pendiente de Revisión** | Admin permisos — contrato GEN-06 API alineado al SDK · [CC #3](#control-de-calidad-3--administración-de-permisos) · [PIAPEDWEB-80](https://paqsystems.atlassian.net/browse/PIAPEDWEB-80) |
| 2 | 06/12/2026 | **Pendiente de Revisión** | Consulta parámetros — error `infra.transport` · [CC #2](#control-de-calidad-2--carga--consulta-de-parámetros) · [PIAPEDWEB-79](https://paqsystems.atlassian.net/browse/PIAPEDWEB-79) |
| 1 | 06/12/2026 | **Pendiente de Revisión** | Informes — sin opción Pivot ni componente Plantillas · [CC #1](#control-de-calidad-1--informes) · [PIAPEDWEB-78](https://paqsystems.atlassian.net/browse/PIAPEDWEB-78) |

---

## Control de Calidad #1 — Informes

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 06/12/2026 |
| **Responsable** | ST |
| **Estado** | **Pendiente de Revisión** |
| **Proceso** | Informes / consultas (GEN-11 / GEN-12) |
| **Entorno** | Local — `http://localhost:3010` · tenant `demo` (referencia usuario) |
| **Jira** | [PIAPEDWEB-78](https://paqsystems.atlassian.net/browse/PIAPEDWEB-78) — columna **Verificando** (06/12/2026) |
| **Antecedente** | CC PQ #30 Finalizado; CC #39 E2E pivot |

### Hallazgos

| # | Síntoma | Detalle reportado |
|---|---------|-------------------|
| 1.1 | No aparece la opción **Pivot** | Toggle o acción pivot ausente en informes donde CC #4/#30 esperaban `ConsultaGrillaPivotShell` |
| 1.2 | No aparece el componente de **Plantillas** | Layouts / selector de plantillas de grilla no visible (GEN-11 layouts) |

### Criterios de aceptación preliminares

- [ ] **CA-ST-01-01** Al menos un informe del catálogo pivot (p. ej. deuda/stock) muestra toggle pivot operativo.
- [ ] **CA-ST-01-02** Toolbar/layouts GEN-11 expone plantillas guardadas según permisos y catálogo host.

### Corrección aplicada (06/12/2026 — CC #1 ST)

| Hallazgo | Causa | Cambio |
|----------|-------|--------|
| 1.2 Plantillas ausentes | `ProcessDataGrid` en informes sin `accessToken` / `platform` → `showLayouts` falso (GEN-11) | Hook `useProcessGridSdkProps` + cableado en `ConsultaInformePivotPage` y `HistorialVentasPage` |
| 1.1 Pivot poco visible / sin toolbar unificada | Shell GEN-12 montaba grilla con `gridView` estático; toggle fuera de la toolbar DX | Adapter usa `renderGridView` e integra toggle en `toolbarLeading` junto a emitir/refresh |
| Pivot no monta en local | `PIVOTS_ENABLED` por defecto `false` y/o catálogo `pq_pivots_*` sin seed | Documentado en `backend/.env.example` (`PIVOTS_ENABLED`, `PIVOT_LAYOUTS_ENABLED`); requiere `installation:update` o `seed-pivot-catalog.sql` |
| 1.1 Sin toggle Pivot en demo RDS | BD `paqsystems_pedidosweb_demo` sin filas en `pq_pivots_consultas` (`CONSULTA_DEUDA` ausente) | Script idempotente `backend/scripts/dev/fix-st-demo-cc1-cc2.php` (seed `PivotCatalogPilotSeeder`); diagnóstico `diagnose-st-cc1-cc2.php` |

**Archivos:** `frontend/src/shared/grid/useProcessGridSdkProps.ts`, `ConsultaGrillaPivotShellSdkAdapter.tsx`, `ConsultaInformePivotPage.tsx`, `HistorialVentasPage.tsx`.

**Smoke ST:** login → Deuda o Stock → toolbar con plantillas GEN-11; toggle Grilla\|Pivot si `GET /api/v1/config/public` → `pivotsEnabled: true` y metadata pivot `error: 0`.

**Feedback ST 06/12 (tarde):** parámetros OK. Pivot solo visible bajo menú Informes; plantillas ausentes en vista pivot. **Causa plantillas pivot:** `PivotLayoutsBar` mal ubicado + `session.token` vacío (GEN-11 usa `getStoredToken`). **Fix:** `usePivotLayouts` + `PivotLayoutsToolbarControls` en `toolbarLayoutsSlot` con `accessToken` de `useProcessGridSdkProps`.

**Feedback ST 06/12 (noche):** pivot pedido en menú Pedidos (ingresados, pendientes, presupuestos, detalle). **Fix:** catálogo `PivotCatalogListadosComprobanteSeeder` + `PivotDatasetExecutor` (`pedidos_ingresados`, `pedidos_pendientes`, `presupuestos_*`); FE `ConsultaComprobantePivotPage` en ingresados/pendientes/presupuestos; detalle ya usaba `ConsultaInformePivotPage` (`CONSULTA_DETALLE_PEDIDOS`). **Ops:** `php backend/scripts/dev/fix-st-demo-cc1-cc2.php` tras deploy código.

---

## Control de Calidad #2 — Carga / consulta de parámetros

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 06/12/2026 |
| **Responsable** | ST |
| **Estado** | **Pendiente de Revisión** |
| **Proceso** | Parámetros generales (GEN-10) |
| **Jira** | [PIAPEDWEB-79](https://paqsystems.atlassian.net/browse/PIAPEDWEB-79) — columna **Verificando** (06/12/2026) |
| **Error observable** | `infra.transport` |

### Hallazgos

| # | Síntoma | Detalle reportado |
|---|---------|-------------------|
| 2.1 | Falla al cargar parámetros | Mensaje envelope / clave **`infra.transport`** al abrir consulta de parámetros |

### Criterios de aceptación preliminares

- [ ] **CA-ST-02-01** `GET` parámetros (contrato GEN-10) responde `error: 0` con BD y SP desplegados en local.
- [ ] **CA-ST-02-02** Pantalla SDK lista parámetros sin banner de transporte genérico.

### Corrección aplicada (06/12/2026 — CC #2 ST · SDD G→D)

| Hallazgo | Causa | Cambio |
|----------|-------|--------|
| 2.1 `infra.transport` | SDK `listParametros` marca transporte ante HTML/JSON no envelope (p. ej. SQL/SP no desplegado → 500 Laravel) | `GenParametrosController`: catch `Throwable` → envelope `parametros.loadError` |
| Misma ruta sin cableado host | `ParametrosGeneralesPage` usaba solo cliente SDK | `parametrosApi` read-only vía `apiRequest` host + banner `parametrosConsultaListError` |

**Archivos:** `GenParametrosController.php`, `pedidosWebParametrosReadOnlyApi.ts`, `ParametrosConsultaPage.tsx`, happy path test `gen parametros consulta`.

**Smoke ST (manual conjunto):**

1. Login (`demo` o tenant local).
2. Menú **General → Consulta de parámetros** (`/general/parametros`).
3. Red: `GET /api/v1/parametros?programa=PedidosWeb` → `error: 0` e ítems (o banner con clave traducible, **no** `infra.transport`).
4. Si `parametros.loadError` / lista vacía: desplegar `database/sp/pq_sp_pedidosweb_parametros_core.sql` (`installation:update`).

**Datos demo (06/12/2026):** en RDS faltaban tabla `PQ_parametros_gral`, SP `pq_sp_pedidosweb_parametros_list` y seed PedidosWeb → banner «No se pudieron cargar…». Reparado con `fix-st-demo-cc1-cc2.php` + `ensureParametrosGralTable` (create if missing, sin DROP). Post-fix: 60 parámetros PedidosWeb.

---

## Control de Calidad #3 — Administración de permisos

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 06/12/2026 |
| **Responsable** | ST |
| **Estado** | **Pendiente de Revisión** |
| **Proceso** | `PermisosAdminPage` (GEN-06) |
| **Jira** | [PIAPEDWEB-80](https://paqsystems.atlassian.net/browse/PIAPEDWEB-80) |
| **Ruta referencia** | `/admin/permisos` |

### Hallazgos

| # | Acción | Error reportado |
|---|--------|-----------------|
| 3.1 | Alta de permiso | `validation.required` |
| 3.2 | Alta de permiso **por usuario** | `validation.invalid` |
| 3.3 | Alta de permiso **por rol** | `validation.invalid` |

### Criterios de aceptación preliminares

- [ ] **CA-ST-03-01** Alta permiso con payload válido según OpenAPI/SP → éxito envelope.
- [ ] **CA-ST-03-02** Asignación por usuario y por rol acepta combinaciones MVP documentadas en TR-GEN-06 / CC #37.

### Corrección aplicada (06/12/2026 — CC #3 ST)

| Hallazgo | Causa | Cambio |
|----------|-------|--------|
| 3.1 `validation.required` | El SDK envía `userId`/`rolId`; el host solo leía `idUsuario`/`idRol` → IDs en 0 | Puente GEN-06 en `AdminPermisoController` + `AdminPermisoGen06Bridge`; POST responde `{ item: … }` |
| 3.2 / 3.3 `validation.invalid` | Bulk SDK usa `{ items: [{ userId, empresaId, rolId }] }`; el host esperaba `{ mode, anchorId, … }` | `PermisoBatchService::createBatchFromGenItems`; formato legado preservado |
| Claves crudas en popup | Envelope con `validation.*` sin traducción en SDK permisos | Errores de validación → claves `admin.permisos.validation.*` |
| Bulk sin `empresaId` válido en UI | Wrapper con `defaultEmpresaId={1}` vs `PAQSUITE_MONO_EMPRESA_ID` (8) | `PermisosAdminPage` host: `VITE_MONO_EMPRESA_ID` o default **8** |

**Archivos:** `backend/app/Support/Admin/AdminPermisoGen06Bridge.php`, `AdminPermisoController.php`, `AdminPermisoService.php`, `PermisoBatchService.php`, `frontend/.../permisos/PermisosAdminPage.tsx`, tests `AdminSecurityFeatureTest`, `AdminPermisoGen06BridgeTest`.

**Smoke ST:** `/admin/permisos` → alta individual (usuario + rol) → guardar sin claves crudas; «Por usuario» / «Por rol» → confirmar → mensaje de éxito con creados/omitidos.

**E2E (Playwright):** `frontend/tests/e2e/admin-security/permisos-admin-bulk.spec.ts` — 4 casos GEN-06 (shell, bulk vacío, validación alta, batch `{ items }`); ejecutar con `npm run test:e2e -- tests/e2e/admin-security/permisos-admin-bulk.spec.ts`.

**PHPUnit (backend):** el `setUp` de `AdminSecurityFeatureTest` fallaba porque `paqsuite:seed-seguridad-mvp` no cumplía NOT NULL/FK de `pq_pedidosweb_*` en RDS demo; corregido en `SecurityMvpSeeder` (06/12/2026). Verificar con `php scripts/debug-seed-testing-env.php` → `security exit: 0` y luego `php vendor/bin/phpunit tests/Feature/AdminSecurityFeatureTest.php --filter Permisos`.

---

## Control de Calidad #4 — ABM roles y atributos

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 06/12/2026 |
| **Responsable** | ST |
| **Estado** | **Pendiente de Revisión** |
| **Proceso** | `SecurityRolesPage` / `RolAtributosPage` (GEN-06) |
| **Jira** | [PIAPEDWEB-81](https://paqsystems.atlassian.net/browse/PIAPEDWEB-81) — **Backlog** |

### Hallazgos

| # | Área | Síntoma |
|---|------|---------|
| 4.1 | ABM roles | Error **`infra.transport`** en operación de listado o guardado |
| 4.2 | Atributos de rol | No carga opciones de **menú** (árbol / select vacío) |

### Criterios de aceptación preliminares

- [ ] **CA-ST-04-01** Listado y edición de roles sin fallo de transporte con token y headers plataforma correctos.
- [ ] **CA-ST-04-02** Pantalla atributos muestra nodos de menú localizados (`labelKey` + API menú).

### Corrección aplicada (06/12/2026 — CC #4 ST · SDD G→D)

| Hallazgo | Causa | Cambio |
|----------|-------|--------|
| 4.1 `infra.transport` | SDK GEN-06 usa **PATCH** y respuestas `{ item }` / `{ deleted }` con campos `codigo`/`nombre`; host respondía PUT plano, `nombreRol` y `resultado` sin wrapper → HTML/JSON inválido para `apiRequest` | `AdminRoleGen06Bridge`, `listForSdk`/`createForSdk`/`updateForSdk`, ruta **PATCH**, DELETE `{ deleted: true }` |
| 4.2 Árbol vacío | `GET …/atributos` sin `arbol` ni `menuId` en `items` (solo `procedimiento`) | `RoleAttributesService`: `arbol` desde `pq_menus`, `items` por `menuId`, PUT devuelve shape GEN-06 |

**Archivos:** `AdminRoleGen06Bridge.php`, `AdminRoleService.php`, `AdminRoleController.php`, `RoleAttributesService.php`, `routes/api.php`, tests unit/feature, E2E `roles-admin.spec.ts`.

**Smoke ST (manual):**

1. Login supervisor → **Administración → Roles** (`/admin/roles`): grilla con columnas código/nombre, sin `infra.transport`.
2. **Alta** rol: código + nombre → guardar (PATCH) sin error transporte.
3. Ícono **Atributos** en rol no acceso total → árbol de menú con procesos y checkboxes ABMR.
4. Red: `GET /api/v1/admin/roles/{id}/atributos` incluye `arbol` no vacío y `items[].menuId`.

**Automatizado:** `php vendor/bin/phpunit tests/Unit/Support/AdminRoleGen06BridgeTest.php` · `tests/Feature/AdminSecurityFeatureTest.php --filter Roles` · `npm run test:e2e -- tests/e2e/admin-security/roles-admin.spec.ts`.

---

## Control de Calidad #5 — Diseñador de informes

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 06/12/2026 |
| **Responsable** | ST |
| **Estado** | **Pendiente de Revisión** |
| **Proceso** | Diseñador GEN-15 · ruta `/general/diseniador-reportes` |
| **Error observable** | `emission.design.notConfigured` — texto usuario: *Motor documental en modo stub/Fake* |
| **Jira** | [PIAPEDWEB-82](https://paqsystems.atlassian.net/browse/PIAPEDWEB-82) — **Backlog** |

### Hallazgos

| # | Síntoma | Detalle reportado |
|---|---------|-------------------|
| 5.1 | Al seleccionar **proceso** en diseñador | Falla con clave **`emission.design.notConfigured`** (entorno stub/fake DX reporting) |

### Criterios de aceptación preliminares

- [ ] **CA-ST-05-01** Con configuración acordada (sidecar DX o modo documentado en `.env`), seleccionar proceso abre diseñador sin stub bloqueante en smoke local.
- [ ] **CA-ST-05-02** Mensaje i18n traducido si sigue siendo válido el modo fake en dev (no clave cruda).

### Corrección aplicada (07/12/2026 — CC #5 ST · SDD G→D)

| Hallazgo | Causa | Cambio |
|----------|-------|--------|
| 5.1 `emission.design.notConfigured` | Con `PAQSUITE_EMISSION_DX_MODE=fake` el API devolvía `designer: stub` y el SDK **no** montaba `renderDesigner` → placeholder con clave cruda | `designerHostPanel` (default true) → API `designer: dx`; `DxReportDesignerPanel` muestra **`EmissionDesignerStubPanel`** si `emissionDxReportingMode=fake` |
| 5.2 Claves SDK sin catálogo host | `emission.design.*` no en JSON host | 5 locales + mensajes `emissions.designer.stub*` |

**Archivos:** `PedidosWebEmissionsController.php`, `paqsuiteCapabilities.php`, `PublicConfigController.php`, `EmissionDesignerStubPanel.tsx`, `DxReportDesignerPanel.tsx`, `publicConfigApi.ts`, locales, `.env.example`, tests.

**Modos:**

| `PAQSUITE_EMISSION_DX_MODE` | UX diseñador (local típico) |
|----------------------------|------------------------------|
| `fake` (default) | Panel piloto traducible; PDF stub sigue operativo |
| `remote` + sidecar `:5055` | DXXRD real vía proxy Vite `/DXXRD` |

**Smoke ST:** `/general/diseniador-reportes` → elegir proceso → **Confirmar** → panel piloto (no clave `notConfigured`). Para DX real: `remote` + sidecar + `VITE_DX_REPORTING_HOST`.

**Automatizado:** `npm run test -- DxReportDesignerPanel.test.tsx` · `npm run test:e2e -- tests/e2e/pedidosweb/diseniador-reportes-stub.spec.ts` · `PedidosWebEmissionPilotApiTest::testDesignReportsExposesDxDesignerWhenHostPanelEnabled`.

---

## Control de Calidad #6 — Smart Capture (carga pedidos)

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 06/12/2026 |
| **Responsable** | ST |
| **Estado** | **Pendiente de Revisión** |
| **Proceso** | Carga de pedidos · `SmartCapturePanel` (GEN-03 / CC #32) |
| **Jira** | [PIAPEDWEB-83](https://paqsystems.atlassian.net/browse/PIAPEDWEB-83) — **Backlog** |

### Hallazgos

| # | Síntoma | Claves visibles (no traducidas) |
|---|---------|----------------------------------|
| 6.1 | Captura inteligente muestra **literales de clave** en UI | `smartCapture.label.Assistant`, `smartCapture.discardThread`, `smartCapture.cta.goToPreferences` |

### Criterios de aceptación preliminares

- [x] **CA-ST-06-01** Registrar recursos i18n Smart Capture del SDK (o catálogo producto) en los 5 locales; panel muestra textos humanos.
- [ ] **CA-ST-06-02** Smoke carga: captura inteligente usable sin claves crudas en ES.

### Corrección aplicada (07/12/2026 — CC #6 ST · SDD G→D)

| Hallazgo | Causa | Cambio |
|----------|-------|--------|
| 6.1 Claves crudas en panel | `SmartCapturePanel` usa `t('smartCapture.*')` vía prop `t` del host; PedidosWeb no tenía catálogo (no hay `registerSmartCaptureI18nResources` en SDK) | Merge `genSmartCapture.{es,en,pt,fr,it}.json` en `i18n.ts` (patrón `genLlmChat`) |
| Prompt imágenes genérico Partes | `defaultImagePrompt` hablaba de «tarea» | Texto orientado a **pedido** (cliente, artículos, cantidades) en los 5 idiomas |

**Archivos:** `frontend/src/locales/genSdk/genSmartCapture.*.json`, `frontend/src/features/i18n/i18n.ts`, `genSmartCaptureI18n.test.ts`.

**Smoke ST:** `/pedidos/carga` (o ruta carga con asistente) → expandir captura inteligente → título **Captura inteligente**, **Descartar hilo**, tooltips sin claves `smartCapture.*`.

**Automatizado:** `npm run test -- genSmartCaptureI18n.test.ts`.

---

## Control de Calidad #7 — Excel import (carga pedidos)

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 06/12/2026 |
| **Responsable** | ST |
| **Estado** | **Pendiente de Revisión** |
| **Proceso** | `ExcelImportToolbar` GEN-14 · carga pedido individual (CC #38) |
| **Error observable** | `excelImport.error.transport` |
| **Jira** | [PIAPEDWEB-85](https://paqsystems.atlassian.net/browse/PIAPEDWEB-85) — columna **Implementando** (catálogo GEN-14, 06/12/2026) |

### Hallazgos

| # | Síntoma | Detalle reportado |
|---|---------|-------------------|
| 7.1 | Importar Excel | Error **`excelImport.error.transport`** al importar archivo |
| 7.2 | UX | Completar / revisar **comentarios** en flujo de importación (textos o ayudas pendientes) |

### Criterios de aceptación preliminares

- [x] **CA-ST-07-01** Importación con plantilla válida y API reachable → progreso sin error transporte (requiere `installation:update` con migraciones GEN-14 en BD).
- [x] **CA-ST-07-02** Comentarios o hints de importación completos en i18n producto (definir alcance en Parte G).

### Corrección aplicada (07/12/2026 — CC #7 ST · SDD G→D)

| Hallazgo | Causa | Cambio |
|----------|-------|--------|
| 7.1 `excelImport.error.transport` | Respuesta no-envelope (p. ej. 500 por tablas `pq_excel_batches*` ausentes en instalación) + clave i18n faltante en host | Migraciones `2026_12_03` / `2026_12_06` incluidas en manifest; `store` captura `Throwable` → envelope JSON; `excelImport.error.transport` en 5 locales |
| 7.2 Comentarios plantilla pedido | Solo `OBLIGATORIO` en celdas estructurales | `columnComment.PEDIDO_INDIVIDUAL` / `PEDIDO_MASIVO` en `lang/*/excel_import.php` (5 idiomas) |

**Deploy smoke:** tras merge, en servidor demo ejecutar `php artisan paqsuite:installation:update` (cliente/proyecto) para crear staging GEN-14 y alinear catálogo; smoke carga → Importar → Validar sin clave cruda.

**Automatizado:** `npm run test -- excelImportTransportI18n.test.ts` · `ExcelImportGenFeatureTest::testGenBatchesUploadReturnsEnvelope` (BD test).

---

## Control de Calidad #8 — Abrir en pestaña nueva

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 06/12/2026 |
| **Responsable** | ST |
| **Estado** | **Pendiente de Revisión** |
| **Proceso** | `UserAvatarMenu` · preferencia `openInNewTab` (GEN-08) |
| **Jira** | [PIAPEDWEB-84](https://paqsystems.atlassian.net/browse/PIAPEDWEB-84) — **Backlog** |

### Hallazgos

| # | Síntoma | Detalle reportado |
|---|---------|-------------------|
| 8.1 | Toggle **«Abrir en pestaña nueva»** | Usuario lo **enciende** y visualmente **queda apagado** (no persiste o no refleja estado) |

### Criterios de aceptación preliminares

- [x] **CA-ST-08-01** Tras activar toggle, UI y `PATCH .../preferences` reflejan `openInNewTab: true`; recarga sesión coherente.
- [x] **CA-ST-08-02** Procesos del menú abren en nueva pestaña solo cuando la preferencia está activa (web).

### Corrección aplicada (07/12/2026 — CC #8 ST · SDD G→D)

| Hallazgo | Causa | Cambio |
|----------|-------|--------|
| 8.1 Switch vuelve a OFF | Carrera: `GET /users/me/preferences` tardío completaba después del `PATCH` y pisaba `openInNewTab` | `useUserPreferences`: generación de carga + invalidación al PATCH |
| E2E desalineado | Mock PATCH en `/user/preferences` (ruta inexistente) | `avatar-menu.spec.ts`: `PATCH`/`GET` en `/users/me/preferences` con estado mutable |

**Cableado menú (sin cambio):** `MenuSidebar` con `openInNewTab={false}` + `openShellProcess(..., effectiveOpenInNewTab)` en `ShellLayout` (patrón GEN-07).

**Automatizado:** `npm run test -- useUserPreferences.test.ts` · `npm run test:e2e -- tests/e2e/avatar-menu.spec.ts`.

---

## Control de Calidad #9 — Preferencias / LLM

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 06/12/2026 |
| **Responsable** | ST |
| **Estado** | **Pendiente de Revisión** |
| **Proceso** | Preferencias · `LlmPreferencesPanel` (GEN-16) / chat (GEN-21) / Smart Capture carga |
| **Jira** | [PIAPEDWEB-86](https://paqsystems.atlassian.net/browse/PIAPEDWEB-86) — **Verificando** (07/12/2026) |

### Hallazgos

| # | Síntoma | Detalle reportado |
|---|---------|-------------------|
| 9.1 | Modal preferencias | No hay botón **Cerrar**; solo **Cancelar** |
| 9.2 | BYOK / LLM | Tras configurar proveedor LLM, **no puede usar la IA** (chat/captura) |
| 9.3 | Persistencia credencial | Vuelve a preferencias: no aparece el LLM definido; al redefinir **duplica** y reaparece el original |

### Criterios de aceptación preliminares

- [ ] **CA-ST-09-01** Modal preferencias: acción cerrar coherente con patrón auth/SDK (o documentar excepción).
- [ ] **CA-ST-09-02** Una credencial BYOK activa → chat/asistente operativo con envelope éxito.
- [ ] **CA-ST-09-03** Listado de credenciales sin duplicados fantasma; reload muestra el registro guardado.

### Corrección aplicada (07/12/2026 — CC #9 ST · SDD G→D)

| Hallazgo | Causa | Cambio |
|----------|-------|--------|
| 9.1 Sin **Cerrar** en modal | Pie del modal solo `Cancelar` | SDK `LlmPreferencesPanel`: `showCloseButton` + botón `llmPreferences.actions.close` (`data-testid=llmPreferences.modalClose`) — react-core **2.4.30-beta.23** |
| 9.2 IA inoperante tras BYOK en preferencias | Chat/carga resolvían solo `pq_asistente_ia_*`; hook `useLlmCredentialSelection` no revalidaba (`maybeRevalidate` sin invocar) en pin antiguo | BE: `ChatAssistantCredentialResolver` + `ChatAssistantConfigurationReadiness` priorizan `pq_llm_credentials` (GEN-16). FE carga: `useCargaAsistenteLlmCredential` → GEN-16 + sync. SDK: fix revalidación (beta.23) |
| 9.3 Duplicados / no se ve al recargar | Form popup no reseteaba estado entre alta/edición; preferencia activa no se seteaba tras POST | SDK form: `useEffect` reset + `setActiveCredentialPreference` en alta; panel recarga + `ensureActive` tras mutación |

**Archivos host:** `ChatAssistantCredentialResolver.php`, `ChatAssistantConfigurationReadiness.php`, `PedidosWebLlmProviderIdMapper.php`, `useCargaAsistenteLlmCredential.ts`, `genLlmChat.*.json`, `CargaAsistenteIaSdkPanel.tsx`.

**TR:** [D-CC-ST-9-llm-preferences.md](../04-tareas/101-PedidosWeb/D-CC-ST-9-llm-preferences.md).

**Ops:** publicar `@paqsuite/react-core@2.4.30-beta.23` (Cloudsmith) y bump pin en PedidosWeb **o** `PAQ_REPO_LAB=true` en dev. Sin cambios SQL.

**Automatizado:** `backend/tests/Unit/Services/Llm/PedidosWebLlmProviderIdMapperTest.php` · Framework `LlmPreferencesPanel.accessKey.test.tsx`.

**Smoke ST:** avatar → Preferencias LLM → Cerrar; alta credencial → `/chat-assistant` turno OK; carga pedidos → panel IA con misma credencial.

---

## Referencias

- Plantilla hermana: [00-ControlCalidad-PQ.md](00-ControlCalidad-PQ.md) · [00-ContolCalidad-KA.md](00-ContolCalidad-KA.md)
- Adopción SDK: CC #30–#38, #36 (LLM), #37 (permisos), #38 (Excel)