<?php

namespace App\Services\PedidosWeb;

use App\Exceptions\PedidosWebBusinessException;
use App\Repositories\Sp\PedidosWebSpGrabacionValidacionRepository;
use Illuminate\Support\Facades\Schema;

final class ComprobanteGrabacionValidator
{
    public function __construct(
        private readonly PedidosWebParameterService $parameterService,
        private readonly PedidosWebSpGrabacionValidacionRepository $grabacionValidacionRepository,
    ) {}

    /**
     * @param  array<string, mixed>  $cabeceraPayload
     * @param  list<array<string, mixed>>  $renglonesPayload
     */
    public function assertComprobanteGrabable(array $cabeceraPayload, array $renglonesPayload): void
    {
        $errores = $this->collectComprobanteGrabableErrors($cabeceraPayload, $renglonesPayload);

        if ($errores === []) {
            return;
        }

        throw new PedidosWebBusinessException(2000, $errores[0], 422);
    }

    /**
     * @param  array<string, mixed>  $cabeceraPayload
     * @param  list<array<string, mixed>>  $renglonesPayload
     * @return list<string>
     */
    public function collectComprobanteGrabableErrors(array $cabeceraPayload, array $renglonesPayload): array
    {
        $errores = [];
        $codCliente = trim((string) ($cabeceraPayload['cod_cliente'] ?? ''));
        $codVended = trim((string) ($cabeceraPayload['cod_vended'] ?? ''));
        $codPerfil = trim((string) ($cabeceraPayload['cod_perfil'] ?? ''));
        $codCondvta = (int) ($cabeceraPayload['cod_condvta'] ?? 0);
        $codTranspor = trim((string) ($cabeceraPayload['cod_transpor'] ?? ''));
        $idDe = (int) ($cabeceraPayload['id_de'] ?? 0);
        $codLista = (int) ($cabeceraPayload['lista_precios'] ?? 0);

        if ($codCliente === '') {
            $errores[] = 'business.clienteRequerido';
        }

        if ($codVended === '') {
            $errores[] = 'business.vendedorRequerido';
        }

        if ($codPerfil === '') {
            $errores[] = 'business.perfilRequerido';
        }

        if ($codCondvta <= 0) {
            $errores[] = 'business.condicionVentaRequerida';
        }

        if ($codTranspor === '') {
            $errores[] = 'business.transporteRequerido';
        }

        if ($idDe <= 0) {
            $errores[] = 'business.direccionEntregaRequerida';
        }

        if ($codLista <= 0) {
            $errores[] = 'business.listaPreciosRequerida';
        }

        $refs = $this->grabacionValidacionRepository->checkCabeceraReferencias(
            $codCliente,
            $codVended,
            $codPerfil,
            $codCondvta,
            $codTranspor,
            $idDe,
            $codLista,
        );

        if ($refs !== null) {
            if ($codCliente !== '' && Schema::hasTable('pq_pedidosweb_clientes')) {
                if (! $refs->cliente_exists) {
                    $errores[] = 'business.clienteNotFound';
                } elseif (! $refs->cliente_habilitado) {
                    $errores[] = 'business.clienteInhabilitado';
                }
            }

            if ($codVended !== '' && Schema::hasTable('pq_pedidosweb_vendedores') && ! $refs->vendedor_exists) {
                $errores[] = 'business.vendedorInvalido';
            }

            if ($codPerfil !== '' && Schema::hasTable('pq_pedidosweb_perfil') && ! $refs->perfil_exists) {
                $errores[] = 'business.perfilInvalido';
            }

            if ($codCondvta > 0 && Schema::hasTable('pq_pedidosweb_condventa') && ! $refs->condventa_exists) {
                $errores[] = 'business.condicionVentaInvalida';
            }

            if ($codTranspor !== '' && Schema::hasTable('pq_pedidosweb_transportes') && ! $refs->transporte_exists) {
                $errores[] = 'business.transporteInvalido';
            }

            if ($idDe > 0 && $codCliente !== '' && Schema::hasTable('pq_pedidosweb_clientesde') && ! $refs->direccion_exists) {
                $errores[] = 'business.direccionEntregaInvalida';
            }

            if ($codLista > 0 && Schema::hasTable('pq_pedidosweb_listaprecios') && ! $refs->lista_exists) {
                $errores[] = 'business.listaPreciosInvalida';
            }
        }

        $this->collectNivelErrors($cabeceraPayload, $errores);
        $this->collectRenglonesGrabablesErrors($renglonesPayload, $errores);
        $this->collectPreciosRenglonesErrors($renglonesPayload, $errores);

        return array_values(array_unique($errores));
    }

    /**
     * @param  array<string, mixed>  $cabeceraPayload
     * @param  list<string>  $errores
     */
    private function collectNivelErrors(array $cabeceraPayload, array &$errores): void
    {
        if (! $this->parameterService->getNivelExtremo()) {
            return;
        }

        $nivel = (int) ($cabeceraPayload['nivel'] ?? 0);

        if (! in_array($nivel, [0, 100], true)) {
            $errores[] = 'business.nivelExtremoInvalido';
        }
    }

    /**
     * @param  list<array<string, mixed>>  $renglonesPayload
     * @param  list<string>  $errores
     */
    private function collectRenglonesGrabablesErrors(array $renglonesPayload, array &$errores): void
    {
        $renglonesActivos = array_values(array_filter(
            $renglonesPayload,
            static fn (array $renglon): bool => trim((string) ($renglon['cod_articulo'] ?? $renglon['codArticulo'] ?? '')) !== ''
        ));

        if ($renglonesActivos === []) {
            $errores[] = 'business.sinRenglones';
        }
    }

    /**
     * @param  list<array<string, mixed>>  $renglonesPayload
     * @param  list<string>  $errores
     */
    private function collectPreciosRenglonesErrors(array $renglonesPayload, array &$errores): void
    {
        if ($this->parameterService->getArticuloPrecioCero() || $this->parameterService->getArticulosSinPrecio()) {
            return;
        }

        foreach ($renglonesPayload as $renglon) {
            $codArticulo = trim((string) ($renglon['cod_articulo'] ?? $renglon['codArticulo'] ?? ''));

            if ($codArticulo === '') {
                continue;
            }

            $precio = (float) ($renglon['precio'] ?? 0);

            if ($precio <= 0) {
                $errores[] = 'business.precioCeroNoPermitido';
            }
        }
    }
}