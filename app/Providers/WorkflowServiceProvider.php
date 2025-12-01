<?php

namespace App\Providers;

use App\Services\WorkflowEngine;
use App\Observers\WorkflowObserver;
use Illuminate\Support\ServiceProvider;
use Illuminate\Console\Scheduling\Schedule;

class WorkflowServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Register WorkflowEngine as singleton
        $this->app->singleton(WorkflowEngine::class, function ($app) {
            return new WorkflowEngine();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Register scheduled tasks
        $this->app->booted(function () {
            $schedule = $this->app->make(Schedule::class);
            
            // Run workflow retries every 5 minutes
            $schedule->call(function () {
                $workflowEngine = app(WorkflowEngine::class);
                $workflowEngine->processRetries();
            })->everyFiveMinutes()->name('workflow-retries');
            
            // Clean up old workflow instances daily
            $schedule->call(function () {
                $this->cleanupOldInstances();
            })->daily()->name('workflow-cleanup');
        });

        // Register event listeners for workflow models
        $this->registerWorkflowEvents();
    }

    /**
     * Register workflow event listeners
     */
    protected function registerWorkflowEvents(): void
    {
        // Models that should trigger workflows automatically
        $workflowModels = [
            \App\Models\Siswa::class,
            \App\Models\Tagihan::class,
            \App\Models\Pembayaran::class,
            // Add more models as needed when they are created
            // \App\Models\Absensi::class,
        ];

        foreach ($workflowModels as $model) {
            if (class_exists($model)) {
                $model::observe(WorkflowObserver::class);
            }
        }
    }

    /**
     * Clean up old workflow instances
     */
    protected function cleanupOldInstances(): void
    {
        try {
            // Delete completed instances older than 30 days
            \App\Models\WorkflowInstance::where('status', 'completed')
                ->where('completed_at', '<', now()->subDays(30))
                ->delete();

            // Delete failed instances older than 7 days (keep for debugging)
            \App\Models\WorkflowInstance::where('status', 'failed')
                ->where('updated_at', '<', now()->subDays(7))
                ->delete();

            logger()->info('Workflow instances cleanup completed');
        } catch (\Exception $e) {
            logger()->error('Failed to cleanup workflow instances', [
                'error' => $e->getMessage()
            ]);
        }
    }
}
