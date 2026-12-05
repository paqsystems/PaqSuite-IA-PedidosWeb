-- CC #29 slice D-1 — dashboard operativo (KPI + top cliente + mes en curso).

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_dashboard_kpis_get
    @user_id BIGINT,
    @inactividad_umbral DATETIME2
AS
BEGIN
    SET NOCOUNT ON;

    EXEC dbo.pq_sp_pedidosweb_assert_commercial_profile @user_id = @user_id;

    DECLARE @presup_cant INT = 0;
    DECLARE @presup_importe DECIMAL(18, 4) = 0;
    DECLARE @presup_unidades DECIMAL(18, 4) = 0;
    DECLARE @ing_cant INT = 0;
    DECLARE @ing_importe DECIMAL(18, 4) = 0;
    DECLARE @ing_unidades DECIMAL(18, 4) = 0;
    DECLARE @pend_cant INT = 0;
    DECLARE @pend_importe DECIMAL(18, 4) = 0;
    DECLARE @pend_unidades DECIMAL(18, 4) = 0;

    SELECT
        @presup_cant = COUNT(1),
        @presup_importe = ISNULL(SUM(cab.total), 0)
    FROM dbo.pq_pedidosweb_pedidoscabecera AS cab WITH (NOLOCK)
    INNER JOIN dbo.fn_pq_pedidosweb_visible_clientes(@user_id) AS vis
        ON LTRIM(RTRIM(vis.cod_client)) = LTRIM(RTRIM(cab.cod_cliente))
    WHERE cab.estado = 99;

    SELECT @presup_unidades = ISNULL(SUM(det.cantidad), 0)
    FROM dbo.pq_pedidosweb_pedidoscabecera AS cab WITH (NOLOCK)
    INNER JOIN dbo.fn_pq_pedidosweb_visible_clientes(@user_id) AS vis
        ON LTRIM(RTRIM(vis.cod_client)) = LTRIM(RTRIM(cab.cod_cliente))
    INNER JOIN dbo.pq_pedidosweb_pedidosdetalle AS det WITH (NOLOCK)
        ON det.cod_pedido = cab.cod_pedido
    WHERE cab.estado = 99;

    SELECT
        @ing_cant = COUNT(1),
        @ing_importe = ISNULL(SUM(cab.total), 0)
    FROM dbo.pq_pedidosweb_pedidoscabecera AS cab WITH (NOLOCK)
    INNER JOIN dbo.fn_pq_pedidosweb_visible_clientes(@user_id) AS vis
        ON LTRIM(RTRIM(vis.cod_client)) = LTRIM(RTRIM(cab.cod_cliente))
    WHERE cab.estado = 0
       OR (
            cab.estado = -1
            AND (
                cab.fechahora_ultima_actividad IS NULL
                OR cab.fechahora_ultima_actividad < @inactividad_umbral
            )
        );

    SELECT @ing_unidades = ISNULL(SUM(det.cantidad), 0)
    FROM dbo.pq_pedidosweb_pedidoscabecera AS cab WITH (NOLOCK)
    INNER JOIN dbo.fn_pq_pedidosweb_visible_clientes(@user_id) AS vis
        ON LTRIM(RTRIM(vis.cod_client)) = LTRIM(RTRIM(cab.cod_cliente))
    INNER JOIN dbo.pq_pedidosweb_pedidosdetalle AS det WITH (NOLOCK)
        ON det.cod_pedido = cab.cod_pedido
    WHERE cab.estado = 0
       OR (
            cab.estado = -1
            AND (
                cab.fechahora_ultima_actividad IS NULL
                OR cab.fechahora_ultima_actividad < @inactividad_umbral
            )
        );

    SELECT
        @pend_cant = COUNT(1),
        @pend_importe = ISNULL(SUM(cab.total), 0)
    FROM dbo.pq_pedidosweb_pedidoscabecera AS cab WITH (NOLOCK)
    INNER JOIN dbo.fn_pq_pedidosweb_visible_clientes(@user_id) AS vis
        ON LTRIM(RTRIM(vis.cod_client)) = LTRIM(RTRIM(cab.cod_cliente))
    WHERE cab.estado = 1;

    SELECT @pend_unidades = ISNULL(SUM(det.cantidad), 0)
    FROM dbo.pq_pedidosweb_pedidoscabecera AS cab WITH (NOLOCK)
    INNER JOIN dbo.fn_pq_pedidosweb_visible_clientes(@user_id) AS vis
        ON LTRIM(RTRIM(vis.cod_client)) = LTRIM(RTRIM(cab.cod_cliente))
    INNER JOIN dbo.pq_pedidosweb_pedidosdetalle AS det WITH (NOLOCK)
        ON det.cod_pedido = cab.cod_pedido
    WHERE cab.estado = 1;

    SELECT
        @presup_cant AS presupuesto_cantidad,
        @presup_importe AS presupuesto_importe,
        @presup_unidades AS presupuesto_unidades,
        @ing_cant AS ingresados_cantidad,
        @ing_importe AS ingresados_importe,
        @ing_unidades AS ingresados_unidades,
        @pend_cant AS pendientes_cantidad,
        @pend_importe AS pendientes_importe,
        @pend_unidades AS pendientes_unidades;
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_dashboard_top_cliente_get
    @user_id BIGINT,
    @bucket NVARCHAR(20),
    @inactividad_umbral DATETIME2
