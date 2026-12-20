-- PedidosWeb: lectura PQ_PARAMETROS_GRAL con forma de fila compatible GEN-10 (list/get).
-- Solo consulta; sin update en PedidosWeb.

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_parametros_list
    @programa NVARCHAR(100)
AS
BEGIN
    SET NOCOUNT ON;

    SELECT
        LTRIM(RTRIM(p.Programa)) AS programa,
        LTRIM(RTRIM(p.Clave)) AS clave,
        UPPER(LEFT(LTRIM(RTRIM(p.tipo_valor)), 1)) AS tipo_valor,
        p.Valor_String AS valor_string,
        p.Valor_Text AS valor_texto,
        p.Valor_Int AS valor_int,
        p.Valor_Decimal AS valor_decimal,
        p.Valor_Bool AS valor_bool,
        p.Valor_DateTime AS valor_fecha,
        CAST(NULL AS NVARCHAR(20)) AS precision_fecha,
        CAST(NULL AS NVARCHAR(MAX)) AS meta_json,
        COALESCE(NULLIF(LTRIM(RTRIM(p.CAPTION)), ''), LTRIM(RTRIM(p.Clave))) AS caption,
        LTRIM(RTRIM(p.TOOLTIP)) AS tooltip
    FROM PQ_parametros_gral AS p WITH (NOLOCK)
    WHERE LOWER(LTRIM(RTRIM(p.Programa))) = LOWER(LTRIM(RTRIM(@programa)))
    ORDER BY COALESCE(NULLIF(LTRIM(RTRIM(p.CAPTION)), ''), LTRIM(RTRIM(p.Clave))) ASC,
             LTRIM(RTRIM(p.Clave)) ASC;
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_parametros_get
    @programa NVARCHAR(100),
    @clave NVARCHAR(150)
AS
BEGIN
    SET NOCOUNT ON;

    SELECT
        LTRIM(RTRIM(p.Programa)) AS programa,
        LTRIM(RTRIM(p.Clave)) AS clave,
        UPPER(LEFT(LTRIM(RTRIM(p.tipo_valor)), 1)) AS tipo_valor,
        p.Valor_String AS valor_string,
        p.Valor_Text AS valor_texto,
        p.Valor_Int AS valor_int,
        p.Valor_Decimal AS valor_decimal,
        p.Valor_Bool AS valor_bool,
        p.Valor_DateTime AS valor_fecha,
        CAST(NULL AS NVARCHAR(20)) AS precision_fecha,
        CAST(NULL AS NVARCHAR(MAX)) AS meta_json,
        COALESCE(NULLIF(LTRIM(RTRIM(p.CAPTION)), ''), LTRIM(RTRIM(p.Clave))) AS caption,
        LTRIM(RTRIM(p.TOOLTIP)) AS tooltip
    FROM PQ_parametros_gral AS p WITH (NOLOCK)
    WHERE LOWER(LTRIM(RTRIM(p.Programa))) = LOWER(LTRIM(RTRIM(@programa)))
      AND LTRIM(RTRIM(p.Clave)) = LTRIM(RTRIM(@clave));
END;
GO