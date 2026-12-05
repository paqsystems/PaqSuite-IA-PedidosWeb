<?php

namespace App\Repositories\Sp;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Invocación mínima de SP PedidosWeb (GEN-10 parámetros y tests sqlite).
 */
final class PedidosWebSpCaller
{
    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    /**
     * @param  array<string, mixed>  $params
     */
    public function callFirst(string $procedure, array $params = []): ?object
    {
        $rows = $this->call($procedure, $params);

        return $rows[0] ?? null;
    }

    public function call(string $procedure, array $params = []): array
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'sqlite') {
            return $this->callSqliteFallback($procedure, $params);
        }

        if ($driver === 'sqlsrv') {
            return $this->callSqlsrv($procedure, $params);
        }

        return [];
    }

    /**
     * SP sin resultset (evita IMSSP "no fields" con DB::select en sqlsrv).
     *
     * @param  array<string, mixed>  $params
     */
    public function execute(string $procedure, array $params = []): void
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'sqlite') {
            $this->callSqliteFallback($procedure, $params);

            return;
        }

        if ($driver !== 'sqlsrv') {
            return;
        }

        $placeholders = [];
        $bindings = [];

        foreach ($params as $name => $value) {
            $placeholders[] = '@'.$name.' = ?';
            $bindings[] = $value;
        }

        $sql = 'EXEC dbo.'.$procedure.' '.implode(', ', $placeholders);
        DB::statement($sql, $bindings);
    }

    /**
     * Integración ERP: SP dinámico por recurso (parámetros posicionales).
     *
     * @param  list<mixed>  $bindings
     * @return list<object>
     */
    public function callProcedurePositional(string $procedure, array $bindings): array
    {
        $this->assertProcedureIdentifier($procedure);

        $driver = DB::connection()->getDriverName();

        if ($driver !== 'sqlsrv') {
            return [];
        }

        if ($bindings === []) {
            return DB::select('EXEC dbo.'.$procedure);
        }

        $placeholders = implode(', ', array_fill(0, count($bindings), '?'));
        $sql = 'EXEC dbo.'.$procedure.' '.$placeholders;

        return DB::select($sql, $bindings);
    }

    private function assertProcedureIdentifier(string $procedure): void
    {
        if (! preg_match('/^[A-Za-z0-9_]+$/', $procedure)) {
            throw new \InvalidArgumentException('Stored procedure inválido.');
        }
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function callSqlsrv(string $procedure, array $params): array
    {
        $placeholders = [];
        $bindings = [];

        foreach ($params as $name => $value) {
            $placeholders[] = '@'.$name.' = ?';
            $bindings[] = $value;
        }

        $sql = 'EXEC dbo.'.$procedure.' '.implode(', ', $placeholders);

        return DB::select($sql, $bindings);
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function callSqliteFallback(string $procedure, array $params): array
    {
        if (str_starts_with($procedure, 'pq_sp_llm_') && Schema::hasTable('pq_llm_credentials')) {
            return match ($procedure) {
                'pq_sp_llm_credentials_list' => $this->sqliteLlmCredentialsList($params),
                'pq_sp_llm_credentials_get' => $this->sqliteLlmCredentialsGet($params),
                'pq_sp_llm_credentials_insert' => $this->sqliteLlmCredentialsInsert($params),
                'pq_sp_llm_credentials_update' => $this->sqliteLlmCredentialsUpdate($params),
                'pq_sp_llm_credentials_delete' => $this->sqliteLlmCredentialsDelete($params),
                'pq_sp_llm_active_preference_get' => $this->sqliteLlmActivePreferenceGet($params),
                'pq_sp_llm_active_preference_set' => $this->sqliteLlmActivePreferenceSet($params),
                default => [],
            };
        }

        if (
            Schema::hasTable('pq_pedidosweb_logs_integracion')
            && in_array($procedure, ['pq_sp_pedidosweb_log_integracion_insert', 'pq_sp_pedidosweb_log_integracion_list'], true)
        ) {
            return match ($procedure) {
                'pq_sp_pedidosweb_log_integracion_insert' => $this->sqliteLogIntegracionInsert($params),
                'pq_sp_pedidosweb_log_integracion_list' => $this->sqliteLogIntegracionList($params),
            };
        }

        $cargaCatalogo = match ($procedure) {
            'pq_sp_pedidosweb_carga_perfiles_list' => $this->sqliteCargaPerfilesList(),
            'pq_sp_pedidosweb_carga_condventa_list' => $this->sqliteCargaCondventaList(),
            'pq_sp_pedidosweb_carga_transportes_list' => $this->sqliteCargaTransportesList(),
            'pq_sp_pedidosweb_carga_listaprecios_list' => $this->sqliteCargaListapreciosList(),
            'pq_sp_pedidosweb_carga_direcciones_entrega_list' => $this->sqliteCargaDireccionesEntregaList($params),
            'pq_sp_pedidosweb_cabecera_inicial_cliente_get' => $this->sqliteCabeceraInicialClienteGet($params),
            'pq_sp_pedidosweb_grabacion_cabecera_refs_check' => $this->sqliteGrabacionCabeceraRefsCheck($params),
            'pq_sp_pedidosweb_pedido_cabecera_get' => $this->sqlitePedidoCabeceraGet($params),
            'pq_sp_pedidosweb_pedido_detalle_list' => $this->sqlitePedidoDetalleList($params),
            'pq_sp_pedidosweb_pedido_cabecera_get_lock' => $this->sqlitePedidoCabeceraGet($params),
            'pq_sp_pedidosweb_pedido_cabecera_insert' => $this->sqlitePedidoCabeceraInsert($params),
            'pq_sp_pedidosweb_pedido_cabecera_replace' => $this->sqlitePedidoCabeceraReplace($params),
            'pq_sp_pedidosweb_pedido_cabecera_delete' => $this->sqlitePedidoCabeceraDelete($params),
            'pq_sp_pedidosweb_pedido_detalle_sync' => $this->sqlitePedidoDetalleSync($params),
            'pq_sp_pedidosweb_pedido_detalle_delete' => $this->sqlitePedidoDetalleDelete($params),
            'pq_sp_pedidosweb_pedido_nro_visible_next' => $this->sqlitePedidoNroVisibleNext(),
            'pq_sp_pedidosweb_presupuesto_cierre_insert' => $this->sqlitePresupuestoCierreInsert($params),
            'pq_sp_pedidosweb_articulo_get' => $this->sqliteArticuloGet($params),
            'pq_sp_pedidosweb_articulo_precio_lista_get' => $this->sqliteArticuloPrecioListaGet($params),
            'pq_sp_pedidosweb_articulo_stock_get' => $this->sqliteArticuloStockGet($params),
            'pq_sp_pedidosweb_articulo_descuento_cantidad_get' => $this->sqliteArticuloDescuentoCantidadGet($params),
            'pq_sp_pedidosweb_articulo_carga_lookup_list' => $this->sqliteArticuloCargaLookupList($params),
            'pq_sp_pedidosweb_cliente_get' => $this->sqliteClienteGet($params),
            'pq_sp_pedidosweb_cliente_direcciones_list' => $this->sqliteClienteDireccionesList($params),
            'pq_sp_pedidosweb_visible_clientes_search' => $this->sqliteVisibleClientesSearch($params),
            'pq_sp_pedidosweb_dashboard_kpis_get' => $this->sqliteDashboardKpisGet(),
            'pq_sp_pedidosweb_dashboard_top_cliente_get' => [],
            'pq_sp_pedidosweb_dashboard_mes_en_curso_list' => [],
            default => null,
        };

        if ($cargaCatalogo !== null) {
            return $cargaCatalogo;
        }

        if (! Schema::hasTable('PQ_parametros_gral')) {
            return [];
        }

        $programa = trim((string) ($params['programa'] ?? ''));

        if ($procedure === 'pq_sp_pedidosweb_parametros_list') {
            return DB::table('PQ_parametros_gral')
                ->whereRaw('LOWER(Programa) = ?', [strtolower($programa)])
                ->orderByRaw("COALESCE(NULLIF(LTRIM(RTRIM(CAPTION)), ''), Clave) ASC")
                ->get()
                ->map(fn (object $row): object => (object) [
                    'programa' => (string) ($row->Programa ?? ''),
                    'clave' => (string) ($row->Clave ?? ''),
                    'tipo_valor' => (string) ($row->tipo_valor ?? 'S'),
                    'valor_string' => $row->Valor_String ?? null,
                    'valor_texto' => $row->Valor_Text ?? null,
                    'valor_int' => $row->Valor_Int ?? null,
                    'valor_decimal' => $row->Valor_Decimal ?? null,
                    'valor_bool' => $row->Valor_Bool ?? null,
                    'valor_fecha' => $row->Valor_DateTime ?? null,
                    'caption' => $row->CAPTION ?? null,
                    'tooltip' => $row->TOOLTIP ?? null,
                ])
                ->all();
        }

        if ($procedure === 'pq_sp_pedidosweb_parametros_get') {
            $clave = trim((string) ($params['clave'] ?? ''));

            return DB::table('PQ_parametros_gral')
                ->whereRaw('LOWER(Programa) = ?', [strtolower($programa)])
                ->where('Clave', $clave)
                ->limit(1)
                ->get()
                ->map(fn (object $row): object => (object) [
                    'programa' => (string) ($row->Programa ?? ''),
                    'clave' => (string) ($row->Clave ?? ''),
                    'tipo_valor' => (string) ($row->tipo_valor ?? 'S'),
                    'valor_string' => $row->Valor_String ?? null,
                    'valor_texto' => $row->Valor_Text ?? null,
                    'valor_int' => $row->Valor_Int ?? null,
                    'valor_decimal' => $row->Valor_Decimal ?? null,
                    'valor_bool' => $row->Valor_Bool ?? null,
                    'valor_fecha' => $row->Valor_DateTime ?? null,
                    'caption' => $row->CAPTION ?? null,
                    'tooltip' => $row->TOOLTIP ?? null,
                ])
                ->all();
        }

        return [];
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqliteLlmCredentialsList(array $params): array
    {
        return DB::select(
            'SELECT id, user_id, nombre, proveedor, modelo, secreto_cifrado, base_url,
                    supports_vision, enabled, created_at, updated_at
             FROM pq_llm_credentials
             WHERE user_id = ?
             ORDER BY nombre ASC, id ASC',
            [(int) $params['user_id']]
        );
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqliteLlmCredentialsGet(array $params): array
    {
        return DB::select(
            'SELECT id, user_id, nombre, proveedor, modelo, secreto_cifrado, base_url,
                    supports_vision, enabled, created_at, updated_at
             FROM pq_llm_credentials
             WHERE id = ? AND user_id = ?',
            [(int) $params['credential_id'], (int) $params['user_id']]
        );
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqliteLlmCredentialsInsert(array $params): array
    {
        $now = now();
        $id = DB::table('pq_llm_credentials')->insertGetId([
            'user_id' => (int) $params['user_id'],
            'nombre' => (string) $params['nombre'],
            'proveedor' => (string) $params['proveedor'],
            'modelo' => (string) $params['modelo'],
            'secreto_cifrado' => (string) $params['secreto_cifrado'],
            'base_url' => $params['base_url'] ?? null,
            'supports_vision' => (bool) ($params['supports_vision'] ?? false),
            'enabled' => (bool) ($params['enabled'] ?? true),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return $this->sqliteLlmCredentialsGet([
            'credential_id' => $id,
            'user_id' => (int) $params['user_id'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqliteLlmCredentialsUpdate(array $params): array
    {
        $credentialId = (int) $params['credential_id'];
        $userId = (int) $params['user_id'];
        $updated = DB::table('pq_llm_credentials')
            ->where('id', $credentialId)
            ->where('user_id', $userId)
            ->update([
                'nombre' => (string) $params['nombre'],
                'proveedor' => (string) $params['proveedor'],
                'modelo' => (string) $params['modelo'],
                'secreto_cifrado' => (string) $params['secreto_cifrado'],
                'base_url' => $params['base_url'] ?? null,
                'supports_vision' => (bool) $params['supports_vision'],
                'enabled' => (bool) $params['enabled'],
                'updated_at' => now(),
            ]);

        if ($updated === 0) {
            return [];
        }

        return $this->sqliteLlmCredentialsGet([
            'credential_id' => $credentialId,
            'user_id' => $userId,
        ]);
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqliteLlmCredentialsDelete(array $params): array
    {
        $credentialId = (int) $params['credential_id'];
        $userId = (int) $params['user_id'];

        DB::table('users')
            ->where('id', $userId)
            ->where('active_llm_credential_id', $credentialId)
            ->update(['active_llm_credential_id' => null]);

        $deleted = DB::table('pq_llm_credentials')
            ->where('id', $credentialId)
            ->where('user_id', $userId)
            ->delete();

        return [(object) ['deleted_count' => $deleted]];
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqliteLlmActivePreferenceGet(array $params): array
    {
        return DB::select(
            'SELECT active_llm_credential_id FROM users WHERE id = ?',
            [(int) $params['user_id']]
        );
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqliteLlmActivePreferenceSet(array $params): array
    {
        $userId = (int) $params['user_id'];
        $credentialId = $params['credential_id'] ?? null;
        $normalizedId = null;

        if ($credentialId !== null && $credentialId !== '') {
            $row = DB::table('pq_llm_credentials')
                ->where('id', (int) $credentialId)
                ->where('user_id', $userId)
                ->where('enabled', 1)
                ->first();
            if ($row !== null) {
                $normalizedId = (int) $row->id;
            }
        }

        DB::table('users')->where('id', $userId)->update([
            'active_llm_credential_id' => $normalizedId,
        ]);

        return [(object) ['active_llm_credential_id' => $normalizedId]];
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqliteLogIntegracionInsert(array $params): array
    {
        $id = DB::table('pq_pedidosweb_logs_integracion')->insertGetId([
            'fecha' => now(),
            'tipo' => (string) $params['tipo'],
            'severidad' => (string) $params['severidad'],
            'origen' => (string) $params['origen'],
            'mensaje' => (string) $params['mensaje'],
            'payload' => $params['payload'] ?? null,
            'procesado' => (bool) ($params['procesado'] ?? false),
        ], 'id_log');

        return [(object) ['id_log' => $id]];
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqliteLogIntegracionList(array $params): array
    {
        $page = max(1, (int) ($params['page'] ?? 1));
        $pageSize = min(100, max(1, (int) ($params['page_size'] ?? 20)));
        $offset = ($page - 1) * $pageSize;

        $query = DB::table('pq_pedidosweb_logs_integracion')->orderByDesc('fecha');

        if (filled($params['fecha_desde'] ?? null)) {
            $query->where('fecha', '>=', (string) $params['fecha_desde']);
        }
        if (filled($params['fecha_hasta'] ?? null)) {
            $query->where('fecha', '<=', (string) $params['fecha_hasta']);
        }
        if (filled($params['tipo'] ?? null)) {
            $query->where('tipo', (string) $params['tipo']);
        }
        if (filled($params['severidad'] ?? null)) {
            $query->where('severidad', (string) $params['severidad']);
        }
        if (filled($params['origen'] ?? null)) {
            $query->where('origen', 'like', '%'.trim((string) $params['origen']).'%');
        }
        if (($params['procesado'] ?? null) !== null && $params['procesado'] !== '') {
            $query->where('procesado', (bool) $params['procesado']);
        }

        $total = (int) $query->count();
        $rows = $query->offset($offset)->limit($pageSize)->get();

        return $rows->map(static fn (object $row): object => (object) [
            'total' => $total,
            'id_log' => (int) $row->id_log,
            'fecha' => $row->fecha,
            'tipo' => (string) $row->tipo,
            'severidad' => (string) $row->severidad,
            'origen' => (string) $row->origen,
            'mensaje' => (string) $row->mensaje,
            'procesado' => (bool) $row->procesado,
        ])->all();
    }

    /**
     * @return list<object>
     */
    private function sqliteCargaPerfilesList(): array
    {
        if (! Schema::hasTable('pq_pedidosweb_perfil')) {
            return [];
        }

        return DB::table('pq_pedidosweb_perfil')
            ->orderBy('descripcion')
            ->get()
            ->map(static fn (object $row): object => (object) [
                'cod_perfil' => (string) ($row->cod_perfil ?? ''),
                'descripcion' => (string) ($row->descripcion ?? ''),
            ])
            ->all();
    }

    /**
     * @return list<object>
     */
    private function sqliteCargaCondventaList(): array
    {
        if (! Schema::hasTable('pq_pedidosweb_condventa')) {
            return [];
        }

        return DB::table('pq_pedidosweb_condventa')
            ->orderBy('descripcion')
            ->get()
            ->map(static fn (object $row): object => (object) [
                'codigo' => (int) ($row->codigo ?? 0),
                'descripcion' => (string) ($row->descripcion ?? ''),
            ])
            ->all();
    }

    /**
     * @return list<object>
     */
    private function sqliteCargaTransportesList(): array
    {
        if (! Schema::hasTable('pq_pedidosweb_transportes')) {
            return [];
        }

        return DB::table('pq_pedidosweb_transportes')
            ->orderBy('descripcion')
            ->get()
            ->map(static fn (object $row): object => (object) [
                'codigo' => (string) ($row->codigo ?? ''),
                'descripcion' => (string) ($row->descripcion ?? ''),
            ])
            ->all();
    }

    /**
     * @return list<object>
     */
    private function sqliteCargaListapreciosList(): array
    {
        if (! Schema::hasTable('pq_pedidosweb_listaprecios')) {
            return [];
        }

        return DB::table('pq_pedidosweb_listaprecios')
            ->orderBy('descripcion')
            ->get()
            ->map(static fn (object $row): object => (object) [
                'cod_lista' => (int) ($row->cod_lista ?? 0),
                'descripcion' => (string) ($row->descripcion ?? ''),
                'moneda' => (int) ($row->moneda ?? 1),
                'incluye_iva' => (bool) ($row->incluye_iva ?? false),
            ])
            ->all();
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqliteGrabacionCabeceraRefsCheck(array $params): array
    {
        $codCliente = trim((string) ($params['cod_client'] ?? ''));
        $codVended = trim((string) ($params['cod_vended'] ?? ''));
        $codPerfil = trim((string) ($params['cod_perfil'] ?? ''));
        $codCondvta = (int) ($params['cod_condvta'] ?? 0);
        $codTranspor = trim((string) ($params['cod_transpor'] ?? ''));
        $idDe = (int) ($params['id_de'] ?? 0);
        $listaPrecios = (int) ($params['lista_precios'] ?? 0);

        $clienteExists = true;
        $clienteHabilitado = true;
        $vendedorExists = true;
        $perfilExists = true;
        $condventaExists = true;
        $transporteExists = true;
        $direccionExists = true;
        $listaExists = true;

        if ($codCliente !== '' && Schema::hasTable('pq_pedidosweb_clientes')) {
            $cliente = DB::table('pq_pedidosweb_clientes')->where('cod_client', $codCliente)->first();
            if ($cliente === null) {
                $clienteExists = false;
                $clienteHabilitado = false;
            } elseif (Schema::hasColumn('pq_pedidosweb_clientes', 'inhabilitado') && (bool) ($cliente->inhabilitado ?? false)) {
                $clienteHabilitado = false;
            }
        }

        if ($codVended !== '' && Schema::hasTable('pq_pedidosweb_vendedores')) {
            $vendedorExists = DB::table('pq_pedidosweb_vendedores')->where('cod_vended', $codVended)->exists();
        }

        if ($codPerfil !== '' && Schema::hasTable('pq_pedidosweb_perfil')) {
            $perfilExists = DB::table('pq_pedidosweb_perfil')->where('cod_perfil', $codPerfil)->exists();
        }

        if ($codCondvta > 0 && Schema::hasTable('pq_pedidosweb_condventa')) {
            $condventaExists = DB::table('pq_pedidosweb_condventa')->where('codigo', $codCondvta)->exists();
        }

        if ($codTranspor !== '' && Schema::hasTable('pq_pedidosweb_transportes')) {
            $transporteExists = DB::table('pq_pedidosweb_transportes')->where('codigo', $codTranspor)->exists();
        }

        if ($idDe > 0 && $codCliente !== '' && Schema::hasTable('pq_pedidosweb_clientesde')) {
            $direccionExists = DB::table('pq_pedidosweb_clientesde')
                ->where('cod_client', $codCliente)
                ->where('id_de', $idDe)
                ->exists();
        }

        if ($listaPrecios > 0 && Schema::hasTable('pq_pedidosweb_listaprecios')) {
            $listaExists = DB::table('pq_pedidosweb_listaprecios')->where('cod_lista', $listaPrecios)->exists();
        }

        return [(object) [
            'cliente_exists' => $clienteExists,
            'cliente_habilitado' => $clienteHabilitado,
            'vendedor_exists' => $vendedorExists,
            'perfil_exists' => $perfilExists,
            'condventa_exists' => $condventaExists,
            'transporte_exists' => $transporteExists,
            'direccion_exists' => $direccionExists,
            'lista_exists' => $listaExists,
        ]];
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqliteCabeceraInicialClienteGet(array $params): array
    {
        if (! Schema::hasTable('pq_pedidosweb_clientes')) {
            return [];
        }

        $codClient = trim((string) ($params['cod_client'] ?? ''));
        if ($codClient === '') {
            return [];
        }

        $cliente = DB::table('pq_pedidosweb_clientes')->where('cod_client', $codClient)->first();
        if ($cliente === null) {
            return [];
        }

        $vendedorNombre = '';
        if (filled($cliente->cod_vended ?? null) && Schema::hasTable('pq_pedidosweb_vendedores')) {
            $vendedorNombre = (string) (DB::table('pq_pedidosweb_vendedores')
                ->where('cod_vended', $cliente->cod_vended)
                ->value('nombre') ?? '');
        }

        $listaCliente = null;
        $listaDefault = null;
        if (Schema::hasTable('pq_pedidosweb_listaprecios')) {
            $codLista = (int) ($cliente->lista_precios ?? 0);
            if ($codLista > 0) {
                $listaCliente = DB::table('pq_pedidosweb_listaprecios')->where('cod_lista', $codLista)->first();
            }
            $listaDefault = DB::table('pq_pedidosweb_listaprecios')->orderBy('cod_lista')->first();
        }

        $lista = $listaCliente ?? $listaDefault;

        $idDe = null;
        $direccion = '';
        if (Schema::hasTable('pq_pedidosweb_clientesde')) {
            $direccionRow = DB::table('pq_pedidosweb_clientesde')
                ->where('cod_client', $codClient)
                ->orderByDesc('habitual')
                ->orderBy('direccion')
                ->first();
            if ($direccionRow !== null) {
                $idDe = (int) ($direccionRow->id_de ?? 0);
                $direccion = trim((string) ($direccionRow->direccion ?? ''));
            }
        }

        return [(object) [
            'cod_client' => (string) ($cliente->cod_client ?? ''),
            'razon_soci' => (string) ($cliente->razon_soci ?? ''),
            'nombre' => (string) ($cliente->nombre ?? ''),
            'cod_vended' => $cliente->cod_vended ?? null,
            'vendedor_nombre' => $vendedorNombre,
            'cod_condvta' => (int) ($cliente->cod_condvta ?? 0),
            'cod_transpor' => $cliente->cod_transpor ?? null,
            'expreso' => $cliente->expreso ?? null,
            'expreso_dire' => $cliente->expreso_dire ?? null,
            'nivel' => (int) ($cliente->nivel ?? 0),
            'bonificacion' => (float) ($cliente->bonificacion ?? 0),
            'leyenda_1' => $cliente->leyenda_1 ?? null,
            'leyenda_2' => $cliente->leyenda_2 ?? null,
            'leyenda_3' => $cliente->leyenda_3 ?? null,
            'leyenda_4' => $cliente->leyenda_4 ?? null,
            'leyenda_5' => $cliente->leyenda_5 ?? null,
            'lista_cod_lista' => $lista !== null ? (int) ($lista->cod_lista ?? 0) : null,
            'lista_descripcion' => $lista !== null ? (string) ($lista->descripcion ?? '') : '',
            'lista_moneda' => $lista !== null ? (int) ($lista->moneda ?? 1) : 1,
            'lista_incluye_iva' => $lista !== null ? (bool) ($lista->incluye_iva ?? false) : false,
            'id_de_habitual' => $idDe,
            'direccion_habitual' => $direccion,
        ]];
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqliteCargaDireccionesEntregaList(array $params): array
    {
        if (! Schema::hasTable('pq_pedidosweb_clientesde')) {
            return [];
        }

        $codClient = trim((string) ($params['cod_client'] ?? ''));
        if ($codClient === '') {
            return [];
        }

        return DB::table('pq_pedidosweb_clientesde')
            ->where('cod_client', $codClient)
            ->orderByDesc('habitual')
            ->orderBy('direccion')
            ->get()
            ->map(static fn (object $row): object => (object) [
                'id_de' => (int) ($row->id_de ?? 0),
                'direccion' => (string) ($row->direccion ?? ''),
                'localidad' => (string) ($row->localidad ?? ''),
                'habitual' => $row->habitual ?? 0,
            ])
            ->all();
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqlitePedidoCabeceraGet(array $params): array
    {
        if (! Schema::hasTable('pq_pedidosweb_pedidoscabecera')) {
            return [];
        }

        $codPedido = trim((string) ($params['cod_pedido'] ?? ''));
        if ($codPedido === '') {
            return [];
        }

        $row = DB::table('pq_pedidosweb_pedidoscabecera')
            ->where('cod_pedido', $codPedido)
            ->first();

        return $row !== null ? [$row] : [];
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqlitePedidoDetalleList(array $params): array
    {
        if (! Schema::hasTable('pq_pedidosweb_pedidosdetalle')) {
            return [];
        }

        $codPedido = trim((string) ($params['cod_pedido'] ?? ''));
        if ($codPedido === '') {
            return [];
        }

        return DB::table('pq_pedidosweb_pedidosdetalle')
            ->where('cod_pedido', $codPedido)
            ->orderBy('renglon')
            ->get()
            ->all();
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqlitePedidoCabeceraInsert(array $params): array
    {
        if (! Schema::hasTable('pq_pedidosweb_pedidoscabecera')) {
            return [];
        }

        $json = (string) ($params['payload_json'] ?? '');
        if ($json === '') {
            return [];
        }

        $attributes = json_decode($json, true);
        if (! is_array($attributes)) {
            return [];
        }

        DB::table('pq_pedidosweb_pedidoscabecera')->insert($attributes);

        return $this->sqlitePedidoCabeceraGet(['cod_pedido' => $attributes['cod_pedido'] ?? '']);
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqlitePedidoCabeceraReplace(array $params): array
    {
        if (! Schema::hasTable('pq_pedidosweb_pedidoscabecera')) {
            return [];
        }

        $codPedido = trim((string) ($params['cod_pedido'] ?? ''));
        $json = (string) ($params['payload_json'] ?? '');
        if ($codPedido === '' || $json === '') {
            return [];
        }

        $attributes = json_decode($json, true);
        if (! is_array($attributes)) {
            return [];
        }

        unset($attributes['cod_pedido']);
        DB::table('pq_pedidosweb_pedidoscabecera')
            ->where('cod_pedido', $codPedido)
            ->update($attributes);

        return $this->sqlitePedidoCabeceraGet(['cod_pedido' => $codPedido]);
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqlitePedidoCabeceraDelete(array $params): array
    {
        if (! Schema::hasTable('pq_pedidosweb_pedidoscabecera')) {
            return [(object) ['deleted_rows' => 0]];
        }

        $codPedido = trim((string) ($params['cod_pedido'] ?? ''));
        if ($codPedido === '') {
            return [(object) ['deleted_rows' => 0]];
        }

        $deleted = DB::table('pq_pedidosweb_pedidoscabecera')
            ->where('cod_pedido', $codPedido)
            ->delete();

        return [(object) ['deleted_rows' => $deleted]];
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqlitePedidoDetalleSync(array $params): array
    {
        if (! Schema::hasTable('pq_pedidosweb_pedidosdetalle')) {
            return [];
        }

        $codPedido = trim((string) ($params['cod_pedido'] ?? ''));
        if ($codPedido === '') {
            return [];
        }

        DB::table('pq_pedidosweb_pedidosdetalle')->where('cod_pedido', $codPedido)->delete();

        $json = (string) ($params['detalle_json'] ?? '[]');
        $rows = json_decode($json, true);
        if (! is_array($rows) || $rows === []) {
            return [];
        }

        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }
            $row['cod_pedido'] = $codPedido;
            DB::table('pq_pedidosweb_pedidosdetalle')->insert($row);
        }

        return [];
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqlitePedidoDetalleDelete(array $params): array
    {
        if (! Schema::hasTable('pq_pedidosweb_pedidosdetalle')) {
            return [(object) ['deleted_rows' => 0]];
        }

        $codPedido = trim((string) ($params['cod_pedido'] ?? ''));
        if ($codPedido === '') {
            return [(object) ['deleted_rows' => 0]];
        }

        $deleted = DB::table('pq_pedidosweb_pedidosdetalle')
            ->where('cod_pedido', $codPedido)
            ->delete();

        return [(object) ['deleted_rows' => $deleted]];
    }

    /**
     * @return list<object>
     */
    private function sqlitePedidoNroVisibleNext(): array
    {
        if (! Schema::hasTable('pq_pedidosweb_pedidoscabecera')) {
            return [(object) ['next_nro_visible' => 1]];
        }

        if (Schema::hasColumn('pq_pedidosweb_pedidoscabecera', 'nro_visible')) {
            $max = (int) (DB::table('pq_pedidosweb_pedidoscabecera')->max('nro_visible') ?? 0);

            return [(object) ['next_nro_visible' => $max + 1]];
        }

        $count = (int) DB::table('pq_pedidosweb_pedidoscabecera')->count();

        return [(object) ['next_nro_visible' => $count + 1]];
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqlitePresupuestoCierreInsert(array $params): array
    {
        if (! Schema::hasTable('pq_pedidosweb_presupuestos_cierres')) {
            return [];
        }

        $json = (string) ($params['payload_json'] ?? '');
        if ($json === '') {
            return [];
        }

        $attributes = json_decode($json, true);
        if (! is_array($attributes)) {
            return [];
        }

        $id = DB::table('pq_pedidosweb_presupuestos_cierres')->insertGetId($attributes);

        $row = DB::table('pq_pedidosweb_presupuestos_cierres')->where('id_cierre', $id)->first();

        return $row !== null ? [$row] : [];
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqliteArticuloGet(array $params): array
    {
        return $this->sqliteFindByCodigoTable('pq_pedidosweb_articulos', 'codigo', (string) ($params['codigo'] ?? ''));
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqliteArticuloPrecioListaGet(array $params): array
    {
        if (! Schema::hasTable('pq_pedidosweb_listaprecios_articulos')) {
            return [];
        }

        $codLista = (int) ($params['cod_lista'] ?? 0);
        $cod = trim((string) ($params['cod_articulo'] ?? ''));
        if ($cod === '' || $codLista <= 0) {
            return [];
        }

        $row = DB::table('pq_pedidosweb_listaprecios_articulos')
            ->where('cod_lista', $codLista)
            ->where('cod_articulo', $cod)
            ->first();

        if ($row === null) {
            $row = DB::table('pq_pedidosweb_listaprecios_articulos')
                ->where('cod_lista', $codLista)
                ->whereRaw("REPLACE(cod_articulo, ' ', '') = REPLACE(?, ' ', '')", [$cod])
                ->first();
        }

        return $row !== null ? [$row] : [];
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqliteArticuloStockGet(array $params): array
    {
        return $this->sqliteFindByCodigoTable(
            'pq_pedidosweb_stock',
            'cod_articulo',
            (string) ($params['cod_articulo'] ?? ''),
        );
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqliteArticuloDescuentoCantidadGet(array $params): array
    {
        if (! Schema::hasTable('pq_pedidosweb_descuentocantidad')) {
            return [];
        }

        $cod = trim((string) ($params['cod_articulo'] ?? ''));
        $cantidad = (float) ($params['cantidad'] ?? 0);
        if ($cod === '') {
            return [];
        }

        $base = DB::table('pq_pedidosweb_descuentocantidad')
            ->where('cantidad', '<=', $cantidad)
            ->orderByDesc('cantidad');

        $row = (clone $base)->where('cod_articu', $cod)->first();
        if ($row === null) {
            $row = (clone $base)
                ->whereRaw("REPLACE(cod_articu, ' ', '') = REPLACE(?, ' ', '')", [$cod])
                ->first();
        }

        return $row !== null ? [$row] : [];
    }

    /**
     * @return list<object>
     */
    private function sqliteFindByCodigoTable(string $table, string $column, string $codigo): array
    {
        if (! Schema::hasTable($table)) {
            return [];
        }

        $codigo = trim($codigo);
        if ($codigo === '') {
            return [];
        }

        $row = DB::table($table)->where($column, $codigo)->first();
        if ($row === null) {
            $row = DB::table($table)
                ->whereRaw("REPLACE({$column}, ' ', '') = REPLACE(?, ' ', '')", [$codigo])
                ->first();
        }

        return $row !== null ? [$row] : [];
    }

    /**
     * Fallback sqlite — misma forma de filas que el SP de carga (sin OPENJSON).
     *
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    /**
     * Fallback sqlite — sin fn de visibilidad; solo para tests locales.
     *
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqliteVisibleClientesSearch(array $params): array
    {
        if (! Schema::hasTable('pq_pedidosweb_clientes')) {
            return [];
        }

        $q = trim((string) ($params['q'] ?? ''));
        if ($q === '') {
            return [];
        }

        $limit = min(100, max(1, (int) ($params['page_size'] ?? 11)));
        $like = '%'.$q.'%';

        $query = DB::table('pq_pedidosweb_clientes')
            ->where(function ($builder) use ($like, $q): void {
                $builder->where('cod_client', 'like', $like)
                    ->orWhere('nombre', 'like', $like)
                    ->orWhere('cod_client', $q);
                if (Schema::hasColumn('pq_pedidosweb_clientes', 'razon_soci')) {
                    $builder->orWhere('razon_soci', 'like', $like);
                }
            })
            ->orderBy('cod_client')
            ->limit($limit);

        return $query->get(['cod_client', 'razon_soci', 'nombre'])->all();
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqliteClienteGet(array $params): array
    {
        if (! Schema::hasTable('pq_pedidosweb_clientes')) {
            return [];
        }

        $codClient = trim((string) ($params['cod_client'] ?? ''));
        if ($codClient === '') {
            return [];
        }

        $row = DB::table('pq_pedidosweb_clientes')->where('cod_client', $codClient)->first();

        return $row !== null ? [$row] : [];
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqliteClienteDireccionesList(array $params): array
    {
        if (! Schema::hasTable('pq_pedidosweb_clientesde')) {
            return [];
        }

        $codClient = trim((string) ($params['cod_client'] ?? ''));
        if ($codClient === '') {
            return [];
        }

        return DB::table('pq_pedidosweb_clientesde')
            ->where('cod_client', $codClient)
            ->orderBy('id_de')
            ->get()
            ->all();
    }

    /**
     * @param  array<string, mixed>  $params
     * @return list<object>
     */
    private function sqliteArticuloCargaLookupList(array $params): array
    {
        if (! Schema::hasTable('pq_pedidosweb_articulos')) {
            return [];
        }

        $pageSize = min(10000, max(1, (int) ($params['page_size'] ?? 20)));
        $codLista = (int) ($params['cod_lista'] ?? 0);
        $soloCatalogo = (int) ($params['solo_catalogo'] ?? 0) === 1;
        $q = filled($params['q'] ?? null) ? trim((string) $params['q']) : null;

        $codigos = [];
        $codigosJson = $params['codigos_json'] ?? null;
        if (is_string($codigosJson) && $codigosJson !== '' && $codigosJson !== '[]') {
            $decoded = json_decode($codigosJson, true);
            if (is_array($decoded)) {
                $codigos = array_values(array_unique(array_filter(array_map(
                    static fn (mixed $c): string => trim((string) $c),
                    $decoded
                ), static fn (string $c): bool => $c !== '')));
            }
        }

        $hasStock = ! $soloCatalogo && Schema::hasTable('pq_pedidosweb_stock');
        $hasLista = $codLista > 0 && Schema::hasTable('pq_pedidosweb_listaprecios_articulos');

        $query = DB::table('pq_pedidosweb_articulos as a');

        if ($hasStock) {
            $query->leftJoin('pq_pedidosweb_stock as s', 's.cod_articulo', '=', 'a.codigo');
        }

        if ($hasLista) {
            $query->leftJoin('pq_pedidosweb_listaprecios_articulos as lp', function ($join) use ($codLista): void {
                $join->on('lp.cod_articulo', '=', 'a.codigo')->where('lp.cod_lista', '=', $codLista);
            });
        }

        if ($codigos !== []) {
            $query->whereIn('a.codigo', $codigos);
        }

        if ($q !== null && $q !== '') {
            $search = '%'.$q.'%';
            $query->whereRaw(
                "(IFNULL(a.codigo, '') || IFNULL(a.descripcion, '')) LIKE ?",
                [$search],
            );
        }

        $rows = $query
            ->orderBy('a.descripcion')
            ->limit($pageSize)
            ->get([
                'a.codigo',
                'a.descripcion',
                'a.porc_iva',
                'a.bonificacion',
                'a.equivalencia_ventas',
                'a.stockeable',
                'a.especial',
                DB::raw($hasLista ? 'IFNULL(lp.precio, 0) AS precio' : '0 AS precio'),
                DB::raw($hasStock
                    ? '(IFNULL(s.stock, 0) - IFNULL(s.comprometido, 0)) AS disponible_neto'
                    : '0 AS disponible_neto'),
                DB::raw('NULL AS disponible_neto_base'),
            ]);

        return $rows->map(static fn (object $row): object => (object) [
            'codigo' => $row->codigo,
            'descripcion' => $row->descripcion,
            'porc_iva' => $row->porc_iva,
            'bonificacion' => $row->bonificacion,
            'equivalencia_ventas' => $row->equivalencia_ventas ?? 1,
            'stockeable' => $row->stockeable ?? 1,
            'especial' => $row->especial ?? 0,
            'precio' => $row->precio ?? 0,
            'disponible_neto' => $row->disponible_neto ?? 0,
            'disponible_neto_base' => $row->disponible_neto_base ?? null,
        ])->all();
    }

    /**
     * @return list<object>
     */
    private function sqliteDashboardKpisGet(): array
    {
        return [(object) [
            'presupuesto_cantidad' => 0,
            'presupuesto_importe' => 0,
            'presupuesto_unidades' => 0,
            'ingresados_cantidad' => 0,
            'ingresados_importe' => 0,
            'ingresados_unidades' => 0,
            'pendientes_cantidad' => 0,
            'pendientes_importe' => 0,
            'pendientes_unidades' => 0,
        ]];
    }
}