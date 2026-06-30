<?php

return [
    /*
    |--------------------------------------------------------------------------
    | LogNest API Credentials
    |--------------------------------------------------------------------------
    |
    | LOGNEST_API_URL points to your LogNest backend server (e.g. http://localhost:8000).
    | LOGNEST_API_KEY is the unique key of the current product deployment.
    |
    */
    'api_url' => env('LOGNEST_API_URL', 'http://localhost:8000'),
    'api_key' => env('LOGNEST_API_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Environment
    |--------------------------------------------------------------------------
    |
    | The current application environment, typically local, staging, or production.
    |
    */
    'environment' => env('APP_ENV', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Auto-Instrumentation Settings
    |--------------------------------------------------------------------------
    |
    | - incoming: Automatically monitor incoming HTTP requests, duration, and status codes.
    | - outgoing: Automatically monitor outgoing Guzzle / Laravel Http client requests.
    |
    */
    'auto_instrument' => [
        'incoming' => env('LOGNEST_AUTO_INCOMING', true),
        'outgoing' => env('LOGNEST_AUTO_OUTGOING', true),
    ],
];
