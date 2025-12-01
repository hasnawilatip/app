<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class ValidateEnvironmentCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'app:validate-env {--fix : Attempt to fix issues automatically}';

    /**
     * The console command description.
     */
    protected $description = 'Validate environment configuration and database connectivity';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Validating environment configuration...');
        
        $issues = [];
        $fixes = [];

        // Check required environment variables
        $requiredEnvVars = [
            'APP_NAME',
            'APP_ENV',
            'APP_KEY',
            'APP_DEBUG',
            'APP_URL',
            'DB_CONNECTION',
            'DB_HOST',
            'DB_PORT',
            'DB_DATABASE',
            'DB_USERNAME',
        ];

        $this->info('📋 Checking required environment variables...');
        foreach ($requiredEnvVars as $var) {
            if (!env($var)) {
                $issues[] = "Missing required environment variable: {$var}";
                $this->error("✗ {$var} is not set");
            } else {
                $this->info("✓ {$var} is set");
            }
        }

        // Check database connectivity
        $this->info('🔌 Testing database connection...');
        try {
            DB::connection()->getPdo();
            $this->info('✓ Database connection successful');
            
            // Test query performance
            $start = microtime(true);
            DB::select('SELECT 1');
            $duration = microtime(true) - $start;
            
            if ($duration > 0.1) {
                $issues[] = "Database response time is slow: {$duration}s";
                $this->warn("⚠ Database response time: " . round($duration * 1000, 2) . "ms");
            } else {
                $this->info("✓ Database response time: " . round($duration * 1000, 2) . "ms");
            }
            
        } catch (\Exception $e) {
            $issues[] = "Database connection failed: " . $e->getMessage();
            $this->error("✗ Database connection failed");
        }

        // Check cache configuration
        $this->info('💾 Testing cache configuration...');
        try {
            Cache::put('test_key', 'test_value', 60);
            $value = Cache::get('test_key');
            
            if ($value === 'test_value') {
                $this->info('✓ Cache is working');
                Cache::forget('test_key');
            } else {
                $issues[] = "Cache is not working properly";
                $this->error("✗ Cache test failed");
            }
        } catch (\Exception $e) {
            $issues[] = "Cache error: " . $e->getMessage();
            $this->error("✗ Cache error: " . $e->getMessage());
        }

        // Check file permissions
        $this->info('📁 Checking file permissions...');
        $writablePaths = [
            storage_path('logs'),
            storage_path('framework/cache'),
            storage_path('framework/sessions'),
            storage_path('framework/views'),
            storage_path('app'),
            base_path('bootstrap/cache'),
        ];

        foreach ($writablePaths as $path) {
            if (!is_writable($path)) {
                $issues[] = "Path not writable: {$path}";
                $this->error("✗ {$path} is not writable");
                
                if ($this->option('fix')) {
                    try {
                        chmod($path, 0775);
                        $fixes[] = "Fixed permissions for: {$path}";
                        $this->info("🔧 Fixed permissions for: {$path}");
                    } catch (\Exception $e) {
                        $this->error("Failed to fix permissions for: {$path}");
                    }
                }
            } else {
                $this->info("✓ {$path} is writable");
            }
        }

        // Check for debug mode in production
        if (env('APP_ENV') === 'production' && env('APP_DEBUG') === true) {
            $issues[] = "DEBUG mode is enabled in production environment";
            $this->error("✗ DEBUG mode should be disabled in production");
            
            if ($this->option('fix')) {
                // This would require editing .env file
                $fixes[] = "Recommended: Set APP_DEBUG=false in .env";
                $this->warn("🔧 Recommendation: Set APP_DEBUG=false in .env");
            }
        }

        // Check for security configurations
        $this->info('🔒 Checking security configurations...');
        
        if (!env('APP_KEY')) {
            $issues[] = "APP_KEY is not set";
            $this->error("✗ APP_KEY is not set");
            
            if ($this->option('fix')) {
                $this->call('key:generate');
                $fixes[] = "Generated new APP_KEY";
            }
        } else {
            $this->info("✓ APP_KEY is set");
        }

        // Summary
        $this->newLine();
        if (empty($issues)) {
            $this->info('🎉 Environment validation passed! No issues found.');
        } else {
            $this->error('⚠ Environment validation found ' . count($issues) . ' issues:');
            foreach ($issues as $issue) {
                $this->line("  • {$issue}");
            }
        }

        if (!empty($fixes)) {
            $this->newLine();
            $this->info('🔧 Applied fixes:');
            foreach ($fixes as $fix) {
                $this->line("  • {$fix}");
            }
        }

        return empty($issues) ? 0 : 1;
    }
}
