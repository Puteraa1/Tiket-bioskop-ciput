<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cinema App Developer Credits
    |--------------------------------------------------------------------------
    |
    | Here you may configure the credit details for the developers of this
    | application. These values are used to show developers in the homepage
    | and footers across the application.
    |
    | Feel free to override these variables in your .env file.
    |
    */

    'developer' => [
        'lead'        => [
            'name' => env('CINEMA_LEAD_DEV_NAME', 'CIPUT'),
            'url'  => env('CINEMA_LEAD_DEV_URL', 'https://www.instagram.com/adi.ssst'),
        ],
        'co'          => [
            'name' => env('CINEMA_CO_DEV_NAME', 'ciput'),
            'url'  => env('CINEMA_CO_DEV_URL', 'https://www.instagram.com/nptra_in9'),
        ],
        'app_version' => env('CINEMA_APP_VERSION', 'v1.0'),
    ],

];
