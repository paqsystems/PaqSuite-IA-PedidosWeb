-- PedidosWeb CC #29 — logs de integración (list + insert).

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_log_integracion_insert
    @tipo NVARCHAR(50),
    @severidad NVARCHAR(20),
    @origen NVARCHAR(120),
    @mensaje NVARCHAR(MAX),
    @payload NVARCHAR(MAX) = NULL,
    @procesado BIT = 0
AS
BEGIN
    SET NOCOUNT ON;

    INSERT INTO pq_pedidosweb_logs_integracion (fecha, tipo, severidad, origen, mensaje, payload, procesado)
    VALUES (SYSUTCDATETIME(), @tipo, @severidad, @origen, @mensaje, @payload, @procesado);

    SELECT CAST(SCOPE_IDENTITY() AS INT) AS id_log;
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_log_integracion_list
    @fecha_desde DATETIME2 = NULL,
    @fecha_hasta DATETIME2 = NULL,
    @tipo NVARCHAR(50) = NULL,
    @severidad NVARCHAR(20) = NULL,
    @origen NVARCHAR(200) = NULL,
    @procesado BIT = NULL,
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

    DECLARE @offset INT = (@page - 1) * @page_size;

    SELECT
        COUNT(1) OVER () AS total,
        l.id_log,
        l.fecha,
        l.tipo,
        l.severidad,
        l.origen,
        l.mensaje,
        l.procesado
    FROM pq_pedidosweb_logs_integracion AS l WITH (NOLOCK)
    WHERE (@fecha_desde IS NULL OR l.fecha >= @fecha_desde)
      AND (@fecha_hasta IS NULL OR l.fecha <= @fecha_hasta)
      AND (@tipo IS NULL OR LTRIM(RTRIM(@tipo)) = N'' OR l.tipo = @tipo)
      AND (@severidad IS NULL OR LTRIM(RTRIM(@severidad)) = N'' OR l.severidad = @severidad)
      AND (@origen IS NULL OR LTRIM(RTRIM(@origen)) = N'' OR l.origen LIKE N'%' + LTRIM(RTRIM(@origen)) + N'%')
      AND (@procesado IS NULL OR l.procesado = @procesado)
    ORDER BY l.fecha DESC, l.id_log DESC
    OFFSET @offset ROWS FETCH NEXT @page_size ROWS ONLY;
END;
GO