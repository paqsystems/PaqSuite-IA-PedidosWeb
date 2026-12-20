<?php

namespace Tests\Unit\Services\Llm;

use App\Services\Llm\PedidosWebLlmProviderIdMapper;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PedidosWebLlmProviderIdMapperTest extends TestCase
{
    #[Test]
    public function it_maps_gemini_alias_to_google_gemini(): void
    {
        $this->assertSame('googleGemini', PedidosWebLlmProviderIdMapper::toProviderId('gemini'));
    }

    #[Test]
    public function it_keeps_catalog_ids_unchanged(): void
    {
        $this->assertSame('openai', PedidosWebLlmProviderIdMapper::toProviderId('openai'));
    }
}