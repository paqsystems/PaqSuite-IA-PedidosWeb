<?php

namespace App\Repositories\Sp;

use DateTimeInterface;
use PaqSuite\LaravelCore\Parametros\Contracts\ParametroRepository;
use PaqSuite\LaravelCore\Parametros\ParametroValorCodec;

final class PedidosWebSpParametroRepository implements ParametroRepository
{
    public function __construct(
        private readonly PedidosWebSpCaller $spCaller,
    ) {}

    public function listByPrograma(string $programa): array
    {
        $rows = $this->spCaller->call('pq_sp_pedidosweb_parametros_list', [
            'programa' => $programa,
        ]);

        return array_map(fn (object $row): array => $this->mapRow($row), $rows);
    }

    public function get(string $programa, string $clave): ?array
    {
        $rows = $this->spCaller->call('pq_sp_pedidosweb_parametros_get', [
            'programa' => $programa,
            'clave' => $clave,
        ]);

        if ($rows === []) {
            return null;
        }

        return $this->mapRow($rows[0]);
    }

    public function updateValor(string $programa, string $clave, mixed $valor): bool
    {
        return false;
    }

    public function insertIfAbsent(
        string $programa,
        string $clave,
        string $tipoValor,
        mixed $valor,
        array $meta = [],
        ?string $precisionFecha = null,
    ): void {
        // PedidosWeb: parámetros ERP de solo lectura vía web.
    }

    /**
     * @return array{
     *   programa: string,
     *   clave: string,
     *   tipoValor: string,
     *   valor: mixed,
     *   caption: string,
     *   tooltip: string|null,
     *   precisionFecha: string|null,
     *   meta: array{enum?: list<string>}|null
     * }
     */
    private function mapRow(object $row): array
    {
        $tipoLegacy = strtoupper(substr(trim((string) ($row->tipo_valor ?? 'S')), 0, 1));
        [$tipoGen, $valorString, $valorTexto, $valorInt, $valorDecimal, $valorBool, $valorFecha, $precisionFecha] =
            $this->mapLegacyTipoToGenColumns($tipoLegacy, $row);

        $valor = ParametroValorCodec::decodeStored(
            $tipoGen,
            $valorString,
            $valorTexto,
            $valorInt,
            $valorDecimal,
            $valorBool,
            $valorFecha,
            $precisionFecha,
        );

        return [
            'programa' => (string) ($row->programa ?? ''),
            'clave' => (string) ($row->clave ?? ''),
            'tipoValor' => $tipoGen,
            'valor' => $valor,
            'caption' => (string) ($row->caption ?? $row->clave ?? ''),
            'tooltip' => isset($row->tooltip) && (string) $row->tooltip !== ''
                ? (string) $row->tooltip
                : null,
            'precisionFecha' => $precisionFecha,
            'meta' => null,
        ];
    }

    /**
     * PedidosWeb legacy: N=decimal, D=fecha. GEN: D=decimal, F=fecha.
     *
     * @return array{
     *   0: string,
     *   1: ?string,
     *   2: ?string,
     *   3: ?int,
     *   4: ?string,
     *   5: ?bool,
     *   6: ?string,
     *   7: ?string
     * }
     */
    private function mapLegacyTipoToGenColumns(string $tipoLegacy, object $row): array
    {
        $valorString = isset($row->valor_string) ? (string) $row->valor_string : null;
        $valorTexto = isset($row->valor_texto) ? (string) $row->valor_texto : null;
        $valorInt = isset($row->valor_int) ? (int) $row->valor_int : null;
        $valorDecimal = isset($row->valor_decimal) ? (string) $row->valor_decimal : null;
        $valorBool = isset($row->valor_bool) ? (bool) $row->valor_bool : null;
        $valorFechaRaw = $row->valor_fecha ?? null;
        $valorFecha = $valorFechaRaw instanceof DateTimeInterface
            ? $valorFechaRaw->format('Y-m-d H:i:s')
            : ($valorFechaRaw !== null ? (string) $valorFechaRaw : null);

        return match ($tipoLegacy) {
            'N' => ['D', $valorString, $valorTexto, $valorInt, $valorDecimal, $valorBool, null, null],
            'D' => ['F', $valorString, $valorTexto, $valorInt, null, $valorBool, $valorFecha, 'datetime'],
            default => [$tipoLegacy, $valorString, $valorTexto, $valorInt, $valorDecimal, $valorBool, $valorFecha, null],
        };
    }
}