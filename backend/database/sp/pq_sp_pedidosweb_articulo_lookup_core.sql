-- CC #29 slice C-1 — resolución unitaria de artículo (código normalizado ERP).

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_articulo_get
    @codigo NVARCHAR(64)
AS
BEGIN
    SET NOCOUNT ON;

    DECLARE @cod NVARCHAR(64) = NULLIF(LTRIM(RTRIM(@codigo)), N'');

    IF @cod IS NULL
        RETURN;

    SELECT TOP (1)
        a.codigo,
        a.descripcion,
        a.bonificacion,
        a.usa_esc,
        a.base,
        a.valor1,
        a.valor2,
        a.porc_iva,
        a.equivalencia_ventas,
        a.stockeable,
        a.especial
    FROM dbo.pq_pedidosweb_articulos AS a WITH (NOLOCK)
    WHERE a.codigo = @cod
       OR REPLACE(a.codigo, N' ', N'') = REPLACE(@cod, N' ', N'')
    ORDER BY CASE WHEN a.codigo = @cod THEN 0 ELSE 1 END;
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_articulo_precio_lista_get
    @cod_lista INT,
    @cod_articulo NVARCHAR(64)
AS
BEGIN
    SET NOCOUNT ON;

    DECLARE @lista INT = @cod_lista;
    DECLARE @cod NVARCHAR(64) = NULLIF(LTRIM(RTRIM(@cod_articulo)), N'');

    IF @lista IS NULL OR @lista <= 0 OR @cod IS NULL
        RETURN;

    SELECT TOP (1)
        lp.cod_lista,
        lp.cod_articulo,
        lp.precio
    FROM dbo.pq_pedidosweb_listaprecios_articulos AS lp WITH (NOLOCK)
    WHERE lp.cod_lista = @lista
      AND (
            lp.cod_articulo = @cod
            OR REPLACE(lp.cod_articulo, N' ', N'') = REPLACE(@cod, N' ', N'')
          )
    ORDER BY CASE WHEN lp.cod_articulo = @cod THEN 0 ELSE 1 END;
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_articulo_stock_get
    @cod_articulo NVARCHAR(64)
AS
BEGIN
    SET NOCOUNT ON;

    DECLARE @cod NVARCHAR(64) = NULLIF(LTRIM(RTRIM(@cod_articulo)), N'');

    IF @cod IS NULL
        RETURN;

    SELECT TOP (1)
        s.cod_articulo,
        s.stock,
        s.comprometido,
        s.uma_fecha
    FROM dbo.pq_pedidosweb_stock AS s WITH (NOLOCK)
    WHERE s.cod_articulo = @cod
       OR REPLACE(s.cod_articulo, N' ', N'') = REPLACE(@cod, N' ', N'')
    ORDER BY CASE WHEN s.cod_articulo = @cod THEN 0 ELSE 1 END;
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_articulo_descuento_cantidad_get
    @cod_articulo NVARCHAR(64),
    @cantidad DECIMAL(18, 4)
AS
BEGIN
    SET NOCOUNT ON;

    DECLARE @cod NVARCHAR(64) = NULLIF(LTRIM(RTRIM(@cod_articulo)), N'');
    DECLARE @qty DECIMAL(18, 4) = ISNULL(@cantidad, 0);

    IF @cod IS NULL
        RETURN;

    SELECT TOP (1)
        d.cod_articu,
        d.cantidad,
        d.descuento
    FROM dbo.pq_pedidosweb_descuentocantidad AS d WITH (NOLOCK)
    WHERE d.cantidad <= @qty
      AND (
            d.cod_articu = @cod
            OR REPLACE(d.cod_articu, N' ', N'') = REPLACE(@cod, N' ', N'')
          )
    ORDER BY
        CASE WHEN d.cod_articu = @cod THEN 0 ELSE 1 END,
        d.cantidad DESC;
END;