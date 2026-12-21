# D0.1 · Alcance Framework móvil PaqSuite vs PedidosWeb móvil

**Versión:** Fase 0 · 19/12/2026  
**Relevamiento:** [FASE0-RELEVAMIENTO-M1-M12.md](./FASE0-RELEVAMIENTO-M1-M12.md)  
**Instructivo:** [INSTRUCCIONES_CURSOR_MOBILE_FLUTTER.md](./INSTRUCCIONES_CURSOR_MOBILE_FLUTTER.md)  
**Código Flutter actual:** `C:\Programacion\Web\PedidosWebMobile\lib\` (paquete `ventas_3`)

---

## 1. Criterios de clasificación (checklist para PR)

Usar en cada PR de la app móvil:

| Pregunta | Si la respuesta es sí → |
|---|---|
| ¿Sirve sin conocer pedidos, stock, deuda, presupuestos ni endpoints de dominio? | **Framework** (`lib/paqsuite/`) |
| ¿Encapsula color, tipografía, radio, spacing o un patrón de UI repetible en cualquier app PaqSuite? | **Framework** |
| ¿Llama a un endpoint PedidosWeb, interpreta `estado`, bonificaciones, permisos de carga o modelos `Pedido*`? | **PedidosWeb** (`lib/features/pedidos/` o equivalente) |
| ¿Es pantalla o flujo de producto (login PedidosWeb, carga, listados, informes)? | **PedidosWeb** |
| ¿Es copia o referencia del frontend web / OpenAPI del monorepo sin portarse a Dart? | **Compartido con web (solo referencia)** — no duplicar lógica en Framework |
| ¿Mezcla widget genérico con texto fijo de dominio (“Grabar presupuesto”)? | Partir: widget **Framework** + textos/callbacks **PedidosWeb** vía i18n y props |

**Regla rápida:** si al renombrar “pedido” por “tarea” deja de tener sentido, no va al Framework.

---

## 2. Mapa de carpetas

### 2.1 Actual (dec-2026)

```
lib/
├── main.dart
├── Screens/
│   ├── Operaciones/     # pantallas producto + HTTP acoplado en widgets
│   └── Selectores/
├── Models/              # DTO + métodos GET/POST (dominio + transporte mezclados)
├── Utils/               # menú, funciones UI, SQLite, app_theme legado
└── diseno/              # theme course (legado)
```

### 2.2 Objetivo tras fases 1–4 (propuesta)

```
lib/
├── main.dart                 # MaterialApp + PsTheme + rutas raíz
├── paqsuite/                 # Framework PaqSuite móvil (reutilizable)
│   ├── theme/
│   │   └── ps_theme.dart     # copia literal del archivo de producto
│   └── widgets/              # PsAppBar, PsNavBar, PsKardexCard, …
├── features/
│   └── pedidosweb/           # dominio PedidosWeb
│       ├── data/             # clientes HTTP, repos (opcional: extraer de Models/)
│       ├── domain/           # modelos puros / estado pedido en curso
│       ├── presentation/     # pantallas §4 del instructivo
│       └── l10n/             # app_es.arb + extensión (o delegación a paqsuite l10n genérico)
└── legacy/                   # Propuesta: migración gradual desde Screens/ (borrar al vaciar)
```

**Nota:** M2 muestra que hoy no hay `features/` ni `paqsuite/`; la migración puede ser incremental pantalla por pantalla.

---

## 3. Inventario ítem → capa

| Ítem | Capa | Notas (relevamiento) |
|---|---|---|
| `docs/.../ps_theme.dart` (fuente) | Framework (origen) | Se copia a `lib/paqsuite/theme/ps_theme.dart` sin editar valores |
| `PsTheme`, `PsTokens`, `PsPalette`, `PsTextSize` | Framework | |
| `PsAppBar` … `showPsSnack` (§3 instructivo) | Framework | Props/callbacks para título, acciones, `onTap` |
| Tema legado `Utils/app_theme.dart`, `diseno/design_course_app_theme.dart` | **Reemplazar** | Usar `PsTokens`; no mantener dos sistemas |
| `Utils/funciones.dart` (alertas, AppBar, colores) | PedidosWeb / transitorio | Ir sustituyendo por `showPsDialog`, `PsAppBar` |
| `Utils/servicios.dart` (`grabodatos`, HTTP genérico) | PedidosWeb | Framework solo si se extrae cliente HTTP sin rutas de dominio |
| `Utils/menuprincipal.dart` (Drawer) | **Obsoleto** (producto) | Sustituido por `PsNavBar` (PedidosWeb compone destinos) |
| `Screens/Operaciones/login.dart` | PedidosWeb | Lógica `UsuarioPaq`; UI → Framework |
| `PedidoNuevo.dart`, `PedidoIngresadoModifico.dart` | PedidosWeb | Servicios y permisos existentes |
| `Models/PedidoOnline.dart`, `PedidosIngresados.dart`, etc. | PedidosWeb | Paridad contrato API; referencia web `mapCabeceraApi.ts` |
| `Utils/dbPedidos.dart` | PedidosWeb | Estado “pedido en curso” local |
| `Utils/dbEmpresas.dart` | PedidosWeb | Catálogo empresas + URL |
| `shared_preferences` sesión (`usuario`, `url`, `Modifica*`) | PedidosWeb | Persistencia preferencias producto |
| Textos fijos §6 instructivo | PedidosWeb (+ `.arb`) | Framework: claves genéricas (`ps.config.save`, `ps.dialog.cancel`) |
| OpenAPI / `frontend/src/features/pedidos` | Compartido con web (referencia) | Fuente de verdad negocio; no copiar a `paqsuite/` |
| Capacitor / `frontend` mobile web | Fuera de alcance Flutter | Otro canal; no mezclar código |

---

## 4. Componentes §3 del instructivo → Framework y hooks de app

Todos los de la tabla del instructivo §3 son **100 % Framework** salvo que incorporen copy de dominio (prohibido: textos fijos de pedidos dentro del widget).

| Componente | App define (PedidosWeb) |
|---|---|
| `PsAppBar` | Título, subtítulo, leading (volver/X), `actions` |
| `PsNavBar` | Índice seleccionado, `onDestinationSelected` (4 destinos fijos por producto §6) |
| `PsSection` | Título, ícono opcional, children |
| `PsKardexCard` | Código, estado→`PsStatusChip`, nombre, metadata, importe, menú ⋮ |
| `PsStatusChip` | Label + tono (`ok`/`warn`/…) desde reglas de negocio en app |
| `PsSearchField` | `hint`, `onChanged`, filtro (app decide si local o remoto) |
| `PsSortButton` | Criterios disponibles, orden actual, callback |
| `PsSegmented` | Opciones (Presupuestos/Ingresados/Pendientes), conteos |
| `PsPickerField` | Label, valor, error, `onTap` → abre sheet con datos de servicio |
| `PsOptionSheet` | Lista de opciones (proveniente de API en app) |
| `PsReadOnlyField` | Label + valor |
| `PsQtyStepper` | Valor, mínimo, `onChanged` |
| `PsSummaryStrip` | Labels y valores |
| `PsBottomActionBar` | Total, botones primario/secundario |
| `PsDraftBanner` | Datos pedido en curso, continuar/descartar |
| `PsStepHeader` | Paso actual, completitud, `onStepTap` + reglas (ej. cliente obligatorio) |
| `PsEmptyState` | Título, descripción, CTA opcional |
| `showPsDialog` / `showPsSnack` | Textos y acciones |

---

## 5. Pantallas §4 → composición vs negocio

| Pantalla (§4) | Composición Framework + i18n | Negocio / servicios existentes |
|---|---|---|
| Login | `PsAppBar`, card, `PsPickerField` empresa, campos texto estilizados | `UsuarioPaq`, `dbEmpresas`, `Grabosesion` |
| Configuración | 3× `PsSection`, pickers apariencia/idioma | Prefs URL/idioma/paleta; health API si existe (`mobileHealthApi` en web como referencia) |
| Inicio / Pedidos / Informes / Más | `PsNavBar`, `PsKardexCard`, `PsSegmented`, FAB | Listados `pedidos/*`, contadores, permisos |
| Carga 3 pasos | `PsStepHeader`, `PsBottomActionBar`, sheets | `PedidoOnline`, `dbPedidos`, cálculos importes actuales, permisos `Modifica*` |
| Informes | `PsSearchField`, cards | `Stock`, `DeudaCliente`, `Cheques`, `HistorialVentas` models |
| Detalle / editar | `PsSection`, barra acciones | `PedidoConsulta`, delete/modify API, flags `modificaPedido` |

**Principio:** las fases 1–2 no cambian contratos HTTP ni fórmulas; solo envuelven UI.

---

## 6. Límites explícitos

- El **Framework** no implementa: reglas de bonificación neta, estados 0/99/-1, presupuestos, integración ERP, ni clientes `GET /pedidos/...`.
- La **app PedidosWeb** no define: colores hex sueltos, `fontSize` mágicos ni radios fuera de `PsTokens` en pantallas finales.
- El **Framework** no sustituye la **paridad web** documentada en el monorepo; la app debe converger endpoint a endpoint donde el legado móvil (`api/pedidos`) y la API v1 difieran (**Propuesta:** tabla de equivalencias en un spike antes de presupuestos).

---

## 7. Evolución (paquete/pub aparte)

Orden sugerido de extracción si el Framework pasa a paquete `paqsuite_mobile`:

1. `ps_theme.dart` + assets fonts (sin dependencia de PedidosWeb).
2. Widgets `ps_*.dart` que solo importen `flutter` + `paqsuite/theme`.
3. Utilidades UI (`showPsDialog`, extensiones `BuildContext`).

**Dependencias que rompería:** ninguna hacia `ventas_3/Models`.  
**Permanece en app:** `features/pedidosweb`, SQLite, tokens Bearer, mapeos API.

**Riesgo:** hoy `Models/*.dart` mezclan UI (`BuildContext`) y HTTP — conviene desacoplar antes de publicar Framework.