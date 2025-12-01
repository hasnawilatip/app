<?php

namespace App\Providers;

use App\Services\ConfigurationService;
use Illuminate\Support\ServiceProvider;

class ConfigurationServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        // Register ConfigurationService as singleton
        $this->app->singleton(ConfigurationService::class, function ($app) {
            return new ConfigurationService();
        });

        // Register alias for easier access
        $this->app->alias(ConfigurationService::class, 'config.service');
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        // Load configurations into Laravel config at boot time
        $this->loadGlobalConfigurations();
        
        // Set application configurations
        $this->setApplicationConfigurations();
    }

    /**
     * Load global configurations into Laravel config
     */
    protected function loadGlobalConfigurations(): void
    {
        try {
            // Academic configurations
            config(['academic.max_students_per_class' => ConfigurationService::global('max_students_per_class', 30)]);
            config(['academic.default_jam_per_minggu' => ConfigurationService::global('default_jam_per_minggu', 2)]);
            config(['academic.max_jam_per_hari' => ConfigurationService::global('max_jam_per_hari', 8)]);
            config(['academic.tahun_ajaran_default' => ConfigurationService::global('tahun_ajaran_default', '2024/2025')]);

            // Financial configurations
            config(['financial.currency' => ConfigurationService::global('currency', 'IDR')]);
            config(['financial.currency_symbol' => ConfigurationService::global('currency_symbol', 'Rp')]);
            config(['financial.late_payment_penalty' => ConfigurationService::global('late_payment_penalty', 5)]);
            config(['financial.payment_due_days' => ConfigurationService::global('payment_due_days', 30)]);
            config(['financial.payment_methods' => ConfigurationService::global('payment_methods', ['cash', 'bank_transfer', 'online'])]);

            // System configurations
            config(['system.app_name' => ConfigurationService::global('app_name', 'Sistem Manajemen Yayasan')]);
            config(['system.timezone' => ConfigurationService::global('timezone', 'Asia/Jakarta')]);
            config(['system.date_format' => ConfigurationService::global('date_format', 'd/m/Y')]);
            config(['system.pagination_size' => ConfigurationService::global('pagination_size', 20)]);
            config(['system.cache_enabled' => ConfigurationService::global('cache_enabled', true)]);
            config(['system.maintenance_mode' => ConfigurationService::global('maintenance_mode', false)]);

            // Notification configurations
            config(['notifications.email_enabled' => ConfigurationService::global('email_notifications', true)]);
            config(['notifications.sms_enabled' => ConfigurationService::global('sms_notifications', false)]);
            config(['notifications.whatsapp_enabled' => ConfigurationService::global('whatsapp_notifications', false)]);
            config(['notifications.payment_reminder_days' => ConfigurationService::global('payment_reminder_days', [7, 3, 1])]);

        } catch (\Exception $e) {
            // Silently fail during migrations or when database is not ready
            \Log::info('ConfigurationServiceProvider: Database not ready yet, using defaults');
        }
    }

    /**
     * Set application-level configurations
     */
    protected function setApplicationConfigurations(): void
    {
        try {
            // Set application name
            $appName = ConfigurationService::global('app_name');
            if ($appName) {
                config(['app.name' => $appName]);
            }

            // Set timezone
            $timezone = ConfigurationService::global('timezone');
            if ($timezone) {
                config(['app.timezone' => $timezone]);
                date_default_timezone_set($timezone);
            }

            // Set cache configuration
            $cacheEnabled = ConfigurationService::global('cache_enabled', true);
            if (!$cacheEnabled) {
                config(['cache.default' => 'array']);
            }

        } catch (\Exception $e) {
            // Silently fail during migrations or when database is not ready
            \Log::info('ConfigurationServiceProvider: Could not set application configurations');
        }
    }
}
