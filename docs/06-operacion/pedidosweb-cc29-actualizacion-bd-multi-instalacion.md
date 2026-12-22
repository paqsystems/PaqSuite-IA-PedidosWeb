# PedidosWeb CC #29 — actualización de BD en multi-instalación (preview → producción)

Documento para operaciones al promover **v1.4.0+ / CC #29** cuando el backend corre en **`PAQSUITE_DEPLOY_MODE=multi_instalacion`**: cada tenant (`EMPRESAS_CONEXION`) tiene su **propia base**; el `migrate` del deploy sobre la BD default **no alcanza** a los tenants.

## Resumen ejecutivo

| Problema observado (preview Quento) | Causa | Corrección |
|-----------------------------------|--------|------------|
| Login OK, **sin clientes** | Tenant sin SP `visible_clientes_*` (migrate cortado) | `installation:update` por tenant + backfill menús |
| **Selector clientes OK**, falla al elegir cliente | Falta SP `pq_sp_pedidosweb_parametros_list` | Migración `2026_12_05_165000_deploy_pedidosweb_parametros_sp` + `installation:update` |
| **Dashboard** error | Mismos SP / parámetros / migrate incompleto en tenant | Idem + verificar `270000` dashboard |
| `installation:update` aborta al 15/121 | `pq_menus.label_key` / `labelKey` NULL | Script `backend/scripts/forge/backfill-pq-menus-label-keys.php` **antes** del update |

## Entornos

- **Backend multi:** `pedidosweb-paqsystems-dev.on-forge.com` (preview) / prod 2026 cuando aplique.
- **Diccionario:** `PAQSYSTEMS.EMPRESAS_CONEXION` (`proyecto=pedidosweb`, `cliente` = `QUENTO`, `DEV`, `DEMO`, …).
- **Lab preview URL:** `https://pedidosweb-dev.paqsystems.com?cliente=quento` (tenant `QUENTO`). Para piloto interno: `?cliente=dev` (**no** `desarrollo` → no hay fila `DESARROLLO` en RDS).

## Orden obligatorio por cada tenant activo

Sustituir `{CLIENTE}` por código **exacto** de `EMPRESAS_CONEXION` (ej. `QUENTO`, `DEV`, `DEMO`).

### 1) Backfill menús (solo si el tenant es ERP legacy con `pq_menus` viejos)

Ejecutar **con la conexión apuntando a la BD del tenant** (vía `installation:update` loop o consola con reapunte manual):

```bash
cd backend
php scripts/forge/backfill-pq-menus-label-keys.php
```

Salida esperada: `label_key backfill rows: N`, `labelKey backfill rows: M`, `OK`.

### 2) Actualización GEN-34 del tenant

```bash
php artisan config:clear
php artisan paqsuite:installation:update \
  --cliente={CLIENTE} \
  --proyecto=pedidosweb \
  --non-interactive
```

Debe terminar: `completed (121/121 steps completed)` (el total puede variar con el manifiesto; lo crítico es **sin** `Retryable`/`Failed`).

### 3) Migraciones host en BD default (Forge)

Solo la BD del sitio (suele ser `PAQSYSTEMS` o la del deploy); **no sustituye** el paso 2:

```bash
php artisan migrate --force
```

### 4) Columnas ERP legacy en `pq_pedidosweb_clientes` (si migrate SP falló antes)

Migración host: `2026_12_05_090000_ensure_pedidosweb_clientes_razon_soci_column.php`  
Agrega si faltan: `razon_soci`, `leyenda_1` … `leyenda_5`.

Si el tenant quedó sin esta migración, repetir paso 2 tras merge de la migración.

### 5) SP parámetros (gap corregido en repo)

Migración: `2026_12_05_165000_deploy_pedidosweb_parametros_sp.php`  
Despliega: `pq_sp_pedidosweb_parametros_list`, `pq_sp_pedidosweb_parametros_get`.

**Síntoma sin este SP:** `GET /api/v1/clientes/{cod}/cabecera-inicial` → 500; catálogos/listbox de carga vacíos o rotos.

## Checklist SQL por tenant (post update)

En la BD `database_name` del tenant:

