<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Komunikasi;
use App\Models\Lembaga;
use App\Services\ErrorTrackingService;
use App\Services\NLPService;
use Carbon\Carbon;

class TeacherCommunicationService
{
    protected $lembagaId;
    protected $nlpService;
    protected $cacheTimeout = 1800; // 30 menit

    public function __construct($lembagaId)
    {
        $this->lembagaId = $lembagaId;
        $this->nlpService = new NLPService($lembagaId);
    }

    /**
     * Dashboard komunikasi guru
     */
    public function getDashboardData($guruId)
    {
        $cacheKey = "teacher_comm_dashboard_{$this->lembagaId}_{$guruId}";
        
        return Cache::remember($cacheKey, $this->cacheTimeout, function() use ($guruId) {
            try {
                $guru = Guru::where('id', $guruId)
                    ->where('lembaga_id', $this->lembagaId)
                    ->firstOrFail();

                $stats = [
                    'total_komunikasi' => $this->getTotalCommunications($guruId),
                    'komunikasi_hari_ini' => $this->getTodayCommunications($guruId),
                    'response_rate' => $this->getResponseRate($guruId),
                    'avg_response_time' => $this->getAverageResponseTime($guruId),
                    'sentiment_analysis' => $this->getSentimentAnalysis($guruId),
                    'trending_topics' => $this->getTrendingTopics($guruId),
                    'recent_communications' => $this->getRecentCommunications($guruId, 10),
                    'communication_quality_score' => $this->getCommunicationQualityScore($guruId)
                ];

                return $stats;

            } catch (\Exception $e) {
                ErrorTrackingService::track($e, [
                    'service' => 'TeacherCommunicationService',
                    'method' => 'getDashboardData',
                    'guru_id' => $guruId
                ]);

                return $this->getEmptyDashboard();
            }
        });
    }

    /**
     * Kirim pesan dengan analisis NLP
     */
    public function sendMessage($guruId, $recipientType, $recipientId, $message, $subject = null)
    {
        try {
            DB::beginTransaction();

            // Analisis pesan menggunakan NLP
            $nlpAnalysis = $this->nlpService->analyzeSentiment($message, 'teacher_communication');
            
            // Buat record komunikasi
            $komunikasi = Komunikasi::create([
                'lembaga_id' => $this->lembagaId,
                'guru_id' => $guruId,
                'recipient_type' => $recipientType, // 'siswa', 'wali_murid', 'guru'
                'recipient_id' => $recipientId,
                'subject' => $subject,
                'message' => $message,
                'sentiment' => $nlpAnalysis['sentiment'],
                'sentiment_score' => $nlpAnalysis['score'],
                'keywords' => json_encode($nlpAnalysis['keywords']),
                'status' => 'sent',
                'sent_at' => now()
            ]);

            // Generate auto response suggestions jika diperlukan
            $suggestions = $this->generateResponseSuggestions($message, $recipientType);

            // Kirim notifikasi real-time
            $this->sendRealTimeNotification($komunikasi);

            DB::commit();

            // Clear cache
            $this->clearCommunicationCache($guruId);

            return [
                'success' => true,
                'communication_id' => $komunikasi->id,
                'nlp_analysis' => $nlpAnalysis,
                'suggestions' => $suggestions,
                'message' => 'Pesan berhasil dikirim'
            ];

        } catch (\Exception $e) {
            DB::rollBack();

            ErrorTrackingService::track($e, [
                'service' => 'TeacherCommunicationService',
                'method' => 'sendMessage',
                'guru_id' => $guruId
            ]);

            throw $e;
        }
    }

    /**
     * Bulk messaging dengan personalisasi
     */
    public function sendBulkMessage($guruId, $recipients, $template, $personalizations = [])
    {
        try {
            DB::beginTransaction();

            $results = [
                'success' => 0,
                'failed' => 0,
                'errors' => [],
                'sent_ids' => []
            ];

            foreach ($recipients as $recipient) {
                try {
                    // Personalisasi pesan
                    $personalizedMessage = $this->personalizeMessage(
                        $template, 
                        $recipient, 
                        $personalizations
                    );

                    // Kirim pesan individual
                    $result = $this->sendMessage(
                        $guruId,
                        $recipient['type'],
                        $recipient['id'],
                        $personalizedMessage,
                        $recipient['subject'] ?? null
                    );

                    $results['success']++;
                    $results['sent_ids'][] = $result['communication_id'];

                } catch (\Exception $e) {
                    $results['failed']++;
                    $results['errors'][] = [
                        'recipient' => $recipient,
                        'error' => $e->getMessage()
                    ];
                }
            }

            DB::commit();

            return $results;

        } catch (\Exception $e) {
            DB::rollBack();

            ErrorTrackingService::track($e, [
                'service' => 'TeacherCommunicationService',
                'method' => 'sendBulkMessage',
                'guru_id' => $guruId
            ]);

            throw $e;
        }
    }

