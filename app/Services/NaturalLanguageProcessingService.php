<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Lembaga;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use Carbon\Carbon;

class NaturalLanguageProcessingService
{
    protected $stopWords = [
        'dan', 'atau', 'yang', 'di', 'ke', 'dari', 'untuk', 'dengan', 'pada', 'dalam',
        'adalah', 'akan', 'telah', 'sudah', 'belum', 'dapat', 'bisa', 'mungkin',
        'apa', 'siapa', 'kapan', 'dimana', 'mengapa', 'bagaimana', 'berapa'
    ];
    
    protected $entityTypes = [
        'siswa' => ['siswa', 'murid', 'pelajar', 'santri', 'mahasiswa'],
        'guru' => ['guru', 'pengajar', 'ustadz', 'ustadzah', 'dosen', 'teacher'],
        'kelas' => ['kelas', 'tingkat', 'grade', 'level'],
        'mata_pelajaran' => ['mata pelajaran', 'mapel', 'pelajaran', 'subject', 'matkul'],
        'tagihan' => ['tagihan', 'biaya', 'pembayaran', 'spp', 'uang sekolah'],
        'lembaga' => ['lembaga', 'sekolah', 'madrasah', 'institusi', 'yayasan']
    ];
    
    protected $intentPatterns = [
        'search' => [
            'cari', 'temukan', 'lihat', 'tampilkan', 'show', 'find', 'search',
            'apa', 'siapa', 'mana', 'bagaimana'
        ],
        'create' => [
            'buat', 'tambah', 'daftar', 'registrasi', 'input', 'create', 'add',
            'buatkan', 'tambahkan'
        ],
        'update' => [
            'update', 'ubah', 'edit', 'ganti', 'perbaiki', 'modify', 'change',
            'perbarui'
        ],
        'delete' => [
            'hapus', 'delete', 'remove', 'batalkan', 'buang'
        ],
        'report' => [
            'laporan', 'report', 'statistik', 'analisis', 'rekap', 'summary'
        ],
        'analyze' => [
            'analisis', 'analyze', 'evaluasi', 'assess', 'review', 'cek'
        ]
    ];
    
    /**
     * Process natural language query and extract intent, entities, and context
     */
    public function processQuery($query, $user_context = [])
    {
        $start_time = microtime(true);
        
        // Normalize and clean query
        $normalized_query = $this->normalizeQuery($query);
        
        // Extract intent
        $intent = $this->extractIntent($normalized_query);
        
        // Extract entities
        $entities = $this->extractEntities($normalized_query);
        
        // Extract parameters (numbers, dates, names)
        $parameters = $this->extractParameters($normalized_query);
        
        // Generate search suggestions
        $suggestions = $this->generateSearchSuggestions($normalized_query, $entities, $user_context);
        
        // Build SQL query if applicable
        $sql_query = $this->buildSQLQuery($intent, $entities, $parameters, $user_context);
        
        $processing_time = round(microtime(true) - $start_time, 3);
        
        return [
            'original_query' => $query,
            'normalized_query' => $normalized_query,
            'intent' => $intent,
            'entities' => $entities,
            'parameters' => $parameters,
            'suggestions' => $suggestions,
            'sql_query' => $sql_query,
            'confidence_score' => $this->calculateConfidenceScore($intent, $entities, $parameters),
            'processing_time' => $processing_time,
            'timestamp' => Carbon::now()
        ];
    }
    
