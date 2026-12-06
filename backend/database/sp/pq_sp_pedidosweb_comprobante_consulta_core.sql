-- CC #29 slice A-5 — consulta comprobantes cabecera (list paginado + visibilidad).

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_comprobante_list
    @user_id BIGINT,
    @listado NVARCHAR(32),
    @estado INT = NULL,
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
    DECLARE @cod NVARCHAR(50) = NULLIF(LTRIM(RTRIM(@cod_cliente)), N'');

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
        pc.tipo_cierre AS cierre_tipo_cierre,
        pc.id_motivo AS cierre_id_motivo,
        mc.descripcion AS cierre_motivo_descripcion,
        pc.fecha_cierre AS cierre_fecha_cierre,
        pc.cod_pedido_generado AS cierre_cod_pedido_generado,
        pc.observacion AS cierre_observacion
    FROM dbo.pq_pedidosweb_pedidoscabecera AS c WITH (NOLOCK)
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
    LEFT JOIN dbo.pq_pedidosweb_presupuestos_cierres AS pc WITH (NOLOCK)
        ON pc.cod_presupuesto = c.cod_pedido AND c.estado = 98
    LEFT JOIN dbo.pq_pedidosweb_motivos_cierre AS mc WITH (NOLOCK)
        ON mc.id_motivo = pc.id_motivo
    WHERE (@cod IS NULL OR LTRIM(RTRIM(c.cod_cliente)) = @cod)
      AND (
            (@listado = N'ingresados' AND c.estado IN (0, -1))
            OR (@listado = N'pendientes' AND c.estado = 1)
            OR (@listado = N'presupuesto' AND @estado IS NOT NULL AND c.estado = @estado)
          )
    ORDER BY c.fecha DESC, c.cod_pedido ASC
    OFFSET @offset ROWS FETCH NEXT @page_size ROWS ONLY;
END;
GO