    /**
     * Analisis pola komunikasi
     */
    public function analyzeCommunicationPatterns($guruId, $dateRange = null)
    {
        $cacheKey = "comm_patterns_{$this->lembagaId}_{$guruId}_" . 
                   ($dateRange ? md5(serialize($dateRange)) : 'all');
        
        return Cache::remember($cacheKey, $this->cacheTimeout, function() use ($guruId, $dateRange) {
            try {
                $query = Komunikasi::where('lembaga_id', $this->lembagaId)
                    ->where('guru_id', $guruId);

                if ($dateRange) {
                    $query->whereBetween('created_at', [$dateRange['start'], $dateRange['end']]);
                }

                $communications = $query->get();

                $patterns = [
                    'time_patterns' => $this->analyzeTimePatterns($communications),
                    'recipient_patterns' => $this->analyzeRecipientPatterns($communications),
                    'topic_patterns' => $this->analyzeTopicPatterns($communications),
                    'sentiment_trends' => $this->analyzeSentimentTrends($communications),
                    'response_patterns' => $this->analyzeResponsePatterns($communications),
                    'engagement_metrics' => $this->calculateEngagementMetrics($communications)
                ];

                return $patterns;

            } catch (\Exception $e) {
                ErrorTrackingService::track($e, [
                    'service' => 'TeacherCommunicationService',
                    'method' => 'analyzeCommunicationPatterns',
                    'guru_id' => $guruId
                ]);

                return [];
            }
        });
    }

    /**
     * Generate laporan komunikasi
     */
    public function generateCommunicationReport($guruId, $periode, $format = 'summary')
    {
        try {
            $communications = Komunikasi::where('lembaga_id', $this->lembagaId)
                ->where('guru_id', $guruId)
                ->whereBetween('created_at', [$periode['start'], $periode['end']])
                ->get();

            $report = [
                'periode' => $periode,
                'guru_id' => $guruId,
                'generated_at' => now(),
                'summary' => $this->generateReportSummary($communications),
                'analytics' => $this->generateReportAnalytics($communications)
            ];

            if ($format === 'detailed') {
                $report['details'] = $this->generateDetailedReport($communications);
            }

            if ($format === 'export') {
                $report['export_data'] = $this->prepareExportData($communications);
            }

            return $report;

        } catch (\Exception $e) {
            ErrorTrackingService::track($e, [
                'service' => 'TeacherCommunicationService',
                'method' => 'generateCommunicationReport',
                'guru_id' => $guruId
            ]);

            throw $e;
        }
    }

    /**
     * Smart reply suggestions
     */
    public function getSmartReplySuggestions($originalMessage, $context = [])
    {
        try {
            // Analisis pesan asli
            $analysis = $this->nlpService->analyzeSentiment($originalMessage, 'teacher_student');
            
            // Extract intent
            $intent = $this->extractMessageIntent($originalMessage);
            
            // Generate suggestions berdasarkan intent dan sentiment
            $suggestions = $this->generateContextualSuggestions($intent, $analysis, $context);
            
            return [
                'suggestions' => $suggestions,
                'intent' => $intent,
                'sentiment' => $analysis['sentiment'],
                'confidence' => $analysis['confidence']
            ];

        } catch (\Exception $e) {
            ErrorTrackingService::track($e, [
                'service' => 'TeacherCommunicationService',
                'method' => 'getSmartReplySuggestions'
            ]);

            return ['suggestions' => [], 'intent' => 'unknown'];
        }
    }

