# Instrucciones para Cursor · PedidosWeb móvil (Flutter) y Framework móvil PaqSuite

**Versión 1 · 18/12/2026**

Este documento es **independiente** de las instrucciones web (`INSTRUCCIONES_CURSOR_FRAMEWORK.md`, `…_PEDIDOSWEB_CARGA.md`, `…_SELECCION_EMPRESA.md`), pero sigue **los mismos criterios de marca y la misma apariencia** (8 colores × 3 tamaños = 24 apariencias). Lo que se arma acá es el **Framework móvil**: la base visual y de componentes que van a usar **esta app y las próximas apps móviles**. Todo lo que sea reutilizable va al Framework móvil, no a la pantalla.

Archivos que acompañan este documento:

| Archivo | Para qué |
|---|---|
| `ps_theme.dart` | Tema del Framework móvil: 8 paletas, 3 tamaños, colores y medidas (`PsTokens`). Archivo completo, no se edita a mano. |
| `mobile.html` | Prototipo navegable de referencia (abrilo en el navegador). Es la referencia visual y de comportamiento de cada pantalla. No se copia su código: es HTML. |
| `mobile.original.html` | Copia del prototipo anterior (3 leyendas, sin perfil/fecha de entrega en carga). Solo comparación; la referencia vigente es `mobile.html`. |

---

## 0. Reglas que no se negocian

1. **La app es nativa con Flutter (Dart).** No usar Capacitor, Ionic, Cordova, React Native ni WebView para mostrar pantallas. No convertir el prototipo HTML en una página dentro de la app.
2. **Solo cambia la interfaz y la navegación.** No cambies servicios, llamadas a la API, modelos de datos, cálculos (precios, bonificaciones, importes), validaciones de negocio, permisos ni la forma de grabar. Las pantallas nuevas usan los **mismos servicios que usan hoy** las pantallas actuales.
3. **Paridad con PedidosWeb versión Web (negocio y backend).** Deben respetarse **todas las reglas de negocio** ya definidas en la versión Web: validaciones, permisos, estados, cálculos, flujos de alta, edición y grabación, mensajes de error coherentes con negocio, etc. La **comunicación con el backend** debe ser **la misma** que en la web: mismos servicios y clientes API, endpoints, contratos de request/response, autenticación, headers y convenciones, y tratamiento de respuestas y errores. Ante duda, tomá como referencia el frontend web del monorepo y los documentos web citados al inicio (`INSTRUCCIONES_CURSOR_FRAMEWORK.md`, `…_PEDIDOSWEB_CARGA.md`, `…_SELECCION_EMPRESA.md`). No dupliques lógica de negocio ni inventes integraciones distintas en el móvil sin mi autorización.
4. **Ningún color, tamaño de letra ni radio escrito a mano en una pantalla.** Todo sale de `Theme.of(context)` o de `PsTokens.of(context)`. Si necesitás un valor que no existe, avisame; no lo inventes.
5. **Ningún campo nuevo de datos** salvo lo **confirmado en la sección 7**. Si el prototipo muestra un dato que la app no tiene y no está confirmado ahí, no lo agregues: dejá la pantalla sin ese dato y anotalo en el informe.
6. **Textos de la interfaz:** usá exactamente los de la sección 6. Si la app ya tiene traducciones (archivos `.arb` o equivalente), agregá las claves nuevas ahí en español y dejá las otras lenguas como estén.
7. Trabajá por fases. Al terminar cada fase, compilá (`flutter analyze` sin errores nuevos y la app abriendo en un emulador) antes de pasar a la siguiente.

---

## 1. Fase 0 · Relevamiento (sin cambiar código)

Entregame **tres cosas** antes de tocar código de las fases 1–4:

1. La **tabla M1–M12** (relevamiento técnico y de negocio actual).
2. El documento **D0.1** (alcance Framework móvil vs app PedidosWeb).
3. El documento **D0.2** (reglas base reutilizables para futuras apps móvil PaqSuite) y la **propuesta** de regla(s) Cursor asociada(s).

**Si algún ítem de M1–M12 o de los documentos contradice este archivo o la sección 7, frená y avisame antes de seguir.**

### 1.1 Tabla de relevamiento (M1–M12)