    /**
     * Intelligent search across all entities
     */
    public function intelligentSearch($query, $user_context = [])
    {
        $processed = $this->processQuery($query, $user_context);
        $results = [];
        
        // Execute searches based on detected entities and intent
        foreach ($processed['entities'] as $entity_type => $entity_data) {
            switch ($entity_type) {
                case 'siswa':
                    $results['siswa'] = $this->searchSiswa($query, $entity_data, $user_context);
                    break;
                case 'guru':
                    $results['guru'] = $this->searchGuru($query, $entity_data, $user_context);
                    break;
                case 'kelas':
                    $results['kelas'] = $this->searchKelas($query, $entity_data, $user_context);
                    break;
                case 'mata_pelajaran':
                    $results['mata_pelajaran'] = $this->searchMataPelajaran($query, $entity_data, $user_context);
                    break;
                case 'tagihan':
                    $results['tagihan'] = $this->searchTagihan($query, $entity_data, $user_context);
                    break;
                case 'lembaga':
                    $results['lembaga'] = $this->searchLembaga($query, $entity_data, $user_context);
                    break;
            }
        }
        
        // If no specific entities detected, perform global search
        if (empty($results)) {
            $results = $this->globalSearch($query, $user_context);
        }
        
        // Rank and sort results by relevance
        $ranked_results = $this->rankSearchResults($results, $processed);
        
        return [
            'query_analysis' => $processed,
            'results' => $ranked_results,
            'total_results' => array_sum(array_map('count', $ranked_results)),
            'search_time' => microtime(true) - $processed['timestamp']->timestamp
        ];
    }
    
    /**
     * Generate AI-powered suggestions and recommendations
     */
    public function generateSuggestions($context, $user_role = 'admin')
    {
        $suggestions = [
            'quick_actions' => [],
            'insights' => [],
            'recommendations' => [],
            'shortcuts' => []
        ];
        
        switch ($user_role) {
            case 'admin':
                $suggestions = $this->generateAdminSuggestions($context);
                break;
            case 'guru':
                $suggestions = $this->generateGuruSuggestions($context);
                break;
            case 'wali_murid':
                $suggestions = $this->generateWaliMuridSuggestions($context);
                break;
        }
        
        return $suggestions;
    }
    
    /**
     * Smart document analysis and classification
     */
    public function analyzeDocument($content, $document_type = null)
    {
        // Extract key information from documents
        $analysis = [
            'document_type' => $this->classifyDocumentType($content),
            'entities_found' => $this->extractEntitiesFromDocument($content),
            'key_information' => $this->extractKeyInformation($content),
            'sentiment' => $this->analyzeSentiment($content),
            'summary' => $this->generateSummary($content),
            'actionable_items' => $this->extractActionableItems($content),
            'confidence_score' => 0
        ];
        
        $analysis['confidence_score'] = $this->calculateDocumentAnalysisConfidence($analysis);
        
        return $analysis;
    }
    
    /**
     * Chat bot response generation
     */
    public function generateChatResponse($message, $conversation_context = [])
    {
        $processed = $this->processQuery($message);
        
        // Determine response type based on intent
        switch ($processed['intent']['action']) {
            case 'search':
                return $this->generateSearchResponse($processed, $conversation_context);
            case 'create':
                return $this->generateCreateResponse($processed, $conversation_context);
            case 'report':
                return $this->generateReportResponse($processed, $conversation_context);
            case 'analyze':
                return $this->generateAnalysisResponse($processed, $conversation_context);
            default:
                return $this->generateGenericResponse($processed, $conversation_context);
        }
    }
    
    /**
     * Voice command processing
     */
    public function processVoiceCommand($audio_text, $user_context = [])
    {
        // Clean up speech-to-text artifacts
        $cleaned_text = $this->cleanSpeechText($audio_text);
        
        // Process as normal query
        $processed = $this->processQuery($cleaned_text, $user_context);
        
        // Generate voice-friendly response
        $voice_response = $this->generateVoiceResponse($processed);
        
        return [
            'original_audio_text' => $audio_text,
            'cleaned_text' => $cleaned_text,
            'query_analysis' => $processed,
            'voice_response' => $voice_response,
            'should_execute_action' => $processed['confidence_score'] > 0.7
        ];
    }
    
    // Private helper methods
    
