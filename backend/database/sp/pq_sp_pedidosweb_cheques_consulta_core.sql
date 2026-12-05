-- CC #29 slice A-2 — consulta cheques (list paginado + visibilidad).

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_cheques_list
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
    DECLARE @col_cliente SYSNAME;
    DECLARE @col_banco SYSNAME;
    DECLARE @col_importe SYSNAME;
    DECLARE @col_origen SYSNAME;
    DECLARE @col_estado SYSNAME;
    DECLARE @fecha_proceso_meta DATETIME2 = NULL;
    DECLARE @sql NVARCHAR(MAX);
    DECLARE @cod NVARCHAR(50) = NULLIF(LTRIM(RTRIM(@cod_cliente)), N'');

    IF COL_LENGTH(N'dbo.pq_pedidosweb_cheques', N'cod_cliente') IS NOT NULL
        SET @col_cliente = N'cod_cliente';
    ELSE
        SET @col_cliente = N'cod_client';

    IF COL_LENGTH(N'dbo.pq_pedidosweb_cheques', N'Banco') IS NOT NULL
        SET @col_banco = N'Banco';
    ELSE
        SET @col_banco = N'banco';

    IF COL_LENGTH(N'dbo.pq_pedidosweb_cheques', N'Importe') IS NOT NULL
        SET @col_importe = N'Importe';
    ELSE
        SET @col_importe = N'importe';

    IF COL_LENGTH(N'dbo.pq_pedidosweb_cheques', N'Origen') IS NOT NULL
        SET @col_origen = N'Origen';
    ELSE
        SET @col_origen = N'origen';

    IF COL_LENGTH(N'dbo.pq_pedidosweb_cheques', N'Estado') IS NOT NULL
        SET @col_estado = N'Estado';
    ELSE
        SET @col_estado = N'estado';

    SELECT @fecha_proceso_meta = MAX(ch.fecha_proceso)
    FROM dbo.pq_pedidosweb_cheques AS ch WITH (NOLOCK);

    SET @sql = N'
SELECT
    COUNT(1) OVER () AS total,
    @fecha_proceso_meta AS fecha_proceso_metadata,
    LTRIM(RTRIM(CAST(ch.interno AS NVARCHAR(50)))) AS interno,
    LTRIM(RTRIM(CAST(ch.numero AS NVARCHAR(50)))) AS numero,
    LTRIM(RTRIM(CAST(ch.' + QUOTENAME(@col_cliente) + N' AS NVARCHAR(50)))) AS cod_cliente,
    COALESCE(NULLIF(LTRIM(RTRIM(c.nombre)), N''''), N'''') AS nombre_cliente,
    LTRIM(RTRIM(CAST(ch.' + QUOTENAME(@col_banco) + N' AS NVARCHAR(200)))) AS banco,
    ch.fecha AS fecha,
    ch.' + QUOTENAME(@col_importe) + N' AS importe,
    LTRIM(RTRIM(CAST(ch.' + QUOTENAME(@col_origen) + N' AS NVARCHAR(100)))) AS origen,
    LTRIM(RTRIM(CAST(ch.' + QUOTENAME(@col_estado) + N' AS NVARCHAR(100)))) AS estado
FROM dbo.pq_pedidosweb_cheques AS ch WITH (NOLOCK)
LEFT JOIN dbo.pq_pedidosweb_clientes AS c WITH (NOLOCK)
    ON LTRIM(RTRIM(c.cod_client)) = LTRIM(RTRIM(CAST(ch.' + QUOTENAME(@col_cliente) + N' AS NVARCHAR(50))))
INNER JOIN dbo.fn_pq_pedidosweb_visible_clientes(@user_id) AS vis
    ON vis.cod_client = LTRIM(RTRIM(CAST(ch.' + QUOTENAME(@col_cliente) + N' AS NVARCHAR(50))))
WHERE (@cod IS NULL OR LTRIM(RTRIM(CAST(ch.' + QUOTENAME(@col_cliente) + N' AS NVARCHAR(50)))) = @cod)
  AND (
        LTRIM(RTRIM(CAST(ch.' + QUOTENAME(@col_estado) + N' AS NVARCHAR(100)))) = N''En cartera''
        OR CAST(ch.fecha AS date) >= CAST(GETDATE() AS date)
      )
ORDER BY ch.fecha DESC, ch.' + QUOTENAME(@col_cliente) + N' ASC, ch.numero ASC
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