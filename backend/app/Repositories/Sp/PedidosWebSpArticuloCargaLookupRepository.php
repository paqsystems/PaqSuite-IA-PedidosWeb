<?php

declare(strict_types=1);

namespace App\Repositories\Sp;

use App\Support\SqlSchemaPresence;
use JsonException;

final class PedidosWebSpArticuloCargaLookupRepository
{
    public function __construct(
        private readonly PedidosWebSpCaller $spCaller,
    ) {}

    /**
     * @param  list<string>  $codigos
     * @return list<object>
     */
    public function buscar(
        ?string $q,
        int $pageSize,
        int $codLista,
        array $codigos,
        bool $soloCatalogo,
    ): array {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_articulos')) {
            return [];
        }

        $pageSize = min(10000, max(1, $pageSize));
        $codigos = array_values(array_unique(array_filter(array_map(
            static fn (mixed $codigo): string => trim((string) $codigo),
            $codigos
        ), static fn (string $codigo): bool => $codigo !== '')));

        $codigosJson = null;
        if ($codigos !== []) {
            try {
                $codigosJson = json_encode($codigos, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
            } catch (JsonException) {
                return [];
            }
        }

        $incluirDisponible = ! $soloCatalogo && SqlSchemaPresence::hasTable('pq_pedidosweb_stock');

        return $this->spCaller->call('pq_sp_pedidosweb_articulo_carga_lookup_list', [
            'q' => filled($q) ? trim((string) $q) : null,
            'page_size' => $pageSize,
            'cod_lista' => $codLista,
            'codigos_json' => $codigosJson,
            'solo_catalogo' => ($soloCatalogo || ! $incluirDisponible) ? 1 : 0,
        ]);
    }
}