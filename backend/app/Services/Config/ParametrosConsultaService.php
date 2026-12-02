<?php

namespace App\Services\Config;

use Illuminate\Support\Carbon;
use PaqSuite\LaravelCore\Parametros\Contracts\ParametroRepository;
use PaqSuite\LaravelCore\Parametros\ParametroService;

final class ParametrosConsultaService
{
    public function __construct(
        private readonly ParametroService $parametroService,
        private readonly ParametroRepository $parametroRepository,
    ) {}

    /**
     * @return array{items: list<array<string, string>>, programa: string, total: int}
     */
    public function listarPorPrograma(string $programa): array
    {
        $programaNormalizado = trim($programa) !== '' ? trim($programa) : 'PedidosWeb';

        try {
            $rows = $this->parametroService->list($programaNormalizado);
        } catch (\Throwable) {
            if ($this->parametroRepository->listByPrograma($programaNormalizado) === []) {
                return [
                    'items' => [],
                    'programa' => $programaNormalizado,
                    'total' => 0,
                ];
            }

            throw new \RuntimeException('No se pudo listar parámetros');
        }

        $items = array_map(
            fn (array $row): array => $this->mapLegacyItem($row),
            $rows,
        );

        return [
            'items' => $items,
            'programa' => $programaNormalizado,
            'total' => count($items),
        ];
    }

    /**
     * @param  array{
     *   clave: string,
     *   caption: string,
     *   tooltip: string|null,
     *   tipoValor: string,
     *   valor: mixed
     * }  $row
     * @return array{clave: string, caption: string, tooltip: string, tipoValor: string, valorMostrado: string}
     */
    private function mapLegacyItem(array $row): array
    {
        $legacyTipo = match ($row['tipoValor']) {
            'F' => 'D',
            'D' => 'N',
            default => $row['tipoValor'],
        };

        return [
            'clave' => $row['clave'],
            'caption' => $row['caption'],
            'tooltip' => (string) ($row['tooltip'] ?? ''),
            'tipoValor' => $legacyTipo,
            'valorMostrado' => $this->formatValorMostrado($legacyTipo, $row['valor']),
        ];
    }

    private function formatValorMostrado(string $tipoValor, mixed $valorRaw): string
    {
        if ($valorRaw === null || $valorRaw === '') {
            return '';
        }

        return match ($tipoValor) {
            'B' => filter_var($valorRaw, FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false',
            'I' => (string) (int) $valorRaw,
            'N' => $this->formatDecimal((float) $valorRaw),
            'D' => Carbon::parse((string) $valorRaw)->toIso8601String(),
            default => trim((string) $valorRaw),
        };
    }

    private function formatDecimal(float $value): string
    {
        $formatted = number_format($value, 4, '.', '');

        return rtrim(rtrim($formatted, '0'), '.') ?: '0';
    }
}