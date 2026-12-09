# GEN-101 — Verificación UI profesional (PedidosWeb)

Checklist de humo visual del piloto. Un punto por vez. No cambia negocio, APIs ni SP.

SoT visual: Framework `SPEC-001-ui-profesional-paqsuite`. Adopción host: `TR-SPEC-101-071`. Carga y asistente: `TR-SPEC-101-072`.

Entorno: `http://127.0.0.1:3010/?cliente=dev` con `PAQ_REPO_LAB=1`.

Criterio común de cada punto: la pantalla abre, usa controles DevExtreme del SDK y el documento tiene `data-ps-theme` (tokens `--ps-*` cargados). Estado inicial: **Pendiente**.

| # | Minipunto | GEN | Ruta | Estado |
|---|-----------|-----|------|--------|
| 1 | Login | GEN-04 | `/login` | Aprobado |
| 2 | Olvidé la contraseña | GEN-04 | `/forgot-password` | Aprobado |
| 3 | Nueva contraseña | GEN-04 | `/reset-password` | Aprobado |
| 4 | Cambiar la contraseña | GEN-04 | `/change-password` | Aprobado |
| 5 | UI principal, incluido el menú avatar | GEN-01, GEN-08, GEN-19 | `/dashboard` | En prueba — menú avatar |
| 6 | Grillas | GEN-11 | consulta con `ProcessDataGrid` (ej. historial de ventas) | Aprobado |
| 7 | Pivots | GEN-12 | la misma consulta en vista pivot | Aprobado |
| 8 | Carga de parámetros | GEN-10 | `/general/parametros` | Aprobado |
| 9 | Menú seguridad | GEN-06 | `/admin/empresas`, `/admin/usuarios`, `/admin/roles`, `/admin/permisos` | Pendiente |
| 10 | Importar Excel | GEN-14 | importación Excel de pedidos | Aprobado |
| 11 | Control de plantillas | GEN-11, GEN-15 | selector Guardar como de grilla o pivot | Aprobado — visto con grillas y pivots |
| 12 | Tareas programadas | GEN-13 | `/general/tareas-programadas` | Aprobado |
| 13 | Smart Capture | GEN-03 | panel del asistente en carga de pedidos | Aprobado |
| 14 | Preferencias | GEN-08, GEN-16 | `/preferences` | Aprobado |
| 15 | Asistente IA | GEN-21 | `/chat-assistant` | Pendiente |
| 16 | Diseñador de informes | GEN-15 | diseñador de reportes del proceso | Pendiente |

El punto 5 incluye el menú del avatar: leyenda de la apariencia de la empresa (solo lectura), preferencias, asistente IA, abrir la IA en otra pestaña, cambiar contraseña y cerrar sesión. No incluye la acción «Apariencia…»: la apariencia se define por empresa.

## Cómo se cierra un punto

1. Abrir solo esa ruta.
2. Anotar **Visto** o el defecto (pantalla vieja, error, ruta que no abre).
3. Pasar al número siguiente. No se adelantan puntos.
