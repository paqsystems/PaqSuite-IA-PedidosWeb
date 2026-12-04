<?php

declare(strict_types=1);

namespace App\Support\PedidosWeb;

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

final class BusinessAccessAuditScanner
{
    /**
     * @var list<string>
     */
    private const allowedPathFragments = [
        DIRECTORY_SEPARATOR.'Services'.DIRECTORY_SEPARATOR.'Seed'.DIRECTORY_SEPARATOR,
        DIRECTORY_SEPARATOR.'Support'.DIRECTORY_SEPARATOR.'Tenancy'.DIRECTORY_SEPARATOR,
        DIRECTORY_SEPARATOR.'Support'.DIRECTORY_SEPARATOR.'Sql',
        DIRECTORY_SEPARATOR.'Migrations'.DIRECTORY_SEPARATOR,
    ];

    /**
     * @var list<string>
     */
    private const accessPatterns = [
        'DB::table(' => 'queryBuilder',
        'DB::select(' => 'directSelect',
        'DB::statement(' => 'statement',
        '::query()' => 'eloquentQuery',
        '->whereIn(' => 'runtimeWhereIn',
    ];

    /**
     * @return list<array{path: string, line: int, kind: string, status: string, code: string}>
     */
    public function scan(string $appPath): array
    {
        if (! is_dir($appPath)) {
            return [];
        }

        $findings = [];
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($appPath, RecursiveDirectoryIterator::SKIP_DOTS),
        );

        foreach ($iterator as $file) {
            if (! $file instanceof SplFileInfo || $file->getExtension() !== 'php') {
                continue;
            }

            $path = $file->getPathname();
            $contents = file_get_contents($path);
            if ($contents === false) {
                continue;
            }

            foreach (preg_split('/\R/', $contents) ?: [] as $lineNumber => $line) {
                foreach (self::accessPatterns as $needle => $kind) {
                    if (! str_contains($line, $needle)) {
                        continue;
                    }

                    $findings[] = [
                        'path' => $this->normalizePath($path, $appPath),
                        'line' => $lineNumber + 1,
                        'kind' => $kind,
                        'status' => $this->classify($path, $line),
                        'code' => trim($line),
                    ];
                }
            }
        }

        usort($findings, static function (array $left, array $right): int {
            return [$left['path'], $left['line'], $left['kind']]
                <=> [$right['path'], $right['line'], $right['kind']];
        });

        return $findings;
    }

    /**
     * @param  list<array{path: string, line: int, kind: string, status: string, code: string}>  $findings
     * @return array{total: int, review: int, allowed: int, findings: list<array{path: string, line: int, kind: string, status: string, code: string}>}
     */
    public function summarize(array $findings): array
    {
        $review = count(array_filter(
            $findings,
            static fn (array $finding): bool => $finding['status'] === 'review',
        ));

        return [
            'total' => count($findings),
            'review' => $review,
            'allowed' => count($findings) - $review,
            'findings' => $findings,
        ];
    }

    private function classify(string $path, string $line): string
    {
        foreach (self::allowedPathFragments as $fragment) {
            if (str_contains($path, $fragment)) {
                return 'allowedInfrastructure';
            }
        }

        if (str_contains($path, DIRECTORY_SEPARATOR.'Repositories'.DIRECTORY_SEPARATOR.'Sp'.DIRECTORY_SEPARATOR)
            || str_contains($path, 'StoredProcedure') || str_contains($path, 'SpRepository')
            || str_contains($line, 'EXEC ')) {
            return 'spAdapter';
        }

        return 'review';
    }

    private function normalizePath(string $path, string $appPath): string
    {
        $relativePath = ltrim(str_replace($appPath, '', $path), DIRECTORY_SEPARATOR);

        return str_replace(DIRECTORY_SEPARATOR, '/', $relativePath);
    }
}
