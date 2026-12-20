-- CC #29 slice C-3 — lectura cliente y direcciones de entrega (repositorio).

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_cliente_get
    @cod_client NVARCHAR(64)
AS
BEGIN
    SET NOCOUNT ON;

    DECLARE @cliente NVARCHAR(64) = NULLIF(LTRIM(RTRIM(@cod_client)), N'');

    IF @cliente IS NULL
        RETURN;

    SELECT TOP (1)
        LTRIM(RTRIM(c.cod_client)) AS cod_client,
        c.nombre,
        c.fantasia,
        c.cod_vended,
        c.lista_precios,
        c.cod_condvta,
        c.cod_transpor,
        c.bonificacion,
        c.nivel,
        c.expreso,
        c.expreso_dire,
        c.cod_login,
        c.e_mail,
        c.razon_soci,
        c.leyenda_1,
        c.leyenda_2,
        c.leyenda_3,
        c.leyenda_4,
        c.leyenda_5
    FROM dbo.pq_pedidosweb_clientes AS c WITH (NOLOCK)
    WHERE LTRIM(RTRIM(c.cod_client)) = @cliente;
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_cliente_direcciones_list
    @cod_client NVARCHAR(64)
AS
BEGIN
    SET NOCOUNT ON;

    DECLARE @cliente NVARCHAR(64) = NULLIF(LTRIM(RTRIM(@cod_client)), N'');

    IF @cliente IS NULL
        RETURN;

    SELECT
        LTRIM(RTRIM(de.cod_client)) AS cod_client,
        CAST(de.id_de AS INT) AS id_de,
        de.cod_DE,
        de.direccion,
        de.localidad,
        de.c_postal,
        de.cod_provin,
        de.habitual
    FROM dbo.pq_pedidosweb_clientesde AS de WITH (NOLOCK)
    WHERE LTRIM(RTRIM(de.cod_client)) = @cliente
    ORDER BY de.id_de ASC;
END;
GO