    private function normalizeQuery($query)
    {
        // Convert to lowercase
        $normalized = strtolower(trim($query));
        
        // Remove punctuation except important ones
        $normalized = preg_replace('/[^\w\s\-\.]/u', ' ', $normalized);
        
        // Replace multiple spaces with single space
        $normalized = preg_replace('/\s+/', ' ', $normalized);
        
        // Remove stop words
        $words = explode(' ', $normalized);
        $filtered_words = array_filter($words, function($word) {
            return !in_array($word, $this->stopWords) && strlen($word) > 2;
        });
        
        return implode(' ', $filtered_words);
    }
    
    private function extractIntent($query)
    {
        $intent = [
            'action' => 'unknown',
            'confidence' => 0,
            'matched_patterns' => []
        ];
        
        foreach ($this->intentPatterns as $action => $patterns) {
            foreach ($patterns as $pattern) {
                if (strpos($query, $pattern) !== false) {
                    $intent['matched_patterns'][] = $pattern;
                    $intent['confidence'] += 0.2;
                    
                    if ($intent['action'] === 'unknown' || $intent['confidence'] > 0.5) {
                        $intent['action'] = $action;
                    }
                }
            }
        }
        
        return $intent;
    }
    
    private function extractEntities($query)
    {
        $entities = [];
        
        foreach ($this->entityTypes as $entity_type => $keywords) {
            foreach ($keywords as $keyword) {
                if (strpos($query, $keyword) !== false) {
                    $entities[$entity_type] = [
                        'type' => $entity_type,
                        'keyword' => $keyword,
                        'confidence' => $this->calculateEntityConfidence($query, $keyword)
                    ];
                    break; // Take first match per entity type
                }
            }
        }
        
        return $entities;
    }
    
    private function extractParameters($query)
    {
        $parameters = [
            'numbers' => [],
            'dates' => [],
            'names' => [],
            'grades' => []
        ];
        
        // Extract numbers
        preg_match_all('/\d+/', $query, $numbers);
        $parameters['numbers'] = $numbers[0];
        
        // Extract potential dates
        preg_match_all('/\d{4}|\d{1,2}\/\d{1,2}|\d{1,2}-\d{1,2}/', $query, $dates);
        $parameters['dates'] = $dates[0];
        
        // Extract potential names (capitalized words)
        preg_match_all('/[A-Z][a-z]+/', $query, $names);
        $parameters['names'] = $names[0];
        
        // Extract grade levels
        preg_match_all('/kelas\s*(\d+|[IVX]+)/i', $query, $grades);
        $parameters['grades'] = isset($grades[1]) ? $grades[1] : [];
        
        return $parameters;
    }
    
    private function generateSearchSuggestions($query, $entities, $user_context)
    {
        $suggestions = [];
        
        // Generate entity-based suggestions
        foreach ($entities as $entity_type => $entity_data) {
            switch ($entity_type) {
                case 'siswa':
                    $suggestions[] = "Cari siswa berdasarkan nama atau NIS";
                    $suggestions[] = "Tampilkan daftar siswa kelas tertentu";
                    break;
                case 'guru':
                    $suggestions[] = "Cari guru berdasarkan nama atau mata pelajaran";
                    $suggestions[] = "Tampilkan jadwal mengajar guru";
                    break;
                case 'tagihan':
                    $suggestions[] = "Cari tagihan siswa yang belum dibayar";
                    $suggestions[] = "Tampilkan laporan pembayaran bulanan";
                    break;
            }
        }
        
        // Add contextual suggestions
        if (isset($user_context['lembaga_id'])) {
            $suggestions[] = "Tampilkan statistik lembaga";
            $suggestions[] = "Generate laporan akademik";
        }
        
        return array_unique($suggestions);
    }
    
