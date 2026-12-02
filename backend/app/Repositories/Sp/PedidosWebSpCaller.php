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
}