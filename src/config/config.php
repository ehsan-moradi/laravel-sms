<?php
return [
    'kavenegar' => [
        'api_key' => env('KAVENEGAR_API_KEY', ''),
    ],

    'ghasedak' => [
        'api_key' => env('GHASEDAK_API_KEY', ''),
    ],

    'farazsms' => [
        'api_key'     => env('FARAZSMS_API_KEY', ''),
        'line_number' => env('FARAZSMS_LINE_NUMBER', ''),
    ]
];