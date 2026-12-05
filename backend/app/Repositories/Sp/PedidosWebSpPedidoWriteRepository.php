<?php

declare(strict_types=1);

namespace App\Repositories\Sp;

use App\Models\PqPedidoswebPedidoCabecera;
use App\Models\PqPedidoswebPresupuestoCierre;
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

    public function allocateNextNumeroVisible(): int
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_pedidoscabecera')) {
            return 1;
        }

        $row = $this->spCaller->callFirst('pq_sp_pedidosweb_pedido_nro_visible_next', []);

        return max(1, (int) ($row->next_nro_visible ?? 1));
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function insertPresupuestoCierre(array $attributes): ?PqPedidoswebPresupuestoCierre
    {
        if (! SqlSchemaPresence::hasTable('pq_pedidosweb_presupuestos_cierres')) {
            return null;
        }

        $payload = $this->encodeJson($attributes);
        if ($payload === null) {
            return null;
        }

        $row = $this->spCaller->callFirst('pq_sp_pedidosweb_presupuesto_cierre_insert', [
            'payload_json' => $payload,
        ]);

        if ($row === null) {
            return null;
        }

        $model = new PqPedidoswebPresupuestoCierre();
        $model->forceFill([
            'id_cierre' => $row->id_cierre ?? null,
            'cod_presupuesto' => $row->cod_presupuesto ?? null,
            'cod_pedido_generado' => $row->cod_pedido_generado ?? null,
            'tipo_cierre' => $row->tipo_cierre ?? null,
            'id_motivo' => $row->id_motivo ?? null,
            'fecha_cierre' => $row->fecha_cierre ?? null,
            'cod_usuario_web' => $row->cod_usuario_web ?? null,
            'observacion' => $row->observacion ?? null,
        ]);
        $model->exists = true;

        return $model;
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