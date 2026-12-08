<?php

return [
    // Texto que se muestra al registrarse: "será atendida en un plazo de ..."
    'attention_time' => env('CLIENT_TIME_ATTENTION', '48 horas'),

    // Carpeta dentro de /public donde están los assets de Metronic (plugins/, css/, js/)
    'assets_path' => env('ASSETS_PATH', 'v22'),

    'repository' => [
        'disk' => env('REPOSITORY_DISK', 'local'),   // disco PRIVADO donde se guardan los PDF
        'max_mb' => env('REPOSITORY_MAX_MB', 50),    // tamaño máximo por archivo
    ],

    'catalog' => [
        'disk' => env('CATALOG_DISK', 'local'),   // disco PRIVADO donde se guardan los PDF
        'max_mb' => env('CATALOG_MAX_MB', 50),    // tamaño máximo por archivo
    ],
];