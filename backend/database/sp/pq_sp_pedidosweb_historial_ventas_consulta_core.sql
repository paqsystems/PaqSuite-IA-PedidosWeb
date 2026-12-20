-- CC #29 slice A-3 — consulta historial ventas detallado (list paginado + visibilidad).

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_historial_ventas_list
    @user_id BIGINT,
    @cod_cliente NVARCHAR(50) = NULL,
    @fecha_desde DATE = NULL,
    @fecha_hasta DATE = NULL,
    @dias INT = 30,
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

    IF @dias < 1
        SET @dias = 1;

    DECLARE @offset INT = (@page - 1) * @page_size;
    DECLARE @fecha_proceso_meta DATETIME2 = NULL;
    DECLARE @cod NVARCHAR(50) = NULLIF(LTRIM(RTRIM(@cod_cliente)), N'');

    SELECT @fecha_proceso_meta = MAX(v.fecha_proceso)
    FROM dbo.pq_pedidosweb_ventadetallada AS v WITH (NOLOCK);

    SELECT
        COUNT(1) OVER () AS total,
        @fecha_proceso_meta AS fecha_proceso_metadata,
        LTRIM(RTRIM(CAST(v.cod_cli AS NVARCHAR(50)))) AS cod_cli,
        LTRIM(RTRIM(CAST(v.razon_soci AS NVARCHAR(200)))) AS razon_soci,
        LTRIM(RTRIM(CAST(v.n_remito AS NVARCHAR(50)))) AS n_remito,
        LTRIM(RTRIM(CAST(v.t_comp AS NVARCHAR(50)))) AS t_comp,
        LTRIM(RTRIM(CAST(v.n_comp AS NVARCHAR(50)))) AS n_comp,
        v.fecha_emi AS fecha_emi,
        v.cond_vta AS cond_vta,
        v.porc_desc AS porc_desc,
        v.cotiz AS cotiz,
        LTRIM(RTRIM(CAST(v.moneda AS NVARCHAR(20)))) AS moneda,
        v.total_comp AS total_comp,
        LTRIM(RTRIM(CAST(v.cod_transp AS NVARCHAR(50)))) AS cod_transp,
        LTRIM(RTRIM(CAST(v.nom_transp AS NVARCHAR(200)))) AS nom_transp,
        LTRIM(RTRIM(CAST(v.cod_articu AS NVARCHAR(50)))) AS cod_articu,
        LTRIM(RTRIM(CAST(v.descripcio AS NVARCHAR(500)))) AS descripcio,
        LTRIM(RTRIM(CAST(v.cod_dep AS NVARCHAR(50)))) AS cod_dep,
        LTRIM(RTRIM(CAST(v.um AS NVARCHAR(20)))) AS um,
        v.cantidad AS cantidad,
        v.precio AS precio,
        v.tot_s_imp AS tot_s_imp,
        LTRIM(RTRIM(CAST(v.n_comp_rem AS NVARCHAR(50)))) AS n_comp_rem,
        v.cant_rem AS cant_rem,
        v.fecha_rem AS fecha_rem
    FROM dbo.pq_pedidosweb_ventadetallada AS v WITH (NOLOCK)
    INNER JOIN dbo.fn_pq_pedidosweb_visible_clientes(@user_id) AS vis
        ON vis.cod_client = LTRIM(RTRIM(CAST(v.cod_cli AS NVARCHAR(50))))
    WHERE (@cod IS NULL OR LTRIM(RTRIM(CAST(v.cod_cli AS NVARCHAR(50)))) = @cod)
      AND (
            (@fecha_desde IS NOT NULL AND @fecha_hasta IS NOT NULL
                AND CAST(v.fecha_emi AS date) BETWEEN @fecha_desde AND @fecha_hasta)
            OR (@fecha_desde IS NOT NULL AND @fecha_hasta IS NULL
                AND CAST(v.fecha_emi AS date) >= @fecha_desde)
            OR (@fecha_desde IS NULL AND @fecha_hasta IS NOT NULL
                AND CAST(v.fecha_emi AS date) <= @fecha_hasta)
            OR (@fecha_desde IS NULL AND @fecha_hasta IS NULL
                AND CAST(v.fecha_emi AS date) >= DATEADD(day, -@dias, CAST(GETDATE() AS date)))
          )
    ORDER BY v.fecha_emi DESC, v.cod_cli ASC, v.n_comp ASC
    OFFSET @offset ROWS FETCH NEXT @page_size ROWS ONLY;
END;
GO