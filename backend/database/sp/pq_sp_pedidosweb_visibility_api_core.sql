-- CC #29 slice D-2 — API visibilidad (clientes, contactos, comprobante, resumen legacy).

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_visible_clientes_detail_list
    @user_id BIGINT
AS
BEGIN
    SET NOCOUNT ON;

    EXEC dbo.pq_sp_pedidosweb_assert_commercial_profile @user_id = @user_id;

    SELECT
        LTRIM(RTRIM(c.cod_client)) AS cod_client,
        LTRIM(RTRIM(COALESCE(c.nombre, N''))) AS nombre,
        LTRIM(RTRIM(COALESCE(c.razon_soci, N''))) AS razon_soci,
        c.fantasia,
        c.cod_vended,
        c.e_mail
    FROM dbo.fn_pq_pedidosweb_visible_clientes(@user_id) AS v
    INNER JOIN dbo.pq_pedidosweb_clientes AS c WITH (NOLOCK)
        ON LTRIM(RTRIM(c.cod_client)) = LTRIM(RTRIM(v.cod_client))
    ORDER BY COALESCE(NULLIF(LTRIM(RTRIM(c.razon_soci)), N''), c.nombre) ASC;
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_visible_cliente_get
    @user_id BIGINT,
    @cod_client NVARCHAR(50)
AS
BEGIN
    SET NOCOUNT ON;

    EXEC dbo.pq_sp_pedidosweb_assert_commercial_profile @user_id = @user_id;

    SELECT
        LTRIM(RTRIM(c.cod_client)) AS cod_client,
        LTRIM(RTRIM(COALESCE(c.nombre, N''))) AS nombre,
        LTRIM(RTRIM(COALESCE(c.razon_soci, N''))) AS razon_soci,
        c.fantasia,
        c.cod_vended,
        c.e_mail
    FROM dbo.fn_pq_pedidosweb_visible_clientes(@user_id) AS v
    INNER JOIN dbo.pq_pedidosweb_clientes AS c WITH (NOLOCK)
        ON LTRIM(RTRIM(c.cod_client)) = LTRIM(RTRIM(v.cod_client))
    WHERE LTRIM(RTRIM(c.cod_client)) = LTRIM(RTRIM(@cod_client));
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_visible_contactos_list
    @user_id BIGINT,
    @cod_client NVARCHAR(50) = NULL
AS
BEGIN
    SET NOCOUNT ON;

    EXEC dbo.pq_sp_pedidosweb_assert_commercial_profile @user_id = @user_id;

    SELECT
        ct.id,
        LTRIM(RTRIM(ct.cod_client)) AS cod_client,
        LTRIM(RTRIM(ct.cod_contacto)) AS cod_contacto,
        LTRIM(RTRIM(COALESCE(ct.nombre, N''))) AS nombre,
        ct.telefono,
        ct.mail
    FROM dbo.pq_pedidosweb_clientescontactos AS ct WITH (NOLOCK)
    INNER JOIN dbo.fn_pq_pedidosweb_visible_clientes(@user_id) AS v
        ON LTRIM(RTRIM(v.cod_client)) = LTRIM(RTRIM(ct.cod_client))
    WHERE @cod_client IS NULL
       OR NULLIF(LTRIM(RTRIM(@cod_client)), N'') IS NULL
       OR LTRIM(RTRIM(ct.cod_client)) = LTRIM(RTRIM(@cod_client))
    ORDER BY LTRIM(RTRIM(ct.cod_client)) ASC, LTRIM(RTRIM(ct.cod_contacto)) ASC;
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_visible_comprobante_get
    @user_id BIGINT,
    @cod_pedido NVARCHAR(50)
