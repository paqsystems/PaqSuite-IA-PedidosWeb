<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * CC #29 — columnas PedidosWeb en clientes ERP legacy (sin DROP).
 * Debe ejecutarse antes de deploy SP que referencian razon_soci / leyenda_* (100000+).
 */
return new class extends Migration
{
    /** @var array<string, string> */
    private array $clienteColumns = [
        'razon_soci' => 'NVARCHAR(120) NULL',
        'leyenda_1' => 'NVARCHAR(60) NULL',
        'leyenda_2' => 'NVARCHAR(60) NULL',
        'leyenda_3' => 'NVARCHAR(60) NULL',
        'leyenda_4' => 'NVARCHAR(60) NULL',
        'leyenda_5' => 'NVARCHAR(60) NULL',
    ];

    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'sqlsrv') {
            return;
        }

        if (! Schema::hasTable('pq_pedidosweb_clientes')) {
            return;
        }

        foreach ($this->clienteColumns as $column => $definition) {
            if (Schema::hasColumn('pq_pedidosweb_clientes', $column)) {
                continue;
            }

            DB::statement("ALTER TABLE dbo.pq_pedidosweb_clientes ADD [{$column}] {$definition}");
        }
    }

    public function down(): void
    {
        // No DROP de columna en ERP compartido.
    }
};