<?php

declare(strict_types=1);

namespace App\Repositories\Sp;

use App\Models\PqPedidoswebPedidoCabecera;
use App\Support\SqlSchemaPresence;
use JsonException;

final class PedidosWebSpPedidoWriteRepository
{
    public function __construct(
        private readonly PedidosWebSpCaller $spCaller,
        private readonly PedidosWebSpPedidoReadRepository $pedidoReadRepository,
    ) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function insertCabecera(array $attributes): ?PqPedidoswebPedidoCabecera
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_pedidoscabecera')) {
            return null;
        }

        $payload = $this->encodeJson($attributes);
        if ($payload === null) {
            return null;
        }

        $row = $this->spCaller->callFirst('pq_sp_pedidosweb_pedido_cabecera_insert', [
            'payload_json' => $payload,
        ]);

        return $row !== null
            ? $this->pedidoReadRepository->hydrateCabeceraFromRow($row)
            : $this->pedidoReadRepository->findCabeceraByCodPedido((string) ($attributes['cod_pedido'] ?? ''));
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function replaceCabecera(string $codPedido, array $attributes): bool
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_pedidoscabecera')) {
            return false;
        }

        $codPedido = trim($codPedido);
        if ($codPedido === '') {
            return false;
        }

        $attributes['cod_pedido'] = $codPedido;
        $payload = $this->encodeJson($attributes);
        if ($payload === null) {
            return false;
        }

        $row = $this->spCaller->callFirst('pq_sp_pedidosweb_pedido_cabecera_replace', [
            'cod_pedido' => $codPedido,
            'payload_json' => $payload,
        ]);

        return $row !== null;
    }

    public function deleteFisicoCabecera(string $codPedido): int
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_pedidoscabecera')) {
            return 0;
        }

        $codPedido = trim($codPedido);
        if ($codPedido === '') {
            return 0;
        }

        $row = $this->spCaller->callFirst('pq_sp_pedidosweb_pedido_cabecera_delete', [
            'cod_pedido' => $codPedido,
        ]);

        return (int) ($row->deleted_rows ?? 0);
    }

    /**
     * @param  list<array<string, mixed>>  $renglones
     */
    public function syncDetalle(string $codPedido, array $renglones): void
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_pedidosdetalle')) {
            return;
        }

        $codPedido = trim($codPedido);
        if ($codPedido === '') {
            return;
        }

        $detalleJson = $this->encodeJson($renglones) ?? '[]';

        $this->spCaller->execute('pq_sp_pedidosweb_pedido_detalle_sync', [
            'cod_pedido' => $codPedido,
            'detalle_json' => $detalleJson,
        ]);
    }

    public function deleteDetalleByCodPedido(string $codPedido): int
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_pedidosdetalle')) {
            return 0;
        }

        $codPedido = trim($codPedido);
        if ($codPedido === '') {
            return 0;
        }

        $row = $this->spCaller->callFirst('pq_sp_pedidosweb_pedido_detalle_delete', [
            'cod_pedido' => $codPedido,
        ]);

        return (int) ($row->deleted_rows ?? 0);
    }

    /**
     * @param  array<string, mixed>|list<array<string, mixed>>  $payload
     */
    private function encodeJson(array $payload): ?string
    {
        try {
            return json_encode(
                $payload,
                JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION,
            );
        } catch (JsonException) {
            return null;
        }
    }
}