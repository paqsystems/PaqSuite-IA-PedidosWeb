<?php

namespace App\Services\PedidosWeb;

use App\Exceptions\PedidosWebBusinessException;
use App\Models\PqPedidoswebCliente;
use App\Models\User;
use App\Repositories\Sp\PedidosWebSpCabeceraInicialRepository;
use App\Repositories\Sp\PedidosWebSpCargaCatalogoRepository;
use App\Services\Visibility\PedidosWebVisibilityGuard;
use App\Support\LeyendaCabeceraLimits;
final class CabeceraInicialService
{
    public function __construct(
        private readonly PedidosWebVisibilityGuard $visibilityGuard,
        private readonly PedidosWebParameterService $parameterService,
        private readonly PedidosWebSpCargaCatalogoRepository $cargaCatalogoRepository,
        private readonly PedidosWebSpCabeceraInicialRepository $cabeceraInicialRepository,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function buildForCliente(string $codCliente, User $user): array
    {
        $this->visibilityGuard->ensureCodClienteVisible($user, $codCliente);

        $clienteRow = $this->cabeceraInicialRepository->getClienteForCabeceraInicial($codCliente);

        if ($clienteRow === null) {
            throw new PedidosWebBusinessException(4000, 'business.clienteNotFound', 404);
        }

        $listaCod = $clienteRow['lista_cod_lista'] ?? null;
        if ($listaCod === null || (int) $listaCod <= 0) {
            throw new PedidosWebBusinessException(2000, 'business.listaPreciosNoConfigurada', 422);
        }

        $clienteLeyendas = (object) [
            'leyenda_1' => $clienteRow['leyenda_1'] ?? null,
            'leyenda_2' => $clienteRow['leyenda_2'] ?? null,
            'leyenda_3' => $clienteRow['leyenda_3'] ?? null,
            'leyenda_4' => $clienteRow['leyenda_4'] ?? null,
            'leyenda_5' => $clienteRow['leyenda_5'] ?? null,
        ];

        $catalogos = $this->buildCatalogos($codCliente);
        $codPerfil = $this->resolveCodPerfilInicial(
            $this->parameterService->getCodPerfilPedidos(),
            $catalogos['perfiles'] ?? [],
        );

        $idDe = $clienteRow['id_de_habitual'];
        if ($idDe !== null && (int) $idDe <= 0) {
            $idDe = null;
        }

        return [
            'cabecera' => [
                'cod_cliente' => (string) $clienteRow['cod_client'],
                'razon_soci' => $this->resolveRazonSocialFromParts(
                    (string) $clienteRow['razon_soci'],
                    (string) $clienteRow['nombre'],
                ),
                'cod_vended' => $clienteRow['cod_vended'],
                'vendedor_nombre' => (string) $clienteRow['vendedor_nombre'],
                'cod_condvta' => (int) $clienteRow['cod_condvta'],
                'cod_transpor' => $clienteRow['cod_transpor'],
                'id_de' => $idDe,
                'direccion_entrega' => (string) $clienteRow['direccion_habitual'],
                'expreso' => $clienteRow['expreso'],
                'expreso_dire' => $clienteRow['expreso_dire'],
                'nivel' => (int) $clienteRow['nivel'],
                'lista_precios' => (int) $listaCod,
                'lista_precios_descripcion' => (string) $clienteRow['lista_descripcion'],
                'moneda' => (int) $clienteRow['lista_moneda'],
                'incluye_iva' => (bool) $clienteRow['lista_incluye_iva'],
                'bonif_1' => (float) $clienteRow['bonificacion'],
                'bonif_2' => 0.0,
                'bonif_3' => 0.0,
                'descuento' => 0.0,
                'observaciones' => '',
                'cod_perfil' => $codPerfil,
                'leyenda_1' => $this->resolveLeyendaCliente($clienteLeyendas, 1),
                'leyenda_2' => $this->resolveLeyendaCliente($clienteLeyendas, 2),
                'leyenda_3' => $this->resolveLeyendaCliente($clienteLeyendas, 3),
                'leyenda_4' => $this->resolveLeyendaCliente($clienteLeyendas, 4),
                'leyenda_5' => $this->resolveLeyendaCliente($clienteLeyendas, 5),
                'fecha_entrega' => null,
            ],
            'catalogos' => $catalogos,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function mapCabeceraFromPedido(PqPedidoswebCliente $cliente, object $pedido): array
    {
        return [
            'cod_cliente' => (string) $pedido->cod_cliente,
            'razon_soci' => $this->resolveRazonSocial($cliente),
            'cod_vended' => $pedido->cod_vended,
            'vendedor_nombre' => (string) ($pedido->vendedor?->nombre ?? $cliente->vendedor?->nombre ?? ''),
            'cod_condvta' => (int) ($pedido->cod_condvta ?? 0),
            'cod_transpor' => $pedido->cod_transpor,
            'id_de' => $pedido->id_de,
            'expreso' => $pedido->expreso,
            'expreso_dire' => $pedido->expreso_dire,
            'nivel' => (int) ($pedido->nivel ?? 0),
            'lista_precios' => $pedido->lista_precios,
            'lista_precios_descripcion' => (string) ($pedido->listaPrecios?->descripcion ?? ''),
            'moneda' => (int) ($pedido->moneda ?? 1),
            'incluye_iva' => (bool) ($pedido->incluye_iva ?? false),
            'bonif_1' => (float) ($pedido->bonif_1 ?? 0),
            'bonif_2' => (float) ($pedido->bonif_2 ?? 0),
            'bonif_3' => (float) ($pedido->bonif_3 ?? 0),
            'descuento' => (float) ($pedido->descuento ?? 0),
            'observaciones' => $pedido->observaciones,
            'cod_perfil' => $pedido->cod_perfil,
            'leyenda_1' => LeyendaCabeceraLimits::recortarLeyendaCabecera($pedido->leyenda_1),
            'leyenda_2' => LeyendaCabeceraLimits::recortarLeyendaCabecera($pedido->leyenda_2),
            'leyenda_3' => LeyendaCabeceraLimits::recortarLeyendaCabecera($pedido->leyenda_3),
            'leyenda_4' => LeyendaCabeceraLimits::recortarLeyendaCabecera($pedido->leyenda_4),
            'leyenda_5' => LeyendaCabeceraLimits::recortarLeyendaCabecera($pedido->leyenda_5),
            'fecha_entrega' => optional($pedido->fecha_entrega)?->toIso8601String(),
        ];
    }

    /**
     * @return array<string, list<array<string, mixed>>>
     */
    public function catalogosForCliente(string $codCliente): array
    {
        return $this->buildCatalogos($codCliente);
    }

    /**
     * @return list<array{cod_perfil: string, descripcion: string}>
     */
    public function listPerfiles(): array
    {
        return $this->cargaCatalogoRepository->listPerfiles();
    }

    /**
     * @return list<array{codigo: int, descripcion: string}>
     */
    public function listCondicionesVenta(): array
    {
        return $this->cargaCatalogoRepository->listCondicionesVenta();
    }

    /**
     * @return list<array{codigo: string, descripcion: string}>
     */
    public function listTransportes(): array
    {
        return $this->cargaCatalogoRepository->listTransportes();
    }

    /**
     * @return list<array{cod_lista: int, descripcion: string, moneda: int, incluye_iva: bool}>
     */
    public function listListasPrecios(): array
    {
        return $this->cargaCatalogoRepository->listListasPrecios();
    }

    /**
     * @return list<array{id_de: int, direccion: string, localidad: string, habitual: bool}>
     */
    public function listDireccionesEntrega(string $codCliente): array
    {
        return $this->cargaCatalogoRepository->listDireccionesEntrega($codCliente);
    }

    /**
     * @return array<string, list<array<string, mixed>>>
     */
    private function buildCatalogos(string $codCliente): array
    {
        return [
            'condicionesVenta' => $this->listCondicionesVenta(),
            'transportes' => $this->listTransportes(),
            'listasPrecios' => $this->listListasPrecios(),
            'direccionesEntrega' => $this->listDireccionesEntrega($codCliente),
            'perfiles' => $this->listPerfiles(),
        ];
    }

    private function resolveLeyendaCliente(object $cliente, int $numero): ?string
    {
        if (! $this->parameterService->getClienteLeyendaInicializa($numero)) {
            return null;
        }

        $attribute = "leyenda_{$numero}";
        $valor = LeyendaCabeceraLimits::recortarLeyendaCabecera($cliente->{$attribute} ?? null);

        return $valor;
    }

    /**
     * @param  list<array{cod_perfil: string, descripcion: string}>  $perfiles
     */
    private function resolveCodPerfilInicial(string $codPerfilParam, array $perfiles): ?string
    {
        $codPerfil = trim($codPerfilParam);

        if ($codPerfil === '' || $codPerfil === '0') {
            return null;
        }

        foreach ($perfiles as $perfil) {
            if ((string) ($perfil['cod_perfil'] ?? '') === $codPerfil) {
                return $codPerfil;
            }
        }

        return null;
    }

    private function resolveRazonSocial(PqPedidoswebCliente $cliente): string
    {
        return $this->resolveRazonSocialFromParts(
            (string) ($cliente->razon_soci ?? ''),
            (string) ($cliente->nombre ?? ''),
        );
    }

    private function resolveRazonSocialFromParts(string $razonSoci, string $nombre): string
    {
        $razon = trim($razonSoci);
        if ($razon !== '') {
            return $razon;
        }

        return trim($nombre);
    }
}
