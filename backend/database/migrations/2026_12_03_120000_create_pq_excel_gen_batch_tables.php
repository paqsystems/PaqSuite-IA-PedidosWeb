<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * GEN-14 staging (CC PQ #38): lotes SDK en `pq_excel_batches*`.
 * El catálogo host sigue en `pq_excel_procesos` / `pq_excel_procesos_campos` (legacy).
 * Importaciones históricas en `pq_excel_importaciones*` no se migran automáticamente.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pq_excel_batches')) {
            Schema::create('pq_excel_batches', function (Blueprint $table) {
                $table->char('id', 36)->primary();
                $table->string('process_code', 64);
                $table->unsignedBigInteger('company_id')->nullable();
                $table->unsignedBigInteger('created_by_user_id');
                $table->string('status', 24);
                $table->string('mode', 8)->nullable();
                $table->string('sheet_name', 64)->nullable();
                $table->string('original_file_name', 255)->nullable();
                $table->unsignedBigInteger('file_size_bytes')->default(0);
                $table->unsignedInteger('total_rows')->default(0);
                $table->unsignedInteger('valid_rows')->default(0);
                $table->unsignedInteger('error_rows')->default(0);
                $table->unsignedInteger('processed_rows')->nullable();
                $table->unsignedInteger('failed_rows')->nullable();
                $table->text('result_payload_json')->nullable();
                $table->string('message_key', 128)->nullable();
                $table->dateTime('validated_at')->nullable();
                $table->dateTime('processed_at')->nullable();
                $table->timestamps();

                $table->index(['company_id', 'status'], 'pq_excel_batches_company_status_idx');
                $table->index(['process_code', 'created_at'], 'pq_excel_batches_process_idx');
                $table->index(['created_by_user_id', 'created_at'], 'pq_excel_batches_user_idx');
            });
        }

        if (! Schema::hasTable('pq_excel_batch_rows')) {
            Schema::create('pq_excel_batch_rows', function (Blueprint $table) {
                $table->id();
                $table->char('batch_id', 36);
                $table->unsignedInteger('row_number');
                $table->text('raw_json');
                $table->text('normalized_json')->nullable();
                $table->boolean('is_valid')->default(false);
                $table->timestamp('created_at')->nullable();

                $table->foreign('batch_id')->references('id')->on('pq_excel_batches')->cascadeOnDelete();
                $table->index(['batch_id', 'row_number'], 'pq_excel_batch_rows_idx');
            });
        }

        if (! Schema::hasTable('pq_excel_batch_row_errors')) {
            Schema::create('pq_excel_batch_row_errors', function (Blueprint $table) {
                $table->id();
                $table->char('batch_id', 36);
                $table->unsignedInteger('row_number');
                $table->string('column_key', 64);
                $table->string('message_key', 128);
                $table->text('params_json')->nullable();
                $table->timestamp('created_at')->nullable();

                $table->foreign('batch_id')->references('id')->on('pq_excel_batches')->cascadeOnDelete();
                $table->index(['batch_id', 'row_number'], 'pq_excel_batch_row_errors_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pq_excel_batch_row_errors');
        Schema::dropIfExists('pq_excel_batch_rows');
        Schema::dropIfExists('pq_excel_batches');
    }
};