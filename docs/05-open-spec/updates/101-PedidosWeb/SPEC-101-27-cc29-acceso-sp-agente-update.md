# SPEC-101-27-update CC #29 — Acceso de negocio por SP/gateway

Jira: [PIAPEDWEB-68](https://paqsystems.atlassian.net/browse/PIAPEDWEB-68)

| Campo | Valor |
|-------|--------|
| **SPEC origen** | [SPEC-101-27-adopcion-sdk-framework](../../101-PedidosWeb/SPEC-101-27-adopcion-sdk-framework.md) |
| **CC origen** | [Control de Calidad #29](../../../00-ControlCalidad/00-ControlCalidad-PQ.md#control-de-calidad-29) |
| **Estado** | **Especificado** — A1 y C1 01/12/2026 |
| **Alcance** | Auditoría y migración progresiva del acceso de negocio a SP/gateway |
| **HU relacionada** | [HU-101-064-cc29-acceso-sp-agente-update](../../../03-historias-usuario/updates/101-PedidosWeb/HU-101-064-cc29-acceso-sp-agente-update.md) |
| **TR relacionada** | [TR-SPEC-101-27-cc29-acceso-sp-agente-update](../../../04-tareas/updates/101-PedidosWeb/TR-SPEC-101-27-cc29-acceso-sp-agente-update.md) |

## Objetivo

Garantizar que toda consulta o comando de negocio de PedidosWeb pueda ejecutarse
contra una instalación SQL local o mediante un agente/gateway sin enviar SQL
libre desde el runtime del producto.

El host debe invocar contratos de stored procedures mediante adapters. El
gateway debe recibir únicamente el nombre de un contrato permitido y parámetros
tipados; no debe recibir SQL generado por el producto.

## Inventario inicial de superficies

La auditoría de G identifica estas familias:

| Familia | Superficies iniciales | Tratamiento |
|---------|------------------------|-------------|
| Consultas | stock, deuda, cheques, historial, detalle y listados | Migrar a adapters SP/gateway |
| Carga | cabecera, detalle, precios, validaciones y grabación | Migrar persistencia y lecturas de negocio |
| Catálogos de carga | clientes, artículos, listas, perfiles, direcciones y parámetros | Migrar consultas de negocio |
| Asistente | tools de cabecera, cliente y consultas de carga | Reutilizar adapters, sin SQL propio |
| Dashboard | agregados operativos | Migrar consultas de negocio |
| Visibilidad | clientes visibles y reglas comerciales | Contrato de lectura SP/gateway, conservando policy |
| Integración | maestros, transacciones y exportaciones | Mantener adapters SP existentes y completar gaps |
| GEN adoptado | seguridad, emisiones, tareas, pivots, layouts e importación | Verificar bindings SP del SDK; no duplicar motor |

El inventario de G debe registrar por operación el endpoint/proceso,
service/repository, tabla o fuente actual, contrato SP objetivo, parámetros,
modo local/gateway y evidencia de test.

## Contrato de acceso

1. El service de dominio depende de una interfaz de repository/adaptador, nunca
   de `Model::query()`, Query Builder o `DB::select()` directo.
2. El adapter local ejecuta el SP mediante parámetros ligados y normaliza filas
   al DTO del proceso.
3. El adapter gateway invoca el mismo contrato lógico con `agent_id` y
   `client_id` del contexto de instalación.
4. La selección local/gateway pertenece al plumbing de instalación; no se
   duplican reglas de negocio en cada proceso.
5. Los nombres definitivos de SP, firma y resultsets deben quedar en la TR y en
   el manifiesto de instalación antes de implementar cada familia.
6. Las listas de tamaño incierto se resuelven dentro del SP con JOIN/EXISTS,
   tabla temporal o TVP; el host no expande `whereIn()` con resultsets.

## Excepciones permitidas

Quedan fuera de esta migración, con documentación explícita:

- health/readiness;
- autenticación Sanctum y recuperación de contraseña;
- middleware de tenancy y resolución de instalación;
- migraciones/DDL;
- scripts de despliegue de stored procedures;
- tests con fakes sin base real.

La excepción no habilita una segunda vía de acceso para el mismo caso de uso ni
permite usar Eloquent/Query Builder en endpoints de negocio nuevos.

## Criterios de aceptación

- **CA-29-SPEC-01:** existe inventario completo de endpoints/procesos y vía de
  acceso a datos.
- **CA-29-SPEC-02:** cada operación de negocio tiene contrato SP/gateway,
  parámetros y resultsets documentados.
- **CA-29-SPEC-03:** SQL local y gateway comparten la misma firma lógica.
- **CA-29-SPEC-04:** las consultas con universo incierto no generan `IN`/`whereIn`
  expandido desde PHP.
- **CA-29-SPEC-05:** las excepciones permitidas están separadas del runtime de
  dominio y no introducen SQL libre.
- **CA-29-SPEC-06:** los tests prueban al menos un caso local y uno con fake
  gateway por familia migrada.
- **CA-29-SPEC-07:** no se ejecuta DROP, TRUNCATE ni bootstrap destructivo para
  implementar o probar este alcance.

## Revisión A1 — ambigüedad del SPEC

| Eje | Resolución |
|-----|------------|
| Alcance | El runtime de negocio se revisa por las ocho familias del inventario; health, auth, tenancy, DDL y despliegue de SP quedan fuera. |
| Actores | Usuario autenticado y proceso interno autorizado; la instalación puede operar en SQL local o gateway según `agent_id` + `client_id`. |
| Flujo | Controller → service de dominio → adapter de contrato → SP local o gateway; el gateway no recibe SQL libre. |
| Datos | Cada familia documenta operaciones, parámetros, resultsets, paginación y orden en la TR antes de D. |
| Errores | Se conserva el envelope GEN-20 y los códigos funcionales actuales; error de SP/gateway se traduce al error técnico existente sin filtrar SQL. |
| Listas grandes | La visibilidad y cualquier universo runtime se resuelven en SP mediante JOIN/EXISTS, TVP o tabla temporal; nunca mediante expansión PHP incierta. |
| GEN | Cuando el SDK ya provea adapter SP, PedidosWeb verifica el binding y no crea un reemplazo; los gaps se registran como dependencia Framework. |
| Entrega | La migración es incremental por familia, pero el CC no se cierra hasta que el inventario completo y los slices aprobados tengan evidencia. |

### Veredicto A1

**Apto con observaciones.** Puede pasar a A/B porque el alcance, actores,
flujo, excepciones y criterios están definidos. La observación obligatoria es
que cada nombre y firma concreta de SP debe quedar cerrada en C/C1 y en el plan
D1 de la familia antes de tocar código; una operación sin contrato no puede
entrar en D.

## Fuera de alcance

- Reescribir las reglas de negocio de pedidos, visibilidad o cálculos.
- Migrar tablas de dominio a un modelo de datos del Framework.
- Copiar el motor de gateway del Framework al host.
- Cambiar el esquema productivo sin una TR de instalación y consentimiento
  operativo explícito.

## Derivación SDD

Parte G — 01/12/2026. A1 — **Apto con observaciones**. Este update queda
**Pendiente** hasta completar A, B, B1, C y C1.
