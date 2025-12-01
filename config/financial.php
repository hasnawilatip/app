<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Financial Settings
    |--------------------------------------------------------------------------
    |
    | These settings control financial-related functionality
    |
    */

    // Currency settings
    'currency' => env('FINANCIAL_CURRENCY', 'IDR'),
    'currency_symbol' => env('FINANCIAL_CURRENCY_SYMBOL', 'Rp'),
    'currency_decimal_places' => env('FINANCIAL_CURRENCY_DECIMAL_PLACES', 0),

    // Payment settings
    'payment_due_days' => env('FINANCIAL_PAYMENT_DUE_DAYS', 30),
    'late_payment_penalty' => env('FINANCIAL_LATE_PAYMENT_PENALTY', 5), // percentage
    'payment_grace_period' => env('FINANCIAL_PAYMENT_GRACE_PERIOD', 3), // days

    // Payment methods
    'payment_methods' => [
        'cash' => 'Tunai',
        'bank_transfer' => 'Transfer Bank',
        'online' => 'Payment Gateway',
        'check' => 'Cek/Giro',
    ],

    // Bank accounts
    'default_bank_account' => env('FINANCIAL_DEFAULT_BANK_ACCOUNT', ''),
    'bank_accounts' => [
        // Can be overridden via configuration system
    ],

    // Invoice settings
    'invoice_prefix' => env('FINANCIAL_INVOICE_PREFIX', 'INV'),
    'invoice_number_format' => env('FINANCIAL_INVOICE_NUMBER_FORMAT', '{prefix}-{year}-{month}-{number}'),
    'invoice_due_reminder_days' => [7, 3, 1], // Days before due date

    // Receipt settings
    'receipt_prefix' => env('FINANCIAL_RECEIPT_PREFIX', 'RCP'),
    'receipt_number_format' => env('FINANCIAL_RECEIPT_NUMBER_FORMAT', '{prefix}-{year}-{month}-{number}'),

    // Discount settings
    'max_discount_percentage' => env('FINANCIAL_MAX_DISCOUNT_PERCENTAGE', 20),
    'early_payment_discount' => env('FINANCIAL_EARLY_PAYMENT_DISCOUNT', 2), // percentage

    // Tax settings
    'tax_enabled' => env('FINANCIAL_TAX_ENABLED', false),
    'tax_percentage' => env('FINANCIAL_TAX_PERCENTAGE', 0),

];
