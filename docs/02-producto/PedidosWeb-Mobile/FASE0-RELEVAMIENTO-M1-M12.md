# Fase 0 · Relevamiento M1–M12 · PedidosWeb móvil (Flutter)

**Fecha:** 19/12/2026  
**Proyecto Flutter relevado:** `C:\Programacion\Web\PedidosWebMobile` (paquete `ventas_3`, v1.0.0+1)  
**Referencia de producto:** [INSTRUCCIONES_CURSOR_MOBILE_FLUTTER.md](./INSTRUCCIONES_CURSOR_MOBILE_FLUTTER.md) §7  
**Nota:** Este repositorio (`PaqSuite-IA-PedidosWeb`) contiene instructivo, prototipo y tema; el código Dart vive hoy en el path anterior hasta que se integre o se clone aquí.

---

## Tabla M1–M12

| # | Hallazgo |
|---|---|
| **M1** | **Flutter 3.50.1** (stable) · **Dart 3.14.0** (`flutter --version` en `PedidosWebMobile`). Cumple el piso **Flutter 3.16+** del instructivo. **`pubspec.yaml`:** `sdk: '>=2.19.0-372.0.dev <3.0.0'` (desactualizado respecto al Dart en uso; conviene alinear en Fase 1). **Dependencias declaradas:** `flutter`, `cupertino_icons ^1.0.2`, `intl ^0.19.0`, `sqflite ^2.3.2`, `path_provider ^2.1.2`, `get ^4.6.6` (**no se usa** en `lib/`), `awesome_dialog ^3.2.0`, `rflutter_alert ^2.0.7`, `shared_preferences ^2.2.2`. **`http`** se importa en casi todos los modelos pero **no figura** en `pubspec.yaml` (dependencia transitiva implícita; conviene declararla). Sin `.arb` / `flutter_localizations`. Sin fuentes IBM Plex / Space Grotesk en `pubspec` (pendiente Fase 1). |
| **M2** | **Estructura actual `lib/`:** `main.dart`; `Screens/Operaciones/` (pantallas); `Screens/Selectores/`; `Models/` (HTTP + JSON); `Utils/` (`funciones`, `servicios`, `menuprincipal`, `dbPedidos`, `dbEmpresas`, `app_theme`); `diseno/`. **Estado:** `StatefulWidget` + `setState` en cada pantalla; permisos de cabecera en `SharedPreferences` vía `Servicios().grabodatos`. **Navegación:** `Navigator` + `MaterialPageRoute` (`Funciones.navigateTo`); **menú lateral** `Drawer` en `main.dart` / `Utils/menuprincipal.dart`. No hay `go_router`, Riverpod, Bloc ni uso efectivo de GetX. **Objetivo fases 1–4:** introducir `lib/paqsuite/` (tema + widgets) y `lib/features/` o equivalente para PedidosWeb, sin agregar otra librería de estado/navegación salvo necesidad acordada. |
| **M3** | **Mapa pantalla → archivo** (rutas reales bajo `lib/`): |

| Pantalla (instructivo) | Archivo(s) actual(es) |
|---|---|
| Iniciar sesión | `Screens/Operaciones/login.dart` |
| Menú lateral / shell | `main.dart` (`Publica`), `Utils/menuprincipal.dart` (`menus.menudrawer`) |
| Pedido de venta (pestañas Cabecera, Entregas, Items, Grabar, Salir) | `Screens/Operaciones/PedidoNuevo.dart` (`TabController`, 5 pestañas) |
| Ventana Bonificaciones | Diálogo en `PedidoNuevo.dart` → `getBonificacion()` (AwesomeDialog "Bonificaciones"); permisos demo en `Screens/Selectores/SelectorPermisos.dart` |
| Detalle de productos / renglones | `Screens/Selectores/SelectorPedidosDetalles.dart`; edición ítems en pestaña Items de `PedidoNuevo.dart` |
| Pedidos ingresados | `Screens/Operaciones/PedidosIngresadosConsulta.dart` |
| Pedidos pendientes | `Screens/Operaciones/PedidosPendientesConsulta.dart` |
| Deuda clientes | `Screens/Operaciones/DeudaClientes.dart` |
| Historial de ventas | `Screens/Operaciones/HistorialVentasConsulta.dart`, detalle `HistorialVentasDetalleArticuloConsulta.dart` |
| Consulta de cheques | `Screens/Operaciones/ChequesConsulta.dart` |
| Consulta de stock | `Screens/Operaciones/StockConsulta.dart` |
| Empresas cargadas | `Screens/Selectores/selectorEmpresas.dart` (+ SQLite `Utils/dbEmpresas.dart`) |
| Edición pedido ingresado/pendiente | `Screens/Operaciones/PedidoIngresadoModifico.dart` |

