<?php

return [

    'monoEmpresaId' => (int) env('PAQSUITE_MONO_EMPRESA_ID', 8),

    'mvpPassword' => env('SEED_MVP_PASSWORD', 'ChangeMeInLocalEnv'),

    'syncCommercial' => filter_var(env('SEED_MVP_SYNC_COMMERCIAL', false), FILTER_VALIDATE_BOOL),
    'refreshPasswords' => filter_var(env('SEED_MVP_REFRESH_PASSWORDS', false), FILTER_VALIDATE_BOOL),

    /** Vendedor asignado a filas `pq_pedidosweb_clientes` del seed MVP (FK lógica / NOT NULL en demo). */
    'mvpClienteCodVended' => env('SEED_MVP_CLIENTE_COD_VENDED', 'VENACOT01'),

    'mvpClienteCodTranspor' => env('SEED_MVP_CLIENTE_COD_TRANSPOR', 'MVP'),

];
