<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\CacheService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MaintenanceCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'app:maintenance 
                            {action : Action to perform (cache-clear, cache-warm, optimize, cleanup)}
                            {--force : Force the operation without confirmation}';

    /**
     * The console command description.
     */
    protected $description = 'Perform application maintenance tasks';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $action = $this->argument('action');
        $force = $this->option('force');

        $this->info("Starting maintenance task: {$action}");

        try {
            switch ($action) {
                case 'cache-clear':
                    $this->clearCache($force);
                    break;

                case 'cache-warm':
                    $this->warmCache();
                    break;

                case 'optimize':
                    $this->optimizeApplication();
                    break;

                case 'cleanup':
                    $this->cleanupDatabase($force);
                    break;

                default:
                    $this->error("Unknown action: {$action}");
                    $this->showAvailableActions();
                    return 1;
            }

            $this->info("Maintenance task completed successfully!");
            return 0;

        } catch (\Exception $e) {
            $this->error("Maintenance task failed: {$e->getMessage()}");
            Log::error('Maintenance command failed', [
                'action' => $action,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return 1;
        }
    }

    /**
     * Clear application cache
     */
    private function clearCache(bool $force): void
    {
        if (!$force && !$this->confirm('Are you sure you want to clear all cache?')) {
            $this->info('Cache clear cancelled.');
            return;
        }

        $this->info('Clearing application cache...');

        // Clear Laravel caches
        $this->call('cache:clear');
        $this->call('config:clear');
        $this->call('route:clear');
        $this->call('view:clear');

        // Clear custom cache
        \Illuminate\Support\Facades\Cache::flush();
        
        $this->info('✓ All caches cleared');
    }

    /**
     * Warm up application cache
     */
    private function warmCache(): void
    {
        $this->info('Warming up application cache...');

        // Cache config and routes
        $this->call('config:cache');
        $this->call('route:cache');

        // Warm up custom cache
        $cacheService = app(CacheService::class);
        $cacheService->warmUpCache();

        $this->info('✓ Cache warmed up');
    }

    /**
     * Optimize application performance
     */
    private function optimizeApplication(): void
    {
        $this->info('Optimizing application...');

        // Clear and warm cache
        $this->clearCache(true);
        $this->warmCache();

        // Optimize autoloader
        $this->call('optimize');

        $this->info('✓ Application optimized');
    }

    /**
     * Cleanup database
     */
    private function cleanupDatabase(bool $force): void
    {
        if (!$force && !$this->confirm('Are you sure you want to cleanup database?')) {
            $this->info('Database cleanup cancelled.');
            return;
        }

        $this->info('Cleaning up database...');

        // Cleanup old error logs (older than 30 days)
        $deleted = DB::table('error_logs')
            ->where('created_at', '<', now()->subDays(30))
            ->delete();
        
        $this->info("✓ Deleted {$deleted} old error logs");

        // Cleanup old notification logs (older than 7 days)
        $deleted = DB::table('notifications')
            ->where('created_at', '<', now()->subDays(7))
            ->where('read_at', '!=', null)
            ->delete();
        
        $this->info("✓ Deleted {$deleted} old notifications");

        // Cleanup old analytics events (older than 60 days)
        if (DB::getSchemaBuilder()->hasTable('analytics_events')) {
            $deleted = DB::table('analytics_events')
                ->where('created_at', '<', now()->subDays(60))
                ->delete();
            
            $this->info("✓ Deleted {$deleted} old analytics events");
        }

        $this->info('✓ Database cleanup completed');
    }

    /**
     * Show available actions
     */
    private function showAvailableActions(): void
    {
        $this->info('Available maintenance actions:');
        $this->line('  cache-clear  - Clear all application caches');
        $this->line('  cache-warm   - Warm up application caches');
        $this->line('  optimize     - Full application optimization');
        $this->line('  cleanup      - Database cleanup');
    }
}