    private function buildSQLQuery($intent, $entities, $parameters, $user_context)
    {
        if ($intent['action'] !== 'search' || empty($entities)) {
            return null;
        }
        
        $query_parts = [];
        
        foreach ($entities as $entity_type => $entity_data) {
            switch ($entity_type) {
                case 'siswa':
                    $query_parts[] = $this->buildSiswaQuery($parameters, $user_context);
                    break;
                case 'guru':
                    $query_parts[] = $this->buildGuruQuery($parameters, $user_context);
                    break;
                case 'tagihan':
                    $query_parts[] = $this->buildTagihanQuery($parameters, $user_context);
                    break;
            }
        }
        
        return $query_parts;
    }
    
    private function buildSiswaQuery($parameters, $user_context)
    {
        $query = Siswa::query();
        
        if (isset($user_context['lembaga_id'])) {
            $query->where('lembaga_id', $user_context['lembaga_id']);
        }
        
        // Add name search if names found
        if (!empty($parameters['names'])) {
            $query->where(function($q) use ($parameters) {
                foreach ($parameters['names'] as $name) {
                    $q->orWhere('nama', 'LIKE', "%{$name}%");
                }
            });
        }
        
        // Add grade filter if grades found
        if (!empty($parameters['grades'])) {
            $query->whereHas('kelas', function($q) use ($parameters) {
                foreach ($parameters['grades'] as $grade) {
                    $q->orWhere('tingkat', $grade);
                }
            });
        }
        
        return [
            'model' => 'Siswa',
            'query' => $query->toSql(),
            'bindings' => $query->getBindings()
        ];
    }
    
    private function buildGuruQuery($parameters, $user_context)
    {
        $query = Guru::query();
        
        if (isset($user_context['lembaga_id'])) {
            $query->where('lembaga_id', $user_context['lembaga_id']);
        }
        
        if (!empty($parameters['names'])) {
            $query->where(function($q) use ($parameters) {
                foreach ($parameters['names'] as $name) {
                    $q->orWhere('nama', 'LIKE', "%{$name}%");
                }
            });
        }
        
        return [
            'model' => 'Guru',
            'query' => $query->toSql(),
            'bindings' => $query->getBindings()
        ];
    }
    
    private function buildTagihanQuery($parameters, $user_context)
    {
        $query = Tagihan::query();
        
        if (isset($user_context['lembaga_id'])) {
            $query->where('lembaga_id', $user_context['lembaga_id']);
        }
        
        // Add year filter if numbers that look like years
        foreach ($parameters['numbers'] as $number) {
            if ($number >= 2020 && $number <= 2030) {
                $query->whereYear('created_at', $number);
                break;
            }
        }
        
        return [
            'model' => 'Tagihan',
            'query' => $query->toSql(),
            'bindings' => $query->getBindings()
        ];
    }
    
    private function calculateConfidenceScore($intent, $entities, $parameters)
    {
        $score = 0;
        
        // Intent confidence
        $score += $intent['confidence'] * 0.4;
        
        // Entity confidence
        $entity_score = 0;
        foreach ($entities as $entity) {
            $entity_score += $entity['confidence'];
        }
        $score += min(1.0, $entity_score / count($entities ?: [1])) * 0.4;
        
        // Parameter bonus
        $param_count = count($parameters['numbers']) + count($parameters['names']) + count($parameters['dates']);
        $score += min(0.2, $param_count * 0.05);
        
        return round(min(1.0, $score), 2);
    }
    
    private function calculateEntityConfidence($query, $keyword)
    {
        // Simple confidence based on exact match vs partial match
        $word_boundary_match = preg_match('/\b' . preg_quote($keyword) . '\b/', $query);
        return $word_boundary_match ? 0.9 : 0.6;
    }
    
    private function searchSiswa($query, $entity_data, $user_context)
    {
        $siswa_query = Siswa::query();
        
        if (isset($user_context['lembaga_id'])) {
            $siswa_query->where('lembaga_id', $user_context['lembaga_id']);
        }
        
        // Search by name, NIS, or other fields
        $siswa_query->where(function($q) use ($query) {
            $q->where('nama', 'LIKE', "%{$query}%")
              ->orWhere('nis', 'LIKE', "%{$query}%")
              ->orWhere('nisn', 'LIKE', "%{$query}%");
        });
        
        return $siswa_query->with(['kelas', 'lembaga'])->limit(10)->get();
    }
    
