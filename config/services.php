<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],
    'recaptcha' => [
        // Apagado por defecto: nada cambia hasta que pongas RECAPTCHA_ENABLED=true con tus claves.
        'enabled' => env('RECAPTCHA_ENABLED', false),
        'site_key' => env('RECAPTCHA_SITE_KEY'),
        'secret_key' => env('RECAPTCHA_SECRET_KEY'),

        // Puntaje mínimo (0.0 = bot, 1.0 = persona). Empieza en 0.5 y ajústalo mirando storage/logs.
        'threshold' => (float) env('RECAPTCHA_THRESHOLD', 0.5),

        // Qué hacer si Google no responde o se agotó la cuota gratuita (ver LEEME).
        'fail_open' => (bool) env('RECAPTCHA_FAIL_OPEN', true),
        'timeout' => 5,

        // Dominio de Google que se usa: www.google.com, o www.recaptcha.net si el primero no es accesible.
        'script_host' => env('RECAPTCHA_HOST', 'www.google.com'),
        'verify_url' => 'https://'.env('RECAPTCHA_HOST', 'www.google.com').'/recaptcha/api/siteverify',

        // Opcional: hosts que Google debe devolver (separados por coma), p. ej. manager.tudominio.pe
        'allowed_hostnames' => array_filter(array_map('trim', explode(',', (string) env('RECAPTCHA_ALLOWED_HOSTNAMES', '')))),
    ],
];
