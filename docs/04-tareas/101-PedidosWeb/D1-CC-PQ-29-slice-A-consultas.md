# Plan de implementación — CC #29 slice A — Consultas

Jira: [PIAPEDWEB-68](https://paqsystems.atlassian.net/browse/PIAPEDWEB-68)

| Campo | Valor |
|-------|--------|
| **TR** | [TR-SPEC-101-27-cc29-acceso-sp-agente](TR-SPEC-101-27-cc29-acceso-sp-agente.md) § slice A |
| **HU** | [HU-101-064-adopcion-audit-sp-gateway-cc29](../../03-historias-usuario/101-PedidosWeb/HU-101-064-adopcion-audit-sp-gateway-cc29.md) |
| **SPEC** | [SPEC-101-27-adopcion-sdk-framework](../../05-open-spec/101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) § CC #29 |
| **D1 base** | [D1-PLAN-CC-PQ-29](D1-PLAN-CC-PQ-29.md) |
| **Piloto previo** | [D-CC-PQ-29-slice-log-integracion-sp](D-CC-PQ-29-slice-log-integracion-sp.md) (patrón repo + migración deploy) |
| **Estado** | **D A-0 + A-1 + A-2 hechos** — 05/12/2026 · A-3…A-6 pendientes |

## Alcance entendido

Migrar **solo lectura** de las consultas de dominio listadas en la TR (slice A) desde
Query Builder / Eloquent a **adapters SP** (`PedidosWebSpCaller`), conservando
respuestas API, paginación, `metadata`, visibilidad comercial y reglas de negocio
documentadas en `docs/02-producto/PedidosWeb/consulta-*.md`.

**Incluye**

- Servicios dedicados: `StockConsultaService`, `DeudaConsultaService`,
  `ChequesConsultaService`, `HistorialVentasConsultaService`,
  `DetallePedidosConsultaService`.
- Listados de comprobantes en `ConsultaListadoService`
  (`pedidosIngresados`, `pedidosPendientes`, `presupuestos`) y delegaciones
  `stock` / `deuda` / `cheques` / `historialVentas`.
- SP transversal de **visibilidad de clientes** equivalente a
  `VisibleClientsResolver` + guard opcional `PedidosWebVisibilityGuard` en PHP.

**No incluye (otros slices CC #29)**

- Carga (`PedidoService`, …) — slice B.
- `ConsultaRepository` / `ConsultaRepositoryInterface` (Eloquent auxiliar, hoy
  **inyectado pero no usado** en `ConsultaListadoService`) — limpiar o migrar en
  slice C si el asistente lo reutiliza.
- Dashboard, catálogos carga, integración maestros — slices D/E.
- Gateway agente operativo — **gap Framework** (ver § Gateway).

## Fuentes leídas

- SPEC / HU / TR arriba.
- Producto: `consulta-stock.md`, `consulta-deuda.md`, `consulta-cheques.md`,
  `consulta-historial-ventas.md`, `consulta-comprobantes-cabecera.md`,
  `consulta-detalle-pedidos.md`, `patron-acceso-login-comercial.md`.
- Código: servicios en `app/Services/PedidosWeb/*Consulta*`,
  `ConsultaListadoService`, `VisibleClientsResolver`, `PedidosWebSchemaBootstrap`.
- Patrón piloto: `PedidosWebSpLogIntegracionRepository`, migración deploy SP.

## Decisiones D1 (slice A)

| ID | Decisión |
|----|----------|
| **A-01** | Misma firma lógica SP para sqlsrv; tests usan fallback sqlite en `PedidosWebSpCaller` solo donde el costo de replicar SQL sea aceptable (listados simples). Stock complejo: priorizar sqlsrv + skip en CI si SP ausente. |
| **A-02** | Visibilidad: SP `pq_sp_pedidosweb_visible_clientes_for_user` con `@user_id`; filtros con `EXISTS` / `INNER JOIN` a ese universo — **prohibido** `whereIn` desde PHP con listas runtime (regla BASE 77). |
| **A-03** | Si el request trae `cod_cliente`, PHP sigue llamando `PedidosWebVisibilityGuard::ensureCodClienteVisible` **antes** del SP; el SP recibe `@cod_cliente` opcional acotado. |
| **A-04** | Columnas ERP vs legacy (deuda/cheques): la detección equivalente a `PedidosWebSchemaBootstrap` vive **dentro del SP** (SQL dinámico acotado o ramas `IF COL_LENGTH`), no nombres de columna enviados desde PHP. |
| **A-05** | Flags UI (`puedeEditar`, `puedeEliminar`, `puedeCopiar`, …) y permisos `VisibilityPermissionGuard` **permanecen en PHP** tras obtener filas del SP; el contrato SP entrega datos de negocio/cabecera. |
| **A-06** | `metadata.fecha_proceso` (y `dias_ventas_detalladas` en historial): el SP devuelve columna agregada o segunda consulta mínima; el service arma el mismo objeto `metadata` que hoy. |
| **A-07** | Gateway: **no inventar** `operation` agente; registrar gap; adapter local sqlsrv en D; DualPath/gateway cuando Framework publique contrato. |

## Contratos SP — tabla maestra (TR §4)

Scripts bajo `backend/database/sp/` (un archivo por familia o subfamilia). Deploy vía
migración idempotente sqlsrv (patrón `2026_12_04_100000_deploy_pedidosweb_log_integracion_sp.php`).

### Transversal — visibilidad

| SP | Parámetros | Resultset | Notas |
|----|------------|-----------|--------|
| `pq_sp_pedidosweb_visible_clientes_for_user` | `@user_id BIGINT` | `cod_client NVARCHAR(...)` | Resuelve `users.codigo` → `pq_pedidosweb_login` → cliente **o** vendedor; supervisor = todos los clientes; cliente = un `cod_client`; vendedor = `cod_vended` en clientes. Si perfil ambiguo/ausente: `RAISERROR` / código que PHP mapea a `auth.noCommercialProfile` (403). `WITH (NOLOCK)` en lecturas. |

### A-1 — Deuda

| SP | Parámetros | Resultset |
|----|------------|-----------|
| `pq_sp_pedidosweb_deuda_list` | `@user_id`, `@cod_cliente NULL`, `@page`, `@page_size` | `total` (window), columnas API de deuda + `razon_social`, orden `fecha_vto DESC`, `cod_cliente` |
| `pq_sp_pedidosweb_deuda_metadata` | — (o columna en list) | `MAX(fecha_proceso)` |

Fuente negocio: `consulta-deuda.md`. Join clientes para razón social.

### A-2 — Cheques

| SP | Parámetros | Resultset |
|----|------------|-----------|
| `pq_sp_pedidosweb_cheques_list` | `@user_id`, `@cod_cliente NULL`, `@page`, `@page_size` | Paginado; filtro negocio §17.5 (`En cartera` OR `fecha >= hoy`); join nombre cliente |

### A-3 — Historial ventas

| SP | Parámetros | Resultset |
|----|------------|-----------|
| `pq_sp_pedidosweb_historial_ventas_list` | `@user_id`, `@cod_cliente NULL`, `@fecha_desde DATE NULL`, `@fecha_hasta DATE NULL`, `@dias INT`, `@page`, `@page_size` | Columnas export ERP en `HistorialVentasConsultaService::mapRow`; rango fechas con `CAST(fecha_emi AS date)` como hoy |

`@dias` lo sigue resolviendo PHP desde parámetro `DiasVentasDetalladas` hasta existir SP de parámetros 100 % en gateway.

### A-4 — Stock

| SP | Parámetros | Resultset |
|----|------------|-----------|
| `pq_sp_pedidosweb_stock_list` | `@q NVARCHAR NULL`, `@incluir_comprometido_web BIT`, `@page`, `@page_size` | Equivalente a `buildStockQuery` + `mapRow` (incl. base artículo) |
| `pq_sp_pedidosweb_stock_disponibilidad_lookup` | `@codigos_json NVARCHAR(MAX)`, `@incluir_comprometido_web BIT` | Filas por `cod_articulo`; JSON array acotado (líneas de pedido / refresh UI), **no** `whereIn` masivo desde PHP |

Sin `@user_id` (consulta sin filtro cliente — `consulta-stock.md`).

### A-5 — Comprobantes (cabecera)

| SP | Parámetros | Resultset |
|----|------------|-----------|
| `pq_sp_pedidosweb_comprobante_list` | `@user_id`, `@listado NVARCHAR(32)` (`ingresados`\|`pendientes`\|`presupuesto`), `@estado INT NULL` (presupuesto), `@cod_cliente NULL`, `@page`, `@page_size` | Columnas necesarias para `mapComprobanteItem` (cabecera + ids FK maestros); relaciones presupuesto cierre vía JOIN o segundo resultset documentado en ficha |

PHP conserva `with`/eager de maestros **o** SP devuelve descripciones ya joinadas — **decisión en D**: preferir SP con joins a catálogos `pq_pedidosweb_*` para no reintroducir Eloquent en listado.

### A-6 — Detalle pedidos

| SP | Parámetros | Resultset |
|----|------------|-----------|
| `pq_sp_pedidosweb_detalle_pedidos_list` | `@user_id`, `@cod_cliente NULL`, `@cod_pedido NULL`, `@estado INT NULL`, `@page`, `@page_size` | Join cabecera + detalle; columnas detalle + campos cabecera para mapper actual |

## Adapters PHP (Backend)

| Componente | Rol |
|------------|-----|
| `PedidosWebSpDeudaConsultaRepository` (y análogos cheques/historial/stock/comprobante/detalle) | Llama SP, mapea filas → arrays actuales |
| `PedidosWebSpVisibleClientsSupport` (opcional) | Encapsula llamada visibility SP si hace falta fuera de listados |
| Servicios `*ConsultaService` / `ConsultaListadoService` | Orquestación, guards, permisos flags, envelope — **sin** `DB::table` / `Model::query` de negocio |
| `PedidosWebGenCapabilitiesServiceProvider` | `singleton()` de cada repo |
| Migraciones `deploy_*_sp.php` | Una por script o agrupada por oleada de sub-slice |

## Impacto esperado

### Base de datos

- Solo `CREATE OR ALTER PROCEDURE` + migraciones deploy; **sin** DROP/TRUNCate.
- Documentar fichas en este archivo antes de cada sub-slice D.
- Manifiesto host: regenerar `generate-pedidosweb-host-manifest.php` si se añaden migraciones.

### Backend

- Sustitución progresiva de builders por repos SP.
- `BusinessAccessAuditScanner` debe dejar de listar servicios migrados como `review`.

### Frontend web / mobile

- **Sin cambios** de contrato JSON salvo bugfix involuntario; mismas rutas y grillas/kardex.

### Tests

| Tipo | Qué |
|------|-----|
| Unit | Repos + mappers; servicios con container; scanner sin `review` en archivos migrados |
| Integración | Feature API consultas existentes; skip si SP no desplegado (patrón export comprobantes) |
| Regresión | `StockConsultaServiceTest`, `DeudaConsultaServiceTest`, etc. — actualizar a container / skip |

### Documentación

- Actualizar `D-CC-PQ-29-slice-A-*.md` por sub-slice al cerrar D.
- Gaps gateway en matriz TR § gateway (abajo).

### DevOps

- Forge/instalación: `migrate` despliega SP en sqlsrv; smoke una consulta por familia migrada.

## Gateway — matriz de gaps

| Familia SP | Operación gateway Framework | Estado D1 |
|------------|-----------------------------|-----------|
| `pq_sp_pedidosweb_visible_clientes_*` | — | **Gap** — solo SQL local |
| `pq_sp_pedidosweb_deuda_*` | — | **Gap** |
| `pq_sp_pedidosweb_cheques_*` | — | **Gap** |
| `pq_sp_pedidosweb_historial_ventas_*` | — | **Gap** |
| `pq_sp_pedidosweb_stock_*` | — | **Gap** |
| `pq_sp_pedidosweb_comprobante_*` | — | **Gap** |
| `pq_sp_pedidosweb_detalle_pedidos_*` | — | **Gap** |

Instalaciones con `agent_id` + `client_id`: **no declarar** CC #29 cerrado hasta que Framework documente operaciones equivalentes o política de producto exceptúe dominio (hoy **no** exceptuado en TR).

## Orden de trabajo (sub-slices D)

1. **A-0** — SP visibilidad + tests (subconsulta usada por los demás).
2. **A-1** — Deuda (plantilla list + metadata + visibilidad).
3. **A-2** — Cheques.
4. **A-3** — Historial ventas.
5. **A-4** — Stock (list + lookup JSON; el más costoso en SQL).
6. **A-5** — Comprobantes listados (`ConsultaListadoService`).
7. **A-6** — Detalle pedidos.
8. **A-7** — Eliminar o migrar `ConsultaRepository` Eloquent si sigue sin uso; binding tests.

Cada sub-slice = commit(s) separado(s): SP + repo + service + migración + tests + línea en inventario.

## Riesgos

| Riesgo | Mitigación |
|--------|------------|
| SQL stock/comprobantes muy largo | Sub-slices; revisar plan con diff SP antes de merge |
| Paridad ERP/legacy en SP | Tests contra base con columnas ERP (Ankas); sqlite solo smoke acotado |
| Gateway ausente en prod agente | Gap explícito; no fake “compatible agente” |
| `whereIn` en lookup stock actual | Reemplazar por SP JSON/TVP acotado (A-04) |
| Permisos/comprobantes | Mantener lógica PHP; no mover a SP sin HU |

## Tests a ejecutar (por oleada)

```text
php artisan test --filter=DeudaConsultaServiceTest
php artisan test --filter=ChequesConsultaServiceTest
php artisan test --filter=HistorialVentasConsultaServiceTest
php artisan test --filter=StockConsultaServiceTest
php artisan test --filter=ConsultaListadoServiceTest
php artisan test --filter=DetallePedidosConsultaServiceTest
php artisan test --filter=BusinessAccessAuditScannerTest
# Feature (si existen):
php artisan test --filter=Consulta
```

## Dudas / bloqueos

| # | Tema | Acción |
|---|------|--------|
| 1 | ¿Comprobantes: SP devuelve todas las descripciones de maestros o PHP hidrata con cache? | **D default:** joins en SP para cumplir regla 74 en listado. |
| 2 | ¿Un solo archivo SQL `consultas_core.sql` vs varios? | **D default:** un archivo por sub-slice (deuda, cheques, …) + visibilidad. |
| 3 | Operación gateway Framework | Esperar SPEC Framework; no bloquea D local sqlsrv. |

## Confirmación de alcance

- **Sin cambio funcional** fuera de SPEC/HU/TR: **Sí** — mismo JSON, mismos filtros y visibilidad; solo capa de acceso a datos.
- **Sin ampliación** a slice B/C/D en este plan: **Sí**.