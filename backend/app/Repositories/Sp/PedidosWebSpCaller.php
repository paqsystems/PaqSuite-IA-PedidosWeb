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
}