```sql
-- Visibilidad / clientes
SELECT name FROM sys.procedures WHERE name IN (
  'pq_sp_pedidosweb_visible_clientes_detail_list',
  'pq_sp_pedidosweb_cabecera_inicial_cliente_get',
  'pq_sp_pedidosweb_parametros_list',
  'pq_sp_pedidosweb_dashboard_kpis_get'
);

-- Columnas cliente
SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_NAME = 'pq_pedidosweb_clientes'
  AND COLUMN_NAME IN ('razon_soci','leyenda_1');
```

Todos los SP → al menos una fila cada uno. Columnas → presentes en BDs ERP legacy.

## Verificación API (smoke por tenant)

Headers: `X-Paq-Cliente: {CLIENTE}` + token Sanctum tras login.

| Paso | Endpoint | Esperado |
|------|----------|----------|
| Login | `POST /api/v1/auth/login` | 200 |
| Clientes | `GET /api/v1/clientes` | 200, array no vacío (perfil comercial) |
| Cabecera | `GET /api/v1/clientes/{cod}/cabecera-inicial` | 200, `cabecera` + `catalogos` |
| Dashboard | `GET /api/v1/dashboard/operativo` | 200 |
| Resumen mes | `GET /api/v1/dashboard/resumen-mensual` | 200 |

Códigos de negocio esperables (no son 500): `422 business.listaPreciosNoConfigurada`, `404 business.clienteNotFound`, `403 auth.noPermission`.

## Variables Forge deploy

| Variable | Preview recomendado |
|----------|---------------------|
| `PAQSUITE_INSTALL_TENANTS` | Lista comma: tenants que reciben paso 2 en cada deploy (`QUENTO,DEV,DEMO`, …) |
| `PAQSUITE_DEPLOY_MODE` | `multi_instalacion` |
| `PAQSUITE_INSTALACION_RESOLVER` | `sql` |
| `MAIL_MAILER` … `MAIL_FROM_*` | **Obligatorio** para mail de comprobante y recuperación de clave (sin `MAIL_*` Laravel usa SMTP Mailgun por defecto y falla el envío) |

Tras cambiar `.env`: symlink `backend/.env` → site `.env`, `config:clear`, `config:cache`.

### Mail al grabar comprobante

- Servicio: `ComprobanteMailService` → destinatarios: email cliente, vendedor, supervisor + parámetros `MailDestinatariosAdicionales` / `mailCCO` en `PQ_parametros_gral`.
- Si el comprobante **se graba** pero la UI muestra *«El comprobante se grabó, pero falló el envío del mail»*, revisar `storage/logs/laravel.log` (`pedidosweb.mail.send_failed`) y configuración `MAIL_*` del sitio Forge (no del tenant).
- Si el log dice **`Please provide a valid cache path.`**, no es SMTP: falta `storage/framework/views` (y a veces `sessions`) en el **storage compartido** del sitio Forge. Crear con `backend/scripts/forge/ensure-storage-framework-dirs.sh` (también corre en post-deploy si está en el release).
- Preview Quento: mismas credenciales SMTP que `backquentopedidosweb.on-forge.com` hasta definir casilla dedicada preview.

## Histórico preview Quento (dic 2025)

Acciones ya aplicadas en servidor **solo preview** (referencia):

1. Corrección `DB_HOST` RDS en Environment Forge.
2. Symlink `.env` release → sitio (runtime `multi_instalacion`).
3. `ALTER`/migrate columnas `razon_soci` + leyendas en `PAQSYSTEMS` (deploy default).
4. Backfill `pq_menus` en `paqsystems_pedidosweb_quento` + `installation:update` QUENTO 121/121.
5. Despliegue manual SP `pq_sp_pedidosweb_parametros_*` en Quento hasta merge migración `165000`.

## Producción — recomendación

1. Inventariar **todos** los `cliente` activos en `EMPRESAS_CONEXION` para `proyecto=pedidosweb`.
2. Por cada uno: pasos 1 → 2 → checklist SQL → smoke API.
3. No promover release sin manifiesto `pedidosweb-1.3.18-beta.49.json` (o superior) alineado FE/BE.
4. Backup GEN-13 por base tenant antes del primer `installation:update` en prod.
5. Registrar en ticket de release: tenant, BD, resultado `installation:status`, captura smoke API.

## Referencias repo

- Checklist CC29: `docs/04-tareas/101-PedidosWeb/D-CC-PQ-29-deploy-checklist-v1.4.0.md`
- Deploy script: `backend/scripts/forge/deploy-pedidosweb-unified.sh`
- Matriz multi: `docs/06-operacion/parte-r-pedidosweb2026-matriz-despliegue.md`