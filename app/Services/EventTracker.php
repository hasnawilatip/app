<?php

namespace App\Services;

use App\Models\AnalyticsEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class EventTracker
{
    /**
     * Track a general event
     */
    public function track(string $eventType, string $eventCategory, ?string $entityType = null, ?int $entityId = null, array $properties = []): void
    {
        try {
            AnalyticsEvent::create([
                'event_name' => $eventType,
                'event_category' => $eventCategory,
                'event_action' => $eventType,
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'user_id' => Auth::id(),
                'properties' => empty($properties) ? null : $properties,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'occurred_at' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to track event', [
                'event_type' => $eventType,
                'error' => $e->getMessage()
            ]);
        }
    }
    
    /**
     * Track authentication events
     */
    public function trackLogin(int $userId): void
    {
        $this->track('login', 'authentication', 'user', $userId, [
            'login_method' => 'web',
            'timestamp' => now()->toISOString()
        ]);
    }
    
    public function trackLogout(int $userId): void
    {
        $this->track('logout', 'authentication', 'user', $userId, [
            'session_duration' => session('login_time') ? now()->diffInMinutes(session('login_time')) : null
        ]);
    }
    
    public function trackFailedLogin(string $email, string $reason = 'invalid_credentials'): void
    {
        $this->track('failed_login', 'authentication', null, null, [
            'email' => $email,
            'reason' => $reason,
            'ip_address' => request()->ip()
        ]);
    }
    
    /**
     * Track data management events
     */
    public function trackCreate(string $entityType, int $entityId, array $properties = []): void
    {
        $this->track('create', 'data_management', $entityType, $entityId, array_merge($properties, [
            'action' => 'create',
            'created_at' => now()->toISOString()
        ]));
    }
    
    public function trackUpdate(string $entityType, int $entityId, array $changes = []): void
    {
        $this->track('update', 'data_management', $entityType, $entityId, [
            'action' => 'update',
            'changes' => $changes,
            'updated_at' => now()->toISOString()
        ]);
    }
    
    public function trackDelete(string $entityType, int $entityId, array $properties = []): void
    {
        $this->track('delete', 'data_management', $entityType, $entityId, array_merge($properties, [
            'action' => 'delete',
            'deleted_at' => now()->toISOString()
        ]));
    }
    
    /**
     * Track navigation and page views
     */
    public function trackPageView(string $page, array $properties = []): void
    {
        $this->track('page_view', 'navigation', null, null, array_merge($properties, [
            'page' => $page,
            'url' => request()->url(),
            'referer' => request()->header('referer')
        ]));
    }
    
    public function trackSearch(string $query, string $category, int $resultsCount = 0): void
    {
        $this->track('search', 'user_interaction', null, null, [
            'query' => $query,
            'category' => $category,
            'results_count' => $resultsCount,
            'search_time' => now()->toISOString()
        ]);
    }
    
    /**
     * Track academic events
     */
    public function trackStudentEnrollment(int $siswaId, int $kelasId): void
    {
        $this->track('student_enrollment', 'academic', 'siswa', $siswaId, [
            'kelas_id' => $kelasId,
            'enrollment_date' => now()->toISOString()
        ]);
    }
    
    public function trackGradeEntry(int $siswaId, string $mataPelajaran, float $nilai): void
    {
        $this->track('grade_entry', 'academic', 'siswa', $siswaId, [
            'mata_pelajaran' => $mataPelajaran,
            'nilai' => $nilai,
            'entry_date' => now()->toISOString()
        ]);
    }
    
    public function trackAttendance(int $siswaId, string $status): void
    {
        $this->track('attendance', 'academic', 'siswa', $siswaId, [
            'status' => $status, // present, absent, late, excused
            'date' => now()->toDateString()
        ]);
    }
    
    /**
     * Track financial events
     */
    public function trackPaymentCreated(int $pembayaranId, int $siswaId, float $amount): void
    {
        $this->track('payment_created', 'financial', 'pembayaran', $pembayaranId, [
            'siswa_id' => $siswaId,
            'amount' => $amount,
            'currency' => 'IDR'
        ]);
    }
    
    public function trackPaymentConfirmed(int $pembayaranId, float $amount): void
    {
        $this->track('payment_confirmed', 'financial', 'pembayaran', $pembayaranId, [
            'amount' => $amount,
            'confirmation_method' => 'manual',
            'confirmed_at' => now()->toISOString()
        ]);
    }
    
    public function trackBillGenerated(int $tagihanId, int $siswaId, float $amount): void
    {
        $this->track('bill_generated', 'financial', 'tagihan', $tagihanId, [
            'siswa_id' => $siswaId,
            'amount' => $amount,
            'due_date' => now()->addDays(30)->toDateString()
        ]);
    }
    
    /**
     * Track system events
     */
    public function trackError(string $errorType, string $message, array $context = []): void
    {
        $this->track('error', 'system', null, null, [
            'error_type' => $errorType,
            'message' => $message,
            'context' => $context,
            'stack_trace' => debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 5)
        ]);
    }
    
    public function trackPerformance(string $operation, float $executionTime, array $metadata = []): void
    {
        $this->track('performance', 'system', null, null, [
            'operation' => $operation,
            'execution_time' => $executionTime,
            'memory_usage' => memory_get_usage(true),
            'metadata' => $metadata
        ]);
    }
    
    public function trackConfigurationChange(string $key, $oldValue, $newValue): void
    {
        $this->track('config_change', 'system', 'configuration', null, [
            'key' => $key,
            'old_value' => $oldValue,
            'new_value' => $newValue,
            'changed_by' => Auth::id()
        ]);
    }
    
    /**
     * Track workflow automation events
     */
    public function trackWorkflowExecution(int $workflowId, int $entityId, string $status): void
    {
        $this->track('workflow_execution', 'automation', 'workflow', $workflowId, [
            'entity_id' => $entityId,
            'status' => $status,
            'executed_at' => now()->toISOString()
        ]);
    }
    
    public function trackNotificationSent(int $notificationId, string $channel, int $userId): void
    {
        $this->track('notification_sent', 'communication', 'notification', $notificationId, [
            'channel' => $channel,
            'recipient_user_id' => $userId,
            'sent_at' => now()->toISOString()
        ]);
    }
    
    /**
     * Track bulk operations
     */
    public function trackBulkOperation(string $operation, string $entityType, int $count, array $metadata = []): void
    {
        $this->track('bulk_operation', 'data_management', $entityType, null, [
            'operation' => $operation,
            'entity_count' => $count,
            'metadata' => $metadata,
            'duration' => $metadata['duration'] ?? null
        ]);
    }
    
    /**
     * Track import/export operations
     */
    public function trackImport(string $entityType, int $successCount, int $errorCount, array $errors = []): void
    {
        $this->track('import', 'data_management', $entityType, null, [
            'success_count' => $successCount,
            'error_count' => $errorCount,
            'errors' => $errors,
            'total_records' => $successCount + $errorCount
        ]);
    }
    
    public function trackExport(string $entityType, int $recordCount, string $format): void
    {
        $this->track('export', 'data_management', $entityType, null, [
            'record_count' => $recordCount,
            'format' => $format,
            'file_size' => null // Can be updated later
        ]);
    }
}
