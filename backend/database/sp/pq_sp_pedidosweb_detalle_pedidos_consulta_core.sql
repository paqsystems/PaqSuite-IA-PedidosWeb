-- CC #29 slice A-6 — consulta detalle pedidos (cabecera + renglón paginado).

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_detalle_pedidos_list
    @user_id BIGINT,
    @cod_cliente NVARCHAR(50) = NULL,
    @cod_pedido NVARCHAR(64) = NULL,
    @estado INT = NULL,
    @q NVARCHAR(200) = NULL,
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
    DECLARE @cod NVARCHAR(50) = NULLIF(LTRIM(RTRIM(@cod_cliente)), N'');
    DECLARE @pedido NVARCHAR(64) = NULLIF(LTRIM(RTRIM(@cod_pedido)), N'');
    DECLARE @search NVARCHAR(210) = NULLIF(LTRIM(RTRIM(@q)), N'');
    DECLARE @searchLike NVARCHAR(220) = NULL;

    IF @search IS NOT NULL
        SET @searchLike = N'%' + @search + N'%';

    SELECT
        COUNT(1) OVER () AS total,
        c.cod_pedido,
        c.cod_cliente,
        c.fecha,
        c.nivel,
        c.observaciones,
        c.incluye_iva,
        c.moneda,
        c.estado,
        c.fecha_modif,
        c.total,
        c.total_iva,
        c.leyenda_1,
        c.leyenda_2,
        c.leyenda_3,
        c.leyenda_4,
        c.leyenda_5,
        c.descuento,
        c.bonif_1,
        c.bonif_2,
        c.bonif_3,
        c.cod_perfil,
        c.cod_vended,
        c.cod_condvta,
        c.id_de,
        c.cod_transpor,
        c.lista_precios,
        c.expreso,
        c.expreso_dire,
        c.fecha_entrega,
        c.usuario_creacion,
        c.fecha_creacion,
        c.usuario_modificacion,
        c.fechahora_inicio_proceso,
        c.fechahora_ultima_actividad,
        c.nro_visible,
        cl.nombre AS cliente_nombre,
        cl.fantasia AS cliente_fantasia,
        vend.nombre AS vendedor_nombre,
        perf.descripcion AS perfil_descripcion,
        cv.descripcion AS condventa_descripcion,
        transp.descripcion AS transporte_descripcion,
        lp.descripcion AS listaprecios_descripcion,
        de.direccion AS direccion_entrega,
        d.renglon,
        d.cod_articulo,
        d.descripcion_articulo,
        d.cantidad,
        d.cantidad_venta,
        d.porc_bonif,
        d.precio,
        d.importe_lista,
        d.precio_neto,
        d.precio_bruto,
        d.importe_neto,
        d.iva,
        d.importe_total,
        art.descripcion AS articulo_descripcion,
        art.especial AS articulo_especial
    FROM dbo.pq_pedidosweb_pedidosdetalle AS d WITH (NOLOCK)
    INNER JOIN dbo.pq_pedidosweb_pedidoscabecera AS c WITH (NOLOCK)
        ON c.cod_pedido = d.cod_pedido
    INNER JOIN dbo.fn_pq_pedidosweb_visible_clientes(@user_id) AS vis
        ON vis.cod_client = LTRIM(RTRIM(c.cod_cliente))
    LEFT JOIN dbo.pq_pedidosweb_clientes AS cl WITH (NOLOCK)
        ON cl.cod_client = c.cod_cliente
    LEFT JOIN dbo.pq_pedidosweb_vendedores AS vend WITH (NOLOCK)
        ON vend.cod_vended = c.cod_vended
    LEFT JOIN dbo.pq_pedidosweb_perfil AS perf WITH (NOLOCK)
        ON perf.cod_perfil = c.cod_perfil
    LEFT JOIN dbo.pq_pedidosweb_condventa AS cv WITH (NOLOCK)
        ON cv.codigo = c.cod_condvta
    LEFT JOIN dbo.pq_pedidosweb_transportes AS transp WITH (NOLOCK)
        ON transp.codigo = c.cod_transpor
    LEFT JOIN dbo.pq_pedidosweb_listaprecios AS lp WITH (NOLOCK)
        ON lp.cod_lista = c.lista_precios
    LEFT JOIN dbo.pq_pedidosweb_clientesde AS de WITH (NOLOCK)
        ON de.cod_client = c.cod_cliente AND de.id_de = c.id_de
    LEFT JOIN dbo.pq_pedidosweb_articulos AS art WITH (NOLOCK)
        ON art.codigo = d.cod_articulo
    WHERE (@cod IS NULL OR LTRIM(RTRIM(c.cod_cliente)) = @cod)
      AND (@pedido IS NULL OR d.cod_pedido = @pedido)
      AND (@estado IS NULL OR c.estado = @estado)
      AND (
            @search IS NULL
            OR d.cod_articulo LIKE @searchLike
            OR d.descripcion_articulo LIKE @searchLike
            OR art.descripcion LIKE @searchLike
          )
    ORDER BY c.fecha DESC, d.cod_pedido ASC, d.renglon ASC
    OFFSET @offset ROWS FETCH NEXT @page_size ROWS ONLY;
END;
GO