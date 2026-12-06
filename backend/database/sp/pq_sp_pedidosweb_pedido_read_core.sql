-- CC #29 slice B-4 — lectura cabecera y detalle de comprobante para carga/edición.

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_pedido_cabecera_get
    @cod_pedido NVARCHAR(64)
AS
BEGIN
    SET NOCOUNT ON;

    DECLARE @pedido NVARCHAR(64) = NULLIF(LTRIM(RTRIM(@cod_pedido)), N'');

    IF @pedido IS NULL
        RETURN;

    SELECT
        c.cod_pedido,
        c.cod_cliente,
        c.fecha,
        c.nivel,
        c.observaciones,
        c.incluye_iva,
        c.moneda,
        c.estado,
        c.tal_pedido_tango,
        c.nro_pedido_tango,
        c.cod_usuario_web,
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
        c.nro_visible,
        c.usuario_creacion,
        c.fecha_creacion,
        c.usuario_modificacion,
        c.fechahora_inicio_proceso,
        c.fechahora_ultima_actividad,
        c.origen_comprobante,
        c.cod_pedido_origen,
        c.cod_presupuesto_origen
    FROM dbo.pq_pedidosweb_pedidoscabecera AS c WITH (NOLOCK)
    WHERE c.cod_pedido = @pedido;
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_pedido_detalle_list
    @cod_pedido NVARCHAR(64)
AS
BEGIN
    SET NOCOUNT ON;

    DECLARE @pedido NVARCHAR(64) = NULLIF(LTRIM(RTRIM(@cod_pedido)), N'');

    IF @pedido IS NULL
        RETURN;

    SELECT
        d.cod_pedido,
        d.renglon,
        d.cod_articulo,
        d.cantidad,
        d.cantidad_venta,
        d.bonificacion,
        d.porc_bonif,
        d.precio,
        d.precio_neto,
        d.precio_bruto,
        d.porc_iva,
        d.iva,
        d.descripcion_articulo,
        d.importe_lista,
        d.importe_neto,
        d.importe_total,
        d.descuento_origen,
        d.precio_origen
    FROM dbo.pq_pedidosweb_pedidosdetalle AS d WITH (NOLOCK)
    WHERE d.cod_pedido = @pedido
    ORDER BY d.renglon ASC;
END;