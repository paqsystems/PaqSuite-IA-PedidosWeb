<?php

namespace App\Repositories\PedidosWeb;

use App\Contracts\PedidosWeb\ClienteRepositoryInterface;
use App\Models\PqPedidoswebCliente;
use App\Repositories\Sp\PedidosWebSpClienteRepository;

final class ClienteRepository implements ClienteRepositoryInterface
{
    public function __construct(
        private readonly PedidosWebSpClienteRepository $clienteSpRepository,
    ) {}

    public function findByCodClient(string $codClient): ?PqPedidoswebCliente
    {
        return $this->clienteSpRepository->findByCodClient($codClient);
    }

    public function findConDirecciones(string $codClient): ?PqPedidoswebCliente
    {
        $cliente = $this->clienteSpRepository->findByCodClient($codClient);
        if ($cliente === null) {
            return null;
        }

        $cliente->setRelation(
            'direccionesEntrega',
            $this->clienteSpRepository->listDireccionesEntrega($codClient),
        );

        return $cliente;
    }
}