| # | Qué relevar |
|---|---|
| M1 | Versión de Flutter y Dart (`flutter --version`) y dependencias de `pubspec.yaml`. Este documento asume **Flutter 3.16 o posterior** (Material 3). |
| M2 | Estructura de `lib/`, cómo se maneja el estado (Provider, Riverpod, Bloc, GetX, setState u otro) y cómo se navega (Navigator, go_router u otro). **Usá lo que ya existe**; no agregues otra librería de estado o navegación. |
| M3 | Archivo de cada pantalla actual: Iniciar sesión, menú lateral, Pedido de venta (pestañas Cabecera, Entregas, Items, Grabar, Salir), ventana Bonificaciones, Detalle de productos, Pedidos ingresados, Pedidos pendientes, Deuda clientes, Historial de ventas, Consulta de cheques, Consulta de stock, Empresas cargadas. |
| M4 | Dónde y cómo se guardan hoy la **URL del servidor**, el **idioma** y la **empresa** (y si existe pantalla de configuración). Qué idiomas soporta hoy la app. |
| M5 | Campos de la cabecera del pedido y de qué servicio sale cada uno: Cliente, Vendedor, **Perfil de pedido**, Condición de venta, **Fecha de entrega**, Nivel, Moneda, Lista de precios, Bonificación 1, 2 y 3, Observación, Leyenda 1, 2, 3, 4 y 5. Cuáles son editables y bajo qué permiso. |
| M6 | Campos de Entregas (Transporte, Expreso, Domicilio expreso, Domicilio de entrega) y de Items (artículo, precio, bonificación, cantidad). Qué valor inicial toma la bonificación del renglón. |
| M7 | ¿La app móvil puede grabar **presupuestos** y listar **presupuestos ingresados**? ¿Qué servicio usa? (En la web existe; en las capturas del móvil no aparece.) |
| M8 | Después de grabar un pedido: ¿en qué listado aparece (Pendientes o Ingresados)? ¿Cómo se genera el código (por ejemplo `76D4C3`)? |
| M9 | ¿Hoy se guarda en el dispositivo el pedido que se está cargando si se sale de la pantalla o se cierra la app? ¿Con qué (shared_preferences, base local, otro)? |
| M10 | Campos que devuelven los servicios de **Stock**, **Deuda**, **Cheques** e **Historial de ventas**, y si traen la **fecha de proceso** (para mostrar «Datos al …»). |
| M11 | Acciones disponibles hoy sobre Pedidos ingresados (editar, eliminar, ver renglones) y si aplican también a Pendientes y Presupuestos. |
| M12 | Si el listado de clientes y de artículos viene completo o paginado, y cuántos registros puede traer como máximo. |

### 1.2 Documentos obligatorios de la Fase 0

Creá los archivos en el repo (carpetas nuevas si hace falta). Redactá en español, con tablas y ejemplos concretos tomados del relevamiento (M2, M3, rutas reales de `lib/`). Marcá con **«Propuesta»** lo que dependa de mi revisión antes de adoptarlo como norma transversal.

#### D0.1 · Alcance **Framework móvil PaqSuite** vs **PedidosWeb móvil**

| | |
|---|---|
| **Ruta sugerida** | `docs/02-producto/PedidosWeb-Mobile/D0-alcance-framework-vs-pedidosweb.md` |
| **Objetivo** | Dejar explícito qué código y documentación **pertenecen al Framework móvil** (reutilizable en otras apps PaqSuite) y qué queda **en la app PedidosWeb** (dominio, integración y pantallas de producto). |

El documento debe incluir como mínimo:

1. **Criterios de clasificación** (checklist para futuros PR): reutilizable sin conocer pedidos/stock/deuda → Framework; acoplado a un endpoint, modelo o flujo de PedidosWeb → app.
2. **Mapa de carpetas** actual y **objetivo** tras las fases 1–4 (p. ej. `lib/paqsuite/theme`, `lib/paqsuite/widgets`, `lib/features/pedidos` o la convención que revele M2).
3. **Inventario** con tabla: ítem (tema, componente `Ps*`, pantalla, servicio HTTP, modelo, estado de pedido en curso, i18n genérico vs claves `pedidos.*`) → capa **Framework** / **PedidosWeb** / **Compartido con web (solo referencia)**.
4. **Componentes de la sección 3** de este instructivo: cuáles son 100 % Framework y qué props o callbacks deja la app definir.
5. **Pantallas de la sección 4**: qué partes son solo composición de Framework + textos, y qué lógica de negocio permanece en servicios existentes de la app.
6. **Límites explícitos:** el Framework **no** incluye reglas de negocio PedidosWeb, clientes API de dominio ni paridad web de carga/listados; la app **no** duplica tokens, temas ni widgets genéricos que ya existan en `lib/paqsuite/`.
7. **Evolución:** si más adelante el Framework vive en paquete/pub repo aparte, qué habría que extraer primero y qué dependencias rompería.

#### D0.2 · Reglas base para **homogeneidad** de apps móvil PaqSuite

| | |
|---|---|
| **Ruta sugerida (corpus)** | `docs/00-contexto/_mono/04-mobile/patron-framework-mobile-paqsuite.md` |
| **Ruta sugerida (índice local)** | `docs/02-producto/PedidosWeb-Mobile/D0-reglas-base-mobile-indice.md` (enlace al corpus _mono y a este instructivo PedidosWeb) |
| **Objetivo** | Normas transversales para que **todos** los desarrollos móvil PaqSuite compartan identidad **visual**, patrones de **UI** y disciplina de **código**, alineados con la marca web (8 paletas × 3 tamaños) sin copiar stack web (Flutter nativo, no WebView). |

El corpus `_mono` debe cubrir como mínimo:

1. **Stack y alcance:** Flutter/Dart nativo; dónde vive el Framework (`lib/paqsuite/…`); prohibiciones (Capacitor, WebView de pantallas, colores/radios/tipografías hardcodeadas en features).
2. **Marca y tema:** `ps_theme.dart` / `PsTheme.build`, `PsTokens`, fuentes IBM Plex Sans + Space Grotesk, 24 apariencias; Configuración de idioma y apariencia con el mismo comportamiento que PedidosWeb móvil.
3. **Catálogo de componentes:** convención de nombres `Ps*`, lista maestra (los de la sección 3 + regla «componente nuevo reutilizable → Framework antes de dejarlo en una feature»).
4. **Patrones de navegación y layout:** barra inferior de app, AppBar, hojas modales, barras de acción inferior, estados vacíos, diálogos `showPsDialog`, accesibilidad táctil mínima (48 px).
5. **i18n:** archivos `.arb` (o equivalente), idiomas soportados alineados al producto web cuando aplique; no textos fijos en widgets de Framework.
6. **Integración backend (capa app):** paridad de contratos con web en cada producto; el Framework no encapsula endpoints de dominio salvo utilidades HTTP genéricas si existieran.
7. **Nuevo proyecto móvil:** checklist de arranque (copiar/adoptar tema, componentes, reglas Cursor, estructura de carpetas).
8. **Referencias cruzadas:** instructivo web MONO donde exista analogía (`patron-ui-auth-devextreme.md`, i18n grilla, etc.) adaptada a Flutter.

