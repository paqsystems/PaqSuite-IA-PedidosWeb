<?php

namespace App\Services\PedidosWeb;

use App\Support\SqlSchemaPresence;
use PaqSuite\LaravelCore\Parametros\Contracts\ParametroRepository;

final class PedidosWebParameterService
{
    /** @var array<string, array{clave: string, tipoValor: string, valor: mixed}>|null */
    private ?array $parametrosPorClave = null;

    public function __construct(
        private readonly ?ParametroRepository $parametroRepository = null,
    ) {
    }

    public function getMinutosWeb(): int
    {
        return $this->getInt('MinutosWeb', 30, 1);
    }

    public function getCodMotivoCierreExitoso(): int
    {
        return $this->getInt('CodMotivoCierreExitoso', 1, 1);
    }

    public function getNoEliminaPedido(): bool
    {
        return $this->getBool('NOeliminaPedido', false);
    }

    public function getNoModificaPedido(): bool
    {
        return $this->getBool('NOmodificaPedido', false);
    }

    public function getCargaRecurrente(): bool
    {
        return $this->getBool('CargaRecurrente', true);
    }

    public function getActualizarPrecioCopia(): bool
    {
        return $this->getBool('ActualizarPrecioCopia', false);
    }

    public function getCargaUnidadesVenta(): bool
    {
        return $this->getBool('CargaUnidadesVenta', false);
    }

    public function getArticulosCargaBusquedaRemota(): bool
    {
        return $this->getBool('ArticulosCargaBusquedaRemota', false);
    }

    public function getDetallePorMail(): bool
    {
        return $this->getBool('DetallePorMail', true);
    }

    /**
     * @return list<string>
     */
    public function getMailDestinatariosAdicionales(): array
    {
        return $this->parseMailAddressList((string) $this->resolveValue('MailDestinatariosAdicionales', ''));
    }

    /**
     * Lista BCC global (`mailCCO`). Acepta `;` y `,`; elimina caracteres de control.
     *
     * @return list<string>
     */
    public function getMailCco(): array
    {
        return $this->parseMailAddressList((string) $this->resolveValue('mailCCO', ''));
    }

    public function getMailDireccionRemitente(): ?string
    {
        $mail = trim((string) $this->resolveValue('Mail_DireccionRemitente', ''));

        return $mail !== '' && filter_var($mail, FILTER_VALIDATE_EMAIL) ? $mail : null;
    }

    /**
     * Parser tolerante de listas de correo (`;` / `,` / saltos / tabs).
     *
     * @return list<string>
     */
    private function parseMailAddressList(string $rawValue): array
    {
        $normalized = preg_replace('/[\x00-\x1F\x7F]+/', ';', $rawValue) ?? '';
        $parts = preg_split('/[;,]+/', $normalized) ?: [];
        $unicos = [];

        foreach ($parts as $part) {
            $mail = strtolower(trim($part));

            if ($mail === '' || filter_var($mail, FILTER_VALIDATE_EMAIL) === false) {
                continue;
            }

            $unicos[$mail] = $mail;
        }

        return array_values($unicos);
    }

    public function getDiasVentasDetalladas(): int
    {
        return $this->getInt('DiasVentasDetalladas', 90, 1);
    }

    public function getCodPerfilPedidos(): string
    {
        $row = $this->findParametro('CodPerfilPedidos');

        if ($row !== null && ($row['tipoValor'] ?? 'S') === 'I') {
            $intValue = (int) $row['valor'];

            return $intValue === 0 ? '' : (string) $intValue;
        }

        $resolved = trim((string) $this->resolveValue('CodPerfilPedidos', ''));

        if ($resolved === '0') {
            return '';
        }

        return $resolved !== '' ? $resolved : 'MVP';
    }

    public function getClienteLeyendaInicializa(int $numero): bool
    {
        if ($numero < 1 || $numero > 5) {
            return false;
        }

        return $this->getBool("ClienteLeyenda{$numero}", true);
    }

    public function getNivelExtremo(): bool
    {
        return $this->getBool('NivelExtremo', false);
    }

    public function getArticuloPrecioCero(): bool
    {
        return $this->getBoolConAliasCanonico('ArticulosPrecioCero', 'Articulopreciocero', false);
    }

    public function getArticulosSinPrecio(): bool
    {
        return $this->getBoolConAliasCanonico('ArticulosSinPrecio', 'Articulossinprecio', false);
    }

    /**
     * @return array{clienteLeyenda1: bool, clienteLeyenda2: bool, clienteLeyenda3: bool, clienteLeyenda4: bool, clienteLeyenda5: bool}
     */
    public function resolveClienteLeyendaFlags(): array
    {
        return [
            'clienteLeyenda1' => $this->getClienteLeyendaInicializa(1),
            'clienteLeyenda2' => $this->getClienteLeyendaInicializa(2),
            'clienteLeyenda3' => $this->getClienteLeyendaInicializa(3),
            'clienteLeyenda4' => $this->getClienteLeyendaInicializa(4),
            'clienteLeyenda5' => $this->getClienteLeyendaInicializa(5),
        ];
    }

