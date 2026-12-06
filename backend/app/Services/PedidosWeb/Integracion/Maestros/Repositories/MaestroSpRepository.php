<?php

namespace App\Services\PedidosWeb\Integracion\Maestros\Repositories;

use App\Repositories\Sp\PedidosWebSpIntegracionMaestroRepository;
use App\Services\PedidosWeb\Integracion\Maestros\IntegracionMaestroLoteContext;

/**
 * Fachada de compatibilidad — ejecuta contratos SP vía {@see PedidosWebSpIntegracionMaestroRepository}.
 */
final class MaestroSpRepository
{
    private readonly PedidosWebSpIntegracionMaestroRepository $inner;

    public function __construct(?PedidosWebSpIntegracionMaestroRepository $inner = null)
    {
        $this->inner = $inner ?? app(PedidosWebSpIntegracionMaestroRepository::class);
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array{status: string, clave: string|null, error_code: string|null, operation: string}
     */
    public function apply(
        string $procedure,
        IntegracionMaestroLoteContext $context,
        array $item,
    ): array {
        return $this->inner->apply($procedure, $context, $item);
    }

    /**
     * @return array<int, array{status: string, clave: string|null, error_code: string|null, operation: string}>
     */
    public function finalize(
        string $procedure,
        IntegracionMaestroLoteContext $context,
    ): array {
        return $this->inner->finalize($procedure, $context);
    }
}