Además, en **`docs/02-producto/PedidosWeb-Mobile/D0-reglas-base-mobile-indice.md`** incluí un anexo **«Propuesta de reglas Cursor»** con el contenido listo para pegar en uno o más archivos bajo `.cursor/rules/`, por ejemplo:

- `mono-mobile-flutter-framework.mdc` — Framework, tema, `PsTokens`, componentes `Ps*`, sin UI nativa sustituta donde exista widget Framework.
- `mono-mobile-flutter-producto.mdc` — paridad negocio/backend con web del producto, sin duplicar lógica en el Framework (complementa la regla 3 de la sección 0 de este documento).

Indicá en la propuesta si cada regla debería ser `alwaysApply` o pedirla solo en repos móvil. **No crees ni modifiques** archivos en `.cursor/rules/` en la Fase 0 sin mi OK; solo entregá el borrador en D0.2 / índice.

---

## 2. Fase 1 · Tema del Framework móvil

1. Copiá `ps_theme.dart` a **`lib/paqsuite/theme/ps_theme.dart`**. Si en M2 el proyecto ya tiene una carpeta de tema o de componentes compartidos, usá esa carpeta y avisame cuál quedó. **No modifiques el contenido** del archivo.
2. Si al compilar aparece un error solo por el **nombre de una clase de tema** que cambió entre versiones de Flutter (por ejemplo `InputDecorationTheme` / `InputDecorationThemeData`), cambiá **solo el nombre de la clase**, nunca los valores, y avisame.
3. **Fuentes.** La app usa IBM Plex Sans (texto) y Space Grotesk (títulos y números destacados), incluidas en la app para que funcionen sin internet. Archivos en **`assets/fonts/`** (te los paso yo, ver sección 9) y en `pubspec.yaml`, dentro de `flutter:`:

   ```yaml
   fonts:
     - family: IBMPlexSans
       fonts:
         - asset: assets/fonts/IBMPlexSans-Regular.ttf
         - asset: assets/fonts/IBMPlexSans-Medium.ttf
           weight: 500
         - asset: assets/fonts/IBMPlexSans-SemiBold.ttf
           weight: 600
     - family: SpaceGrotesk
       fonts:
         - asset: assets/fonts/SpaceGrotesk-Medium.ttf
           weight: 500
         - asset: assets/fonts/SpaceGrotesk-SemiBold.ttf
           weight: 600
         - asset: assets/fonts/SpaceGrotesk-Bold.ttf
           weight: 700
   ```

   Si `pubspec.yaml` ya tiene una sección `fonts:`, sumá estas dos familias a la existente.
4. En `MaterialApp`: `theme: PsTheme.build(paleta, tamaño)`, con la paleta y el tamaño guardados por el usuario (por defecto `PsPalette.paqsystems` y `PsTextSize.estandar`). Al cambiarlos en Configuración, la app se redibuja sin reiniciarse.
5. Guardá paleta, tamaño, URL e idioma **con el mismo mecanismo que ya usa la app** (M4). Si no hay ninguno, proponeme `shared_preferences` y esperá mi OK antes de agregar la dependencia.
6. Desde acá, todo color sale de `PsTokens.of(context)`: `appBarBg`, `appBarFg`, `pageBg`, `surface`, `border`, `inputBorder`, `gridHead`, `text`, `muted`, `primary`, `primaryHover`, `onPrimary`, `primarySoft`, `accent`, y los de estado `ok/okSoft`, `warn/warnSoft`, `err/errSoft`, `info/infoSoft`, `neu/neuSoft`. Las medidas: `font`, `title`, `pad`, `gap` y las fijas `PsTokens.rChip` (6), `rControl` (10), `rCard` (14), `rIcon` (12), `rFab` (16), `rSheet` (24), `controlHeight` (48), `kardexBar` (5).

---

## 3. Fase 2 · Componentes del Framework móvil

Creá cada componente en **`lib/paqsuite/widgets/`** (un archivo por componente, nombre `ps_<componente>.dart`). Las pantallas **solo** usan estos componentes para estas piezas. Referencia visual: `mobile.html`.

