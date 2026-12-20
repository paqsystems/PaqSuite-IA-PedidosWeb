<?php

declare(strict_types=1);

namespace App\Repositories\Sp;

use App\Models\PqPedidoswebClienteDireccionEntrega;
use App\Support\SqlSchemaPresence;

final class PedidosWebSpCargaCatalogoRepository
{
    public function __construct(
        private readonly PedidosWebSpCaller $spCaller,
    ) {}

    /**
     * @return list<array{cod_perfil: string, descripcion: string}>
     */
    public function listPerfiles(): array
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_perfil')) {
            return [];
        }

        $rows = $this->spCaller->call('pq_sp_pedidosweb_carga_perfiles_list', []);

        return array_map(static fn (object $row): array => [
            'cod_perfil' => (string) ($row->cod_perfil ?? ''),
            'descripcion' => (string) ($row->descripcion ?? ''),
        ], $rows);
    }

    /**
     * @return list<array{codigo: int, descripcion: string}>
     */
    public function listCondicionesVenta(): array
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_condventa')) {
            return [];
        }

        $rows = $this->spCaller->call('pq_sp_pedidosweb_carga_condventa_list', []);

        return array_map(static fn (object $row): array => [
            'codigo' => (int) ($row->codigo ?? 0),
            'descripcion' => (string) ($row->descripcion ?? ''),
        ], $rows);
    }

    /**
     * @return list<array{codigo: string, descripcion: string}>
     */
    public function listTransportes(): array
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_transportes')) {
            return [];
        }

        $rows = $this->spCaller->call('pq_sp_pedidosweb_carga_transportes_list', []);

        return array_map(static fn (object $row): array => [
            'codigo' => (string) ($row->codigo ?? ''),
            'descripcion' => (string) ($row->descripcion ?? ''),
        ], $rows);
    }

    /**
     * @return list<array{cod_lista: int, descripcion: string, moneda: int, incluye_iva: bool}>
     */
    public function listListasPrecios(): array
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_listaprecios')) {
            return [];
        }

        $rows = $this->spCaller->call('pq_sp_pedidosweb_carga_listaprecios_list', []);

        return array_map(static fn (object $row): array => [
            'cod_lista' => (int) ($row->cod_lista ?? 0),
            'descripcion' => (string) ($row->descripcion ?? ''),
            'moneda' => (int) ($row->moneda ?? 1),
            'incluye_iva' => (bool) ($row->incluye_iva ?? false),
        ], $rows);
    }

    /**
     * @return list<array{id_de: int, direccion: string, localidad: string, habitual: bool}>
     */
    public function listDireccionesEntrega(string $codCliente): array
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_clientesde')) {
            return [];
        }

        $codCliente = trim($codCliente);
        if ($codCliente === '') {
            return [];
        }

        $rows = $this->spCaller->call('pq_sp_pedidosweb_carga_direcciones_entrega_list', [
            'cod_client' => $codCliente,
        ]);

        return array_map(static fn (object $row): array => [
            'id_de' => (int) ($row->id_de ?? 0),
            'direccion' => trim((string) ($row->direccion ?? '')),
            'localidad' => (string) ($row->localidad ?? ''),
            'habitual' => PqPedidoswebClienteDireccionEntrega::isHabitualFlag($row->habitual ?? false),
        ], $rows);
    }

    /**
     * @return list<array{codigo: string, descripcion: string}>
     */
    public function searchTransportes(string $q, int $limit = 11): array
    {
        return $this->filterRows(
            $this->listTransportes(),
            $q,
            $limit,
            static fn (array $row): array => [$row['codigo'], $row['descripcion']],
            static fn (array $row, string $exact): bool => (string) $row['codigo'] === $exact,
        );
    }

    /**
     * @return list<array{codigo: int, descripcion: string}>
     */
    public function searchCondicionesVenta(string $q, int $limit = 11): array
    {
        return $this->filterRows(
            $this->listCondicionesVenta(),
            $q,
            $limit,
            static fn (array $row): array => [(string) $row['codigo'], $row['descripcion']],
            static fn (array $row, string $exact): bool => is_numeric($exact) && (int) $row['codigo'] === (int) $exact,
        );
    }

    /**
     * @return list<array{cod_perfil: string, descripcion: string}>
     */
    public function searchPerfiles(string $q, int $limit = 11): array
    {
        return $this->filterRows(
            $this->listPerfiles(),
            $q,
            $limit,
            static fn (array $row): array => [$row['cod_perfil'], $row['descripcion']],
            static fn (array $row, string $exact): bool => (string) $row['cod_perfil'] === $exact,
        );
    }

    /**
     * @return list<array{cod_lista: int, descripcion: string, moneda: int, incluye_iva: bool}>
     */
    public function searchListasPrecios(string $q, int $limit = 11): array
    {
        return $this->filterRows(
            $this->listListasPrecios(),
            $q,
            $limit,
            static fn (array $row): array => [(string) $row['cod_lista'], $row['descripcion']],
            static fn (array $row, string $exact): bool => is_numeric($exact) && (int) $row['cod_lista'] === (int) $exact,
        );
    }

    /**
     * @return list<array{id_de: int, direccion: string, localidad: string, habitual: bool}>
     */
    public function searchDireccionesEntrega(string $codCliente, string $q, int $limit = 11): array
    {
        $rows = $this->listDireccionesEntrega($codCliente);

        return $this->filterRows(
            $rows,
            $q,
            $limit,
            static fn (array $row): array => [
                (string) $row['id_de'],
                $row['direccion'],
                $row['localidad'],
            ],
            static fn (array $row, string $exact): bool => is_numeric($exact) && (int) $row['id_de'] === (int) $exact,
            static fn (array $left, array $right): int => ($right['habitual'] <=> $left['habitual'])
                ?: strcmp($left['direccion'], $right['direccion']),
        );
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @param  callable(array<string, mixed>): list<string>  $columns
     * @param  callable(array<string, mixed>, string): bool  $exactMatch
     * @param  (callable(array<string, mixed>, array<string, mixed>): int)|null  $sort
     * @return list<array<string, mixed>>
     */
    private function filterRows(
        array $rows,
        string $q,
        int $limit,
        callable $columns,
        callable $exactMatch,
        ?callable $sort = null,
    ): array {
        $q = trim($q);
        if ($q === '') {
            return [];
        }

        $limit = min(100, max(1, $limit));
        $needle = mb_strtolower($q);

        $filtered = array_values(array_filter(
            $rows,
            static function (array $row) use ($columns, $exactMatch, $needle, $q): bool {
                if ($exactMatch($row, $q)) {
                    return true;
                }

                foreach ($columns($row) as $value) {
                    if (mb_stripos((string) $value, $needle) !== false) {
                        return true;
                    }
                }

                return false;
            },
        ));

        if ($sort !== null) {
            usort($filtered, $sort);
        } else {
            usort($filtered, static function (array $left, array $right) use ($columns): int {
                $leftDesc = (string) ($columns($left)[1] ?? '');
                $rightDesc = (string) ($columns($right)[1] ?? '');

                return strcmp($leftDesc, $rightDesc);
            });
        }

        return array_slice($filtered, 0, $limit);
    }
}