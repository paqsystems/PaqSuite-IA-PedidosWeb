<?php

namespace App\Repositories\PedidosWeb;

use App\Contracts\PedidosWeb\PedidoDetalleRepositoryInterface;
use App\Repositories\Sp\PedidosWebSpPedidoReadRepository;
use App\Repositories\Sp\PedidosWebSpPedidoWriteRepository;
use App\Services\PedidosWeb\PedidosWebSchemaBootstrap;
use Illuminate\Support\Collection;

final class PedidoDetalleRepository implements PedidoDetalleRepositoryInterface
{
    public function __construct(
        private readonly PedidosWebSchemaBootstrap $schemaBootstrap,
        private readonly PedidosWebSpPedidoReadRepository $pedidoReadRepository,
        private readonly PedidosWebSpPedidoWriteRepository $pedidoWriteRepository,
    ) {}

    public function findByCodPedido(string $codPedido): Collection
    {
        return $this->pedidoReadRepository->findDetalleByCodPedido($codPedido);
    }

    public function syncDetalle(string $codPedido, array $renglones): void
    {
        $mapped = [];
        foreach ($renglones as $renglon) {
            $mapped[] = $this->schemaBootstrap->mapDetalleAttributes([
                ...$renglon,
                'cod_pedido' => $codPedido,
            ]);
        }

        $this->pedidoWriteRepository->syncDetalle($codPedido, $mapped);
    }

    public function deleteByCodPedido(string $codPedido): int
    {
        return $this->pedidoWriteRepository->deleteDetalleByCodPedido($codPedido);
    }
}
