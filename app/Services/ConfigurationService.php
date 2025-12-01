<?php

namespace App\Services;

use App\Models\Configuration;
use Illuminate\Support\Facades\Cache;

class ConfigurationService
{
    /**
     * Get configuration value
     */
    public static function get($key, $entityType = null, $entityId = null, $default = null)
    {
        return Configuration::getValue($key, $entityType, $entityId, $default);
    }

    /**
     * Set configuration value
     */
    public static function set($key, $value, $entityType = null, $entityId = null, $options = [])
    {
        return Configuration::setValue($key, $value, $entityType, $entityId, $options);
    }

    /**
     * Get global configuration
     */
    public static function global($key, $default = null)
    {
        return Configuration::getGlobal($key, $default);
    }

    /**
     * Set global configuration
     */
    public static function setGlobal($key, $value, $options = [])
    {
        return Configuration::setGlobal($key, $value, $options);
    }

    /**
     * Get configuration for specific lembaga
     */
    public static function forLembaga($key, $lembagaId, $default = null)
    {
        return Configuration::getForEntity($key, 'lembaga', $lembagaId, $default);
    }

    /**
     * Set configuration for specific lembaga
     */
    public static function setForLembaga($key, $value, $lembagaId, $options = [])
    {
        return Configuration::setValue($key, $value, 'lembaga', $lembagaId, $options);
    }

    /**
     * Get configuration for specific jenjang
     */
    public static function forJenjang($key, $jenjangId, $default = null)
    {
        return Configuration::getForEntity($key, 'jenjang', $jenjangId, $default);
    }

    /**
     * Set configuration for specific jenjang
     */
    public static function setForJenjang($key, $value, $jenjangId, $options = [])
    {
        return Configuration::setValue($key, $value, 'jenjang', $jenjangId, $options);
    }

    /**
     * Get configuration for specific user
     */
    public static function forUser($key, $userId, $default = null)
    {
        return Configuration::getForEntity($key, 'user', $userId, $default);
    }

    /**
     * Set configuration for specific user
     */
    public static function setForUser($key, $value, $userId, $options = [])
    {
        return Configuration::setValue($key, $value, 'user', $userId, $options);
    }

    /**
     * Get all configurations for entity
     */
    public static function getAllForEntity($entityType, $entityId = null, $category = null)
    {
        return Configuration::getAllForEntity($entityType, $entityId, $category);
    }

    /**
     * Academic configuration helpers
     */
    public static function getMaxStudentsPerClass($lembagaId = null)
    {
        return $lembagaId 
            ? self::forLembaga('max_students_per_class', $lembagaId, 30)
            : self::global('max_students_per_class', 30);
    }

    public static function getDefaultJamPerMinggu($jenjangId = null)
    {
        return $jenjangId 
            ? self::forJenjang('default_jam_per_minggu', $jenjangId, 2)
            : self::global('default_jam_per_minggu', 2);
    }

    public static function getMaxJamPerHari($lembagaId = null)
    {
        return $lembagaId 
            ? self::forLembaga('max_jam_per_hari', $lembagaId, 8)
            : self::global('max_jam_per_hari', 8);
    }

    /**
     * Financial configuration helpers
     */
    public static function getCurrency()
    {
        return self::global('currency', 'IDR');
    }

    public static function getCurrencySymbol()
    {
        return self::global('currency_symbol', 'Rp');
    }

    public static function getLatePaymentPenalty($lembagaId = null)
    {
        return $lembagaId 
            ? self::forLembaga('late_payment_penalty', $lembagaId, 5)
            : self::global('late_payment_penalty', 5);
    }

    public static function getPaymentDueDays($lembagaId = null)
    {
        return $lembagaId 
            ? self::forLembaga('payment_due_days', $lembagaId, 30)
            : self::global('payment_due_days', 30);
    }

    /**
     * System configuration helpers
     */
    public static function getAppName()
    {
        return self::global('app_name', 'Sistem Manajemen Yayasan');
    }

    public static function getTimezone()
    {
        return self::global('timezone', 'Asia/Jakarta');
    }

    public static function getDateFormat()
    {
        return self::global('date_format', 'd/m/Y');
    }

    public static function getPaginationSize($userId = null)
    {
        return $userId 
            ? self::forUser('pagination_size', $userId, 20)
            : self::global('pagination_size', 20);
    }

    public static function isCacheEnabled()
    {
        return self::global('cache_enabled', true);
    }

    public static function isMaintenanceMode()
    {
        return self::global('maintenance_mode', false);
    }

    /**
     * Notification configuration helpers
     */
    public static function isEmailNotificationEnabled($userId = null)
    {
        return $userId 
            ? self::forUser('email_notifications', $userId, true)
            : self::global('email_notifications', true);
    }

    public static function isSmsNotificationEnabled($userId = null)
    {
        return $userId 
            ? self::forUser('sms_notifications', $userId, false)
            : self::global('sms_notifications', false);
    }

    public static function isWhatsAppNotificationEnabled($userId = null)
    {
        return $userId 
            ? self::forUser('whatsapp_notifications', $userId, false)
            : self::global('whatsapp_notifications', false);
    }

    public static function getPaymentReminderDays($lembagaId = null)
    {
        $days = $lembagaId 
            ? self::forLembaga('payment_reminder_days', $lembagaId, [7, 3, 1])
            : self::global('payment_reminder_days', [7, 3, 1]);
        
        return is_array($days) ? $days : [7, 3, 1];
    }

    /**
     * Template and default configurations
     */
    public static function getKurikulumTemplate($jenjang = null)
    {
        $template = self::global('kurikulum_template', []);
        
        if ($jenjang && isset($template[$jenjang])) {
            return $template[$jenjang];
        }
        
        return $template;
    }

    public static function getPaymentMethods()
    {
        return self::global('payment_methods', ['cash', 'bank_transfer', 'online']);
    }

    /**
     * Clear all configuration cache
     */
    public static function clearCache()
    {
        Configuration::clearCache();
    }

    /**
     * Get configuration with fallback hierarchy
     * Priority: User -> Lembaga -> Jenjang -> Global
     */
    public static function getWithFallback($key, $userId = null, $lembagaId = null, $jenjangId = null, $default = null)
    {
        // Try user-specific first
        if ($userId) {
            $value = self::forUser($key, $userId);
            if ($value !== null) return $value;
        }

        // Try lembaga-specific
        if ($lembagaId) {
            $value = self::forLembaga($key, $lembagaId);
            if ($value !== null) return $value;
        }

        // Try jenjang-specific
        if ($jenjangId) {
            $value = self::forJenjang($key, $jenjangId);
            if ($value !== null) return $value;
        }

        // Fall back to global
        return self::global($key, $default);
    }
}
