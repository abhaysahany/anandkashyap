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

    'sms' => [
        'enabled' => env('SMS_ENABLED', true),
        'url' => env('SMS_API_URL', 'http://cpassweb.in/api/SmsApi/SendSingleApi'),
        'user' => env('SMS_USER'),
        'password' => env('SMS_PASSWORD'),
        'sender_id' => env('SMS_SENDER_ID'),
        'entity_id' => env('SMS_ENTITY_ID'),
        'template_id' => env('SMS_TEMPLATE_ID'),
        'case_date_template_id' => env('SMS_CASE_DATE_TEMPLATE_ID', '1207173208557505837'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