AS
BEGIN
    SET NOCOUNT ON;

    EXEC dbo.pq_sp_pedidosweb_assert_commercial_profile @user_id = @user_id;

    DECLARE @tipo NVARCHAR(20) = LOWER(LTRIM(RTRIM(@bucket)));

    ;WITH agg AS (
        SELECT
            LTRIM(RTRIM(cab.cod_cliente)) AS cod_cliente,
            SUM(cab.total) AS importe
        FROM dbo.pq_pedidosweb_pedidoscabecera AS cab WITH (NOLOCK)
        INNER JOIN dbo.fn_pq_pedidosweb_visible_clientes(@user_id) AS vis
            ON LTRIM(RTRIM(vis.cod_client)) = LTRIM(RTRIM(cab.cod_cliente))
        WHERE (
            @tipo = N'presupuesto' AND cab.estado = 99
        ) OR (
            @tipo = N'ingresados' AND (
                cab.estado = 0
                OR (
                    cab.estado = -1
                    AND (
                        cab.fechahora_ultima_actividad IS NULL
                        OR cab.fechahora_ultima_actividad < @inactividad_umbral
                    )
                )
            )
        )
        GROUP BY LTRIM(RTRIM(cab.cod_cliente))
    )
    SELECT TOP (1)
        a.cod_cliente,
        LTRIM(RTRIM(ISNULL(cli.nombre, N''))) AS razon_social,
        a.importe
    FROM agg AS a
    LEFT JOIN dbo.pq_pedidosweb_clientes AS cli WITH (NOLOCK)
        ON LTRIM(RTRIM(cli.cod_client)) = a.cod_cliente
    ORDER BY a.importe DESC, razon_social ASC, a.cod_cliente ASC;
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_dashboard_mes_en_curso_list
    @user_id BIGINT
AS
BEGIN
    SET NOCOUNT ON;

    EXEC dbo.pq_sp_pedidosweb_assert_commercial_profile @user_id = @user_id;

    SELECT
        cab.estado,
        COUNT(DISTINCT cab.cod_pedido) AS cantidad,
        ISNULL(SUM(cab.total), 0) AS importe,
        ISNULL(SUM(det.cantidad), 0) AS unidades
    FROM dbo.pq_pedidosweb_pedidoscabecera AS cab WITH (NOLOCK)
    INNER JOIN dbo.fn_pq_pedidosweb_visible_clientes(@user_id) AS vis
        ON LTRIM(RTRIM(vis.cod_client)) = LTRIM(RTRIM(cab.cod_cliente))
    INNER JOIN dbo.pq_pedidosweb_pedidosdetalle AS det WITH (NOLOCK)
        ON det.cod_pedido = cab.cod_pedido
    WHERE cab.estado IN (0, 1, 2, 3, 98, 99)
      AND cab.fecha IS NOT NULL
      AND YEAR(cab.fecha) = YEAR(GETDATE())
      AND MONTH(cab.fecha) = MONTH(GETDATE())
    GROUP BY cab.estado;
END;
GO