    /**
     * @return array{
     *     modificaPrecio: bool,
     *     modificaBonArt: bool,
     *     modificaBonCli: bool,
     *     modificaListaPrec: bool,
     *     modificaCondVta: bool,
     *     modificaDirEntr: bool,
     *     modificaExpreso: bool
     * }
     */
    public function resolveModificaFlags(string $functionalProfile): array
    {
        $suffix = match ($functionalProfile) {
            'cliente' => 'C',
            'supervisor' => 'S',
            default => 'V',
        };

        if ($functionalProfile === 'cliente') {
            return [
                'modificaPrecio' => false,
                'modificaBonArt' => false,
                'modificaBonCli' => false,
                'modificaListaPrec' => false,
                'modificaCondVta' => $this->getBool("ModificaCondVta{$suffix}", false),
                'modificaDirEntr' => $this->getBool("ModificaDirEntr{$suffix}", true),
                'modificaExpreso' => $this->getBool("ModificaExpreso{$suffix}", true),
            ];
        }

        return [
            'modificaPrecio' => $this->getBool("ModificaPrecio{$suffix}", true),
            'modificaBonArt' => $this->getBool("ModificaBonArt{$suffix}", true),
            'modificaBonCli' => $this->getBool("ModificaBonCli{$suffix}", true),
            'modificaListaPrec' => $this->getBool("ModificaListaPrec{$suffix}", true),
            'modificaCondVta' => $this->getBool("ModificaCondVta{$suffix}", true),
            'modificaDirEntr' => $this->getBool("ModificaDirEntr{$suffix}", true),
            'modificaExpreso' => $this->getBool("ModificaExpreso{$suffix}", true),
        ];
    }

    public function getMonedaSimbolo(): string
    {
        return trim((string) $this->resolveValue('MonedaSimbolo', '$')) ?: '$';
    }

    public function getMonedaCodigo(): string
    {
        return trim((string) $this->resolveValue('MonedaCodigo', 'ARS')) ?: 'ARS';
    }

    private function getInt(string $key, int $defaultValue, ?int $minValue = null): int
    {
        $value = (int) $this->resolveValue($key, $defaultValue);

        if ($minValue !== null && $value < $minValue) {
            return $defaultValue;
        }

        return $value;
    }

    private function getBool(string $key, bool $defaultValue): bool
    {
        $row = $this->findParametro($key);

        if ($row === null) {
            return $this->boolFromConfigDefault($key, $defaultValue);
        }

        return $this->boolFromRow($row, $defaultValue);
    }

    private function getBoolConAliasCanonico(string $canonicalKey, string $legacyKey, bool $defaultValue): bool
    {
        if ($this->canReadFromErp()) {
            $index = $this->parametrosIndexados();

            if (isset($index[$canonicalKey])) {
                return $this->boolFromRow($index[$canonicalKey], $defaultValue);
            }

            if (isset($index[$legacyKey])) {
                return $this->boolFromRow($index[$legacyKey], $defaultValue);
            }
        }

        return $this->boolFromConfigDefault($canonicalKey, $defaultValue);
    }

    /**
     * @param array{tipoValor?: string, valor?: mixed} $row
     */
    private function boolFromRow(array $row, bool $defaultValue): bool
    {
        $tipoValor = (string) ($row['tipoValor'] ?? 'S');
        $valor = $row['valor'] ?? null;

        return match ($tipoValor) {
            'B' => (bool) $valor,
            'I' => (int) $valor === 1,
            'D' => is_numeric($valor) && (float) $valor !== 0.0,
            'S' => in_array(strtolower(trim((string) $valor)), ['1', 'true', 'si', 'sí', 'yes'], true),
            default => $defaultValue,
        };
    }

    private function boolFromConfigDefault(string $key, bool $defaultValue): bool
    {
        $configValue = config('paqsuite_pedidosweb.defaults.'.$key, $defaultValue);

        if (is_bool($configValue)) {
            return $configValue;
        }

        if (is_int($configValue)) {
            return $configValue === 1;
        }

        return (bool) $configValue;
    }

    private function resolveValue(string $key, mixed $defaultValue): mixed
    {
        $row = $this->findParametro($key);

        if ($row === null) {
            return config('paqsuite_pedidosweb.defaults.'.$key, $defaultValue);
        }

        return $this->resolveValueFromRow($row, $key, $defaultValue);
    }

    /**
     * @param array{tipoValor?: string, valor?: mixed} $row
     */
    private function resolveValueFromRow(array $row, string $key, mixed $defaultValue): mixed
    {
        $tipoValor = (string) ($row['tipoValor'] ?? 'S');
        $valor = $row['valor'] ?? null;

        return match ($tipoValor) {
            'B' => (bool) $valor,
            'I' => $valor,
            'D' => $valor,
            'F' => $valor,
            'T' => $valor ?? '',
            default => $valor ?? '',
        } ?? config('paqsuite_pedidosweb.defaults.'.$key, $defaultValue);
    }

    /**
     * @return ?array{clave: string, tipoValor: string, valor: mixed}
     */
    private function findParametro(string $clave): ?array
    {
        if (! $this->canReadFromErp()) {
            return null;
        }

        return $this->parametrosIndexados()[$clave] ?? null;
    }

    private function canReadFromErp(): bool
    {
        if (! config('paqsuite_pedidosweb.readFromErp', true)) {
            return false;
        }

        try {
            return SqlSchemaPresence::hasTable('PQ_parametros_gral');
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * @return array<string, array{clave: string, tipoValor: string, valor: mixed}>
     */
    private function parametrosIndexados(): array
    {
        if ($this->parametrosPorClave !== null) {
            return $this->parametrosPorClave;
        }

        $programa = (string) config('paqsuite_pedidosweb.programa', 'PedidosWeb');
        $repository = $this->parametroRepository ?? app(ParametroRepository::class);
        $indexed = [];

        foreach ($repository->listByPrograma($programa) as $row) {
            $clave = (string) ($row['clave'] ?? '');
            if ($clave === '') {
                continue;
            }
            $indexed[$clave] = $row;
        }

        $this->parametrosPorClave = $indexed;

        return $this->parametrosPorClave;
    }
}