    /**
     * Communication templates management
     */
    public function getTemplates($category = null)
    {
        $cacheKey = "comm_templates_{$this->lembagaId}_" . ($category ?: 'all');
        
        return Cache::remember($cacheKey, 3600, function() use ($category) {
            $templates = [
                'academic' => [
                    'homework_reminder' => [
                        'subject' => 'Pengingat Tugas - {mata_pelajaran}',
                        'body' => 'Selamat {waktu}, {nama_siswa}. Ini adalah pengingat untuk tugas {mata_pelajaran} yang akan dikumpulkan pada {tanggal_deadline}. Pastikan untuk menyelesaikan dengan baik.',
                        'variables' => ['nama_siswa', 'mata_pelajaran', 'tanggal_deadline', 'waktu']
                    ],
                    'grade_notification' => [
                        'subject' => 'Nilai {mata_pelajaran} - {nama_siswa}',
                        'body' => 'Nilai untuk {mata_pelajaran} sudah keluar. {nama_siswa} mendapat nilai {nilai}. {komentar_guru}',
                        'variables' => ['nama_siswa', 'mata_pelajaran', 'nilai', 'komentar_guru']
                    ]
                ],
                'behavioral' => [
                    'positive_behavior' => [
                        'subject' => 'Apresiasi untuk {nama_siswa}',
                        'body' => 'Kami ingin mengapresiasi {nama_siswa} atas {perilaku_positif}. Terus pertahankan sikap yang baik ini.',
                        'variables' => ['nama_siswa', 'perilaku_positif']
                    ],
                    'improvement_needed' => [
                        'subject' => 'Perlu Perbaikan - {nama_siswa}',
                        'body' => 'Kami perlu mendiskusikan tentang {area_perbaikan} untuk {nama_siswa}. Mari bekerja sama untuk perbaikan.',
                        'variables' => ['nama_siswa', 'area_perbaikan']
                    ]
                ],
                'general' => [
                    'class_announcement' => [
                        'subject' => 'Pengumuman Kelas {nama_kelas}',
                        'body' => '{pengumuman}. Mohon untuk diperhatikan dan ditindaklanjuti.',
                        'variables' => ['nama_kelas', 'pengumuman']
                    ]
                ]
            ];

            return $category ? ($templates[$category] ?? []) : $templates;
        });
    }

    // Protected helper methods
    protected function getTotalCommunications($guruId)
    {
        return Komunikasi::where('guru_id', $guruId)
            ->where('lembaga_id', $this->lembagaId)
            ->count();
    }

    protected function getTodayCommunications($guruId)
    {
        return Komunikasi::where('guru_id', $guruId)
            ->where('lembaga_id', $this->lembagaId)
            ->whereDate('created_at', today())
            ->count();
    }

    protected function getResponseRate($guruId)
    {
        $total = Komunikasi::where('guru_id', $guruId)
            ->where('lembaga_id', $this->lembagaId)
            ->count();

        $responded = Komunikasi::where('guru_id', $guruId)
            ->where('lembaga_id', $this->lembagaId)
            ->whereNotNull('replied_at')
            ->count();

        return $total > 0 ? round(($responded / $total) * 100, 2) : 0;
    }

    protected function getAverageResponseTime($guruId)
    {
        $responses = Komunikasi::where('guru_id', $guruId)
            ->where('lembaga_id', $this->lembagaId)
            ->whereNotNull('replied_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, created_at, replied_at)) as avg_minutes')
            ->first();

        return $responses->avg_minutes ? round($responses->avg_minutes, 0) : 0;
    }

    protected function getSentimentAnalysis($guruId)
    {
        return $this->nlpService->analyzeTeacherStudentCommunication($guruId);
    }

    protected function clearCommunicationCache($guruId)
    {
        $patterns = [
            "teacher_comm_dashboard_{$this->lembagaId}_{$guruId}",
            "comm_patterns_{$this->lembagaId}_{$guruId}_*"
        ];

        foreach ($patterns as $pattern) {
            Cache::forget($pattern);
        }
    }

    protected function getEmptyDashboard()
    {
        return [
            'total_komunikasi' => 0,
            'komunikasi_hari_ini' => 0,
            'response_rate' => 0,
            'avg_response_time' => 0,
            'sentiment_analysis' => [],
            'trending_topics' => [],
            'recent_communications' => [],
            'communication_quality_score' => 0
        ];
    }

    // Placeholder methods - implement as needed
    protected function getTrendingTopics($guruId) { return []; }
    protected function getRecentCommunications($guruId, $limit) { return []; }
    protected function getCommunicationQualityScore($guruId) { return 0; }
    protected function generateResponseSuggestions($message, $recipientType) { return []; }
    protected function sendRealTimeNotification($komunikasi) { /* Implement real-time notification */ }
    protected function personalizeMessage($template, $recipient, $personalizations) { return $template; }
    protected function analyzeTimePatterns($communications) { return []; }
    protected function analyzeRecipientPatterns($communications) { return []; }
    protected function analyzeTopicPatterns($communications) { return []; }
    protected function analyzeSentimentTrends($communications) { return []; }
    protected function analyzeResponsePatterns($communications) { return []; }
    protected function calculateEngagementMetrics($communications) { return []; }
    protected function generateReportSummary($communications) { return []; }
    protected function generateReportAnalytics($communications) { return []; }
    protected function generateDetailedReport($communications) { return []; }
    protected function prepareExportData($communications) { return []; }
    protected function extractMessageIntent($message) { return 'general'; }
    protected function generateContextualSuggestions($intent, $analysis, $context) { return []; }
}
