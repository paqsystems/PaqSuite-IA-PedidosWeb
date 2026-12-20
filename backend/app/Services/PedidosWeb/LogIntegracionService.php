<?php

namespace App\Services\PedidosWeb;

use App\Repositories\Sp\PedidosWebSpLogIntegracionRepository;

final class LogIntegracionService
{
    public function __construct(
        private readonly PedidosWebSpLogIntegracionRepository $logIntegracionRepository,
    ) {}

    /**
     * @param  array<string, mixed>|null  $payload
     */
    public function registrar(
        string $tipo,
        string $severidad,
        string $origen,
        string $mensaje,
        ?array $payload = null,
        bool $procesado = false
    ): void {
        $this->logIntegracionRepository->insert(
            $tipo,
            $severidad,
            $origen,
            $mensaje,
            $payload,
            $procesado,
        );
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function listar(array $filters): array
    {
        $pageData = $this->logIntegracionRepository->listPaginated($filters);

        return [
            'items' => $pageData['items'],
            'page' => $pageData['page'],
            'page_size' => $pageData['page_size'],
            'total' => $pageData['total'],
            'total_pages' => $pageData['total_pages'],
            'metadata' => [
                'fecha_proceso' => now()->toIso8601String(),
            ],
        ];
    }
}