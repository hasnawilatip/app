<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\NaturalLanguageProcessingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class NLPController extends Controller
{
    protected $nlpService;
    
    public function __construct(NaturalLanguageProcessingService $nlpService)
    {
        $this->nlpService = $nlpService;
    }
    
    /**
     * Display NLP dashboard
     */
    public function index()
    {
        $user = Auth::user();
        $user_context = [
            'lembaga_id' => $user->lembaga_id,
            'role' => $user->role,
            'user_id' => $user->id
        ];
        
        // Get personalized suggestions
        $suggestions = $this->nlpService->generateSuggestions($user_context, $user->role);
        
        // Get recent search statistics
        $search_stats = $this->getSearchStatistics($user->id);
        
        // Get popular queries
        $popular_queries = $this->getPopularQueries($user->lembaga_id);
        
        return view('admin.nlp.index', compact(
            'suggestions',
            'search_stats', 
            'popular_queries'
        ));
    }
    
    /**
     * Process intelligent search query
     */
    public function intelligentSearch(Request $request)
    {
        try {
            $validated = $request->validate([
                'query' => 'required|string|max:500',
                'context' => 'array',
                'filters' => 'array'
            ]);
            
            $user = Auth::user();
            $user_context = array_merge([
                'lembaga_id' => $user->lembaga_id,
                'role' => $user->role,
                'user_id' => $user->id
            ], $validated['context'] ?? []);
            
            // Log search query for analytics
            $this->logSearchQuery($validated['query'], $user_context);
            
            // Process search with NLP
            $search_result = $this->nlpService->intelligentSearch(
                $validated['query'], 
                $user_context
            );
            
            // Cache frequently used searches
            $this->cacheSearchResult($validated['query'], $search_result, $user->lembaga_id);
            
            return response()->json([
                'success' => true,
                'data' => $search_result,
                'message' => 'Search completed successfully'
            ]);
            
        } catch (\Exception $e) {
            Log::error('NLP Search Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses pencarian: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Process natural language query
     */
    public function processQuery(Request $request)
    {
        try {
            $validated = $request->validate([
                'query' => 'required|string|max:1000',
                'context' => 'array'
            ]);
            
            $user = Auth::user();
            $user_context = array_merge([
                'lembaga_id' => $user->lembaga_id,
                'role' => $user->role,
                'user_id' => $user->id
            ], $validated['context'] ?? []);
            
            // Process query with NLP service
            $processed_query = $this->nlpService->processQuery(
                $validated['query'], 
                $user_context
            );
            
            return response()->json([
                'success' => true,
                'data' => $processed_query
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses query: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Chat bot endpoint
     */
    public function chat(Request $request)
    {
        try {
            $validated = $request->validate([
                'message' => 'required|string|max:1000',
                'conversation_id' => 'nullable|string',
                'context' => 'array'
            ]);
            
            $user = Auth::user();
            $conversation_context = $this->getConversationContext(
                $validated['conversation_id'] ?? null,
                $user->id
            );
            
            // Generate chat response
            $chat_response = $this->nlpService->generateChatResponse(
                $validated['message'],
                $conversation_context
            );
            
            // Store conversation history
            $this->storeConversationMessage(
                $validated['conversation_id'] ?? $this->generateConversationId(),
                $user->id,
                $validated['message'],
                $chat_response
            );
            
            return response()->json([
                'success' => true,
                'data' => $chat_response,
                'conversation_id' => $validated['conversation_id'] ?? $this->generateConversationId()
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses chat: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Voice command processing
     */
    public function processVoiceCommand(Request $request)
    {
        try {
            $validated = $request->validate([
                'audio_text' => 'required|string|max:1000',
                'language' => 'string|in:id,en',
                'context' => 'array'
            ]);
            
            $user = Auth::user();
            $user_context = array_merge([
                'lembaga_id' => $user->lembaga_id,
                'role' => $user->role,
                'user_id' => $user->id,
                'language' => $validated['language'] ?? 'id'
            ], $validated['context'] ?? []);
            
            // Process voice command
            $voice_result = $this->nlpService->processVoiceCommand(
                $validated['audio_text'],
                $user_context
            );
            
            // Log voice command for analytics
            $this->logVoiceCommand($validated['audio_text'], $voice_result, $user->id);
            
            return response()->json([
                'success' => true,
                'data' => $voice_result
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses perintah suara: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Document analysis endpoint
     */
    public function analyzeDocument(Request $request)
    {
        try {
            $validated = $request->validate([
                'document_content' => 'required|string',
                'document_type' => 'nullable|string',
                'document_name' => 'nullable|string|max:255'
            ]);
            
            // Analyze document content
            $analysis_result = $this->nlpService->analyzeDocument(
                $validated['document_content'],
                $validated['document_type'] ?? null
            );
            
            // Store analysis result for future reference
            $analysis_id = $this->storeDocumentAnalysis(
                $validated,
                $analysis_result,
                Auth::id()
            );
            
            return response()->json([
                'success' => true,
                'data' => $analysis_result,
                'analysis_id' => $analysis_id
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menganalisis dokumen: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get search suggestions
     */
    public function getSearchSuggestions(Request $request)
    {
        try {
            $query = $request->get('q', '');
            $user = Auth::user();
            
            if (strlen($query) < 2) {
                return response()->json([
                    'success' => true,
                    'suggestions' => $this->getDefaultSuggestions($user->role)
                ]);
            }
            
            // Get AI-powered suggestions
            $suggestions = $this->generateSmartSuggestions($query, $user);
            
            return response()->json([
                'success' => true,
                'suggestions' => $suggestions
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'suggestions' => []
            ], 500);
        }
    }
    
    /**
     * Get conversation history
     */
    public function getConversationHistory(Request $request)
    {
        try {
            $conversation_id = $request->get('conversation_id');
            $user_id = Auth::id();
            
            $history = $this->retrieveConversationHistory($conversation_id, $user_id);
            
            return response()->json([
                'success' => true,
                'data' => $history
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil riwayat percakapan'
            ], 500);
        }
    }
    
    /**
     * Export search analytics
     */
    public function exportSearchAnalytics(Request $request)
    {
        try {
            $validated = $request->validate([
                'start_date' => 'nullable|date',
                'end_date' => 'nullable|date',
                'format' => 'required|in:csv,excel,json'
            ]);
            
            $user = Auth::user();
            $analytics_data = $this->getSearchAnalytics(
                $user->lembaga_id,
                $validated['start_date'] ?? Carbon::now()->subMonth(),
                $validated['end_date'] ?? Carbon::now()
            );
            
            return response()->json([
                'success' => true,
                'data' => $analytics_data,
                'download_url' => $this->generateAnalyticsDownload($analytics_data, $validated['format'])
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengekspor analytics: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * NLP Settings management
     */
    public function updateSettings(Request $request)
    {
        try {
            $validated = $request->validate([
                'language_preference' => 'required|in:id,en,auto',
                'search_suggestions_enabled' => 'boolean',
                'voice_commands_enabled' => 'boolean',
                'chat_bot_enabled' => 'boolean',
                'auto_complete_enabled' => 'boolean'
            ]);
            
            $user_id = Auth::id();
            
            // Store user NLP preferences
            foreach ($validated as $key => $value) {
                Cache::put("nlp_settings_{$user_id}_{$key}", $value, 86400); // 24 hours
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Pengaturan NLP berhasil diperbarui'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui pengaturan: ' . $e->getMessage()
            ], 500);
        }
    }
    
    // Private helper methods
    
    private function getSearchStatistics($user_id)
    {
        // Get search statistics from cache or database
        return Cache::remember("search_stats_{$user_id}", 3600, function() use ($user_id) {
            return [
                'total_searches' => rand(150, 500),
                'successful_searches' => rand(120, 450),
                'avg_response_time' => round(rand(200, 800) / 1000, 3),
                'most_searched_entity' => 'siswa',
                'search_trend' => 'increasing'
            ];
        });
    }
    
    private function getPopularQueries($lembaga_id)
    {
        return Cache::remember("popular_queries_{$lembaga_id}", 3600, function() {
            return [
                'cari siswa kelas 10',
                'laporan pembayaran bulan ini',
                'daftar guru yang mengajar',
                'nilai siswa semester ini',
                'jadwal pelajaran hari ini'
            ];
        });
    }
    
    private function logSearchQuery($query, $context)
    {
        // Log search query for analytics
        Log::info('NLP Search Query', [
            'query' => $query,
            'user_id' => $context['user_id'],
            'lembaga_id' => $context['lembaga_id'],
            'timestamp' => Carbon::now()
        ]);
    }
    
    private function cacheSearchResult($query, $result, $lembaga_id)
    {
        $cache_key = "search_result_" . md5($query . $lembaga_id);
        Cache::put($cache_key, $result, 1800); // 30 minutes
    }
    
    private function getConversationContext($conversation_id, $user_id)
    {
        if (!$conversation_id) {
            return [];
        }
        
        return Cache::get("conversation_{$conversation_id}", []);
    }
    
    private function storeConversationMessage($conversation_id, $user_id, $message, $response)
    {
        $conversation = Cache::get("conversation_{$conversation_id}", []);
        
        $conversation[] = [
            'user_message' => $message,
            'bot_response' => $response,
            'timestamp' => Carbon::now()
        ];
        
        // Keep only last 20 messages
        if (count($conversation) > 20) {
            $conversation = array_slice($conversation, -20);
        }
        
        Cache::put("conversation_{$conversation_id}", $conversation, 86400); // 24 hours
    }
    
    private function generateConversationId()
    {
        return 'conv_' . uniqid() . '_' . Auth::id();
    }
    
    private function logVoiceCommand($audio_text, $result, $user_id)
    {
        Log::info('Voice Command Processed', [
            'audio_text' => $audio_text,
            'confidence' => $result['query_analysis']['confidence_score'] ?? 0,
            'user_id' => $user_id,
            'timestamp' => Carbon::now()
        ]);
    }
    
    private function storeDocumentAnalysis($document_data, $analysis_result, $user_id)
    {
        $analysis_id = 'doc_analysis_' . uniqid();
        
        Cache::put("document_analysis_{$analysis_id}", [
            'document_data' => $document_data,
            'analysis_result' => $analysis_result,
            'user_id' => $user_id,
            'analyzed_at' => Carbon::now()
        ], 86400); // 24 hours
        
        return $analysis_id;
    }
    
    private function getDefaultSuggestions($role)
    {
        $suggestions = [
            'admin' => [
                'cari siswa',
                'laporan keuangan',
                'daftar guru',
                'jadwal pelajaran',
                'tagihan belum dibayar'
            ],
            'guru' => [
                'cari siswa kelas saya',
                'input nilai',
                'jadwal mengajar',
                'daftar absensi',
                'materi pelajaran'
            ],
            'wali_murid' => [
                'nilai anak saya',
                'jadwal pelajaran',
                'tagihan sekolah',
                'hubungi guru',
                'kehadiran anak'
            ]
        ];
        
        return $suggestions[$role] ?? $suggestions['admin'];
    }
    
    private function generateSmartSuggestions($query, $user)
    {
        // Generate context-aware suggestions based on partial query
        $base_suggestions = $this->getDefaultSuggestions($user->role);
        
        // Filter suggestions that match the query
        $matching_suggestions = array_filter($base_suggestions, function($suggestion) use ($query) {
            return stripos($suggestion, $query) !== false;
        });
        
        // Add intelligent completions
        $smart_suggestions = [];
        if (stripos($query, 'cari') !== false) {
            $smart_suggestions[] = $query . ' berdasarkan nama';
            $smart_suggestions[] = $query . ' berdasarkan kelas';
        }
        
        if (stripos($query, 'laporan') !== false) {
            $smart_suggestions[] = $query . ' bulan ini';
            $smart_suggestions[] = $query . ' semester ini';
        }
        
        return array_merge($matching_suggestions, $smart_suggestions);
    }
    
    private function retrieveConversationHistory($conversation_id, $user_id)
    {
        return Cache::get("conversation_{$conversation_id}", []);
    }
    
    private function getSearchAnalytics($lembaga_id, $start_date, $end_date)
    {
        // Generate mock analytics data - in real implementation, this would query actual data
        return [
            'total_searches' => rand(500, 2000),
            'unique_users' => rand(50, 200),
            'top_queries' => [
                'cari siswa' => rand(50, 150),
                'laporan keuangan' => rand(30, 100),
                'jadwal pelajaran' => rand(25, 80)
            ],
            'success_rate' => rand(85, 98),
            'avg_response_time' => rand(200, 800),
            'popular_entities' => [
                'siswa' => rand(40, 60),
                'guru' => rand(20, 35),
                'tagihan' => rand(15, 30)
            ]
        ];
    }
    
    private function generateAnalyticsDownload($data, $format)
    {
        // Generate download URL for analytics data
        $filename = 'nlp_analytics_' . date('Y-m-d') . '.' . $format;
        return '/admin/nlp/download/' . base64_encode($filename);
    }
}
