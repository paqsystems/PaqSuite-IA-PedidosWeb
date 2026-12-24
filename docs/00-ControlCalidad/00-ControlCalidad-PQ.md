# Control de Calidad — PQ

| Campo | Valor |
|-------|--------|
| **ID archivo** | `00-ControlCalidad-PQ` |
| **Responsable** | Pablo Quarracino (PQ) |
| **Alcance** | Hallazgos de pruebas manuales y mejoras solicitadas por cliente en PaqSuite PedidosWeb |
| **Metodología** | Open-Spec / SDD — [`_OPEN-SPEC-METODOLOGIA.md`](../_base/_OPEN-SPEC-METODOLOGIA.md) |
| **Dispatcher** | Parte **G** (volcado), **H** (cierre opcional), ciclo **G → D → E → F → I** |

## Propósito

Registro operativo de **incidencias y mejoras** detectadas fuera del flujo automatizado de tests. Cada sesión de control se numera secuencialmente y conserva trazabilidad hasta su derivación a **SPEC-update**, **HU-update** y **TR-update** en `docs/.../updates/`.

Este archivo **no sustituye** SPEC, HU ni TR: es la **entrada** del circuito de correcciones (Parte G).

## Convenciones

| Tema | Regla |
|------|-------|
| **Fecha** | Formato `dd/MM/yyyy` en todo el documento |
| **Bloques** | `## Control de Calidad #N` — numeración incremental |
| **Ítems** | Preferir `### HU-XXX-slug` cuando la HU sea identificable |
| **Marcas de gestión** | `*Procesado*` tras volcado G; `*Sugerencia: HU-…*` si aún no hay HU asociable |
| **Jira** | Lo escribe **Parte G** (`Jira:` / fila en *Referencia del control*). **No** al registrar el hito (agente o a mano). |
| **Comando de volcado** | `Corrige los errores del dd/MM/yyyy de PQ` (o *Realiza las mejoras…* / *Procesa las solicitudes…*) |

## Estados del bloque (*Referencia del control*)

| Estado | Significado |
|--------|-------------|
| **Pendiente** | Control registrado; ítems sin volcar a `updates/` |
| **Con Sugerencias** | Volcado parcial: quedan ítems con sugerencia de HU sin archivo generado |
| **A Programar** | Todas las entradas marcadas `*Procesado*`; pendiente cierre formal G/H |
| **Especificado** | Parte G (o H) cerró el bloque: volcado documental completo; cola activa en `docs/.../updates/` — **no** implica código implementado ni **`Finalizado`** en metadatos de HU/TR |

> El **Estado** bajo *Referencia del control* es independiente del **Estado** en metadatos de HU/TR ([`07-estado-hu-tr.md`](../../.cursor/rules/base/00-arquitectura/07-estado-hu-tr.md)).

## Flujo tras registrar un control

1. Registrar hallazgos en el bloque `#N` con estado **Pendiente** (**sin** Jira).
2. Ejecutar **Parte G** (`Corrige… dd/MM/yyyy de PQ`): **A0 embebido** si falta `Jira:` + §0 SPEC-update si cambia el alcance; HU-update / TR-update.
3. Implementar (**D**), tests (**E**), verificación (**F**).
4. Marcar updates **`Finalizado`** (manual) y **Parte I** (unificar).

## Índice de controles

