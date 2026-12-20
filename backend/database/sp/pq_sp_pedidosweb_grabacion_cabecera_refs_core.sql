-- CC #29 slice B-3 — existencia de FKs de cabecera para grabación de comprobante.

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_grabacion_cabecera_refs_check
    @cod_client NVARCHAR(64),
    @cod_vended NVARCHAR(64),
    @cod_perfil NVARCHAR(64),
    @cod_condvta INT,
    @cod_transpor NVARCHAR(64),
    @id_de INT,
    @lista_precios INT
AS
BEGIN
    SET NOCOUNT ON;

    DECLARE @cliente NVARCHAR(64) = LTRIM(RTRIM(@cod_client));
    DECLARE @vendedor NVARCHAR(64) = LTRIM(RTRIM(@cod_vended));
    DECLARE @perfil NVARCHAR(64) = LTRIM(RTRIM(@cod_perfil));
    DECLARE @transporte NVARCHAR(64) = LTRIM(RTRIM(@cod_transpor));
    DECLARE @has_inhabilitado BIT = CASE
        WHEN COL_LENGTH(N'dbo.pq_pedidosweb_clientes', N'inhabilitado') IS NOT NULL THEN 1
        ELSE 0
    END;

    DECLARE @cliente_exists BIT = 1;
    DECLARE @cliente_habilitado BIT = 1;
    DECLARE @vendedor_exists BIT = 1;
    DECLARE @perfil_exists BIT = 1;
    DECLARE @condventa_exists BIT = 1;
    DECLARE @transporte_exists BIT = 1;
    DECLARE @direccion_exists BIT = 1;
    DECLARE @lista_exists BIT = 1;

    IF @cliente <> N''
    BEGIN
        IF NOT EXISTS (
            SELECT 1
            FROM dbo.pq_pedidosweb_clientes AS c WITH (NOLOCK)
            WHERE LTRIM(RTRIM(c.cod_client)) = @cliente
        )
        BEGIN
            SET @cliente_exists = 0;
            SET @cliente_habilitado = 0;
        END
        ELSE IF @has_inhabilitado = 1
        BEGIN
            IF EXISTS (
                SELECT 1
                FROM dbo.pq_pedidosweb_clientes AS c WITH (NOLOCK)
                WHERE LTRIM(RTRIM(c.cod_client)) = @cliente
                  AND ISNULL(c.inhabilitado, 0) = 1
            )
                SET @cliente_habilitado = 0;
        END
    END;

    IF @vendedor <> N''
    BEGIN
        IF NOT EXISTS (
            SELECT 1
            FROM dbo.pq_pedidosweb_vendedores AS v WITH (NOLOCK)
            WHERE LTRIM(RTRIM(v.cod_vended)) = @vendedor
        )
            SET @vendedor_exists = 0;
    END;

    IF @perfil <> N''
    BEGIN
        IF NOT EXISTS (
            SELECT 1
            FROM dbo.pq_pedidosweb_perfil AS p WITH (NOLOCK)
            WHERE LTRIM(RTRIM(p.cod_perfil)) = @perfil
        )
            SET @perfil_exists = 0;
    END;

    IF @cod_condvta > 0
    BEGIN
        IF NOT EXISTS (
            SELECT 1
            FROM dbo.pq_pedidosweb_condventa AS cv WITH (NOLOCK)
            WHERE cv.codigo = @cod_condvta
        )
            SET @condventa_exists = 0;
    END;

    IF @transporte <> N''
    BEGIN
        IF NOT EXISTS (
            SELECT 1
            FROM dbo.pq_pedidosweb_transportes AS t WITH (NOLOCK)
            WHERE LTRIM(RTRIM(t.codigo)) = @transporte
        )
            SET @transporte_exists = 0;
    END;

    IF @id_de > 0 AND @cliente <> N''
    BEGIN
        IF NOT EXISTS (
            SELECT 1
            FROM dbo.pq_pedidosweb_clientesde AS de WITH (NOLOCK)
            WHERE LTRIM(RTRIM(de.cod_client)) = @cliente
              AND de.id_de = @id_de
        )
            SET @direccion_exists = 0;
    END;

    IF @lista_precios > 0
    BEGIN
        IF NOT EXISTS (
            SELECT 1
            FROM dbo.pq_pedidosweb_listaprecios AS lp WITH (NOLOCK)
            WHERE lp.cod_lista = @lista_precios
        )
            SET @lista_exists = 0;
    END;

    SELECT
        CAST(@cliente_exists AS BIT) AS cliente_exists,
        CAST(@cliente_habilitado AS BIT) AS cliente_habilitado,
        CAST(@vendedor_exists AS BIT) AS vendedor_exists,
        CAST(@perfil_exists AS BIT) AS perfil_exists,
        CAST(@condventa_exists AS BIT) AS condventa_exists,
        CAST(@transporte_exists AS BIT) AS transporte_exists,
        CAST(@direccion_exists AS BIT) AS direccion_exists,
        CAST(@lista_exists AS BIT) AS lista_exists;
END;
GO