    private function searchGuru($query, $entity_data, $user_context)
    {
        $guru_query = Guru::query();
        
        if (isset($user_context['lembaga_id'])) {
            $guru_query->where('lembaga_id', $user_context['lembaga_id']);
        }
        
        $guru_query->where(function($q) use ($query) {
            $q->where('nama', 'LIKE', "%{$query}%")
              ->orWhere('nip', 'LIKE', "%{$query}%");
        });
        
        return $guru_query->with(['lembaga'])->limit(10)->get();
    }
    
    private function searchKelas($query, $entity_data, $user_context)
    {
        $kelas_query = Kelas::query();
        
        if (isset($user_context['lembaga_id'])) {
            $kelas_query->where('lembaga_id', $user_context['lembaga_id']);
        }
        
        $kelas_query->where('nama', 'LIKE', "%{$query}%");
        
        return $kelas_query->with(['lembaga'])->limit(10)->get();
    }
    
    private function searchMataPelajaran($query, $entity_data, $user_context)
    {
        $mapel_query = MataPelajaran::query();
        
        $mapel_query->where('nama', 'LIKE', "%{$query}%");
        
        return $mapel_query->limit(10)->get();
    }
    
    private function searchTagihan($query, $entity_data, $user_context)
    {
        $tagihan_query = Tagihan::query();
        
        if (isset($user_context['lembaga_id'])) {
            $tagihan_query->where('lembaga_id', $user_context['lembaga_id']);
        }
        
        $tagihan_query->where('nama', 'LIKE', "%{$query}%");
        
        return $tagihan_query->with(['siswa', 'lembaga'])->limit(10)->get();
    }
    
    private function searchLembaga($query, $entity_data, $user_context)
    {
        $lembaga_query = Lembaga::query();
        
        $lembaga_query->where('nama', 'LIKE', "%{$query}%");
        
        return $lembaga_query->limit(10)->get();
    }
    
    private function globalSearch($query, $user_context)
    {
        return [
            'siswa' => $this->searchSiswa($query, [], $user_context),
            'guru' => $this->searchGuru($query, [], $user_context),
            'kelas' => $this->searchKelas($query, [], $user_context),
            'mata_pelajaran' => $this->searchMataPelajaran($query, [], $user_context),
            'tagihan' => $this->searchTagihan($query, [], $user_context)
        ];
    }
    
    private function rankSearchResults($results, $processed)
    {
        // Simple ranking based on entity confidence and result count
        $ranked = [];
        
        foreach ($results as $entity_type => $entity_results) {
            if (!empty($entity_results)) {
                $confidence = isset($processed['entities'][$entity_type]) 
                    ? $processed['entities'][$entity_type]['confidence'] 
                    : 0.5;
                
                $ranked[$entity_type] = [
                    'results' => $entity_results,
                    'count' => count($entity_results),
                    'confidence' => $confidence,
                    'relevance_score' => $confidence * count($entity_results)
                ];
            }
        }
        
        // Sort by relevance score
        uasort($ranked, function($a, $b) {
            return $b['relevance_score'] <=> $a['relevance_score'];
        });
        
        return $ranked;
    }
    
    private function generateAdminSuggestions($context)
    {
        return [
            'quick_actions' => [
                'Lihat siswa yang belum bayar bulan ini',
                'Tampilkan laporan kehadiran harian',
                'Cek guru yang belum input nilai',
                'Generate laporan keuangan'
            ],
            'insights' => [
                'Tingkat kehadiran siswa menurun 5% minggu ini',
                'Ada 15 tagihan yang jatuh tempo besok',
                '3 kelas memiliki rata-rata nilai dibawah KKM'
            ],
            'recommendations' => [
                'Kirim reminder pembayaran ke wali murid',
                'Evaluasi metode pengajaran untuk kelas dengan nilai rendah',
                'Update jadwal pelajaran semester baru'
            ]
        ];
    }
    
