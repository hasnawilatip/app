<?php

namespace App\Helpers;

use App\Services\ConfigurationService;

if (!function_exists('config_get')) {
    /**
     * Get configuration value with entity support
     */
    function config_get($key, $entityType = null, $entityId = null, $default = null)
    {
        return ConfigurationService::get($key, $entityType, $entityId, $default);
    }
}

if (!function_exists('config_set')) {
    /**
     * Set configuration value with entity support
     */
    function config_set($key, $value, $entityType = null, $entityId = null, $options = [])
    {
        return ConfigurationService::set($key, $value, $entityType, $entityId, $options);
    }
}

if (!function_exists('config_global')) {
    /**
     * Get global configuration value
     */
    function config_global($key, $default = null)
    {
        return ConfigurationService::global($key, $default);
    }
}

if (!function_exists('config_for_lembaga')) {
    /**
     * Get configuration for specific lembaga
     */
    function config_for_lembaga($key, $lembagaId, $default = null)
    {
        return ConfigurationService::forLembaga($key, $lembagaId, $default);
    }
}

if (!function_exists('config_for_jenjang')) {
    /**
     * Get configuration for specific jenjang
     */
    function config_for_jenjang($key, $jenjangId, $default = null)
    {
        return ConfigurationService::forJenjang($key, $jenjangId, $default);
    }
}

if (!function_exists('config_for_user')) {
    /**
     * Get configuration for specific user
     */
    function config_for_user($key, $userId, $default = null)
    {
        return ConfigurationService::forUser($key, $userId, $default);
    }
}

if (!function_exists('config_with_fallback')) {
    /**
     * Get configuration with fallback hierarchy
     */
    function config_with_fallback($key, $userId = null, $lembagaId = null, $jenjangId = null, $default = null)
    {
        return ConfigurationService::getWithFallback($key, $userId, $lembagaId, $jenjangId, $default);
    }
}

// Academic helpers
if (!function_exists('max_students_per_class')) {
    function max_students_per_class($lembagaId = null)
    {
        return ConfigurationService::getMaxStudentsPerClass($lembagaId);
    }
}

if (!function_exists('default_jam_per_minggu')) {
    function default_jam_per_minggu($jenjangId = null)
    {
        return ConfigurationService::getDefaultJamPerMinggu($jenjangId);
    }
}

if (!function_exists('max_jam_per_hari')) {
    function max_jam_per_hari($lembagaId = null)
    {
        return ConfigurationService::getMaxJamPerHari($lembagaId);
    }
}

// Financial helpers
if (!function_exists('currency_symbol')) {
    function currency_symbol()
    {
        return ConfigurationService::getCurrencySymbol();
    }
}

if (!function_exists('currency_format')) {
    function currency_format($amount)
    {
        $symbol = ConfigurationService::getCurrencySymbol();
        return $symbol . ' ' . number_format($amount, 0, ',', '.');
    }
}

if (!function_exists('late_payment_penalty')) {
    function late_payment_penalty($lembagaId = null)
    {
        return ConfigurationService::getLatePaymentPenalty($lembagaId);
    }
}

if (!function_exists('payment_due_days')) {
    function payment_due_days($lembagaId = null)
    {
        return ConfigurationService::getPaymentDueDays($lembagaId);
    }
}

// System helpers
if (!function_exists('app_name')) {
    function app_name()
    {
        return ConfigurationService::getAppName();
    }
}

if (!function_exists('date_format')) {
    function date_format()
    {
        return ConfigurationService::getDateFormat();
    }
}

if (!function_exists('format_date')) {
    function format_date($date)
    {
        $format = ConfigurationService::getDateFormat();
        return date($format, strtotime($date));
    }
}

if (!function_exists('pagination_size')) {
    function pagination_size($userId = null)
    {
        return ConfigurationService::getPaginationSize($userId);
    }
}

if (!function_exists('is_maintenance_mode')) {
    function is_maintenance_mode()
    {
        return ConfigurationService::isMaintenanceMode();
    }
}

// Notification helpers
if (!function_exists('is_email_notification_enabled')) {
    function is_email_notification_enabled($userId = null)
    {
        return ConfigurationService::isEmailNotificationEnabled($userId);
    }
}

if (!function_exists('is_sms_notification_enabled')) {
    function is_sms_notification_enabled($userId = null)
    {
        return ConfigurationService::isSmsNotificationEnabled($userId);
    }
}

if (!function_exists('is_whatsapp_notification_enabled')) {
    function is_whatsapp_notification_enabled($userId = null)
    {
        return ConfigurationService::isWhatsAppNotificationEnabled($userId);
    }
}

if (!function_exists('payment_reminder_days')) {
    function payment_reminder_days($lembagaId = null)
    {
        return ConfigurationService::getPaymentReminderDays($lembagaId);
    }
}
