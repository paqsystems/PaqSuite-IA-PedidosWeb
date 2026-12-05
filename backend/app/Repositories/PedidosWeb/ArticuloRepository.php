<?php

namespace App\Repositories\PedidosWeb;

use App\Contracts\PedidosWeb\ArticuloRepositoryInterface;
use App\Models\PqPedidoswebArticulo;
use App\Models\PqPedidoswebDescuentoCantidad;
use App\Models\PqPedidoswebListaPreciosArticulo;
use App\Models\PqPedidoswebStock;
use App\Repositories\Sp\PedidosWebSpArticuloRepository;

final class ArticuloRepository implements ArticuloRepositoryInterface
{
    public function __construct(
        private readonly PedidosWebSpArticuloRepository $articuloSpRepository,
    ) {}

    public function findByCodigo(string $codigo): ?PqPedidoswebArticulo
    {
        return $this->articuloSpRepository->findByCodigo($codigo);
    }

    public function findPrecioLista(int $codLista, string $codArticulo): ?PqPedidoswebListaPreciosArticulo
    {
        return $this->articuloSpRepository->findPrecioLista($codLista, $codArticulo);
    }

    public function findStock(string $codArticulo): ?PqPedidoswebStock
    {
        return $this->articuloSpRepository->findStock($codArticulo);
    }

    public function findDescuentoCantidad(string $codArticulo, float $cantidad): ?PqPedidoswebDescuentoCantidad
    {
        return $this->articuloSpRepository->findDescuentoCantidad($codArticulo, $cantidad);
    }
}