    private function generateGuruSuggestions($context)
    {
        return [
            'quick_actions' => [
                'Input nilai ulangan harian',
                'Cek kehadiran siswa hari ini',
                'Lihat jadwal mengajar minggu ini',
                'Upload materi pelajaran'
            ],
            'insights' => [
                'Kelas XI-A menunjukkan peningkatan nilai',
                '5 siswa sering terlambat minggu ini',
                'Materi Matematika perlu review tambahan'
            ]
        ];
    }
    
    private function generateWaliMuridSuggestions($context)
    {
        return [
            'quick_actions' => [
                'Cek nilai terbaru anak',
                'Lihat jadwal pelajaran',
                'Bayar tagihan sekolah',
                'Hubungi wali kelas'
            ],
            'insights' => [
                'Anak Anda mendapat nilai bagus di Matematika',
                'Ada tagihan yang jatuh tempo minggu depan',
                'Kehadiran anak konsisten bulan ini'
            ]
        ];
    }
    
    private function classifyDocumentType($content)
    {
        $types = [
            'surat' => ['surat', 'perihal', 'kepada yth', 'hormat kami'],
            'laporan' => ['laporan', 'hasil', 'evaluasi', 'analisis'],
            'pengumuman' => ['pengumuman', 'diberitahukan', 'diumumkan'],
            'formulir' => ['nama', 'alamat', 'tanggal lahir', 'isian']
        ];
        
        $content_lower = strtolower($content);
        $scores = [];
        
        foreach ($types as $type => $keywords) {
            $score = 0;
            foreach ($keywords as $keyword) {
                if (strpos($content_lower, $keyword) !== false) {
                    $score++;
                }
            }
            $scores[$type] = $score;
        }
        
        return array_keys($scores, max($scores))[0] ?? 'unknown';
    }
    
    private function extractEntitiesFromDocument($content)
    {
        $entities = [];
        
        // Extract names (assuming they're capitalized properly)
        preg_match_all('/[A-Z][a-z]+ [A-Z][a-z]+/', $content, $names);
        $entities['names'] = array_unique($names[0]);
        
        // Extract dates
        preg_match_all('/\d{1,2}\/\d{1,2}\/\d{4}|\d{1,2}-\d{1,2}-\d{4}/', $content, $dates);
        $entities['dates'] = array_unique($dates[0]);
        
        // Extract numbers
        preg_match_all('/\d+/', $content, $numbers);
        $entities['numbers'] = array_unique($numbers[0]);
        
        return $entities;
    }
    
    private function extractKeyInformation($content)
    {
        // Extract key-value pairs and important information
        $key_info = [];
        
        // Look for patterns like "Nama: John Doe"
        preg_match_all('/([A-Za-z\s]+):\s*([^\n\r]+)/', $content, $matches, PREG_SET_ORDER);
        foreach ($matches as $match) {
            $key_info[trim($match[1])] = trim($match[2]);
        }
        
        return $key_info;
    }
    
    private function analyzeSentiment($content)
    {
        // Simple sentiment analysis
        $positive_words = ['baik', 'bagus', 'excellent', 'sempurna', 'berhasil', 'sukses'];
        $negative_words = ['buruk', 'jelek', 'gagal', 'masalah', 'error', 'salah'];
        
        $content_lower = strtolower($content);
        $positive_count = 0;
        $negative_count = 0;
        
        foreach ($positive_words as $word) {
            $positive_count += substr_count($content_lower, $word);
        }
        
        foreach ($negative_words as $word) {
            $negative_count += substr_count($content_lower, $word);
        }
        
        if ($positive_count > $negative_count) {
            return 'positive';
        } elseif ($negative_count > $positive_count) {
            return 'negative';
        } else {
            return 'neutral';
        }
    }
    