| Componente | Qué es y cómo se ve |
|---|---|
| `PsAppBar` | Barra superior: fondo `appBarBg`, texto `appBarFg`. Título en Space Grotesk 600 (tamaño `title`) y subtítulo opcional debajo (85 % del texto, opacidad 0,8). Botón izquierdo opcional: **volver** (flecha) o **cerrar** (X). Acciones a la derecha como `IconButton` de 44. Sin sombra. |
| `PsNavBar` | `NavigationBar` de Material 3 con 4 destinos fijos: **Inicio**, **Pedidos**, **Informes**, **Más**. Fondo `surface`, indicador `primarySoft`, ícono seleccionado `primary`. |
| `PsSection` | Tarjeta contenedora: fondo `surface`, borde 1 px `border`, radio `rCard`, margen interno `pad`, separación interna `gap`. Título opcional con ícono (Space Grotesk 600). |
| `PsKardexCard` | Tarjeta de listado («kárdex»). Franja vertical de `kardexBar` px a la izquierda con el color del estado. Fila 1: **código** (Space Grotesk 600, espaciado 0,04) + `PsStatusChip` + botón **⋮** (36 px) a la derecha. Fila 2: **nombre** (600, una línea con puntos suspensivos). Fila 3: datos secundarios en `muted`. Pie separado por una línea fina `border`: texto `muted` a la izquierda y **importe** a la derecha (Space Grotesk 600, 125 %). Toda la tarjeta es tocable; ⋮ abre las acciones. Radio `rCard`, borde `border`; al presionar, borde `primary`. |
| `PsStatusChip` | Etiqueta de estado: radio `rChip`, relleno 2 × 8, texto 80 % en 600. Tonos: `ok`, `warn`, `err`, `info`, `neu` (fondo `…Soft`, texto en el color fuerte). |
| `PsSearchField` | Buscador de forma píldora (alto 46, radio 23), ícono lupa, borde `border` (al enfocar, `primary`), botón **X** que aparece solo cuando hay texto. Filtra mientras se escribe. |
| `PsSortButton` | Botón píldora (alto 46) con ícono de orden y el criterio actual («Fecha», «Cliente», «Total»). Abre una hoja con los criterios y Ascendente / Descendente. |
| `PsSegmented` | Selector de listado de 2 a 4 opciones con contador: fondo `primarySoft` en el contenedor (radio 12, relleno 4); la opción activa con fondo `surface`, texto `primary` y una sombra leve. Cada opción muestra el nombre y la cantidad. |
| `PsPickerField` | Campo de selección: se ve como un campo (alto 48, radio `rControl`, borde `inputBorder`) con el valor o el texto de ayuda y una flecha. Al tocarlo abre `PsOptionSheet`. Muestra error debajo en `err`. |
| `PsOptionSheet` | Hoja inferior (`showModalBottomSheet`, `isScrollControlled: true`, `useSafeArea: true`, alto máximo 88 %) con título, botón cerrar, **buscador con foco automático cuando hay más de 6 opciones**, y lista de opciones (alto mínimo 56, texto principal + secundario, etiqueta opcional a la derecha, tilde `primary` en la elegida). Elegir cierra la hoja. |
| `PsReadOnlyField` | Dato de solo lectura: fondo `gridHead`, borde `border`, radio `rControl`, alto mínimo 48; etiqueta chica `muted` arriba y valor en 600. |
| `PsQtyStepper` | Cantidad: botón − · campo numérico centrado (600, 115 %) · botón +. Mínimo 1. |
| `PsSummaryStrip` | Franja de 2 o 3 datos (por ejemplo Artículos · Unidades · Importe) separados por líneas, dentro de una tarjeta. Valores en Space Grotesk 600. |
| `PsBottomActionBar` | Barra fija inferior dentro de `SafeArea`: fondo `surface`, línea superior `border`. Fila con total (texto chico `muted` + importe en Space Grotesk 600, 130 %) y botón principal; opcionalmente una segunda fila con dos botones del mismo ancho. |
| `PsDraftBanner` | Aviso de **pedido en curso**: fondo `warnSoft`, borde `warn` suave, ícono de nota, «Pedido en curso» (o «Editando ‹código›»), cliente · cantidad de artículos · importe, botón **Continuar** y botón ⋮ (Continuar / Descartar). |
| `PsStepHeader` | Encabezado de pasos de la carga: 3 pasos con número en círculo. Paso actual: círculo `primary` con número en `onPrimary`. Paso completo: tilde y color `ok`. Se puede tocar un paso para ir a él (salvo que falte el cliente). |
| `PsEmptyState` | Estado vacío: ícono en un cuadrado redondeado `primarySoft`, título (Space Grotesk 600) y texto `muted`, botón opcional. |
| `showPsDialog` | Diálogo: ícono en un cuadrado con tono (ok, warn, err, info), título (Space Grotesk 600), texto `muted` y botones **apilados a lo ancho** (el principal arriba). Radio 24. |
| `showPsSnack` | Aviso inferior flotante (usa `snackBarTheme`), 4 segundos, con acción opcional («Deshacer», «Continuar»). |

---

## 4. Fase 3 · Pantallas

### 4.1 Navegación general

- Se **elimina el menú lateral** actual. La navegación principal es `PsNavBar` con 4 destinos. Cada destino conserva su estado y la posición de desplazamiento al cambiar de destino (por ejemplo con `IndexedStack`, o lo equivalente en la navegación que use la app según M2).
- Pantallas que se **apilan** sobre la principal (con flecha de volver y sin `PsNavBar`): Detalle de pedido, Deuda, Deuda de un cliente, Cheques, Historial, Detalle de comprobante, Stock, Empresas, Configuración.
- **Carga de pedido** se abre a pantalla completa, sin `PsNavBar`, con **X** para salir.
- El botón atrás del sistema (Android) hace lo mismo que la flecha o la X de la pantalla.

### 4.2 Pedido en curso (requisito clave)

- El pedido que se está cargando es **un único estado a nivel app** (no de la pantalla), con cabecera, entrega, observaciones, leyendas y renglones. Usá el manejo de estado de M2.
- **Se guarda en el dispositivo** cada vez que cambia (mecanismo de M9; si no existe, proponémelo antes de agregar nada) y sobrevive a: ir a Stock y volver, cambiar de destino en la barra inferior, salir con la X eligiendo «Seguir después», y cerrar la app.
- Mientras exista, `PsDraftBanner` aparece arriba en **Inicio, Pedidos, Informes, Deuda, Cheques e Historial**. «Continuar» abre la carga en el paso donde quedó.
- Se borra solo al **grabar**, al **descartar** (con confirmación), al **cambiar de empresa** (con confirmación) o al empezar otro pedido (con confirmación).

