# D0.2 · Índice · Reglas base móvil PaqSuite (PedidosWeb)

**Fase 0 · 19/12/2026**

## Corpus MONO (norma transversal)

| Documento | Ruta |
|---|---|
| **Patrón Framework móvil Flutter** | [patron-framework-mobile-paqsuite.md](../../00-contexto/_mono/04-mobile/patron-framework-mobile-paqsuite.md) vía junction → `PaqSuite-IA-MONO/docs/00-contexto/04-mobile/` |
| Copia / enlace en este repo | [patron-framework-mobile-paqsuite.md](./patron-framework-mobile-paqsuite.md) (redirect) |

## Documentos PedidosWeb relacionados

| Documento | Ruta |
|---|---|
| Instructivo de implementación | [INSTRUCCIONES_CURSOR_MOBILE_FLUTTER.md](./INSTRUCCIONES_CURSOR_MOBILE_FLUTTER.md) |
| Relevamiento M1–M12 | [FASE0-RELEVAMIENTO-M1-M12.md](./FASE0-RELEVAMIENTO-M1-M12.md) |
| Alcance Framework vs app | [D0-alcance-framework-vs-pedidosweb.md](./D0-alcance-framework-vs-pedidosweb.md) |
| Tema Framework (origen) | [ps_theme.dart](./ps_theme.dart) |
| Prototipo UI | [mobile.html](./mobile.html) |

## Paridad web (referencia monorepo)

- UI auth / temas: `docs/00-contexto/_mono/01-experiencia-base/patron-ui-auth-devextreme.md`
- Carga pedidos web: `frontend/src/features/pedidos/`
- Mobile web (Capacitor, distinto stack): `frontend/src/features/mobile/`

---

## Anexo · Propuesta de reglas Cursor

**No crear ni modificar** `.cursor/rules/` hasta tu OK (Fase 0). Contenido listo para pegar.

### Archivo propuesto: `mono-mobile-flutter-framework.mdc`

**Aplicación sugerida:** `alwaysApply: true` **solo** en repositorios cuyo producto sea app Flutter PaqSuite (PedidosWeb móvil y futuras apps con `lib/paqsuite/`). En el monorepo web PedidosWeb (sin `pubspec.yaml`), usar `alwaysApply: false` y pedir la regla al trabajar en el repo Flutter.

```markdown
---
description: Framework móvil PaqSuite — tema PsTokens, widgets Ps*, sin estilos sueltos en features
globs: "**/*.dart"
alwaysApply: false
---

# Framework móvil PaqSuite (Flutter)

## Stack
- UI nativa Flutter (Material 3). No Capacitor/WebView para pantallas de producto.

## Tema
- Colores y medidas solo desde `PsTheme.build` / `PsTokens.of(context)` en `lib/paqsuite/theme/ps_theme.dart`.
- Prohibido `Color(0x...)`, `fontSize` y radios literales en `lib/features/**` y `lib/Screens/**`.
- Fuentes: IBM Plex Sans + Space Grotesk (`assets/fonts/`, `pubspec.yaml`).

## Componentes
- Controles interactivos reutilizables: widgets `Ps*` en `lib/paqsuite/widgets/` (un archivo `ps_<nombre>.dart` por componente).
- Si DevExtreme/web tiene equivalente en instructivo §3, usar el `Ps*` — no duplicar con widgets ad hoc.
- Textos visibles en Framework: i18n `ps.*`, nunca strings de dominio PedidosWeb.

## Componente nuevo
- Si sirve para otra app móvil PaqSuite → Framework antes de dejarlo en una feature.

## Referencias
- Corpus: docs/00-contexto/_mono/04-mobile/patron-framework-mobile-paqsuite.md
- PedidosWeb: docs/02-producto/PedidosWeb-Mobile/INSTRUCCIONES_CURSOR_MOBILE_FLUTTER.md
```

### Archivo propuesto: `mono-mobile-flutter-producto.mdc`

**Aplicación sugerida:** `alwaysApply: true` en repo Flutter PedidosWeb junto con la regla framework. Complementa regla §0.3 del instructivo.

```markdown
---
description: PedidosWeb móvil — paridad negocio/API con web; sin lógica de dominio en paqsuite
globs: "**/*.dart"
alwaysApply: false
---

# PedidosWeb móvil · Producto

## Paridad
- Mismas reglas de negocio, validaciones, permisos, estados e importes que PedidosWeb web.
- Mismos contratos HTTP (paths, JSON, auth Bearer) salvo spike documentado de legado `api/pedidos` vs API v1.
- No duplicar cálculos inventados en UI: reutilizar servicios/modelos existentes de la app.

## Framework vs app
- `lib/paqsuite/`: solo UI transversal; cero endpoints ni modelos `Pedido*`/`Cliente*`.
- Features/pantallas: integración, estado pedido en curso, SQLite local, permisos `Modifica*`.

## Campos y flujos confirmados (instructivo §7)
- Presupuestos + listado; ingresados `estado = 0` tras grabar pedido; perfil + fecha entrega + 5 leyendas; i18n es/en/pt/fr/it; umbrales stock 0 / <50.

## Base de datos
- No ejecutar bootstrap destructivo del monorepo web desde la app móvil.

## Referencias
- frontend/src/features/pedidos/
- docs/02-producto/PedidosWeb-Mobile/INSTRUCCIONES_CURSOR_MOBILE_FLUTTER.md (§7)
```

### **Propuesta** de alcance `alwaysApply`

| Regla | Repo PedidosWeb monorepo (web) | Repo `PedidosWebMobile` (Flutter) |
|---|---|---|
| `mono-mobile-flutter-framework.mdc` | No automática (`globs` dart vacío o false) | **Sí** cuando exista `lib/paqsuite/` |
| `mono-mobile-flutter-producto.mdc` | No automática | **Sí** en Flutter PedidosWeb |

---

## Próximo paso

Tras tu **aprobación** de D0.1 y este índice/D0.2, iniciar **Fase 1** en el proyecto Flutter (`PedidosWebMobile`): tema, fuentes y `MaterialApp` con `PsTheme`.