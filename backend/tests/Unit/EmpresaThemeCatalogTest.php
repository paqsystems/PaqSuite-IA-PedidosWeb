<?php

namespace Tests\Unit;

use App\Support\EmpresaThemeCatalog;
use PHPUnit\Framework\TestCase;

final class EmpresaThemeCatalogTest extends TestCase
{
    public function test_map_item_theme_for_ui_prefers_requested_paqsuite_key_over_stock_collision(): void
    {
        $item = [
            'id' => 1,
            'nombreEmpresa' => 'Demo',
            'habilitada' => true,
            'theme' => 'material.orange.light',
        ];

        $mapped = EmpresaThemeCatalog::mapItemThemeForUi($item, 'paqsuite.orange.generic');

        $this->assertSame('paqsuite.orange.generic', $mapped['theme']);
    }

    public function test_map_item_theme_for_ui_compact_from_stock(): void
    {
        $item = [
            'id' => 1,
            'theme' => 'generic.greenmist.compact',
        ];

        $mapped = EmpresaThemeCatalog::mapItemThemeForUi($item);

        $this->assertSame('paqsuite.greenmist.compact', $mapped['theme']);
    }

    public function test_normalize_for_persistence_guarda_paqsuite_canonico(): void
    {
        $this->assertSame(
            'paqsuite.orange.material',
            EmpresaThemeCatalog::normalizeForPersistence('paqsuite.orange.material')
        );
    }
}