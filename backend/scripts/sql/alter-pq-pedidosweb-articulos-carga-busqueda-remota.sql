/*
  PedidosWeb — CC PQ #43
  Parámetro Búsqueda remota de artículos en carga de pedidos.

  Idempotente: solo INSERT si falta. Valor inicial false (sin regresión en deploy).
*/

SET NOCOUNT ON;

IF OBJECT_ID(N'dbo.PQ_parametros_gral', N'U') IS NOT NULL
BEGIN
    IF NOT EXISTS (
        SELECT 1
        FROM dbo.PQ_parametros_gral WITH (NOLOCK)
        WHERE Programa = N'PedidosWeb'
          AND Clave = N'ArticulosCargaBusquedaRemota'
    )
    BEGIN
        INSERT INTO dbo.PQ_parametros_gral (
            Programa,
            Clave,
            tipo_valor,
            Valor_String,
            Valor_Text,
            Valor_Int,
            Valor_DateTime,
            Valor_Bool,
            Valor_Decimal,
            CAPTION,
            TOOLTIP
        )
        VALUES (
            N'PedidosWeb',
            N'ArticulosCargaBusquedaRemota',
            N'B',
            NULL,
            NULL,
            NULL,
            NULL,
            0,
            NULL,
            N'Búsqueda remota de artículos en carga de pedidos',
            N'Si está activo, el catálogo de artículos en la pantalla de carga no se precarga completo: el operador busca con al menos 4 caracteres y confirma con Enter, Tab o flechas. Recomendado en instalaciones con catálogos muy grandes. Si está inactivo, se mantiene la precarga local del catálogo (comportamiento habitual).'
        );

        PRINT 'OK: INSERT ArticulosCargaBusquedaRemota.';
    END
    ELSE
        PRINT 'OK: ArticulosCargaBusquedaRemota ya existía.';
END;