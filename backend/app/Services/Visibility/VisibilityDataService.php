<?php

namespace App\Services\Visibility;

use App\Models\User;
use App\Repositories\Sp\PedidosWebSpVisibilityDataRepository;

final class VisibilityDataService
{
    public function __construct(
        private readonly PedidosWebSpVisibilityDataRepository $visibilityDataRepository,
    ) {}

    /**
     * @return array<int, array<string, mixed>>
     */
    public function listVisibleClients(User $user): array
    {
        return $this->visibilityDataRepository->listVisibleClients($user);
    }

    /**
     * @return array<string, mixed>
     */
    public function findVisibleClient(User $user, string $codCliente): array
    {
        return $this->visibilityDataRepository->findVisibleClient($user, $codCliente);
    }

    /**
     * @return array<string, mixed>
     */
    public function findVisibleComprobante(User $user, string $comprobanteId): array
    {
        return $this->visibilityDataRepository->findVisibleComprobante($user, $comprobanteId);
    }

    /**
     * @return array<string, mixed>
     */
    public function buildDashboardResumen(User $user): array
    {
        return $this->visibilityDataRepository->buildDashboardResumen($user);
    }
}