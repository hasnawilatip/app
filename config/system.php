<?php

return [

    /*
    |--------------------------------------------------------------------------
    | System Settings
    |--------------------------------------------------------------------------
    |
    | These settings control system-wide functionality
    |
    */

    // Application settings
    'app_name' => env('SYSTEM_APP_NAME', 'Sistem Manajemen Yayasan'),
    'app_version' => env('SYSTEM_APP_VERSION', '1.0.0'),
    'app_logo' => env('SYSTEM_APP_LOGO', ''),

    // Date and time settings
    'timezone' => env('SYSTEM_TIMEZONE', 'Asia/Jakarta'),
    'date_format' => env('SYSTEM_DATE_FORMAT', 'd/m/Y'),
    'time_format' => env('SYSTEM_TIME_FORMAT', 'H:i'),
    'datetime_format' => env('SYSTEM_DATETIME_FORMAT', 'd/m/Y H:i'),

    // Pagination settings
    'pagination_size' => env('SYSTEM_PAGINATION_SIZE', 20),
    'max_pagination_size' => env('SYSTEM_MAX_PAGINATION_SIZE', 100),

    // Cache settings
    'cache_enabled' => env('SYSTEM_CACHE_ENABLED', true),
    'cache_ttl' => env('SYSTEM_CACHE_TTL', 3600), // seconds
    'config_cache_ttl' => env('SYSTEM_CONFIG_CACHE_TTL', 86400), // 24 hours

    // Security settings
    'session_timeout' => env('SYSTEM_SESSION_TIMEOUT', 120), // minutes
    'max_login_attempts' => env('SYSTEM_MAX_LOGIN_ATTEMPTS', 5),
    'lockout_duration' => env('SYSTEM_LOCKOUT_DURATION', 900), // seconds

    // File upload settings
    'max_file_size' => env('SYSTEM_MAX_FILE_SIZE', 10240), // KB
    'allowed_file_types' => ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'xls', 'xlsx'],
    'upload_path' => env('SYSTEM_UPLOAD_PATH', 'uploads'),

    // Backup settings
    'backup_enabled' => env('SYSTEM_BACKUP_ENABLED', false),
    'backup_schedule' => env('SYSTEM_BACKUP_SCHEDULE', 'daily'),
    'backup_retention_days' => env('SYSTEM_BACKUP_RETENTION_DAYS', 30),

    // Maintenance mode
    'maintenance_mode' => env('SYSTEM_MAINTENANCE_MODE', false),
    'maintenance_message' => env('SYSTEM_MAINTENANCE_MESSAGE', 'Sistem sedang dalam pemeliharaan. Silakan coba lagi nanti.'),

    // Logging settings
    'log_level' => env('SYSTEM_LOG_LEVEL', 'info'),
    'log_retention_days' => env('SYSTEM_LOG_RETENTION_DAYS', 30),

    // Performance settings
    'enable_query_log' => env('SYSTEM_ENABLE_QUERY_LOG', false),
    'slow_query_threshold' => env('SYSTEM_SLOW_QUERY_THRESHOLD', 1000), // milliseconds

];
