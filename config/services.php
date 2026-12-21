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
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'bunny' => [
        'stream_library_id' => env('BUNNY_STREAM_LIBRARY_ID'),
        'stream_api_key' => env('BUNNY_STREAM_API_KEY'),
        'stream_token_key' => env('BUNNY_STREAM_TOKEN_KEY'),
        'stream_cdn_hostname' => env('BUNNY_STREAM_CDN_HOSTNAME'),
        'cdn_token_key' => env('BUNNY_CDN_TOKEN_KEY'),
    ],

];
