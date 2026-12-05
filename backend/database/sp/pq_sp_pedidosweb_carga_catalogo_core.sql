-- CC #29 slice B-1 — catálogos referenciales para pantalla de carga (solo lectura).

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_carga_perfiles_list
AS
BEGIN
    SET NOCOUNT ON;

    SELECT
        LTRIM(RTRIM(p.cod_perfil)) AS cod_perfil,
        LTRIM(RTRIM(p.descripcion)) AS descripcion
    FROM dbo.pq_pedidosweb_perfil AS p WITH (NOLOCK)
    ORDER BY p.descripcion ASC;
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_carga_condventa_list
AS
BEGIN
    SET NOCOUNT ON;

    SELECT
        CAST(c.codigo AS INT) AS codigo,
        LTRIM(RTRIM(c.descripcion)) AS descripcion
    FROM dbo.pq_pedidosweb_condventa AS c WITH (NOLOCK)
    ORDER BY c.descripcion ASC;
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_carga_transportes_list
AS
BEGIN
    SET NOCOUNT ON;

    SELECT
        LTRIM(RTRIM(t.codigo)) AS codigo,
        LTRIM(RTRIM(t.descripcion)) AS descripcion
    FROM dbo.pq_pedidosweb_transportes AS t WITH (NOLOCK)
    ORDER BY t.descripcion ASC;
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_carga_listaprecios_list
AS
BEGIN
    SET NOCOUNT ON;

    SELECT
        CAST(lp.cod_lista AS INT) AS cod_lista,
        LTRIM(RTRIM(lp.descripcion)) AS descripcion,
        CAST(lp.moneda AS INT) AS moneda,
        CAST(ISNULL(lp.incluye_iva, 0) AS BIT) AS incluye_iva
    FROM dbo.pq_pedidosweb_listaprecios AS lp WITH (NOLOCK)
    ORDER BY lp.descripcion ASC;
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_carga_direcciones_entrega_list
    @cod_client NVARCHAR(64)
AS
BEGIN
    SET NOCOUNT ON;

    DECLARE @cliente NVARCHAR(64) = LTRIM(RTRIM(@cod_client));

    SELECT
        CAST(de.id_de AS INT) AS id_de,
        LTRIM(RTRIM(de.direccion)) AS direccion,
        LTRIM(RTRIM(COALESCE(de.localidad, N''))) AS localidad,
        CAST(
            CASE
                WHEN UPPER(LTRIM(RTRIM(COALESCE(CAST(de.habitual AS NVARCHAR(8)), N'')))) IN (N'1', N'S', N'Y', N'T', N'TRUE')
                THEN 1
                ELSE 0
            END AS BIT
        ) AS habitual
    FROM dbo.pq_pedidosweb_clientesde AS de WITH (NOLOCK)
    WHERE LTRIM(RTRIM(de.cod_client)) = @cliente
    ORDER BY habitual DESC, de.direccion ASC;
END;
GO