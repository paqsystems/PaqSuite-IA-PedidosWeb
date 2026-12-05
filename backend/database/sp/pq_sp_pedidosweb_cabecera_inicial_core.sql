-- CC #29 slice B-2 — datos de cliente para cabecera inicial de carga.

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_cabecera_inicial_cliente_get
    @cod_client NVARCHAR(64)
AS
BEGIN
    SET NOCOUNT ON;

    DECLARE @cliente NVARCHAR(64) = LTRIM(RTRIM(@cod_client));

    SELECT
        LTRIM(RTRIM(c.cod_client)) AS cod_client,
        LTRIM(RTRIM(COALESCE(c.razon_soci, N''))) AS razon_soci,
        LTRIM(RTRIM(COALESCE(c.nombre, N''))) AS nombre,
        c.cod_vended,
        LTRIM(RTRIM(COALESCE(v.nombre, N''))) AS vendedor_nombre,
        CAST(COALESCE(c.cod_condvta, 0) AS INT) AS cod_condvta,
        c.cod_transpor,
        c.expreso,
        c.expreso_dire,
        CAST(COALESCE(c.nivel, 0) AS INT) AS nivel,
        CAST(COALESCE(c.bonificacion, 0) AS DECIMAL(18, 4)) AS bonificacion,
        c.leyenda_1,
        c.leyenda_2,
        c.leyenda_3,
        c.leyenda_4,
        c.leyenda_5,
        CAST(COALESCE(lp_cliente.cod_lista, lp_default.cod_lista) AS INT) AS lista_cod_lista,
        LTRIM(RTRIM(COALESCE(lp_cliente.descripcion, lp_default.descripcion, N''))) AS lista_descripcion,
        CAST(COALESCE(lp_cliente.moneda, lp_default.moneda, 1) AS INT) AS lista_moneda,
        CAST(ISNULL(COALESCE(lp_cliente.incluye_iva, lp_default.incluye_iva), 0) AS BIT) AS lista_incluye_iva,
        CAST(de_hab.id_de AS INT) AS id_de_habitual,
        LTRIM(RTRIM(COALESCE(de_hab.direccion, N''))) AS direccion_habitual
    FROM dbo.pq_pedidosweb_clientes AS c WITH (NOLOCK)
    LEFT JOIN dbo.pq_pedidosweb_vendedores AS v WITH (NOLOCK)
        ON LTRIM(RTRIM(v.cod_vended)) = LTRIM(RTRIM(c.cod_vended))
    LEFT JOIN dbo.pq_pedidosweb_listaprecios AS lp_cliente WITH (NOLOCK)
        ON lp_cliente.cod_lista = c.lista_precios
        AND COALESCE(c.lista_precios, 0) > 0
    OUTER APPLY (
        SELECT TOP (1)
            lp.cod_lista,
            lp.descripcion,
            lp.moneda,
            lp.incluye_iva
        FROM dbo.pq_pedidosweb_listaprecios AS lp WITH (NOLOCK)
        ORDER BY lp.cod_lista ASC
    ) AS lp_default
    OUTER APPLY (
        SELECT TOP (1)
            de.id_de,
            de.direccion,
            de.habitual
        FROM dbo.pq_pedidosweb_clientesde AS de WITH (NOLOCK)
        WHERE LTRIM(RTRIM(de.cod_client)) = LTRIM(RTRIM(c.cod_client))
        ORDER BY
            CASE
                WHEN UPPER(LTRIM(RTRIM(COALESCE(CAST(de.habitual AS NVARCHAR(8)), N'')))) IN (N'1', N'S', N'Y', N'T', N'TRUE')
                THEN 1
                ELSE 0
            END DESC,
            de.direccion ASC
    ) AS de_hab
    WHERE LTRIM(RTRIM(c.cod_client)) = @cliente;
END;
GO