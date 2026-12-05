-- CC #29 slice A-0 — visibilidad comercial (clientes visibles por usuario).
-- Equivalente a VisibleClientsResolver + patron-acceso-login-comercial.md

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_assert_commercial_profile
    @user_id BIGINT
AS
BEGIN
    SET NOCOUNT ON;

    DECLARE @codigo NVARCHAR(128);
    DECLARE @login_code NVARCHAR(128);
    DECLARE @has_cliente BIT = 0;
    DECLARE @has_vendedor BIT = 0;

    SELECT @codigo = LTRIM(RTRIM(u.codigo))
    FROM users AS u WITH (NOLOCK)
    WHERE u.id = @user_id;

    IF @codigo IS NULL OR @codigo = N''
    BEGIN
        THROW 51010, N'auth.noCommercialProfile', 1;
    END;

    SELECT @login_code = LTRIM(RTRIM(COALESCE(NULLIF(LTRIM(RTRIM(l.cod_usuario_web)), N''), @codigo)))
    FROM pq_pedidosweb_login AS l WITH (NOLOCK)
    WHERE LTRIM(RTRIM(l.usuario)) = @codigo;

    IF @login_code IS NULL OR @login_code = N''
        SET @login_code = @codigo;

    IF EXISTS (
        SELECT 1
        FROM pq_pedidosweb_clientes AS c WITH (NOLOCK)
        WHERE LTRIM(RTRIM(c.cod_login)) = @login_code
    )
        SET @has_cliente = 1;

    IF EXISTS (
        SELECT 1
        FROM pq_pedidosweb_vendedores AS v WITH (NOLOCK)
        WHERE LTRIM(RTRIM(v.cod_login)) = @login_code
    )
        SET @has_vendedor = 1;

    IF @has_cliente = 1 AND @has_vendedor = 1
        THROW 51011, N'auth.noCommercialProfile', 1;

    IF @has_cliente = 0 AND @has_vendedor = 0
        THROW 51010, N'auth.noCommercialProfile', 1;
END;
GO

CREATE OR ALTER FUNCTION dbo.fn_pq_pedidosweb_visible_clientes (@user_id BIGINT)
RETURNS @visible TABLE (
    cod_client NVARCHAR(50) NOT NULL PRIMARY KEY
)
AS
BEGIN
    DECLARE @codigo NVARCHAR(128);
    DECLARE @login_code NVARCHAR(128);
    DECLARE @cod_client NVARCHAR(50);
    DECLARE @cod_vended NVARCHAR(50);
    DECLARE @supervisor BIT = 0;
    DECLARE @has_cliente BIT = 0;
    DECLARE @has_vendedor BIT = 0;

    SELECT @codigo = LTRIM(RTRIM(u.codigo))
    FROM users AS u WITH (NOLOCK)
    WHERE u.id = @user_id;

    IF @codigo IS NULL OR @codigo = N''
        RETURN;

    SELECT @login_code = LTRIM(RTRIM(COALESCE(NULLIF(LTRIM(RTRIM(l.cod_usuario_web)), N''), @codigo)))
    FROM pq_pedidosweb_login AS l WITH (NOLOCK)
    WHERE LTRIM(RTRIM(l.usuario)) = @codigo;

    IF @login_code IS NULL OR @login_code = N''
        SET @login_code = @codigo;

    SELECT TOP (1)
        @cod_client = LTRIM(RTRIM(c.cod_client))
    FROM pq_pedidosweb_clientes AS c WITH (NOLOCK)
    WHERE LTRIM(RTRIM(c.cod_login)) = @login_code;

    IF @cod_client IS NOT NULL AND @cod_client <> N''
        SET @has_cliente = 1;

    SELECT TOP (1)
        @cod_vended = LTRIM(RTRIM(v.cod_vended)),
        @supervisor = ISNULL(CAST(v.supervisor AS BIT), 0)
    FROM pq_pedidosweb_vendedores AS v WITH (NOLOCK)
    WHERE LTRIM(RTRIM(v.cod_login)) = @login_code;

    IF @cod_vended IS NOT NULL AND @cod_vended <> N''
        SET @has_vendedor = 1;

    IF (@has_cliente = 1 AND @has_vendedor = 1) OR (@has_cliente = 0 AND @has_vendedor = 0)
        RETURN;

    IF @has_cliente = 1
    BEGIN
        INSERT INTO @visible (cod_client)
        VALUES (@cod_client);

        RETURN;
    END;

    IF @supervisor = 1
    BEGIN
        INSERT INTO @visible (cod_client)
        SELECT LTRIM(RTRIM(c.cod_client))
        FROM pq_pedidosweb_clientes AS c WITH (NOLOCK)
        WHERE NULLIF(LTRIM(RTRIM(c.cod_client)), N'') IS NOT NULL;

        RETURN;
    END;

    INSERT INTO @visible (cod_client)
    SELECT LTRIM(RTRIM(c.cod_client))
    FROM pq_pedidosweb_clientes AS c WITH (NOLOCK)
    WHERE LTRIM(RTRIM(c.cod_vended)) = @cod_vended
      AND NULLIF(LTRIM(RTRIM(c.cod_client)), N'') IS NOT NULL;

    RETURN;
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_visible_clientes_for_user
    @user_id BIGINT
AS
BEGIN
    SET NOCOUNT ON;

    EXEC dbo.pq_sp_pedidosweb_assert_commercial_profile @user_id = @user_id;

    SELECT v.cod_client
    FROM dbo.fn_pq_pedidosweb_visible_clientes(@user_id) AS v
    ORDER BY v.cod_client;
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_visible_clientes_search
    @user_id BIGINT,
    @q NVARCHAR(200) = NULL,
    @page_size INT = 11
AS
BEGIN
    SET NOCOUNT ON;

    EXEC dbo.pq_sp_pedidosweb_assert_commercial_profile @user_id = @user_id;

    IF @page_size < 1
        SET @page_size = 11;

    IF @page_size > 100
        SET @page_size = 100;

    DECLARE @search NVARCHAR(210) = NULLIF(LTRIM(RTRIM(@q)), N'');
    DECLARE @searchLike NVARCHAR(220) = NULL;

    IF @search IS NOT NULL
        SET @searchLike = N'%' + @search + N'%';

    DECLARE @has_razon BIT = CASE
        WHEN COL_LENGTH(N'dbo.pq_pedidosweb_clientes', N'razon_soci') IS NOT NULL THEN 1
        ELSE 0
    END;

    SELECT TOP (@page_size)
        LTRIM(RTRIM(c.cod_client)) AS cod_client,
        LTRIM(RTRIM(COALESCE(NULLIF(LTRIM(RTRIM(c.razon_soci)), N''), c.nombre, N''))) AS razon_soci,
        LTRIM(RTRIM(COALESCE(c.nombre, N''))) AS nombre
    FROM dbo.fn_pq_pedidosweb_visible_clientes(@user_id) AS v
    INNER JOIN dbo.pq_pedidosweb_clientes AS c WITH (NOLOCK)
        ON LTRIM(RTRIM(c.cod_client)) = LTRIM(RTRIM(v.cod_client))
    WHERE @search IS NULL
        OR LTRIM(RTRIM(c.cod_client)) LIKE @searchLike
        OR c.nombre LIKE @searchLike
        OR (@has_razon = 1 AND c.razon_soci LIKE @searchLike)
        OR LTRIM(RTRIM(c.cod_client)) = @search
    ORDER BY c.cod_client;
END;
GO