<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Error Mailer — Enable / Disable
    |--------------------------------------------------------------------------
    |
    | Set this to false to completely disable error email notifications.
    | You can also use the environment variable ERROR_MAILER_ENABLED.
    |
    */
    'enabled' => env('ERROR_MAILER_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Recipient Email Address
    |--------------------------------------------------------------------------
    |
    | The email address that will receive the 500-level error notifications.
    | Set ERROR_MAILER_TO in your .env file.
    |
    */
    'to' => env('ERROR_MAILER_TO', null),

    /*
    |--------------------------------------------------------------------------
    | Recipient Name (optional)
    |--------------------------------------------------------------------------
    */
    'to_name' => env('ERROR_MAILER_TO_NAME', 'Site Administrator'),

    /*
    |--------------------------------------------------------------------------
    | Sender (From) Email Address
    |--------------------------------------------------------------------------
    |
    | This defaults to your application's MAIL_FROM_ADDRESS .env value.
    |
    */
    'from' => env('ERROR_MAILER_FROM', env('MAIL_FROM_ADDRESS', 'no-reply@example.com')),

    'from_name' => env('ERROR_MAILER_FROM_NAME', env('MAIL_FROM_NAME', 'Laravel Error Mailer')),

    /*
    |--------------------------------------------------------------------------
    | Email Subject Prefix
    |--------------------------------------------------------------------------
    */
    'subject' => env('ERROR_MAILER_SUBJECT', '[Error] :app_name — :exception_class'),

    /*
    |--------------------------------------------------------------------------
    | HTTP Status Codes to Capture
    |--------------------------------------------------------------------------
    |
    | By default, only exceptions that produce a 500-level HTTP response are
    | captured. You can add additional codes here. Set to [500, 501, ..., 599]
    | to capture all server errors, or set to [] to capture ALL exceptions.
    |
    */
    'http_status_codes' => [500, 502, 503, 504],

    /*
    |--------------------------------------------------------------------------
    | Ignored Exception Classes
    |--------------------------------------------------------------------------
    |
    | These exception classes will never trigger an email, regardless of the
    | HTTP status code.
    |
    */
    'ignored_exceptions' => [
        // \Illuminate\Auth\AuthenticationException::class,
        // \Illuminate\Validation\ValidationException::class,
        // \Symfony\Component\HttpKernel\Exception\NotFoundHttpException::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Include Request Details
    |--------------------------------------------------------------------------
    |
    | When true, the email will include URL, HTTP method, headers, and
    | input data from the request that triggered the exception.
    |
    */
    'include_request' => env('ERROR_MAILER_INCLUDE_REQUEST', true),

    /*
    |--------------------------------------------------------------------------
    | Sensitive Input Keys (masked in email)
    |--------------------------------------------------------------------------
    |
    | These request input keys will be redacted from the email for security.
    |
    */
    'sensitive_keys' => [
        'password',
        'password_confirmation',
        'token',
        'secret',
        'api_key',
        'card_number',
        'cvv',
    ],

    /*
    |--------------------------------------------------------------------------
    | Throttle (Cooldown) in Minutes
    |--------------------------------------------------------------------------
    |
    | To prevent email flooding for the same exception, you can set a cooldown
    | period (in minutes). The same exception class + message will only be
    | emailed once within this window. Set to 0 to disable throttling.
    | Requires a working cache driver (not 'array').
    |
    */
    'throttle_minutes' => env('ERROR_MAILER_THROTTLE', 5),

];
