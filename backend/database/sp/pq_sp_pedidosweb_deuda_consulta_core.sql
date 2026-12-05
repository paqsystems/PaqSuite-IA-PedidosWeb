-- CC #29 slice A-1 — consulta deuda (list paginado + visibilidad).

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_deuda_list
    @user_id BIGINT,
    @cod_cliente NVARCHAR(50) = NULL,
    @page INT = 1,
    @page_size INT = 20
AS
BEGIN
    SET NOCOUNT ON;

    IF @page < 1
        SET @page = 1;

    IF @page_size < 1
        SET @page_size = 20;

    IF @page_size > 100
        SET @page_size = 100;

    DECLARE @offset INT = (@page - 1) * @page_size;
    DECLARE @col_tipo SYSNAME;
    DECLARE @col_numero SYSNAME;
    DECLARE @col_fecha SYSNAME;
    DECLARE @col_razon SYSNAME;
    DECLARE @fecha_proceso_meta DATETIME2 = NULL;
    DECLARE @sql NVARCHAR(MAX);
    DECLARE @cod NVARCHAR(50) = NULLIF(LTRIM(RTRIM(@cod_cliente)), N'');

    IF COL_LENGTH(N'dbo.pq_pedidosweb_deuda', N't_comp') IS NOT NULL
    BEGIN
        SET @col_tipo = N't_comp';
        SET @col_numero = N'n_comp';
        SET @col_fecha = N'fecha_emis';
    END
    ELSE
    BEGIN
        SET @col_tipo = N'tipo_comprobante';
        SET @col_numero = N'nro_comprobante';
        SET @col_fecha = N'fecha';
    END;

    IF OBJECT_ID(N'dbo.pq_pedidosweb_clientes', N'U') IS NOT NULL
       AND COL_LENGTH(N'dbo.pq_pedidosweb_clientes', N'razon_soci') IS NOT NULL
        SET @col_razon = N'razon_soci';
    ELSE
        SET @col_razon = N'nombre';

    SELECT @fecha_proceso_meta = MAX(d.fecha_proceso)
    FROM dbo.pq_pedidosweb_deuda AS d WITH (NOLOCK);

    SET @sql = N'
SELECT
    COUNT(1) OVER () AS total,
    @fecha_proceso_meta AS fecha_proceso_metadata,
    LTRIM(RTRIM(d.cod_cliente)) AS cod_cliente,
    COALESCE(NULLIF(LTRIM(RTRIM(c.' + QUOTENAME(@col_razon) + N')), N''''), LTRIM(RTRIM(c.nombre)), N'''') AS razon_social,
    LTRIM(RTRIM(CAST(d.' + QUOTENAME(@col_tipo) + N' AS NVARCHAR(50)))) AS tipo,
    LTRIM(RTRIM(CAST(d.' + QUOTENAME(@col_numero) + N' AS NVARCHAR(50)))) AS numero,
    d.' + QUOTENAME(@col_fecha) + N' AS fecha,
    d.fecha_vto AS vencimiento,
    d.saldo AS saldo
FROM dbo.pq_pedidosweb_deuda AS d WITH (NOLOCK)
LEFT JOIN dbo.pq_pedidosweb_clientes AS c WITH (NOLOCK)
    ON LTRIM(RTRIM(c.cod_client)) = LTRIM(RTRIM(d.cod_cliente))
INNER JOIN dbo.fn_pq_pedidosweb_visible_clientes(@user_id) AS vis
    ON vis.cod_client = LTRIM(RTRIM(d.cod_cliente))
WHERE (@cod IS NULL OR LTRIM(RTRIM(d.cod_cliente)) = @cod)
ORDER BY d.fecha_vto DESC, d.cod_cliente ASC
OFFSET @offset ROWS FETCH NEXT @page_size ROWS ONLY;';

    EXEC sp_executesql
        @sql,
        N'@user_id BIGINT, @cod NVARCHAR(50), @offset INT, @page_size INT, @fecha_proceso_meta DATETIME2',
        @user_id = @user_id,
        @cod = @cod,
        @offset = @offset,
        @page_size = @page_size,
        @fecha_proceso_meta = @fecha_proceso_meta;
END;
GO