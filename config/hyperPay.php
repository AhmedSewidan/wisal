<?php

return [

    /*
    |--------------------------------------------------------------------------
    | HyperPay Mode
    |--------------------------------------------------------------------------
    |
    | Mode only values: "test" or "live"
    |
    */

    "mode" => env("HYPERPAY_MODE","test") ,

    /*
    |--------------------------------------------------------------------------
    | HyperPay currency
    |--------------------------------------------------------------------------
    | EGP , SAR , USD, .. etc
    */

    "currency" => "SAR",

    /*
    |--------------------------------------------------------------------------
    | Access Token
    |--------------------------------------------------------------------------
    |
    | Your access token to enable integration with hyperpay
    |
    */

    "token" =>  env("HYPERPAY_TOKEN","OGFjN2E0Yzk4YTQ2N2M1YzAxOGE0Njk4MmFmMTAwMjh8WEdGRkpNNEUyeA"),

    /*
     |--------------------------------------------------------------------------
     | Brands [VisaMaster,StcPay,Mada,Amex,Apple] and entity Id's
     |--------------------------------------------------------------------------
     |
     | You must put entityId your own for each Brand
     |
     */

    'entityIds' => [
        'VISA MASTER' => env("HYPERPAY_VISA_MASTER_KEY","8ac7a4c98a467c5c018a469942ac002c"),
        'STC_PAY'     => "",
        'MADA'        => env("HYPERPAY_MADA","8ac7a4c98a467c5c018a469a479e0030"),
        'APPLEPAY'    => "",
        'AMEX'        => ""
    ],

    "active_payments"=> [
        
        'visa' => [
            'id' => 'visa',
            'key' => 'VISA MASTER',
            'photo_path' => '/front/img/payment-methods/visa.png',
        ],
        
        'master_card' => [
            'id' => 'master_card',
            'key' => 'VISA MASTER',
            'photo_path' => '/front/img/payment-methods/card.png',
        ],
        
        'mada' => [
            'id' => 'mada',
            'key' => 'MADA',
            'photo_path' => '/front/img/payment-methods/mada.png',
        ],
    ],
    /*
    |--------------------------------------------------------------------------
    | Payment Request url
    |--------------------------------------------------------------------------
    */

    "request_test_url" => "https://test.oppwa.com/v1/checkouts",
    "request_live_url" => "https://oppwa.com/v1/checkouts",
    
    "response_test_url" => "https://test.oppwa.com/",
    "response_live_url" => "https://oppwa.com/",

    'view_test_url' => 'https://test.oppwa.com/v1/paymentWidgets.js?checkoutId=',
    'view_live_url' => 'https://oppwa.com/v1/paymentWidgets.js?checkoutId=',

    'direct_checkout_test_url' => 'https://eu-test.oppwa.com/v1/payments',
    'direct_checkout_live_url' => 'https://oppwa.com/v1/payments',

];