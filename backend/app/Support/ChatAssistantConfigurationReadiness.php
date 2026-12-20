<?php

namespace App\Support;

use App\Exceptions\ChatAssistantMessageException;
use App\Models\User;
use App\Services\ChatAssistant\ChatAssistantConfigurationService;
use App\Services\ChatAssistant\ChatAssistantProviderCatalogService;
use App\Services\Llm\PedidosWebLlmProviderIdMapper;
use PaqSuite\LaravelCore\Llm\Contracts\ActiveLlmCredentialPreferenceRepository;
use PaqSuite\LaravelCore\Llm\Contracts\LlmCredentialRepository;
use PaqSuite\LaravelCore\Llm\LlmCredential;

final class ChatAssistantConfigurationReadiness
{
    public function __construct(
        private readonly ChatAssistantConfigurationService $configurationService,
        private readonly ChatAssistantProviderCatalogService $providerCatalogService,
        private readonly LlmCredentialRepository $llmCredentialRepository,
        private readonly ActiveLlmCredentialPreferenceRepository $activeLlmPreferenceRepository,
    ) {}

    /**
     * @return array{
     *     credentialId: int,
     *     displayName: string,
     *     hasConfiguration: bool,
     *     hasApiKey: bool,
     *     apiKeyHint: string,
     *     providerId: string,
     *     modelId: string,
     *     baseUrl: string,
     *     supportsVision: bool,
     *     isEnabled: bool
     * }
     */
    public function getConfiguration(User $user, ?int $credentialId = null, bool $requiresVision = false): array
    {
        $gen16 = $this->resolveGen16Configuration($user, $credentialId, $requiresVision);
        if ($gen16 !== null) {
            return $gen16;
        }

        return $this->configurationService->getConfiguration($user, $credentialId, $requiresVision);
    }

    public function isOperational(User $user, ?int $credentialId = null): bool
    {
        if ($credentialId !== null) {
            return $this->isConfigurationOperational($this->getConfiguration($user, $credentialId));
        }

        $gen16 = $this->resolveGen16Configuration($user, null, false);
        if ($gen16 !== null && $this->isConfigurationOperational($gen16)) {
            return true;
        }

        $configurations = $this->configurationService->listConfigurations($user)['items'];

        foreach ($configurations as $configuration) {
            if ($this->isConfigurationOperational($configuration)) {
                return true;
            }
        }

        return false;
    }

    public function assertOperational(User $user, ?int $credentialId = null): void
    {
        $configuration = $this->getConfiguration($user, $credentialId);

        if (
            ! $configuration['hasConfiguration']
            || ! $configuration['hasApiKey']
            || ! $configuration['isEnabled']
        ) {
            throw new ChatAssistantMessageException(
                ChatAssistantMessageErrorCodes::configurationRequired,
                'chatAssistant.configurationRequired',
            );
        }

        if (
            $configuration['providerId'] === ''
            || ! $this->providerCatalogService->isActiveProvider($configuration['providerId'])
        ) {
            throw new ChatAssistantMessageException(
                ChatAssistantMessageErrorCodes::providerInactive,
                'chatAssistant.providerInactive',
            );
        }
    }

    /**
     * @param  array{
     *     credentialId?: int,
     *     displayName?: string,
     *     hasConfiguration: bool,
     *     hasApiKey: bool,
     *     apiKeyHint: string,
     *     providerId: string,
     *     modelId: string,
     *     baseUrl: string,
     *     supportsVision: bool,
     *     isEnabled: bool
     * }  $configuration
     */
    private function isConfigurationOperational(array $configuration): bool
    {
        return $configuration['hasConfiguration']
            && $configuration['hasApiKey']
            && $configuration['isEnabled']
            && $configuration['providerId'] !== ''
            && $this->providerCatalogService->isActiveProvider($configuration['providerId']);
    }

  /**
   * @return array{
   *     credentialId: int,
   *     displayName: string,
   *     hasConfiguration: bool,
   *     hasApiKey: bool,
   *     apiKeyHint: string,
   *     providerId: string,
   *     modelId: string,
   *     baseUrl: string,
   *     supportsVision: bool,
   *     isEnabled: bool
   * }|null
   */
    private function resolveGen16Configuration(
        User $user,
        ?int $credentialId,
        bool $requiresVision,
    ): ?array {
        $userId = (int) $user->id;
        $credential = $this->resolveGen16Credential($userId, $credentialId);

        if ($credential === null || ! $credential->enabled || ! $credential->hasSecret()) {
            return null;
        }

        if ($requiresVision && ! $credential->supportsVision) {
            return null;
        }

        $providerId = PedidosWebLlmProviderIdMapper::toProviderId($credential->proveedor);

        return [
            'credentialId' => $credential->id,
            'displayName' => $credential->nombre,
            'hasConfiguration' => true,
            'hasApiKey' => true,
            'apiKeyHint' => '••••',
            'providerId' => $providerId,
            'modelId' => $credential->modelo,
            'baseUrl' => trim((string) ($credential->baseUrl ?? '')),
            'supportsVision' => $credential->supportsVision,
            'isEnabled' => $credential->enabled,
        ];
    }

    private function resolveGen16Credential(int $userId, ?int $credentialId): ?LlmCredential
    {
        if ($credentialId !== null) {
            return $this->llmCredentialRepository->findForUser($credentialId, $userId);
        }

        $activeId = $this->activeLlmPreferenceRepository->getActiveCredentialId($userId);
        if ($activeId !== null) {
            $active = $this->llmCredentialRepository->findForUser($activeId, $userId);
            if ($active !== null) {
                return $active;
            }
        }

        foreach ($this->llmCredentialRepository->listForUser($userId) as $item) {
            if ($item->enabled && $item->hasSecret()) {
                return $item;
            }
        }

        return null;
    }
}
