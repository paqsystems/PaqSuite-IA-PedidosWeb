/*
  Plantilla idempotente — EMPRESAS_CONEXION pilotos pedidosweb2026
  Ejecutar en PAQSYSTEMS (diccionario). Ajustar host/database/credenciales por ops.
  Requiere SP: pq_sp_empresas_conexion_get (Framework / GEN-34).
*/
-- Ejemplo conceptual; columnas reales según esquema PAQSYSTEMS en su instalación.
-- NO ejecutar sin revisar nombres de columnas en el diccionario del cliente.

/*
INSERT INTO EMPRESAS_CONEXION (cliente, proyecto, database_name, server_name, activo, ...)
SELECT 'DESARROLLO', 'pedidosweb', N'paqsystems_pedidosweb_desarrollo', @Host, 1
WHERE NOT EXISTS (
  SELECT 1 FROM EMPRESAS_CONEXION WHERE cliente = 'DESARROLLO' AND proyecto = 'pedidosweb'
);

INSERT INTO EMPRESAS_CONEXION (cliente, proyecto, database_name, server_name, activo, ...)
SELECT 'DEMO', 'pedidosweb', N'paqsystems_pedidosweb_demo', @Host, 1
WHERE NOT EXISTS (
  SELECT 1 FROM EMPRESAS_CONEXION WHERE cliente = 'DEMO' AND proyecto = 'pedidosweb'
);
*/

PRINT 'Revisar esquema EMPRESAS_CONEXION en PAQSYSTEMS antes de descomentar INSERTs.';