AS
BEGIN
    SET NOCOUNT ON;

    EXEC dbo.pq_sp_pedidosweb_assert_commercial_profile @user_id = @user_id;

    SELECT
        LTRIM(RTRIM(cab.cod_pedido)) AS cod_pedido,
        LTRIM(RTRIM(cab.cod_cliente)) AS cod_cliente,
        cab.cod_vended,
        cab.estado,
        cab.fecha,
        cab.total,
        cab.total_iva,
        cab.observaciones
    FROM dbo.pq_pedidosweb_pedidoscabecera AS cab WITH (NOLOCK)
    INNER JOIN dbo.fn_pq_pedidosweb_visible_clientes(@user_id) AS v
        ON LTRIM(RTRIM(v.cod_client)) = LTRIM(RTRIM(cab.cod_cliente))
    WHERE LTRIM(RTRIM(cab.cod_pedido)) = LTRIM(RTRIM(@cod_pedido));
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_visibility_dashboard_resumen_get
    @user_id BIGINT
AS
BEGIN
    SET NOCOUNT ON;

    EXEC dbo.pq_sp_pedidosweb_assert_commercial_profile @user_id = @user_id;

    DECLARE @visible_count INT = 0;

    SELECT @visible_count = COUNT(1)
    FROM dbo.fn_pq_pedidosweb_visible_clientes(@user_id) AS v;

    IF @visible_count = 0
    BEGIN
        SELECT
            0 AS visible_clients_count,
            0 AS active_quotes_count,
            0 AS entered_orders_count,
            0 AS pending_orders_count,
            CAST(0 AS DECIMAL(18, 4)) AS active_quotes_total,
            CAST(0 AS DECIMAL(18, 4)) AS entered_orders_total,
            CAST(0 AS DECIMAL(18, 4)) AS pending_orders_total;

        RETURN;
    END

    DECLARE @active_quotes_count INT = 0;
    DECLARE @entered_orders_count INT = 0;
    DECLARE @pending_orders_count INT = 0;
    DECLARE @active_quotes_total DECIMAL(18, 4) = 0;
    DECLARE @entered_orders_total DECIMAL(18, 4) = 0;
    DECLARE @pending_orders_total DECIMAL(18, 4) = 0;

    SELECT
        @active_quotes_count = COUNT(1),
        @active_quotes_total = ISNULL(SUM(cab.total), 0)
    FROM dbo.pq_pedidosweb_pedidoscabecera AS cab WITH (NOLOCK)
    INNER JOIN dbo.fn_pq_pedidosweb_visible_clientes(@user_id) AS v
        ON LTRIM(RTRIM(v.cod_client)) = LTRIM(RTRIM(cab.cod_cliente))
    WHERE cab.estado = 99;

    SELECT
        @entered_orders_count = COUNT(1),
        @entered_orders_total = ISNULL(SUM(cab.total), 0)
    FROM dbo.pq_pedidosweb_pedidoscabecera AS cab WITH (NOLOCK)
    INNER JOIN dbo.fn_pq_pedidosweb_visible_clientes(@user_id) AS v
        ON LTRIM(RTRIM(v.cod_client)) = LTRIM(RTRIM(cab.cod_cliente))
    WHERE cab.estado IN (-1, 0);

    SELECT
        @pending_orders_count = COUNT(1),
        @pending_orders_total = ISNULL(SUM(cab.total), 0)
    FROM dbo.pq_pedidosweb_pedidoscabecera AS cab WITH (NOLOCK)
    INNER JOIN dbo.fn_pq_pedidosweb_visible_clientes(@user_id) AS v
        ON LTRIM(RTRIM(v.cod_client)) = LTRIM(RTRIM(cab.cod_cliente))
    WHERE cab.estado = 1;

    SELECT
        @visible_count AS visible_clients_count,
        @active_quotes_count AS active_quotes_count,
        @entered_orders_count AS entered_orders_count,
        @pending_orders_count AS pending_orders_count,
        @active_quotes_total AS active_quotes_total,
        @entered_orders_total AS entered_orders_total,
        @pending_orders_total AS pending_orders_total;
END;
GO