    private function generateSummary($content)
    {
        // Simple extractive summarization
        $sentences = preg_split('/[.!?]+/', $content);
        $sentences = array_filter(array_map('trim', $sentences));
        
        if (count($sentences) <= 3) {
            return implode('. ', $sentences) . '.';
        }
        
        // Take first, middle, and last sentences
        $summary_sentences = [
            $sentences[0],
            $sentences[intval(count($sentences) / 2)],
            end($sentences)
        ];
        
        return implode('. ', $summary_sentences) . '.';
    }
    
    private function extractActionableItems($content)
    {
        $action_words = ['harus', 'perlu', 'diminta', 'diharapkan', 'segera', 'urgent'];
        $actionable_items = [];
        
        $sentences = preg_split('/[.!?]+/', $content);
        foreach ($sentences as $sentence) {
            foreach ($action_words as $action_word) {
                if (stripos($sentence, $action_word) !== false) {
                    $actionable_items[] = trim($sentence);
                    break;
                }
            }
        }
        
        return array_unique($actionable_items);
    }
    
    private function calculateDocumentAnalysisConfidence($analysis)
    {
        $confidence = 0;
        
        // Document type confidence
        if ($analysis['document_type'] !== 'unknown') {
            $confidence += 0.3;
        }
        
        // Entities found confidence
        $entity_count = count($analysis['entities_found']['names']) + 
                       count($analysis['entities_found']['dates']) + 
                       count($analysis['entities_found']['numbers']);
        $confidence += min(0.3, $entity_count * 0.05);
        
        // Key information confidence
        $confidence += min(0.2, count($analysis['key_information']) * 0.02);
        
        // Actionable items confidence
        $confidence += min(0.2, count($analysis['actionable_items']) * 0.05);
        
        return round($confidence, 2);
    }
    
    private function generateSearchResponse($processed, $context)
    {
        return [
            'type' => 'search_result',
            'message' => 'Saya akan mencari informasi yang Anda butuhkan.',
            'action' => 'execute_search',
            'data' => $processed
        ];
    }
    
    private function generateCreateResponse($processed, $context)
    {
        return [
            'type' => 'create_guidance',
            'message' => 'Saya akan membantu Anda membuat data baru. Apa yang ingin dibuat?',
            'action' => 'show_create_form',
            'data' => $processed
        ];
    }
    
    private function generateReportResponse($processed, $context)
    {
        return [
            'type' => 'report_generation',
            'message' => 'Saya akan generate laporan untuk Anda.',
            'action' => 'generate_report',
            'data' => $processed
        ];
    }
    
    private function generateAnalysisResponse($processed, $context)
    {
        return [
            'type' => 'analysis_result',
            'message' => 'Saya akan menganalisis data yang Anda minta.',
            'action' => 'perform_analysis',
            'data' => $processed
        ];
    }
    
    private function generateGenericResponse($processed, $context)
    {
        return [
            'type' => 'general_assistance',
            'message' => 'Maaf, saya belum sepenuhnya memahami permintaan Anda. Bisakah Anda jelaskan lebih spesifik?',
            'action' => 'request_clarification',
            'suggestions' => [
                'Cari data siswa',
                'Lihat laporan keuangan',
                'Analisis performa akademik',
                'Generate jadwal pelajaran'
            ]
        ];
    }
    
    private function cleanSpeechText($audio_text)
    {
        // Remove common speech-to-text artifacts
        $cleaned = str_replace(['um', 'uh', 'eh'], '', strtolower($audio_text));
        $cleaned = preg_replace('/\s+/', ' ', $cleaned);
        return trim($cleaned);
    }
    
    private function generateVoiceResponse($processed)
    {
        return [
            'text_response' => 'Permintaan Anda sedang diproses.',
            'audio_response_text' => 'Baik, saya akan membantu Anda.',
            'should_speak' => true,
            'voice_actions' => []
        ];
    }
}
