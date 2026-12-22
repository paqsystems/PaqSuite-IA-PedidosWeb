<?php

use Illuminate\Database\Migrations\Migration;
use PaqSuite\LaravelCore\Llm\MigrateOpenAiLlmCredentialModels;

return new class extends Migration
{
    public function up(): void
    {
        MigrateOpenAiLlmCredentialModels::run();
    }

    public function down(): void
    {
    }
};