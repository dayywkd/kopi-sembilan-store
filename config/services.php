<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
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

    'rajaongkir' => [
        'api_key' => env('RAJAONGKIR_API_KEY'),
        'mock' => env('RAJAONGKIR_MOCK', false),
    ],

    'biteship' => [
        'api_key'             => env('BITESHIP_API_KEY'),
        'base_url'            => env('BITESHIP_BASE_URL', 'https://api.biteship.com/v1'),
        'mock'                => env('BITESHIP_MOCK', false),
        'origin_postal_code'  => env('BITESHIP_ORIGIN_POSTAL_CODE', '62311'),
        'origin_area_id'      => env('BITESHIP_ORIGIN_AREA_ID', ''),
        'origin_name'         => env('BITESHIP_ORIGIN_NAME', 'Toko Kopi Sembilan'),
        'origin_phone'        => env('BITESHIP_ORIGIN_PHONE', '085336688839'),
        'origin_address'      => env('BITESHIP_ORIGIN_ADDRESS', 'Kutorejo, Kec. Tuban, Kabupaten Tuban, Jawa Timur 62311'),
    ],

];
