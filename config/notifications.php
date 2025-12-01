<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Notification Settings
    |--------------------------------------------------------------------------
    |
    | These settings control notification functionality
    |
    */

    // Email notifications
    'email_enabled' => env('NOTIFICATION_EMAIL_ENABLED', true),
    'email_from_name' => env('NOTIFICATION_EMAIL_FROM_NAME', 'Sistem Yayasan'),
    'email_from_address' => env('NOTIFICATION_EMAIL_FROM_ADDRESS', 'no-reply@yayasan.com'),
    'email_templates_path' => env('NOTIFICATION_EMAIL_TEMPLATES_PATH', 'emails'),

    // SMS notifications
    'sms_enabled' => env('NOTIFICATION_SMS_ENABLED', false),
    'sms_provider' => env('NOTIFICATION_SMS_PROVIDER', 'twilio'),
    'sms_api_key' => env('NOTIFICATION_SMS_API_KEY', ''),
    'sms_api_secret' => env('NOTIFICATION_SMS_API_SECRET', ''),
    'sms_sender_id' => env('NOTIFICATION_SMS_SENDER_ID', 'Yayasan'),

    // WhatsApp notifications
    'whatsapp_enabled' => env('NOTIFICATION_WHATSAPP_ENABLED', false),
    'whatsapp_api_url' => env('NOTIFICATION_WHATSAPP_API_URL', ''),
    'whatsapp_api_token' => env('NOTIFICATION_WHATSAPP_API_TOKEN', ''),
    'whatsapp_sender_number' => env('NOTIFICATION_WHATSAPP_SENDER_NUMBER', ''),

    // Push notifications
    'push_enabled' => env('NOTIFICATION_PUSH_ENABLED', false),
    'firebase_server_key' => env('NOTIFICATION_FIREBASE_SERVER_KEY', ''),

    // Notification types and their default settings
    'types' => [
        'payment_reminder' => [
            'enabled' => true,
            'channels' => ['email', 'sms'],
            'schedule' => [7, 3, 1], // days before due date
        ],
        'payment_received' => [
            'enabled' => true,
            'channels' => ['email'],
            'immediate' => true,
        ],
        'payment_overdue' => [
            'enabled' => true,
            'channels' => ['email', 'sms'],
            'schedule' => [1, 7, 14, 30], // days after due date
        ],
        'student_absence' => [
            'enabled' => true,
            'channels' => ['email', 'whatsapp'],
            'immediate' => true,
        ],
        'grade_published' => [
            'enabled' => true,
            'channels' => ['email'],
            'immediate' => false,
        ],
        'announcement' => [
            'enabled' => true,
            'channels' => ['email', 'push'],
            'immediate' => true,
        ],
        'system_maintenance' => [
            'enabled' => true,
            'channels' => ['email'],
            'advance_notice_hours' => 24,
        ],
        'backup_completed' => [
            'enabled' => false,
            'channels' => ['email'],
            'recipients' => ['admin'],
        ],
        'user_registration' => [
            'enabled' => true,
            'channels' => ['email'],
            'immediate' => true,
        ],
        'password_reset' => [
            'enabled' => true,
            'channels' => ['email'],
            'immediate' => true,
        ],
    ],

    // Rate limiting
    'rate_limit_per_minute' => env('NOTIFICATION_RATE_LIMIT_PER_MINUTE', 60),
    'rate_limit_per_hour' => env('NOTIFICATION_RATE_LIMIT_PER_HOUR', 1000),

    // Queue settings
    'queue_enabled' => env('NOTIFICATION_QUEUE_ENABLED', true),
    'queue_name' => env('NOTIFICATION_QUEUE_NAME', 'notifications'),
    'retry_attempts' => env('NOTIFICATION_RETRY_ATTEMPTS', 3),
    'retry_delay' => env('NOTIFICATION_RETRY_DELAY', 300), // seconds

    // Template settings
    'template_cache_enabled' => env('NOTIFICATION_TEMPLATE_CACHE_ENABLED', true),
    'template_cache_ttl' => env('NOTIFICATION_TEMPLATE_CACHE_TTL', 3600), // seconds

    // Default notification preferences for new users
    'default_user_preferences' => [
        'email_notifications' => true,
        'sms_notifications' => false,
        'whatsapp_notifications' => false,
        'push_notifications' => true,
        'notification_types' => [
            'payment_reminder' => true,
            'payment_received' => true,
            'payment_overdue' => true,
            'student_absence' => true,
            'grade_published' => true,
            'announcement' => true,
        ],
    ],

];
