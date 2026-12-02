<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Tax Configuration
    |--------------------------------------------------------------------------
    |
    | Default tax rate applied to invoices
    |
    */
    'tax_rate' => env('TAX_RATE', 0.10),

    /*
    |--------------------------------------------------------------------------
    | Invoice Configuration
    |--------------------------------------------------------------------------
    |
    | Invoice number prefix and settings
    |
    */
    'invoice' => [
        'prefix' => env('INVOICE_PREFIX', 'INV'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Currency Configuration
    |--------------------------------------------------------------------------
    |
    | Default currency for invoices and payments
    |
    */
    'currency' => env('CURRENCY', 'USD'),
];
