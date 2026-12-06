-- CC #29 slice A-4 — consulta stock (list + lookup por JSON).

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_stock_list_internal
    @q NVARCHAR(200) = NULL,
    @incluir_comprometido_web BIT = 1,
    @page INT = 1,
    @page_size INT = 20,
    @codigos_json NVARCHAR(MAX) = NULL,
    @paginate BIT = 1
AS
BEGIN
    SET NOCOUNT ON;

    IF @paginate = 1
    BEGIN
        IF @page < 1
            SET @page = 1;

        IF @page_size < 1
            SET @page_size = 20;

        IF @page_size > 100
            SET @page_size = 100;
    END;

    DECLARE @offset INT = (@page - 1) * @page_size;
    DECLARE @search NVARCHAR(210) = NULLIF(LTRIM(RTRIM(@q)), N'');
    DECLARE @has_articulos BIT = CASE WHEN OBJECT_ID(N'dbo.pq_pedidosweb_articulos', N'U') IS NOT NULL THEN 1 ELSE 0 END;
    DECLARE @has_pedidos BIT = CASE
        WHEN @incluir_comprometido_web = 1
            AND OBJECT_ID(N'dbo.pq_pedidosweb_pedidosdetalle', N'U') IS NOT NULL
            AND OBJECT_ID(N'dbo.pq_pedidosweb_pedidoscabecera', N'U') IS NOT NULL
        THEN 1 ELSE 0 END;
    DECLARE @has_stockeable BIT = CASE
        WHEN @has_articulos = 1 AND COL_LENGTH(N'dbo.pq_pedidosweb_articulos', N'stockeable') IS NOT NULL THEN 1 ELSE 0 END;
    DECLARE @fecha_proceso_meta DATETIME2 = NULL;
    DECLARE @sql NVARCHAR(MAX);
    DECLARE @searchLike NVARCHAR(220) = NULL;

    IF @search IS NOT NULL
        SET @searchLike = N'%' + @search + N'%';

    SELECT @fecha_proceso_meta = MAX(s.uma_fecha)
    FROM dbo.pq_pedidosweb_stock AS s WITH (NOLOCK);

    SET @sql = N'
