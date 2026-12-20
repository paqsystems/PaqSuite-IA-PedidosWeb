<?php

namespace App\Services\PedidosWeb\Integracion\Transacciones\Repositories;

use App\Repositories\Sp\PedidosWebSpIntegracionTransaccionRepository;
use App\Services\PedidosWeb\Integracion\Transacciones\IntegracionTransaccionLoteContext;

/**
 * Fachada de compatibilidad — ejecuta contratos SP vía {@see PedidosWebSpIntegracionTransaccionRepository}.
 */
final class TransaccionSpRepository
{
    private readonly PedidosWebSpIntegracionTransaccionRepository $inner;

    public function __construct(?PedidosWebSpIntegracionTransaccionRepository $inner = null)
    {
        $this->inner = $inner ?? app(PedidosWebSpIntegracionTransaccionRepository::class);
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array{status: string, clave: string|null, error_code: string|null}
     */
    public function apply(
        string $procedure,
        IntegracionTransaccionLoteContext $context,
        array $item,
    ): array {
        return $this->inner->apply($procedure, $context, $item);
    }

    /**
     * @return array<int, array{status: string, clave: string|null, error_code: string|null}>
     */
    public function finalize(
        string $procedure,
        IntegracionTransaccionLoteContext $context,
    ): array {
        return $this->inner->finalize($procedure, $context);
    }
}