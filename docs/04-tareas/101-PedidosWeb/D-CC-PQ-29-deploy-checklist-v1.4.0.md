# Checklist deploy — CC #29 en release `v1.4.0` (PedidosWeb)

Usar en **Preview (Forge)** y **producción** al promover la rama que incluye slices **A–F** del CC #29 (migraciones SP hasta **280000**; slices **E–F** sin migración nueva).

Jira: [PIAPEDWEB-68](https://paqsystems.atlassian.net/browse/PIAPEDWEB-68)

## Pre-requisitos

- [ ] Backup BD empresa / diccionario según runbook GEN-13 del sitio.
- [ ] `CLOUDSMITH_READ_TOKEN` en entorno Forge/Vercel (sin cambios de pin obligatorios por CC29 salvo release acordado).
- [ ] `backend/.env`: `DB_*` apunta a la base correcta; **no** ejecutar bootstrap destructivo en bases ERP compartidas.

## 1) Código y artefactos

- [x] Merge PR a `develop` (PR #91, 06/12/2026) y tag/release `v1.4.0` cuando corresponda promoción.
- [ ] Manifiesto instalación: `backend/database/manifest/pedidosweb-1.3.18-beta.49.json` (pin `paqsuite/laravel-core` alineado al FE `@paqsuite/react-core` 2.4.30-beta.52).

## 2) SQL Server — migraciones deploy SP (orden)

Ejecutar en el host de la **BD empresa** (y diccionario si aplica el pipeline del producto):

```powershell
cd backend
php artisan migrate --force
```

Migraciones CC #29 **2026_12_05_*** (crean/alteran SP; no DDL de tablas de negocio nuevas):

| Migración | Familia |
|-----------|---------|
| `090000` | Columnas ERP `razon_soci` + `leyenda_1..5` en `pq_pedidosweb_clientes` |
| `165000` | SP parámetros (`parametros_list` / cabecera + umbral dashboard) |
| `100000` | Visibilidad clientes |
| `110000`–`160000` | Consultas (deuda, cheques, historial, stock, comprobante, detalle pedidos) |
| `170000` | Catálogos carga (perfiles, condventa, transportes, listas, direcciones) |
| `180000` | Cabecera inicial cliente |
| `190000` | Validación refs grabación cabecera |
| `200000` | Lectura pedido cabecera/detalle |
| `210000` | Escritura pedido cabecera/detalle |
| `220000` | Aux pedido (`nro_visible`, cierre presupuesto) |
| `230000` | Artículo lookup unitario |
| `240000` | Artículo carga lookup (búsqueda paginada) |
| `250000` | Cliente + direcciones |
| `260000` | Búsqueda clientes visibles (asistente) |
| `270000` | Dashboard operativo (KPI, top cliente, mes en curso) |
| `280000` | API visibilidad (clientes, contactos, comprobante, resumen legacy) |

- [ ] `php artisan migrate --force` sin errores.
- [ ] Opcional GEN-34: `php artisan paqsuite:installation:update --cliente={cliente} --proyecto={proyecto} --non-interactive` si el runbook del sitio lo exige tras merge.
- [ ] `php artisan paqsuite:installation:status --cliente={cliente} --proyecto={proyecto}` OK.

## 3) Verificación SP en SQL (muestra)

Comprobar que existan (ajustar nombres si el esquema no es `dbo`):

```sql
SELECT name FROM sys.procedures
WHERE name LIKE 'pq_sp_pedidosweb_%'
ORDER BY name;
```

Mínimo post–C-4: `pq_sp_pedidosweb_visible_clientes_search`, `pq_sp_pedidosweb_cliente_get`, `pq_sp_pedidosweb_articulo_carga_lookup_list`, `pq_sp_pedidosweb_pedido_cabecera_replace`, etc.

## 4) Variables `.env`

- [ ] Sin variables nuevas obligatorias introducidas por CC29 slices A–C.
- [ ] Revisar flags existentes de instalación / lectura ERP si el deploy es MULTI o gateway.

## 5) Smoke funcional (manual, 10–15 min)

| # | Área | Acción |
|---|------|--------|
| 1 | Auth | Login tenant + health `GET /api/v1/health` |
| 2 | Consultas | Abrir **una** consulta migrada (p. ej. stock o deuda) con paginación |
| 3 | Carga | Iniciar comprobante: cabecera inicial cliente carga OK |
| 4 | Carga | Búsqueda artículos (browse + al menos un código puntual) |
| 5 | Carga | Grabar borrador o pedido de prueba en entorno no productivo |
| 6 | Visibilidad | Usuario vendedor ve solo clientes permitidos |
| 7 | Asistente | Buscar cliente y setear transporte/condición en turno de carga |

**Smoke §5:** **OK** 06/12/2026 — validación manual PQ (entorno local, tenant `demo`).

## 6) Tests automatizados (opcional en servidor)

En CI o máquina con BD de prueba y SP desplegados:

```text
php artisan test --filter=BusinessAccessAuditScannerTest
php artisan test --filter=PedidosWebSp
php artisan test --filter=PedidoRepositoryIntegrationTest
```

## 7) Pendiente explícito (no bloquea deploy slices A–C)

- [ ] **Gateway agente** para `pq_pedidosweb_*`: gap documentado; instalaciones con `agent_id`+`client_id` siguen sin paridad hasta contrato Framework/Agente.
- [x] Slice **F** (GEN adoptado) — código en `v1.4.0`; evidencia [D slice F](D-CC-PQ-29-slice-F-gen-adoptado.md).
- [x] **Smokes** finales CC #29 — manual PQ 06/12/2026 (local); Preview Forge opcional en promoción.
- [x] Slice **E** integración — adapters SP consolidados; sin migración nueva.
- [ ] **Gateway agente** para `pq_pedidosweb_*` en instalaciones con agente (paridad runtime).

## Rollback

- No hay `down()` en migraciones deploy SP: rollback = redeploy versión anterior del **código** + restaurar backup BD si un SP defectuoso afectó datos (los SP son reemplazables con `CREATE OR ALTER` en hotfix).