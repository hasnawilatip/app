<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Services\TeacherCommunicationService;
use App\Services\ErrorTrackingService;
use App\Http\Requests\TeacherCommunicationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class GuruKomunikasiControllerOptimized extends Controller
{
    protected $communicationService;

    public function __construct(TeacherCommunicationService $communicationService)
    {
        $this->middleware('auth');
        $this->middleware('guru');
        $this->communicationService = $communicationService;
    }

    /**
     * Display komunikasi dashboard
     */
    public function index(Request $request)
    {
        try {
            $guru = Auth::user()->guru;
            
            if (!$guru) {
                return redirect()->route('login')->withErrors([
                    'access' => 'Anda tidak memiliki akses sebagai guru.'
                ]);
            }

            // Get dashboard data from service
            $dashboardData = $this->communicationService->getDashboardData($guru->id);
            
            // Get filter parameters
            $filters = [
                'kelas_id' => $request->get('kelas_id'),
                'tipe' => $request->get('tipe', 'semua'),
                'status' => $request->get('status', 'semua'),
                'periode' => $request->get('periode', '7_hari')
            ];

            // Get templates for quick messaging
            $templates = $this->communicationService->getTemplates();

            return view('guru.komunikasi.index', compact(
                'dashboardData',
                'filters',
                'templates',
                'guru'
            ));

        } catch (\Exception $e) {
            ErrorTrackingService::track($e, [
                'controller' => 'GuruKomunikasiController',
                'method' => 'index',
                'user_id' => Auth::id()
            ]);

            return redirect()->back()->with('error', 'Gagal memuat dashboard komunikasi');
        }
    }

    /**
     * Send single message
     */
    public function sendMessage(TeacherCommunicationRequest $request)
    {
        try {
            $guru = Auth::user()->guru;
            $validated = $request->validated();

            $result = $this->communicationService->sendMessage(
                $guru->id,
                $validated['recipient_type'],
                $validated['recipient_id'],
                $validated['message'],
                $validated['subject'] ?? null
            );

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => $result['message'],
                    'data' => [
                        'communication_id' => $result['communication_id'],
                        'nlp_analysis' => $result['nlp_analysis'],
                        'suggestions' => $result['suggestions']
                    ]
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim pesan'
            ], 500);

        } catch (\Exception $e) {
            ErrorTrackingService::track($e, [
                'controller' => 'GuruKomunikasiController',
                'method' => 'sendMessage',
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengirim pesan'
            ], 500);
        }
    }

    /**
     * Send bulk messages
     */
    public function sendBulkMessage(TeacherCommunicationRequest $request)
    {
        try {
            $guru = Auth::user()->guru;
            $validated = $request->validated();

            $result = $this->communicationService->sendBulkMessage(
                $guru->id,
                $validated['recipients'],
                $validated['template'],
                $validated['personalizations'] ?? []
            );

            $total = $result['success'] + $result['failed'];
            return response()->json([
                'success' => true,
                'message' => "Berhasil mengirim {$result['success']} pesan dari {$total} total penerima",
                'data' => $result
            ]);

        } catch (\Exception $e) {
            ErrorTrackingService::track($e, [
                'controller' => 'GuruKomunikasiController',
                'method' => 'sendBulkMessage',
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim pesan massal'
            ], 500);
        }
    }

    /**
     * Get smart reply suggestions
     */
    public function getSmartReplySuggestions(Request $request)
    {
        try {
            $validated = $request->validate([
                'original_message' => 'required|string',
                'context' => 'sometimes|array'
            ]);

            $suggestions = $this->communicationService->getSmartReplySuggestions(
                $validated['original_message'],
                $validated['context'] ?? []
            );

            return response()->json([
                'success' => true,
                'data' => $suggestions
            ]);

        } catch (\Exception $e) {
            ErrorTrackingService::track($e, [
                'controller' => 'GuruKomunikasiController',
                'method' => 'getSmartReplySuggestions',
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mendapatkan saran balasan'
            ], 500);
        }
    }

    /**
     * Analyze communication patterns
     */
    public function analyzeCommunication(TeacherCommunicationRequest $request)
    {
        try {
            $guru = Auth::user()->guru;
            $validated = $request->validated();

            $dateRange = null;
            if (isset($validated['date_range'])) {
                $dateRange = [
                    'start' => $validated['date_range']['start'],
                    'end' => $validated['date_range']['end']
                ];
            }

            $analysis = $this->communicationService->analyzeCommunicationPatterns(
                $guru->id,
                $dateRange
            );

            return response()->json([
                'success' => true,
                'data' => $analysis
            ]);

        } catch (\Exception $e) {
            ErrorTrackingService::track($e, [
                'controller' => 'GuruKomunikasiController',
                'method' => 'analyzeCommunication',
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menganalisis komunikasi'
            ], 500);
        }
    }

    /**
     * Generate communication report
     */
    public function generateReport(Request $request)
    {
        try {
            $guru = Auth::user()->guru;
            
            $validated = $request->validate([
                'periode' => 'required|array',
                'periode.start' => 'required|date',
                'periode.end' => 'required|date|after:periode.start',
                'format' => 'sometimes|in:summary,detailed,export'
            ]);

            $report = $this->communicationService->generateCommunicationReport(
                $guru->id,
                $validated['periode'],
                $validated['format'] ?? 'summary'
            );

            if ($validated['format'] === 'export') {
                return response()->json([
                    'success' => true,
                    'download_url' => route('guru.komunikasi.download-report', ['report_id' => $report['id']])
                ]);
            }

            return response()->json([
                'success' => true,
                'data' => $report
            ]);

        } catch (\Exception $e) {
            ErrorTrackingService::track($e, [
                'controller' => 'GuruKomunikasiController',
                'method' => 'generateReport',
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat laporan komunikasi'
            ], 500);
        }
    }

    /**
     * Get communication templates
     */
    public function getTemplates(Request $request)
    {
        try {
            $category = $request->get('category');
            $templates = $this->communicationService->getTemplates($category);

            return response()->json([
                'success' => true,
                'data' => $templates
            ]);

        } catch (\Exception $e) {
            ErrorTrackingService::track($e, [
                'controller' => 'GuruKomunikasiController',
                'method' => 'getTemplates',
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil template komunikasi'
            ], 500);
        }
    }

    /**
     * Real-time communication status
     */
    public function getRealtimeStatus(Request $request)
    {
        try {
            $guru = Auth::user()->guru;
            $dashboardData = $this->communicationService->getDashboardData($guru->id);

            return response()->json([
                'success' => true,
                'data' => [
                    'unread_messages' => $dashboardData['komunikasi_hari_ini'],
                    'pending_responses' => $dashboardData['total_komunikasi'] - $dashboardData['komunikasi_hari_ini'],
                    'response_rate' => $dashboardData['response_rate'],
                    'avg_response_time' => $dashboardData['avg_response_time']
                ]
            ]);

        } catch (\Exception $e) {
            ErrorTrackingService::track($e, [
                'controller' => 'GuruKomunikasiController',
                'method' => 'getRealtimeStatus',
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil status real-time'
            ], 500);
        }
    }

    /**
     * Search communications
     */
    public function searchCommunications(Request $request)
    {
        try {
            $guru = Auth::user()->guru;
            
            $validated = $request->validate([
                'query' => 'required|string|min:2',
                'filters' => 'sometimes|array',
                'limit' => 'sometimes|integer|min:1|max:100'
            ]);

            // This would be implemented in the service
            $results = []; // Placeholder for search implementation

            return response()->json([
                'success' => true,
                'data' => $results
            ]);

        } catch (\Exception $e) {
            ErrorTrackingService::track($e, [
                'controller' => 'GuruKomunikasiController',
                'method' => 'searchCommunications',
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mencari komunikasi'
            ], 500);
        }
    }
}
