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

    'postmark'  => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend'    => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses'       => [
        'key'    => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack'     => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel'              => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'razorpay'  => [
        'key_id'     => env('RAZORPAY_KEY_ID'),
        'key_secret' => env('RAZORPAY_KEY_SECRET'),
        'currency'   => env('RAZORPAY_CURRENCY', 'INR'),
    ],

    'payu'      => [
        'mode'        => env('PAYU_MODE', 'test'),
        'key'         => env('PAYU_KEY'),
        'salt'        => env('PAYU_SALT'),
        'payment_url' => env('PAYU_PAYMENT_URL'),
    ],

    'shipmozo'  => [
        'base_url'       => env('SHIPMOZO_BASE_URL'),
        'public_key'     => env('SHIPMOZO_PUBLIC_KEY'),
        'private_key'    => env('SHIPMOZO_PRIVATE_KEY'),
        'warehouse_id'   => env('SHIPMOZO_WAREHOUSE_ID'),
        'pickup_pincode' => env('SHIPMOZO_PICKUP_PINCODE'),
    ],

    'way2chats' => [
        'url'          => env('WAY2CHATS_API_URL'),
        'api_key'      => env('WAY2CHATS_API_KEY'),
        'phone_no_id'  => env('WAY2CHATS_PHONE_NO_ID'),
        'otp_template' => env('WAY2CHATS_OTP_TEMPLATE'),
    ],

];