### 4.3 Iniciar sesión

- Fondo `pageBg` y barra de estado clara. Arriba a la derecha, botón **Configuración** (engranaje).
- Marca: ícono de la app, «PedidosWeb» (Space Grotesk 600, 26) y «PaqSystems®» debajo en `muted`. PaqSystems siempre con ®.
- Tarjeta con: **Empresa** (`PsPickerField` → lista de empresas cargadas), **Usuario**, **Contraseña** (con botón para mostrar u ocultar) y botón **Ingresar** (ancho completo, primario). Los errores se muestran debajo de cada campo, no en ventanas.
- Debajo de la tarjeta, la URL del servidor configurada, chica y en `muted`.
- La lógica de ingreso es la actual.

### 4.4 Configuración

Se abre desde Iniciar sesión (antes de ingresar) y desde Más. Tres tarjetas:

1. **Conexión:** «URL del servidor» (teclado de URL) + botón **Probar conexión** (usa el servicio que exista para verificar; si no existe ninguno, avisame y dejalo sin el botón).
2. **Idioma:** lista con selección única de los **mismos idiomas que la web**: español, inglés, portugués, francés e italiano (mismas claves/códigos que el frontend web; M4 debe alinear la app si hoy tiene menos).
3. **Apariencia:** **Color** (8 muestras redondas en 4 columnas con el nombre debajo; la elegida con borde `primary`) y **Tamaño de texto** (`PsSegmented`: Compacto, Estándar, Amplio). Se aplica al instante.

Botón **Guardar** en `PsBottomActionBar`. Al guardar, vuelve y muestra «Configuración guardada.»

### 4.5 Inicio

- `PsAppBar`: «Hola, ‹usuario›», subtítulo «‹empresa› · ‹perfil›», acción Empresas.
- `PsDraftBanner` si hay pedido en curso.
- Botón grande **Nuevo pedido** (fondo `primary`, radio 16, ícono +, subtítulo «Cargá un pedido o un presupuesto»).
- «Pedidos»: 3 contadores tocables (Presupuestos, Ingresados, Pendientes) que abren Pedidos en ese listado.
- «Informes»: 4 accesos en grilla de 2 (Deuda de clientes, Cheques, Historial de ventas, Stock).
- «Últimos pedidos»: las 3 últimas `PsKardexCard` + «Ver todos».

### 4.6 Pedidos (presupuestos, ingresados y pendientes)

- `PsSegmented` con **Presupuestos · Ingresados · Pendientes** y la cantidad de cada uno (presupuestos **confirmados** — sección 7).
- `PsSearchField` («Buscar cliente o pedido»: busca por código de pedido, nombre o código de cliente) + `PsSortButton` (Fecha, Cliente, Total; por defecto Fecha descendente).
- Lista de `PsKardexCard`: código · estado · nombre del cliente · «código cliente · Nivel n · fecha y hora» · pie con «n renglones · n u.» e importe.
- Estados: Presupuesto = `info`; Ingresado = `ok`; Pendiente de envío = `warn`.
- Tocar la tarjeta abre el Detalle. ⋮ abre: Ver detalle, Editar, Eliminar (las mismas acciones y reglas que en la **versión Web** para cada estado: presupuesto, ingresado, pendiente; sección 7).
- Botón flotante extendido **Nuevo pedido** (abajo a la derecha, sobre la barra inferior).
- Arrastrar hacia abajo actualiza el listado si hoy existe esa actualización.
- Estado vacío con texto propio por listado (sección 6).

### 4.7 Detalle de pedido o presupuesto

- `PsSection` con cliente (iniciales en cuadrado `primarySoft`), código y fecha, estado y los datos: Vendedor, Perfil de pedido, Condición de venta, Fecha de entrega, Lista de precios, Nivel, Bonificación (las 3), Transporte, Domicilio de entrega; leyendas 1–5 si el servicio las devuelve.
- «Artículos · n»: renglones numerados (descripción, «código · cantidad × precio · bonif.», importe).
- Importe total.
- `PsBottomActionBar` con **Eliminar** (contorno, texto `err`) y **Editar** (primario).
- **Eliminar** pide confirmación y **Deshacer** según las mismas reglas que la web (sección 7).
- **Editar** carga el pedido como pedido en curso y abre la carga en el paso Artículos. Si ya hay otro pedido en curso, pide confirmación para descartarlo.

### 4.8 Carga de pedido (reemplaza las pestañas Cabecera, Entregas, Items, Grabar, Salir)

`PsAppBar` con **X**, título «Nuevo pedido» (o «Editar ‹código›»), subtítulo con el cliente, y acción **Stock** (ícono de caja). Debajo, `PsStepHeader` con 3 pasos. Abajo, `PsBottomActionBar` con «n artículos · n u.» y el importe **siempre visible**.