| **M4** | **URL servidor:** por empresa en SQLite `dbEmpresas` (`empresas.url`) y copia en `SharedPreferences` clave `url` al login (`Funciones.Grabosesion`). Base API: `Funciones.Servidor(usuario)` → `{url}api/` (típicamente termina en `/api/`). **Empresa activa:** `empresa` en prefs + selector en login/`selectorEmpresas`. **No hay pantalla “Configuración”** con URL/idioma/apariencia como el prototipo; solo login + empresas locales. **Idioma:** no implementado (UI fija en español; sin claves i18n). **§7 exige** es/en/pt/fr/it como la web → **brecha planificada**, no contradicción con relevamiento. |
| **M5** | **Cabecera hoy (`PedidoNuevo.dart` / `PedidoOnline.oPedido`):** |

| Campo | Origen / servicio | Editable | Permiso (prefs `Modifica*`) |
|---|---|---|---|
| Cliente | `GET …/clientes` / búsqueda; al elegir completa vendedor, condición, lista, nivel, moneda, bonif., transporte | Sí (selector) | — |
| Vendedor | Del cliente (`cvendedor` / nombre) | No (derivado) | — |
| Perfil de pedido | **No existe** en móvil ni en `oPedido` | — | — (web: `cod_perfil`; §7: agregar) |
| Condición de venta | Catálogo vía selectores / cliente | Según `ModificaCondVta` | `ModificaCondVta` |
| Fecha de entrega | **No implementada** (`txtFecha` declarado, sin uso) | — | — (§7: agregar) |
| Nivel | Cliente + manual | Según `ModificaNivel` | `ModificaNivel` |
| Moneda | Cliente (`txtMoneda`) | Solo lectura | — |
| Lista de precios | Selector / cliente | Según `ModificaListaPrec` | `ModificaListaPrec` |
| Bonificación 1, 2, 3 | Cabecera + diálogo Bonificaciones | Según `ModificaBonCli` / `ModificaBonArt` | Vendedor/cliente desde `ParametrosGenerales` en login |
| Bonificación neta | `txtBonificacion` / `descuento` en API | Según bonif. cliente | `ModificaBonCli` |
| Observación | Texto en pestaña Grabar | Sí | — |
| Leyenda 1–5 | Texto en pestaña Grabar (modelo y SQLite ya tienen 5) | Sí | — |

| **M6** | **Entregas:** Transporte, Expreso, Domicilio expreso, Domicilio de entrega — pickers en pestaña Entregas; permisos `ModificaTransp`, `ModificaExpreso`, `ModificaDirEntr`. **Items:** código/descripción vía `ArticuloPrecio.search` → `GET …/articulo/{término}/lista-precio/{lista}`; precio, bonificación %, cantidad en pestaña Items. **Bonificación renglón inicial:** si la búsqueda devuelve **un** artículo, se asigna `txtBonificacionitem.text = value.first.bonificacion!` del JSON; en `resetitem()` queda `''`. No se fuerza `0,00` en código. **§7** pide valor inicial **0,00** → ver nota al pie de tabla. |
| **M7** | **Hoy: no.** No hay strings, pantallas ni endpoints de presupuesto en `PedidosWebMobile`. Solo `POST/PUT …/pedidos` vía `PedidoOnline.GrabarOnline` / `ModificoPedidoOnline`. **Web/monorepo:** presupuestos (`estado` 99, `accionGrabacion: presupuesto`, ruta `/presupuestos/ingresados`). **§7: sí** incluir grabación y listado Presupuestos → trabajo de Fase 3–4 alineado al backend web, no conflicto con este relevamiento. |
| **M8** | Tras **Grabar online** exitoso: respuesta `PedidosResponse.cod_pedido`; UI muestra **últimos 6 caracteres** (`substring(length - 6)`). Listados: **Ingresados** → `GET …/pedidos/ingresados`; **Pendientes** → `GET …/pedidos/pendientes` (el backend segmenta; el móvil no envía `estado` en el POST). **§7:** pedido recién grabado en **Ingresados** con **`estado = 0`** — coherente con API de ingresados si el servidor asigna 0 (como en tests web `PedidoServiceTest`). |
| **M9** | **Sí**, borrador local: SQLite `dbPedidos.db` (`Utils/dbPedidos.dart`), clave lógica `empresa` + `usuario`. Se persiste con **“Grabación Provisoria”** (`GraboPedido(false)` → `NuevoPedido`). Al abrir `PedidoNuevo`, `cargopedido()` rehidrata cabecera, entregas e ítems. **No** hay autosave en cada cambio ni supervivencia explícita al kill de app documentada en código (pero el SQLite sí persistiría). Fase 4 pedirá persistencia continua + estado app-level. |
| **M10** | **Stock** (`Models/Stock.dart`): `cod_articulo`, `descripcion`, `stock`, `uma_fecha`. Pantalla usa `uma_fecha` del primer registro como “fecha proceso” (a veces UI comentada). **Deuda** (`DeudaCliente`): `cod_cliente`, `tipo/nro comprobante`, `fecha`, `fecha_vto`, **`fecha_proceso`**, `saldo`, `nombre` — **sí se muestra** en `DeudaClientes.dart`. **Cheques**: `cod_client`, `fecha`, `origen`, `banco`, `numero`, `interno`, `importe`, `estado`, `nombre`; pantalla reutiliza `fecha` del primer cheque como proxy de proceso (UI parcialmente comentada). **Historial ventas** modelo: `cod_cli`, `razon_soci`, `cod_articu`, `descripcio`, `cantidad`, `importe`, `moneda` — **sin `fecha_proceso`** en modelo actual. |
| **M11** | **Ingresados** (`PedidosIngresadosConsulta.dart`): ver detalle / editar / eliminar según flags API `ModificaPedido` / `EliminaPedido` (`== 1`); delete `DELETE …/pedidos/{cod}`; editar abre `PedidoIngresadoModifico`. **Pendientes:** misma familia de acciones (delete + `PedidoIngresadoModifico` con flag `pendientes`). **Presupuestos:** N/A hoy. **Deshacer** tras eliminar: no implementado en Flutter (sí en prototipo HTML). **§7:** paridad con web en acciones → ampliar en Fase 3–4 (presupuestos + deshacer si aplica en web). |
| **M12** | **Clientes:** `GET …/clientes` (todos si `cliente=="*"` en search) o `…/clientes/search/{término}`; **sin paginación** en cliente — lista completa en memoria. **Artículos:** no hay catálogo completo; búsqueda por término `…/articulo/{producto}/lista-precio/{lista}` (múltiples filas posibles → selector). **Límite máximo:** no documentado en app; depende del tamaño de respuesta HTTP. **§7:** si el backend pagina, la hoja de búsqueda debe consultar servicio — hoy ya se consulta por término en artículos; clientes con `*` traen todo (revisar contrato web antes de cambiar). |

