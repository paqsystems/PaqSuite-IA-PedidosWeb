<?php

namespace App\Repositories\PedidosWeb;

use App\Contracts\PedidosWeb\PedidoRepositoryInterface;
use App\Models\PqPedidoswebPedidoCabecera;
use App\Models\PqPedidoswebPresupuestoCierre;
use App\Repositories\Sp\PedidosWebSpPedidoReadRepository;
use App\Repositories\Sp\PedidosWebSpPedidoWriteRepository;
use App\Services\PedidosWeb\PedidosWebSchemaBootstrap;

final class PedidoRepository implements PedidoRepositoryInterface
{
    public function __construct(
        private readonly PedidosWebSchemaBootstrap $schemaBootstrap,
        private readonly PedidosWebSpPedidoReadRepository $pedidoReadRepository,
        private readonly PedidosWebSpPedidoWriteRepository $pedidoWriteRepository,
    ) {}

    private function cabeceraTable(): string
    {
        return 'pq_pedidosweb_pedidoscabecera';
    }
    public function findByCodPedido(string $codPedido, bool $withLock = false): ?PqPedidoswebPedidoCabecera
    {
        if ($withLock) {
            return $this->pedidoReadRepository->findCabeceraByCodPedidoForUpdate($codPedido);
        }

        return $this->pedidoReadRepository->findCabeceraByCodPedido($codPedido);
    }

    public function findWithDetalle(string $codPedido): ?PqPedidoswebPedidoCabecera
    {
        return $this->pedidoReadRepository->findWithDetalle($codPedido);
    }

    public function insertCabecera(array $attributes): PqPedidoswebPedidoCabecera
    {
        $attributes = $this->schemaBootstrap->filterAttributes($this->cabeceraTable(), $attributes);

        $cabecera = $this->pedidoWriteRepository->insertCabecera($attributes);

        if ($cabecera === null) {
            throw new \RuntimeException('No se pudo insertar la cabecera del comprobante.');
        }

        return $cabecera;
    }

    public function updateCabecera(string $codPedido, array $attributes): bool
    {
        $attributes = $this->schemaBootstrap->filterAttributes($this->cabeceraTable(), $attributes);
        $current = $this->pedidoReadRepository->findCabeceraByCodPedido($codPedido);

        if ($current === null) {
            return false;
        }

        $merged = array_merge($current->getAttributes(), $attributes);

        return $this->pedidoWriteRepository->replaceCabecera($codPedido, $merged);
    }

    public function updateEstado(string $codPedido, int $estado): bool
    {
        return $this->updateCabecera($codPedido, ['estado' => $estado]);
    }

    public function deleteFisicoCabecera(string $codPedido): int
    {
        return $this->pedidoWriteRepository->deleteFisicoCabecera($codPedido);
    }

    public function insertPresupuestoCierre(array $attributes): PqPedidoswebPresupuestoCierre
    {
        return PqPedidoswebPresupuestoCierre::query()->create($attributes);
    }
}