**Paso 1 · Cliente**
- Sin cliente: `PsPickerField` «Cliente» (búsqueda por nombre o código; los clientes con deuda muestran la etiqueta «Deuda») y `PsEmptyState`.
- Con cliente: tarjeta con iniciales, nombre, «código · Vendedor ‹vendedor›», botón **Cambiar**; si tiene saldo, aviso «Saldo deudor $ …» con botón **Ver** (abre Deuda del cliente); si no, etiqueta «Sin deuda».
- Tarjeta **Condiciones**: **Perfil de pedido** (`PsPickerField`, catálogo como en web), Condición de venta (`PsPickerField`), Lista de precios (`PsPickerField`), Nivel (numérico) y Moneda (`PsReadOnlyField`) en 2 columnas; **Fecha de entrega** (selector de fecha, misma regla que web). **Bonificaciones (%)**: Bonif. 1, 2 y 3 (numéricos) + **Neta** (`PsReadOnlyField`, calculada con la lógica actual) en 4 columnas. Se reemplaza la ventana «Bonificaciones» actual. Debajo: «Se editan según los permisos del usuario.»
- Editables según los permisos que ya maneja la app; sin permiso, el campo se ve deshabilitado (mismo editor). Al elegir cliente se completan con sus valores, como hoy.
- Botón **Siguiente**. Sin cliente, marca el error en el campo.

**Paso 2 · Artículos**
- `PsSummaryStrip`: Artículos · Unidades · Importe.
- Botón **Agregar artículo** (ancho completo, tono `primarySoft`), **arriba de la lista** para no tener que desplazarse.
- Renglones numerados; tocar uno lo edita; ícono de papelera lo quita y el aviso ofrece **Deshacer**.
- **Agregar artículo** abre `PsOptionSheet` con buscador (código o descripción); cada artículo muestra código, precio de lista y `PsStatusChip` de stock (si M10 confirma que hay dato de stock).
- Al elegir, la misma hoja pasa al **editor del renglón**: artículo y stock arriba; Precio unitario y Bonificación % en 2 columnas; `PsQtyStepper`; recuadro **Importe** calculado mientras se escribe (con el cálculo actual). Botón o acción **Ver importes** (o equivalente) que muestra el **mismo desglose que la web** en el popup de renglón: importe bruto, neto, IVA, neto con IVA, y precio neto unitario si aplica (misma lógica que `PedidosCargaRenglonEditDialog` / `renglonesCarga.ts` en web). Si la cantidad supera el stock, aviso en `err` debajo, **sin bloquear**. Botones: **Cancelar** / **Agregar al pedido** (editando: **Quitar** / **Guardar**). Si el artículo ya está en el pedido, se edita ese renglón en lugar de duplicarlo, salvo que hoy la app permita repetir artículos (avisame según M6).
- Valor inicial de la bonificación del renglón: el que usa hoy la app (M6).

**Paso 3 · Confirmar**
- Tarjeta **Entrega**: Transporte (`PsPickerField`), Expreso, Domicilio del expreso, Domicilio de entrega (`PsPickerField` con los domicilios del cliente).
- Tarjeta **Observaciones y leyendas**, plegada por defecto (con etiqueta «n cargadas» si hay datos): Observación (multilínea) y **Leyenda 1, 2, 3, 4 y 5** (tope **60 caracteres** por leyenda, como en web).
- Tarjeta **Resumen**: Cliente, Perfil de pedido, Condición de venta, Lista de precios, Nivel · Bonif. neta, Fecha de entrega, Artículos · Unidades e **Importe** (total principal; ver desglose abajo).
- Acción **Ver totales** (o botón junto al importe fijo de la barra inferior) que abre hoja o diálogo con **Subtotal**, **IVA** y **Total**, igual que el panel de totales de la web (`totales-carga`).
- `PsBottomActionBar` con 2 filas: total (+ acceso al desglose si no va en la barra); **Grabar presupuesto** (contorno) + **Grabar pedido** (primario).
- Al grabar sin cliente o sin artículos: lleva al paso que falta y muestra el aviso. Al grabar bien: `showPsDialog` tono `ok` con «Pedido grabado» (o «Presupuesto grabado» / «Cambios grabados»), el **código** grande, cliente e importe, y botones **Listo** (va a Pedidos, al segmento **Ingresados** si grabaste un **pedido** con estado ingresado `estado = 0`, o al listado que corresponda al tipo/estado) y **Cargar otro pedido**.

**Salir (X o atrás del sistema)**
- Sin datos cargados: sale directo.
- Con datos: `showPsDialog` «¿Salir del pedido?» con **Seguir después** (conserva el pedido en curso y muestra el aviso «Guardamos el pedido en curso.» con **Continuar**), **Descartar pedido** y **Seguir cargando**.

**Stock desde la carga**
- La acción Stock abre la pantalla Stock **apilada** sobre la carga. Ahí, cada artículo tiene **Agregar al pedido** (o **Editar** si ya está, mostrando «Ya está en el pedido (n u.)») que abre el mismo editor del renglón; al confirmar, vuelve a la carga en el paso Artículos con el renglón agregado.
- Abajo, `PsBottomActionBar` con el resumen del pedido y **Volver al pedido**.
- Volver nunca pierde lo cargado.

### 4.9 Informes

