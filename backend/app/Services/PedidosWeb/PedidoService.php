<?php

namespace App\Services\PedidosWeb;

use App\Contracts\PedidosWeb\PedidoDetalleRepositoryInterface;
use App\Contracts\PedidosWeb\PedidoRepositoryInterface;
use App\Exceptions\PedidosWebBusinessException;
use App\Exceptions\PedidosWebBusinessValidationException;
use App\Models\PqPedidoswebArticulo;
use App\Models\PqPedidoswebCliente;
use App\Models\PqPedidoswebPedidoCabecera;
use App\Models\PqPedidoswebPedidoDetalle;
use App\Models\User;
use App\Support\LeyendaCabeceraLimits;
use App\Support\SqlSchemaPresence;
use App\Support\SqlServerIsolation;
use App\Services\Auth\CommercialProfileResolver;
use App\Services\Visibility\PedidosWebVisibilityGuard;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class PedidoService
{
    public function __construct(
        private readonly PedidoRepositoryInterface $pedidoRepository,
        private readonly PedidoDetalleRepositoryInterface $pedidoDetalleRepository,
        private readonly PedidosWebParameterService $parameterService,
        private readonly CalculoTotalesService $calculoTotalesService,
        private readonly ComprobanteCopiaService $comprobanteCopiaService,
        private readonly PresupuestoCierreService $presupuestoCierreService,
        private readonly ComprobanteMailService $comprobanteMailService,
        private readonly PedidosWebVisibilityGuard $pedidosWebVisibilityGuard,
        private readonly CommercialProfileResolver $commercialProfileResolver,
        private readonly PedidosWebSchemaBootstrap $schemaBootstrap,
        private readonly CabeceraInicialService $cabeceraInicialService,
        private readonly ComprobanteGrabacionValidator $comprobanteGrabacionValidator,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function grabarComprobante(array $payload, User $user): array
    {
        $this->ensureClientSchema();

        $accionGrabacion = (string) ($payload['accionGrabacion'] ?? '');
        $cabeceraPayload = LeyendaCabeceraLimits::recortarLeyendasEnMapa((array) ($payload['cabecera'] ?? []));
        $renglonesPayload = (array) ($payload['renglones'] ?? []);

        if (! in_array($accionGrabacion, ['pedido', 'presupuesto'], true)) {
            throw new PedidosWebBusinessException(2000, 'business.accionGrabacionInvalida', 422);
        }

        $this->assertVisibleWritePayload($user, $payload);
        $renglonesPayload = $this->materializeCantidadesRenglones($renglonesPayload);
        $this->assertGrabacionValidaOrThrow($user, $cabeceraPayload, $renglonesPayload);

        $bonificacionNetaCabecera = $this->calculoTotalesService->resolveBonificacionNetaCabecera($cabeceraPayload);
        $cabeceraPayload['descuento'] = $bonificacionNetaCabecera;
        $calculo = $this->calculoTotalesService->calcular($renglonesPayload, $bonificacionNetaCabecera);
        $codPedidoOrigen = $this->nullableString($payload['cod_pedido_origen'] ?? null);
        $codPresupuestoOrigen = $this->nullableString($payload['cod_presupuesto_origen'] ?? null);
        $codComprobanteOrigenCopia = $this->nullableString($payload['cod_comprobante_origen_copia'] ?? null);
        $codComprobante = $this->nullableString($payload['cod_pedido'] ?? null);
        $mailEnviado = false;

        /** @var array<string, mixed> $result */
        $result = SqlServerIsolation::transaction(function () use (
            $accionGrabacion,
            $cabeceraPayload,
            $calculo,
            $codComprobante,
            $codPedidoOrigen,
            $codPresupuestoOrigen,
            $codComprobanteOrigenCopia,
            $payload,
            $user,
            &$mailEnviado
        ): array {
            if ($accionGrabacion === 'pedido' && $codPresupuestoOrigen !== null) {
                $result = $this->convertirPresupuestoAPedido(
                    $codPresupuestoOrigen,
                    $cabeceraPayload,
                    $calculo['renglones'],
                    (float) $calculo['total'],
                    (float) $calculo['totalIva'],
                    $user
                );
                $mailEnviado = $this->sendMailForResult($result, 'pedido', 'ingresado', $user);

                return [...$result, 'mailEnviado' => $mailEnviado];
            }

            if ($accionGrabacion === 'presupuesto' && $codPedidoOrigen !== null) {
                $result = $this->convertirPedidoAPresupuesto(
                    $codPedidoOrigen,
                    $cabeceraPayload,
                    $calculo['renglones'],
                    (float) $calculo['total'],
                    (float) $calculo['totalIva'],
                    $user
                );
                $mailEnviado = $this->sendMailForResult($result, 'presupuesto', 'ingresado', $user);

                return [...$result, 'mailEnviado' => $mailEnviado];
            }

            $estadoObjetivo = $accionGrabacion === 'pedido' ? 0 : 99;
            $accionComprobante = $codComprobante === null ? 'ingresado' : 'modificado';
            $extraAttributes = [];

            if ($codComprobante === null && $codComprobanteOrigenCopia !== null) {
                $extraAttributes['origen_comprobante'] = 'copia';
                $extraAttributes['cod_pedido_origen'] = $codComprobanteOrigenCopia;
            }

            $cabecera = $this->upsertComprobante(
                $codComprobante,
                $cabeceraPayload,
                $calculo['renglones'],
                (float) $calculo['total'],
                (float) $calculo['totalIva'],
                $estadoObjetivo,
                $accionGrabacion,
                $user,
                $extraAttributes
            );

            $this->syncClienteLeyendasSiDirty($cabeceraPayload, (array) ($payload['leyendas_dirty'] ?? []));

            $mailEnviado = $this->comprobanteMailService->enviarComprobante(
                $cabecera,
                $calculo['renglones'],
                $accionGrabacion,
                $accionComprobante,
                $user
            );

            return [
                'cod_pedido' => (string) $cabecera->cod_pedido,
                'estado' => (int) $cabecera->estado,
                'nro_visible' => (int) ($cabecera->nro_visible ?? 0),
                'total' => (float) $cabecera->total,
                'total_iva' => (float) $cabecera->total_iva,
                'guidSufijo' => strtoupper(substr((string) $cabecera->cod_pedido, -6)),
                'mailEnviado' => $mailEnviado,
            ];
        });

        return $result;
    }

    public function eliminarPedido(string $codPedido, User $user): void
    {
        if ($this->parameterService->getNoEliminaPedido()) {
            throw new PedidosWebBusinessException(2000, 'business.eliminacionDeshabilitada', 422);
        }

        $pedido = $this->pedidosWebVisibilityGuard->ensureComprobanteVisible($user, $codPedido, true);

        if ((int) $pedido->estado !== 0) {
            throw new PedidosWebBusinessException(2000, 'business.onlyEstadoCeroDelete', 422);
        }

        SqlServerIsolation::transaction(function () use ($codPedido): void {
            $this->pedidoDetalleRepository->deleteByCodPedido($codPedido);
            $this->pedidoRepository->deleteFisicoCabecera($codPedido);
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function iniciarEdicion(string $codPedido, User $user): array
    {
        return SqlServerIsolation::transaction(function () use ($codPedido, $user): array {
            $this->pedidosWebVisibilityGuard->ensureComprobanteVisible($user, $codPedido);
            $pedido = $this->pedidoRepository->findByCodPedido($codPedido, true);

            if ($pedido === null) {
                throw new PedidosWebBusinessException(4000, 'business.notFound', 404);
            }

            if ((int) $pedido->estado === -1 && $this->hasEdicionActiva($pedido, $user)) {
                throw new PedidosWebBusinessException(4000, 'business.edicionEnCurso', 409);
            }

            if (! in_array((int) $pedido->estado, [0, -1], true)) {
                throw new PedidosWebBusinessException(2000, 'business.estadoNoEditable', 422);
            }

            $timestamp = now()->format('Ymd H:i:s');

            $this->pedidoRepository->updateCabecera($codPedido, [
                'estado' => -1,
                'cod_usuario_web' => $user->codigo,
                'fechahora_inicio_proceso' => $timestamp,
                'fechahora_ultima_actividad' => $timestamp,
                'fecha_modif' => $timestamp,
                'usuario_modificacion' => $user->codigo,
            ]);

            return [
                'cod_pedido' => $codPedido,
                'estado' => -1,
                'fechahora_ultima_actividad' => $timestamp,
            ];
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function touchActividad(string $codPedido, User $user): array
    {
        $this->pedidosWebVisibilityGuard->ensureComprobanteVisible($user, $codPedido);
        $pedido = $this->pedidoRepository->findByCodPedido($codPedido, true);

        if ($pedido === null) {
            throw new PedidosWebBusinessException(4000, 'business.notFound', 404);
        }

        if ((int) $pedido->estado !== -1) {
            throw new PedidosWebBusinessException(2000, 'business.touchOnlyForEstadoMenosUno', 422);
        }

        $timestamp = now()->format('Ymd H:i:s');

        $this->pedidoRepository->updateCabecera($codPedido, [
            'fechahora_ultima_actividad' => $timestamp,
            'fecha_modif' => $timestamp,
            'usuario_modificacion' => $user->codigo,
        ]);

        return [
            'cod_pedido' => $codPedido,
            'fechahora_ultima_actividad' => $timestamp,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function cancelarEdicion(string $codPedido, User $user): array
    {
        $this->pedidosWebVisibilityGuard->ensureComprobanteVisible($user, $codPedido);
        $pedido = $this->pedidoRepository->findByCodPedido($codPedido, true);

        if ($pedido === null) {
            throw new PedidosWebBusinessException(4000, 'business.notFound', 404);
        }

        if ((int) $pedido->estado !== -1) {
            throw new PedidosWebBusinessException(2000, 'business.cancelOnlyForEstadoMenosUno', 422);
        }

        $timestamp = now()->format('Ymd H:i:s');

        $this->pedidoRepository->updateCabecera($codPedido, [
            'estado' => 0,
            'fecha_modif' => $timestamp,
            'usuario_modificacion' => $user->codigo,
        ]);

        return [
            'cod_pedido' => $codPedido,
            'estado' => 0,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function getComprobante(string $codPedido, User $user): array
    {
        $this->pedidosWebVisibilityGuard->ensureComprobanteVisible($user, $codPedido);
        $pedido = $this->pedidoRepository->findWithDetalle($codPedido);

        if ($pedido === null) {
            throw new PedidosWebBusinessException(4000, 'business.notFound', 404);
        }

        $pedido->loadMissing(['cliente', 'cliente.vendedor', 'vendedor', 'listaPrecios', 'condicionVenta', 'transporte']);
        $cliente = $pedido->cliente;
        $articulosMeta = $this->resolveArticulosMeta($pedido->detalles);

        return [
            'cabecera' => [
                'cod_pedido' => (string) $pedido->cod_pedido,
                'cod_cliente' => (string) $pedido->cod_cliente,
                'estado' => (int) $pedido->estado,
                'fecha' => optional($pedido->fecha)?->toIso8601String(),
                'nro_visible' => (int) ($pedido->nro_visible ?? 0),
                'total' => (float) $pedido->total,
                'total_iva' => (float) $pedido->total_iva,
                ...($cliente !== null
                    ? $this->cabeceraInicialService->mapCabeceraFromPedido($cliente, $pedido)
                    : []),
            ],
            'catalogos' => $cliente !== null
                ? $this->cabeceraInicialService->catalogosForCliente((string) $pedido->cod_cliente)
                : [],
            'detalle' => $pedido->detalles
                ->map(fn ($row): array => [
                    'renglon' => (int) $row->renglon,
                    'cod_articulo' => (string) $row->cod_articulo,
                    'descripcion_articulo' => $this->resolveDescripcionArticuloDetalle(
                        $row,
                        $articulosMeta['descripciones'],
                    ),
                    'cantidad' => (float) $row->cantidad,
                    'cantidad_venta' => (float) ($row->cantidad_venta ?? $row->cantidad),
                    'equivalencia_ventas' => $articulosMeta['equivalencias'][(string) $row->cod_articulo]
                        ?? CargaUnidadesVentaConverter::resolveEquivalenciaVentas(1),
                    'porc_bonif' => (float) $row->porc_bonif,
                    'precio' => (float) $row->precio,
                    'precio_neto' => (float) $row->precio_neto,
                    'porc_iva' => (float) $row->porc_iva,
                    'importe_total' => (float) $row->importe_total,
                ])
                ->values()
                ->all(),
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function copiarComprobante(array $payload, User $user): array
    {
        $codComprobanteOrigen = (string) ($payload['codComprobanteOrigen'] ?? $payload['cod_pedido_origen'] ?? '');
        $tipoDestino = (string) ($payload['tipoDestino'] ?? $payload['tipo_destino'] ?? 'pedido');

        if ($codComprobanteOrigen === '' || ! in_array($tipoDestino, ['pedido', 'presupuesto'], true)) {
            throw new PedidosWebBusinessException(2000, 'business.invalidCopyRequest', 422);
        }

        $this->pedidosWebVisibilityGuard->ensureComprobanteVisible($user, $codComprobanteOrigen);

        return [
            'borrador' => $this->comprobanteCopiaService->copiarBorrador($codComprobanteOrigen, $tipoDestino),
        ];
    }

    /**
     * @param  array<string, mixed>  $cabeceraPayload
     * @param  list<array<string, mixed>>  $renglones
     * @return array<string, mixed>
     */
    private function convertirPresupuestoAPedido(
        string $codPresupuestoOrigen,
        array $cabeceraPayload,
        array $renglones,
        float $total,
        float $totalIva,
        User $user
    ): array {
        $origen = $this->pedidoRepository->findByCodPedido($codPresupuestoOrigen, true);

        if ($origen === null || (int) $origen->estado !== 99) {
            throw new PedidosWebBusinessException(2000, 'business.presupuestoOrigenInvalido', 422);
        }

        $pedido = $this->upsertComprobante(
            null,
            $cabeceraPayload,
            $renglones,
            $total,
            $totalIva,
            0,
            'pedido',
            $user,
            [
                'origen_comprobante' => 'conversion_presupuesto_a_pedido',
                'cod_presupuesto_origen' => $codPresupuestoOrigen,
            ]
        );

        $this->presupuestoCierreService->cerrarPorConversion(
            $codPresupuestoOrigen,
            (string) $pedido->cod_pedido,
            $user
        );

        return [
            'cod_pedido' => (string) $pedido->cod_pedido,
            'estado' => (int) $pedido->estado,
            'nro_visible' => (int) ($pedido->nro_visible ?? 0),
            'total' => (float) $pedido->total,
            'total_iva' => (float) $pedido->total_iva,
            'guidSufijo' => strtoupper(substr((string) $pedido->cod_pedido, -6)),
            'cod_presupuesto_origen' => $codPresupuestoOrigen,
        ];
    }

    /**
     * @param  array<string, mixed>  $cabeceraPayload
     * @param  list<array<string, mixed>>  $renglones
     * @return array<string, mixed>
     */
    private function convertirPedidoAPresupuesto(
        string $codPedidoOrigen,
        array $cabeceraPayload,
        array $renglones,
        float $total,
        float $totalIva,
        User $user
    ): array {
        $origen = $this->pedidoRepository->findByCodPedido($codPedidoOrigen, true);

        if ($origen === null || (int) $origen->estado !== 0) {
            throw new PedidosWebBusinessException(2000, 'business.pedidoOrigenInvalido', 422);
        }

        $presupuesto = $this->upsertComprobante(
            null,
            $cabeceraPayload,
            $renglones,
            $total,
            $totalIva,
            99,
            'presupuesto',
            $user,
            [
                'origen_comprobante' => 'conversion_pedido_a_presupuesto',
                'cod_pedido_origen' => $codPedidoOrigen,
            ]
        );

        $this->pedidoDetalleRepository->deleteByCodPedido($codPedidoOrigen);
        $this->pedidoRepository->deleteFisicoCabecera($codPedidoOrigen);

        return [
            'cod_pedido' => (string) $presupuesto->cod_pedido,
            'estado' => (int) $presupuesto->estado,
            'nro_visible' => (int) ($presupuesto->nro_visible ?? 0),
            'total' => (float) $presupuesto->total,
            'total_iva' => (float) $presupuesto->total_iva,
            'guidSufijo' => strtoupper(substr((string) $presupuesto->cod_pedido, -6)),
            'cod_pedido_origen' => $codPedidoOrigen,
        ];
    }

    /**
     * @param  array<string, mixed>  $cabeceraPayload
     * @param  list<array<string, mixed>>  $renglones
     * @param  array<string, mixed>  $extraAttributes
     */
    private function upsertComprobante(
        ?string $codComprobante,
        array $cabeceraPayload,
        array $renglones,
        float $total,
        float $totalIva,
        int $estado,
        string $tipoComprobante,
        User $user,
        array $extraAttributes = []
    ): PqPedidoswebPedidoCabecera {
        if ($this->parameterService->getNoModificaPedido() && $codComprobante !== null) {
            throw new PedidosWebBusinessException(2000, 'business.modificacionDeshabilitada', 422);
        }

        $timestamp = now()->format('Ymd H:i:s');
        $codPedido = $codComprobante ?? (string) Str::uuid();
        $nroVisible = $codComprobante === null ? $this->nextNumeroVisible() : null;
        $isInsert = $codComprobante === null;

        if (! $isInsert) {
            $actual = $this->pedidoRepository->findByCodPedido($codPedido, true);

            if ($actual === null) {
                throw new PedidosWebBusinessException(4000, 'business.notFound', 404);
            }

            if (
                ($tipoComprobante === 'pedido' && ! in_array((int) $actual->estado, [0, -1], true))
                || ($tipoComprobante === 'presupuesto' && (int) $actual->estado !== 99)
            ) {
                throw new PedidosWebBusinessException(2000, 'business.estadoNoEditable', 422);
            }
        }

        $attributes = [
            'cod_pedido' => $codPedido,
            'cod_cliente' => (string) $cabeceraPayload['cod_cliente'],
            'fecha' => $timestamp,
            'nivel' => (int) ($cabeceraPayload['nivel'] ?? 0),
            'observaciones' => $cabeceraPayload['observaciones'] ?? null,
            'incluye_iva' => (bool) ($cabeceraPayload['incluye_iva'] ?? false),
            'moneda' => (int) ($cabeceraPayload['moneda'] ?? 1),
            'estado' => $estado,
            'cod_usuario_web' => $user->codigo,
            'fecha_modif' => $timestamp,
            'total' => $total,
            'total_iva' => $totalIva,
            'descuento' => (float) ($cabeceraPayload['descuento'] ?? 0),
            'bonif_1' => (float) ($cabeceraPayload['bonif_1'] ?? 0),
            'bonif_2' => (float) ($cabeceraPayload['bonif_2'] ?? 0),
            'bonif_3' => (float) ($cabeceraPayload['bonif_3'] ?? 0),
            'cod_vended' => $cabeceraPayload['cod_vended'] ?? null,
            'cod_condvta' => $cabeceraPayload['cod_condvta'] ?? null,
            'id_de' => $cabeceraPayload['id_de'] ?? null,
            'cod_transpor' => $cabeceraPayload['cod_transpor'] ?? null,
            'lista_precios' => $cabeceraPayload['lista_precios'] ?? null,
            'expreso' => $cabeceraPayload['expreso'] ?? null,
            'expreso_dire' => $cabeceraPayload['expreso_dire'] ?? null,
            'fecha_entrega' => $cabeceraPayload['fecha_entrega'] ?? null,
            'cod_perfil' => $cabeceraPayload['cod_perfil'] ?? null,
            'leyenda_1' => $cabeceraPayload['leyenda_1'] ?? null,
            'leyenda_2' => $cabeceraPayload['leyenda_2'] ?? null,
            'leyenda_3' => $cabeceraPayload['leyenda_3'] ?? null,
            'leyenda_4' => $cabeceraPayload['leyenda_4'] ?? null,
            'leyenda_5' => $cabeceraPayload['leyenda_5'] ?? null,
            'usuario_modificacion' => $user->codigo,
            ...$extraAttributes,
        ];

        if ($isInsert) {
            $attributes['fecha_creacion'] = $timestamp;
            $attributes['usuario_creacion'] = $user->codigo;
            $attributes['nro_visible'] = $nroVisible;
            // Talonario y número ERP los completa la integración externa a Tango.
            $attributes['tal_pedido_tango'] = null;
            $attributes['nro_pedido_tango'] = null;
            $cabecera = $this->pedidoRepository->insertCabecera($attributes);
        } else {
            $this->pedidoRepository->updateCabecera($codPedido, $attributes);
            $cabecera = $this->pedidoRepository->findByCodPedido($codPedido, true);
        }

        if ($cabecera === null) {
            throw new PedidosWebBusinessException(4000, 'business.notFound', 404);
        }

        $this->pedidoDetalleRepository->syncDetalle($codPedido, $renglones);

        return $this->reloadCabeceraConRelacionesMail($cabecera);
    }

    private function nextNumeroVisible(): int
    {
        return $this->pedidoRepository->allocateNextNumeroVisible();
    }

    private function reloadCabeceraConRelacionesMail(PqPedidoswebPedidoCabecera $cabecera): PqPedidoswebPedidoCabecera
    {
        $reloaded = $this->pedidoRepository->findWithDetalle((string) $cabecera->cod_pedido);

        if ($reloaded === null) {
            return $cabecera;
        }

        $reloaded->load([
            'cliente',
            'cliente.vendedor',
            'vendedor',
            'transporte',
            'listaPrecios',
            'condicionVenta',
        ]);

        return $reloaded;
    }

    private function hasEdicionActiva(PqPedidoswebPedidoCabecera $pedido, User $user): bool
    {
        $ultimaActividad = $pedido->fechahora_ultima_actividad;

        if ($ultimaActividad === null) {
            return false;
        }

        $minutosWeb = $this->parameterService->getMinutosWeb();
        $isWithinWindow = $ultimaActividad->copy()->addMinutes($minutosWeb)->isFuture();
        $isOtherUser = $pedido->cod_usuario_web !== null
            && (string) $pedido->cod_usuario_web !== (string) $user->codigo;

        return $isWithinWindow && $isOtherUser;
    }

    /**
     * @param  array<string, mixed>  $result
     */
    private function sendMailForResult(array $result, string $tipoComprobante, string $accionComprobante, User $user): bool
    {
        $codPedido = (string) ($result['cod_pedido'] ?? '');

        if ($codPedido === '') {
            return false;
        }

        $comprobante = $this->pedidoRepository->findWithDetalle($codPedido);

        if ($comprobante === null) {
            return false;
        }

        $detalle = $comprobante->detalles
            ->map(static fn ($row): array => [
                'cod_articulo' => (string) $row->cod_articulo,
                'descripcion_articulo' => (string) ($row->descripcion_articulo ?? ''),
                'cantidad' => (float) $row->cantidad,
                'cantidad_venta' => (float) ($row->cantidad_venta ?? $row->cantidad),
                'porc_bonif' => (float) $row->porc_bonif,
                'precio' => (float) $row->precio,
                'precio_neto' => (float) $row->precio_neto,
                'importe_neto' => (float) $row->importe_neto,
                'importe_total' => (float) $row->importe_total,
            ])
            ->values()
            ->all();

        return $this->comprobanteMailService->enviarComprobante(
            $comprobante,
            $detalle,
            $tipoComprobante,
            $accionComprobante,
            $user
        );
    }

    private function nullableString(mixed $value): ?string
    {
        $normalized = trim((string) $value);

        return $normalized !== '' ? $normalized : null;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function assertVisibleWritePayload(User $user, array $payload): void
    {
        $cabeceraPayload = (array) ($payload['cabecera'] ?? []);
        $this->pedidosWebVisibilityGuard->ensureCodClienteVisible(
            $user,
            (string) ($cabeceraPayload['cod_cliente'] ?? '')
        );

        $codComprobante = $this->nullableString($payload['cod_pedido'] ?? null);
        if ($codComprobante !== null) {
            $this->pedidosWebVisibilityGuard->ensureComprobanteVisible($user, $codComprobante);
        }

        $codPresupuestoOrigen = $this->nullableString($payload['cod_presupuesto_origen'] ?? null);
        if ($codPresupuestoOrigen !== null) {
            $this->pedidosWebVisibilityGuard->ensureComprobanteVisible($user, $codPresupuestoOrigen);
        }

        $codPedidoOrigen = $this->nullableString($payload['cod_pedido_origen'] ?? null);
        if ($codPedidoOrigen !== null) {
            $this->pedidosWebVisibilityGuard->ensureComprobanteVisible($user, $codPedidoOrigen);
        }

        $codComprobanteOrigenCopia = $this->nullableString($payload['cod_comprobante_origen_copia'] ?? null);
        if ($codComprobanteOrigenCopia !== null) {
            $this->pedidosWebVisibilityGuard->ensureComprobanteVisible($user, $codComprobanteOrigenCopia);
        }
    }

    /**
     * @param  array<string, mixed>  $cabeceraPayload
     * @param  list<array<string, mixed>>  $renglonesPayload
     */
    private function assertGrabacionValidaOrThrow(User $user, array $cabeceraPayload, array $renglonesPayload): void
    {
        $errores = array_merge(
            $this->comprobanteGrabacionValidator->collectComprobanteGrabableErrors($cabeceraPayload, $renglonesPayload),
            $this->collectModificaPermisosErrors($user, $cabeceraPayload, $renglonesPayload),
        );

        $errores = array_values(array_unique($errores));

        if ($errores !== []) {
            throw new PedidosWebBusinessValidationException(2000, $errores, 422);
        }
    }

    /**
     * @param  array<string, mixed>  $cabeceraPayload
     * @param  list<array<string, mixed>>  $renglonesPayload
     * @return list<string>
     */
    private function collectModificaPermisosErrors(User $user, array $cabeceraPayload, array $renglonesPayload): array
    {
        $functionalProfile = $this->resolveFunctionalProfile($user);
        $flags = $this->parameterService->resolveModificaFlags($functionalProfile);
        $errores = [];

        if (! ($flags['modificaPrecio'] && $flags['modificaBonArt'])) {
            foreach ($renglonesPayload as $renglon) {
                if (! $flags['modificaPrecio'] && (float) ($renglon['precio_modificado'] ?? 0) === 1.0) {
                    $errores[] = 'business.precioNoModificable';
                }

                if (! $flags['modificaBonArt'] && (float) ($renglon['porc_bonif_modificado'] ?? 0) === 1.0) {
                    $errores[] = 'business.bonificacionNoModificable';
                }
            }
        }

        if (! $flags['modificaBonCli'] && (float) ($cabeceraPayload['descuento_modificado'] ?? 0) === 1.0) {
            $errores[] = 'business.bonificacionClienteNoModificable';
        }

        if (! $flags['modificaListaPrec'] && filled($cabeceraPayload['lista_precios_modificada'] ?? null)) {
            $errores[] = 'business.listaPreciosNoModificable';
        }

        return array_values(array_unique($errores));
    }

    private function resolveFunctionalProfile(User $user): string
    {
        $commercialProfile = $this->commercialProfileResolver->resolveForUser($user);

        if ($commercialProfile['cliente'] !== null) {
            return 'cliente';
        }

        if ($commercialProfile['vendedor'] !== null) {
            return $commercialProfile['vendedor']->supervisor ? 'supervisor' : 'vendedor';
        }

        return 'vendedor';
    }

    private function ensureClientSchema(): void
    {
        $this->schemaBootstrap->ensureMvpSchema();
    }

    /**
     * Recalcula cantidad/cantidad_venta según CargaUnidadesVenta y equivalencia del artículo.
     *
     * @param  list<array<string, mixed>>  $renglonesPayload
     * @return list<array<string, mixed>>
     */
    private function materializeCantidadesRenglones(array $renglonesPayload): array
    {
        $cargaUnidadesVenta = $this->parameterService->getCargaUnidadesVenta();
        $equivalencias = $this->resolveEquivalenciasVentasPorCodigo($renglonesPayload);

        return array_map(static function (array $renglon) use ($cargaUnidadesVenta, $equivalencias): array {
            $codArticulo = trim((string) ($renglon['cod_articulo'] ?? $renglon['codArticulo'] ?? ''));
            $equivalenciaVentas = $equivalencias[$codArticulo]
                ?? $renglon['equivalencia_ventas']
                ?? $renglon['equivalenciaVentas']
                ?? 1;
            $pair = CargaUnidadesVentaConverter::materializeSegunParametro(
                $renglon,
                $equivalenciaVentas,
                $cargaUnidadesVenta,
            );

            return [
                ...$renglon,
                'cantidad' => $pair['cantidad'],
                'cantidad_venta' => $pair['cantidad_venta'],
                'equivalencia_ventas' => CargaUnidadesVentaConverter::resolveEquivalenciaVentas($equivalenciaVentas),
            ];
        }, $renglonesPayload);
    }

    /**
     * @param  list<array<string, mixed>>  $renglonesPayload
     * @return array<string, float>
     */
    private function resolveEquivalenciasVentasPorCodigo(array $renglonesPayload): array
    {
        $codigos = $this->collectCodigosArticulo($renglonesPayload);

        if ($codigos === [] || ! $this->articulosTienenEquivalenciaVentas()) {
            return [];
        }

        return PqPedidoswebArticulo::query()
            ->whereIn('codigo', $codigos)
            ->get(['codigo', 'equivalencia_ventas'])
            ->mapWithKeys(static fn ($row): array => [
                trim((string) $row->codigo) => CargaUnidadesVentaConverter::resolveEquivalenciaVentas(
                    $row->equivalencia_ventas ?? 1,
                ),
            ])
            ->all();
    }

    /**
     * @param  iterable<int, PqPedidoswebPedidoDetalle|array<string, mixed>>  $detalles
     * @return array{descripciones: array<string, string>, equivalencias: array<string, float>}
     */
    private function resolveArticulosMeta(iterable $detalles): array
    {
        $codigos = $this->collectCodigosArticulo($detalles);

        if ($codigos === [] || ! SqlSchemaPresence::hasTable('pq_pedidosweb_articulos')) {
            return ['descripciones' => [], 'equivalencias' => []];
        }

        $columns = ['codigo', 'descripcion'];
        $incluyeEquivalencia = $this->articulosTienenEquivalenciaVentas();
        if ($incluyeEquivalencia) {
            $columns[] = 'equivalencia_ventas';
        }

        $descripciones = [];
        $equivalencias = [];

        foreach (PqPedidoswebArticulo::query()->whereIn('codigo', $codigos)->get($columns) as $row) {
            $codigo = trim((string) $row->codigo);
            $descripciones[$codigo] = trim((string) ($row->descripcion ?? ''));
            $equivalencias[$codigo] = $incluyeEquivalencia
                ? CargaUnidadesVentaConverter::resolveEquivalenciaVentas($row->equivalencia_ventas ?? 1)
                : 1.0;
        }

        return ['descripciones' => $descripciones, 'equivalencias' => $equivalencias];
    }

    /**
     * @param  iterable<int, PqPedidoswebPedidoDetalle|array<string, mixed>>  $rows
     * @return list<string>
     */
    private function collectCodigosArticulo(iterable $rows): array
    {
        $codigos = [];

        foreach ($rows as $row) {
            $codigo = is_array($row)
                ? trim((string) ($row['cod_articulo'] ?? $row['codArticulo'] ?? ''))
                : trim((string) $row->cod_articulo);

            if ($codigo !== '') {
                $codigos[$codigo] = $codigo;
            }
        }

        return array_values($codigos);
    }

    private function articulosTienenEquivalenciaVentas(): bool
    {
        return SqlSchemaPresence::hasTable('pq_pedidosweb_articulos')
            && SqlSchemaPresence::hasColumn('pq_pedidosweb_articulos', 'equivalencia_ventas');
    }

    /**
     * @param  array<string, string>  $descripcionesPorCodigo
     */
    private function resolveDescripcionArticuloDetalle(
        PqPedidoswebPedidoDetalle $detalle,
        array $descripcionesPorCodigo,
    ): string {
        if (filled($detalle->descripcion_articulo)) {
            return trim((string) $detalle->descripcion_articulo);
        }

        $codArticulo = trim((string) $detalle->cod_articulo);

        return $descripcionesPorCodigo[$codArticulo] ?? '';
    }

    /**
     * @param  array<string, mixed>  $cabeceraPayload
     * @param  array<string, mixed>  $leyendasDirty
     */
    private function syncClienteLeyendasSiDirty(array $cabeceraPayload, array $leyendasDirty): void
    {
        $codCliente = trim((string) ($cabeceraPayload['cod_cliente'] ?? ''));

        if ($codCliente === '') {
            return;
        }

        $updates = [];

        for ($numero = 1; $numero <= 5; $numero++) {
            $dirtyKey = "leyenda_{$numero}_dirty";
            $isDirty = filter_var($leyendasDirty[$dirtyKey] ?? false, FILTER_VALIDATE_BOOLEAN);

            if (! $isDirty || ! $this->parameterService->getClienteLeyendaInicializa($numero)) {
                continue;
            }

            $field = "leyenda_{$numero}";
            $updates[$field] = LeyendaCabeceraLimits::recortarLeyendaCabecera($cabeceraPayload[$field] ?? null);
        }

        if ($updates === []) {
            return;
        }

        PqPedidoswebCliente::query()
            ->where('cod_client', $codCliente)
            ->update($updates);
    }
}
