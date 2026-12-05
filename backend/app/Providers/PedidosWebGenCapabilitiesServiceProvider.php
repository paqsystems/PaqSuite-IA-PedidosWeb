<?php

namespace App\Providers;

use App\Repositories\Gen\Emissions\ConfigFallbackEmissionRepository;
use App\Repositories\Sp\ExcelImport\PedidosWebSpExcelImportRepository;
use App\Services\ExcelImport\ExcelCompatibleXlsxBinaryExporter;
use App\Services\ExcelImport\Gen\PedidoIndividualGenExcelImportHandler;
use App\Services\ExcelImport\Gen\PedidosWebExcelImportValidationOrchestrator;
use App\Services\ExcelImport\Gen\PedidosWebGenBatchLotValidator;
use App\Services\ExcelImport\Gen\PedidosWebGenExcelStructuralRowService;
use App\Services\ExcelImport\PedidosWebExcelImportBinaryExporter;
use App\Services\ExcelImport\NullExcelImportAuditPort;
use App\Services\ExcelImport\NullExcelImportNotificationPort;
use App\Services\ExcelImport\SyncNoopExcelImportTaskDispatcher;
use App\Repositories\PedidosWebUserPreferencesRepository;
use App\Repositories\Sp\PedidosWebSpCaller;
use App\Repositories\Sp\PedidosWebSpLogIntegracionRepository;
use App\Repositories\Sp\PedidosWebSpComprobanteConsultaRepository;
use App\Repositories\Sp\PedidosWebSpDetallePedidosConsultaRepository;
use App\Repositories\Sp\PedidosWebSpGrabacionValidacionRepository;
use App\Repositories\Sp\PedidosWebSpPedidoReadRepository;
use App\Repositories\Sp\PedidosWebSpPedidoWriteRepository;
use App\Repositories\Sp\PedidosWebSpArticuloCargaLookupRepository;
use App\Repositories\Sp\PedidosWebSpArticuloRepository;
use App\Repositories\Sp\PedidosWebSpClienteRepository;
use App\Repositories\Sp\PedidosWebSpDashboardRepository;
use App\Repositories\Sp\PedidosWebSpIntegracionExportComprobantesRepository;
use App\Repositories\Sp\PedidosWebSpIntegracionMaestroRepository;
use App\Repositories\Sp\PedidosWebSpIntegracionTransaccionRepository;
use App\Repositories\Sp\PedidosWebSpVisibilityDataRepository;
use App\Repositories\Sp\PedidosWebSpCabeceraInicialRepository;
use App\Repositories\Sp\PedidosWebSpCargaCatalogoRepository;
use App\Repositories\Sp\PedidosWebSpChequesConsultaRepository;
use App\Repositories\Sp\PedidosWebSpDeudaConsultaRepository;
use App\Repositories\Sp\PedidosWebSpHistorialVentasConsultaRepository;
use App\Repositories\Sp\PedidosWebSpStockConsultaRepository;
use App\Repositories\Sp\PedidosWebSpVisibleClientsRepository;
use App\Repositories\Sp\PedidosWebSpLlmCredentialRepository;
use App\Repositories\Sp\PedidosWebSpParametroRepository;
use App\Repositories\Sp\PedidosWebSpUserAdminRepository;
use App\Services\Llm\HostHttpLlmChatCompletionClient;
use App\Repositories\Gen\Emissions\FakePdfArtifactFactory;
use App\Services\Emissions\EmissionDxReportingEngineFactory;
use App\Repositories\Gen\Emissions\FileEmissionArtifactStorage;
use App\Repositories\Gen\Emissions\PedidosWebEmissionInlineTaskDispatcher;
use App\Repositories\Gen\Emissions\PedidosWebNullEmissionAuditPort;
use App\Repositories\Gen\Emissions\PedidosWebNullEmissionMailPort;
use App\Repositories\Gen\Emissions\PedidosWebNullEmissionNotificationPort;
use App\Repositories\Gen\Tasks\InMemoryMonoRdsBackupGateway;
use App\Repositories\Gen\Tasks\InMemoryWindowsMultiDiskBackupGateway;
use App\Repositories\Gen\Tasks\PedidosWebMonoBackupCompanyTargetResolver;
use App\Repositories\Gen\Tasks\RdsBackupCacheLock;
use App\Repositories\Gen\Tasks\RdsSqlServerBackupGateway;
use App\Repositories\Gen\Tasks\WindowsSqlServerMultiDiskBackupGateway;
use App\Services\Emissions\PedidosWebConsultaEmissionDatasetPort;
use App\Support\Installation\PedidosWebInstallationCatalogSync;
use App\Support\Installation\PedidosWebSdkSqlDeployer;
use App\Tenancy\PedidosWebMenuProcedimientoChecker;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\ServiceProvider;
use PaqSuite\LaravelCore\Installation\Lifecycle\InstallationCatalogSyncContract;
use PaqSuite\LaravelCore\Mail\DefaultMailEngine;
use PaqSuite\LaravelCore\Mail\MailEngine;
use PaqSuite\LaravelCore\Mail\MailMessage;
use PaqSuite\LaravelCore\Mail\MailSendResult;
use PaqSuite\LaravelCore\Emissions\Contracts\DxReportingEngine;
use PaqSuite\LaravelCore\Emissions\Contracts\EmissionArtifactStorage;
use PaqSuite\LaravelCore\Emissions\Contracts\EmissionAuditPort;
use PaqSuite\LaravelCore\Emissions\Contracts\EmissionMailPort;
use PaqSuite\LaravelCore\Emissions\Contracts\EmissionNotificationPort;
use PaqSuite\LaravelCore\Emissions\Contracts\EmissionPreviewSessionStore;
use PaqSuite\LaravelCore\Emissions\Contracts\EmissionRepository;
use PaqSuite\LaravelCore\Emissions\Contracts\EmissionTaskDispatcher;
use PaqSuite\LaravelCore\Emissions\EmissionAsyncThreshold;
use PaqSuite\LaravelCore\Emissions\EmissionCapabilityGuard;
use PaqSuite\LaravelCore\Emissions\EmissionDatasetPortRegistry;
use PaqSuite\LaravelCore\Emissions\EmissionOrchestrator;
use PaqSuite\LaravelCore\Emissions\EmissionPreviewService;
use PaqSuite\LaravelCore\Emissions\EmissionSettings;
use PaqSuite\LaravelCore\Emissions\InMemoryEmissionPreviewSessionStore;
use PaqSuite\LaravelCore\Emissions\NoOpEmissionArtifactReadyHook;
use PaqSuite\LaravelCore\Emissions\Contracts\EmissionArtifactReadyHook;
use PaqSuite\LaravelCore\Emissions\StoredProcedureEmissionRepository;
use PaqSuite\LaravelCore\Emissions\Tasks\EmissionBatchTaskHandler;
use PaqSuite\LaravelCore\Tasks\Backup\BackupCompanyTargetResolver;
use PaqSuite\LaravelCore\Tasks\Backup\BackupInstallationProfileResolver;
use PaqSuite\LaravelCore\Tasks\Backup\ConfigBackupInstallationProfileResolver;
use PaqSuite\LaravelCore\Tasks\Backup\EmpresaAdminBackupCompanyTargetResolver;
use PaqSuite\LaravelCore\Tasks\Backup\MonoRdsBackupGateway;
use PaqSuite\LaravelCore\Tasks\Backup\MonoRdsBackupService;
use PaqSuite\LaravelCore\Tasks\Backup\RdsBackupExecutionLogSupport;
use PaqSuite\LaravelCore\Tasks\Backup\RdsDeferredBackupExecutionPoller;
use PaqSuite\LaravelCore\Tasks\Backup\MultiDiskBackupGateway;
use PaqSuite\LaravelCore\Tasks\Backup\MultiDiskBackupService;
use PaqSuite\LaravelCore\Tasks\Backup\RdsBackupLock;
use PaqSuite\LaravelCore\Tasks\Catalog\TaskCatalogValidator;
use PaqSuite\LaravelCore\Tasks\Processes\BackupDatabaseProcess;
use PaqSuite\LaravelCore\Tasks\Repositories\TaskDefinitionRepository;
use PaqSuite\LaravelCore\Tasks\Repositories\TaskExecutionRepository;
use PaqSuite\LaravelCore\Tasks\Repositories\TaskProcessRepository;
use PaqSuite\LaravelCore\Tasks\StoredProcedureTaskDefinitionRepository;
use PaqSuite\LaravelCore\Tasks\StoredProcedureTaskExecutionRepository;
use PaqSuite\LaravelCore\Tasks\StoredProcedureTaskProcessRepository;
use PaqSuite\LaravelCore\Tasks\TaskExecutionService;
use PaqSuite\LaravelCore\Tasks\TaskExecutionServiceFactory;
use PaqSuite\LaravelCore\Tasks\TaskMailNotifier;
use PaqSuite\LaravelCore\Tasks\TaskProcessRegistry;
use PaqSuite\LaravelCore\ExcelImport\Contracts\ExcelImportAuditPort;
use PaqSuite\LaravelCore\ExcelImport\Contracts\ExcelImportBinaryExporter;
use PaqSuite\LaravelCore\ExcelImport\Contracts\ExcelImportNotificationPort;
use PaqSuite\LaravelCore\ExcelImport\Contracts\ExcelImportRepository;
use PaqSuite\LaravelCore\ExcelImport\Contracts\ExcelImportTaskDispatcher;
use PaqSuite\LaravelCore\ExcelImport\Contracts\ExcelWorkbookParser;
use PaqSuite\LaravelCore\ExcelImport\ExcelImportAsyncThreshold;
use PaqSuite\LaravelCore\ExcelImport\ExcelImportCapabilityGuard;
use PaqSuite\LaravelCore\ExcelImport\ExcelImportHandlerRegistry;
use PaqSuite\LaravelCore\ExcelImport\ExcelImportProcessOrchestrator;
use PaqSuite\LaravelCore\ExcelImport\ExcelImportSettings;
use PaqSuite\LaravelCore\ExcelImport\MinimalXlsxExcelImportBinaryExporter;
use PaqSuite\LaravelCore\ExcelImport\ZipXmlExcelWorkbookParser;
use PaqSuite\LaravelCore\ChatAssistant\ChatAssistantTurnService;
use PaqSuite\LaravelCore\ChatAssistant\ChatAssistantTurnValidator;
use PaqSuite\LaravelCore\ChatAssistant\Contracts\ChatCorpusProvider;
use PaqSuite\LaravelCore\ChatAssistant\Contracts\LlmChatCompletionClient;
use PaqSuite\LaravelCore\ChatAssistant\EmptyChatCorpusProvider;
use PaqSuite\LaravelCore\I18n\LocaleNormalizer;
use PaqSuite\LaravelCore\Llm\Contracts\ActiveLlmCredentialPreferenceRepository;
use PaqSuite\LaravelCore\Llm\Contracts\LlmCredentialRepository;
use PaqSuite\LaravelCore\Llm\Contracts\SecretCipher;
use PaqSuite\LaravelCore\Llm\LaravelCryptSecretCipher;
use PaqSuite\LaravelCore\Llm\LlmCredentialResolver;
use PaqSuite\LaravelCore\Llm\LlmCredentialService;
use PaqSuite\LaravelCore\Auth\DictionaryAuthParametroStore;
use PaqSuite\LaravelCore\Auth\ParametroStore;
use PaqSuite\LaravelCore\Security\EmpresaAdminRepository;
use PaqSuite\LaravelCore\Security\StoredProcedureEmpresaAdminRepository;
use PaqSuite\LaravelCore\Security\UserAdminRepository;
use PaqSuite\LaravelCore\Security\UserPreferencesRepository;
use PaqSuite\LaravelCore\Parametros\Contracts\ParametroRepository;
use PaqSuite\LaravelCore\Tenancy\MenuProcedimientoChecker;

