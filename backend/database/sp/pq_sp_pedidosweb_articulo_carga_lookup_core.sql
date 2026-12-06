-- CC #29 slice C-2 — búsqueda de artículos para carga de comprobante (una query).

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_articulo_carga_lookup_list
    @q NVARCHAR(200) = NULL,
    @page_size INT = 20,
    @cod_lista INT = 0,
    @codigos_json NVARCHAR(MAX) = NULL,
    @solo_catalogo BIT = 0
AS
BEGIN
    SET NOCOUNT ON;

    IF @page_size < 1
        SET @page_size = 20;

    IF @page_size > 10000
        SET @page_size = 10000;

    DECLARE @search NVARCHAR(210) = NULLIF(LTRIM(RTRIM(@q)), N'');
    DECLARE @searchLike NVARCHAR(220) = NULL;
    DECLARE @filter_by_codes BIT = CASE
        WHEN @codigos_json IS NOT NULL AND LTRIM(RTRIM(@codigos_json)) NOT IN (N'', N'[]') THEN 1
        ELSE 0
    END;

    IF @search IS NOT NULL
        SET @searchLike = N'%' + @search + N'%';

    DECLARE @has_stock BIT = CASE
        WHEN OBJECT_ID(N'dbo.pq_pedidosweb_stock', N'U') IS NOT NULL THEN 1
        ELSE 0
    END;
    DECLARE @has_lista BIT = CASE
        WHEN @cod_lista > 0 AND OBJECT_ID(N'dbo.pq_pedidosweb_listaprecios_articulos', N'U') IS NOT NULL THEN 1
        ELSE 0
    END;
    DECLARE @has_pedidos BIT = CASE
        WHEN OBJECT_ID(N'dbo.pq_pedidosweb_pedidosdetalle', N'U') IS NOT NULL
            AND OBJECT_ID(N'dbo.pq_pedidosweb_pedidoscabecera', N'U') IS NOT NULL THEN 1
        ELSE 0
    END;
    DECLARE @use_disponible BIT = CASE
        WHEN @solo_catalogo = 1 OR @has_stock = 0 THEN 0
        ELSE 1
    END;

    DECLARE @has_equiv BIT = CASE
        WHEN COL_LENGTH(N'dbo.pq_pedidosweb_articulos', N'equivalencia_ventas') IS NOT NULL THEN 1
        ELSE 0
    END;
    DECLARE @has_stockeable BIT = CASE
        WHEN COL_LENGTH(N'dbo.pq_pedidosweb_articulos', N'stockeable') IS NOT NULL THEN 1
        ELSE 0
    END;
    DECLARE @has_especial BIT = CASE
        WHEN COL_LENGTH(N'dbo.pq_pedidosweb_articulos', N'especial') IS NOT NULL THEN 1
        ELSE 0
    END;

    IF @use_disponible = 1
    BEGIN
        ;WITH pedidos_ingresados AS (
            SELECT
                pd.cod_articulo,
                SUM(pd.cantidad) AS comprometido_web
            FROM dbo.pq_pedidosweb_pedidosdetalle AS pd WITH (NOLOCK)
            INNER JOIN dbo.pq_pedidosweb_pedidoscabecera AS pc WITH (NOLOCK)
                ON pd.cod_pedido = pc.cod_pedido
            WHERE pc.estado = 0
            GROUP BY pd.cod_articulo
        ),
        pedidos_ingresados_base AS (
            SELECT
                LTRIM(RTRIM(CAST(a.[base] AS NVARCHAR(50)))) AS cod_base,
                SUM(piw.comprometido_web) AS comprometido_base_web
            FROM pedidos_ingresados AS piw
            INNER JOIN dbo.pq_pedidosweb_articulos AS a WITH (NOLOCK)
                ON a.codigo = piw.cod_articulo
            WHERE NULLIF(LTRIM(RTRIM(CAST(a.[base] AS NVARCHAR(50)))), N'') IS NOT NULL
            GROUP BY LTRIM(RTRIM(CAST(a.[base] AS NVARCHAR(50))))
        )
        SELECT TOP (@page_size)
            a.codigo,
            a.descripcion,
            a.porc_iva,
            a.bonificacion,
            CASE WHEN @has_equiv = 1 THEN a.equivalencia_ventas ELSE CAST(1 AS DECIMAL(18, 4)) END AS equivalencia_ventas,
            CASE WHEN @has_stockeable = 1 THEN CAST(ISNULL(a.stockeable, 1) AS bit) ELSE CAST(1 AS bit) END AS stockeable,
            CASE WHEN @has_especial = 1 THEN CAST(ISNULL(a.especial, 0) AS bit) ELSE CAST(0 AS bit) END AS especial,
            CASE WHEN @has_lista = 1 THEN ISNULL(lp.precio, 0) ELSE CAST(0 AS DECIMAL(18, 4)) END AS precio,
            (ISNULL(s.stock, 0) - ISNULL(s.comprometido, 0) - CASE WHEN @has_pedidos = 1 THEN ISNULL(piw.comprometido_web, 0) ELSE 0 END) AS disponible_neto,
            CASE
                WHEN NULLIF(LTRIM(RTRIM(CAST(a.[base] AS NVARCHAR(50)))), N'') IS NULL THEN NULL
                ELSE (
                    ISNULL(s_base.stock, 0) - ISNULL(s_base.comprometido, 0)
                    - CASE WHEN @has_pedidos = 1 THEN ISNULL(pib.comprometido_base_web, 0) ELSE 0 END
                )
            END AS disponible_neto_base
        FROM dbo.pq_pedidosweb_articulos AS a WITH (NOLOCK)
        LEFT JOIN dbo.pq_pedidosweb_stock AS s WITH (NOLOCK)
            ON s.cod_articulo = a.codigo
        LEFT JOIN dbo.pq_pedidosweb_stock AS s_base WITH (NOLOCK)
            ON s_base.cod_articulo = LTRIM(RTRIM(CAST(a.[base] AS NVARCHAR(50))))
            AND NULLIF(LTRIM(RTRIM(CAST(a.[base] AS NVARCHAR(50)))), N'') IS NOT NULL
        LEFT JOIN pedidos_ingresados AS piw
            ON @has_pedidos = 1 AND piw.cod_articulo = a.codigo
        LEFT JOIN pedidos_ingresados_base AS pib
            ON @has_pedidos = 1
            AND pib.cod_base = LTRIM(RTRIM(CAST(a.[base] AS NVARCHAR(50))))
            AND NULLIF(LTRIM(RTRIM(CAST(a.[base] AS NVARCHAR(50)))), N'') IS NOT NULL
        LEFT JOIN dbo.pq_pedidosweb_listaprecios_articulos AS lp WITH (NOLOCK)
            ON @has_lista = 1 AND lp.cod_articulo = a.codigo AND lp.cod_lista = @cod_lista
        WHERE 1 = 1
            AND (
                @filter_by_codes = 0
                OR EXISTS (
                    SELECT 1
                    FROM OPENJSON(@codigos_json) AS c
                    WHERE LTRIM(RTRIM(CAST(c.value AS NVARCHAR(64)))) = a.codigo
                )
            )
            AND (
                @filter_by_codes = 1
                OR (
                    (a.usa_esc IS NULL OR UPPER(LTRIM(RTRIM(CAST(a.usa_esc AS NVARCHAR(20))))) <> N'B')
                    AND NOT EXISTS (
                        SELECT 1
                        FROM dbo.pq_pedidosweb_articulos AS pw_art_presentacion WITH (NOLOCK)
                        WHERE NULLIF(LTRIM(RTRIM(CAST(pw_art_presentacion.[base] AS NVARCHAR(50)))), N'') IS NOT NULL
                          AND LTRIM(RTRIM(CAST(pw_art_presentacion.[base] AS NVARCHAR(50)))) = LTRIM(RTRIM(CAST(a.codigo AS NVARCHAR(50))))
                          AND LTRIM(RTRIM(CAST(pw_art_presentacion.codigo AS NVARCHAR(50)))) <> LTRIM(RTRIM(CAST(a.codigo AS NVARCHAR(50))))
                    )
                )
            )
            AND (
                @searchLike IS NULL
                OR (ISNULL(CAST(a.codigo AS NVARCHAR(50)), N'') + ISNULL(CAST(a.descripcion AS NVARCHAR(255)), N'')) LIKE @searchLike
            )
        ORDER BY a.descripcion;

        RETURN;
    END;

    SELECT TOP (@page_size)
        a.codigo,
        a.descripcion,
        a.porc_iva,
        a.bonificacion,
        CASE WHEN @has_equiv = 1 THEN a.equivalencia_ventas ELSE CAST(1 AS DECIMAL(18, 4)) END AS equivalencia_ventas,
        CASE WHEN @has_stockeable = 1 THEN CAST(ISNULL(a.stockeable, 1) AS bit) ELSE CAST(1 AS bit) END AS stockeable,
        CASE WHEN @has_especial = 1 THEN CAST(ISNULL(a.especial, 0) AS bit) ELSE CAST(0 AS bit) END AS especial,
        CASE WHEN @has_lista = 1 THEN ISNULL(lp.precio, 0) ELSE CAST(0 AS DECIMAL(18, 4)) END AS precio,
        CAST(0 AS DECIMAL(18, 4)) AS disponible_neto,
        CAST(NULL AS DECIMAL(18, 4)) AS disponible_neto_base
    FROM dbo.pq_pedidosweb_articulos AS a WITH (NOLOCK)
    LEFT JOIN dbo.pq_pedidosweb_listaprecios_articulos AS lp WITH (NOLOCK)
        ON @has_lista = 1 AND lp.cod_articulo = a.codigo AND lp.cod_lista = @cod_lista
    WHERE 1 = 1
        AND (
            @filter_by_codes = 0
            OR EXISTS (
                SELECT 1
                FROM OPENJSON(@codigos_json) AS c
                WHERE LTRIM(RTRIM(CAST(c.value AS NVARCHAR(64)))) = a.codigo
            )
        )
        AND (
            @filter_by_codes = 1
            OR (
                (a.usa_esc IS NULL OR UPPER(LTRIM(RTRIM(CAST(a.usa_esc AS NVARCHAR(20))))) <> N'B')
                AND NOT EXISTS (
                    SELECT 1
                    FROM dbo.pq_pedidosweb_articulos AS pw_art_presentacion WITH (NOLOCK)
                    WHERE NULLIF(LTRIM(RTRIM(CAST(pw_art_presentacion.[base] AS NVARCHAR(50)))), N'') IS NOT NULL
                      AND LTRIM(RTRIM(CAST(pw_art_presentacion.[base] AS NVARCHAR(50)))) = LTRIM(RTRIM(CAST(a.codigo AS NVARCHAR(50))))
                      AND LTRIM(RTRIM(CAST(pw_art_presentacion.codigo AS NVARCHAR(50)))) <> LTRIM(RTRIM(CAST(a.codigo AS NVARCHAR(50))))
                )
            )
        )
        AND (
            @searchLike IS NULL
            OR (ISNULL(CAST(a.codigo AS NVARCHAR(50)), N'') + ISNULL(CAST(a.descripcion AS NVARCHAR(255)), N'')) LIKE @searchLike
        )
    ORDER BY a.descripcion;
END;