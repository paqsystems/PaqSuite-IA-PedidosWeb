/*
  PedidosWeb — CC PQ #43
  Parámetro: ArticulosCargaBusquedaRemota (tipo B, Valor_Bool)

  Tabla operativa por tenant: dbo.PQ_parametros_gral (BD empresa, no PAQSYSTEMS diccionario).

  Multi-instalación Forge: ejecutar este script **en cada base tenant**, por ejemplo:
    paqsystems_pedidosweb_demo
    paqsystems_pedidosweb_quento
    paqsystems_pedidosweb_ankasdelsur
    paqsystems_pedidosweb_expocolor
    paqsystems_pedidosweb_lacapol

  Idempotente: INSERT solo si falta la clave. Default Valor_Bool = 0 (sin regresión).
  Lacapol / catálogos grandes: tras el INSERT, descomentar el bloque UPDATE al final (Valor_Bool = 1).

  Repo: docs/backend/seed/PQ_PARAMETROS_GRAL/PQ_PARAMETROS_GRAL.PedidosWeb.seed.json
*/

SET NOCOUNT ON;

-- Cambiar USE por la BD tenant objetivo antes de ejecutar:
-- USE [paqsystems_pedidosweb_lacapol];
-- GO

DECLARE @Programa   NVARCHAR(50)  = N'PedidosWeb';
DECLARE @Clave      NVARCHAR(128) = N'ArticulosCargaBusquedaRemota';
DECLARE @Caption    NVARCHAR(255) = N'Búsqueda remota de artículos en carga de pedidos';
DECLARE @Tooltip    NVARCHAR(MAX) = N'Si está activo, el catálogo de artículos en la pantalla de carga no se precarga completo: el operador busca con al menos 4 caracteres y confirma con Enter, Tab o flechas. Recomendado en instalaciones con catálogos muy grandes. Si está inactivo, se mantiene la precarga local del catálogo (comportamiento habitual).';

IF OBJECT_ID(N'dbo.PQ_parametros_gral', N'U') IS NULL
BEGIN
    RAISERROR('No existe dbo.PQ_parametros_gral en esta base. Verificá USE [nombre_bd_tenant].', 16, 1);
    RETURN;
END;

IF NOT EXISTS (
    SELECT 1
    FROM dbo.PQ_parametros_gral WITH (NOLOCK)
    WHERE Programa = @Programa
      AND Clave = @Clave
)
BEGIN
    INSERT INTO dbo.PQ_parametros_gral (
        Programa,
        Clave,
        tipo_valor,
        Valor_String,
        Valor_Text,
        Valor_Int,
        Valor_DateTime,
        Valor_Bool,
        Valor_Decimal,
        CAPTION,
        TOOLTIP
    )
    VALUES (
        @Programa,
        @Clave,
        N'B',
        NULL,
        NULL,
        NULL,
        NULL,
        0,
        NULL,
        @Caption,
        @Tooltip
    );

    PRINT 'OK: INSERT ' + @Clave + ' (Valor_Bool=0).';
END
ELSE
    PRINT 'OK: ' + @Clave + ' ya existía (no se modifica el valor).';

/* --- Activar búsqueda remota (solo donde corresponda, ej. Lacapol) ---
UPDATE dbo.PQ_parametros_gral
SET Valor_Bool = 1,
    tipo_valor = N'B',
    CAPTION = @Caption,
    TOOLTIP = @Tooltip
WHERE Programa = @Programa
  AND Clave = @Clave;
PRINT 'OK: UPDATE ' + @Clave + ' Valor_Bool=1.';
--- */

SELECT
    DB_NAME() AS base_datos,
    Programa,
    Clave,
    tipo_valor,
    Valor_Bool,
    CAPTION
FROM dbo.PQ_parametros_gral WITH (NOLOCK)
WHERE Programa = @Programa
  AND Clave = @Clave;