/**
 * Wiring GEN-13 / GEN-15 (CC PQ #19).
 */
final class PedidosWebGenCapabilitiesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            EmpresaAdminRepository::class,
            static fn (): StoredProcedureEmpresaAdminRepository => new StoredProcedureEmpresaAdminRepository(null),
        );
        $this->app->singleton(PedidosWebSpCaller::class);
        $this->app->singleton(PedidosWebSpLogIntegracionRepository::class);
        $this->app->singleton(PedidosWebSpVisibleClientsRepository::class);
        $this->app->singleton(PedidosWebSpGrabacionValidacionRepository::class);
        $this->app->singleton(PedidosWebSpArticuloRepository::class);
        $this->app->singleton(PedidosWebSpArticuloCargaLookupRepository::class);
        $this->app->singleton(PedidosWebSpClienteRepository::class);
        $this->app->singleton(PedidosWebSpDashboardRepository::class);
        $this->app->singleton(PedidosWebSpVisibilityDataRepository::class);
        $this->app->singleton(PedidosWebSpIntegracionMaestroRepository::class);
        $this->app->singleton(PedidosWebSpIntegracionTransaccionRepository::class);
        $this->app->singleton(PedidosWebSpIntegracionExportComprobantesRepository::class);
        $this->app->singleton(PedidosWebSpPedidoReadRepository::class);
        $this->app->singleton(PedidosWebSpPedidoWriteRepository::class);
        $this->app->singleton(PedidosWebSpCabeceraInicialRepository::class);
        $this->app->singleton(PedidosWebSpCargaCatalogoRepository::class);
        $this->app->singleton(PedidosWebSpDeudaConsultaRepository::class);
        $this->app->singleton(PedidosWebSpChequesConsultaRepository::class);
        $this->app->singleton(PedidosWebSpHistorialVentasConsultaRepository::class);
        $this->app->singleton(PedidosWebSpStockConsultaRepository::class);
        $this->app->singleton(PedidosWebSpComprobanteConsultaRepository::class);
        $this->app->singleton(PedidosWebSpDetallePedidosConsultaRepository::class);
        $this->app->singleton(PedidosWebSpLlmCredentialRepository::class);
        $this->app->singleton(LlmCredentialRepository::class, PedidosWebSpLlmCredentialRepository::class);
        $this->app->singleton(ActiveLlmCredentialPreferenceRepository::class, PedidosWebSpLlmCredentialRepository::class);
        $this->app->singleton(SecretCipher::class, LaravelCryptSecretCipher::class);
        $this->app->singleton(LlmCredentialService::class, function ($app) {
            $repo = $app->make(PedidosWebSpLlmCredentialRepository::class);

            return new LlmCredentialService(
                $repo,
                $repo,
                $app->make(SecretCipher::class),
            );
        });
        $this->app->singleton(LlmCredentialResolver::class, function ($app) {
            $repo = $app->make(PedidosWebSpLlmCredentialRepository::class);

            return new LlmCredentialResolver(
                $repo,
                $repo,
                $app->make(SecretCipher::class),
            );
        });
        $this->app->singleton(UserPreferencesRepository::class, PedidosWebUserPreferencesRepository::class);
        $this->app->singleton(ChatCorpusProvider::class, EmptyChatCorpusProvider::class);
        $this->app->singleton(LlmChatCompletionClient::class, HostHttpLlmChatCompletionClient::class);
        $this->app->singleton(ChatAssistantTurnService::class, function ($app) {
            return new ChatAssistantTurnService(
                new ChatAssistantTurnValidator(),
                $app->make(LlmCredentialResolver::class),
                $app->make(ChatCorpusProvider::class),
                $app->make(LlmChatCompletionClient::class),
                $app->make(UserPreferencesRepository::class),
                new LocaleNormalizer(config('paqsuite.supported_locales', ['es', 'en', 'pt', 'fr', 'it'])),
            );
        });
        $this->app->singleton(UserAdminRepository::class, PedidosWebSpUserAdminRepository::class);
        $this->app->singleton(ParametroRepository::class, PedidosWebSpParametroRepository::class);
        $this->app->singleton(ParametroStore::class, function ($app) {
            return new DictionaryAuthParametroStore($app->make(ParametroRepository::class));
        });
        $this->app->singleton(PedidosWebSdkSqlDeployer::class);
        $this->app->singleton(InstallationCatalogSyncContract::class, PedidosWebInstallationCatalogSync::class);

        $this->app->singleton(MenuProcedimientoChecker::class, PedidosWebMenuProcedimientoChecker::class);

        $this->app->singleton(PedidosWebSpExcelImportRepository::class);
        $this->app->bind(ExcelImportRepository::class, PedidosWebSpExcelImportRepository::class);
        $this->app->bind(ExcelWorkbookParser::class, ZipXmlExcelWorkbookParser::class);
        $this->app->singleton(MinimalXlsxExcelImportBinaryExporter::class);
        $this->app->singleton(PedidosWebGenExcelStructuralRowService::class);
        $this->app->singleton(PedidosWebGenBatchLotValidator::class);
        $this->app->bind(ExcelImportBinaryExporter::class, PedidosWebExcelImportBinaryExporter::class);
        $this->app->bind(ExcelImportAuditPort::class, NullExcelImportAuditPort::class);
        $this->app->bind(ExcelImportNotificationPort::class, NullExcelImportNotificationPort::class);
        $this->app->bind(ExcelImportTaskDispatcher::class, SyncNoopExcelImportTaskDispatcher::class);
        $this->app->singleton(ExcelImportSettings::class);
        $this->app->singleton(ExcelImportCapabilityGuard::class);
        $this->app->singleton(ExcelImportAsyncThreshold::class);
        $this->app->singleton(PedidoIndividualGenExcelImportHandler::class);
        $this->app->singleton(ExcelImportHandlerRegistry::class, function ($app) {
            $registry = new ExcelImportHandlerRegistry();
            $registry->register('PEDIDO_INDIVIDUAL', $app->make(PedidoIndividualGenExcelImportHandler::class));

            return $registry;
        });
        $this->app->singleton(PedidosWebExcelImportValidationOrchestrator::class);
        $this->app->singleton(ExcelImportProcessOrchestrator::class);

        $this->app->singleton(TaskProcessRegistry::class, function (): TaskProcessRegistry {
            $registry = new TaskProcessRegistry();
            $registry->register(BackupDatabaseProcess::PROCESS_CODE, BackupDatabaseProcess::class);

            return $registry;
        });

        $this->app->singleton(TaskProcessRepository::class, StoredProcedureTaskProcessRepository::class);
        $this->app->singleton(TaskDefinitionRepository::class, StoredProcedureTaskDefinitionRepository::class);
        $this->app->singleton(TaskExecutionRepository::class, StoredProcedureTaskExecutionRepository::class);
        $this->app->singleton(TaskCatalogValidator::class);

        $this->app->singleton(InMemoryMonoRdsBackupGateway::class);
        $this->app->singleton(InMemoryWindowsMultiDiskBackupGateway::class);

        $this->app->singleton(MonoRdsBackupGateway::class, function ($app): MonoRdsBackupGateway {
            $mode = strtolower(trim((string) config('paqsuite.tasks.backup.rdsGateway', 'rds')));

            return match ($mode) {
                'memory' => $app->make(InMemoryMonoRdsBackupGateway::class),
                default => $app->make(RdsSqlServerBackupGateway::class),
            };
        });

        $this->app->singleton(MultiDiskBackupGateway::class, function ($app): MultiDiskBackupGateway {
            $mode = strtolower(trim((string) config('paqsuite.tasks.backup.windowsGateway', 'sqlserver')));

            return match ($mode) {
                'memory' => $app->make(InMemoryWindowsMultiDiskBackupGateway::class),
                default => $app->make(WindowsSqlServerMultiDiskBackupGateway::class),
            };
        });

        $this->app->singleton(BackupInstallationProfileResolver::class, function () {
            return new ConfigBackupInstallationProfileResolver(static function (): string {
                $header = (string) config('paqsuite.headers.cliente', 'X-Paq-Cliente');
                try {
                    $fromRequest = trim((string) request()->headers->get($header, ''));
                } catch (\Throwable) {
                    $fromRequest = '';
                }
                if ($fromRequest !== '') {
                    return $fromRequest;
                }

                return trim((string) config('paqsuite.clienteCodigo', ''));
            });
        });

        $this->app->singleton(BackupCompanyTargetResolver::class, static fn ($app) => new PedidosWebMonoBackupCompanyTargetResolver(
            new EmpresaAdminBackupCompanyTargetResolver($app->make(EmpresaAdminRepository::class)),
        ));

        $this->app->singleton(RdsBackupLock::class, RdsBackupCacheLock::class);

        $this->app->singleton(RdsBackupExecutionLogSupport::class, static fn ($app) => new RdsBackupExecutionLogSupport(
            $app->make(TaskExecutionRepository::class),
            $app->make(MonoRdsBackupGateway::class),
        ));

        $this->app->singleton(RdsDeferredBackupExecutionPoller::class, static fn ($app) => new RdsDeferredBackupExecutionPoller(
            $app->make(TaskExecutionRepository::class),
            $app->make(MonoRdsBackupGateway::class),
            $app->make(RdsBackupExecutionLogSupport::class),
            $app->make(RdsBackupLock::class),
            $app->make(BackupInstallationProfileResolver::class),
        ));

        $this->app->singleton(MonoRdsBackupService::class, static fn ($app) => new MonoRdsBackupService(
            $app->make(MonoRdsBackupGateway::class),
            max(1, (int) config('paqsuite.tasks.backup.pollSeconds', 5)),
            $app->make(RdsBackupLock::class),
        ));

        $this->app->singleton(MultiDiskBackupService::class, static fn ($app) => new MultiDiskBackupService(
            $app->make(MultiDiskBackupGateway::class),
        ));

        $this->app->singleton(BackupDatabaseProcess::class, static fn ($app) => new BackupDatabaseProcess(
            monoService: $app->make(MonoRdsBackupService::class),
            windowsService: $app->make(MultiDiskBackupService::class),
            tenancyMode: (string) config('paqsuite.tenancy', 'single'),
            defaultS3ArnPrefix: (string) config('paqsuite.tasks.backup.s3ArnPrefix', ''),
            profileResolver: $app->make(BackupInstallationProfileResolver::class),
            targetResolver: $app->make(BackupCompanyTargetResolver::class),
        ));

        if (! $this->app->bound(MailEngine::class)) {
            $this->app->singleton(MailEngine::class, static function (): MailEngine {
                $mailer = (string) config('mail.default', '');
                $configured = $mailer !== '' && $mailer !== 'array';

                return new DefaultMailEngine(
                    transport: static function (MailMessage $message) use ($configured): MailSendResult {
                        if (! $configured) {
                            return MailSendResult::failure(
                                \PaqSuite\LaravelCore\Mail\MailErrorCodes::CONFIG_MISSING,
                                \PaqSuite\LaravelCore\Mail\MailErrorCodes::RESPUESTA_CONFIG_MISSING,
                            );
                        }
                        try {
                            $title = (string) ($message->viewData['taskTitle'] ?? '');
                            $status = (string) ($message->viewData['statusCode'] ?? '');
                            $executionId = (string) ($message->viewData['executionId'] ?? '');
                            $body = trim($title.' ['.$status.'] #'.$executionId);

                            Mail::html(
                                '<p>'.e($body !== '' ? $body : $message->subject).'</p>',
                                static function ($mail) use ($message): void {
                                    $mail->to($message->to)->subject($message->subject);
                                },
                            );

                            return MailSendResult::success('laravel-mail');
                        } catch (\Throwable) {
                            return MailSendResult::failure(
                                \PaqSuite\LaravelCore\Mail\MailErrorCodes::SEND_FAILED,
                                \PaqSuite\LaravelCore\Mail\MailErrorCodes::RESPUESTA_SEND_FAILED,
                            );
                        }
                    },
                    mailerConfigured: $configured,
                );
            });
        }
        if (! $this->app->bound(TaskMailNotifier::class)) {
            $this->app->singleton(TaskMailNotifier::class, static function ($app): TaskMailNotifier {
                return new TaskMailNotifier(
                    $app->make(MailEngine::class),
                    $app->make(TaskDefinitionRepository::class),
                );
            });
        }
        $this->app->singleton(
            TaskExecutionService::class,
            static fn ($app): TaskExecutionService => TaskExecutionServiceFactory::create($app),
        );

        $this->app->singleton(StoredProcedureEmissionRepository::class);
        $this->app->singleton(EmissionRepository::class, ConfigFallbackEmissionRepository::class);
        $this->app->singleton(EmissionSettings::class);
        $this->app->singleton(EmissionCapabilityGuard::class);
        $this->app->singleton(EmissionAsyncThreshold::class);

        $this->app->singleton(FakePdfArtifactFactory::class);
        $this->app->singleton(
            DxReportingEngine::class,
            static fn ($app): DxReportingEngine => EmissionDxReportingEngineFactory::make($app),
        );
        $this->app->singleton(EmissionArtifactStorage::class, FileEmissionArtifactStorage::class);
        $this->app->singleton(EmissionPreviewSessionStore::class, InMemoryEmissionPreviewSessionStore::class);
        $this->app->singleton(EmissionAuditPort::class, PedidosWebNullEmissionAuditPort::class);
        $this->app->singleton(EmissionMailPort::class, PedidosWebNullEmissionMailPort::class);
        $this->app->singleton(EmissionNotificationPort::class, PedidosWebNullEmissionNotificationPort::class);
        $this->app->singleton(EmissionArtifactReadyHook::class, NoOpEmissionArtifactReadyHook::class);
        $this->app->singleton(EmissionBatchTaskHandler::class);
        $this->app->singleton(EmissionTaskDispatcher::class, PedidosWebEmissionInlineTaskDispatcher::class);

        $this->app->singleton(EmissionDatasetPortRegistry::class, function ($app): EmissionDatasetPortRegistry {
            $registry = new EmissionDatasetPortRegistry();
            $port = $app->make(PedidosWebConsultaEmissionDatasetPort::class);
            foreach ([
                'pw_presupuestosingresados',
                'pw_pedidosingresados',
                'pw_pedidospendientes',
                'pw_detallepedidos',
                'pw_deudaclientes',
                'pw_consultacheques',
                'pw_historialventas',
                'pw_consultastock',
            ] as $processCode) {
                $registry->register($processCode, $port);
            }

            return $registry;
        });

        $this->app->singleton(EmissionPreviewService::class, function ($app): EmissionPreviewService {
            $ttlMinutes = (int) config('paqsuiteCapabilities.emissions.previewTtlMinutes', 15);
            $ttlSeconds = max(1, min(900, $ttlMinutes * 60));

            return new EmissionPreviewService(
                $app->make(EmissionRepository::class),
                $app->make(EmissionDatasetPortRegistry::class),
                $app->make(DxReportingEngine::class),
                $app->make(EmissionPreviewSessionStore::class),
                $app->make(EmissionCapabilityGuard::class),
                $ttlSeconds,
            );
        });

        $this->app->singleton(EmissionOrchestrator::class, function ($app): EmissionOrchestrator {
            return new EmissionOrchestrator(
                $app->make(EmissionRepository::class),
                $app->make(EmissionDatasetPortRegistry::class),
                $app->make(DxReportingEngine::class),
                $app->make(EmissionArtifactStorage::class),
                $app->make(EmissionCapabilityGuard::class),
                $app->make(EmissionAsyncThreshold::class),
                $app->make(EmissionTaskDispatcher::class),
                $app->make(EmissionPreviewService::class),
                $app->make(EmissionAuditPort::class),
                $app->make(EmissionNotificationPort::class),
                $app->make(EmissionArtifactReadyHook::class),
            );
        });
    }
}
