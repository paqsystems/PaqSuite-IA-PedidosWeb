-- CC #29 slice B-5 — persistencia cabecera/detalle comprobante (grabación).

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_pedido_cabecera_get_lock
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
    FROM dbo.pq_pedidosweb_pedidoscabecera AS c WITH (UPDLOCK, ROWLOCK)
    WHERE c.cod_pedido = @pedido;
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_pedido_cabecera_insert
    @payload_json NVARCHAR(MAX)
AS
BEGIN
    SET NOCOUNT ON;

    IF @payload_json IS NULL OR LTRIM(RTRIM(@payload_json)) = N''
        RETURN;

    INSERT INTO dbo.pq_pedidosweb_pedidoscabecera (
        cod_pedido,
        cod_cliente,
        fecha,
        nivel,
        observaciones,
        incluye_iva,
        moneda,
        estado,
        tal_pedido_tango,
        nro_pedido_tango,
        cod_usuario_web,
        fecha_modif,
        total,
        total_iva,
        leyenda_1,
        leyenda_2,
        leyenda_3,
        leyenda_4,
        leyenda_5,
        descuento,
        bonif_1,
        bonif_2,
        bonif_3,
        cod_perfil,
        cod_vended,
        cod_condvta,
        id_de,
        cod_transpor,
        lista_precios,
        expreso,
        expreso_dire,
        fecha_entrega,
        nro_visible,
        usuario_creacion,
        fecha_creacion,
        usuario_modificacion,
        fechahora_inicio_proceso,
        fechahora_ultima_actividad,
        origen_comprobante,
        cod_pedido_origen,
        cod_presupuesto_origen
    )
    SELECT
        j.cod_pedido,
        j.cod_cliente,
        j.fecha,
        j.nivel,
        j.observaciones,
        j.incluye_iva,
        j.moneda,
        j.estado,
        j.tal_pedido_tango,
        j.nro_pedido_tango,
        j.cod_usuario_web,
        j.fecha_modif,
        j.total,
        j.total_iva,
        j.leyenda_1,
        j.leyenda_2,
        j.leyenda_3,
        j.leyenda_4,
        j.leyenda_5,
        j.descuento,
        j.bonif_1,
        j.bonif_2,
        j.bonif_3,
        j.cod_perfil,
        j.cod_vended,
        j.cod_condvta,
        j.id_de,
        j.cod_transpor,
        j.lista_precios,
        j.expreso,
        j.expreso_dire,
        j.fecha_entrega,
        j.nro_visible,
        j.usuario_creacion,
        j.fecha_creacion,
        j.usuario_modificacion,
        j.fechahora_inicio_proceso,
        j.fechahora_ultima_actividad,
        j.origen_comprobante,
        j.cod_pedido_origen,
        j.cod_presupuesto_origen
    FROM OPENJSON(@payload_json) WITH (
        cod_pedido NVARCHAR(64) '$.cod_pedido',
        cod_cliente NVARCHAR(64) '$.cod_cliente',
        fecha DATETIME '$.fecha',
        nivel INT '$.nivel',
        observaciones NVARCHAR(MAX) '$.observaciones',
        incluye_iva BIT '$.incluye_iva',
        moneda INT '$.moneda',
        estado INT '$.estado',
        tal_pedido_tango INT '$.tal_pedido_tango',
        nro_pedido_tango NVARCHAR(50) '$.nro_pedido_tango',
        cod_usuario_web NVARCHAR(64) '$.cod_usuario_web',
        fecha_modif DATETIME '$.fecha_modif',
        total DECIMAL(18, 2) '$.total',
        total_iva DECIMAL(18, 2) '$.total_iva',
        leyenda_1 NVARCHAR(255) '$.leyenda_1',
        leyenda_2 NVARCHAR(255) '$.leyenda_2',
        leyenda_3 NVARCHAR(255) '$.leyenda_3',
        leyenda_4 NVARCHAR(255) '$.leyenda_4',
        leyenda_5 NVARCHAR(255) '$.leyenda_5',
        descuento DECIMAL(18, 4) '$.descuento',
        bonif_1 DECIMAL(18, 4) '$.bonif_1',
        bonif_2 DECIMAL(18, 4) '$.bonif_2',
        bonif_3 DECIMAL(18, 4) '$.bonif_3',
        cod_perfil NVARCHAR(64) '$.cod_perfil',
        cod_vended NVARCHAR(64) '$.cod_vended',
        cod_condvta INT '$.cod_condvta',
        id_de INT '$.id_de',
        cod_transpor NVARCHAR(64) '$.cod_transpor',
        lista_precios INT '$.lista_precios',
        expreso NVARCHAR(255) '$.expreso',
        expreso_dire NVARCHAR(255) '$.expreso_dire',
        fecha_entrega DATETIME '$.fecha_entrega',
        nro_visible BIGINT '$.nro_visible',
        usuario_creacion NVARCHAR(50) '$.usuario_creacion',
        fecha_creacion DATETIME '$.fecha_creacion',
        usuario_modificacion NVARCHAR(50) '$.usuario_modificacion',
        fechahora_inicio_proceso DATETIME '$.fechahora_inicio_proceso',
        fechahora_ultima_actividad DATETIME '$.fechahora_ultima_actividad',
        origen_comprobante NVARCHAR(50) '$.origen_comprobante',
        cod_pedido_origen NVARCHAR(50) '$.cod_pedido_origen',
        cod_presupuesto_origen NVARCHAR(50) '$.cod_presupuesto_origen'
    ) AS j;

    DECLARE @cod NVARCHAR(64) = JSON_VALUE(@payload_json, '$.cod_pedido');

  EXEC dbo.pq_sp_pedidosweb_pedido_cabecera_get @cod_pedido = @cod;
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_pedido_cabecera_replace
    @cod_pedido NVARCHAR(64),
    @payload_json NVARCHAR(MAX)
