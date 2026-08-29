<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Mail Authentication Driver
    |--------------------------------------------------------------------------
    |
    | Specify which protocol to use when authenticating user credentials.
    | Supported: "smtp", "imap", "both"
    |
    */

    'driver' => env('AUTH_MAIL_DRIVER', 'smtp'),

    /*
    |--------------------------------------------------------------------------
    | SMTP Authentication Settings
    |--------------------------------------------------------------------------
    |
    | SMTP connection settings used to verify login credentials against
    | the mail server.
    |
    */

    'smtp' => [
        'host' => env('AUTH_SMTP_HOST', env('MAIL_HOST', '127.0.0.1')),
        'port' => (int) env('AUTH_SMTP_PORT', env('MAIL_PORT', 587)),
        'encryption' => env('AUTH_SMTP_ENCRYPTION', env('MAIL_ENCRYPTION', 'tls')),
        'timeout' => (int) env('AUTH_SMTP_TIMEOUT', app()->runningUnitTests() ? 1 : 5),
    ],

    /*
    |--------------------------------------------------------------------------
    | IMAP / Incoming Authentication Settings
    |--------------------------------------------------------------------------
    |
    | IMAP connection settings used when the driver is set to "imap" or "both".
    |
    */

    'imap' => [
        'protocol' => env('AUTH_IMAP_PROTOCOL', 'imap'),
        'host' => env('AUTH_IMAP_HOST', env('AUTH_SMTP_HOST', '127.0.0.1')),
        'port' => (int) env('AUTH_IMAP_PORT', 993),
        'encryption' => env('AUTH_IMAP_ENCRYPTION', 'ssl'),
        'timeout' => (int) env('AUTH_IMAP_TIMEOUT', app()->runningUnitTests() ? 1 : 5),
    ],

    /*
    |--------------------------------------------------------------------------
    | Fallback to Local Database Password
    |--------------------------------------------------------------------------
    |
    | When enabled (e.g. during offline testing or development), the system
    | can fall back to verifying credentials against the local password hash
    | if mail server authentication is unavailable or rejected.
    |
    */

    'fallback_local' => (bool) env('AUTH_MAIL_FALLBACK_LOCAL', false),

];
