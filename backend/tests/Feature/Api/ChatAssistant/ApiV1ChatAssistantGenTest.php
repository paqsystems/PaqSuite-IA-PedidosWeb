<?php

namespace Tests\Feature\Api\ChatAssistant;

use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\Sanctum;
use PaqSuite\LaravelCore\ChatAssistant\Contracts\LlmChatCompletionClient;
use PaqSuite\LaravelCore\Llm\LlmCredentialContext;
use Tests\TestCase;

/** GEN-16 / GEN-21 — contrato BYOK + turns (CC PQ #36). */
final class ApiV1ChatAssistantGenTest extends TestCase
{
    /** @return array<string, string> */
    private function tenantHeaders(): array
    {
        return ['X-Paq-Cliente' => 'desarrollo'];
    }

    private function authenticatedUser(): User
    {
        $user = User::query()->where('codigo', 'cliente.mvp')->first();

        if ($user === null) {
            $this->markTestSkipped('Usuario cliente.mvp no disponible en la base de tests.');
        }

        return $user;
    }

    protected function setUp(): void
    {
        parent::setUp();

        if (! Schema::hasTable('pq_llm_credentials')) {
            $this->markTestSkipped('Tabla pq_llm_credentials no presente; ejecutar migrate en BD de tests.');
        }
    }

    public function test_turns_requiere_auth(): void
    {
        $this->postJson('/api/v1/chat-assistant/turns', [], $this->tenantHeaders())
            ->assertStatus(401);
    }

    public function test_turns_sin_credencial_valida_devuelve_4301(): void
    {
        Sanctum::actingAs($this->authenticatedUser());

        $this->postJson('/api/v1/chat-assistant/turns', [
            'contractVersion' => 1,
            'credentialId' => 999999,
            'message' => 'hola',
        ], $this->tenantHeaders())
            ->assertStatus(409)
            ->assertJsonPath('error', 4301)
            ->assertJsonPath('resultado.configurationRequired', true);
    }

    public function test_llm_credentials_crud_sin_secreto_en_respuesta(): void
    {
        Sanctum::actingAs($this->authenticatedUser());

        $create = $this->postJson('/api/v1/llm-credentials', [
            'nombre' => 'PedidosWeb test OpenAI',
            'proveedor' => 'openai',
            'modelo' => 'gpt-4o-mini',
            'secreto' => 'sk-test-secret-cc36',
            'supportsVision' => false,
            'enabled' => true,
        ], $this->tenantHeaders());

        $create->assertStatus(201)
            ->assertJsonPath('error', 0)
            ->assertJsonPath('resultado.item.hasSecret', true);
        $this->assertArrayNotHasKey('secreto', $create->json('resultado.item') ?? []);
        $this->assertArrayNotHasKey('secreto_cifrado', $create->json('resultado.item') ?? []);

        $id = (int) $create->json('resultado.item.id');

        $this->getJson('/api/v1/llm-credentials', $this->tenantHeaders())
            ->assertOk()
            ->assertJsonPath('error', 0);

        $this->putJson('/api/v1/llm-credentials/active', [
            'activeLlmCredentialId' => $id,
        ], $this->tenantHeaders())
            ->assertOk()
            ->assertJsonPath('resultado.activeLlmCredentialId', $id);

        $this->deleteJson("/api/v1/llm-credentials/{$id}", [], $this->tenantHeaders())
            ->assertOk()
            ->assertJsonPath('error', 0);
    }

    public function test_turno_ok_con_cliente_fake(): void
    {
        Sanctum::actingAs($this->authenticatedUser());

        $this->app->instance(LlmChatCompletionClient::class, new class implements LlmChatCompletionClient
        {
            public function complete(LlmCredentialContext $credential, array $messages, array $images = []): string
            {
                return 'Respuesta orientativa CC36.';
            }
        });
        $this->app->forgetInstance(\PaqSuite\LaravelCore\ChatAssistant\ChatAssistantTurnService::class);

        $create = $this->postJson('/api/v1/llm-credentials', [
            'nombre' => 'Fake CC36',
            'proveedor' => 'openai',
            'modelo' => 'gpt-4o-mini',
            'secreto' => 'sk-fake-cc36',
            'enabled' => true,
        ], $this->tenantHeaders());
        $credentialId = (int) $create->json('resultado.item.id');

        $turn = $this->postJson('/api/v1/chat-assistant/turns', [
            'contractVersion' => 1,
            'credentialId' => $credentialId,
            'message' => 'como cargo un pedido',
        ], $this->tenantHeaders());

        $turn->assertOk()
            ->assertJsonPath('error', 0)
            ->assertJsonPath('resultado.reply', 'Respuesta orientativa CC36.')
            ->assertJsonPath('resultado.configurationRequired', false);
    }
}