SELECT';

    IF @paginate = 1
        SET @sql = @sql + N'
    COUNT(1) OVER () AS total,
    @fecha_proceso_meta AS fecha_proceso_metadata,';

    SET @sql = @sql + N'
    s.cod_articulo AS cod_articulo,';

    IF @has_articulos = 1
        SET @sql = @sql + N'
    COALESCE(a.descripcion, N'''') AS descripcion,';
    ELSE
        SET @sql = @sql + N'
    CAST(N'''' AS NVARCHAR(255)) AS descripcion,';

    SET @sql = @sql + N'
    s.stock AS stock,
    s.comprometido AS comprometido,';

    IF @has_pedidos = 1
        SET @sql = @sql + N'
    ISNULL(cw.comprometido_web, 0) AS comprometido_web,
    (s.stock - s.comprometido - ISNULL(cw.comprometido_web, 0)) AS disponible_neto,';
    ELSE
        SET @sql = @sql + N'
    CAST(0 AS DECIMAL(18, 4)) AS comprometido_web,
    (s.stock - s.comprometido) AS disponible_neto,';

    IF @has_articulos = 1
        SET @sql = @sql + N'
    a.[base] AS cod_base,
    CASE WHEN NULLIF(LTRIM(RTRIM(a.[base])), N'''') IS NOT NULL THEN bs.stock_base END AS stock_base,
    CASE WHEN NULLIF(LTRIM(RTRIM(a.[base])), N'''') IS NOT NULL THEN bs.comprometido_base END AS comprometido_base,';
    ELSE
        SET @sql = @sql + N'
    CAST(NULL AS NVARCHAR(50)) AS cod_base,
    CAST(NULL AS DECIMAL(18, 4)) AS stock_base,
    CAST(NULL AS DECIMAL(18, 4)) AS comprometido_base,';

    IF @has_articulos = 1 AND @has_pedidos = 1
        SET @sql = @sql + N'
    CASE WHEN NULLIF(LTRIM(RTRIM(a.[base])), N'''') IS NOT NULL THEN ISNULL(bw.comprometido_base_web, 0) END AS comprometido_base_web,
    CASE
        WHEN NULLIF(LTRIM(RTRIM(a.[base])), N'''') IS NOT NULL
        THEN (bs.stock_base - bs.comprometido_base - ISNULL(bw.comprometido_base_web, 0))
    END AS disponible_neto_base';
    ELSE IF @has_articulos = 1
        SET @sql = @sql + N'
    CAST(NULL AS DECIMAL(18, 4)) AS comprometido_base_web,
    CASE
        WHEN NULLIF(LTRIM(RTRIM(a.[base])), N'''') IS NOT NULL
        THEN (bs.stock_base - bs.comprometido_base)
    END AS disponible_neto_base';
    ELSE
        SET @sql = @sql + N'
    CAST(NULL AS DECIMAL(18, 4)) AS comprometido_base_web,
    CAST(NULL AS DECIMAL(18, 4)) AS disponible_neto_base';

    SET @sql = @sql + N'
FROM dbo.pq_pedidosweb_stock AS s WITH (NOLOCK)';

    IF @has_articulos = 1
        SET @sql = @sql + N'
LEFT JOIN dbo.pq_pedidosweb_articulos AS a WITH (NOLOCK)
    ON s.cod_articulo = a.codigo';

    IF @has_pedidos = 1
        SET @sql = @sql + N'
LEFT JOIN (
    SELECT d.cod_articulo, SUM(d.cantidad) AS comprometido_web
    FROM dbo.pq_pedidosweb_pedidosdetalle AS d WITH (NOLOCK)
    INNER JOIN dbo.pq_pedidosweb_pedidoscabecera AS c WITH (NOLOCK)
        ON d.cod_pedido = c.cod_pedido
    WHERE c.estado = 0
    GROUP BY d.cod_articulo
) AS cw ON cw.cod_articulo = s.cod_articulo';

    IF @has_articulos = 1
    BEGIN
        SET @sql = @sql + N'
LEFT JOIN (
    SELECT a2.[base] AS cod_base, SUM(s2.stock) AS stock_base, SUM(s2.comprometido) AS comprometido_base
    FROM dbo.pq_pedidosweb_stock AS s2 WITH (NOLOCK)
    INNER JOIN dbo.pq_pedidosweb_articulos AS a2 WITH (NOLOCK)
        ON s2.cod_articulo = a2.codigo
    WHERE NULLIF(LTRIM(RTRIM(a2.[base])), N'''') IS NOT NULL
    GROUP BY a2.[base]
) AS bs ON bs.cod_base = a.[base]
    AND NULLIF(LTRIM(RTRIM(a.[base])), N'''') IS NOT NULL';

        IF @has_pedidos = 1
            SET @sql = @sql + N'
LEFT JOIN (
    SELECT a3.[base] AS cod_base, SUM(d2.cantidad) AS comprometido_base_web
    FROM dbo.pq_pedidosweb_pedidosdetalle AS d2 WITH (NOLOCK)
    INNER JOIN dbo.pq_pedidosweb_pedidoscabecera AS c2 WITH (NOLOCK)
        ON d2.cod_pedido = c2.cod_pedido
    INNER JOIN dbo.pq_pedidosweb_articulos AS a3 WITH (NOLOCK)
        ON d2.cod_articulo = a3.codigo
    WHERE c2.estado = 0
      AND NULLIF(LTRIM(RTRIM(a3.[base])), N'''') IS NOT NULL
    GROUP BY a3.[base]
) AS bw ON bw.cod_base = a.[base]
    AND NULLIF(LTRIM(RTRIM(a.[base])), N'''') IS NOT NULL';
    END;

    SET @sql = @sql + N'
WHERE 1 = 1';

    IF @codigos_json IS NOT NULL AND LTRIM(RTRIM(@codigos_json)) <> N'' AND @codigos_json <> N'[]'
        SET @sql = @sql + N'
  AND EXISTS (
        SELECT 1
        FROM OPENJSON(@codigos_json) AS jc
        WHERE LTRIM(RTRIM(CAST(jc.[value] AS NVARCHAR(50)))) = s.cod_articulo
    )';

    IF @has_articulos = 1 AND @has_stockeable = 1
        SET @sql = @sql + N'
  AND (a.stockeable IS NULL OR a.stockeable = 1)';

    IF @search IS NOT NULL
    BEGIN
        IF @has_articulos = 1
            SET @sql = @sql + N'
  AND (s.cod_articulo LIKE @searchLike OR a.descripcion LIKE @searchLike)';
        ELSE
            SET @sql = @sql + N'
  AND s.cod_articulo LIKE @searchLike';
    END;

    SET @sql = @sql + N'
ORDER BY s.cod_articulo ASC';

    IF @paginate = 1
        SET @sql = @sql + N'
OFFSET @offset ROWS FETCH NEXT @page_size ROWS ONLY';

    IF @paginate = 1
        EXEC sp_executesql
            @sql,
            N'@fecha_proceso_meta DATETIME2, @offset INT, @page_size INT, @searchLike NVARCHAR(220), @codigos_json NVARCHAR(MAX)',
            @fecha_proceso_meta = @fecha_proceso_meta,
            @offset = @offset,
            @page_size = @page_size,
            @searchLike = @searchLike,
            @codigos_json = @codigos_json;
    ELSE
        EXEC sp_executesql
            @sql,
            N'@searchLike NVARCHAR(220), @codigos_json NVARCHAR(MAX)',
            @searchLike = @searchLike,
            @codigos_json = @codigos_json;
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_stock_list
    @q NVARCHAR(200) = NULL,
    @incluir_comprometido_web BIT = 1,
    @page INT = 1,
    @page_size INT = 20
AS
BEGIN
    SET NOCOUNT ON;

    EXEC dbo.pq_sp_pedidosweb_stock_list_internal
        @q = @q,
        @incluir_comprometido_web = @incluir_comprometido_web,
        @page = @page,
        @page_size = @page_size,
        @codigos_json = NULL,
        @paginate = 1;
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_stock_disponibilidad_lookup
    @codigos_json NVARCHAR(MAX),
    @incluir_comprometido_web BIT = 1
AS
BEGIN
    SET NOCOUNT ON;

    IF @codigos_json IS NULL OR LTRIM(RTRIM(@codigos_json)) = N'' OR @codigos_json = N'[]'
        RETURN;

    EXEC dbo.pq_sp_pedidosweb_stock_list_internal
        @q = NULL,
        @incluir_comprometido_web = @incluir_comprometido_web,
        @page = 1,
        @page_size = 2147483647,
        @codigos_json = @codigos_json,
        @paginate = 0;
END;
GO