AS
BEGIN
    SET NOCOUNT ON;

    DECLARE @pedido NVARCHAR(64) = NULLIF(LTRIM(RTRIM(@cod_pedido)), N'');

    IF @pedido IS NULL OR @payload_json IS NULL OR LTRIM(RTRIM(@payload_json)) = N''
        RETURN;

    UPDATE c
    SET
        c.cod_cliente = j.cod_cliente,
        c.fecha = j.fecha,
        c.nivel = j.nivel,
        c.observaciones = j.observaciones,
        c.incluye_iva = j.incluye_iva,
        c.moneda = j.moneda,
        c.estado = j.estado,
        c.tal_pedido_tango = j.tal_pedido_tango,
        c.nro_pedido_tango = j.nro_pedido_tango,
        c.cod_usuario_web = j.cod_usuario_web,
        c.fecha_modif = j.fecha_modif,
        c.total = j.total,
        c.total_iva = j.total_iva,
        c.leyenda_1 = j.leyenda_1,
        c.leyenda_2 = j.leyenda_2,
        c.leyenda_3 = j.leyenda_3,
        c.leyenda_4 = j.leyenda_4,
        c.leyenda_5 = j.leyenda_5,
        c.descuento = j.descuento,
        c.bonif_1 = j.bonif_1,
        c.bonif_2 = j.bonif_2,
        c.bonif_3 = j.bonif_3,
        c.cod_perfil = j.cod_perfil,
        c.cod_vended = j.cod_vended,
        c.cod_condvta = j.cod_condvta,
        c.id_de = j.id_de,
        c.cod_transpor = j.cod_transpor,
        c.lista_precios = j.lista_precios,
        c.expreso = j.expreso,
        c.expreso_dire = j.expreso_dire,
        c.fecha_entrega = j.fecha_entrega,
        c.nro_visible = j.nro_visible,
        c.usuario_creacion = j.usuario_creacion,
        c.fecha_creacion = j.fecha_creacion,
        c.usuario_modificacion = j.usuario_modificacion,
        c.fechahora_inicio_proceso = j.fechahora_inicio_proceso,
        c.fechahora_ultima_actividad = j.fechahora_ultima_actividad,
        c.origen_comprobante = j.origen_comprobante,
        c.cod_pedido_origen = j.cod_pedido_origen,
        c.cod_presupuesto_origen = j.cod_presupuesto_origen
    FROM dbo.pq_pedidosweb_pedidoscabecera AS c
    INNER JOIN OPENJSON(@payload_json) WITH (
        cod_pedido NVARCHAR(64) '$.cod_pedido',
        cod_cliente NVARCHAR(64) '$.cod_cliente',
        fecha DATETIME '$.fecha',
        nivel INT '$.nivel',
        observaciones NVARCHAR(MAX) '$.observaciones',
        incluye_iva BIT '$.incluye_iva',
        moneda INT '$.moneda',
        estado INT '$.estado',
        tal_pedido_tango INT '$.tal_pedido_tango',
        nro_pedido_tango NVARCHAR(50) '$.nro_pedido_tango',
        cod_usuario_web NVARCHAR(64) '$.cod_usuario_web',
        fecha_modif DATETIME '$.fecha_modif',
        total DECIMAL(18, 2) '$.total',
        total_iva DECIMAL(18, 2) '$.total_iva',
        leyenda_1 NVARCHAR(255) '$.leyenda_1',
        leyenda_2 NVARCHAR(255) '$.leyenda_2',
        leyenda_3 NVARCHAR(255) '$.leyenda_3',
        leyenda_4 NVARCHAR(255) '$.leyenda_4',
        leyenda_5 NVARCHAR(255) '$.leyenda_5',
        descuento DECIMAL(18, 4) '$.descuento',
        bonif_1 DECIMAL(18, 4) '$.bonif_1',
        bonif_2 DECIMAL(18, 4) '$.bonif_2',
        bonif_3 DECIMAL(18, 4) '$.bonif_3',
        cod_perfil NVARCHAR(64) '$.cod_perfil',
        cod_vended NVARCHAR(64) '$.cod_vended',
        cod_condvta INT '$.cod_condvta',
        id_de INT '$.id_de',
        cod_transpor NVARCHAR(64) '$.cod_transpor',
        lista_precios INT '$.lista_precios',
        expreso NVARCHAR(255) '$.expreso',
        expreso_dire NVARCHAR(255) '$.expreso_dire',
        fecha_entrega DATETIME '$.fecha_entrega',
        nro_visible BIGINT '$.nro_visible',
        usuario_creacion NVARCHAR(50) '$.usuario_creacion',
        fecha_creacion DATETIME '$.fecha_creacion',
        usuario_modificacion NVARCHAR(50) '$.usuario_modificacion',
        fechahora_inicio_proceso DATETIME '$.fechahora_inicio_proceso',
        fechahora_ultima_actividad DATETIME '$.fechahora_ultima_actividad',
        origen_comprobante NVARCHAR(50) '$.origen_comprobante',
        cod_pedido_origen NVARCHAR(50) '$.cod_pedido_origen',
        cod_presupuesto_origen NVARCHAR(50) '$.cod_presupuesto_origen'
    ) AS j ON c.cod_pedido = @pedido;

    EXEC dbo.pq_sp_pedidosweb_pedido_cabecera_get @cod_pedido = @pedido;
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_pedido_cabecera_delete
    @cod_pedido NVARCHAR(64)
