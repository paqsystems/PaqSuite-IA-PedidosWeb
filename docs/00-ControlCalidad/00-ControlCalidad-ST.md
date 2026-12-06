# Control de Calidad — ST

| Campo | Valor |
|-------|--------|
| **ID archivo** | `00-ControlCalidad-ST` |
| **Responsable** | Sebastian (ST) — smoke manual post-cierre CC #29 / #19 |
| **Alcance** | Incidencias reproducidas en entorno local tras validación manual (dic 2026) |
| **Metodología** | Open-Spec / SDD — [`_OPEN-SPEC-METODOLOGIA.md`](../_base/_OPEN-SPEC-METODOLOGIA.md) |
| **Dispatcher** | Parte **G** cuando se autorice: `Corrige los errores del 06/12/2026 de ST` (por CC o lote) |

## Índice de controles

| # | Fecha | Estado | Resumen |
|---|-------|--------|---------|
| 9 | 06/12/2026 | **Pendiente** | Preferencias / LLM BYOK — UI modal, credencial duplicada, IA inoperante · [CC #9](#control-de-calidad-9--preferencias--llm) |
| 8 | 06/12/2026 | **Pendiente** | Toggle «Abrir en pestaña nueva» no persiste encendido · [CC #8](#control-de-calidad-8--abrir-en-pestaña-nueva) |
| 7 | 06/12/2026 | **Pendiente** | Excel import carga pedidos — `excelImport.error.transport` + completar comentarios · [CC #7](#control-de-calidad-7--excel-import-carga-pedidos) |
| 6 | 06/12/2026 | **Pendiente** | Carga pedidos — Smart Capture muestra claves i18n en lugar de textos · [CC #6](#control-de-calidad-6--smart-capture-carga-pedidos) |
| 5 | 06/12/2026 | **Pendiente** | Diseñador informes — `emission.design.notConfigured` (stub/Fake) al elegir proceso · [CC #5](#control-de-calidad-5--diseñador-de-informes) |
| 4 | 06/12/2026 | **Pendiente** | ABM roles — `infra.transport`; atributos sin opciones de menú · [CC #4](#control-de-calidad-4--abm-roles-y-atributos) |
| 3 | 06/12/2026 | **Pendiente** | Admin permisos — validación en alta permiso / por usuario / por rol · [CC #3](#control-de-calidad-3--administración-de-permisos) |
| 2 | 06/12/2026 | **Pendiente** | Consulta parámetros — error `infra.transport` · [CC #2](#control-de-calidad-2--carga--consulta-de-parámetros) |
| 1 | 06/12/2026 | **Pendiente** | Informes — sin opción Pivot ni componente Plantillas · [CC #1](#control-de-calidad-1--informes) |

---

## Control de Calidad #1 — Informes

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 06/12/2026 |
| **Responsable** | ST |
| **Estado** | **Pendiente** |
| **Proceso** | Informes / consultas (GEN-11 / GEN-12) |
| **Entorno** | Local — `http://localhost:3010` · tenant `demo` (referencia usuario) |
| **Antecedente** | CC PQ #30 Finalizado; CC #39 E2E pivot |

### Hallazgos

| # | Síntoma | Detalle reportado |
|---|---------|-------------------|
| 1.1 | No aparece la opción **Pivot** | Toggle o acción pivot ausente en informes donde CC #4/#30 esperaban `ConsultaGrillaPivotShell` |
| 1.2 | No aparece el componente de **Plantillas** | Layouts / selector de plantillas de grilla no visible (GEN-11 layouts) |

### Criterios de aceptación preliminares

- [ ] **CA-ST-01-01** Al menos un informe del catálogo pivot (p. ej. deuda/stock) muestra toggle pivot operativo.
- [ ] **CA-ST-01-02** Toolbar/layouts GEN-11 expone plantillas guardadas según permisos y catálogo host.

---

## Control de Calidad #2 — Carga / consulta de parámetros

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 06/12/2026 |
| **Responsable** | ST |
| **Estado** | **Pendiente** |
| **Proceso** | Parámetros generales (GEN-10) |
| **Error observable** | `infra.transport` |

### Hallazgos

| # | Síntoma | Detalle reportado |
|---|---------|-------------------|
| 2.1 | Falla al cargar parámetros | Mensaje envelope / clave **`infra.transport`** al abrir consulta de parámetros |

### Criterios de aceptación preliminares

- [ ] **CA-ST-02-01** `GET` parámetros (contrato GEN-10) responde `error: 0` con BD y SP desplegados en local.
- [ ] **CA-ST-02-02** Pantalla SDK lista parámetros sin banner de transporte genérico.

---

## Control de Calidad #3 — Administración de permisos

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 06/12/2026 |
| **Responsable** | ST |
| **Estado** | **Pendiente** |
| **Proceso** | `PermisosAdminPage` (GEN-06) |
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

---

## Control de Calidad #4 — ABM roles y atributos

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 06/12/2026 |
| **Responsable** | ST |
| **Estado** | **Pendiente** |
| **Proceso** | `SecurityRolesPage` / `RolAtributosPage` (GEN-06) |

### Hallazgos

| # | Área | Síntoma |
|---|------|---------|
| 4.1 | ABM roles | Error **`infra.transport`** en operación de listado o guardado |
| 4.2 | Atributos de rol | No carga opciones de **menú** (árbol / select vacío) |

### Criterios de aceptación preliminares

- [ ] **CA-ST-04-01** Listado y edición de roles sin fallo de transporte con token y headers plataforma correctos.
- [ ] **CA-ST-04-02** Pantalla atributos muestra nodos de menú localizados (`labelKey` + API menú).

---

## Control de Calidad #5 — Diseñador de informes

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 06/12/2026 |
| **Responsable** | ST |
| **Estado** | **Pendiente** |
| **Proceso** | Diseñador GEN-15 · ruta `/general/diseniador-reportes` |
| **Error observable** | `emission.design.notConfigured` — texto usuario: *Motor documental en modo stub/Fake* |

### Hallazgos

| # | Síntoma | Detalle reportado |
|---|---------|-------------------|
| 5.1 | Al seleccionar **proceso** en diseñador | Falla con clave **`emission.design.notConfigured`** (entorno stub/fake DX reporting) |

### Criterios de aceptación preliminares

- [ ] **CA-ST-05-01** Con configuración acordada (sidecar DX o modo documentado en `.env`), seleccionar proceso abre diseñador sin stub bloqueante en smoke local.
- [ ] **CA-ST-05-02** Mensaje i18n traducido si sigue siendo válido el modo fake en dev (no clave cruda).

---

## Control de Calidad #6 — Smart Capture (carga pedidos)

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 06/12/2026 |
| **Responsable** | ST |
| **Estado** | **Pendiente** |
| **Proceso** | Carga de pedidos · `SmartCapturePanel` (GEN-03 / CC #32) |

### Hallazgos

| # | Síntoma | Claves visibles (no traducidas) |
|---|---------|----------------------------------|
| 6.1 | Captura inteligente muestra **literales de clave** en UI | `smartCapture.label.Assistant`, `smartCapture.discardThread`, `smartCapture.cta.goToPreferences` |

### Criterios de aceptación preliminares

- [ ] **CA-ST-06-01** Registrar recursos i18n Smart Capture del SDK (o catálogo producto) en los 5 locales; panel muestra textos humanos.
- [ ] **CA-ST-06-02** Smoke carga: captura inteligente usable sin claves crudas en ES.

---

## Control de Calidad #7 — Excel import (carga pedidos)

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 06/12/2026 |
| **Responsable** | ST |
| **Estado** | **Pendiente** |
| **Proceso** | `ExcelImportToolbar` GEN-14 · carga pedido individual (CC #38) |
| **Error observable** | `excelImport.error.transport` |

### Hallazgos

| # | Síntoma | Detalle reportado |
|---|---------|-------------------|
| 7.1 | Importar Excel | Error **`excelImport.error.transport`** al importar archivo |
| 7.2 | UX | Completar / revisar **comentarios** en flujo de importación (textos o ayudas pendientes) |

### Criterios de aceptación preliminares

- [ ] **CA-ST-07-01** Importación con plantilla válida y API reachable → progreso sin error transporte.
- [ ] **CA-ST-07-02** Comentarios o hints de importación completos en i18n producto (definir alcance en Parte G).

---

## Control de Calidad #8 — Abrir en pestaña nueva

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 06/12/2026 |
| **Responsable** | ST |
| **Estado** | **Pendiente** |
| **Proceso** | `UserAvatarMenu` · preferencia `openInNewTab` (GEN-08) |

### Hallazgos

| # | Síntoma | Detalle reportado |
|---|---------|-------------------|
| 8.1 | Toggle **«Abrir en pestaña nueva»** | Usuario lo **enciende** y visualmente **queda apagado** (no persiste o no refleja estado) |

### Criterios de aceptación preliminares

- [ ] **CA-ST-08-01** Tras activar toggle, UI y `PATCH .../preferences` reflejan `openInNewTab: true`; recarga sesión coherente.
- [ ] **CA-ST-08-02** Procesos del menú abren en nueva pestaña solo cuando la preferencia está activa (web).

---

## Control de Calidad #9 — Preferencias / LLM

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 06/12/2026 |
| **Responsable** | ST |
| **Estado** | **Pendiente** |
| **Proceso** | Preferencias · `LlmPreferencesPanel` (GEN-16) / chat (GEN-21) |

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

---

## Referencias

- Plantilla hermana: [00-ControlCalidad-PQ.md](00-ControlCalidad-PQ.md) · [00-ContolCalidad-KA.md](00-ContolCalidad-KA.md)
- Adopción SDK: CC #30–#38, #36 (LLM), #37 (permisos), #38 (Excel)