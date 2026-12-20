<?php

use App\Support\ExcelImport\ExcelImportGenCatalogSynchronizer;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * CC #38 / GEN-14 — columnas canónicas en pq_excel_procesos + pq_excel_proceso_columnas
 * (catálogo host en pq_excel_procesos_campos se conserva).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() === 'sqlsrv') {
            $this->upSqlServer();
        } else {
            $this->upGeneric();
        }

        if (Schema::hasTable('pq_excel_proceso_columnas')) {
            app(ExcelImportGenCatalogSynchronizer::class)->syncAllActiveProcesses();
        }
    }

    private function upSqlServer(): void
    {
        if (! Schema::hasTable('pq_excel_procesos')) {
            return;
        }

        if (! Schema::hasColumn('pq_excel_procesos', 'codigo')) {
            DB::statement('ALTER TABLE dbo.pq_excel_procesos ADD codigo AS (codigo_proceso) PERSISTED;');
        }

        if (! Schema::hasColumn('pq_excel_procesos', 'menu_process_code')) {
            DB::statement('ALTER TABLE dbo.pq_excel_procesos ADD menu_process_code VARCHAR(64) NULL;');
        }
        if (! Schema::hasColumn('pq_excel_procesos', 'handler_class')) {
            DB::statement('ALTER TABLE dbo.pq_excel_procesos ADD handler_class VARCHAR(255) NULL;');
        }
        if (! Schema::hasColumn('pq_excel_procesos', 'allow_partial')) {
            DB::statement(
                'ALTER TABLE dbo.pq_excel_procesos ADD allow_partial BIT NOT NULL '
                .'CONSTRAINT DF_pq_excel_procesos_allow_partial DEFAULT (0);'
            );
        }
        if (! Schema::hasColumn('pq_excel_procesos', 'sheet_name')) {
            DB::statement('ALTER TABLE dbo.pq_excel_procesos ADD sheet_name VARCHAR(64) NULL;');
        }
        if (! Schema::hasColumn('pq_excel_procesos', 'is_active')) {
            DB::statement(
                'ALTER TABLE dbo.pq_excel_procesos ADD is_active BIT NOT NULL '
                .'CONSTRAINT DF_pq_excel_procesos_is_active DEFAULT (1);'
            );
        }

        DB::statement(<<<'SQL'
UPDATE dbo.pq_excel_procesos
SET
    menu_process_code = COALESCE(NULLIF(LTRIM(RTRIM(procedimiento_host)), ''), menu_process_code, ''),
    handler_class = COALESCE(handler_backend, handler_class),
    allow_partial = CAST(permite_procesamiento_parcial AS BIT),
    sheet_name = nombre_hoja_default,
    is_active = CAST(activo AS BIT);
SQL);

        if (! Schema::hasTable('pq_excel_proceso_columnas')) {
            DB::statement(<<<'SQL'
CREATE TABLE dbo.pq_excel_proceso_columnas (
    id BIGINT IDENTITY(1,1) NOT NULL PRIMARY KEY,
    proceso_codigo VARCHAR(64) NOT NULL,
    column_key VARCHAR(64) NOT NULL,
    header NVARCHAR(120) NOT NULL,
    caption_key NVARCHAR(160) NULL,
    data_type VARCHAR(20) NOT NULL CONSTRAINT DF_pq_excel_col_data_type DEFAULT ('string'),
    is_required BIT NOT NULL CONSTRAINT DF_pq_excel_col_required DEFAULT (0),
    orden INT NOT NULL CONSTRAINT DF_pq_excel_col_orden DEFAULT (0),
    created_at DATETIME2(0) NOT NULL CONSTRAINT DF_pq_excel_col_created DEFAULT (SYSDATETIME()),
    updated_at DATETIME2(0) NOT NULL CONSTRAINT DF_pq_excel_col_updated DEFAULT (SYSDATETIME()),
    CONSTRAINT UQ_pq_excel_proceso_columnas_proc_key UNIQUE (proceso_codigo, column_key)
);
SQL);
            DB::statement(
                'CREATE INDEX IX_pq_excel_proceso_columnas_orden ON dbo.pq_excel_proceso_columnas (proceso_codigo, orden);'
            );
        }
    }

    private function upGeneric(): void
    {
        if (! Schema::hasTable('pq_excel_procesos')) {
            return;
        }

        Schema::table('pq_excel_procesos', function (Blueprint $table): void {
            if (! Schema::hasColumn('pq_excel_procesos', 'menu_process_code')) {
                $table->string('menu_process_code', 64)->nullable();
            }
            if (! Schema::hasColumn('pq_excel_procesos', 'handler_class')) {
                $table->string('handler_class', 255)->nullable();
            }
            if (! Schema::hasColumn('pq_excel_procesos', 'allow_partial')) {
                $table->boolean('allow_partial')->default(false);
            }
            if (! Schema::hasColumn('pq_excel_procesos', 'sheet_name')) {
                $table->string('sheet_name', 64)->nullable();
            }
            if (! Schema::hasColumn('pq_excel_procesos', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });

        if (! Schema::hasTable('pq_excel_proceso_columnas')) {
            Schema::create('pq_excel_proceso_columnas', function (Blueprint $table): void {
                $table->id();
                $table->string('proceso_codigo', 64);
                $table->string('column_key', 64);
                $table->string('header', 120);
                $table->string('caption_key', 160)->nullable();
                $table->string('data_type', 20)->default('string');
                $table->boolean('is_required')->default(false);
                $table->unsignedInteger('orden')->default(0);
                $table->timestamps();
                $table->unique(['proceso_codigo', 'column_key']);
                $table->index(['proceso_codigo', 'orden']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pq_excel_proceso_columnas')) {
            Schema::dropIfExists('pq_excel_proceso_columnas');
        }

        if (Schema::getConnection()->getDriverName() !== 'sqlsrv' || ! Schema::hasTable('pq_excel_procesos')) {
            return;
        }

        foreach (
            [
                'codigo',
                'menu_process_code',
                'handler_class',
                'allow_partial',
                'sheet_name',
                'is_active',
            ] as $column
        ) {
            if (Schema::hasColumn('pq_excel_procesos', $column)) {
                DB::statement("ALTER TABLE dbo.pq_excel_procesos DROP COLUMN {$column};");
            }
        }
    }
};