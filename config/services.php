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

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'fawaterk' => [
        'base_url' => env('FAWATERK_BASE_URL', 'https://app.fawaterk.com'),
        'token_url' => env('FAWATERK_TOKEN_URL', 'https://app.fawaterk.com/oauth/token'),
        'client_id' => env('FAWATERK_CLIENT_ID'),
        'client_secret' => env('FAWATERK_CLIENT_SECRET'),
        'currency' => env('FAWATERK_CURRENCY', 'EGP'),
    ],

];
