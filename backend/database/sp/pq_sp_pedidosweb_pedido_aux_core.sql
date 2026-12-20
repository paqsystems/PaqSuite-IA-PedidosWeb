-- CC #29 slice B-6 — secuencia nro_visible y alta presupuesto cierre.

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_pedido_nro_visible_next
AS
BEGIN
    SET NOCOUNT ON;

    IF COL_LENGTH(N'dbo.pq_pedidosweb_pedidoscabecera', N'nro_visible') IS NULL
    BEGIN
        SELECT CAST(COUNT(1) AS BIGINT) + 1 AS next_nro_visible
        FROM dbo.pq_pedidosweb_pedidoscabecera WITH (NOLOCK);

        RETURN;
    END;

    SELECT CAST(ISNULL(MAX(c.nro_visible), 0) AS BIGINT) + 1 AS next_nro_visible
    FROM dbo.pq_pedidosweb_pedidoscabecera AS c WITH (UPDLOCK, HOLDLOCK);
END;
GO

CREATE OR ALTER PROCEDURE dbo.pq_sp_pedidosweb_presupuesto_cierre_insert
    @payload_json NVARCHAR(MAX)
AS
BEGIN
    SET NOCOUNT ON;

    IF @payload_json IS NULL OR LTRIM(RTRIM(@payload_json)) = N''
        RETURN;

    INSERT INTO dbo.pq_pedidosweb_presupuestos_cierres (
        cod_presupuesto,
        cod_pedido_generado,
        tipo_cierre,
        id_motivo,
        fecha_cierre,
        cod_usuario_web,
        observacion
    )
    SELECT
        j.cod_presupuesto,
        j.cod_pedido_generado,
        j.tipo_cierre,
        j.id_motivo,
        j.fecha_cierre,
        j.cod_usuario_web,
        j.observacion
    FROM OPENJSON(@payload_json) WITH (
        cod_presupuesto NVARCHAR(64) '$.cod_presupuesto',
        cod_pedido_generado NVARCHAR(64) '$.cod_pedido_generado',
        tipo_cierre NVARCHAR(20) '$.tipo_cierre',
        id_motivo INT '$.id_motivo',
        fecha_cierre DATETIME '$.fecha_cierre',
        cod_usuario_web NVARCHAR(64) '$.cod_usuario_web',
        observacion NVARCHAR(MAX) '$.observacion'
    ) AS j;

    DECLARE @id BIGINT = CAST(SCOPE_IDENTITY() AS BIGINT);

    SELECT
        id_cierre,
        cod_presupuesto,
        cod_pedido_generado,
        tipo_cierre,
        id_motivo,
        fecha_cierre,
        cod_usuario_web,
        observacion
    FROM dbo.pq_pedidosweb_presupuestos_cierres WITH (NOLOCK)
    WHERE id_cierre = @id;
END;