- Destino **Informes**: lista de los 4 informes con ícono, nombre y descripción, y el subtítulo «Datos al ‹fecha de proceso›» cuando el servicio la devuelva (M10).
- **Deuda de clientes:** `PsSummaryStrip` (Total adeudado · Clientes), `PsSearchField`, y una `PsKardexCard` por cliente (nombre, «código · n comprobantes», saldo; etiqueta «n vencidos» en `err` o «Al día» en `ok`; franja `err` si tiene vencidos). Al tocar: **Deuda del cliente** con saldo total y una tarjeta por comprobante (tipo y número, «Emisión … · Vence …», saldo, etiqueta «Vencido» `err` o «A vencer» `info`).
- **Cheques:** `PsSummaryStrip` (Total en cartera · Cheques), `PsSearchField` (cliente, banco o número), tarjetas con «Nº ‹número›», estado, cliente, «banco · Interno ‹nro.› · Origen ‹origen›», fecha e importe.
- **Historial de ventas:** tarjeta de filtros (Desde, Hasta en 2 columnas, Cliente con `PsPickerField` y «Todos los clientes», botón **Buscar**). Antes de buscar, `PsEmptyState`. Resultados: tarjetas con tipo y número, fecha, cliente, «Remito ‹nro.› · n artículos» y total. Al tocar: **detalle del comprobante** (Cliente, Remito, Fecha de emisión, Condición de venta, % descuento, Moneda, Total) y sus artículos (descripción, «código · Depósito · U.M.», «cantidad × precio»).
- **Stock:** `PsSearchField` (código o descripción) y una tarjeta por artículo con código, descripción y `PsStatusChip` de stock: «Sin stock» (`err`, 0 o menos), menos de 50 (`warn`), resto (`ok`) — umbrales **confirmados** (sección 7). Con pedido en curso y cliente elegido, se suma lo de la sección 4.8 «Stock desde la carga».
- Usá en cada informe **solo los campos que devuelva el servicio** (M10).

### 4.10 Más y Empresas

- **Más:** tarjeta con iniciales, usuario, «Perfil: ‹perfil›», «Empresa: ‹empresa›»; lista con **Empresas** («Cambiar de empresa»), **Configuración** («Servidor, idioma y apariencia») y **Cerrar sesión** (en `err`, con confirmación).
- **Empresas** (reemplaza «Empresas cargadas»): lista con selección única de las empresas cargadas. Cambiar de empresa con pedido en curso pide confirmación porque se descarta.

---

## 5. Fase 4 · Lista de control

- [ ] La app sigue siendo Flutter nativo; no se agregó Capacitor, Ionic, Cordova ni WebView.
- [ ] `flutter analyze` sin errores nuevos; la app abre en Android (y en iOS si el proyecto lo tiene).
- [ ] No hay colores, tamaños de letra ni radios escritos a mano en pantallas (buscar `Color(0x` y `fontSize:` fuera de `lib/paqsuite/`).
- [ ] Las 8 paletas y los 3 tamaños se ven bien en Inicio, Pedidos, Carga y Configuración; el cambio se aplica al instante y queda guardado.
- [ ] No hay menú lateral; la barra inferior tiene Inicio, Pedidos, Informes y Más, y cada destino conserva su estado.
- [ ] Recorrido 1: ingresar → Nuevo pedido → elegir cliente → agregar 2 artículos → Confirmar → Grabar pedido → aparece en **Ingresados** (`estado = 0`).
- [ ] Recorrido 2: con un artículo cargado, abrir Stock desde la carga → agregar otro artículo desde Stock → vuelve a la carga con los 2 → X → «Seguir después» → aparece el aviso de pedido en curso en Inicio → «Continuar» → está todo.
- [ ] Cerrar la app con un pedido en curso y volver a abrirla: el pedido sigue.
- [ ] Bonificaciones 1, 2 y 3 en la cabecera (sin la ventana anterior) y Neta igual al cálculo actual.
- [ ] Sin permiso, los campos de cabecera se ven deshabilitados igual que hoy.
- [ ] El importe del pedido coincide con la **web** para el mismo pedido; **Ver totales** muestra Subtotal / IVA / Total; el editor de renglón muestra el desglose de importes como en web.
- [ ] Cabecera con **Perfil de pedido**, **Fecha de entrega** y **5 leyendas** (60 caracteres c/u); configuración ofrece los **5 idiomas** de la web.
- [ ] Listados Presupuestos / Ingresados / Pendientes con las **mismas acciones** que la web según estado.
- [ ] Eliminar pide confirmación; quitar un renglón ofrece Deshacer.
- [ ] Todos los botones y campos miden al menos 48 de alto o de área táctil.
- [ ] Con «Amplio», ningún texto queda cortado en Carga ni en las tarjetas.

---

## 6. Textos fijos

| Dónde | Texto |
|---|---|
| Barra inferior | Inicio · Pedidos · Informes · Más |
| Inicio | Hola, ‹usuario› · Nuevo pedido · Cargá un pedido o un presupuesto · Pedidos · Informes · Últimos pedidos · Ver todos |
| Listados | Presupuestos · Ingresados · Pendientes · Buscar cliente o pedido · Ordenar por · Fecha · Cliente · Total · Ascendente · Descendente |
| Estados | Presupuesto · Ingresado · Pendiente de envío |
| Vacíos | No hay presupuestos · No hay ingresados · No hay pendientes · Acá aparecen los pedidos grabados que todavía no se enviaron a la gestión. · Sin resultados |
| Carga | Nuevo pedido · Editar ‹código› · Cliente · Artículos · Confirmar · Siguiente · Elegí el cliente · Cambiar · Saldo deudor · Sin deuda · Condiciones · Perfil de pedido · Fecha de entrega · Bonificaciones (%) · Neta · Se editan según los permisos del usuario. · Agregar artículo · Todavía no agregaste artículos · Precio unitario · Bonificación % · Cantidad · Importe · Ver importes · Agregar al pedido · Guardar · Quitar · Entrega · Observaciones y leyendas · Leyenda 1 · Leyenda 2 · Leyenda 3 · Leyenda 4 · Leyenda 5 · Resumen · Ver totales · Subtotal · IVA · Total · Grabar presupuesto · Grabar pedido |
| Salir de la carga | ¿Salir del pedido? · Seguir después · Descartar pedido · Seguir cargando · Guardamos el pedido en curso. |
| Pedido en curso | Pedido en curso · Editando ‹código› · Continuar · Descartar · ¿Descartar el pedido en curso? |
| Grabado | Pedido grabado · Presupuesto grabado · Cambios grabados · Listo · Cargar otro pedido |
| Stock | Stock · Sin stock · Stock ‹n› · Agregar al pedido · Ya está en el pedido (‹n› u.) · Volver al pedido |
| Más | Empresas · Cambiar de empresa · Configuración · Servidor, idioma y apariencia · Cerrar sesión · ¿Cerrar sesión? |
| Configuración | Conexión · URL del servidor · Probar conexión · Idioma · Apariencia · Color · Tamaño de texto · Compacto · Estándar · Amplio · Guardar · Configuración guardada. |