| # | Fecha | Estado | Resumen |
|---|-------|--------|---------|
| 46 | 23/12/2026 | **Pendiente** | Deploy Forge: scripts menú/SP por tenant deben abortar sin escrituras si falla conexión BD; verificar migración LLM `000045` (PR #109 / hotfix #103) · [CC #46](#control-de-calidad-46--deploy-forge-tenant-maintenance-fail-fast-y-migración-llm-000045) |
| 45 | 23/12/2026 | **Pendiente** | Capacitor carga pedidos: adoptar parámetro `ArticulosCargaBusquedaRemota` (precarga vs búsqueda remota) · [CC #45](#control-de-calidad-45--capacitor-carga-artículos-parámetro-búsqueda-remota) |
| 44 | 23/12/2026 | **Finalizado** | Carga pedidos web: layout toolbar Excel (izq.) + hint compacto hasta cabecera · [CC #44](#control-de-calidad-44--carga-pedidos-layout-toolbar-excel-e-hint) |
| 43 | 22/12/2026 | **Pendiente** | Carga pedidos web: congelamiento combobox artículos (catálogos grandes); parámetro precarga vs búsqueda remota ≥4 chars · [CC #43](#control-de-calidad-43--carga-pedidos-catálogo-artículos-congelamiento-web) |
| 42 | 21/12/2026 | **Pendiente** | Capacitor UX: tenant login precargado, persistencia preferencias menú, congelamiento solapa Artículos en carga mobile · [CC #42](#control-de-calidad-42) |
| 41 | 20/12/2026 | **Pendiente** | Capacitor prod: URL API divergente (host vs SDK Preferences), licencia DevExtreme en WebView, menú lateral vacío · [CC #41](#control-de-calidad-41) |
| 40 | 15/12/2026 | **Pendiente** | Consultas planas: retirar fork `ConsultaGridPage` + `features/gridLayouts` → `ProcessDataGrid` + `useProcessGridSdkProps` (GEN-11) · [CC #40](#control-de-calidad-40) |
| 39 | 06/12/2026 | **Pendiente** | Deuda E2E Playwright tras adopción SDK (grillas, export, avatar, pivot, mocks) · [CC #39](#control-de-calidad-39) |
| 38 | 01/12/2026 | **Finalizado** (Parte I 04/12/2026 — oleada 1 PEDIDO_INDIVIDUAL) | Importación Excel GEN-14 en carga · [CC #38](#control-de-calidad-38) · [PIAPEDWEB-77](https://paqsystems.atlassian.net/browse/PIAPEDWEB-77) |
| 37 | 01/12/2026 | **Finalizado** (Parte I 04/12/2026) | Seguridad GEN-06/08 SDK + sin Apariencias en avatar · [CC #37](#control-de-calidad-37) |
| 36 | 01/12/2026 | **Finalizado** (Parte I 04/12/2026) | Cableado SDK chat/LLM GEN-16/21 · [CC #36](#control-de-calidad-36) |
| 35 | 01/12/2026 | **Finalizado** (Parte I 04/12/2026) | Cableado SDK del proceso de tareas programadas · [CC #35](#control-de-calidad-35) |
| 34 | 01/12/2026 | **Finalizado** (Parte I 04/12/2026) | Cableado SDK del diseñador de reportes · [CC #34](#control-de-calidad-34) |
| 33 | 01/12/2026 | **Finalizado** (Parte I 04/12/2026) | Cableado SDK de la consulta de parámetros · [CC #33](#control-de-calidad-33) |
| 32 | 01/12/2026 | **Finalizado** (Parte I 04/12/2026) | Smart Capture de carga de pedidos debe usar el SDK · [CC #32](#control-de-calidad-32) |
| 31 | 01/12/2026 | **Finalizado** (Parte I 04/12/2026) | Carga de pedidos: grillas deben usar el SDK · [CC #31](#control-de-calidad-31) |
| 30 | 01/12/2026 | **Finalizado** (Parte I 04/12/2026) | Informes: grillas, pivots, plantillas y Excel deben usar el SDK · [CC #30](#control-de-calidad-30) |
| 29 | 01/12/2026 | **Finalizado** (Parte I 06/12/2026 — smoke manual PQ) | Auditoría SP/gateway · [CC #29](#control-de-calidad-29) · [PIAPEDWEB-68](https://paqsystems.atlassian.net/browse/PIAPEDWEB-68) |
| 28 | 30/11/2026 | **Finalizado** (Parte I 04/12/2026) | Shell menú/pie SDK · [CC #28](#control-de-calidad-28) |
| 27 | 29/11/2026 | **Pendiente** | Auth Preview 2026: tenant `DEV` no llega en `X-Paq-Cliente`, visibilidad de contraseña y revisión del flujo **Olvidé la contraseña** · [CC #27](#control-de-calidad-27) |
| 26 | 20/11/2026 | **Pendiente** | GEN-13 backup **Fallida**: falta SP `dbo.pq_sp_admin_empresa_get` al resolver empresa/BD (`@id = 1`) — desplegar `pq_sp_admin_empresas_core` vía GEN-34 / ops Forge · [CC #26](#control-de-calidad-26) |
| 25 | 19/11/2026 | **Pendiente** (fix host 19/11 — smoke prod/DEMO) | GEN-13 backup: *«Backup installation client is not configured»* en prod (config cache + `env()`); **corrección** `clienteCodigo`/`config()` como Partes · [CC #25](#control-de-calidad-25) |
| 24 | 19/11/2026 | **Pendiente** (épica backlog — A0 Jira 19/11/2026) | Deploy/ops: **PedidosWeb → modelo Partes/Tango** (mono backend Forge, **GEN-34** en deploy, tenants en diccionario/`instalaciones`) · [CC #24](#control-de-calidad-24) · [PIAPEDWEB-53](https://paqsystems.atlassian.net/browse/PIAPEDWEB-53) |
| 23 | 15/11/2026 | **Pendiente** | GEN-13 — scheduler/agenda/stale recovery + pin oleada + defer RDS en Forge · [CC #23](#control-de-calidad-23) |
| 22 | 14/11/2026 | **Finalizado** (Parte I 15/11/2026) | Adopción host GEN-13 / Backup SDK (`laravel-core` **1.3.18-beta.38**, `react-core` **2.4.30-beta.19**) — FW CC **#17–#20** · [F1](../04-tareas/101-PedidosWeb/F1-CC-PQ-22-verificacion-agente.md) · [I](../04-tareas/101-PedidosWeb/I-CC-PQ-GEN-13-cierre-formal.md) · [PIAPEDWEB-50](https://paqsystems.atlassian.net/browse/PIAPEDWEB-50) |
| 21 | 14/11/2026 | **Finalizado** (Parte I 15/11/2026; SoT Framework) | GEN-13 Backup: evidencia Partes (falso FALLIDA + checkboxes) · volcado SDK [Framework SPEC-update CC#19](https://github.com/paqsystems/PaqSuite-IA-FRAMEWORK/blob/develop/docs/05-open-spec/updates/001-Generalidades/SPEC-001-13-update-cc-pq-19-2026-11-14-backup-estado-y-checkboxes.md) · host pin+smoke vía **#22** · [PIAPEDWEB-49](https://paqsystems.atlassian.net/browse/PIAPEDWEB-49) · ejecución [PIAFRAME-145](https://paqsystems.atlassian.net/browse/PIAFRAME-145) |
| 20 | 11/11/2026 | **Finalizado** (Parte I 15/11/2026) | Reemplazar **tareas programadas** host por cableado SDK Framework (**GEN-13**) e incorporar el proceso **Backup** (`BACKUP_DATABASE`) · [I](../04-tareas/101-PedidosWeb/I-CC-PQ-GEN-13-cierre-formal.md) |
| 19 | 03/11/2026 | **Finalizado** (Parte I 06/12/2026 — GEN-15 + GEN-37; GEN-13/backup → #20/#22) | Adopción SDK: diseñador + emisión informes + catálogo semántico emission-schemas · [I-CC-PQ-19](../04-tareas/101-PedidosWeb/I-CC-PQ-19-cierre-formal.md) |
| 18 | 30/10/2026 | Finalizado (Parte I 02/11/2026) | Integración **transacciones**: delta + `eliminarSiAusente` por ítem (novedades/bajas); OpenAPI snapshot vs delta |
| 17 | 20/09/2026 | Finalizado (Parte I 21/09/2026) | Atributo `especial` en artículos — columna detalle pedidos + sufijo listbox carga |
| 16 | 12/09/2026 | Finalizado (Parte I 12/09/2026) | Suspender logout por inactividad hasta adopción SDK Framework |
| 15 | 09/09/2026 | Finalizado (Parte I completa 13/09/2026) | Copiar comprobante: incluir `id_de` (dirección entrega) + leyendas 1–5 |
| 14 | 08/09/2026 | Finalizado (Parte I completa 13/09/2026) | Asistente IA carga: alias `codigo` + búsqueda literal entre comillas (espacios) |
| 13 | 01/09/2026 | Finalizado (Parte I completa 13/09/2026) | Leyendas 1–5 de cabecera limitadas a 60 caracteres (modelo, carga, Excel, asistente IA) |
| 12 | 28/08/2026 | Finalizado (Parte I 30/08/2026; re-unificación CC #10/#11 31/08/2026) | Saldo deuda en carga; unidades/precio neto modal; no stockeables; sync leyendas; colores deuda; rango fechas historial |
| 11 | 18/08/2026 | Finalizado (Parte I 31/08/2026) | Contactos de cliente (`pq_pedidosweb_clientescontactos`) en API `GET /clientes` (listado + unitario); sin UI PedidosWeb |
| 10 | 30/07/2026 | Finalizado (Parte I 31/08/2026) | `CargaUnidadesVenta` — cantidad dual stock/venta; Excel, mail, asistente; `cantidad_venta` en Detalle de Pedidos |
| 9 | 02/07/2026 | Finalizado (Parte I 02/07/2026) | `ActualizarPrecioCopia` al copiar — D+E+F+I OK; copia paramétrica + modal error |
| 8 | 19/06/2026 | Finalizado (Parte I) | Precarga artículos al ingresar, refresh catálogo, vendedor cliente al importar Excel |
| 7 | 15/06/2026 | Finalizado (Parte I) | i18n parámetros/pivot, perfil CodPerfilPedidos, validaciones grabación, layout carga |
| 6 | 17/06/2026 | Finalizado (Parte I) | Listbox artículos: disponible base = SUM por `base` (no stock código base); alineado consulta stock §5 |
| 5 | 09/06/2026 | Finalizado (Parte I) | Listbox artículos carga: display disponible y base — unificado 11/06/2026; ítem (c) base revisado en #6 |
| 4 | 10/06/2026 | Finalizado (Parte I) | Vista pivot en informes: Detalle, Deudas, Cheques, Stock — unificado 16/06/2026 |
| 1 | 04/06/2026 | Finalizado (Parte I) | 10 familias HU — CC PQ; updates unificados 09/06/2026 |
| 2 | 05/06/2026 | Finalizado (Parte I) | GEN-03 layouts/export Excel formateado — CC PQ #2; unificado 09/06/2026 |
| 3 | 09/06/2026 | Finalizado (Parte I) | Cartel cargando, layouts totales, performance carga, parámetros — unificado 09/06/2026 |

---

## Control de Calidad #46 — Deploy Forge: tenant maintenance fail-fast y migración LLM 000045

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 23/12/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | **Pendiente** |
| **Tipo** | Ops / deploy Forge · **GEN-18** · **GEN-34** · **GEN-16** (migración credenciales LLM) · multi-tenant `PAQSUITE_INSTALL_TENANTS` |
| **Proyecto de ejecución** | **PedidosWeb** (`PaqSuite-IA-PedidosWeb`) — scripts `backend/scripts/forge/*`, comando `paqsuite:pedidosweb:tenant-maintenance` |
| **Origen** | Revisión post-deploy **PR #109** (Vercel en verde); hallazgo **Codex** antes de correr mantenimiento en Forge. Riesgo presente en **`main`** y **`develop`**. |
| **Antecedente** | [CC #24](#control-de-calidad-24) (modelo deploy Partes/Tango); `deploy-pedidosweb-unified.sh`; `bootstrap-maintenance-tenant-connection.php`; hotfix **#103** |
| **Comando G (futuro)** | `Corrige los errores del 23/12/2026 de PQ` (volcado dedicado CC46 recomendado antes del próximo deploy Forge) |
| **Jira** | [PIAPEDWEB-109](https://paqsystems.atlassian.net/browse/PIAPEDWEB-109) (Epic A0 23/12/2026) |

### Alcance solicitado (sin implementación en este registro)

Los scripts de mantenimiento por tenant que actualizan **`pq_menus`** (backfill `label_key`) y despliegan **SP de parámetros** no deben continuar ni escribir si la selección/aplicación de la BD del cliente falla. Hoy los subprocesos invocados desde `paqsuite:pedidosweb:tenant-maintenance` pueden ejecutar SQL contra la **conexión por defecto** del `.env` si `bootstrap-maintenance-tenant-connection.php` devuelve `false` (no hay evidencia de incidente en prod, pero el riesgo está en el código). Por separado, verificar si la migración **`2026_12_19_000045_migrate_openai_llm_credentials_to_gpt_6_luna`** efectivamente convirtió datos (hotfix **#103** podría marcarla aplicada sin conversión). Ciclo SDD vía Parte **G**; este registro **no** autoriza deploy ni cambios en Forge sin el fix.

### Ítems registrados

| ID | Síntoma / riesgo | Expectativa (PQ + Codex) |
|----|------------------|------------------------|
| **CC46-01** | Si se indica tenant y **no** se puede establecer conexión a su BD, los scripts de mantenimiento (p. ej. `backfill-pq-menus-label-keys.php`, `deploy-pedidosweb-parametros-sp.php`) **siguen** y pueden modificar la BD **por defecto** del host. | Con tenant explícito (`PAQSUITE_MAINTENANCE_CLIENTE` / `--cliente`): si la instalación no se resuelve o `TenantDatabaseSwitcher` falla → **exit ≠ 0**, **sin** `UPDATE`/`CREATE PROCEDURE`/migrate de dominio en esa corrida. Cubrir invocación vía Artisan y subprocesos del deploy unificado. **Prueba:** dos tenants ficticios inexistentes o deshabilitados — el loop Forge debe **fallar** antes de tocar datos reales. Revisar **logs** de deploys ya ejecutados en lugar de repetir mantenimiento ciego. |
| **CC46-02** | Migración host **`000045`** (modelos OpenAI en `pq_llm_credentials` → `gpt-6-luna-*`): hotfix **#103** podría figurar como migración aplicada **sin** cambiar filas. | Auditoría **solo lectura**: comparar `provider`/`model` (u columnas vigentes) y bitácora `migrations` entre ambientes afectados; **sin** leer API keys. Documentar si hace falta script de reparación idempotente o rerun controlado. |

### Análisis técnico preliminar (orientación TR — no cerrado)

| Artefacto | Observación 23/12/2026 |
|-----------|-------------------------|
| `bootstrap-maintenance-tenant-connection.php` | Retorna `false` ante instalación inválida o switch fallido |
| `backfill-pq-menus-label-keys.php` | Llama bootstrap **sin** comprobar retorno; luego `UPDATE pq_menus` |
| `deploy-pedidosweb-parametros-sp.php` | Mismo patrón; despliega SP en conexión activa |
| `PedidosWebTenantMaintenanceCommand` | Valida tenant en el comando padre; sub-scripts **re-bootstrap** y pueden ignorar fallo |
| `deploy-pedidosweb-unified.sh` | `set -e` + loop `PAQSUITE_INSTALL_TENANTS` → `tenant-maintenance` |
| `2026_12_19_000045_*.php` | Usa `MigrateOpenAiLlmCredentialModels` (GEN-16) |

**Fuera de alcance CC46-01:** cambiar contrato GEN-34 del Framework; redefinir `EMPRESAS_CONEXION` en diccionario (salvo TR ops).

### Criterios de aceptación preliminares

- [ ] **CA-46-01** Tenant inexistente/deshabilitado: `php artisan paqsuite:pedidosweb:tenant-maintenance --cliente=INEXISTENTE` termina con error; **no** aparece `UPDATE`/`DB:` de backfill en BD default.
- [ ] **CA-46-02** Sub-scripts Forge con `PAQSUITE_MAINTENANCE_CLIENTE` inválido: **exit 1** sin mutaciones.
- [ ] **CA-46-03** Deploy unificado (dry-run o staging): fallo en un tenant **detiene** el job (`set -e`) sin continuar el resto sobre BD default.
- [ ] **CA-46-04** Evidencia en TR: fragmento de log Forge/Vercel post **#109** y conclusión de si hubo escritura indebida (esperado: ninguna).
- [ ] **CA-46-05** Auditoría **`000045`**: informe comparativo modelos/historial sin exponer secretos; acción correctiva si la conversión no corrió.

### Derivación SDD

| Ítem | Próximo paso | Artefacto |
|------|----------------|-----------|
| **CC46-01** | Parte **G** → SPEC-update ops **101** (o **001** si impacta patrón GEN host) + HU + TR | Pendiente volcado |
| **CC46-02** | Misma oleada o TR ops adjunta | Pendiente volcado |

### Notas

- Prioridad **antes** del próximo mantenimiento Forge en prod/preview con lista real de tenants.
- No cuenta como consentimiento para bootstrap destructivo ni `DROP` en `Ankas_del_sur` u otras BD ERP compartidas.

---

## Control de Calidad #45 — Capacitor carga: parámetro búsqueda remota artículos

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 23/12/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | **Pendiente** |
| **Tipo** | Mobile Capacitor · **GEN-22** · **GEN-10** (`ArticulosCargaBusquedaRemota`) · **SPEC-101-17** (carga v3) · paridad política **SPEC-101-10** / CC **#43** (web) |
| **Proyecto de ejecución** | **PedidosWeb** (`PaqSuite-IA-PedidosWeb`) |
| **Origen** | Gap funcional tras CC **#43**: el parámetro ya existe en ERP/API/seed y la **web** lo respeta; la rama **Capacitor** sigue con **precarga masiva** siempre. |
| **Antecedente** | [SPEC-101-10-update CC43](../05-open-spec/101-PedidosWeb/SPEC-101-10-update-cc-pq-43-2026-12-22-carga-articulos-catalogo-remota.md); [CC #43](#control-de-calidad-43--carga-pedidos-catálogo-artículos-congelamiento-web); [CC #42](#control-de-calidad-42) ítem **CC42-03** (freeze paso Artículos); `usePedidosCargaMobile.ts`; `useArticulosCargaDataSource.ts` / `pedidosCargaCatalogoMountPolicy.ts` (web) |
| **Comando G (futuro)** | `Corrige los errores del 23/12/2026 de PQ` (o volcado dedicado CC45) |
| **Jira** | [PIAPEDWEB-110](https://paqsystems.atlassian.net/browse/PIAPEDWEB-110) |

### Alcance solicitado (sin implementación en este registro)

La app **Capacitor** en **Carga de pedidos** debe **honrar el mismo parámetro general** que la web: **`ArticulosCargaBusquedaRemota`** (`articulosCargaBusquedaRemota` en `GET /api/v1/config/parametros-carga`). Hoy el hook mobile carga `fetchParametrosCarga` pero **no** ramifica el catálogo de artículos; en montaje ejecuta siempre `fetchArticulosStockCatalogoCarga()` (~10 000 ítems) y el paso **Artículos** usa `SelectBox` con `articulosOrdenados` completos — escenario que en web provoca freeze (CC42-03 / Lacapol). Ciclo SDD **A0 → … → I** vía Parte G; este registro **no** autoriza código.

### Ítem registrado

| ID | Síntoma observado | Expectativa de producto (PQ) |
|----|-------------------|------------------------------|
| **CC45-01** | En **Capacitor**, con instalación que tiene **`ArticulosCargaBusquedaRemota = true`** (ej. Lacapol), la carga mobile **ignora** el parámetro: precarga stock al iniciar, panel bloqueante `PedidosCargaArticulosStockLoadPanel` y listado masivo en el paso Artículos — riesgo de **congelamiento** y desalineación con web/ERP. | Leer **`articulosCargaBusquedaRemota`** desde `parametros-carga` (default **`false`** si API ausente). **`false`**: comportamiento actual mobile (precarga stock + precios por lista, sin regresión Quento/Ankas). **`true`**: **no** precargar catálogo masivo al montar; **no** bloquear wizard con modal de precarga 10 000; búsqueda de artículos con **misma política** que web (≥4 caracteres, confirmación Tab/Enter/flechas, `q` en servidor) reutilizando **`useArticulosCargaDataSource`** / `articulosCargaLoadPolicy` y helpers ya usados en `PedidosCargaPage` — presentación mobile (SelectBox o variante acordada en TR) sin duplicar motor. |

### Análisis técnico preliminar (orientación TR — no cerrado)

| Artefacto | Estado 23/12/2026 |
|-----------|-------------------|
| `usePedidosCargaMobile.ts` | `fetchParametrosCarga` ✓; `useEffect` incondicional `loadArticulosStock()` ✗ respecto parámetro |
| `PedidosCargaMobilePage.tsx` | `SelectBox` `dataSource={carga.articulosOrdenados}`; `articulosStockPrecargaPendiente` bloquea pasos |
| Web (referencia) | `pedidosCargaCatalogoMountPolicy.ts`, `PedidosCargaArticuloSelectRemoto` / `PedidosCargaArticuloSelectPrecarga`, `busquedaRemota` en `PedidosCargaPage.tsx` |
| Backend | **Sin** cambio de contrato esperado (parámetro y `ArticuloCargaLookupService` ya entregados en CC43) |

**Fuera de alcance CC45-01:** nuevo parámetro ERP, cambios SP, pivot/Excel/admin mobile; sustituir el wizard completo por kardex de consultas (solo paso **Artículos** de carga).

### Criterios de aceptación preliminares

- [ ] **CA-45-01** `ArticulosCargaBusquedaRemota = false`: smoke mobile (catálogo chico) — precarga, selección y agregar renglón sin regresión.
- [ ] **CA-45-02** `ArticulosCargaBusquedaRemota = true`: al abrir carga native **no** dispara descarga masiva stock 10 000 al montar; paso Artículos **usable** (sin freeze prolongado ni app inutilizable — alinea CC42-03).
- [ ] **CA-45-03** Modo remoto: umbral **4** caracteres y disparo Tab/Enter/flechas; requests con `q` servidor; sin catálogo completo en memoria/DOM al abrir combo vacío.
- [ ] **CA-45-04** Lista de precios en cabecera: mismas reglas de habilitación que web (`shouldEnableAgregarRenglonArticulos` / equivalente mobile documentado en TR).
- [ ] **CA-45-05** Tests Vitest: política mount mobile (mock `parametrosCarga`) + reutilización de tests existentes `articulosCargaLoadPolicy` donde aplique.
- [ ] **CA-45-06** `npm run build:mobile` + smoke emulador/dispositivo en al menos un tenant con parámetro **true** y uno **false** (o fixture documentado).

### Derivación SDD

| Ítem | Próximo paso | Artefacto |
|------|----------------|-----------|
| **CC45-01** | **A→C1** ✓ → D | [SPEC](../05-open-spec/101-PedidosWeb/SPEC-101-17-update-cc-pq-45-2026-12-23-mobile-carga-articulos-busqueda-remota.md) · [HU](../03-historias-usuario/101-PedidosWeb/HU-101-078-mobile-carga-articulos-busqueda-remota-cc45.md) · [TR](../04-tareas/101-PedidosWeb/TR-SPEC-101-17-cc45-mobile-carga-articulos-busqueda-remota.md) · [110](https://paqsystems.atlassian.net/browse/PIAPEDWEB-110)/[111](https://paqsystems.atlassian.net/browse/PIAPEDWEB-111)/[112](https://paqsystems.atlassian.net/browse/PIAPEDWEB-112) |

### Notas

- CC **#43** acotó la implementación a **web**; CC45 cierra la deuda **native** explícita en notas CC43 / HU-101-076.
- En Parte **G**, evaluar **una sola TR** con **CC42-03** si el freeze mobile se resuelve íntegramente con este parámetro; si queda causa distinta, mantener oleadas separadas.
- Regla **80-mobile**: controles DevExtreme; `data-testid` `carga-mobile-step-articulos` y familias `pedidos.carga.*` / mobile existentes.

---

## Control de Calidad #44 — Carga pedidos: layout toolbar Excel e hint

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 23/12/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | **Pendiente** |
| **Tipo** | Web · **SPEC-101-10** (pantalla carga) · **GEN-14** (`ExcelImportToolbar`) · **GEN-03** (Captura IA / asistente carga) · UI profesional (regla **47**) |
| **Proyecto de ejecución** | **PedidosWeb** (`PaqSuite-IA-PedidosWeb`) |
| **Origen** | Pruebas manuales PQ — pantalla **Carga de Pedidos** (`/pedidos/carga`) con importación Excel individual habilitada |
| **Antecedente** | [pantalla-carga-comprobante-ui.md](../02-producto/PedidosWeb/pantalla-carga-comprobante-ui.md); CC PQ **#38** (GEN-14 en carga); CC PQ **#7** (layout carga histórico); TR [SPEC-101-16 importación Excel pantalla carga](../04-tareas/101-PedidosWeb/TR-SPEC-101-16-importacion-excel-pantalla-carga.md) |
| **Comando G (futuro)** | `Corrige los errores del 23/12/2026 de PQ` (o volcado dedicado CC44) |
| **Jira** | [PIAPEDWEB-106](https://paqsystems.atlassian.net/browse/PIAPEDWEB-106) (Epic A0 23/12/2026) |

### Alcance solicitado (sin implementación en este registro)

Un hallazgo **web** de **presentación** en la zona superior de carga: la barra GEN-14 de planilla Excel y el texto guía quedan desalineados respecto al botón **Captura IA**, y hay **demasiado espacio vertical** entre el hint y el bloque **Cabecera** / datos de ingreso. Ciclo SDD completo **A0 → … → I** cuando se ejecute Parte G; este bloque **no** autoriza código.

### Evidencia (referencia)

![Layout actual Carga de Pedidos — toolbar Excel a la derecha, hint abajo a la izquierda, hueco hasta cabecera](evidencia/CC44-2026-12-23-carga-layout-excel-hint.png)

- Repro PQ 23/12/2026: botones **Descargar planilla** e **Importar** en el extremo **derecho** de la cabecera de proceso (`headActions` / `pedidosCargaPage__headerEnd` con `justify-content: flex-end`).
- Texto *«Importe una planilla Excel para precargar cabecera y renglones.»* (`pedidos.carga.excelImport.toolbarHint`, `data-testid="pedidos-carga-excel-toolbar"`) renderizado **debajo** del título de proceso, alineado a la **izquierda**, **separado** de los botones.
- Botón **Captura IA** (panel asistente / Smart Capture en la misma franja `headActions`) queda a la derecha, **no** en la misma columna visual que los botones Excel.
- Hueco amplio entre el párrafo hint y la sección **Cabecera** (cliente, lista, etc.) — en parte por `gap` de `pedidosCargaPage` y por toolbar Grabar/Cancelar intermedio sin compactar la franja Excel.

### Ítem registrado

| ID | Síntoma observado | Expectativa de producto (PQ) |
|----|-------------------|------------------------------|
| **CC44-01** | Zona Excel + hint + Captura IA **desordenada**: controles de planilla a la **derecha**, hint a la **izquierda** en otra fila; mucho **espacio en blanco** entre hint y formulario de cabecera. | **(1)** Botones **Descargar planilla** e **Importar** (`ExcelImportToolbar` GEN-14) en el **margen izquierdo** del contenido, **inmediatamente encima** del texto *«Importe una planilla Excel…»*, formando un **bloque vertical** izquierdo coherente. **(2)** Esa franja (bloque Excel + hint) debe compartir **la misma altura de banda** que el botón **Captura IA** (misma fila lógica del encabezado de proceso o grid de dos columnas: izquierda Excel+hint, derecha Captura IA + acciones existentes). **(3)** Reducir el **espaciado vertical** entre el hint y el inicio de los datos de ingreso (cabecera) hasta un margen **proporcional** al resto de procesos (`--ps-pad` / densidad activa), sin truncar toolbar Grabar/Cancelar/Pedido. |

### Análisis técnico preliminar (orientación para TR — no cerrado)

| Artefacto | Observación |
|-----------|-------------|
| `PedidosCargaPage.tsx` | `ExcelImportToolbar` dentro de `cargaHeadActions` → `PedidosWebProcessPageShell` `headActions`; hint como `<p>` **hermano** posterior en el body. |
| `PedidosCargaPage.css` | Estilos `pedidosCargaExcelToolbar*` previstos para fila hint+botones, pero el markup actual **no** agrupa toolbar + hint; `pedidosCargaPage__headerEnd` empuja acciones a la **derecha**. |
| `PedidosWebProcessPageHead` / `HostProcessPageHead` | Slot `actions` del SDK — la TR debe definir si el host **reestructura** acciones (columna izq./der.) sin fork de `ExcelImportToolbar`. |

**Fuera de alcance CC44-01:** cambiar reglas de importación Excel, plantilla, API o parámetro `excelImportEnabled`; mobile native (Excel excluido por política **80**).

### Criterios de aceptación preliminares

- [ ] **CA-44-01** Con importación habilitada: **Descargar** e **Importar** visibles a la **izquierda**, **encima** del hint (orden visual: botones → texto guía).
- [ ] **CA-44-02** **Captura IA** en la **misma banda horizontal** que el bloque Excel (alineación vertical perceptible al usuario; no quedar Excel arriba-derecha e IA abajo-derecha desfasados).
- [ ] **CA-44-03** Distancia hint → inicio **Cabecera** reducida frente al estado 23/12/2026; sin solapar toolbar Grabar/Cancelar/Presupuesto/Pedido.
- [ ] **CA-44-04** Conservar `data-testid` públicos (`pedidos-carga-excel-toolbar`, toolbar GEN-14, asistente IA); i18n `pedidos.carga.excelImport.*`; sin HTML nativo sustituto de controles DX.
- [ ] **CA-44-05** Viewport ≥1280px y ancho medio: bloque izquierdo legible; Captura IA sigue accesible sin scroll adicional solo por esta franja.
- [ ] **CA-44-06** Regresión: flujo importar planilla y Captura IA sin cambio funcional (solo layout).

### Derivación SDD

| Ítem | Próximo paso | Artefacto |
|------|----------------|-----------|
| **CC44-01** | **F/I** ✓ 23/12/2026 | [SPEC](../05-open-spec/101-PedidosWeb/SPEC-101-10-update-cc-pq-44-2026-12-23-carga-layout-excel-toolbar.md) · [HU](../03-historias-usuario/101-PedidosWeb/HU-101-077-carga-layout-excel-toolbar-cc44.md) · [TR](../04-tareas/101-PedidosWeb/TR-SPEC-101-10-cc44-carga-layout-excel-toolbar.md) · [F1](../04-tareas/101-PedidosWeb/F1-VERIFICACION-CC-PQ-44-carga-layout-excel-toolbar.md) · [F](../04-tareas/101-PedidosWeb/F-CC-PQ-44-cierre-formal.md) · [106](https://paqsystems.atlassian.net/browse/PIAPEDWEB-106)/[107](https://paqsystems.atlassian.net/browse/PIAPEDWEB-107)/[108](https://paqsystems.atlassian.net/browse/PIAPEDWEB-108) |

### Notas

- Relacionado con CC **#38** (motor importación) y documento producto § toolbar carga: la corrección es **layout host**, no GEN Framework salvo que A1 detecte límite del slot `actions` del SDK.
- Actualizar [pantalla-carga-comprobante-ui.md](../02-producto/PedidosWeb/pantalla-carga-comprobante-ui.md) § zona Excel si la TR fija diagrama definitivo.

---

## Control de Calidad #43 — Carga pedidos: catálogo artículos (congelamiento web)

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 22/12/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | **Cerrado** (CC43-01 — F/I 22/12/2026) |
| **Tipo** | Web · **SPEC-101-10** (pantalla carga) · **GEN-10** (parámetros) · dominio lookup artículos |
| **Proyecto de ejecución** | **PedidosWeb** (`PaqSuite-IA-PedidosWeb`) |
| **Origen** | Pruebas manuales **Lacapol** (`lacapol` / `pedidosweb.paqsystems.com`) — carga de pedidos; catálogo ~8 500 artículos |
| **Antecedente** | [pantalla-carga-comprobante-ui.md](../02-producto/PedidosWeb/pantalla-carga-comprobante-ui.md) §3; CC PQ #3 ítem artículos (lazy histórico); `useArticulosCargaDataSource.ts` |
| **Comando G (futuro)** | `Corrige los errores del 22/12/2026 de PQ` (o volcado dedicado CC43) |
| **Jira** | [PIAPEDWEB-103](https://paqsystems.atlassian.net/browse/PIAPEDWEB-103) (Epic A0 22/12/2026) |

### Alcance solicitado (sin implementación en este registro)

Un hallazgo **web**: combobox **Buscar artículo** inutiliza el navegador en catálogos grandes. Solución acordada con PQ: **parámetro general** para mantener **precarga local** (Quento, Ankas del sur) u optar por **búsqueda remota** (mín. **4 caracteres**, confirmación **Tab / Enter / flechas**, `q` en servidor). Ciclo SDD completo **A0 → … → I**; **prohibido D** antes de **C1**.

### Ítem registrado

| ID | Síntoma observado | Expectativa de producto (PQ) |
|----|-------------------|------------------------------|
| **CC43-01** | En **Carga de pedidos** web, al intentar **seleccionar un artículo** con catálogo grande, la **aplicación deja de responder** (congelamiento; miles de ítems en DOM / precarga 10 000). | Modo configurable: **precarga** (default, sin regresión instalaciones actuales) o **búsqueda remota** sin listado masivo al abrir; búsqueda con **≥4 caracteres** y disparo **Tab/Enter/flechas**; resultados vía **`q` en API**, no filtro sobre “solo primera página” en cliente. |

### Criterios de aceptación preliminares

- [x] **CA-43-01** Default precarga: Quento/Ankas (o equivalente pequeño) sin cambio funcional observable (seed/tests; regresión por default **No**).
- [x] **CA-43-02** Modo remoto activo: demo lab + política remota — UI usable al buscar artículo; sin freeze al abrir combo vacío (PQ 22/12/2026).
- [x] **CA-43-03** Búsqueda remota respeta umbral 4 caracteres y confirmación por tecla; sin ráfaga de requests por tecla (Vitest + PQ).
- [x] **CA-43-04** Test automático mínimo (Vitest política / integración API `q`) documentado en TR (E/F1).

### Derivación SDD

| Ítem | Próximo paso | Artefacto |
|------|----------------|-----------|
| **CC43-01** | **Finalizado** (F/I 22/12/2026) | [SPEC](../05-open-spec/101-PedidosWeb/SPEC-101-10-update-cc-pq-43-2026-12-22-carga-articulos-catalogo-remoto.md) · [HU](../03-historias-usuario/101-PedidosWeb/HU-101-076-carga-articulos-busqueda-remota-cc43.md) · [TR](../04-tareas/101-PedidosWeb/TR-SPEC-101-10-cc43-carga-articulos-busqueda-remota.md) · [F1](../04-tareas/101-PedidosWeb/F1-VERIFICACION-CC-PQ-43-carga-articulos-busqueda-remota.md) · [F](../04-tareas/101-PedidosWeb/F-CC-PQ-43-cierre-formal.md) |

### Notas

- Relacionado con **CC42-03** (freeze Artículos **mobile**): misma familia técnica; oleadas SDD **independientes** — SPEC **A** deja el parámetro en API para TR mobile futura; implementación native **fuera** de CC43.
- Evidencia agente 22/12/2026: `articulos` 8 479 ítems ~1,8 MB; ~8 479 opciones en listbox al abrir sin filtrar.

---

## Control de Calidad #42 — Capacitor UX (tenant login, menú, Artículos carga mobile)

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 21/12/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | **Pendiente** |
| **Tipo** | Mobile Capacitor · **GEN-22** (persistencia dispositivo) · **GEN-04** (login tenant) · **GEN-07** (menú) · dominio **SPEC-101-17** (carga pedidos v3) |
| **Proyecto de ejecución** | **PedidosWeb** (`PaqSuite-IA-PedidosWeb`) |
| **Origen** | Pruebas manuales APK / emulador Android tras CC #41 (diciembre 2026) |
| **Antecedente** | [SPEC-101-17](../05-open-spec/101-PedidosWeb/SPEC-101-17-mobile-capacitor-pedidosweb.md); [CC #41](#control-de-calidad-41); patrón tenant [`04-patron-login-tenant-mobile-mono.md`](../_base/01-mobile/04-patron-login-tenant-mobile-mono.md) §6 (último tenant); menú host [`menuPresentationStorage.ts`](../../frontend/src/features/menu/utils/menuPresentationStorage.ts) |
| **Comando G (futuro)** | `Corrige los errores del 21/12/2026 de PQ` |
| **Jira** | *(pendiente Parte G — A0 embebido; no registrar al crear el hito)* |

### Alcance solicitado (sin implementación en este registro)

Tres hallazgos **independientes**. Cada uno se tratará en **oleada SDD propia**, en orden **CC42-01 → CC42-02 → CC42-03**, sin saltear **A0, A, A1, B, B1, C y C1** por ítem. Este bloque solo documenta síntomas y criterios preliminares; **no** autoriza código ni cierra SPEC/HU/TR.

### Ítems registrados (hallazgo PQ)

| ID | Síntoma observado | Expectativa de producto (PQ) |
|----|-------------------|------------------------------|
| **CC42-01** | En login native, el campo **empresa / tenant** no llega con el **último tenant utilizado** en el dispositivo (o no coincide con la sesión anterior). | Tras el primer uso, al abrir de nuevo la app o volver al login, el campo `loginTenant` debe mostrar el **último tenant con login exitoso**. **Primera instalación** (sin historial): valor por defecto **`demo`** (o el documentado en runbook smoke) está **OK**. |
| **CC42-02** | El **menú** (drawer ☰ en Capacitor) no recupera cómo se dejó la última vez: visibilidad del panel, modo **ramas completas** vs **solo opciones operativas**, y árbol **expandido** vs **contraído**. | Persistir en dispositivo (Preferences / almacenamiento acordado en TR) las preferencias equivalentes a web: `sidebarVisible` / drawer abierto-cerrado al reabrir donde aplique, `menuDisplayMode` (`allBranches` \| `operationalOnly`), `menuTreeExpanded`. Debe sobrevivir cierre de app y re-login del **mismo usuario** (`userId`). |
| **CC42-03** | En **Carga de pedidos** mobile, al entrar a la solapa/paso **«Artículos»**, la UI **se congela por completo**: no permite elegir artículos, volver atrás, abrir menú ni ninguna otra acción (pantalla inutilizable hasta forzar cierre de la app). | El paso Artículos debe permanecer **interactivo** (listado/select, navegación wizard, menú, back). Si hay precarga de stock (`articulosStockPrecargaPendiente`), debe mostrarse feedback y **no** bloquear el hilo/UI de forma indefinida. |

### Evidencia (referencia)

- Repro manual PQ 21/12/2026 en Capacitor (emulador y/o dispositivo): login sin tenant precargado esperado; menú sin restaurar modo/expansión; freeze al activar paso Artículos en `PedidosCargaMobilePage` (`data-testid="carga-mobile-step-articulos"`).
- Código de referencia (sin diagnóstico cerrado): `LoginPage` + `getLastTenantForLogin` (`mobileRuntime.ts`); `readMenuPresentationState` / `writeMenuPresentationState`; wizard mobile en `frontend/src/features/pedidos/pages/PedidosCargaMobilePage.tsx`.

### Criterios de aceptación preliminares

**CC42-01 — Tenant login**

- [ ] **CA-42-01-01** Instalación limpia (sin Preferences): campo tenant = `demo` (o default documentado en TR).
- [ ] **CA-42-01-02** Tras login exitoso con tenant `T` y logout o cierre de app: siguiente pantalla login muestra `T` en `loginTenant`.
- [ ] **CA-42-01-03** Normalización coherente con `normalizeTenant` (minúsculas, trim).

**CC42-02 — Menú**

- [ ] **CA-42-02-01** Usuario cambia modo ramas ↔ operativas en menú avatar/toolbar: al reiniciar app, mismo modo.
- [ ] **CA-42-02-02** Expandir/contraer árbol: estado restaurado al reabrir menú tras reinicio (mismo `userId`).
- [ ] **CA-42-02-03** En native, drawer no deja la app en estado inconsistente (riel tapando contenido); preferencias no pierden datos por usar solo `localStorage` volátil en WebView si TR define Preferences.

**CC42-03 — Artículos carga mobile (bloqueante)**

- [ ] **CA-42-03-01** Repro del freeze eliminado: transición al paso Artículos con catálogo típico (cliente elegido) — UI responde en &lt; 3 s o muestra carga cancelable.
- [ ] **CA-42-03-02** Se puede volver al paso anterior, abrir menú y salir del proceso sin matar la app.
- [ ] **CA-42-03-03** Test automático mínimo (unit o E2E mobile/web native flag) que cubra montaje del paso Artículos sin deadlock evidente.

### Derivación SDD (plan acordado — **sin volcado aún**)

| Ítem | Orden | Próximo paso SDD | Artefactos `updates/` |
|------|-------|------------------|------------------------|
| **CC42-01** | 1.º | **Oleada O1 cerrada** 21/12/2026 — [F](../04-tareas/101-PedidosWeb/F-CC-PQ-42-01-cierre-formal.md) · Parte I opcional | [SPEC](../05-open-spec/101-PedidosWeb/SPEC-101-17-update-cc-pq-42-01-2026-12-21-mobile-login-last-tenant.md) · [F1](../04-tareas/101-PedidosWeb/F1-VERIFICACION-CC-PQ-42-01-mobile-login-last-tenant.md) · [96](https://paqsystems.atlassian.net/browse/PIAPEDWEB-96)/[97](https://paqsystems.atlassian.net/browse/PIAPEDWEB-97)/[98](https://paqsystems.atlassian.net/browse/PIAPEDWEB-98) |
| **CC42-02** | 2.º | **A0→D1** ✓ — **D** en curso | [SPEC](../05-open-spec/101-PedidosWeb/SPEC-101-17-update-cc-pq-42-02-2026-12-21-mobile-menu-presentation-persist.md) · [D1](../04-tareas/updates/101-PedidosWeb/D1-PLAN-CC-PQ-42-02.md) · [TR](../04-tareas/101-PedidosWeb/TR-SPEC-101-17-cc42-mobile-menu-presentation-persist.md) · [99](https://paqsystems.atlassian.net/browse/PIAPEDWEB-99)/[102](https://paqsystems.atlassian.net/browse/PIAPEDWEB-102) |
| **CC42-03** | 3.º | Idem, tras cierre C1 del ítem anterior | *(oleada 3 — prioridad severidad por freeze)* |

**Parte G** (`Corrige los errores del 21/12/2026 de PQ`): volcado inicial SPEC-update / HU / TR cuando PQ lo disponga; puede ser **un update por ítem** o updates separados — decidir en **A** de cada oleada. **Prohibido** implementar (**D**) antes de **C1** de la TR correspondiente.

### Notas de producto

- **CC42-03** es **severidad alta** (app inutilizable); en planificación se puede paralelizar documentación, pero el acuerdo PQ es **orden de ciclo SDD** 01 → 02 → 03 salvo replanteo explícito en chat.
- No extender alcance v1–v3 mobile (kardex, policy) salvo lo estrictamente necesario para estos tres ítems.
- Si algún ítem exige contrato GEN-22 ampliado en Framework, abrir ítem satélite Framework; el host solo cablea adopción documentada en TR.

---

## Control de Calidad #41 — Capacitor APK producción Forge (URL, licencia DX, menú)

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 20/12/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | **Pendiente** |
| **Tipo** | Mobile Capacitor · **GEN-22** (platform config) · **GEN-07** (menú) · **GEN-02** (licencia DX en build) |
| **Proyecto de ejecución** | **PedidosWeb** (`PaqSuite-IA-PedidosWeb`) |
| **Origen** | Distribución manual APK contra backend **`https://pedidosweb-paqsystems.on-forge.com/api/v1`**; smoke en emulador y dispositivo físico (diciembre 2026) |
| **Antecedente** | [SPEC-101-17](../05-open-spec/101-PedidosWeb/SPEC-101-17-mobile-capacitor-pedidosweb.md) (v1–v3 **Finalizado**); [CC #28](#control-de-calidad-28) (shell/menú SDK); runbook [`05-runbook-primera-prueba-android-emulador.md`](../_base/01-mobile/05-runbook-primera-prueba-android-emulador.md) |
| **SoT** | Contrato GEN-22 (`paqMobile.apiBaseUrlOverride`, `bootstrapApiBaseUrl`, `hydrateApiBaseUrlCache` en `@paqsuite/react-core`); menú `MenuSidebar` GEN-07; licencia DX vía `VITE_DEVEXPRESS_LICENSE_KEY` + `init-devextreme-license.ts` |
| **Comando G** | `Corrige los errores del 20/12/2026 de PQ` |
| **Jira** | [PIAPEDWEB-93](https://paqsystems.atlassian.net/browse/PIAPEDWEB-93) (Epic SPEC-update · Parte A 20/12/2026) |

### Alcance solicitado

Corregir de forma **trazable y verificable** el APK de producción/lab apuntando a Forge, sin iteraciones ad hoc: URL efectiva única, licencia DevExtreme válida en WebView, y menú lateral operativo en native conforme a `pedidosWebMobilePolicy` v3.

### Ítems registrados (hallazgo PQ)

| ID | Síntoma observado | Hipótesis técnica (análisis) |
|----|-------------------|------------------------------|
| **CC41-01** | La app sigue llamando a **`backankas.on-forge.com`** aunque el build debería embeber Forge | Dos vías de URL: host (`pedidosweb.mobile.*`) vs SDK (`paqMobile.apiBaseUrlOverride`); `MenuSidebar` usa **SDK** `apiRequest`. Override de lab persistido en Preferences del dispositivo. |
| **CC41-02** | Banner naranja **evaluación** DevExtreme (W0021) con clave en `frontend/.env.mobile` | Web OK en dominio desplegado; en Capacitor el origen WebView suele ser **`https://localhost`**, distinto del dominio licenciado. Orden de carga de `config({ licenseKey })` vs imports DX. |
| **CC41-03** | Drawer menú **sin ítems** (panel azul vacío) | Menú depende de `GET` menú vía SDK → URL incorrecta (CC41-01) o fallo silencioso; además layout native drawer (ancho/`max-content`) puede ocultar TreeView sin datos. |

### Evidencia (referencia)

- Capturas PQ 20/12/2026: configuración API con `backankas`; shell con banner DX; menú lateral vacío sobre consulta stock.
- Build esperado: `npm run build:mobile` + `npx cap sync android` + `assembleDebug`, variables en [`frontend/.env.mobile`](../frontend/.env.mobile.example) (`VITE_MOBILE_API_BASE_URL`, `VITE_DEVEXPRESS_LICENSE_KEY`).
- Documentación operativa: [`MANUAL-DEL-PROGRAMADOR.md`](../../MANUAL-DEL-PROGRAMADOR.md) §1.12–§1.14 (distinguir URL embebida vs override engranaje).

### Criterios de aceptación preliminares

- [ ] **CA-41-01** Sin override en Preferences: todas las llamadas SDK/host usan `https://pedidosweb-paqsystems.on-forge.com/api/v1` (health, login, menú).
- [ ] **CA-41-02** Actualización sobre instalación con `backankas`: migración o purga automática de override obsoleto; no requiere «borrar datos» manual salvo casos documentados.
- [ ] **CA-41-03** Post-login en native: **sin** banner naranja DevExtreme (licencia verificada).
- [ ] **CA-41-04** Menú ☰: árbol con procesos permitidos en mobile v3 (consultas kardex, carga, etc.); navegación in-app.
- [ ] **CA-41-05** Engranaje (`MobileConfigPopup`): lee/escribe la **misma** clave de override que GEN-22; «Restaurar URL de producción» vuelve a la URL embebida en el APK.

### Derivación SDD (volcado CC — sin implementación cerrada)

| Artefacto | Ruta |
|-----------|------|
| **SPEC-update** | [SPEC-101-17-update-cc-pq-41-2026-12-20-apk-produccion-forge.md](../05-open-spec/101-PedidosWeb/SPEC-101-17-update-cc-pq-41-2026-12-20-apk-produccion-forge.md) |
| **HU** | [HU-101-073-mobile-apk-produccion-cc41.md](../03-historias-usuario/101-PedidosWeb/HU-101-073-mobile-apk-produccion-cc41.md) |
| **TR** | [TR-SPEC-101-17-cc41-mobile-apk-produccion.md](../04-tareas/101-PedidosWeb/TR-SPEC-101-17-cc41-mobile-apk-produccion.md) |
| **D1 (plan)** | [D1-PLAN-CC-PQ-41.md](../04-tareas/updates/101-PedidosWeb/D1-PLAN-CC-PQ-41.md) |

**Ciclo pendiente:** **A**–**D1** **cerrados** 20/12/2026 → **D** → **E** → **F1** → **F** → smoke/APK ([D1-PLAN-CC-PQ-41](../04-tareas/updates/101-PedidosWeb/D1-PLAN-CC-PQ-41.md)). Parte **G** al ejecutar el comando G citado arriba.

### Notas de producto

- No reabrir alcance v1–v3 mobile (kardex, policy); este CC es **hardening** del APK Forge + cableado GEN-22/07/02.
- Framework: si el contrato GEN-22 en host debe ser único, documentar en TR adopción explícita (`writeApiBaseUrlOverride` del SDK) y prohibir claves Preferences paralelas en hosts nuevos.

---

## Control de Calidad #40 — ConsultaGridPage → ProcessDataGrid (GEN-11)

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 15/12/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | **Pendiente** |
| **Tipo** | Adopción SDK — **GEN-11** / **GEN-03** (residual CC #30) |
| **Proyecto de ejecución** | **PedidosWeb** (`PaqSuite-IA-PedidosWeb`) — cableado host; el SDK ya expone `ProcessDataGrid`, `useGridLayouts` y `useProcessGridSdkProps` en Framework |
| **Origen** | Tras CC PQ #22 (pantalla en blanco al guardar plantilla): parche local en `frontend/src/features/gridLayouts/*` duplica lógica de `@paqsuite/react-core` y vuelve a desalinearse con cada pin del SDK |
| **Antecedente** | [CC #30](#control-de-calidad-30) (informes SDK), [CC #22](#control-de-calidad-22) (layouts CC #22), [TR cc30](../04-tareas/101-PedidosWeb/TR-SPEC-101-27-cc30-informes-sdk.md) § migración `ConsultaGridPage` |
| **Referencia SDK** | Framework: `packages/js/react-core/src/ui/grid/ProcessDataGrid.tsx`, `useGridLayouts.ts`, `GridLayoutsToolbarControls.tsx` |
| **Comando G (futuro)** | `Corrige el cableado SDK de ConsultaGridPage del 15/12/2026 de PQ` |

### Hallazgo

- `ConsultaGridPage` monta **`DataGridDx` host** + hook local `features/gridLayouts/hooks/useGridLayouts.tsx` (API propia + toolbar host).
- Consultas ya migradas (p. ej. **Historial de ventas**) usan **`ProcessDataGrid`** + **`useProcessGridSdkProps`** del pin `@paqsuite/react-core`.
- Hoy el fork de layouts solo lo consume `ConsultaGridPage`; el resto de consultas desktop pasan por `ConsultaInformePivotPage` / `ProcessDataGrid`. Mantener el fork obliga a repetir fixes GEN-11 (CC #22: no re-aplicar estado tras guardar, `onValueChanged` solo con gesto usuario, tokens de carrera en `reload`, etc.).

### Decisión

| Tema | Decisión |
|------|----------|
| **Dónde se implementa** | **PedidosWeb**: refactor de `ConsultaGridPage` y eliminación del módulo `features/gridLayouts` cuando no queden consumidores |
| **Dónde no** | No duplicar GEN-11 en el host salvo gap documentado en el SDK |
| **Patrón objetivo** | Mismo que `HistorialVentasPage`: `ProcessDataGrid`, layouts/export/refresh GEN, `ProcessPageHead` / cabecera §4.3 cuando aplique |
| **Si falta API en SDK** | Abrir ítem satélite en [Framework `00-ControlCalidad-PQ`](https://github.com/paqsystems/PaqSuite-IA-FRAMEWORK/blob/develop/docs/00-ControlCalidad/00-ControlCalidad-PQ.md) (p. ej. `rowActions`, slot emisión, meta fecha proceso) — **no** extender el fork host |

### Alcance solicitado

1. Reimplementar `ConsultaGridPage` como thin wrapper sobre **`ProcessDataGrid`** + **`useProcessGridSdkProps`** (auth, `proceso`, `gridId`, i18n grilla).
2. Conservar contrato de dominio: `loadData`, columnas hijas, `rowActions`, `ConsultaFechaProcesoMeta`, `ConsultaEmitReportToolbarItem`, `data-testid` públicos estables (o mapeo documentado en TR).
3. Retirar `frontend/src/features/gridLayouts/**` y tests/docs que apunten al hook host.
4. Pin `@paqsuite/react-core` ≥ versión que incluya cierre CC #22 en `save`/`saveAs` del SDK (coordinar con publish Framework).
5. Páginas que hoy podrían adoptar `ConsultaGridPage` en el futuro deben usar la versión SDK desde el inicio.

### Criterios de aceptación preliminares

- [ ] **CA-40-01** `ConsultaGridPage` no importa `features/gridLayouts` ni `shared/ui/grids/DataGridDx` para el caso consulta plana desktop.
- [ ] **CA-40-02** Plantillas GEN-11: guardar / guardar como / eliminar / seleccionar sin pantalla en blanco ni doble `applyState` (paridad con SDK CC #22).
- [ ] **CA-40-03** Export Excel y refresh usan controles SDK (`gridExport`, `gridRefresh`) con `data-testid` alineados a E2E ([CC #39](#control-de-calidad-39) grupo A).
- [ ] **CA-40-04** Sin strings `gridLayout.*` duplicados si el SDK ya provee claves `layouts.*` / overrides `grid.dx.*` (regla i18n grilla).
- [ ] **CA-40-05** Vitest y/o Playwright actualizados; `grid-layouts.spec.ts` apunta a toolbar SDK (`gridLayoutsToolbar` / `gridLayouts.select`).
- [ ] **CA-40-06** Directorio `features/gridLayouts` eliminado o vacío con reexport deprecado ≤ una oleada (documentar en TR).

### Fuera de alcance

- Cambios de negocio en APIs de consulta o columnas por proceso.
- Pivot / `ConsultaInformePivotPage` (ya en SDK shell).
- Correcciones GEN-11 **dentro** de `@paqsuite/react-core` (Framework), salvo gap explícito derivado durante la migración.

### Derivación SDD (cuando se ejecute G)

1. **SPEC-update** en `docs/05-open-spec/101-PedidosWeb/` (consultas UI / adopción SDK).
2. **HU-update** + **TR-update** enlazados a CC #40; actualizar [TR-SPEC-101-27-cc30](../04-tareas/101-PedidosWeb/TR-SPEC-101-27-cc30-informes-sdk.md) § residual `ConsultaGridPage`.
3. Coordinar pin react-core con cierre Framework de CC #22 en `useGridLayouts.save` / `saveAs`.

---

## Control de Calidad #39 — Deuda E2E Playwright (post-adopción SDK)

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 06/12/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | **Pendiente** |
| **Tipo** | Calidad / mantenimiento — tests E2E (no regresión funcional productiva aislada) |
| **Origen** | Suite completa `npm run test:e2e` en rama `v1.4.0` / PR #91 con stack real: **57 OK / 28 fallos / 2 skipped** (87 tests, ~14 min). Bundle focal CC #29: **13/13 OK**. |
| **Antecedente** | [CC #28](#control-de-calidad-28)–[CC #38](#control-de-calidad-38) (cableado SDK); fixes parciales en commits `8bc46d6` / `f46a173` |
| **SoT** | Playwright `frontend/tests/e2e/`; `data-testid` GEN (`ProcessDataGrid` → `gridExport`; host `DataGridDx` → `gridExportExcel`); reglas menú i18n **42** / grillas **43** |
| **Comando G (futuro)** | `Corrige la deuda E2E Playwright del 06/12/2026 de PQ` |

### Alcance solicitado

Alinear la suite E2E con la UI vigente tras bumps de `@paqsuite/react-core` y migraciones CC #28–#38, **sin** reintroducir forks GEN ni duplicar catálogos i18n del SDK.

### Hallazgos agrupados (28 fallos — dic 2026)

| Grupo | Archivos / área | Causa probable |
|-------|------------------|----------------|
| **A — Export y layouts** | `grid-export.spec.ts`, `grid-layouts.spec.ts`, `grid-transversal.spec.ts` | `gridExport` (SDK) vs `gridExportExcel` (host); layouts/toolbar GEN-11 |
| **B — Avatar y tema** | `avatar-menu.spec.ts`, `theme.spec.ts` | GEN-08 `UserAvatarMenu`; selector apariencia; props/testid distintos |
| **C — Pivot / informes** | `pivot-export`, `pivot-historial`, `pivot-informes`, `pivot-layout-persistencia` | `pivot.toggle`, mocks consulta, export pivot SDK |
| **D — Admin seguridad** | `roles-admin`, `permisos-admin-bulk` | GEN-06 mocks, flags, envelope menú |
| **E — Locale / smoke** | `locale.spec.ts`, `smoke.spec.ts` | Persistencia idioma, shell móvil, idle CC #16 |
| **F — Dominio** | `abm-transversal`, `pedidos-carga-asistente` | Demo ABM legacy; Smart Capture mocks (CC #32 residual) |

**Fuera de alcance de este CC:** fallos de producto no reproducidos en manual smoke; gateway agente (CC #29); build CI/Vercel (épica aparte si aplica).

### Criterios de aceptación preliminares

- [ ] **CA-39-01** Documentar convención única export: `gridExport` vs `gridExportExcel` (+ helper E2E si aplica).
- [ ] **CA-39-02** Suite completa ≥ **80/87** OK en CI con `PLAYWRIGHT_SKIP_WEBSERVER=1` y job documentado; bundle focal CC #29 sigue **13/13**.
- [ ] **CA-39-03** Avatar/tema: ≥4 tests `avatar-menu` + ≥2 `theme` en verde o marcados `@deprecated` con TR explícita.
- [ ] **CA-39-04** Pivot: los 6 specs de pivot en verde o quedan excluidos de gate con motivo en TR (no silencioso).
- [ ] **CA-39-05** Sin reintroducir `menu.*` / `grid.summary.*` fork en JSON host (regla **43**).
- [ ] **CA-39-06** Evidencia en `E-CC-PQ-39-tests.md` + enlace a corrida CI.

### Derivación SDD (cuando se ejecute G)

1. **SPEC-update** oleada E2E (alcance por grupo A–F).
2. **HU-update** + **TR-update** con orden: A (export) → B (avatar) → C (pivot) → D–F.
3. **D / E / F / I**; **no** bloquea cierre funcional **CC #29** si el bundle focal y smokes manuales acordados están OK.

### Notas

- Log referencia: `e2e-full-suite-latest.txt` (raíz repo, corrida 06/12/2026).
- PR #91 documenta bundle 13/13 y deuda 57/87.

---

## Control de Calidad #38 — Importación Excel de carga de pedidos

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 01/12/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | **Finalizado** (Parte I 04/12/2026 · oleada 1) |
| **Tipo** | Adopción SDK — **GEN-14** |
| **Origen** | Separación de la importación Excel del CC #31 por incompatibilidad de contrato |
| **Antecedente** | [CC #31](#control-de-calidad-31) y [CC #14](#control-de-calidad-14) |
| **SoT** | `ExcelImportToolbar` del SDK y contrato GEN-14 |
| **Jira** | Epic [PIAPEDWEB-77](https://paqsystems.atlassian.net/browse/PIAPEDWEB-77) — A0 01/12/2026 |

### Alcance solicitado

Revisar y migrar la importación Excel de `PedidosCargaPage` e importación
masiva al `ExcelImportToolbar` del SDK, sin duplicar toolbar, modal, parser,
staging, máquina de estados ni exportación de errores.

### Hallazgo inicial

El SDK instalado usa `/api/v1/excel-import/processes`, `/batches` y `batchId`.
PedidosWeb actualmente expone `/procesos`, `/lotes` y `guidImportacion`. La
compatibilidad debe definirse antes de implementar; no se permite un fork ni
un remapeo oculto en el host.

### Criterios de aceptación preliminares

- [x] **CA-38-01** La importación utiliza `ExcelImportToolbar` SDK.
- [x] **CA-38-02** Contrato `batches` documentado (sin proxy lotes→batches); legacy coexist.
- [x] **CA-38-03** Se conservan validaciones, errores, staging y resultados.
- [x] **CA-38-04** Excel no se monta en native.

### Smoke manual

| Campo | Valor |
|-------|--------|
| **Estado** | **OK** 04/12/2026 |
| **Evidencia** | [planilla-smoke-manual-cc30-38.md](../06-operacion/planilla-smoke-manual-cc30-38.md) §9 |

### Derivación SDD

**Ciclo G→I cerrado** — [SPEC-101-16](../05-open-spec/101-PedidosWeb/SPEC-101-16-importacion-pedido-individual-excel.md) § CC #38 · [I-CC-PQ-28-30-38](../04-tareas/101-PedidosWeb/I-CC-PQ-28-30-38-cierre-formal.md).

---

## Control de Calidad #37

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 01/12/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | **Finalizado** (Parte I 04/12/2026) |
| **Tipo** | Seguridad / adopción SDK — **GEN-06** / **GEN-08** |
| **Origen** | Revisión solicitada de los procesos de seguridad de PedidosWeb contra el cableado vigente en Partes de Atención |
| **Antecedente** | [CC #28](#control-de-calidad-28) (shell y Avatar); [CC #24](#control-de-calidad-24) (convergencia host/SDK) |
| **SoT** | `EmpresasAdminPage`, `SecurityRolesPage`, `UsuariosAdminPage`, `PermisosAdminPage` y `UserAvatarMenu` del SDK; reglas host GEN-06/08 y cableado de componentes |
| **Comando G (futuro)** | `Corrige los errores de seguridad y cableado SDK del 01/12/2026 de PQ` |
| **Jira** | Epic [PIAPEDWEB-75](https://paqsystems.atlassian.net/browse/PIAPEDWEB-75) — A0 01/12/2026 |

### Alcance solicitado

#### a) Edición de Empresas

Verificar e incorporar el proceso de **Edición de Empresas** con el mismo patrón de Partes de Atención, usando `EmpresasAdminPage` del SDK y su registro i18n. En instalación MONO debe respetarse el modo de edición, sin habilitar altas o bajas que no correspondan.

#### b) Roles y permisos

Verificar que los procesos de **roles**, **atributos**, **usuarios** y **permisos** utilicen los exports GEN-06 del SDK, sus wrappers mínimos, contratos API/SP e i18n, sin forks equivalentes en PedidosWeb.

#### c) Menú Avatar

Quitar **Apariencias** del menú Avatar de PedidosWeb. La preferencia de apariencia no debe quedar duplicada en el menú del host si el contrato del producto exige retirarla; conservar únicamente las opciones de sesión y preferencias que correspondan.

### Criterios de aceptación preliminares

- [x] **CA-37-01** Ruta `/admin/empresas` + `EmpresasAdminPage` SDK + API `admin/empresas` + `registerEmpresasAdminI18nResources`.
- [x] **CA-37-02** Roles/atributos/permisos/usuarios montan exports SDK; forks host de grillas ABM reemplazados en rutas activas.
- [x] **CA-37-03** `tenancyMode="single"` en wrappers Empresas/Permisos.
- [x] **CA-37-04** Avatar `showPreferences={false}`; sin `ThemeSelectorModal` en shell.
- [x] **CA-37-05** `adminSecurityMenu` + política mobile mantienen exclusión `/admin/*`.
- [x] **CA-37-06** Smoke manual admin + menú `pq_menus` con procesos empresas/usuarios si aplica catálogo — *OK 04/12/2026 · [planilla](../06-operacion/planilla-smoke-manual-cc30-38.md) §1*.

### Implementación (2026-12-02, rama `v1.4.0`)

Ver `docs/06-operacion/adopcion-gen-06-seguridad-cc37.md`. Deploy: SP `pq_sp_admin_usuarios_*` vía `installation:update`.

### Evidencia F1 / E

- [F1 agente 2026-12-03](../04-tareas/101-PedidosWeb/F1-CC-PQ-37-verificacion-agente.md) — **Aprobado con observaciones** (smoke **CA-37-06 OK** 04/12/2026).
- [E tests 2026-12-03](../04-tareas/101-PedidosWeb/E-CC-PQ-37-tests.md) — Vitest admin **15/15**; `AdminSecurityFeatureTest` re-ejecutar con BD local.

### Derivación SDD

**F1 + E** 2026-12-03 / re-ejecución E 04/12/2026; smoke **CA-37-06 OK** 04/12/2026; [Parte I](../04-tareas/101-PedidosWeb/I-CC-PQ-36-37-cierre-formal.md) **04/12/2026**.

---

## Control de Calidad #36

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 01/12/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | **Finalizado** (Parte I 04/12/2026) — F1 doble pasada 02/12/2026; smoke **CA-36-04 OK** 04/12/2026 |
| **Tipo** | Adopción SDK — **GEN-16** / **GEN-21** |
| **Origen** | Revisión solicitada del asistente IA y de la configuración de proveedores LLM en carga de pedidos |
| **Antecedente** | [CC #14](#control-de-calidad-14) (asistente IA en carga); [CC #24](#control-de-calidad-24) (convergencia host/SDK) |
| **SoT** | `SmartCapturePanel` cuando aplique, `ChatAssistantPage` y `LlmPreferencesPanel` del SDK; reglas GEN-16/21 |
| **Comando G (futuro)** | `Corrige los errores de cableado SDK del asistente IA y LLM del 01/12/2026 de PQ` |
| **Jira** | Epic [PIAPEDWEB-74](https://paqsystems.atlassian.net/browse/PIAPEDWEB-74) — A0 01/12/2026 |

### Alcance solicitado

Verificar que el **asistente IA** y la pantalla de **preferencias de LLM** estén cableados a los exports del SDK, con token, headers de plataforma, permisos, i18n y backend/SP del contrato GEN. No duplicar el motor de chat, la configuración BYOK ni sus catálogos en PedidosWeb.

### Criterios de aceptación preliminares

- [x] **CA-36-01** Chat global SDK + `turns` — *cableado verificado F1; E2E/testids legacy pendientes; carga/CC #32 en tabla legacy*.
- [x] **CA-36-02** `LlmPreferencesPanel` página + modal — *cableado OK; UI legacy en `preferences/legacy/`; Vitest OK 04/12/2026*.
- [x] **CA-36-03** `pq_llm_credentials` + SP + controller — *artefactos OK; sin Feature tests ni OpenAPI paths en host*.
- [x] **CA-36-04** Smoke manual BYOK vía **panel SDK** (`adopcion-gen-16-21-chat-llm-cc36.md`) — *OK 04/12/2026 · [planilla](../06-operacion/planilla-smoke-manual-cc30-38.md) §8*.

### Implementación (2026-12-02, rama `v1.4.0`)

FE: rutas `/chat-assistant`, `/preferences` montan SDK. BE: rutas canónicas paralelas a legacy `chat-assistant/me/*`. Corpus chat: `EmptyChatCorpusProvider` (manual futuro).

### Evidencia F1 / D / E / F

- [F1](../04-tareas/101-PedidosWeb/F1-CC-PQ-36-verificacion-agente.md) · [Pasada 1](../04-tareas/101-PedidosWeb/F1-CC-PQ-36-verificacion-agente-PASADA1.md) · [Pasada 2](../04-tareas/101-PedidosWeb/F1-CC-PQ-36-verificacion-agente-PASADA2.md) · [Comparativa](../04-tareas/101-PedidosWeb/F1-CC-PQ-36-comparativa-pasadas.md)
- [D](../04-tareas/101-PedidosWeb/D-CC-PQ-36-chat-llm-sdk.md) · [E](../04-tareas/101-PedidosWeb/E-CC-PQ-36-tests.md) · [F](../04-tareas/101-PedidosWeb/F-CC-PQ-36-verificacion.md)

### Derivación SDD

**G/D/E/F1** cerrados; smoke **CA-36-04 OK** 04/12/2026; [Parte I](../04-tareas/101-PedidosWeb/I-CC-PQ-36-37-cierre-formal.md) **04/12/2026**. Residual: corpus chat; bump SDK `ensureActiveLlmCredentialPreference`; API legacy carga.

---

## Control de Calidad #35

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 01/12/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | **Finalizado** (Parte I 04/12/2026 — [I-SPEC-101-28-35](../04-tareas/101-PedidosWeb/I-SPEC-101-28-35-cierre-formal.md)) |
| **Tipo** | Adopción SDK — **GEN-13** |
| **Origen** | Revisión solicitada del proceso de tareas programadas de PedidosWeb |
| **Antecedente** | [CC #20](#control-de-calidad-20), [CC #22](#control-de-calidad-22) y [CC #23](#control-de-calidad-23) (GEN-13 y Backup) |
| **SoT** | `TaskScheduledLayout`, `TaskProcessesPage`, definiciones, ejecuciones y monitor del SDK; `TaskProcessRegistry` y reglas GEN-13 |
| **Comando G (futuro)** | `Corrige el cableado SDK de tareas programadas del 01/12/2026 de PQ` |
| **Jira** | Epic [PIAPEDWEB-72](https://paqsystems.atlassian.net/browse/PIAPEDWEB-72) — A0 01/12/2026 |

### Alcance solicitado

Revisar que el proceso completo de **Tareas programadas** —procesos, definiciones, ejecuciones, historial, monitor y Backup— utilice el layout y las pantallas genéricas del SDK, sin formularios, tabs, handlers ni navegación duplicados en el host.

### Criterios de aceptación preliminares

- [x] **CA-35-01** Las pestañas y el chrome de tareas usan `TaskScheduledLayout` del SDK — *aceptado: layout host mínimo documentado; export SDK pendiente pin.*
- [x] **CA-35-02** Procesos, definiciones, ejecuciones e historial usan las pantallas/exports GEN-13 — *evidencia: F1 3ª pasada + E2E.*
- [x] **CA-35-03** Backup conserva el contrato `BACKUP_DATABASE`, scheduler, estados, polling y SP — *smoke lab OK 04/12/2026 · planilla §4.*
- [x] **CA-35-04** Smoke manual: crear/consultar una definición, ejecutar, revisar historial — *OK 04/12/2026 · planilla §4*.

### Derivación SDD

**Ciclo G→I cerrado** — Parte I 04/12/2026. SoT unificado:
[SPEC-101-27](../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md),
[HU-101-070](../03-historias-usuario/101-PedidosWeb/HU-101-070-adopcion-sdk-tareas-programadas-cc35.md),
[TR-SPEC-101-32](../04-tareas/101-PedidosWeb/TR-SPEC-101-32-cc35-tareas-programadas-sdk.md).
Evidencia: [D](../04-tareas/101-PedidosWeb/D-CC-PQ-35-tareas-programadas-sdk.md),
[E](../04-tareas/101-PedidosWeb/E-CC-PQ-35-tests.md),
[F1](../04-tareas/101-PedidosWeb/F1-CC-PQ-35-verificacion-agente.md),
[F](../04-tareas/101-PedidosWeb/F-CC-PQ-35-verificacion.md).
Relacionado con [CC #20](#control-de-calidad-20), [CC #22](#control-de-calidad-22), [CC #23](#control-de-calidad-23).

---

## Control de Calidad #34

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 01/12/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | **Finalizado** (Parte I 04/12/2026) |
| **Tipo** | Adopción SDK — **GEN-15** |
| **Origen** | Revisión solicitada del diseñador de reportes de PedidosWeb |
| **Antecedente** | [CC #19](#control-de-calidad-19) (diseñador de reportes e informes) |
| **SoT** | `EmissionReportDesignerPage` y diálogo de emisión del SDK; SPEC-001-15 y GEN-15 |
| **Comando G (futuro)** | `Corrige el cableado SDK del diseñador de reportes del 01/12/2026 de PQ` |
| **Jira** | Epic [PIAPEDWEB-71](https://paqsystems.atlassian.net/browse/PIAPEDWEB-71) — A0 01/12/2026 |

### Alcance solicitado

Verificar que el **diseñador de reportes** esté montado mediante el export del SDK, con `consultaId`/proceso, catálogo de reportes, persistencia de artefactos e i18n del contrato GEN-15. No clonar el diseñador ni sus formularios en PedidosWeb.

### Criterios de aceptación preliminares

- [x] **CA-34-01** La ruta del diseñador utiliza `EmissionReportDesignerPage` o el export GEN-15 vigente.
- [x] **CA-34-02** La comunicación dirigida se deriva a GEN-30 cuando corresponda; no existe SMTP/plantilla paralela en el host.
- [x] **CA-34-03** El reporte estándar conserva el nombre `<Original>` y el proceso se identifica en el catálogo del host.
- [x] **CA-34-04** Smoke: abrir, editar, guardar y volver a seleccionar un reporte sin perder el contexto del proceso — *OK 04/12/2026 · [planilla](../06-operacion/planilla-smoke-manual-cc30-38.md) §3*.

### Derivación SDD

**Ciclo G→I cerrado** — Parte I 04/12/2026. SoT:
[SPEC-001-06](../05-open-spec/001-Generaliddes/SPEC-001-06-emision.md),
[HU-101-069](../03-historias-usuario/101-PedidosWeb/HU-101-069-adopcion-sdk-emission-designer-cc34.md),
[TR-SPEC-101-31](../04-tareas/101-PedidosWeb/TR-SPEC-101-31-cc34-emission-designer-sdk.md).
Evidencia: [D](../04-tareas/101-PedidosWeb/D-CC-PQ-34-emission-designer-sdk.md),
[E](../04-tareas/101-PedidosWeb/E-CC-PQ-34-tests.md),
[F1](../04-tareas/101-PedidosWeb/F1-CC-PQ-34-verificacion-agente.md) y
[F](../04-tareas/101-PedidosWeb/F-CC-PQ-34-verificacion.md). Smoke manual unificado con CC #30–#33.

---

## Control de Calidad #33

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 01/12/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | **Finalizado** (Parte I 04/12/2026) |
| **Tipo** | Adopción SDK — **GEN-10** |
| **Origen** | Revisión solicitada de la consulta de parámetros generales |
| **Antecedente** | [CC #3](#control-de-calidad-3) (consulta de parámetros) y [CC #24](#control-de-calidad-24) |
| **SoT** | `ParametrosGeneralesPage` del SDK, GEN-10 y contrato de parámetros por SP |
| **Comando G (futuro)** | `Corrige el cableado SDK de consulta de parámetros del 01/12/2026 de PQ` |
| **Jira** | Epic [PIAPEDWEB-76](https://paqsystems.atlassian.net/browse/PIAPEDWEB-76) — A0 01/12/2026 · SPEC [101-27 / slice C3](../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) |

### Alcance solicitado

Verificar que la **consulta de parámetros** utilice `ParametrosGeneralesPage` del SDK, su i18n, permisos, layout y contrato backend/SP, sin una pantalla equivalente reimplementada en PedidosWeb.

### Criterios de aceptación preliminares

- [x] **CA-33-01** La ruta de parámetros monta el export GEN-10 del SDK.
- [x] **CA-33-02** La consulta usa el contrato de parámetros por SP y no Eloquent/Query Builder de negocio en la API.
- [x] **CA-33-03** Los títulos, columnas, estados y errores están traducidos mediante el namespace acordado.
- [x] **CA-33-04** Smoke: cargar la consulta, cambiar idioma y validar permisos de acceso — *OK 04/12/2026 · [planilla](../06-operacion/planilla-smoke-manual-cc30-38.md) §2*.

### Derivación SDD

**Ciclo G→I cerrado** — Parte I 04/12/2026. SoT:
[SPEC-101-27](../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md),
[HU-101-068](../03-historias-usuario/101-PedidosWeb/HU-101-068-adopcion-sdk-parametros-cc33.md),
[TR-SPEC-101-30](../04-tareas/101-PedidosWeb/TR-SPEC-101-30-cc33-parametros-sdk.md).
Evidencia: [D](../04-tareas/101-PedidosWeb/D-CC-PQ-33-parametros-sdk.md),
[E](../04-tareas/101-PedidosWeb/E-CC-PQ-33-tests.md),
[F1](../04-tareas/101-PedidosWeb/F1-CC-PQ-33-verificacion-agente.md) y
[F](../04-tareas/101-PedidosWeb/F-CC-PQ-33-verificacion.md). Smoke manual unificado con CC #30–#32.

---

## Control de Calidad #32

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 01/12/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | **Finalizado** (Parte I 04/12/2026) |
| **Tipo** | Adopción SDK — **GEN-03** / **GEN-16** |
| **Origen** | Revisión solicitada de Smart Capture dentro de carga de pedidos |
| **Antecedente** | [CC #14](#control-de-calidad-14) (asistente IA carga) |
| **SoT** | `SmartCapturePanel` del SDK, prerequisito GEN-16 y reglas de adopción Framework |
| **Comando G (futuro)** | `Corrige Smart Capture de carga de pedidos con SDK del 01/12/2026 de PQ` |
| **Jira** | Epic [PIAPEDWEB-73](https://paqsystems.atlassian.net/browse/PIAPEDWEB-73) — A0 01/12/2026 |

### Alcance solicitado

Verificar que **Smart Capture** en la carga de pedidos utilice el `SmartCapturePanel` del SDK, con sus props de proceso, token, `platform`, permisos, i18n y persistencia BYOK/SP. No mantener un panel o motor de captura paralelo en el host.

### Criterios de aceptación preliminares

- [x] **CA-32-01** La carga monta `SmartCapturePanel` del SDK y no un componente equivalente local.
- [x] **CA-32-02** La captura respeta el proceso, tenant, permisos y contrato GEN-16.
- [x] **CA-32-03** Errores y estados de captura se muestran en el contexto correcto y están traducidos.
- [x] **CA-32-04** La vista no se monta en native si el alcance mobile la excluye; no se agregan rutas excluidas.

### Derivación SDD

**Partes G/A1/B/B1/C/C1 completadas** — A0 registrado en
[PIAPEDWEB-73](https://paqsystems.atlassian.net/browse/PIAPEDWEB-73). **Ciclo G→I** — Parte I 04/12/2026. SoT:
[SPEC-101-19](../05-open-spec/101-PedidosWeb/SPEC-101-19-asistente-carga-ia-mutaciones.md),
[HU-101-067](../03-historias-usuario/101-PedidosWeb/HU-101-067-adopcion-sdk-smart-capture-cc32.md),
[TR-SPEC-101-29](../04-tareas/101-PedidosWeb/TR-SPEC-101-29-cc32-smart-capture-sdk.md).
Evidencia: [D](../04-tareas/101-PedidosWeb/D-CC-PQ-32-smart-capture-sdk.md),
[E](../04-tareas/101-PedidosWeb/E-CC-PQ-32-tests.md),
[F1](../04-tareas/101-PedidosWeb/F1-CC-PQ-32-verificacion-agente.md) y
[F](../04-tareas/101-PedidosWeb/F-CC-PQ-32-verificacion.md).
Veredicto F1: **Aprobado con observaciones**. Smoke batch **OK** 04/12/2026 ([planilla](../06-operacion/planilla-smoke-manual-cc30-38.md) §7).

### Smoke manual

| Campo | Valor |
|-------|--------|
| **Estado** | **OK** 04/12/2026 |
| **Evidencia** | [planilla-smoke-manual-cc30-38.md](../06-operacion/planilla-smoke-manual-cc30-38.md) §7 |

---

## Control de Calidad #31 — Grillas de carga

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 01/12/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | **Finalizado** (Parte I 04/12/2026) |
| **Tipo** | Adopción SDK — **GEN-11** |
| **Origen** | Revisión solicitada de grillas e importaciones de la carga de pedidos |
| **Antecedente** | [CC #4](#control-de-calidad-4), [CC #14](#control-de-calidad-14) y [CC #24](#control-de-calidad-24) |
| **SoT** | `ProcessDataGrid`, `ExcelImportToolbar` y registros i18n del SDK; reglas GEN-11/14 y mobile |
| **Comando G (futuro)** | `Corrige grillas e importaciones SDK de carga de pedidos del 01/12/2026 de PQ` |
| **Jira** | Epic [PIAPEDWEB-70](https://paqsystems.atlassian.net/browse/PIAPEDWEB-70) — A0 01/12/2026 · [F1](../04-tareas/101-PedidosWeb/F1-CC-PQ-31-verificacion-agente.md) · [F](../04-tareas/101-PedidosWeb/F-CC-PQ-31-verificacion.md) |

### Alcance solicitado

Revisar las **grillas** de carga de pedidos para confirmar el uso de `ProcessDataGrid` y contratos GEN del SDK. La importación Excel se separa en el nuevo CC #38.

### Criterios de aceptación preliminares

- [x] **CA-31-01** Las grillas de carga utilizan `ProcessDataGrid`/componentes SDK, con i18n de grilla registrado.
- [x] **CA-31-02** Se conservan validaciones, errores, acciones y borradores de las grillas.
- [x] **CA-31-03** La importación Excel queda trazada en CC #38.
- [x] **CA-31-04** Native no monta DataGrid desktop.

### Derivación SDD

**Ciclo G→I cerrado** — Parte I 04/12/2026. Importación Excel en [CC #38](#control-de-calidad-38). SoT:
[SPEC-101-10](../05-open-spec/101-PedidosWeb/SPEC-101-10-pantalla-carga.md),
[HU-101-066](../03-historias-usuario/101-PedidosWeb/HU-101-066-adopcion-sdk-carga-grillas-cc31.md),
[TR-SPEC-101-28](../04-tareas/101-PedidosWeb/TR-SPEC-101-28-cc31-carga-pedidos-sdk.md).

### Smoke manual

| Campo | Valor |
|-------|--------|
| **Estado** | **OK** 04/12/2026 |
| **Evidencia** | [planilla-smoke-manual-cc30-38.md](../06-operacion/planilla-smoke-manual-cc30-38.md) §6 |

---

## Control de Calidad #30

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 01/12/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | **Finalizado** (Parte I 04/12/2026) |
| **Tipo** | Adopción SDK — **GEN-11** / **GEN-12** / **GEN-03** / **GEN-14** |
| **Origen** | Revisión solicitada de los informes y sus superficies de presentación/exportación |
| **Antecedente** | [CC #4](#control-de-calidad-4), [CC #19](#control-de-calidad-19) y [CC #24](#control-de-calidad-24) |
| **SoT** | `ProcessDataGrid`, `ConsultaGrillaPivotShell`/`PivotGridBlock`, layouts/exportaciones e `ExcelImportToolbar` del SDK |
| **Comando G (futuro)** | `Corrige el cableado SDK de informes del 01/12/2026 de PQ` |
| **Jira** | Epic [PIAPEDWEB-69](https://paqsystems.atlassian.net/browse/PIAPEDWEB-69) — A0 01/12/2026 · [F1](../04-tareas/101-PedidosWeb/F1-CC-PQ-30-verificacion-agente.md) · [F](../04-tareas/101-PedidosWeb/F-CC-PQ-30-verificacion.md) |

### Alcance solicitado

Auditar en todos los **informes** si las **grillas**, **pivots**, **plantillas/layouts** y **salidas a Excel** utilizan los componentes y contratos del SDK. Revisar `registerGridI18nResources`, remount por locale, `consultaId`, persistencia de layouts y exportación GEN, sin forks de catálogos ni componentes Framework.

### Criterios de aceptación preliminares

- [x] **CA-30-01** Cada informe usa `ProcessDataGrid` o el componente de grilla GEN correspondiente.
- [x] **CA-30-02** Cada pivot usa `ConsultaGrillaPivotShell`/`PivotGridBlock` con `consultaId` y catálogo host.
- [x] **CA-30-03** Plantillas/layouts usan la capacidad GEN de layouts, incluyendo totalizadores y persistencia.
- [x] **CA-30-04** La salida a Excel usa la capacidad SDK correspondiente, incluyendo modo formateado cuando aplique.
- [x] **CA-30-05** Las consultas excluidas de mobile no se montan como DataGrid desktop en native.

### Derivación SDD

**Ciclo G→I cerrado** — [SPEC-101-11](../05-open-spec/101-PedidosWeb/SPEC-101-11-consultas-ui.md),
[HU-101-065](../03-historias-usuario/101-PedidosWeb/HU-101-065-adopcion-sdk-informes-cc30.md),
[TR cc30](../04-tareas/101-PedidosWeb/TR-SPEC-101-27-cc30-informes-sdk.md),
[I-CC-PQ-28-30-38](../04-tareas/101-PedidosWeb/I-CC-PQ-28-30-38-cierre-formal.md).

### Smoke manual

| Campo | Valor |
|-------|--------|
| **Estado** | **OK** 04/12/2026 |
| **Evidencia** | [planilla-smoke-manual-cc30-38.md](../06-operacion/planilla-smoke-manual-cc30-38.md) §5 |

---

## Control de Calidad #29

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 01/12/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | **Finalizado** (Parte I 06/12/2026) |
| **Tipo** | Auditoría de acceso a datos — stored procedures / gateway |
| **Origen** | Revisión transversal solicitada para compatibilidad de todos los procesos con instalaciones que acceden por agente |
| **Antecedente** | [CC #24](#control-de-calidad-24) (convergencia host/SDK y deploy) |
| **SoT** | Regla base de acceso por stored procedures; GEN-20; adaptadores SP/gateway del Framework y contratos de cada proceso |
| **Comando G (futuro)** | `Corrige los procesos con consulta directa del 01/12/2026 de PQ` |
| **Jira** | Epic [PIAPEDWEB-68](https://paqsystems.atlassian.net/browse/PIAPEDWEB-68) — A0 01/12/2026 |

### Alcance solicitado

Revisar **todos los procesos de PedidosWeb** —consultas, cargas, informes, seguridad, parámetros, importaciones, tareas, emisiones y asistente— para identificar cualquier consulta directa, Eloquent, Query Builder o SQL ad hoc sobre datos de negocio donde debe existir invocación a stored procedure o gateway.

La auditoría debe distinguir plumbing permitido (health, autenticación, tenancy, migraciones y despliegue de SP) del acceso de negocio, y registrar por proceso: endpoint, repository/service, SP o contrato gateway esperado, modo SQL local/agente y evidencia.

### Criterios de aceptación preliminares

- [x] **CA-29-01** Inventario y guard reproducible; slices A–F documentados por familia.
- [x] **CA-29-02** Familias acordadas en TR migradas a SP en modo **SQL local**; sin nuevas excepciones implícitas en slices cerrados.
- [x] **CA-29-03** Excepciones y gaps (gateway agente, integración ERP puntual) documentados en TR/F1/slice E.
- [x] **CA-29-04** Modo agente: gap **documentado**; sin SQL libre en contrato gateway de dominio hasta épica Framework (observación aceptada por PQ).
- [x] **CA-29-05** Sin operaciones destructivas de esquema durante auditoría/migración acordada.

### Derivación SDD

**Ciclo G→I cerrado** — [PIAPEDWEB-68](https://paqsystems.atlassian.net/browse/PIAPEDWEB-68). SoT:
[SPEC-101-27](../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) § CC #29,
[HU-101-064](../03-historias-usuario/101-PedidosWeb/HU-101-064-adopcion-audit-sp-gateway-cc29.md),
[TR cc29](../04-tareas/101-PedidosWeb/TR-SPEC-101-27-cc29-acceso-sp-agente.md).
Evidencia: [D1-PLAN](D1-PLAN-CC-PQ-29.md), slices D/E/F, [F1 06/12](F1-CC-PQ-29-verificacion-agente-2026-12-06.md), [F](F-CC-PQ-29-verificacion.md),
[Parte I #29](I-CC-PQ-29-cierre-formal.md) **06/12/2026**.

### Smoke manual

| Campo | Valor |
|-------|--------|
| **Estado** | **OK** 06/12/2026 (PQ) |
| **Entorno** | Local `http://localhost:3010` · tenant `demo` |
| **Evidencia** | [D-CC-PQ-29-deploy-checklist-v1.4.0](../04-tareas/101-PedidosWeb/D-CC-PQ-29-deploy-checklist-v1.4.0.md) §5 |

---

## Control de Calidad #24

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 19/11/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | **Pendiente** — hito de **épica backlog**; **no** ejecutar Parte G hasta pedido explícito |
| **Tipo** | Mejora estructural / operación — cableado host + deploy (no incidencia puntual de UI) |
| **Origen** | Análisis post-mortem productivo (nov 2026): PedidosWeb **no** está al 100 % cableado al SDK ni replica el modelo deploy de **Partes-Atención** / **TANGO** (un proyecto Forge físico, tenant → BD, actualización de BDs vía ritual **GEN-34**). Síntoma visible: gaps GEN (p. ej. combo **BACKUP_DATABASE** vacío hasta remediación manual por sitio). |
| **Referencias host (SoT comparación)** | Partes / TANGO: deploy único + `paqsuite:installation:update` + manifiesto pin + `paqsuite:seed-deploy`; ver Framework [`SPEC-001-34`](https://github.com/paqsystems/PaqSuite-IA-FRAMEWORK/blob/develop/docs/02-producto/34-instalacion-actualizacion-proyecto.md) y adopción GEN-34 en esos repos. |
| **Referencias PedidosWeb (hoy)** | [Migraciones-en-forge.md](../Migraciones-en-forge.md) · [runbook-gen-13-backup-pedidosweb.md](../06-operacion/runbook-gen-13-backup-pedidosweb.md) · [plan-adopcion-sdk-framework.md](../06-operacion/plan-adopcion-sdk-framework.md) · `backend/config/paqsuite.php` (`instalaciones`) |
| **Antecedente** | [CC #22](#control-de-calidad-22) / [CC #23](#control-de-calidad-23) (GEN-13 pin/ops); remediación manual Forge multi-sitio (Quento, Ankas, Lacapol, ExpoColor) nov 2026 |
| **Jira** | Epic [PIAPEDWEB-53](https://paqsystems.atlassian.net/browse/PIAPEDWEB-53) — A0 19/11/2026 |

### Cómo retomar (comando sugerido)

Cuando quieras abrir el circuito SDD sobre esta épica:

```text
Registrá en el backlog de Jira el CC #24 de PQ y arrancá Parte A0/A: épica PedidosWeb modelo deploy Partes/Tango (mono backend, GEN-34 en deploy, tenants diccionario).
```

Variante directa a volcado:

```text
Corrige los errores del CC #24 deploy Partes/Tango PedidosWeb de PQ
```

*(Ajustá la redacción; lo importante es citar **CC #24** y el objetivo **mono backend + GEN-34 + tenants**.)*

### Objetivo de la épica (borrador)

Alinear **PedidosWeb** al patrón operativo de hosts **bien cableados** (Partes / TANGO):

1. **Deploy:** un backend Forge (o equivalente) por **release**, no N sitios desincronizados con scripts mínimos (`migrate` solo, sin `installation:update` / `seed-deploy`).
2. **Tenancy:** resolver **cliente/proyecto → BD** vía diccionario (`EMPRESAS_CONEXION` / `instalaciones` / `X-Paq-Cliente`), no un despliegue Git distinto por tenant salvo excepción documentada.
3. **GEN-34:** post-deploy obligatorio: `migrate` + `paqsuite:installation:update` (+ manifiesto del pin) + `paqsuite:seed-deploy` donde aplique; smoke (`tasks:validate-catalog`, health, un proceso GEN tocado).
4. **SDK:** cerrar gaps de adopción GEN (reglas **19**, **44**, ritual bump **43**) — mismo código base que Partes, dominio PedidosWeb en menú/SP/procesos.

### Alcance preliminar (no exhaustivo)

| Área | Entregable esperado |
|------|---------------------|
| Forge / CI | Script deploy unificado documentado y aplicado; checklist por tenant vía GEN-34, no SSH por sitio |
| Config | `config/paqsuite.php` + diccionario: todos los clientes productivos registrados con `--cliente` / `--proyecto` |
| Ops | Runbook PedidosWeb = secuencia Partes (referencia `docs/06-operacion/` de esos hosts) |
| Producto | Evaluar consolidación de sitios Forge actuales vs mono-backend (decisión humana en SPEC) |

### Fuera de alcance (hasta nueva decisión)

- Bootstrap destructivo `paqsuite:bootstrap-pedidosweb-dev` en bases ERP compartidas.
- Migrar frontends Vercel / dominios sin TR de infra.
- Cambios de código en esta sesión (solo registro CC).

### Criterios de aceptación preliminares

- [ ] **CA-24-01** Un único runbook de deploy describe la secuencia completa (migrate + installation:update + seed-deploy + smoke).
- [ ] **CA-24-02** Cada tenant productivo aparece en instalaciones/diccionario y pasa `paqsuite:installation:status` sin remediación manual de SP/seed.
- [ ] **CA-24-03** Post-deploy automatizado (o un comando operador) deja GEN-13 catálogo OK sin tinker por sitio.
- [ ] **CA-24-04** SPEC/HU/TR de la épica referencian GEN-19 + GEN-34 + GEN-35; sin fork de ritual Partes.

### Derivación SDD

**Pendiente** — **A0** hecho 19/11/2026 ([PIAPEDWEB-53](https://paqsystems.atlassian.net/browse/PIAPEDWEB-53)). Siguiente: Parte **A** (SPEC épica host deploy / GEN-34 PedidosWeb) → HU/TR → implementación por fases (infra primero, luego convergencia código si aplica).

---

## Control de Calidad #25

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 19/11/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | **Especificado** (Parte G 30/11/2026; menú clasificado como defecto SDK Framework; pie preparado para D1) |
| **Tipo** | Incidencia operativa — **GEN-13** / proceso **Backup** (`BACKUP_DATABASE`) |
| **Origen** | Prueba manual en **Tareas programadas → Historial** (ejecución automática programada) |
| **Alcance observado** | **Todas** las instalaciones **productivas** de PedidosWeb revisadas en la sesión — fallo homogéneo al correr el backup |
| **Pendiente de verificación** | Instalación **DEMO** — confirmar si reproduce el mismo mensaje o si difiere la configuración |
| **Antecedente** | [CC #22](#control-de-calidad-22) / [CC #23](#control-de-calidad-23) (adopción GEN-13 + ops); [CC #24](#control-de-calidad-24) (gaps deploy multi-sitio) |
| **SoT** | Framework **GEN-13** — [`adopcion-gen-13-tareas-programadas-host.md`](https://github.com/paqsystems/PaqSuite-IA-FRAMEWORK/blob/develop/docs/06-operacion/adopcion-gen-13-tareas-programadas-host.md) · host [`runbook-gen-13-backup-pedidosweb.md`](../06-operacion/runbook-gen-13-backup-pedidosweb.md) |
| **Comando G (futuro)** | `Corrige los errores del 19/11/2026 de PQ` (ítem backup installation client) |

### Evidencia (síntoma)

| Campo | Valor |
|-------|--------|
| **Pantalla** | General → **Tareas programadas** → pestaña **Historial** |
| **Definición** | `1` (backup programado) |
| **Estado** | **Fallida** |
| **Motivo / mensaje** | `Backup installation client is not configured` |
| **Modo** | Automático |
| **Ejemplo de inicio** | 19/11/2026, 19:30 |

> El semáforo en historial aparece en **rojo**. El proceso no llega a generar backup de base; el rechazo es inmediato por configuración de instalación/cliente del motor de backup (SDK GEN-13).

### Causa raíz (diagnóstico 19/11/2026)

1. El SDK (`ConfigBackupInstallationProfileResolver`) exige un **código cliente** no vacío antes de `BACKUP_DATABASE`. En ejecución **Automática** el cron `pedidosweb:tasks-run-due` **no** envía `X-Paq-Cliente`; el fallback debe salir de configuración del host.
2. PedidosWeb usaba `env('PAQSUITE_CLIENTE')` en `PedidosWebGenCapabilitiesServiceProvider`. Con **`php artisan config:cache`** en Forge ([`Migraciones-en-forge.md`](../Migraciones-en-forge.md)), `env()` en runtime devuelve **vacío** aunque la variable exista en Environment → mensaje homogéneo en **todas** las productivas.
3. **Partes** ya resuelve con `config('paqsuite.clienteCodigo')` (valor embebido en config cache). PedidosWeb no tenía `clienteCodigo` en `config/paqsuite.php`.

No es defecto del motor Framework en este punto; es **gap de cableado host** respecto del patrón Partes. La convergencia completa (scheduler multi-tenant, deploy GEN-34 tipo Partes/Tango) sigue en [CC #24](#control-de-calidad-24).

### Corrección aplicada (host — 19/11/2026)

| Archivo | Cambio |
|---------|--------|
| `backend/config/paqsuite.php` | `clienteCodigo` ← `env('PAQSUITE_CLIENTE')` |
| `backend/app/Providers/PedidosWebGenCapabilitiesServiceProvider.php` | Fallback backup: `config('paqsuite.clienteCodigo')` en lugar de `env()` |
| [`runbook-gen-13-backup-pedidosweb.md`](../06-operacion/runbook-gen-13-backup-pedidosweb.md) | Troubleshooting del mensaje + `config:cache` |

**Pendiente deploy:** release con el fix → `config:cache` en cada sitio; verificar `PAQSUITE_CLIENTE` en Environment por tenant.

### Acciones residuales (ops / smoke)

a) **Cada** productiva + **DEMO** (Forge): confirmar `PAQSUITE_CLIENTE`; tras deploy, smoke backup automático o `pedidosweb:tasks-run-due` — **sin** *«Backup installation client is not configured»*.

b) Si el backup avanza y falla por otro motivo (S3 ARN, RDS, permisos), tratarlo como incidente distinto (runbook GEN-13).

c) **DEMO:** mismo smoke en host preview/prod DEMO (no solo dev local sin `config:cache`).

### Criterios de aceptación preliminares

- [ ] **CA-25-01** Ninguna instalación productiva falla el backup con *«Backup installation client is not configured»* tras deploy del fix + `config:cache`.
- [ ] **CA-25-02** Instalación **DEMO** verificada en el mismo tipo de host que prod.
- [x] **CA-25-03** Runbook actualizado (troubleshooting + `clienteCodigo`).

### Derivación SDD

**Fix puntual host** — sin Parte G obligatoria para este ítem. Cierre del control: smoke prod/DEMO OK. Convergencia total host↔SDK: **CC #24**. **Sin** Jira en el registro del hito; opcional comentario al desplegar.

---

## Control de Calidad #26

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 20/11/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | **Pendiente** |
| **Tipo** | Incidencia operativa — **GEN-13** backup + **GEN-06** (admin empresas / SP) |
| **Origen** | Tareas programadas → **Historial** — ejecución **manual** backup (definición `1`) tras recovery servidor **paq-2021** / sitios PedidosWeb |
| **Antecedente** | [CC #25](#control-de-calidad-25) (cliente instalación backup); [CC #24](#control-de-calidad-24) (GEN-34 / deploy Forge incompleto) |
| **SoT** | Framework SP `pq_sp_admin_empresas_core.sql` → `dbo.pq_sp_admin_empresa_get` · [`runbook-gen-13-backup-pedidosweb.md`](../06-operacion/runbook-gen-13-backup-pedidosweb.md) · [`Migraciones-en-forge.md`](../Migraciones-en-forge.md) |
| **Comando G (futuro)** | `Corrige los errores del 20/11/2026 de PQ` (ítem backup `pq_sp_admin_empresa_get`) |

### Evidencia (síntoma)

| Campo | Valor |
|-------|--------|
| **Estado** | **Fallida** |
| **Modo** | Manual |
| **Definición** | `1` |
| **Motivo / mensaje** | `[Microsoft][ODBC Driver 18 for SQL Server][SQL Server]Could not find stored procedure 'dbo.pq_sp_admin_empresa_get'. (Connection: sqlsrv, SQL: EXEC dbo.pq_sp_admin_empresa_get @id = 1)` |

### Causa raíz (diagnóstico)

1. El proceso **`BACKUP_DATABASE`** (SDK) resuelve la **base a respaldar** vía `EmpresaAdminBackupCompanyTargetResolver` → `StoredProcedureEmpresaAdminRepository` → **`EXEC dbo.pq_sp_admin_empresa_get @id = ?`** (familia GEN-06 admin empresas).
2. En la BD operativa del tenant el SP **no está desplegado** (u opera contra un nombre distinto). PedidosWeb hoy depende del manifiesto **GEN-34** (`paqsuite:installation:update`) para CREATE/ALTER de SP del SDK; el deploy Forge documentado corre `migrate` + `paqsuite:deploy-sdk-sql` + `seed-deploy`, **sin** `installation:update` completo ([CC #24](#control-de-calidad-24)).
3. El wrapper host `PedidosWebMonoBackupCompanyTargetResolver` solo hace fallback a `DB_DATABASE` ante **`InvalidArgumentException`**, no ante error SQL de SP ausente — el fallo se expone tal cual en historial.

No es un defecto del motor de backup en sí: es **gap de instalación SQL** (SP Framework) + **resiliencia host** opcional hasta convergencia deploy.

### Acciones solicitadas

#### Ops / GEN-34 — desplegar SP admin empresas

a) En cada sitio afectado (Ankas, DEMO, etc.), conectividad estable a RDS:

```bash
cd backend
php artisan paqsuite:installation:update --cliente={tenant} --proyecto=pedidosweb --non-interactive
```

b) Verificar en SQL Server:

```sql
SELECT OBJECT_ID(N'dbo.pq_sp_admin_empresa_get', N'P');
```

c) Si `installation:update` no puede correr en Forge aún: aplicar script Framework `pq_sp_admin_empresas_core.sql` del pin de `paqsuite/laravel-core` (CREATE OR ALTER idempotente, **sin** DROP de datos).

d) Incorporar `installation:update` (o step equivalente del manifiesto) al **Deploy Script** Forge cuando el servidor **paq-2021** esté operativo — alineado a épica [CC #24](#control-de-calidad-24).

#### Host (opcional, si el SP tarda en propagarse)

e) Evaluar ampliar `PedidosWebMonoBackupCompanyTargetResolver::resolve()` para usar fallback MONO unified (`DB_DATABASE`) también cuando el inner falle por **SP inexistente** (captura controlada), sin sustituir el despliegue del SP.

### Criterios de aceptación preliminares

- [ ] **CA-26-01** `pq_sp_admin_empresa_get` existe en la BD operativa de cada tenant productivo usado en backup.
- [ ] **CA-26-02** Ejecución manual (y automática) de definición backup → **no** FALLIDA por SP ausente; avance a RDS/S3 o error operativo siguiente si aplica.
- [ ] **CA-26-03** Runbook Forge / CC #24 documentan el paso que faltaba para SP GEN-06 en backup.

### Derivación SDD

**Pendiente** — hito registrado sin Jira. Parte G opcional si se codifica fallback host; si solo ops/GEN-34, cierre por smoke + CA. Relación épica deploy: **CC #24**.

---

## Control de Calidad #28

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 30/11/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | **Finalizado** (Parte I 04/12/2026; menú Framework residual documentado) |
| **Tipo** | Optimización UI / incidencia de cableado del shell con SDK — **GEN-02** / **GEN-07** / **GEN-08** / **GEN-19** |
| **Origen** | Smoke visual manual de PedidosWeb, comparado con la presentación esperada en Partes |
| **Antecedente** | [CC #21](#control-de-calidad-21) y [CC #22](#control-de-calidad-22) ya están **Finalizados**; este control es nuevo y no reabre esos cierres |
| **SoT** | Reglas host GEN-02/07/08/19 · `MenuSidebar` · `LanguageSelector` · `UserAvatarMenu` · `ShellLayout` del SDK |
| **Comando G (futuro)** | `Corrige los errores de optimización UI del 30/11/2026 de PQ` |
| **Jira** | Épica [PIAPEDWEB-67](https://paqsystems.atlassian.net/browse/PIAPEDWEB-67) · A0 embebido 30/11/2026 |

### Evidencia

#### 1. El árbol lateral solo muestra la rama principal

El shell visualiza los nodos raíz del menú, pero no carga o no presenta correctamente las opciones hijas/procesos. El host ya entrega `MenuSidebar` con `locale`, `t`, `labels`, `transformItems` y `onItemsLoaded`; por lo tanto, el diagnóstico debe separar:

- catálogo/API `pq_menus` incompleto o sin `labelKey`/jerarquía en todos los nodos;
- transformación/filtro del host que elimina hijos;
- regresión del componente `MenuSidebar` del SDK.

**Esperado:** todas las ramas, agrupadores y procesos autorizados deben aparecer en el orden jerárquico del menú.

#### 2. El selector de idiomas no muestra banderas

El selector visible cambia el idioma, pero no presenta las banderas esperadas en comparación con Partes.

**Tratamiento inicial:** fuera de una corrección de UI de PedidosWeb si se reproduce igual en Partes con la misma versión de `@paqsuite/react-core`. Debe verificarse primero si es una limitación/regresión del Framework; si la causa es SDK, derivar el hallazgo al Framework y no agregar un fork ni un reemplazo local en el host.

#### 3. El menú Avatar muestra el nombre en lugar del icono esperado

La cabecera no coincide con el patrón visual de Partes para el acceso al menú Avatar: se observa el nombre/identificador de usuario donde debería mostrarse el disparador con icono y el menú desplegable correspondiente.

**Esperado:** `UserAvatarMenu` debe mostrar el disparador visual definido por el SDK, con tooltip/label accesible i18n y apertura del menú al hacer clic, sin reemplazarlo por un control HTML propio.

**Investigar:** contrato y versión real del export `UserAvatarMenu`, props de presentación del avatar y diferencia de comportamiento entre PedidosWeb y Partes.

#### 4. El pie duplica el tenant y no muestra la empresa correctamente

En `frontend/src/app/layout/ShellLayout.tsx`, el host entrega simultáneamente:

- `footer.empresa = getActiveTenantSync()`;
- `footer.cliente = getActiveTenantSync()`.

El resultado visible repite el tenant y no representa la empresa como en Partes.

**Esperado:** el pie debe mostrar una sola identificación de empresa/instalación, junto con sesión y versión, sin duplicar el código de tenant. La fuente correcta debe definirse según el contrato del SDK y el modelo MONO de PedidosWeb.

### Evidencia adicional de Preview (30/11/2026)

- Login exitoso en `https://pedidosweb-dev.paqsystems.com/?cliente=DEV`.
- El DOM contiene los hijos del menú (`Carga de Pedidos`, `Importación masiva`, `Deudas`, `Cheques`, `Tareas programadas`, etc.) con `aria-level="2"`.
- Las ramas raíz reportan `aria-expanded="false"` y los hijos quedan superpuestos en el layout del `TreeView`; por ejemplo, `Informes` ocupa la misma posición que `Carga de Pedidos`. El catálogo/API sí entrega hijos: el defecto visual corresponde al `MenuSidebar`/render de Framework.
- El pie renderiza `devdevPaqsystems1.1.0`, confirmando que el host está enviando dos veces el mismo tenant.

### Criterios de aceptación preliminares

- [ ] **CA-28-01** El menú muestra raíces, agrupadores y procesos autorizados; se identifica si la causa está en catálogo, filtro host o SDK.
- [ ] **CA-28-02** Se compara `LanguageSelector` con Partes. Si la ausencia de banderas es defecto del Framework, se excluye de la implementación host y se documenta la derivación.
- [ ] **CA-28-03** `UserAvatarMenu` utiliza el patrón visual SDK esperado: disparador con icono, accesibilidad e i18n, sin fork host.
- [ ] **CA-28-04** El pie muestra empresa/instalación una sola vez y no duplica el tenant.
- [ ] **CA-28-05** Se conserva la rama mobile: sin `openInNewTab`, pivot, Excel ni admin seguridad en native.

### Fuera de alcance

- Reimplementar `MenuSidebar`, `LanguageSelector` o `UserAvatarMenu` en PedidosWeb.
- Crear catálogos GEN duplicados en los JSON del host.
- Corregir en este control una falla que pertenezca al Framework; en ese caso se registra la evidencia y se deriva al repositorio SoT.
- Reabrir o modificar el alcance de CC #21 y CC #22.

### Derivación SDD

**Parte G cerrada** — A0 embebido registrado en [PIAPEDWEB-67](https://paqsystems.atlassian.net/browse/PIAPEDWEB-67). El menú queda derivado al Framework por evidencia de hijos presentes y render superpuesto; avatar e idiomas no se implementan en PedidosWeb. El pie queda especificado para D1 con corrección del wrapper host alineada al contrato común del SDK.

---

## Control de Calidad #27

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 29/11/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | **Pendiente** |
| **Tipo** | Incidencia de cableado de autenticación — **GEN-04** / **GEN-19** / UX Auth |
| **Origen** | Smoke manual en `https://pedidosweb-dev.paqsystems.com` desde `dev.pedidosweb.paqsystems.com/?cliente=DEV`, comparado con `dev.partesatencion.paqsystems.com` |
| **Antecedente** | [CC #24](#control-de-calidad-24) (convergencia host/SDK y deploy 2026) |
| **SoT** | GEN-04 Auth del SDK (`AuthLoginLayout`, `AuthCardLayout`, `apiRequest`) · [`patron-ui-auth-devextreme.md`](../00-contexto/_mono/01-experiencia-base/patron-ui-auth-devextreme.md) · reglas host GEN-19/42 |
| **Comando G (futuro)** | `Corrige los errores del 29/11/2026 de PQ` (tenant Auth Preview + contraseña + recuperación) |

### Evidencia

1. El redirect de ISPConfig llega a `pedidosweb-dev.paqsystems.com`, pero la URL termina en `/login` sin mostrar `?cliente=DEV`.
2. El `POST /api/v1/auth/login` ya supera el preflight CORS, pero responde `401`.
3. En **Request Headers** se observó `X-Paq-Cliente: desarrollo`, no `X-Paq-Cliente: DEV`.
4. La pantalla de login no muestra el botón de visibilidad de contraseña en el deployment probado.
5. Debe verificarse el flujo completo **Olvidé la contraseña → reset**, incluyendo layout SDK, API, tenant y retorno al login.

### Diagnóstico / alcance solicitado

- El host debe resolver `DEV` desde `?cliente=DEV` y desde los alias de Preview:
  - `dev.pedidosweb.paqsystems.com`
  - `pedidosweb-dev.paqsystems.com`
- El login debe seguir el contrato GEN-04: `AuthLoginLayout` + controles DevExtreme del host + `apiRequest`/envelope SDK. El SDK no exporta un `LoginPage`; el formulario y su botón de visibilidad pertenecen al host.
- El control de contraseña debe ser un botón custom de `TextBox` DevExtreme, con `data-testid="loginPasswordToggle"`, icono visible, `hint` i18n y alternancia `password`/`text`.
- El flujo **Olvidé la contraseña** debe usar `AuthCardLayout`, `forgotPasswordRequest` y `resetPasswordRequest`, mantener el tenant activo en ambos POST, mostrar errores dentro de la card y retornar al login conservando el contexto del tenant.

### Criterios de aceptación preliminares

- [ ] **CA-27-01** Abrir `dev.pedidosweb.paqsystems.com/?cliente=DEV` y ejecutar login produce `X-Paq-Cliente: DEV` en `POST /api/v1/auth/login`.
- [ ] **CA-27-02** Abrir directamente `pedidosweb-dev.paqsystems.com` resuelve el mismo tenant `DEV` en Preview, sin caer en `desarrollo`/`demo`.
- [ ] **CA-27-03** Login usa `AuthLoginLayout` del SDK y el `TextBox` password DevExtreme muestra `loginPasswordToggle`; el botón alterna visibilidad y conserva i18n/data-testid.
- [ ] **CA-27-04** `Olvidé la contraseña` y `reset-password` usan los layouts SDK, envían `X-Paq-Cliente: DEV`, muestran errores en contexto y vuelven al login sin perder el tenant.
- [ ] **CA-27-05** Smoke E2E Preview: tenant → login inválido controlado → forgot → reset con token/mocked API → retorno al login; sin modificar tenants legacy.

### Derivación SDD

**Pendiente** — registrar como hito de Control de Calidad, sin Jira en este momento. Próximo circuito: Parte **G** para convertir el hallazgo en HU/TR/update si corresponde, luego implementación (**D**), tests (**E**) y verificación (**F**).

---

## Control de Calidad #23

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 15/11/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | **Pendiente** |
| **Origen** | Auditoría agente (15/11/2026) — cableado GEN-13 / backups vs SDK; comparación con host Partes (referencia RDS) |
| **Antecedente** | [CC #22](#control-de-calidad-22) cerró adopción pin + smoke CC FW #17–#20; este control cubre **gaps residuales de backend/ops** detectados en auditoría |
| **SoT** | Framework [`adopcion-gen-13-tareas-programadas-host.md`](https://github.com/paqsystems/PaqSuite-IA-FRAMEWORK/blob/develop/docs/06-operacion/adopcion-gen-13-tareas-programadas-host.md) · [`runbook-gen-13-backup-pedidosweb.md`](../06-operacion/runbook-gen-13-backup-pedidosweb.md) |
| **Pin en repo (auditoría 15/11)** | `laravel-core` **1.3.18-beta.39** · `@paqsuite/react-core` **2.4.30-beta.21** (verificar alinear doc CC #22 si ya bump posterior) |
| **Comando G (futuro)** | `Corrige los errores del CC #23 GEN-13 scheduler/agenda PedidosWeb de PQ` |

### Contexto

PedidosWeb monta GEN-13 con **buen patrón FE** (`ProcessPageLayout`, `registerTareasProgramadasI18nResources`, `pedidosweb:tasks-run-due` + poller). Faltan capas que **Partes** ya tiene para sqlsrv/RDS en producción y riesgos de **agenda** / **ejecuciones huérfanas** si aparecen síntomas CC PQ #10.

### Mejoras solicitadas / seguimiento

#### GEN-13 · Capa `SchedulingTaskDefinitionRepository` (agenda `nextRunAt`)

a) Evaluar wrapper host (patrón Partes) sobre `StoredProcedureTaskDefinitionRepository` que complete **`nextRunAt`** al crear/editar definición y delegue **`claimNextRunAt`** al bump del SDK.

b) Documentar en TR si el SP + UI ya cubren agenda sin wrapper; si no, implementar wrapper + test unitario análogo a `SchedulingTaskDefinitionRepositoryTest` (Partes).

c) Comando opcional de backfill `next_run_at` NULL (solo si hay definiciones legacy en Forge).

#### GEN-13 · Recuperación `EN_EJECUCION` huérfanas (overlap / backup zombie)

a) Portar o reutilizar patrón **`StaleTaskExecutionRecovery`** (Partes): invocar **antes** de `runDue` en `PedidosWebTasksRunDueCommand`, después del poller RDS.

b) Cablear `TaskExecutionStaleRecovery` del SDK al adaptador host si aplica (mail hooks vía `TaskExecutionServiceFactory` — ya conforme).

c) Runbook: cuándo usar recover normal vs `--full` (backup RDS >2 h).

#### GEN-13 · Operación Forge / defer polling RDS

a) Verificar en **cada** Environment Forge/Preview/Prod: `PAQSUITE_TASKS_BACKUP_DEFER_MANUAL_POLLING=true` cuando `PAQSUITE_TASKS_BACKUP_BACKEND=rds` (default en `config/paqsuite.php` es `false` — riesgo de falso FALLIDA / timeout nginx).

b) Checklist deploy: `schedule:run` cada minuto → `pedidosweb:tasks-run-due` (no solo `tasks:run-due` genérico).

c) Smoke post-deploy: backup manual → `EN_EJECUCION` → cierre **EXITOSA** tras 1–3 ticks de cron.

#### GEN-13 · Pin y documentación

a) Si locks del repo superan lo declarado en CC #22 (**beta.39** / **beta.21**), actualizar F1, runbook e [integracion-framework-sdk.md](../01-arquitectura/integracion-framework-sdk.md).

b) Alinear `RdsDeferredBackupExecutionPoller` con flags explícitos desde `config('paqsuite.tasks.backup.*')` (opcional; el SDK resuelve por config — documentar convención).

### Fuera de alcance

- Reimplementar `Task*Page`, `BackupDatabaseProcess` o poller en `App\`.
- Scheduler multi-instalación (Partes PAQ+DEMO): PedidosWeb MONO — no requerido salvo cambio de tenancy.
- GEN-15 (CC #19).

### Criterios de aceptación preliminares

- [ ] **CA-23-01** Definiciones nuevas muestran `nextRunAt` coherente sin backfill manual en smoke.
- [ ] **CA-23-02** Comando `pedidosweb:tasks-run-due` recupera overlaps antes de due (o documentación TR de exención con evidencia).
- [ ] **CA-23-03** Forge RDS con defer polling **true** verificado en runbook + smoke backup manual.
- [ ] **CA-23-04** Pins y doc CC #22 / runbook coherentes con `composer.json` / `package.json`.

### Derivación SDD

Pendiente **Parte G** → TR-update / HU-update GEN-13 en `docs/04-tareas/001-Generaliddes/` o `updates/001-Generaliddes/`.

---

## Control de Calidad #22

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 14/11/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | Finalizado |
| **D1** | 14/11/2026 — [D1-PLAN-CC-PQ-22.md](../04-tareas/101-PedidosWeb/D1-PLAN-CC-PQ-22.md) |
| **D** | 14/11/2026 — bump Cloudsmith **1.3.18-beta.38** / **2.4.30-beta.19**; docs pin/runbook; CLI + Vitest/PHPUnit OK |
| **E** | 15/11/2026 — [E-CC-PQ-22-tests.md](../04-tareas/101-PedidosWeb/E-CC-PQ-22-tests.md) |
| **F1 / F** | 15/11/2026 — [F1-CC-PQ-22](../04-tareas/101-PedidosWeb/F1-CC-PQ-22-verificacion-agente.md) **Aprobado con observaciones** · [F-CC-PQ-22](../04-tareas/101-PedidosWeb/F-CC-PQ-22-cierre-formal.md) |
| **I** | 15/11/2026 — [I-CC-PQ-GEN-13](../04-tareas/101-PedidosWeb/I-CC-PQ-GEN-13-cierre-formal.md); SPEC/HU/TR unificados en originales |
| **Entorno / pin actual (host)** | PedidosWeb: `paqsuite/laravel-core` **1.3.18-beta.38** · `@paqsuite/react-core` **2.4.30-beta.19** |
| **Pin objetivo (SDK Framework `VERSION`)** | `laravel-core` **≥ 1.3.18-beta.38** · `react-core` **≥ 2.4.30-beta.19** (o el último publicado en Cloudsmith de la misma oleada GEN-13) |
| **Antecedente** | [CC #20](#control-de-calidad-20) (cableado GEN-13 + `BACKUP_DATABASE`); [CC #21](#control-de-calidad-21) (evidencia → Framework CC #19). Este hito **adopta en el host** las mejoras ya (o en curso) en el SDK; **no** reimplementa pantallas/handlers. |
| **Competencia** | **PedidosWeb (host)** — bump pin Cloudsmith + ritual adopción GEN-13 + smoke. Corrección de motor/UI sigue en **Framework** (CC FW #17–#20). |
| **Jira** | Epic [PIAPEDWEB-50](https://paqsystems.atlassian.net/browse/PIAPEDWEB-50) · HU [PIAPEDWEB-51](https://paqsystems.atlassian.net/browse/PIAPEDWEB-51) · TR [PIAPEDWEB-52](https://paqsystems.atlassian.net/browse/PIAPEDWEB-52) |
| **Volcado G** | 14/11/2026 — unificado I 15/11 en [SPEC-001-09](../05-open-spec/001-Generaliddes/SPEC-001-09-tareas-programadas.md) · [HU-GEN-13](../03-historias-usuario/001-Generaliddes/HU-GEN-13-tareas-programadas.md) · [TR-GEN-13](../04-tareas/001-Generaliddes/TR-GEN-13-tareas-programadas.md) |
| **Comando G** | `Corrige los errores del CC #22 adopción GEN-13 Backup SDK Framework de PQ` |

### Hallazgos

PedidosWeb ya monta GEN-13 / `BACKUP_DATABASE` (CC #20), pero el pin del host **queda atrás** del SDK Framework más reciente. Hay que **adoptar todas las mejoras de Tareas programadas y Backups** publicadas (o listas para publish) en Framework, vía pin + cableado fino del host, **sin fork**.

**Gap de pin (14/11/2026):**

| Paquete | PedidosWeb hoy | Framework `VERSION` |
|---------|----------------|---------------------|
| `paqsuite/laravel-core` | 1.3.18-beta.34 | **1.3.18-beta.38** |
| `@paqsuite/react-core` | 2.4.30-beta.16 | **2.4.30-beta.19** |

### Errores encontrados - Mejoras solicitadas

#### GEN-13 · Bump SDK y ritual de adopción (host)

a) Subir pins Cloudsmith a la oleada GEN-13 vigente (`laravel-core` ≥ **1.3.18-beta.38**, `react-core` ≥ **2.4.30-beta.19**), regenerar locks con `CLOUDSMITH_READ_TOKEN`, actualizar [integracion-framework-sdk.md](../01-arquitectura/integracion-framework-sdk.md) y [runbook-gen-13-backup-pedidosweb.md](../06-operacion/runbook-gen-13-backup-pedidosweb.md).

b) Diff obligatorio contra ficha GEN-13 / template `create-app` (regla **43** / **44**): `TaskScheduledLayout` (Procesos → Definiciones → Ejecuciones → Historial), `registerTareasProgramadasI18nResources`, `ProcessPageLayout`, sin duplicar catálogos `tareasProgramadas.*` / `menu.*` GEN en JSON host.

c) Backend: rutas package + `TaskProcessRegistry` / `BackupDatabaseProcess`; scheduler host `pedidosweb:tasks-run-due` + `RdsDeferredBackupExecutionPoller` cuando `PAQSUITE_TASKS_BACKUP_DEFER_MANUAL_POLLING=true` (Forge/RDS). **Prohibido** copiar handler/formulario a `App\`.

d) GEN-34 / `installation:update`: aplicar SP/seed de tareas del pin nuevo si el manifiesto lo exige.

*Procesado* → unificado I 15/11 [SPEC-001-09](../05-open-spec/001-Generaliddes/SPEC-001-09-tareas-programadas.md) · [HU-GEN-13](../03-historias-usuario/001-Generaliddes/HU-GEN-13-tareas-programadas.md) · [TR-GEN-13](../04-tareas/001-Generaliddes/TR-GEN-13-tareas-programadas.md) — Parte G 14/11/2026 · **Jira:** [PIAPEDWEB-50](https://paqsystems.atlassian.net/browse/PIAPEDWEB-50) / [PIAPEDWEB-51](https://paqsystems.atlassian.net/browse/PIAPEDWEB-51) / [PIAPEDWEB-52](https://paqsystems.atlassian.net/browse/PIAPEDWEB-52)

#### GEN-13 · Incorporar mejoras Framework CC #17–#20 (sin reimplementar)

Adoptar en runtime PedidosWeb el comportamiento del SDK correspondiente a:

| Framework CC | Mejora | SoT Framework |
|--------------|--------|---------------|
| **#17** | Nombre backup: día `-sNN` y mes `-mNN` (`includeWeekdayInName` / `includeMonthInName`) | [SPEC-update CC#17](https://github.com/paqsystems/PaqSuite-IA-FRAMEWORK/blob/develop/docs/05-open-spec/updates/001-Generalidades/SPEC-001-13-update-cc-pq-17-2026-11-11-backup-nombre-dia-mes.md) · [PIAFRAME-130](https://paqsystems.atlassian.net/browse/PIAFRAME-130) |
| **#18** | Eliminación **física** de definiciones + Popup de confirmación con énfasis si hay historial | [SPEC-update CC#18](https://github.com/paqsystems/PaqSuite-IA-FRAMEWORK/blob/develop/docs/05-open-spec/updates/001-Generalidades/SPEC-001-13-update-cc-pq-18-2026-11-14-eliminacion-fisica-definiciones.md) · [PIAFRAME-142](https://paqsystems.atlassian.net/browse/PIAFRAME-142) |
| **#19** | Estado final backup **EXITOSA** (no falso FALLIDA) + rehidratación de checkboxes de nombre | [SPEC-update CC#19](https://github.com/paqsystems/PaqSuite-IA-FRAMEWORK/blob/develop/docs/05-open-spec/updates/001-Generalidades/SPEC-001-13-update-cc-pq-19-2026-11-14-backup-estado-y-checkboxes.md) · [PIAFRAME-145](https://paqsystems.atlassian.net/browse/PIAFRAME-145) · evidencia host [CC #21](#control-de-calidad-21) |
| **#20** | Bloquear **ejecución/simulación manual** si la definición (y proceso, si aplica) está **inactiva** | [SPEC-update CC#20](https://github.com/paqsystems/PaqSuite-IA-FRAMEWORK/blob/develop/docs/05-open-spec/updates/001-Generalidades/SPEC-001-13-update-cc-pq-20-2026-11-14-ejecucion-manual-inactiva.md) · [PIAFRAME-150](https://paqsystems.atlassian.net/browse/PIAFRAME-150) |

Complementos ya exigidos por el contrato GEN-13 y que el pin debe cubrir: defer polling RDS manual ([update 11/11](https://github.com/paqsystems/PaqSuite-IA-FRAMEWORK/blob/develop/docs/05-open-spec/updates/001-Generalidades/SPEC-001-13-update-defer-manual-rds-polling-2026-11-11.md)); runtime/scheduler/timezone/mail hooks (FW CC #10/#11) si el host aún no los tiene cableados al nivel del pin objetivo.

*Procesado* → unificado I 15/11 [SPEC-001-09](../05-open-spec/001-Generaliddes/SPEC-001-09-tareas-programadas.md) · [HU-GEN-13](../03-historias-usuario/001-Generaliddes/HU-GEN-13-tareas-programadas.md) · [TR-GEN-13](../04-tareas/001-Generaliddes/TR-GEN-13-tareas-programadas.md) — Parte G 14/11/2026

#### GEN-13 · Smoke PedidosWeb post-pin (criterio de cierre)

Tras bump y deploy/preview:

1. Abrir **Tareas programadas** (menú General): solapas SDK, i18n, sin fork host.
2. Definición `BACKUP_DATABASE`: tildar fecha/día/mes → guardar → reeditar → **tildes visibles**.
3. Ejecución manual con defer RDS: UI **en ejecución** → cierre **EXITOSA** si el backup OK (no FALLIDA falsa).
4. Definición **inactiva**: no permite run/simulación manual (API + UI).
5. Eliminar definición: baja física + confirmación; si hay historial, mensaje destacado.
6. Mobile: ruta sigue **excluida** (`pedidosWebMobilePolicy`).

*Procesado* → checklist unificado I 15/11 [TR-GEN-13](../04-tareas/001-Generaliddes/TR-GEN-13-tareas-programadas.md) §5 · [HU-GEN-13](../03-historias-usuario/001-Generaliddes/HU-GEN-13-tareas-programadas.md) CA-07…10 — Parte G 14/11/2026

### Relación con controles previos

| Tema | Dónde |
|------|--------|
| Primera adopción GEN-13 + Backup en PedidosWeb | Control **#20** |
| Evidencia falso FALLIDA / checkboxes (derivada a Framework) | Control **#21** → Framework CC **#19** |
| Mejoras SDK a consumir en host | Este control **#22** |
| Motor/UI GEN-13 (SDK) | Framework CC **#17–#20** |

### Fuera de alcance

- Reimplementar `Task*Page`, formulario backup o `BackupDatabaseProcess` en el host.
- GEN-15 (diseñador/emisión) — sigue en CC **#19**.
- GEN-03 Smart Capture (Framework CC #20 ítem Partes) — no aplica a este hito PedidosWeb.
- Publish Cloudsmith del Framework: si el pin objetivo aún no está en registry, el host espera publish; no bajar el pin ni usar `path`/`file:` al monorepo en git.

### Derivación SDD (Parte G 14/11/2026)

| Paso | Entregable | Estado |
|------|------------|--------|
| **G** | SPEC/HU/TR-update-02 (CC #22) | *Hecho* — [PIAPEDWEB-50](https://paqsystems.atlassian.net/browse/PIAPEDWEB-50) |
| **D** | Bump Cloudsmith + diff cableado | *Hecho* 14/11/2026 |
| **E / F1 / F** | [E-CC-PQ-22](../04-tareas/101-PedidosWeb/E-CC-PQ-22-tests.md) · [F1](../04-tareas/101-PedidosWeb/F1-CC-PQ-22-verificacion-agente.md) · [F](../04-tareas/101-PedidosWeb/F-CC-PQ-22-cierre-formal.md) | *Hecho* 15/11/2026 — **Aprobado con observaciones** |
| **I** | Unificación [SPEC-001-09](../05-open-spec/001-Generaliddes/SPEC-001-09-tareas-programadas.md) + HU/TR originales | *Hecho* 15/11/2026 — [I-CC-PQ-GEN-13](../04-tareas/101-PedidosWeb/I-CC-PQ-GEN-13-cierre-formal.md) |

**Criterio de cierre del control:** pins ≥ objetivo; smoke de la tabla #17–#20 OK en PedidosWeb; runbook/doc de pins al día; sin forks GEN-13. **Cumplido** 15/11/2026 (F1 con observaciones no bloqueantes).

---

## Control de Calidad #21

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 14/11/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | **Finalizado** (Parte I 15/11/2026 — host; SoT defectos = Framework CC #19 / PIAFRAME-145) |
| **Entorno probado** | [paq.partesatencion.paqsystems.com](https://paq.partesatencion.paqsystems.com) — Tareas programadas / `BACKUP_DATABASE` (GEN-13 SDK) |
| **Antecedente** | [Control de Calidad #20](#control-de-calidad-20) (adopción GEN-13 + Backup en PedidosWeb); parámetros de nombre en Framework CC PQ #17 (`includeDateTimeInName` / `includeWeekdayInName` / `includeMonthInName`) |
| **Jira** | Epic evidencia [PIAPEDWEB-49](https://paqsystems.atlassian.net/browse/PIAPEDWEB-49) · ejecución Framework [PIAFRAME-145](https://paqsystems.atlassian.net/browse/PIAFRAME-145) |
| **Volcado G** | Competencia **SDK** — [Framework CC #19](https://github.com/paqsystems/PaqSuite-IA-FRAMEWORK/blob/develop/docs/00-ControlCalidad/00-ControlCalidad-PQ.md) · [SPEC-update](https://github.com/paqsystems/PaqSuite-IA-FRAMEWORK/blob/develop/docs/05-open-spec/updates/001-Generalidades/SPEC-001-13-update-cc-pq-19-2026-11-14-backup-estado-y-checkboxes.md) · HU/TR en Framework. PedidosWeb: pin + smoke tras publish (sin fork). |

### Hallazgos

QA manual sobre **backup programable** (GEN-13 / proceso `BACKUP_DATABASE`) en el host **Partes Atención** en producción. El backup **sí se genera** y el estado intermedio «en ejecución» es correcto; fallan el **cierre de estado en UI/historial** y la **rehidratación de checkboxes** al reeditar la definición. Defectos transversales del SDK (no pantallas fork de PedidosWeb): al volcar (Parte G) conviene abrir/actualizar el circuito en **Framework** y propagar al pin de hosts (Partes / PedidosWeb).

### Errores encontrados - Mejoras solicitadas

#### GEN-13 · Ejecución manual de backup: éxito real, UI/historial en «falló»

En `paq.partesatencion.paqsystems.com`, tras **ejecución manual** de una definición `BACKUP_DATABASE`:

1. La UI mostró correctamente que la tarea estaba **en ejecución**.
2. El **backup se completó** (artefacto generado / proceso OK en servidor).
3. Al finalizar, la UI/historial quedó mostrando que la ejecución **falló**.

**Esperado:** si el backup terminó correctamente, el estado final debe ser **éxito** (`completed` / equivalente GEN-13), alineado con el resultado real del proceso y sin contradecir el artefacto generado.

**Investigar (Parte G / D):** polling `rds_task_status` / transición de estados del job; mapeo envelope → UI de ejecuciones; posible falso negativo tras `completed` (timeout, parseo, lock, defer manual RDS); logs de la ejecución en el entorno Partes.

*Sugerencia: HU-GEN-13-tareas-programadas / update Backup — estado final de ejecución*

#### GEN-13 · Tildes de nombre de backup se graban pero no aparecen al editar

En la definición de tarea `BACKUP_DATABASE`, al activar uno o más de los tres checkboxes que agregan sufijos al nombre del objeto de backup:

| Parámetro | Rol |
|-----------|-----|
| `includeDateTimeInName` | Fecha-hora en el nombre |
| `includeWeekdayInName` | Día de la semana (`-sNN`) |
| `includeMonthInName` | Mes (`-mNN`) |

1. Los valores **sí quedan persistidos** en la tabla / parámetros de la definición.
2. Al **volver a abrir/editar** la misma definición, los tres tildes **no aparecen tildados** (UI desincronizada del valor guardado).

**Esperado:** al editar, cada checkbox debe reflejar el valor booleano ya grabado (rehidratación del formulario de parámetros GEN-13).

**Investigar (Parte G / D):** carga GET de definición → binding de parámetros BOOL/CHECKBOX en el formulario SDK; normalización `true`/`1`/`"true"`; claves `parameterCode` vs seed; regresión respecto a Framework CC PQ #17 (nombre día/mes).

*Sugerencia: HU-GEN-13-backup-nombre-dia-mes-update / binding checkboxes definición*

### Relación con controles previos

| Tema | Dónde |
|------|--------|
| Adopción GEN-13 + `BACKUP_DATABASE` en PedidosWeb | Control **#20** |
| Parámetros de sufijo en nombre de backup | Framework Control de Calidad PQ **#17** |
| Defectos de runtime/UI observados en Partes | Este control **#21** |

### Derivación SDD (Parte G 2026-11-14)

| Paso | Entregable | Estado |
|------|------------|--------|
| **G** | Volcado en **Framework** CC #19 (SPEC + 2 HU + 2 TR) | *Hecho* — 14/11/2026 |
| **D–F host** | Pin Cloudsmith + smoke PedidosWeb vía CC **#22** | *Hecho* 15/11/2026 — [F1-CC-PQ-22](../04-tareas/101-PedidosWeb/F1-CC-PQ-22-verificacion-agente.md) |
| **I** | Cierre host (sin updates locales que unificar) | *Hecho* 15/11/2026 — [I-CC-PQ-GEN-13](../04-tareas/101-PedidosWeb/I-CC-PQ-GEN-13-cierre-formal.md) |

**SoT de corrección:** [Framework SPEC-001-13-update-cc-pq-19](https://github.com/paqsystems/PaqSuite-IA-FRAMEWORK/blob/develop/docs/05-open-spec/updates/001-Generalidades/SPEC-001-13-update-cc-pq-19-2026-11-14-backup-estado-y-checkboxes.md).

---

## Control de Calidad #20

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 11/11/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | Finalizado |
| **Jira** | [PIAPEDWEB-46](https://paqsystems.atlassian.net/browse/PIAPEDWEB-46) |
| **F1 / F / I** | 15/11/2026 — [F1-CC-PQ-22](../04-tareas/101-PedidosWeb/F1-CC-PQ-22-verificacion-agente.md) · [F-CC-PQ-22](../04-tareas/101-PedidosWeb/F-CC-PQ-22-cierre-formal.md) · [I-CC-PQ-GEN-13](../04-tareas/101-PedidosWeb/I-CC-PQ-GEN-13-cierre-formal.md) |

### Hallazgos

PedidosWeb debe **reemplazar el proceso de Tareas programadas que está cableado hoy en el host** por el **contrato GEN-13 del SDK Framework**, e **incorporar en el mismo hito** el proceso registry **`BACKUP_DATABASE`** (backups programables Windows/RDS). No abrir una pantalla host de backup ni copiar handlers del Framework.

**Antecedente:** [Control de Calidad #19](#control-de-calidad-19) (03/11/2026) abrió GEN-13 + backup **mezclado** con GEN-15 (diseñador/emisión). Quedó un **wrapper host incompleto** y el smoke de backup **pendiente**. Este control **aísla** GEN-13 + Backup; GEN-15 permanece en #19.

**Estado actual (referencia 11/11/2026):**

| Superficie | Qué hay hoy | Gap vs contrato SDK |
|------------|-------------|---------------------|
| UI | `TareasProgramadasPage` monta `TaskProcessesPage` **sin** `ProcessPageLayout`; títulos/chrome no cumplen ficha GEN-13 | Reemplazar por cableado canónico (layout + i18n SDK, sin fork) |
| Menú | `gen_tareasprogramadas` / `/general/tareas-programadas` / `grp_general` orden 64 | Conservar; alinear `labelKey` + i18n 5 locales |
| Backend | `PedidosWebGenCapabilitiesServiceProvider` registra `BACKUP_DATABASE` y repositorios SP | Completar DualPath SP / `installation:update`; no copiar handler a `App\` |
| Backup | Gateway **`InMemoryMonoRdsBackupGateway`** (smoke local sin AWS) | Adoptar proceso real SDK (Windows `INIT`/`NOINIT`; RDS `rds_task_status` + lock global); in-memory **solo** lab |
| Operación | `PAQSUITE_TASKS_ROUTES_ENABLED` + `TASKS_BACKUP_S3_ARN_PREFIX` en `.env.example` | Runbook Forge/S3 + cron `tasks:run-due`; definición `BACKUP_DATABASE` en catálogo + ejecución manual |
| Mobile | Ruta excluida en `pedidosWebMobilePolicy` | Mantener **fuera de native** |

**Dependencias:** ficha GEN-13 en [`44-host-framework-gen-cableado-componentes.mdc`](../../.cursor/rules/base/00-arquitectura/44-host-framework-gen-cableado-componentes.mdc); [SPEC-001-09](../05-open-spec/001-Generaliddes/SPEC-001-09-tareas-programadas.md) + update CC #19; [SPEC-001-13-update — Backups Windows y RDS](../05-open-spec/updates/001-Generalidades/SPEC-001-13-update-backups-windows-rds.md); pin SDK vigente (`TaskProcessesPage`, `TaskProcessRegistry`, `BackupDatabaseProcess`). **No** reimplementar definiciones/ejecuciones ni formulario de backup en el host.

### Errores encontrados - Mejoras solicitadas

#### GEN-13 · Reemplazar proceso de tareas programadas por cableado SDK Framework

Sustituir la superficie host actual de **Tareas programadas** por el cableado GEN-13 del SDK (regla 19 / ficha 44 — adoptar, no reinventar):

a) **UI:** montar `TaskProcessesPage` (definiciones + ejecuciones) con chrome **`ProcessPageLayout`**; títulos vía i18n (`t` / `resolveMenuCaption`); **prohibido** `<h1>` literal ES o pantalla host duplicada.

b) **Contrato host:** token + headers plataforma (`X-Paq-Cliente`); `tenancyMode` MONO (`single`); namespace i18n alineado al bootstrap (`register*` del SDK si el pin lo exporta — no fork `tasks.*` / `menu.*` GEN en JSON host).

c) **Backend:** rutas GEN-13 del package laravel-core (`PAQSUITE_TASKS_ROUTES_ENABLED`); `TaskProcessRegistry` del SDK; repositorios/SP DualPath; **no** Eloquent ad-hoc ni SQL suelto de negocio (regla 74).

d) **Scheduler:** documentar e instalar disparo operativo (`tasks:run-due` / Laravel scheduler / cron Forge). Sin este disparo el módulo UI no ejecuta definiciones en producción.

e) **Menú / permisos:** conservar `gen_tareasprogramadas` bajo **General**; permiso administrativo MVP (no perfil Cliente); **mobile:** no exponer ruta native.

f) **Retiro del proceso actual:** una vez cableado el SDK, no dejar una segunda UI/API host de tareas. El wrapper `TareasProgramadasPage` solo puede existir como página delgada que delega 100 % al export SDK.

*Procesado* → unificado I 15/11 [SPEC-001-09](../05-open-spec/001-Generaliddes/SPEC-001-09-tareas-programadas.md) · [HU-GEN-13](../03-historias-usuario/001-Generaliddes/HU-GEN-13-tareas-programadas.md) · [TR-GEN-13](../04-tareas/001-Generaliddes/TR-GEN-13-tareas-programadas.md) — Parte G 11/11/2026 · **Jira:** [PIAPEDWEB-46](https://paqsystems.atlassian.net/browse/PIAPEDWEB-46) / [PIAPEDWEB-47](https://paqsystems.atlassian.net/browse/PIAPEDWEB-47) / [PIAPEDWEB-48](https://paqsystems.atlassian.net/browse/PIAPEDWEB-48)

#### GEN-13 · Incorporar proceso Backup (`BACKUP_DATABASE`)

Incorporar el **único** proceso de backup de base de datos del Framework dentro del módulo de definiciones (mismo hito; no pantalla aparte):

a) Registrar **`BACKUP_DATABASE`** en `TaskProcessRegistry` usando `BackupDatabaseProcess` del laravel-core — **prohibido** copiar formulario o handler al namespace `App\`.

b) **Reglas MONO (PedidosWeb):** tenant fijo, **sin** picker multi-empresa; destino S3 compartido según runbook Forge (`TASKS_BACKUP_S3_ARN_PREFIX` y credenciales).

c) **Motores:** Windows `INIT`/`NOINIT`; RDS sobrescribe siempre, polling `rds_task_status`, **lock RDS global por instalación**. El gateway in-memory actual es **solo lab**; en Forge/RDS debe usarse el gateway real del SDK.

d) **Operación:** runbook deploy (Forge / GEN-34) con variables S3, ventanas y smoke post-backup. Crear al menos una **definición** `BACKUP_DATABASE` y verificar **ejecución manual** + fila en historial de ejecuciones.

e) **Fuera de alcance de este hito:** jobs de dominio PedidosWeb distintos de backup (p. ej. import Excel batch); cron ERP de maestros ([SPEC-101-22](../05-open-spec/101-PedidosWeb/SPEC-101-22-importacion-maestros-erp.md)); backup mobile.

*Procesado* → unificado I 15/11 [SPEC-001-09](../05-open-spec/001-Generaliddes/SPEC-001-09-tareas-programadas.md) · [HU-GEN-13](../03-historias-usuario/001-Generaliddes/HU-GEN-13-tareas-programadas.md) · [TR-GEN-13](../04-tareas/001-Generaliddes/TR-GEN-13-tareas-programadas.md) — Parte G 11/11/2026 · **Jira:** [PIAPEDWEB-46](https://paqsystems.atlassian.net/browse/PIAPEDWEB-46)

### Relación con CC #19

| Tema | Dónde sigue |
|------|-------------|
| GEN-15 diseñador + emisión 8 informes | Control **#19** (Especificado; implementación en curso) |
| GEN-13 tareas + `BACKUP_DATABASE` | Este control **#20** — **Finalizado** I 15/11/2026 (cierre conjunto #21/#22) |

### Verificación ciclo OpenSpec (11/11/2026)

| Parte | Documento | Veredicto |
|-------|-----------|-----------|
| G | Volcado SPEC/HU/TR-update GEN-13 + Backup | **Especificado** 11/11/2026 — [PIAPEDWEB-46](https://paqsystems.atlassian.net/browse/PIAPEDWEB-46) |
| D / E / F / I | [F1](../04-tareas/101-PedidosWeb/F1-CC-PQ-22-verificacion-agente.md) · [F](../04-tareas/101-PedidosWeb/F-CC-PQ-22-cierre-formal.md) · [I](../04-tareas/101-PedidosWeb/I-CC-PQ-GEN-13-cierre-formal.md) | **Finalizado** 15/11/2026 |

**Notas implementación host (11/11/2026, preview):** scheduler **`pedidosweb:tasks-run-due`**; pin **laravel-core 1.3.18-beta.32** (`RdsDeferredBackupExecutionPoller`); runbook [runbook-gen-13-backup-pedidosweb.md](../06-operacion/runbook-gen-13-backup-pedidosweb.md); Forge RDS → `PAQSUITE_TASKS_BACKUP_DEFER_MANUAL_POLLING=true`.

---

## Control de Calidad #19

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 03/11/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | **Finalizado** (Parte I 06/12/2026) |

### Hallazgos

PedidosWeb debe **adoptar capacidades transversales del SDK Framework** que hoy están ausentes o solo documentadas: subsistema de **emisión / diseñador de reportes** (GEN-15), **tareas programadas** (GEN-13) y el proceso registry **`BACKUP_DATABASE`** para backups programados. Además, los informes operativos del portal deben ofrecer **emisión de reportes** (PDF u otra salida acordada por GEN-15) con plantillas diseñadas en el diseñador, no solo export Excel / grilla.

**Estado actual (referencia):** [plan-adopcion-sdk-framework.md](../06-operacion/plan-adopcion-sdk-framework.md) — GEN-13 y GEN-15 **ausentes** en host; [SPEC-001-06-emision](../05-open-spec/001-Generaliddes/SPEC-001-06-emision.md) y [SPEC-001-09-tareas-programadas](../05-open-spec/001-Generaliddes/SPEC-001-09-tareas-programadas.md) en estado **documental**. Consultas MVP exportan vía GEN-03 (Excel); PDF quedó fuera de MVP ([SPEC-101-07](../05-open-spec/101-PedidosWeb/SPEC-101-07-consultas-api.md) AMB-C08). Menú **General** (`grp_general`) hoy incluye parámetros e historial Excel ([`paqsuite_mvp.php`](../../backend/config/paqsuite_mvp.php)); no hay ítem diseñador ni tareas.

**Dependencias:** cableado GEN-15 / GEN-13 ([`44-host-framework-gen-cableado-componentes.mdc`](../../.cursor/rules/base/00-arquitectura/44-host-framework-gen-cableado-componentes.mdc)); sidecar DX / field-schema si aplica (`PAQSUITE_DX_REPORTING_*` en [`backend/config/paqsuite.php`](../../backend/config/paqsuite.php)); oleada adopción SDK según plan operación. **No** reimplementar diseñador DevExpress en el host.

### Errores encontrados - Mejoras solicitadas

#### GEN-15 · Diseñador de reportes (SDK Framework)

Incorporar el **diseñador de reportes** como componente GEN-15 (`EmissionReportDesignerPage` / flujo documentado en Framework — no fork local):

a) Montar UI y APIs del host según contrato GEN-15 (artefactos `.repx` / persistencia del producto; `consultaId` o proceso asociado).

b) **Menú:** nueva opción bajo la raíz **General** (`parentProcedimiento` = `grp_general`), hermana de Consulta de parámetros e Historial importaciones Excel. Codificación `pq_menus.id` según regla jerárquica (bloque del padre General; dejar huecos en `orden`).

c) Permisos: `Permiso_Repo` (o matriz acordada en Parte G) sobre el `procedimiento` del ítem menú; i18n y `data-testid` estables.

d) **Mobile:** diseñador y administración de plantillas **fuera de alcance native** (Capacitor); no exponer ruta en `pedidosWebMobilePolicy`.

*Procesado* → [SPEC-001-06-emision-update](../05-open-spec/updates/001-Generaliddes/SPEC-001-06-emision-update.md) · [HU-GEN-15-diseniador-reportes](../03-historias-usuario/001-Generaliddes/HU-GEN-15-diseniador-reportes.md) · [TR-GEN-15-diseniador-reportes](../04-tareas/001-Generaliddes/TR-GEN-15-diseniador-reportes.md) — Parte G 03/11/2026 · **Menú:** `pw_diseniadorreportes` / `grp_general` / orden **63**

#### GEN-15 · Emisión de reportes en informes PedidosWeb

Habilitar **emitir reporte** (diálogo / acción toolbar acordada GEN-15) en las consultas listadas, reutilizando datos y filtros vigentes de cada pantalla (misma sesión que grilla/pivot; no segunda query ad hoc sin TR):

| # | Informe | HU referencia | `procedimiento` / `consultaId` |
|---|---------|---------------|--------------------------------|
| a | Presupuestos Ingresados | [HU-101-016](../03-historias-usuario/101-PedidosWeb/HU-101-016-consulta-presupuestos.md) | `pw_presupuestosingresados` |
| b | Pedidos Ingresados | [HU-101-015](../03-historias-usuario/101-PedidosWeb/HU-101-015-consulta-pedidos-ingresados.md) | `pw_pedidosingresados` |
| c | Pedidos Pendientes | [HU-101-017](../03-historias-usuario/101-PedidosWeb/HU-101-017-consulta-pedidos-pendientes.md) | `pw_pedidospendientes` |
| d | Detalle de Pedidos | [HU-101-028](../03-historias-usuario/101-PedidosWeb/HU-101-028-consulta-detalle-pedidos.md) | `pw_detallepedidos` |
| e | Deudas | [HU-101-021](../03-historias-usuario/101-PedidosWeb/HU-101-021-consulta-deuda.md) | `pw_deudaclientes` |
| f | Cheques | [HU-101-022](../03-historias-usuario/101-PedidosWeb/HU-101-022-consulta-cheques.md) | `pw_consultacheques` |
| g | Historial de Ventas | [HU-101-023](../03-historias-usuario/101-PedidosWeb/HU-101-023-historial-ventas.md) | `pw_historialventas` |
| h | Stock | [HU-101-018](../03-historias-usuario/101-PedidosWeb/HU-101-018-consulta-stock.md) | `pw_consultastock` |

Requisitos transversales:

- Catálogo de reportes por proceso (`consultaId` / vínculo plantilla ↔ informe); field-schema alineado a columnas API ([SPEC-101-07](../05-open-spec/101-PedidosWeb/SPEC-101-07-consultas-api.md) + [SPEC-101-11](../05-open-spec/101-PedidosWeb/SPEC-101-11-consultas-ui.md)).
- Convivencia con export Excel GEN-03 y pivot GEN-12 (CC #4): emisión no reemplaza Excel salvo decisión explícita en TR.
- **Mobile:** emisión desde kardex — definir en Parte G (acción en tarjeta vs solo web).

*Procesado* → [SPEC-101-11-consultas-ui-update](../05-open-spec/updates/101-PedidosWeb/SPEC-101-11-consultas-ui-update.md) · [SPEC-101-07-consultas-api-update](../05-open-spec/updates/101-PedidosWeb/SPEC-101-07-consultas-api-update.md) · [HU-101-055-emision-reportes-informes](../03-historias-usuario/101-PedidosWeb/HU-101-055-emision-reportes-informes.md) · [TR-SPEC-101-11-consultas-ui-update](../04-tareas/updates/101-PedidosWeb/TR-SPEC-101-11-consultas-ui-update.md) · [TR-SPEC-101-07-consultas-api-update](../04-tareas/updates/101-PedidosWeb/TR-SPEC-101-07-consultas-api-update.md) — Parte G 03/11/2026 · **Mobile v1:** emisión solo web

#### GEN-13 · Tareas programadas (SDK Framework)

Incorporar el módulo **Tareas programadas** del SDK (`TaskProcessesPage`, definiciones, ejecuciones; `TaskProcessRegistry` en backend):

a) Rutas, menú y permisos en host; títulos vía i18n (`ProcessPageLayout` — no HTML crudo).

b) Desplegar modelo / SP del Framework según runbook GEN-18 + documentación [`docs/00-contexto/_mono/Tareas-programadas/`](../../docs/00-contexto/_mono/Tareas-programadas/).

c) Registrar procesos de dominio PedidosWeb que deban correr en scheduler (p. ej. jobs de integración documentados aparte); **no** duplicar cron ERP donde el producto ya delega en GEN-13 externo ([SPEC-101-22](../05-open-spec/101-PedidosWeb/SPEC-101-22-importacion-maestros-erp.md)).

*Procesado* → [SPEC-001-09](../05-open-spec/001-Generaliddes/SPEC-001-09-tareas-programadas.md) · [HU-GEN-13](../03-historias-usuario/001-Generaliddes/HU-GEN-13-tareas-programadas.md) · [TR-GEN-13](../04-tareas/001-Generaliddes/TR-GEN-13-tareas-programadas.md) — Parte G 03/11/2026 · unificado I 15/11 · **Menú:** `gen_tareasprogramadas` / orden **64**

#### GEN-13 · Backups programados (`BACKUP_DATABASE`)

Incorporar el proceso **backup de base de datos programable** provisto por Framework:

a) Adoptar proceso único **`BACKUP_DATABASE`** en registry (Windows `INIT`/`NOINIT`; RDS con polling `rds_task_status`; lock RDS global por instalación) — **no** copiar formulario ni handler al host.

b) UI: pantalla genérica de **definiciones** de tareas (GEN-13); reglas MONO/MULTI y S3 según [SPEC-001-13-update — Backups Windows y RDS](../05-open-spec/updates/001-Generalidades/SPEC-001-13-update-backups-windows-rds.md) y `backups-programables-mono-multi.md` en contexto MONO.

c) Operación: documentar en runbook deploy (Forge / GEN-34) credenciales S3, ventanas y smoke post-backup.

*Procesado* → unificado I 15/11 [SPEC-001-09](../05-open-spec/001-Generaliddes/SPEC-001-09-tareas-programadas.md) · [HU-GEN-13](../03-historias-usuario/001-Generaliddes/HU-GEN-13-tareas-programadas.md) · [TR-GEN-13](../04-tareas/001-Generaliddes/TR-GEN-13-tareas-programadas.md) — Parte G 03/11/2026

### Decisiones cerradas (Parte G 03/11/2026)

| Tema | Decisión |
|------|----------|
| Menú diseñador | `pw_diseniadorreportes`, `/general/diseniador-reportes`, `grp_general`, orden **63** |
| Menú tareas | `gen_tareasprogramadas`, `/general/tareas-programadas`, orden **64** |
| Permisos MVP | Diseñador y tareas: perfiles admin; **emitir** reporte: quien tenga `Permiso_Repo` del informe |
| Mobile | Diseñador, tareas y emisión v1 **excluidos** native; emisión kardex fase 2 |
| Plan D | [D1-PLAN-CC-PQ-19.md](../04-tareas/101-PedidosWeb/D1-PLAN-CC-PQ-19.md) — 3 fases |

### Verificación ciclo OpenSpec (03/11/2026)

| Parte | Documento | Veredicto |
|-------|-----------|-----------|
| G | SPEC/HU/TR CC #19 → `updates/` + HU/TR GEN/101-055 nuevos | Hecho 03/11/2026 |
| D | [D1-PLAN-CC-PQ-19.md](../04-tareas/101-PedidosWeb/D1-PLAN-CC-PQ-19.md) | Plan listo; implementación **pendiente** |
| E | — | Pendiente (post-D) |
| F | — | Pendiente (post-E) |
| I GEN-13 | [I-CC-PQ-GEN-13](../04-tareas/101-PedidosWeb/I-CC-PQ-GEN-13-cierre-formal.md) | **Hecho** 15/11/2026 — SPEC/HU/TR GEN-13 **Finalizado** |
| I GEN-15 | [I-CC-PQ-19](../04-tareas/101-PedidosWeb/I-CC-PQ-19-cierre-formal.md) | **Hecho** 06/12/2026 |

**Nota 11/11/2026:** GEN-13/backup → CC **#20–#22** (cerrados 15/11).

**Nota 06/12/2026:** residual **GEN-15** + **GEN-37** cerrado PQ — [F-CC-PQ-19](../04-tareas/101-PedidosWeb/F-CC-PQ-19-verificacion.md). Nuevas fallas: **nuevo CC**, no reabrir #19.

---

## Control de Calidad #18

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 30/10/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | Finalizado |

### Hallazgos

Los archivos de **integración ERP de transacciones** (stock, deuda, cheques e historial de ventas) son los de **mayor volumen**. Hoy el modo habitual documentado es **snapshot** (universo completo), lo que obliga a reenviar tablas enteras. Se necesita poder operar en **delta** enviando solo novedades, y declarar **bajas puntuales** con el mismo criterio que en maestros (`eliminarSiAusente` por ítem), sin depender de un snapshot masivo.

**Estado actual (referencia):** SPEC-101-23 ya permite `delta` en stock/deuda/cheques (upsert parcial; snapshot atómico). **No** existe `eliminarSiAusente` en ítems de transacciones. Historial de ventas es **solo delta** y no borra ausentes del lote.

### Errores encontrados - Mejoras solicitadas

#### SPEC-101-23 · APIs importación transacciones — delta operativo y baja explícita

Extender la importación de transacciones para que el origen ERP pueda sincronizar por **novedades**:

a) **Modo `delta` recomendado en producción** para `stock`, `deuda` y `cheques`: upsert de claves enviadas; el resto del lote sigue aplicándose si un ítem falla (200 parcial según política vigente).

b) **`eliminarSiAusente: true` por ítem** (misma propiedad camelCase que maestros), en delta, para baja explícita de la clave natural:

| Recurso | Clave natural | Comportamiento esperado |
|---------|---------------|-------------------------|
| `stock` | `codArticulo` | Eliminar fila de stock del artículo si no hay bloqueo de negocio |
| `deuda` | `(codCliente, tComp, nComp, fechaVto)` | Eliminar comprobante pendiente identificado |
| `cheques` | `(interno, numero)` | Eliminar cheque de cartera importada |
| `historial-ventas` | `idGva53` | **Fuera de alcance CC #18:** no se admite baja de histórico (decisión Parte G) |

c) **Snapshot** sigue disponible donde aplique (universo vigente, lote atómico); no reemplazar snapshot por delta en instalaciones que ya lo usan — **convivencia**.

d) Implementación vía **SP** `pq_sp_integracion_transacciones_*_apply` (regla 74); OpenAPI y [APIs-Importacion-transacciones.md](../02-producto/PedidosWeb/APIs-Importacion-transacciones.md) alineados.

*Procesado* → [SPEC-101-23](../05-open-spec/101-PedidosWeb/SPEC-101-23-importacion-transacciones-erp.md) · [HU-101-050](../03-historias-usuario/101-PedidosWeb/HU-101-050-integracion-transacciones-saldos.md) · [TR-SPEC-101-23-integracion-transacciones-saldos.md](../04-tareas/101-PedidosWeb/TR-SPEC-101-23-integracion-transacciones-saldos.md) — Parte G/D/E/F/I **02/11/2026** · **D1-CC18:** `eliminarSiAusente` delta stock/deuda/cheques

#### OpenAPI — modalidades `snapshot` y `delta`

Documentar en Swagger de forma **explícita por recurso** la semántica de `modo` y, en maestros, el flag `eliminarSiAusente` (hoy presente en schema pero casi sin descripción).

| Ámbito | Hallazgo (30/10/2026) | Acción |
|--------|------------------------|--------|
| `IntegracionImportacionLoteRequest.modo` | Enum `delta` \| `snapshot` sin texto normativo | Descripción transversal + override por recurso donde cambie la regla |
| Transacciones stock / deuda / cheques | Heredan enum genérico; no distinguen snapshot atómico vs delta parcial | Descripción en cada `*LoteRequest` |
| Historial ventas | `modo` restringido a `delta` en schema | OK |
| Maestros clientes / artículos / vendedores | `eliminarSiAusente` boolean sin descripción | Descripción: baja explícita en delta (y snapshot replace por ítem) |
| Transacciones ítems | Sin `eliminarSiAusente` | Agregar propiedad documentada al cerrar ítem CC #18 (implementación) |

Parte **D** inicial (solo documentación OpenAPI en anotaciones PHP): mejorar descripciones; regenerar `api-docs.json`. Parte **D** funcional: ítem transacciones + SP.

*Procesado* → [HU-101-049](../03-historias-usuario/101-PedidosWeb/HU-101-049-integracion-transacciones-plataforma.md) · [TR-SPEC-101-23-integracion-transacciones-plataforma.md](../04-tareas/101-PedidosWeb/TR-SPEC-101-23-integracion-transacciones-plataforma.md) — Parte G/D/E/F/I **02/11/2026**

### Verificación ciclo OpenSpec (02/11/2026)

| Parte | Documento | Veredicto |
|-------|-----------|-----------|
| G | SPEC/HU/TR-update 101-23 (volcado + Especificado) | Hecho 02/11/2026 |
| D | SP transacciones + OpenAPI + handler | Hecho 02/11/2026 |
| E | [E-CC-PQ-18-tests.md](../04-tareas/101-PedidosWeb/E-CC-PQ-18-tests.md) | Hecho 02/11/2026 |
| F | [F-CC-PQ-18-cierre-formal.md](../04-tareas/101-PedidosWeb/F-CC-PQ-18-cierre-formal.md) | Hecho 02/11/2026 |
| I | [I-CC-PQ-18-cierre-formal.md](../04-tareas/101-PedidosWeb/I-CC-PQ-18-cierre-formal.md) | Hecho 02/11/2026 |

---

## Control de Calidad #17

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 20/09/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | Finalizado |

### Hallazgos

Agregar un atributo en los artículos para destacarlos en carga e informes.

### Errores encontrados - Mejoras solicitadas

#### Modelo de datos → tabla de artículos: agregar atributo

Agregar el atributo booleano `especial`.

*Procesado* → unificado en [SPEC-101-02](../05-open-spec/101-PedidosWeb/SPEC-101-02-modelos.md) · [TR-SPEC-101-02](../04-tareas/101-PedidosWeb/TR-SPEC-101-02-modelos.md) — Parte G/D/E/F/I 21/09/2026 · **D1-32:** `especial` `bit NOT NULL` default `0` en `pq_pedidosweb_articulos`

#### Consulta Detallada

Agregar el nuevo atributo booleano `especial` como columna disponible.
Mostrarlo como una cadena de un carácter, con los valores `""` (NO) y `"*"` (SÍ).

*Procesado* → unificado en [SPEC-101-07](../05-open-spec/101-PedidosWeb/SPEC-101-07-consultas-api.md) · [SPEC-101-11](../05-open-spec/101-PedidosWeb/SPEC-101-11-consultas-ui.md) · [HU-101-028](../03-historias-usuario/101-PedidosWeb/HU-101-028-consulta-detalle-pedidos.md) · [TR-SPEC-101-07](../04-tareas/101-PedidosWeb/TR-SPEC-101-07-consultas-api.md) · [TR-SPEC-101-11](../04-tareas/101-PedidosWeb/TR-SPEC-101-11-consultas-ui.md) — Parte G/D/E/F/I 21/09/2026 · **D1-33:** columna `especial` en informe **Detalle de pedidos** (`pw_detallepedidos` / HU-101-028)

#### Carga de pedidos → lista de artículos

Agregar en el lookup de artículos, después de código, descripción, stock y stock base,
el atributo con el mismo esquema de la consulta: `""` (NO) y `" (*)"` (SÍ).

*Procesado* → unificado en [SPEC-101-10](../05-open-spec/101-PedidosWeb/SPEC-101-10-pantalla-carga.md) · [HU-101-006](../03-historias-usuario/101-PedidosWeb/HU-101-006-carga-renglones.md) · [TR-SPEC-101-10](../04-tareas/101-PedidosWeb/TR-SPEC-101-10-pantalla-carga.md) — Parte G/D/E/F/I 21/09/2026 · **D1-34:** sufijo ` (*)` en listbox browse cuando `especial=true`

### Verificación ciclo OpenSpec (21/09/2026)

| Parte | Documento | Veredicto |
|-------|-----------|-----------|
| G | Updates en `docs/.../updates/` (SPEC/HU/TR 101-02/07/10/11) | Hecho 21/09/2026 |
| D | Implementación código | Hecho 21/09/2026 — DDL `especial`, API detalle/lookup, UI grilla + sufijo listbox |
| E | Tests | Hecho 21/09/2026 — [E-CC-PQ-17-tests.md](../04-tareas/101-PedidosWeb/E-CC-PQ-17-tests.md) (Vitest 12 + E2E 2; PHPUnit unit 4) |
| F | Cierre formal | Hecho 21/09/2026 — [F-CC-PQ-17-cierre-formal.md](../04-tareas/101-PedidosWeb/F-CC-PQ-17-cierre-formal.md) |
| I | Unificación | Hecho 21/09/2026 — [I-CC-PQ-17-cierre-formal.md](../04-tareas/101-PedidosWeb/I-CC-PQ-17-cierre-formal.md) |

---

## Control de Calidad #16

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 12/09/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | Finalizado |

### Hallazgos

Cancelar momentáneamente el logout por inactividad

### Errores encontrados - Mejoras solicitadas

#### Cancelación de Logout por inactividad.

- Cancelar momentáneamente el logout por inactividad. Se restablecerá cuando se integre este proyecto con el SDK de Framework

*Procesado* → unificado en [SPEC-001-02](../05-open-spec/001-Generaliddes/SPEC-001-02-acceso-y-seguridad.md) · [HU-GEN-02-expiracion-inactividad](../03-historias-usuario/001-Generaliddes/HU-GEN-02-expiracion-inactividad.md) · [TR-GEN-02-expiracion-inactividad](../04-tareas/001-Generaliddes/TR-GEN-02-expiracion-inactividad.md) — Parte G/D/E/F 12/09/2026 · **Parte I** 12/09/2026 · **D1-31:** `inactivityLogoutEnabled=false` hasta SDK Framework

### Verificación ciclo OpenSpec (12/09/2026)

| Parte | Documento | Veredicto |
|-------|-----------|-----------|
| G | Updates SPEC/HU/TR GEN-02 inactividad | Hecho 12/09/2026 (luego unificados en Parte I) |
| D | Implementación código | Hecho 12/09/2026 — `SessionLifecycleManager` + flag |
| E | Tests | Hecho 12/09/2026 — [E-CC-PQ-16-tests.md](../04-tareas/001-Generaliddes/E-CC-PQ-16-tests.md) |
| F | Cierre formal | Hecho 12/09/2026 — [F-CC-PQ-16-cierre-formal.md](../04-tareas/001-Generaliddes/F-CC-PQ-16-cierre-formal.md) |
| I | Unificación | Hecho 12/09/2026 — updates fusionados y eliminados |

---

## Control de Calidad #15

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 09/09/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | Finalizado |

### Hallazgos

Atributos faltantes al copiar pedidos

### Errores encontrados - Mejoras solicitadas

#### Copiado de pedidos - no se copian todos los atributos

- al copiar un pedido, no se pasan los siguientes atributos : Direccion_entrega, leyendas 1 a 5.

*Procesado* → unificado en [SPEC-101-04](../05-open-spec/101-PedidosWeb/SPEC-101-04-services-pedidos.md) · [HU-101-026](../03-historias-usuario/101-PedidosWeb/HU-101-026-copiar-comprobante.md) · [TR-SPEC-101-04](../04-tareas/101-PedidosWeb/TR-SPEC-101-04-services-pedidos.md) — Parte G/D/E/F 09/09/2026 · **Parte I** 13/09/2026 · **D1-29:** copiar `id_de` · **D1-30:** copiar `leyenda_1`…`leyenda_5` con recorte a 60

### Verificación ciclo OpenSpec (09/09/2026)

| Parte | Documento | Veredicto |
|-------|-----------|-----------|
| G | Updates `-update-01` SPEC/HU/TR 101-04 / 026 | Hecho 09/09/2026 (luego unificados en Parte I) |
| D | Implementación código | Hecho 09/09/2026 — `ComprobanteCopiaService::mapCabecera` |
| E | Tests | Hecho 09/09/2026 — [E-CC-PQ-15-tests.md](../04-tareas/101-PedidosWeb/E-CC-PQ-15-tests.md) (obs.: timeout SQL Server en agente) |
| F | Cierre formal | Hecho 09/09/2026 — [F-CC-PQ-15-cierre-formal.md](../04-tareas/101-PedidosWeb/F-CC-PQ-15-cierre-formal.md) |
| I | Unificación | Hecho 13/09/2026 — SPEC (12/09) + HU/TR fusionados y eliminados |

---

## Control de Calidad #14

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 08/09/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | Finalizado |

### Hallazgos

optimizar asistente IA en carga de pedidos

### Errores encontrados - Mejoras solicitadas

#### Carga de Pedidos - Asistente IA - Optimizaciones

- utilizar "codigo" y sus abreviaturas como sinónimo de "articulo","producto","item"
- si entre articulo (o sinonimos) y cantidad (o abreviaturas) aparece un texto entre comillas, considerar su contenido tal cual para buscar en codigo o descripción del artículo. esto permite buscar un texto con espacios en blanco

*Procesado* → unificado en [SPEC-101-19](../05-open-spec/101-PedidosWeb/SPEC-101-19-asistente-carga-ia-mutaciones.md) · [HU-101-040](../03-historias-usuario/101-PedidosWeb/HU-101-040-asistente-carga-ia-articulos-grabar.md) · [TR-SPEC-101-19](../04-tareas/101-PedidosWeb/TR-SPEC-101-19-asistente-carga-ia-mutaciones.md) — Parte G/D/E/F 08/09/2026 · **Parte I** 13/09/2026 · **D1-27:** alias `codigo`/`código`/`cod.`/`cod`/`cód.`/`cód` · **D1-28:** comillas entre sinónimo de artículo y cantidad → `q` literal

### Verificación ciclo OpenSpec (08/09/2026)

| Parte | Documento | Veredicto |
|-------|-----------|-----------|
| G | Updates `-update-01` SPEC/HU/TR 101-19 / 040 | Hecho 08/09/2026 (luego unificados en Parte I) |
| D | Implementación código | Hecho 08/09/2026 — `CargaAsistenteIntentDetector` D1-27/D1-28 |
| E | Tests | Hecho 08/09/2026 — [E-CC-PQ-14-tests.md](../04-tareas/101-PedidosWeb/E-CC-PQ-14-tests.md) |
| F | Cierre formal | Hecho 08/09/2026 — [F-CC-PQ-14-cierre-formal.md](../04-tareas/101-PedidosWeb/F-CC-PQ-14-cierre-formal.md) |
| I | Unificación | Hecho 13/09/2026 — SPEC (12/09) + HU/TR fusionados y eliminados |

---

## Control de Calidad #13

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 01/09/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | Finalizado |

### Hallazgos

Limitar tamaño de las 5 leyendas en los pedidos

### Errores encontrados - Mejoras solicitadas

#### Leyendas de Pedidos - Tamaño limitado

- Las leyendas 1 a 5 de la cabecera de pedidos, debe estar limitado a 60 caracteres.
- corregir  : a) modelo de datos, b) Carga de Pedidos, c) Importación desde excel (individual y masiva), d) Carga desde asistente IA. 
- Relevar si no hay otro item a corregir

*Procesado* → unificado en [SPEC-101-02](../05-open-spec/101-PedidosWeb/SPEC-101-02-modelos.md) · [SPEC-101-04](../05-open-spec/101-PedidosWeb/SPEC-101-04-services-pedidos.md) · [SPEC-101-10](../05-open-spec/101-PedidosWeb/SPEC-101-10-pantalla-carga.md) · [SPEC-101-16](../05-open-spec/101-PedidosWeb/SPEC-101-16-importacion-pedido-individual-excel.md) · [SPEC-101-21](../05-open-spec/101-PedidosWeb/SPEC-101-21-importacion-masiva-pedidos.md) · [SPEC-101-19](../05-open-spec/101-PedidosWeb/SPEC-101-19-asistente-carga-ia-mutaciones.md) · [HU-101-005](../03-historias-usuario/101-PedidosWeb/HU-101-005-inicializacion-cabecera.md) · [HU-101-009](../03-historias-usuario/101-PedidosWeb/HU-101-009-grabar-pedido.md) · [HU-101-010](../03-historias-usuario/101-PedidosWeb/HU-101-010-grabar-presupuesto.md) · [HU-101-029](../03-historias-usuario/101-PedidosWeb/HU-101-029-proceso-excel-pedido-individual.md) · [HU-101-043](../03-historias-usuario/101-PedidosWeb/HU-101-043-proceso-excel-pedido-masivo.md) · [HU-101-039](../03-historias-usuario/101-PedidosWeb/HU-101-039-asistente-carga-ia-cliente-cabecera.md) · [HU-101-040](../03-historias-usuario/101-PedidosWeb/HU-101-040-asistente-carga-ia-articulos-grabar.md) · TRs 101-02/04/10/16/19/21 — Parte G/D/E/F 01/09/2026 · **Parte I** 13/09/2026 · **tope:** 60 caracteres Unicode · **exceso:** recortar (no rechazar)

**Relevamiento (otros puntos):**

| Superficie | ¿Corregir? | Motivo |
|------------|------------|--------|
| Maestro `pq_pedidosweb_clientes.leyenda_1..5` | **Sí** | Inicializan cabecera (`ClienteLeyendaN`) y se sincronizan al grabar (CC #12) |
| Validación grabar pedido/presupuesto (API) | **Sí** | Recortar a 60; OpenAPI documenta longitud persistida |
| Mobile carga | **Sí** (mismo componente) | `ComprobanteLeyendasPie` compartido |
| Extracto imagen asistente (K) | **Sí** | Hidratar recortado a 60 |
| Consultas (columnas leyenda) | No | Solo lectura; tras ALTER no hay valores > 60 |
| Mail | No | No incluye leyendas |
| Copia / conversión | No extra | Copian valor ya acotado |
| Observaciones | No | Fuera del pedido del CC |

Alineación ERP: `Parametro.Leyenda` es `varchar(60)`.

### Verificación ciclo OpenSpec (01/09/2026)

| Parte | Documento | Veredicto |
|-------|-----------|-----------|
| G | Updates en `docs/.../updates/` (SPEC/HU/TR) | Hecho 01/09/2026 (luego unificados en Parte I) |
| D | Implementación código | Hecho 01/09/2026 |
| E | Tests | Hecho 01/09/2026 — [E-CC-PQ-13-tests.md](../04-tareas/101-PedidosWeb/E-CC-PQ-13-tests.md) |
| F | Cierre formal | Hecho 01/09/2026 — [F-CC-PQ-13-cierre-formal.md](../04-tareas/101-PedidosWeb/F-CC-PQ-13-cierre-formal.md) |
| I | Unificación | Hecho 13/09/2026 — SPEC (12/09) + HU/TR fusionados y eliminados |

---

## Control de Calidad #12

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 28/08/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | Finalizado (Parte I 30/08/2026) |

### Hallazgos

Mejoras solicitadas por los usuarios

### Errores encontrados - Mejoras solicitadas

#### Carga de Pedidos : mostrar saldo de Deuda

- En Carga de Pedidos, tras elegir un cliente mostrar el saldo de la deuda con las siguientes particularidades : 1) Si está en cero o con saldo a favor del cliente, mostrarlo en verde. 2) Si tiene saldo y ninguna factura vencida, mostrarlo en negro. 3) Si tiene algún saldo vencido, mostrarlo en rojo. 
- por otra parte, si el saldo NO es cero, que tenga un icono junto al mismo para desplegar una ventana modal con los comprobantes pendientes, SIMIL la consulta de deuda (pero solo la grilla y el total, sin capacidades de exportar, plantillas, etc)

*Procesado* → [SPEC-101-10](../05-open-spec/101-PedidosWeb/SPEC-101-10-pantalla-carga.md) · [HU-101-004](../03-historias-usuario/101-PedidosWeb/HU-101-004-seleccion-cliente.md) · [HU-101-005](../03-historias-usuario/101-PedidosWeb/HU-101-005-inicializacion-cabecera.md) · [TR-SPEC-101-10](../04-tareas/101-PedidosWeb/TR-SPEC-101-10-pantalla-carga.md) — Parte G 28/08/2026 · **Parte I** 30/08/2026

#### Carga de Pedidos : Destacar unidades cuando se carga unidades de venta

- si está activo al parámetro "Carga Unidades de Venta", que se muestre en la ventana modal de la carga de un renglón, la cantidad de unidades que equivalen las cantidades de venta ingresadas.
- en el mail que se envia en la confirmación, que incluya las dos columnas "Bultos" (por las cantidades de venta) y "Unidades" por las cantidades netas.
- Aprovechar que se modifica la ventana modal de carga de un renglón, e incluir también el precio unitario neto (precio cargado menos bonificación del renglon menos bonificacion neta de la cabecera del pedido)

*Procesado* → [SPEC-101-10](../05-open-spec/101-PedidosWeb/SPEC-101-10-pantalla-carga.md) · [SPEC-101-13](../05-open-spec/101-PedidosWeb/SPEC-101-13-mails.md) · [HU-101-006](../03-historias-usuario/101-PedidosWeb/HU-101-006-carga-renglones.md) · [HU-101-008](../03-historias-usuario/101-PedidosWeb/HU-101-008-precio-importes.md) · [HU-101-019](../03-historias-usuario/101-PedidosWeb/HU-101-019-mail-grabar.md) · [TR-SPEC-101-10](../04-tareas/101-PedidosWeb/TR-SPEC-101-10-pantalla-carga.md) · [TR-SPEC-101-13](../04-tareas/101-PedidosWeb/TR-SPEC-101-13-mails.md) — Parte G 28/08/2026 · **Parte I** 30/08/2026

#### Parámetro "Incluye artículos no stockeables"

- en la tabla de parámetros, incluir un registro con valor booleano que indica si se incluyen articulos no stockeables. en esta aplicación es sólo informativo, su uso está en la aplicación que alimenta el archivo de artiçulos.
- en la búsqueda de artículos, estos items no deben mostrar stock
- NO deben aparecer en la consulta de stock

*Procesado* → [SPEC-001-04](../05-open-spec/001-Generaliddes/SPEC-001-04-configuracion-global.md) · [SPEC-101-02](../05-open-spec/101-PedidosWeb/SPEC-101-02-modelos.md) · [SPEC-101-07](../05-open-spec/101-PedidosWeb/SPEC-101-07-consultas-api.md) · [SPEC-101-10](../05-open-spec/101-PedidosWeb/SPEC-101-10-pantalla-carga.md) · [HU-GEN-04](../03-historias-usuario/001-Generaliddes/HU-GEN-04-consulta-parametros.md) · [HU-101-005](../03-historias-usuario/101-PedidosWeb/HU-101-005-inicializacion-cabecera.md) · [HU-101-018](../03-historias-usuario/101-PedidosWeb/HU-101-018-consulta-stock.md) · [TR-GEN-04](../04-tareas/001-Generaliddes/TR-GEN-04-consulta-parametros.md) · [TR-SPEC-101-02](../04-tareas/101-PedidosWeb/TR-SPEC-101-02-modelos.md) · [TR-SPEC-101-07](../04-tareas/101-PedidosWeb/TR-SPEC-101-07-consultas-api.md) — Parte G 28/08/2026 · **Parte I** 30/08/2026 · **columna canónica artículos:** `stockeable` (default true) · **parámetro:** `IncluyeArticulosNoStockeables` (informativo)

#### Carga de Pedidos : Alteración de leyendas predefinidas de clientes

- Si en la carga de un pedido, se modifica alguna de las leyendas que están indicadas en PQ_PARAMETROS_GRAL como que se toman de las leyendas del cliente. al grabar el pedido actualizar dicha leyenda en el maestro de clientes.
- Tener presente en la edición de un pedido, que si la leyenda no se modificó en esa sesión, no modifique el maestro de clientes.
doy un ejemplo para aclarar lo que quiero prevenir : 
a) está parametrizado que la leyenda1 se carga del cliente, y el cliente "X" tiene escrito "Entrega Folletería".
b) Se carga un pedido de este cliente y no se modifica la leyenda. se graba con el numero 100
c) Se carga un nuevo pedido de este cliente y se modifica la leyenda por "NO entregar folletería". se graba con el número 200. entonces modifica la leyenda 1 del cliente.
d) Se edita el pedido 100 para cambiar algún otro dato, sin modificar la leyenda1.
en este caso , NO debe volver a colocar "Entegar folletería", por ser diferente a la leyenda1 actual del cliente

*Procesado* → [SPEC-101-04](../05-open-spec/101-PedidosWeb/SPEC-101-04-services-pedidos.md) · [SPEC-101-10](../05-open-spec/101-PedidosWeb/SPEC-101-10-pantalla-carga.md) · [HU-101-009](../03-historias-usuario/101-PedidosWeb/HU-101-009-grabar-pedido.md) · [HU-101-010](../03-historias-usuario/101-PedidosWeb/HU-101-010-grabar-presupuesto.md) · [HU-101-011](../03-historias-usuario/101-PedidosWeb/HU-101-011-editar-pedido.md) · [TR-SPEC-101-04](../04-tareas/101-PedidosWeb/TR-SPEC-101-04-services-pedidos.md) · [TR-SPEC-101-10](../04-tareas/101-PedidosWeb/TR-SPEC-101-10-pantalla-carga.md) — Parte G 28/08/2026 · **Parte I** 30/08/2026 · **dirty de sesión**, no comparar vs maestro al grabar

#### Informe de Deuda : Colores en los importes

- que los comprobantes con saldo a favor del cliente, muestre los importes en verde.
- que los comprobantes con saldo vencidos, los muestre en rojo.

*Procesado* → [SPEC-101-11](../05-open-spec/101-PedidosWeb/SPEC-101-11-consultas-ui.md) · [HU-101-021](../03-historias-usuario/101-PedidosWeb/HU-101-021-consulta-deuda.md) · [TR-SPEC-101-11](../04-tareas/101-PedidosWeb/TR-SPEC-101-11-consultas-ui.md) — Parte G 28/08/2026 · **Parte I** 30/08/2026

#### Historial de Ventas : incluir rango de fechas.

- En el informe de Historial de ventas, solicitar un período (por defecto vacío) y utilizarlo como filtro además del cliente.
- si no se carga fecha desde ni fecha hasta, no considerarlos. 
- si carga fecha desde pero no fecha hasta, filtrar desde esa fecha hacia adelante
- si carga fecha hasta pero no fecha desde, filtrar hasta la fecha indicada.

*Procesado* → [SPEC-101-07](../05-open-spec/101-PedidosWeb/SPEC-101-07-consultas-api.md) · [SPEC-101-11](../05-open-spec/101-PedidosWeb/SPEC-101-11-consultas-ui.md) · [HU-101-023](../03-historias-usuario/101-PedidosWeb/HU-101-023-historial-ventas.md) · [TR-SPEC-101-07](../04-tareas/101-PedidosWeb/TR-SPEC-101-07-consultas-api.md) · [TR-SPEC-101-11](../04-tareas/101-PedidosWeb/TR-SPEC-101-11-consultas-ui.md) — Parte G 28/08/2026 · **Parte I** 30/08/2026 · convive con `DiasVentasDetalladas`

### Verificación ciclo OpenSpec (28/08/2026)

| Parte | Documento | Veredicto |
|-------|-----------|-----------|
| G | Updates en `docs/.../updates/` (SPEC/HU/TR) | Hecho 28/08/2026 — unificados en Parte I 30/08/2026 |
| D | Implementación código (6 ítems) | **Hecho** 28/08/2026 |
| E | [E-CC-PQ-12-tests.md](../04-tareas/101-PedidosWeb/E-CC-PQ-12-tests.md) | **Aprobado** 28/08/2026 — 11 PHPUnit + 15 Vitest (skips posibles en BD parcial) |
| F | [F-CC-PQ-12-cierre-formal.md](../04-tareas/101-PedidosWeb/F-CC-PQ-12-cierre-formal.md) | **F1 Aprobado con observaciones** 29/08/2026 — **QA manual PQ Aprobado** 30/08/2026 |
| I | [I-CC-PQ-12-cierre-formal.md](../04-tareas/101-PedidosWeb/I-CC-PQ-12-cierre-formal.md) | **Aprobado** 30/08/2026 — updates CC #12 unificados; archivos `*-update-01` / HU sin hermano eliminados |

### Verificación Parte I (30/08/2026)

| Parte | Documento | Veredicto |
|-------|-----------|-----------|
| I | [I-CC-PQ-12-cierre-formal](../04-tareas/101-PedidosWeb/I-CC-PQ-12-cierre-formal.md) | **Aprobado** — SPEC/HU/TR base actualizados; manual `PedidosWeb.md`; updates del #12 eliminados. Quedan abiertos updates de **CC #10** y otras familias (SPEC/HU/TR `*-update.md` sin sufijo 01/02). |

---

## Control de Calidad #11

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 18/08/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | Finalizado (Parte I 31/08/2026) |

### Hallazgos

agregar una tabla de contactos de clientes, con sus numeros de telefonos y mails, para incorporar en la API de clientes (sin uso efectivo en PedidosWeb, disponible para consumir por terceras aplicaciones)

### Errores encontrados - Mejoras solicitadas

#### Generar nueva tabla

Generar nueva tabla PQ_PEDIDOSWEB_CLIENTESCONTACTOS con los siguientes atributos:
- id (si es que las demas tablas maestras usan ID)
- cod_client 
- cod_contacto
- Nombre Contacto
- Telefono
- Mail

*Procesado* → [SPEC-101-02-modelos](../05-open-spec/101-PedidosWeb/SPEC-101-02-modelos.md) · [TR-SPEC-101-02-modelos](../04-tareas/101-PedidosWeb/TR-SPEC-101-02-modelos.md) — Parte G 18/08/2026 · Parte I 31/08/2026 · **tabla canónica:** `pq_pedidosweb_clientescontactos` · **PK:** `id` identity (el maestro clientes usa `cod_client`, no `id`)

#### Agregar contactos en API de Clientes

En la API donde se obtienen los clientes (unitario o grupal), agregar un nodo hijo en cada cliente que traiga todos los datos de los contactos 

*Procesado* → [SPEC-001-02-acceso-y-seguridad](../05-open-spec/001-Generaliddes/SPEC-001-02-acceso-y-seguridad.md) · [HU-GEN-02-visibilidad-datos-pedidosweb](../03-historias-usuario/001-Generaliddes/HU-GEN-02-visibilidad-datos-pedidosweb.md) · [HU-101-004-seleccion-cliente](../03-historias-usuario/101-PedidosWeb/HU-101-004-seleccion-cliente.md) · [TR-GEN-02-visibilidad-datos-pedidosweb](../04-tareas/001-Generaliddes/TR-GEN-02-visibilidad-datos-pedidosweb.md) — Parte G 18/08/2026 · Parte I 31/08/2026 · **grupal:** `GET /api/v1/clientes` · **unitario:** `GET /api/v1/clientes/{codCliente}` (nuevo; no es `cabecera-inicial`) · **nodo:** `contactos[]` · **sin UI PedidosWeb**

### Verificación ciclo OpenSpec (18/08/2026)

| Parte | Documento | Veredicto |
|-------|-----------|-----------|
| G | Updates en `docs/.../updates/` (SPEC/HU/TR) | Hecho 18/08/2026 |
| D | Código + migración `pq_pedidosweb_clientescontactos` | Hecho 18/08/2026 |
| E | [E-CC-PQ-11-tests.md](../04-tareas/101-PedidosWeb/E-CC-PQ-11-tests.md) | **Aprobado** — 21 PHPUnit + 4 Vitest |
| F | — | No formalizado (alcance API-only; E suficiente) |
| I | [I-CC-PQ-11-cierre-formal.md](../04-tareas/101-PedidosWeb/I-CC-PQ-11-cierre-formal.md) | **Finalizado** 31/08/2026 |

---

## Control de Calidad #10

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 30/07/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | Finalizado (Parte I 31/08/2026) |
| **Entorno / integración** | Commit `56271ef` (30/07/2026) en `v1.1.1` → `develop` / `main` (PR #22 / #29). Código en producción según PQ (18/08/2026); QA F sin acta. |
| **Build / rama** | `v1.1.1` @ `9e7785f` (incluye `56271ef`) |

### Hallazgos

Incorporar la posibilidad de ingresar los renglones de los pedidos por unidades de venta en lugar de unidades de stock/precio (campo CANTIDAD)

### Errores encontrados - Mejoras solicitadas

#### Agregar parámetro "Carga de pedidos por unidades de venta"

Agregar en PQ_PARAMETROS_GRAL una nueva clave, de tipo booleana, llamada "CargaUnidadesVenta".
tener presente este nuevo atributo para el seeder de actualización de versión.

*Procesado* → [SPEC-001-04-configuracion-global](../05-open-spec/001-Generaliddes/SPEC-001-04-configuracion-global.md) · [HU-GEN-04-consulta-parametros](../03-historias-usuario/001-Generaliddes/HU-GEN-04-consulta-parametros.md) · [TR-GEN-04-consulta-parametros](../04-tareas/001-Generaliddes/TR-GEN-04-consulta-parametros.md) — Parte G 30/07/2026 · Parte I 31/08/2026

#### Tabla de Articulos, agregar atributo "Equivalencia Ventas"

en la tabla PQ_PEDIDOSWEB_ARTICULOS, agregar un atributo decimal "equivalencia_ventas". por default en 1.

*Procesado* → [SPEC-101-02-update](../05-open-spec/updates/101-PedidosWeb/SPEC-101-02-modelos-update.md) · [TR-SPEC-101-02-update](../04-tareas/updates/101-PedidosWeb/TR-SPEC-101-02-modelos-update.md) — Parte G 30/07/2026 · **nomenclatura canónica:** `equivalencia_ventas` (plural)

#### Tabla de Detalle de pedidos, agregar atributo cantidad_venta

en la tabla PQ_PEDIDOSWEB_DETALLEPEDIDOS, agregar un atributo decimal CANTIDAD_VENTA. por defecto igual que CANTIDAD.

*Procesado* → [SPEC-101-02-update](../05-open-spec/updates/101-PedidosWeb/SPEC-101-02-modelos-update.md) · [SPEC-101-04-update](../05-open-spec/updates/101-PedidosWeb/SPEC-101-04-services-pedidos-update.md) · [TR-SPEC-101-02-update](../04-tareas/updates/101-PedidosWeb/TR-SPEC-101-02-modelos-update.md) · [TR-SPEC-101-04-update](../04-tareas/updates/101-PedidosWeb/TR-SPEC-101-04-services-pedidos-update.md) — Parte G 30/07/2026 · **tabla canónica:** `pq_pedidosweb_pedidosdetalle`

#### Carga de Pedidos/Presupuesto, carga de los renglones.

cuando se abre la carga modal de un renglón de pedidos/presupuestos, el dato cantidad tiene un significado diferente según el parámetro nuevo "CargaUnidadesVenta".
si es false, este campo se asigna a la columna CANTIDAD actual, el importe se calcula como hasta ahora, y en la nueva columna CANTIDAD_VENTA va CANTIDAD / pq_pedidosweb_articulos.equivalencia_venta (si es cero, se asume 1)
si es true, este campo se asigna a la columna CANTIDAD_VENTA, se calcula CANTIDAD como CANTIDAD_VENTA * pq_pedidosweb_articulos.equivalencia_venta, y se calculan los importes a partir de este ultimo resultado. 
es decir, los importes siempre se calculan a partir de CANTIDAD, sólo que se debe determinar previamente si este dato es el que ingresa el usuario , o el que se calcula multiplicando por la equivalencia ventas.
Siempre mostrar un solo dato 'cantidad'. en una edición determinar cuál mostrar para editar. NO quiero que se muestren los dos valores y se edite uno u otro.
En el envío de mail idem. Solo se muestra la cantidad que carga el cliente según el parámetro.

*Procesado* → [SPEC-101-10-update](../05-open-spec/updates/101-PedidosWeb/SPEC-101-10-pantalla-carga-update.md) · [SPEC-101-13-update](../05-open-spec/updates/101-PedidosWeb/SPEC-101-13-mails-update.md) · [HU-101-006-update](../03-historias-usuario/updates/101-PedidosWeb/HU-101-006-carga-renglones-update.md) · [HU-101-019-update](../03-historias-usuario/updates/101-PedidosWeb/HU-101-019-mail-grabar-update.md) · [TR-SPEC-101-10-update](../04-tareas/updates/101-PedidosWeb/TR-SPEC-101-10-pantalla-carga-update.md) · [TR-SPEC-101-13-update](../04-tareas/updates/101-PedidosWeb/TR-SPEC-101-13-mails-update.md) — Parte G 30/07/2026

#### Informe Detalle de Pedidos, incluir nuevo atributo cantidad_venta

~~incluir en los tres informes (pedidos ingresados, pedidos pendientes y presupuestos ingresados)~~ → **corrección PQ 30/07/2026:** incluir en el informe **Detalle de Pedidos** (`pw_detallepedidos` / HU-101-028) el atributo **CANTIDAD_VENTA**. No se altera ningún otro atributo. **Fuera de alcance:** listados de cabecera (ingresados, pendientes, presupuestos).

*Procesado* → [SPEC-101-07-update](../05-open-spec/updates/101-PedidosWeb/SPEC-101-07-consultas-api-update.md) · [SPEC-101-11-update](../05-open-spec/updates/101-PedidosWeb/SPEC-101-11-consultas-ui-update.md) · [HU-101-028-update](../03-historias-usuario/updates/101-PedidosWeb/HU-101-028-consulta-detalle-pedidos-update.md) · [TR-SPEC-101-07-update](../04-tareas/updates/101-PedidosWeb/TR-SPEC-101-07-consultas-api-update.md) · [TR-SPEC-101-11-update](../04-tareas/updates/101-PedidosWeb/TR-SPEC-101-11-consultas-ui-update.md) — Parte G 30/07/2026 · corrección alcance 30/07/2026

#### Excel de importación, consideración de la columna cantidad

Cuando se importa el Excel, ya sea en la carga individual o masiva, a la columna cantidad hay que darle el mismo tratamiento que se le da en la ventana de edición de un renglón

*Procesado* → [SPEC-101-16-update](../05-open-spec/updates/101-PedidosWeb/SPEC-101-16-importacion-pedido-individual-excel-update.md) · [SPEC-101-21-update](../05-open-spec/updates/101-PedidosWeb/SPEC-101-21-importacion-masiva-pedidos-update.md) · [HU-101-029/030/043-update](../03-historias-usuario/updates/101-PedidosWeb/) · [TR-SPEC-101-16-update](../04-tareas/updates/101-PedidosWeb/TR-SPEC-101-16-importacion-excel-update.md) — Parte G 30/07/2026

#### Asistente IA, consideración del dato cantidad.

Cuando se informa 'cantidad' en el asistente IA, ya sea en la forma escrita, verbal o por imagen, al dato  'cantidad' hay que darle el mismo tratamiento que se le da en la ventana de edición de un renglón

*Procesado* → [SPEC-101-19-update](../05-open-spec/updates/101-PedidosWeb/SPEC-101-19-asistente-carga-ia-mutaciones-update.md) · [HU-101-040-update](../03-historias-usuario/updates/101-PedidosWeb/HU-101-040-asistente-carga-ia-articulos-grabar-update.md) · [TR-SPEC-101-19-update](../04-tareas/updates/101-PedidosWeb/TR-SPEC-101-19-asistente-carga-ia-mutaciones-update.md) — Parte G 30/07/2026

### Verificación ciclo OpenSpec (18/08/2026)

El ítem figuraba **A Programar** por omisión de Parte **F** (no se informó el cierre de D). El código **sí** se programó el 30/07/2026 (`56271ef`) y está en `main`.

| Parte | Documento | Veredicto |
|-------|-----------|-----------|
| G | Updates en `docs/.../updates/` (SPEC/HU/TR) | Hecho 30/07/2026 |
| D | `56271ef` en `v1.1.1` / `main` | Hecho |
| E | [E-CC-PQ-10-tests.md](../04-tareas/101-PedidosWeb/E-CC-PQ-10-tests.md) | **Aprobado** — 15 PHPUnit + 20 Vitest |
| F1 | [F-CC-PQ-10-cierre-formal.md](../04-tareas/101-PedidosWeb/F-CC-PQ-10-cierre-formal.md) | **Aprobado con observaciones** (retrospectivo 18/08/2026) |
| F QA | — | **Sin acta**; PQ declara producción |
| I | [I-CC-PQ-10-cierre-formal.md](../04-tareas/101-PedidosWeb/I-CC-PQ-10-cierre-formal.md) | **Finalizado** 31/08/2026 |

**Nota mail:** CC #10 pedía una columna cantidad según parámetro; CC #12 posterior define **Bultos + Unidades** en mail — prevalece #12 (documentado en SPEC-101-13 / HU-101-019 / TR-101-13).

## Control de Calidad #9

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 02/07/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | Finalizado (Parte I 02/07/2026) |
| **Entorno probado** | Local — Ankas_del_sur; PHPUnit + Vitest CC #9; **QA manual PQ** (modal copia rechazada) |
| **Build / rama** | `v1.1.0-paq` working tree @ `29d2ce3` + fixes sesión F |

### Hallazgos

Al **copiar** un presupuesto o pedido (ingresado o pendiente) para generar un comprobante nuevo, el portal debe poder **conservar los precios del origen** o **actualizarlos según la lista de precios vigente**, según un parámetro general configurable en el ERP.

**Comportamiento vigente a corregir:** `ComprobanteCopiaService::copiarBorrador` precarga siempre `precio` y demás importes del detalle del comprobante origen (`POST /api/v1/comprobantes/copiar` → pantalla carga modo copia). No existe parámetro `ActualizarPrecioCopia` ni recálculo desde `pq_pedidosweb_listaprecios_articulos`.

**Orígenes de copia en alcance:** pedidos ingresados (estado 0), pedidos pendientes (estado 1) y presupuestos activos (estado 99) — acción **Copiar** en consultas / `HU-101-026`.

### Errores encontrados - Mejoras solicitadas

#### HU-GEN-04-consulta-parametros · SPEC-001-04-configuracion-global

Incorporar nuevo parámetro general **`ActualizarPrecioCopia`** en `PQ_parametros_gral` (programa `PedidosWeb`):

| Campo | Valor |
|-------|--------|
| **Clave** | `ActualizarPrecioCopia` |
| **Tipo** | `B` (booleano) |
| **Default sugerido** | `false` — conservar precios del comprobante origen |
| **Administración** | ERP / herramientas internas (sin ABM web en MVP; alineado SPEC-001-04) |

**Semántica:**

- `false`: al copiar, conservar precios e importes del comprobante origen.
- `true`: al copiar, actualizar precios según la **lista de precios** de la cabecera copiada, leyendo `pq_pedidosweb_listaprecios_articulos`, y recalcular todos los importes del detalle (precio neto, IVA, totales).

Documentar en producto §10.6, seed `PQ_PARAMETROS_GRAL.PedidosWeb.seed.json` y `consulta-parametros.md`.

*Procesado* → [SPEC-001-04-configuracion-global](../05-open-spec/001-Generaliddes/SPEC-001-04-configuracion-global.md) · [HU-GEN-04-consulta-parametros](../03-historias-usuario/001-Generaliddes/HU-GEN-04-consulta-parametros.md) · [TR-GEN-04-consulta-parametros](../04-tareas/001-Generaliddes/TR-GEN-04-consulta-parametros.md) — Parte G + **C1** 02/07/2026 · **Parte F** 02/07/2026 · **Parte I** 02/07/2026

#### HU-101-026-copiar-comprobante

Al ejecutar **Copiar** (`POST /api/v1/comprobantes/copiar` → borrador en pantalla de carga):

a) Leer parámetro **`ActualizarPrecioCopia`** en runtime (vía `PedidosWebParameterService` / `PQ_parametros_gral`).

b) Si **`ActualizarPrecioCopia = false`**: mantener precios del detalle origen; **validar** contra parámetros ERP **vigentes** (`Articulopreciocero`, `Articulossinprecio`). Si no se admiten precios cero y el origen tiene renglones con `precio ≤ 0` → **rechazar la copia** (los parámetros pueden haber cambiado desde el pedido original).

c) Si **`ActualizarPrecioCopia = true`**:

- Para cada renglón copiado, obtener precio desde `pq_pedidosweb_listaprecios_articulos` usando `lista_precios` de la cabecera y `cod_articulo` del renglón.
- Si falta precio en lista o es cero: respetar `Articulopreciocero` y `Articulossinprecio` — si **no** se admiten → **rechazar la copia** (informar al usuario; no abrir carga).
- Recalcular importes con la misma lógica de `CalculoTotalesService` (bonificación cabecera, IVA, neto, total por renglón).

d) Aplica a copia desde **pedidos ingresados**, **pedidos pendientes** y **presupuestos activos**; no altera conversión presupuesto→pedido ni edición directa de comprobantes.

e) Tras precargar el borrador, el usuario puede seguir editando antes de grabar (`POST /api/v1/comprobantes/grabar`).

*Procesado* → [SPEC-101-04-services-pedidos](../05-open-spec/101-PedidosWeb/SPEC-101-04-services-pedidos.md) · [HU-101-026-copiar-comprobante](../03-historias-usuario/101-PedidosWeb/HU-101-026-copiar-comprobante.md) · [TR-SPEC-101-04-services-pedidos](../04-tareas/101-PedidosWeb/TR-SPEC-101-04-services-pedidos.md) — Parte G + **C1** 02/07/2026 · **Parte F** [F-CC-PQ-9-cierre-formal](../04-tareas/101-PedidosWeb/F-CC-PQ-9-cierre-formal.md) 02/07/2026 · **Parte I** [I-CC-PQ-9-cierre-formal](../04-tareas/101-PedidosWeb/I-CC-PQ-9-cierre-formal.md) 02/07/2026

### Verificación Parte F (02/07/2026)

| Parte | Documento | Veredicto |
|-------|-----------|-----------|
| E | [E-CC-PQ-9-tests](../04-tareas/101-PedidosWeb/E-CC-PQ-9-tests.md) | Aprobado — 20 PHPUnit + 3 Vitest |
| F | [F-CC-PQ-9-cierre-formal](../04-tareas/101-PedidosWeb/F-CC-PQ-9-cierre-formal.md) | **Aprobado** (QA manual PQ: modal copia rechazada, validación precios lista) |

**Fixes sesión F (post-D):** validación granular `ArticulosPrecioCero` / `ArticulosSinPrecio` en rama lista; preferencia claves canónicas ERP; modal error copia (web + mobile); INSERT parámetro en tenant dev.

### Verificación Parte I (02/07/2026)

| Parte | Documento | Veredicto |
|-------|-----------|-----------|
| I | [I-CC-PQ-9-cierre-formal](../04-tareas/101-PedidosWeb/I-CC-PQ-9-cierre-formal.md) | **Aprobado** — updates unificados en SPEC/HU/TR base; manual §6.9; archivos `*-update` eliminados |

---

## Control de Calidad #8

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 19/06/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | Finalizado (Parte I 19/06/2026) |
| **Entorno probado** | Local — Ankas_del_sur; Vitest + PHPUnit CC PQ #7/#8 |
| **Build / rama** | `v1.1.0-paq` @ `df424e8` |

### Hallazgos

En carga de pedidos, optimizar la busqueda de articulos para que lo arme una sola vez, y cargar el vendedor cuando se importa desde Excel.

### Errores encontrados - Mejoras solicitadas

#### HU-101-029-proceso-excel-pedido-individual - HU-101-030-importacion-excel-pantalla-carga

cuando se importa los datos desde el Excel, asignar al control de vendedor el codigo de vendedor que tiene el cliente

*Procesado* → [HU-101-029-proceso-excel-pedido-individual](../03-historias-usuario/101-PedidosWeb/HU-101-029-proceso-excel-pedido-individual.md) · [HU-101-030-importacion-excel-pantalla-carga](../03-historias-usuario/101-PedidosWeb/HU-101-030-importacion-excel-pantalla-carga.md) · [TR-SPEC-101-16-importacion-excel-pantalla-carga](../04-tareas/101-PedidosWeb/TR-SPEC-101-16-importacion-excel-pantalla-carga.md) · Parte I 19/06/2026

#### HU-101-005-inicializacion-cabecera

- que el armado de la lista para la busqueda de artículos, la realice una sola vez al ingresar a la pantalla de carga de pedidos, desplegando algún mensaje para indicar que está cargando, en lugar de hacerlo cada vez que selecciona un cliente.
No importa que no se esté actualizando el stock disponible.

- Agregar un icono "Actualizar articulos" para volver a recargar dicha lista, si el usuario quiere tener el disponible actualizado

*Procesado* → [HU-101-005-inicializacion-cabecera](../03-historias-usuario/101-PedidosWeb/HU-101-005-inicializacion-cabecera.md) · [TR-SPEC-101-10-pantalla-carga](../04-tareas/101-PedidosWeb/TR-SPEC-101-10-pantalla-carga.md) · Parte I 19/06/2026

---

## Control de Calidad #7

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 15/06/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | Finalizado (Parte I 19/06/2026) |
| **Entorno probado** | Local — Ankas_del_sur; Vitest + PHPUnit CC PQ #7/#8 |
| **Build / rama** | `v1.1.0-paq` @ `df424e8` |

### Hallazgos

en carga/edición de pedidos, Verificar que se esté inicializando el control de Perfiles con el parámetro correspondiente. y que al grabar se estén haciendo todas las validaciones indispensables.

### Errores encontrados - Mejoras solicitadas

#### i18n - procesos donde no se está aplicando.

no se está traduciendo como corresponde :
- la grilla de Consulta de Parámetros (ni descripción, valor ni comentario)
- los captions o títulos de datos en los pivots.
corregir y colocarlo como fuente de verdad.

*Procesado* → [HU-GEN-04-consulta-parametros](../03-historias-usuario/001-Generaliddes/HU-GEN-04-consulta-parametros.md) · [HU-GEN-08-pivotgrid-visualizacion](../03-historias-usuario/001-Generaliddes/HU-GEN-08-pivotgrid-visualizacion.md) · [TR-GEN-04-consulta-parametros](../04-tareas/001-Generaliddes/TR-GEN-04-consulta-parametros.md) · [SPEC-001-04-configuracion-global](../05-open-spec/001-Generaliddes/SPEC-001-04-configuracion-global.md)

#### HU-101-005-inicializacion-cabecera

Cuando se comienza un nuevo comprobante, después de elegir el cliente, el control de selección de perfiles se debe inicializar con el valor INT del parámetro "CodPerfilPedidos"

*Procesado* → [HU-101-005-inicializacion-cabecera](../03-historias-usuario/101-PedidosWeb/HU-101-005-inicializacion-cabecera.md) · [TR-SPEC-101-10-pantalla-carga](../04-tareas/101-PedidosWeb/TR-SPEC-101-10-pantalla-carga.md) · [pantalla-carga-comprobante-ui.md](../02-producto/PedidosWeb/pantalla-carga-comprobante-ui.md) §5

#### HU-101-005-inicializacion-cabecera

Rediseñar estéticamente la pantalla conforme la imagen que se ve en `docs\02-producto\PedidosWeb\Diseño Carga Pedidos.png`

*Procesado* → [HU-101-005-inicializacion-cabecera](../03-historias-usuario/101-PedidosWeb/HU-101-005-inicializacion-cabecera.md) · [TR-SPEC-101-10-pantalla-carga](../04-tareas/101-PedidosWeb/TR-SPEC-101-10-pantalla-carga.md) · [pantalla-carga-comprobante-ui.md](../02-producto/PedidosWeb/pantalla-carga-comprobante-ui.md)

#### HU-101-009-grabar-pedido · HU-101-010-grabar-presupuesto

Cuando se graba un pedido o presupuesto, hay que verificar que se hayan completado todos estos controles, con un valor válido (qué exista en tabla correspondiente):
- Cliente
- Vendedor
- perfil
- condición venta
- transporte
- Dirección Entrega
- Lista de Precios
Además agregar estas validaciones : 
- que exista por lo menos un renglón en el detalle de artículos
- Si parámetro “NivelExtremo” es True, ese dato solo puede valer 0 ó 100.
- Si parámetro "Artículopreciocero" o "Articulossinprecio" es false, no puede haber registros con precio cero. 
- que el cliente tenga el atributo inhabilitado=FALSE (0).

*Procesado* → [HU-101-009-grabar-pedido](../03-historias-usuario/101-PedidosWeb/HU-101-009-grabar-pedido.md) · [HU-101-010-grabar-presupuesto](../03-historias-usuario/101-PedidosWeb/HU-101-010-grabar-presupuesto.md) · [TR-SPEC-101-04-services-pedidos](../04-tareas/101-PedidosWeb/TR-SPEC-101-04-services-pedidos.md) · `ComprobanteGrabacionValidator`


---

## Control de Calidad #6

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 17/06/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | Finalizado (Parte I) |
| **Entorno probado** | Local — Ankas_del_sur; artículos AB 0100, AC01 *, AC03 1000 |
| **Build / rama** | `v1.1.0-paq` working tree |

### Hallazgos

En el **listbox de artículos** de carga, el valor entre paréntesis (`disponibleNetoBase`) mostraba cantidades erróneas (p. ej. 10, 262, 55 — equivalentes a **impegnato web base**) en lugar del **disponible neto base** de la consulta de stock (p. ej. 1.126.520, 177.100, 745).

**Causa:** `ArticuloCargaLookupService` tomaba `stock`/`comprometido` de una fila `pq_pedidosweb_stock` cuyo `cod_articulo` = código base, en lugar de **SUM** sobre todas las presentaciones con la misma `articulos.base` (regla [consulta-stock.md](../02-producto/PedidosWeb/consulta-stock.md) §5).

### Errores encontrados - Mejoras solicitadas

#### HU-101-005-inicializacion-cabecera · HU-101-006-carga-renglones

a) `disponibleNetoBase` = `SUM(stock) − SUM(comprometido) − comprometido_base_web` agrupado por `articulos.base`.

b) Entre paréntesis en el ítem: **solo** `disponibleNetoBase` (no `comprometidoBaseWeb`).

c) Misma regla que consulta stock §5; implementación en `ArticuloCargaLookupService` (subconsulta `[bs]`, no join `stock.cod_articulo = a.base`).

*Procesado* → [pantalla-carga-comprobante-ui.md](../02-producto/PedidosWeb/pantalla-carga-comprobante-ui.md) §3.1 · [SPEC-101-10-pantalla-carga](../05-open-spec/101-PedidosWeb/SPEC-101-10-pantalla-carga.md) · [HU-101-005](../03-historias-usuario/101-PedidosWeb/HU-101-005-inicializacion-cabecera.md) · [TR-SPEC-101-10-pantalla-carga](../04-tareas/101-PedidosWeb/TR-SPEC-101-10-pantalla-carga.md) §7.4

---

## Control de Calidad #5

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 09/06/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | Finalizado (Parte I 11/06/2026) |
| **Entorno probado** | Local — PHPUnit CC PQ #5 + QA manual PQ |
| **Build / rama** | `v1.1.0` working tree |

### Hallazgos

Corrección en el **listbox de artículos** de la pantalla de **carga de pedidos**: el cálculo de disponible para el texto del ítem **no debe** consultar ni descontar cantidades de **pedidos ingresados** (`estado = 0` u otro agregado tipo `comprometido_web`). Aplica tanto al artículo como al artículo **base** (si existe).

**Comportamiento vigente a corregir:** `StockConsultaService::lookupDisponibilidadPorCodigos` y producto [pantalla-carga-comprobante-ui.md](../02-producto/PedidosWeb/pantalla-carga-comprobante-ui.md) §3.1 usan `disponible_neto = stock − comprometido − comprometido_web`. Esa regla permanece válida para la **consulta de stock**; en el lookup de carga debe usarse solo columnas de `pq_pedidosweb_stock`.

**Referencia producto:** [pantalla-carga-comprobante-ui.md](../02-producto/PedidosWeb/pantalla-carga-comprobante-ui.md) — combobox artículos, `GET /articulos`.

### Errores encontrados - Mejoras solicitadas

#### HU-101-005-inicializacion-cabecera · HU-101-006-carga-renglones

En el listbox/combobox de artículos de carga de pedidos:

a) **No** incluir en el disponible la búsqueda ni el descuento de pedidos ingresados para calcular disponibilidad — ni del artículo en sí, ni del artículo base.

b) Disponible artículo = `pq_pedidosweb_stock.stock` menos `pq_pedidosweb_stock.comprometido` (sin `comprometido_web` ni equivalente desde `pq_pedidosweb_pedidos` / `pq_pedidosweb_pedidosdetalle`).

c) Disponible artículo base (solo si el artículo posee `base` en `pq_pedidosweb_articulos`): misma fórmula sobre el stock del código base — `stock − comprometido` en `pq_pedidosweb_stock` del artículo base.

d) **Formato de cada ítem** en la lista:

| Parte | Contenido |
|-------|-----------|
| 1 | Código artículo |
| 2 | ` - ` |
| 3 | Descripción |
| 4 | ` - ` |
| 5 | Disponible artículo (resultado de b) |
| 6 | Entre paréntesis: disponible del artículo base (resultado de c), **solo si posee base** |

Ejemplo sin base: `ART001 - Tornillo M8 — Disp. 150,00`

Ejemplo con base: `ART002 - Kit ensamble — Disp. 80,00 (120,00)`

e) **Alcance:** solo lookup/browse de artículos en carga (`GET /articulos` sin `codigos`); no alterar la consulta de stock ni otros procesos que deban seguir usando disponible neto con pedidos web.

*Procesado* → [SPEC-101-10-pantalla-carga](../05-open-spec/101-PedidosWeb/SPEC-101-10-pantalla-carga.md) · [HU-101-005-inicializacion-cabecera](../03-historias-usuario/101-PedidosWeb/HU-101-005-inicializacion-cabecera.md) · [TR-SPEC-101-10-pantalla-carga](../04-tareas/101-PedidosWeb/TR-SPEC-101-10-pantalla-carga.md) — Parte I 11/06/2026

> **Nota histórica:** el ítem (c) pedía stock del código base aislado; **supersedido** por CC PQ #6 (17/06/2026) — agregado SUM por `base`. La fórmula de disponible artículo incluye `comprometido_web` (alineada con consulta stock §4); ver producto §3.1 vigente.

---

## Control de Calidad #4

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 10/06/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | Finalizado (Parte I 16/06/2026) |
| **Entorno probado** | Local — Vitest + E2E pivot informes + **QA manual PQ** (Parte F 11/06/2026) |
| **Build / rama** | `v1.1.0` working tree — Parte G 11/06/2026 |

### Hallazgos

Mejora solicitada: incorporar **vista pivot** (tabla dinámica) en los informes **Detalle de pedidos**, **Deudas**, **Cheques** y **Stock**, siguiendo la norma transversal [SPEC-001-08-pivots](../05-open-spec/001-Generaliddes/SPEC-001-08-pivots.md) (patrón ya validado en **Historial ventas**). El resto de consultas del portal (p. ej. Pedidos ingresados, pendientes, presupuestos) queda **fuera de alcance** en esta entrega.

**Dependencia documental:** SPEC-001-08 (B1 cerrado); infra transversal HU-GEN-08-* y TR-GEN-08-* a derivar en Parte G antes o en paralelo a la adopción en 101.

**Referencias producto vigentes:**

| Informe | Producto | Proceso UI / permiso |
|---------|----------|----------------------|
| Detalle de pedidos | [consulta-detalle-pedidos.md](../02-producto/PedidosWeb/consulta-detalle-pedidos.md) | `pw_detallepedidos` |
| Deudas | [consulta-deuda.md](../02-producto/PedidosWeb/consulta-deuda.md) | `pw_deuda` / `pw_deudaclientes` |
| Cheques | [consulta-cheques.md](../02-producto/PedidosWeb/consulta-cheques.md) | `pw_cheques` / `pw_consultacheques` |
| Stock | [consulta-stock.md](../02-producto/PedidosWeb/consulta-stock.md) | `pw_stock` / `pw_consultastock` |

### Errores encontrados - Mejoras solicitadas

#### HU-101-028-consulta-detalle-pedidos · HU-101-021-consulta-deuda · HU-101-022-consulta-cheques · HU-101-018-consulta-stock

Incorporar en cada informe listado la alternancia **grilla / pivot** según norma MONO (`pivots.md`, SPEC-001-08):

a) Vista inicial **grilla** (sin cambiar comportamiento operativo actual); toggle para pasar a **PivotGrid** DevExtreme cuando el usuario lo elija.

b) Consultas pivotables en estas cuatro pantallas: metadata en catálogo `pq_pivots_*` por `consulta_id` / proceso, con `pivotBase` útil según columnas de cada informe:

| Informe | Dimensiones sugeridas (pivotBase) | Métricas sugeridas |
|---------|-----------------------------------|--------------------|
| Detalle de pedidos | cliente, artículo, período | cantidad, importes, precio neto |
| Deudas | cliente, tipo comprobante, vencimiento | saldo |
| Cheques | cliente, banco, estado, vencimiento | importe |
| Stock | artículo, depósito (si aplica) | stock, comprometido, disponible neto |

c) Paridad GEN-03 en bloque pivot: diseños guardados (`pq_pivots_config`), plantilla inicial, Actualizar (`pivotRefresh`), export Excel básico y tabla dinámica — según [SPEC-001-08 / HU-GEN-08](../03-historias-usuario/001-Generaliddes/README.md).

d) **Fuera de alcance v1:** Pedidos ingresados, pedidos pendientes, presupuestos, historial ventas (ya adoptado como piloto transversal) y demás consultas SPEC-101-11; no habilitar pivot allí en este control salvo las cuatro anteriores.

e) Derivar como **update** (no reemplazar HU/TR base): SPEC-update slice 101 (adopción pivot informes), HU-update sobre HU-101-028, HU-101-021, HU-101-022 y HU-101-018; TR-update sobre TR-SPEC-101-07 / TR-SPEC-101-11; referenciar SPEC-001-08 y contexto `_mono/pivots/`.

*Procesado* → [SPEC-101-11-consultas-ui](../05-open-spec/101-PedidosWeb/SPEC-101-11-consultas-ui.md) · [HU-101-028](../03-historias-usuario/101-PedidosWeb/HU-101-028-consulta-detalle-pedidos.md) · [HU-101-021](../03-historias-usuario/101-PedidosWeb/HU-101-021-consulta-deuda.md) · [HU-101-022](../03-historias-usuario/101-PedidosWeb/HU-101-022-consulta-cheques.md) · [HU-101-018](../03-historias-usuario/101-PedidosWeb/HU-101-018-consulta-stock.md) · [TR-SPEC-101-11-consultas-ui](../04-tareas/101-PedidosWeb/TR-SPEC-101-11-consultas-ui.md) — Parte G 11/06/2026 · **Parte I 16/06/2026**

---

## Control de Calidad #3

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 09/06/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | Finalizado (Parte I 09/06/2026) |
| **Entorno probado** | Local — Vitest + Playwright E2E + PHPUnit + **QA manual PQ** (09/06/2026) |
| **Build / rama** | `v1.1.0` working tree |

### Hallazgos

Registrar cada ítem bajo la HU correspondiente (`### HU-XXX-slug`) o como bullet con contexto suficiente para derivar HU en Parte G.

### Errores encontrados - Mejoras solicitadas

#### Regla General UI

Mientras se está completando la lista de un listbox/combobox, que aparezca un cartel en tamaño pequeño "cargando..." y bloquear el acceso a esa lista hasta que finalice el proceso.

*Procesado* → [SPEC-001-01-experiencia-base.md](../05-open-spec/001-Generaliddes/SPEC-001-01-experiencia-base.md) · [HU-GEN-01-shell-layout.md](../03-historias-usuario/001-Generaliddes/HU-GEN-01-shell-layout.md) · [TR-GEN-01-shell-layout.md](../04-tareas/001-Generaliddes/TR-GEN-01-shell-layout.md) — Parte I 09/06/2026

#### Regla General Plantillas Grillas (Layouts)

Cuando se guarda un modelo, no se están guardando las totalizaciones definidas en el footer.

*Procesado* → [SPEC-001-03-ui-transversal.md](../05-open-spec/001-Generaliddes/SPEC-001-03-ui-transversal.md) · [HU-GEN-03-layouts-grilla.md](../03-historias-usuario/001-Generaliddes/HU-GEN-03-layouts-grilla.md) · [TR-GEN-03-layouts-grilla.md](../04-tareas/001-Generaliddes/TR-GEN-03-layouts-grilla.md) — Parte I 09/06/2026

#### Listas/Combobox : general

Si es factible, que si al escribir un texto para búsqueda encuentra un solo item, ya lo coloque directamente como resultado.

*Procesado* → [SPEC-001-01-experiencia-base.md](../05-open-spec/001-Generaliddes/SPEC-001-01-experiencia-base.md) · [HU-GEN-01-shell-layout.md](../03-historias-usuario/001-Generaliddes/HU-GEN-01-shell-layout.md) — Parte I 09/06/2026

#### HU-101-005-inicializacion-cabecera

a) aplicar el punto anterior en la lista de clientes.
b) Analizar la posibilidad de optimizar tiempos para completar la lista de clientes
c) Analizar la posibilidad de optimizar tiempos para completar la lista de artículos, que demora mucho más que la de clientes
d) Analizar la posibilidad de optimizar tiempos para el recálculo de precios de los artículos en la grilla cuando se cambia la lista de precios.
e) Lista de artículos: que muestre también el código (separar con " - " con la descripción)

*Procesado* → [SPEC-101-10-pantalla-carga.md](../05-open-spec/101-PedidosWeb/SPEC-101-10-pantalla-carga.md) · [HU-101-005-inicializacion-cabecera.md](../03-historias-usuario/101-PedidosWeb/HU-101-005-inicializacion-cabecera.md) · [TR-SPEC-101-10-pantalla-carga.md](../04-tareas/101-PedidosWeb/TR-SPEC-101-10-pantalla-carga.md) — Parte I 09/06/2026

#### Consulta de Parámetros

La columna "Valor" que muestre título y datos centralizado.

*Procesado* → [SPEC-001-04-configuracion-global.md](../05-open-spec/001-Generaliddes/SPEC-001-04-configuracion-global.md) · [HU-GEN-04-consulta-parametros.md](../03-historias-usuario/001-Generaliddes/HU-GEN-04-consulta-parametros.md) · [TR-GEN-04-consulta-parametros.md](../04-tareas/001-Generaliddes/TR-GEN-04-consulta-parametros.md) — Parte I 09/06/2026

---

## Control de Calidad #2

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 05/06/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | Finalizado (Parte I 09/06/2026) |
| **Entorno probado** | Local — QA manual PQ (Excel + reset plantilla) |
| **Build / rama** | v1.1.0-paq |

### Hallazgos

Registrar cada ítem bajo la HU correspondiente (`### HU-XXX-slug`) o como bullet con contexto suficiente para derivar HU en Parte G.

### Errores encontrados - Mejoras solicitadas

#### HU-GEN-03-layouts-grilla

a) en la descripción de los layouts a seleccionar, destacar de algún modo los que son propios por ej: colocando " (*)" al terminar la descripción.
b) que la opción "plantilla del sistema" presente la grilla original provista por el sistema, considerar que cualquier cambio que se haga sobre la misma, el botón "Guardar" se debe comportar como "Guardar como..." (no alterar la plantilla base).
c) Que estos puntos a) y b) se agregue a las reglas de especificación standard de layouts-grilla.

*Procesado* → [HU-GEN-03-layouts-grilla.md](../03-historias-usuario/001-Generaliddes/HU-GEN-03-layouts-grilla.md) · [TR-GEN-03-layouts-grilla.md](../04-tareas/001-Generaliddes/TR-GEN-03-layouts-grilla.md) — Parte I 09/06/2026

#### HU-GEN-03-exportaciones

a) en la exportación a Excel en modo "Formateado", No se visualiza ninguna diferencia con la básica. Debería respetarse : 
Fecha : Formato fecha según i18n
Entero : Numérico sin decimales
Decimales : Númerico según decimales del campo (si no se puede determinar, 2 decimales)
booleanos : VERDADERO o FALSO 
Titulos resaltados, y si es factible con cambio de color (BackColor tonalidad Gris)
Totalizar columnas numéricas y decimales
b) Que se agreguen estas definiciones a las reglas de especificación standard de layouts-grilla.

*Procesado* → [HU-GEN-03-exportaciones.md](../03-historias-usuario/001-Generaliddes/HU-GEN-03-exportaciones.md) · [TR-GEN-03-exportaciones.md](../04-tareas/001-Generaliddes/TR-GEN-03-exportaciones.md) — Parte I 09/06/2026

---

## Control de Calidad #1

### Referencia del control

| Campo | Valor |
|-------|--------|
| **Fecha** | 04/06/2026 |
| **Responsable** | Pablo Quarracino (PQ) |
| **Estado** | Finalizado (Parte I 09/06/2026) |
| **Entorno probado** | *(completar: local / staging / producción)* |
| **Build / rama** | *(completar si aplica)* |

### Hallazgos

Registrar cada ítem bajo la HU correspondiente (`### HU-XXX-slug`) o como bullet con contexto suficiente para derivar HU en Parte G.

### Errores encontrados - Mejoras solicitadas

#### HU-GEN-02-expiracion-inactividad

Está considerando el tiempo de expiración desde que inició la sesión, en lugar de considerar desde la ultima acción del usuario (o hay alguna acción que no se está considerando)

*Procesado* → *Unificado Parte I 09/06/2026* → [HU-GEN-02-expiracion-inactividad.md](../03-historias-usuario/001-Generaliddes/HU-GEN-02-expiracion-inactividad.md)

#### HU-101-004-seleccion-cliente

Agregar en la descripción, además de la razón social, el nombre de fantasía y el código de cliente (entre paréntesis).
Formato: `(codigo) {razonSocial} - {nombreFantasia}`
Habilitar opción de ordenamiento: código, razón social o nombre fantasía.

*Procesado* → *Unificado Parte I 09/06/2026* → [HU-101-004-seleccion-cliente.md](../03-historias-usuario/101-PedidosWeb/HU-101-004-seleccion-cliente.md)

#### HU-101-005-inicializacion-cabecera

a) Que la tercera bonificación admita negativos: rango admitido -99.99 a 99.99
b) Agregar en la grilla de renglones el "precio neto unitario" (ver punto anterior).
c) Al cambiar precio de lista o alguna bonificación → recalcular los precios e importes si ya hay renglones ingresados en el detalle

*Procesado* → *Unificado Parte I 09/06/2026* → [HU-101-005-inicializacion-cabecera.md](../03-historias-usuario/101-PedidosWeb/HU-101-005-inicializacion-cabecera.md)

#### HU-101-006-carga-renglones

a) Búsqueda artículos: no incluir artículos BASE (`pq_pedidosweb_articulos.usa_esc = 'B'`)
b) Agregar "precio neto unitario", no editable, que sea el precio de lista menos el descuento renglón y el descuento cabecera.
NOTA: Persistir en el campo existente `pq_pedidosweb_pedidosdetalle.precio_neto` (no requiere nuevo atributo en BD).

*Procesado* → *Unificado Parte I 09/06/2026* → [HU-101-006-carga-renglones.md](../03-historias-usuario/101-PedidosWeb/HU-101-006-carga-renglones.md) · [SPEC-101-10](../05-open-spec/101-PedidosWeb/SPEC-101-10-pantalla-carga.md) · [TR-SPEC-101-10](../04-tareas/101-PedidosWeb/TR-SPEC-101-10-pantalla-carga.md)

#### Consultas (HU-101-015, HU-101-016, HU-101-017, HU-101-028)

a) Incluir el nombre comercial del cliente como columna nueva
b) Revisar el formato fecha del título "Fecha Ultimo Proceso": `dd/MM/yyyy HH:mm`, respetando i18n, sin segundos ni milésimas
c) Agregar un icono "Actualizar" que refresque la información de la grilla

*Procesado* → *Unificado Parte I 09/06/2026* → HU-101-015/016/017/028 + [SPEC-101-07](../05-open-spec/101-PedidosWeb/SPEC-101-07-consultas-api.md) / [SPEC-101-11](../05-open-spec/101-PedidosWeb/SPEC-101-11-consultas-ui.md)

#### HU-101-017-consulta-pedidos-pendientes

Agregar el icono "Copiar" como se encuentra en "Pedidos Ingresados" y "Presupuestos Ingresados"

*Procesado* → *Unificado Parte I 09/06/2026* → [HU-101-017-consulta-pedidos-pendientes.md](../03-historias-usuario/101-PedidosWeb/HU-101-017-consulta-pedidos-pendientes.md)

#### HU-101-028-consulta-detalle-pedidos

a) Mostrar columna **Precio neto unitario** mapeada a `precio_neto` (ver punto más arriba). Solo afecta HU-101-028

*Procesado* → *Unificado Parte I 09/06/2026* → [HU-101-028-consulta-detalle-pedidos.md](../03-historias-usuario/101-PedidosWeb/HU-101-028-consulta-detalle-pedidos.md)

#### HU-101-019-mail-grabar

a) Incluir en los renglones del mail **Precio neto unitario** desde `precio_neto` (ver punto más arriba)
b) Está imprimiendo el "importe neto" sin los descuentos
c) Está imprimiendo el "importe bruto" sin los descuentos

*Procesado* → *Unificado Parte I 09/06/2026* → [HU-101-019-mail-grabar.md](../03-historias-usuario/101-PedidosWeb/HU-101-019-mail-grabar.md) · [SPEC-101-13](../05-open-spec/101-PedidosWeb/SPEC-101-13-mails.md)

#### HU-101-025-dashboard

a) En los dashboard existentes, que además de cantidad de comprobantes e importe total, muestre cantidad de unidades (suma de `pq_pedidosweb_pedidosdetalle.cantidad`)
b) Agregar un nuevo dashboard mensual con los mismos datos, considerando estados 0, 1, 2, 3, 98 y 99

*Procesado* → *Unificado Parte I 09/06/2026* → [HU-101-025-dashboard.md](../03-historias-usuario/101-PedidosWeb/HU-101-025-dashboard.md) · [SPEC-101-14](../05-open-spec/101-PedidosWeb/SPEC-101-14-dashboard.md)

---

## Referencias

- Dispatcher Parte G/H/I: [`.cursor/rules/base/00-arquitectura/01-prompts-programados-dispatcher.md`](../../.cursor/rules/base/00-arquitectura/01-prompts-programados-dispatcher.md)
- Estados HU/TR: [`.cursor/rules/base/00-arquitectura/07-estado-hu-tr.md`](../../.cursor/rules/base/00-arquitectura/07-estado-hu-tr.md)
- Gobernanza SPEC-update: [`.cursor/rules/base/00-arquitectura/08-open-spec-gobernanza.md`](../../.cursor/rules/base/00-arquitectura/08-open-spec-gobernanza.md)