AS
BEGIN
    SET NOCOUNT ON;

    DECLARE @pedido NVARCHAR(64) = NULLIF(LTRIM(RTRIM(@cod_pedido)), N'');

    IF @pedido IS NULL
        RETURN;

    DELETE FROM dbo.pq_pedidosweb_pedidoscabecera
    WHERE cod_pedido = @pedido;

    SELECT @@ROWCOUNT AS deleted_rows;
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_pedido_detalle_sync
    @cod_pedido NVARCHAR(64),
    @detalle_json NVARCHAR(MAX)
AS
BEGIN
    SET NOCOUNT ON;

    DECLARE @pedido NVARCHAR(64) = NULLIF(LTRIM(RTRIM(@cod_pedido)), N'');

    IF @pedido IS NULL
        RETURN;

    DELETE FROM dbo.pq_pedidosweb_pedidosdetalle
    WHERE cod_pedido = @pedido;

    IF @detalle_json IS NULL OR LTRIM(RTRIM(@detalle_json)) IN (N'', N'[]')
        RETURN;

    INSERT INTO dbo.pq_pedidosweb_pedidosdetalle (
        cod_pedido,
        renglon,
        cod_articulo,
        cantidad,
        cantidad_venta,
        bonificacion,
        porc_bonif,
        precio,
        precio_neto,
        precio_bruto,
        porc_iva,
        iva,
        descripcion_articulo,
        importe_lista,
        importe_neto,
        importe_total,
        descuento_origen,
        precio_origen
    )
    SELECT
        @pedido,
        j.renglon,
        j.cod_articulo,
        j.cantidad,
        j.cantidad_venta,
        j.bonificacion,
        j.porc_bonif,
        j.precio,
        j.precio_neto,
        j.precio_bruto,
        j.porc_iva,
        j.iva,
        j.descripcion_articulo,
        j.importe_lista,
        j.importe_neto,
        j.importe_total,
        j.descuento_origen,
        j.precio_origen
    FROM OPENJSON(@detalle_json) WITH (
        renglon INT '$.renglon',
        cod_articulo NVARCHAR(64) '$.cod_articulo',
        cantidad DECIMAL(18, 4) '$.cantidad',
        cantidad_venta DECIMAL(18, 4) '$.cantidad_venta',
        bonificacion DECIMAL(18, 2) '$.bonificacion',
        porc_bonif DECIMAL(18, 4) '$.porc_bonif',
        precio DECIMAL(18, 4) '$.precio',
        precio_neto DECIMAL(18, 4) '$.precio_neto',
        precio_bruto DECIMAL(18, 4) '$.precio_bruto',
        porc_iva DECIMAL(18, 4) '$.porc_iva',
        iva DECIMAL(18, 2) '$.iva',
        descripcion_articulo NVARCHAR(255) '$.descripcion_articulo',
        importe_lista DECIMAL(18, 2) '$.importe_lista',
        importe_neto DECIMAL(18, 2) '$.importe_neto',
        importe_total DECIMAL(18, 2) '$.importe_total',
        descuento_origen DECIMAL(18, 4) '$.descuento_origen',
        precio_origen DECIMAL(18, 4) '$.precio_origen'
    ) AS j;
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_pedido_detalle_delete
    @cod_pedido NVARCHAR(64)
AS
BEGIN
    SET NOCOUNT ON;

    DECLARE @pedido NVARCHAR(64) = NULLIF(LTRIM(RTRIM(@cod_pedido)), N'');

    IF @pedido IS NULL
        RETURN;

    DELETE FROM dbo.pq_pedidosweb_pedidosdetalle
    WHERE cod_pedido = @pedido;

    SELECT @@ROWCOUNT AS deleted_rows;
END;