---

## 7. Decisiones de producto confirmadas

Estas respuestas **cierran** los puntos que antes estaban abiertos. Si la Fase 0 (M1–M12) contradice algo de acá, **frená y avisame** antes de seguir.

| # | Tema | Decisión |
|---|---|---|
| 1 | **Presupuestos en el móvil** (M7) | **Sí.** Incluir grabación de presupuestos y listado **Presupuestos ingresados**, como en el prototipo y en la web. |
| 2 | **Pedido recién grabado** (M8) | Tras **Grabar pedido**, el comprobante aparece en **Ingresados** (**`estado = 0`**), no en Pendientes. |
| 3 | **Idiomas** (M4) | Los **mismos que la web**: español, inglés, portugués, francés e italiano. |
| 4 | **Informes** (M10) | Campos según servicio; **fecha de proceso** si viene del backend. Umbrales de stock en chips: **0** = sin stock (`err`), **menos de 50** = advertencia (`warn`), resto `ok`. |
| 5 | **Perfil de pedido, Fecha de entrega y leyendas** | **Agregar** Perfil de pedido y Fecha de entrega en la carga (misma semántica que web). **Cinco leyendas** (1–5), no solo tres; tope 60 caracteres c/u como en web. |
| 6 | **Importes y precios** | Mantener el total visible en la barra de carga. Además, botón/acción para ver **todos los precios e importes que muestra la web**: desglose por renglón (bruto, neto, IVA, neto c/IVA, etc.) y totales **Subtotal / IVA / Total** (referencia: `pantalla-carga-comprobante-ui.md` y componentes web de carga). |
| 7 | **Bonificación del renglón** (M6) | Valor inicial **0,00** (como hoy en la captura); misma regla que relevá M6 si difiere en código. |
| 8 | **Acciones en listados** (M11) | **Igual que la web** para Ingresados, Pendientes y Presupuestos (editar, eliminar, ver detalle, deshacer si aplica en web, etc.). |
| 9 | **Tamaños de texto móviles** | **13 / 15 / 17** (títulos **18 / 20 / 22**), equivalente a densidades web. |
| 10 | **Listas grandes** (M12) | Si clientes o artículos vienen **paginados**, la búsqueda de la hoja debe **consultar el servicio**, no filtrar solo en memoria; avisame antes de cambiar el comportamiento actual. |

---

## 8. Qué entregar

- **Fase 0:** tabla **M1–M12**; documentos **D0.1** y **D0.2** (más índice y propuesta de reglas Cursor según §1.2). Esperá mi revisión de D0.1/D0.2 antes de iniciar Fase 1, salvo que yo indique lo contrario en el chat.
- **Fases 1–4:** al final, lista de archivos creados y modificados, confirmación de cumplimiento de la sección 7, y capturas de Inicio, Pedidos, Carga (los 3 pasos), Stock desde la carga y Configuración, con la paleta PaqSystems y con la paleta Oscuro.

---

## 9. Pasos para Maby (antes de pasarle esto a Cursor)

1. Descargá las fuentes desde Google Fonts (en el navegador):
   - Entrá a fonts.google.com, buscá **IBM Plex Sans**, tocá **Get font** y después **Download all**. Del .zip, copiá `IBMPlexSans-Regular.ttf`, `IBMPlexSans-Medium.ttf` e `IBMPlexSans-SemiBold.ttf` (si vienen dentro de la carpeta `static`, tomalos de ahí).
   - Repetí con **Space Grotesk**: de la carpeta `static` del .zip, copiá `SpaceGrotesk-Medium.ttf`, `SpaceGrotesk-SemiBold.ttf` y `SpaceGrotesk-Bold.ttf`.
   - Pegá los 6 archivos en la carpeta **`assets/fonts/`** del proyecto Flutter (creala si no existe) desde el Explorador de archivos.
2. En Cursor, abrí el proyecto de la app móvil y adjuntá en el chat este documento, `ps_theme.dart` y `mobile.html`.
3. Pedile: «Ejecutá la Fase 0 de INSTRUCCIONES_CURSOR_MOBILE_FLUTTER.md: tabla M1–M12 y documentos D0.1 y D0.2 (§1.2)». Revisá la tabla y los documentos; las decisiones de producto están en la **sección 7** — solo frenalo si algo contradice lo confirmado ahí. Aprueba D0.1/D0.2 antes de que siga con las fases 1 a 4.
4. Cuando termine, subí los cambios con GitHub Desktop como siempre (revisá en la lista de cambios que estén `lib/paqsuite/…`, `assets/fonts/…`, `pubspec.yaml` y las pantallas).
