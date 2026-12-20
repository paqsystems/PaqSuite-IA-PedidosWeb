# Evidencia D — CC #29 slice B-1 — Catálogos carga SP

| Campo | Valor |
|-------|--------|
| **Plan** | [D1 slice B](D1-CC-PQ-29-slice-B-carga.md) § B-1 |
| **Repository** | `PedidosWebSpCargaCatalogoRepository` |
| **Service** | `CabeceraInicialService` (`listPerfiles`, `listCondicionesVenta`, `listTransportes`, `listListasPrecios`, `listDireccionesEntrega`) |

## SP

Script: `backend/database/sp/pq_sp_pedidosweb_carga_catalogo_core.sql`

| SP | Uso |
|----|-----|
| `pq_sp_pedidosweb_carga_perfiles_list` | Combo perfil |
| `pq_sp_pedidosweb_carga_condventa_list` | Condición venta |
| `pq_sp_pedidosweb_carga_transportes_list` | Transporte |
| `pq_sp_pedidosweb_carga_listaprecios_list` | Listas de precios |
| `pq_sp_pedidosweb_carga_direcciones_entrega_list` | DE por `@cod_client` |

Deploy: `2026_12_05_170000_deploy_pedidosweb_carga_catalogo_sp.php`

## Tests

```text
php artisan test --filter=PedidosWebSpCargaCatalogoRepositoryTest
php artisan test --filter=CabeceraInicialServicePerfilTest
```

## Relacionado

`buildForCliente` migrado en [B-2](D-CC-PQ-29-slice-B-2-cabecera-inicial-cliente-sp.md).