---

## Cruce con decisiones §7 (solo frenar si hay contradicción)

| §7 | ¿Contradice M1–M12? |
|---|---|
| Presupuestos en móvil | **No.** M7 confirma ausencia actual; §7 ordena agregarlas. |
| Grabar pedido → Ingresados `estado = 0` | **No.** M8: listado ingresados vía API dedicada; asignación de estado es del backend. |
| 5 idiomas | **No.** M4: hoy cero i18n; §7 es objetivo. |
| Informes / stock umbrales | **No.** M10 alinea campos; umbrales 0 / &lt;50 son regla de UI futura. |
| Perfil, fecha entrega, 5 leyendas | **Parcial en datos:** leyendas 1–5 **ya** en código/SQLite; **faltan** perfil y fecha entrega en UI/API móvil → trabajo Fase 3, no contradicción. |
| Bonif. renglón 0,00 | **Matiz:** M6 precarga `bonificacion` del endpoint si viene; §7 fija 0,00 en captura. Tratar como **ajuste de Fase 3** (forzar 0,00 o validar qué devuelve el API en entornos reales). **No bloquea Fase 0.** |
| Acciones listados = web | **No.** M11 describe subconjunto actual; §7 extiende a presupuestos y deshacer. |
| Textos 13/15/17 | **No.** Tema nuevo en `ps_theme.dart` (Fase 1). |
| Listas paginadas | **No.** M12 documenta comportamiento; §7 advierte antes de cambiar búsqueda en memoria. |

**Conclusión:** no hay contradicción que impida continuar tras aprobación de D0.1/D0.2.

---

## Referencias rápidas API móvil (legado)

Prefijo: `Funciones.Servidor(usuario)` + ruta. Autenticación: `Authorization: Bearer {tokenusuario}`.

| Área | Método / ruta (resumen) |
|---|---|
| Login | Flujo `UsuarioPaq().login` (ver `Models/UsuarioPaq.dart`) |
| Pedidos grabar | `POST …/pedidos` |
| Pedidos modificar | `PUT …/pedidos` |
| Pedidos eliminar | `DELETE …/pedidos/{cod}` |
| Ingresados / pendientes | `GET …/pedidos/ingresados`, `GET …/pedidos/pendientes` |
| Clientes | `GET …/clientes`, `…/clientes/search/{q}` |
| Artículo + precio | `GET …/articulo/{q}/lista-precio/{lista}` |
| Stock | `GET …/stock`, `…/stock/search/{q}` |
| Deuda | `GET …/deudas`, `…/deudas/{cliente}` |
| Cheques | `GET …/cheques`, `…/cheques/{cliente}` |
| Historial | `GET …/historial-ventas/{cliente}` |

Paridad futura con **API v1 PedidosWeb** del monorepo (`frontend/src/features/pedidos`) se detalla en D0.1.