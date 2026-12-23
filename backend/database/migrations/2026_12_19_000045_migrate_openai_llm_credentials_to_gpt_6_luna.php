<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $runner = \PaqSuite\LaravelCore\Llm\MigrateOpenAiLlmCredentialModels::class;
        if (!class_exists($runner)) {
            return;
        }

        $runner::run();
    }

    public function down(): void
    {
    }
};