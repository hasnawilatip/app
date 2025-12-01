<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Lembaga;
use App\Models\Berita;
use App\Models\KomunikasiGuru;
use App\Services\ErrorTrackingService;

class NLPService
{
    protected $lembagaId;
    protected $errorTracking;
    protected $cacheTimeout = 1800; // 30 menit

    public function __construct($lembagaId)
    {
        $this->lembagaId = $lembagaId;
        $this->errorTracking = new ErrorTrackingService();
    }

    /**
     * Analisis sentimen komunikasi
     */
    public function analyzeSentiment($text, $type = 'general')
    {
        $cacheKey = "nlp_sentiment_{$this->lembagaId}_{$type}_" . md5($text);
        
        return Cache::remember($cacheKey, $this->cacheTimeout, function() use ($text, $type) {
            try {
                // Preprocessing text
                $cleanedText = $this->preprocessText($text);
                
                // Sentiment analysis using local algorithm
                $sentiment = $this->performSentimentAnalysis($cleanedText, $type);
                
                // Add context-aware scoring
                $contextScore = $this->calculateContextualScore($cleanedText, $type);
                
                return [
                    'sentiment' => $sentiment['label'],
                    'confidence' => $sentiment['confidence'],
                    'score' => $sentiment['score'],
                    'contextual_score' => $contextScore,
                    'keywords' => $this->extractKeywords($cleanedText),
                    'emotions' => $this->detectEmotions($cleanedText),
                    'processed_at' => now()
                ];
                
            } catch (\Exception $e) {
                ErrorTrackingService::track($e, [
                    'service' => 'NLPService',
                    'method' => 'analyzeSentiment',
                    'type' => $type
                ]);
                
                return $this->getFallbackSentiment();
            }
        });
    }

    /**
     * Analisis komunikasi guru-siswa
     */
    public function analyzeTeacherStudentCommunication($teacherId, $studentId = null, $dateRange = null)
    {
        $cacheKey = "nlp_teacher_comm_{$this->lembagaId}_{$teacherId}_{$studentId}_" . 
                   ($dateRange ? md5(serialize($dateRange)) : 'all');
                   
        return Cache::remember($cacheKey, $this->cacheTimeout, function() use ($teacherId, $studentId, $dateRange) {
            try {
                // Gunakan model generik untuk komunikasi
                $communications = collect(); // Placeholder - sesuaikan dengan model yang ada
                
                $analysis = [
                    'total_communications' => $communications->count(),
                    'sentiment_distribution' => [],
                    'communication_quality' => 0,
                    'interaction_patterns' => [],
                    'recommendations' => [],
                    'trend_analysis' => []
                ];
                
                foreach ($communications as $comm) {
                    $sentiment = $this->analyzeSentiment($comm->pesan, 'teacher_student');
                    $analysis['sentiment_distribution'][] = $sentiment;
                }
                
                $analysis['communication_quality'] = $this->calculateCommunicationQuality($analysis['sentiment_distribution']);
                $analysis['interaction_patterns'] = $this->identifyInteractionPatterns($communications);
                $analysis['recommendations'] = $this->generateCommunicationRecommendations($analysis);
                $analysis['trend_analysis'] = $this->analyzeCommunicationTrends($communications);
                
                return $analysis;
                
            } catch (\Exception $e) {
                ErrorTrackingService::track($e, [
                    'service' => 'NLPService',
                    'method' => 'analyzeTeacherStudentCommunication',
                    'teacher_id' => $teacherId
                ]);
                
                return $this->getEmptyAnalysis();
            }
        });
    }

    /**
     * Generate respons otomatis
     */
    public function generateAutoResponse($inputText, $context = [], $responseType = 'general')
    {
        try {
            // Analisis input
            $inputAnalysis = $this->analyzeSentiment($inputText, $responseType);
            
            // Identifikasi intent
            $intent = $this->identifyIntent($inputText, $context);
            
            // Generate respons berdasarkan template dan context
            $response = $this->buildContextualResponse($intent, $inputAnalysis, $context, $responseType);
            
            // Personalisasi respons
            $personalizedResponse = $this->personalizeResponse($response, $context);
            
            return [
                'response' => $personalizedResponse,
                'intent' => $intent,
                'confidence' => $inputAnalysis['confidence'],
                'response_type' => $responseType,
                'suggestions' => $this->generateResponseSuggestions($intent, $context)
            ];
            
        } catch (\Exception $e) {
            ErrorTrackingService::track($e, [
                'service' => 'NLPService',
                'method' => 'generateAutoResponse',
                'response_type' => $responseType
            ]);
            
            return $this->getFallbackResponse($responseType);
        }
    }

    /**
     * Ekstrak informasi akademik dari teks
     */
    public function extractAcademicInfo($text)
    {
        try {
            $academicEntities = [
                'subjects' => $this->extractSubjects($text),
                'grades' => $this->extractGrades($text),
                'dates' => $this->extractDates($text),
                'activities' => $this->extractActivities($text),
                'achievements' => $this->extractAchievements($text),
                'concerns' => $this->extractConcerns($text)
            ];
            
            return $academicEntities;
            
        } catch (\Exception $e) {
            ErrorTrackingService::track($e, [
                'service' => 'NLPService',
                'method' => 'extractAcademicInfo'
            ]);
            
            return [];
        }
    }

    /**
     * Preprocessing teks
     */
    protected function preprocessText($text)
    {
        // Normalisasi whitespace
        $text = preg_replace('/\s+/', ' ', trim($text));
        
        // Normalisasi bahasa gaul/singkatan
        $text = $this->normalizeSlang($text);
        
        // Hapus karakter khusus yang tidak perlu
        $text = preg_replace('/[^\p{L}\p{N}\s\.,!?-]/u', '', $text);
        
        return $text;
    }

    /**
     * Analisis sentimen lokal
     */
    protected function performSentimentAnalysis($text, $type)
    {
        // Load sentiment dictionary berdasarkan type
        $dictionary = $this->loadSentimentDictionary($type);
        
        $words = explode(' ', strtolower($text));
        $scores = [];
        
        foreach ($words as $word) {
            if (isset($dictionary[$word])) {
                $scores[] = $dictionary[$word];
            }
        }
        
        if (empty($scores)) {
            return ['label' => 'neutral', 'confidence' => 0.5, 'score' => 0];
        }
        
        $avgScore = array_sum($scores) / count($scores);
        
        if ($avgScore > 0.1) {
            $label = 'positive';
        } elseif ($avgScore < -0.1) {
            $label = 'negative';
        } else {
            $label = 'neutral';
        }
        
        $confidence = min(abs($avgScore) * 2, 1.0);
        
        return [
            'label' => $label,
            'confidence' => $confidence,
            'score' => $avgScore
        ];
    }

    /**
     * Identifikasi intent dari teks
     */
    protected function identifyIntent($text, $context)
    {
        $intents = [
            'question' => '/\b(apa|bagaimana|kapan|dimana|mengapa|kenapa)\b/i',
            'complaint' => '/\b(keluhan|masalah|susah|sulit|tidak bisa)\b/i',
            'request' => '/\b(tolong|bantu|minta|mohon|bisa tidak)\b/i',
            'information' => '/\b(info|informasi|berita|pengumuman)\b/i',
            'greeting' => '/\b(halo|hai|selamat|terima kasih)\b/i',
            'academic' => '/\b(nilai|ujian|tugas|pelajaran|pr)\b/i'
        ];
        
        foreach ($intents as $intent => $pattern) {
            if (preg_match($pattern, $text)) {
                return $intent;
            }
        }
        
        return 'general';
    }

    /**
     * Load sentiment dictionary
     */
    protected function loadSentimentDictionary($type)
    {
        $cacheKey = "sentiment_dict_{$type}";
        
        return Cache::remember($cacheKey, 3600, function() use ($type) {
            // Dictionary dasar bahasa Indonesia untuk konteks pendidikan
            $baseDict = [
                'bagus' => 0.8, 'baik' => 0.7, 'senang' => 0.9, 'suka' => 0.8,
                'buruk' => -0.8, 'jelek' => -0.7, 'sedih' => -0.8, 'marah' => -0.9,
                'pintar' => 0.9, 'rajin' => 0.8, 'malas' => -0.7, 'bodoh' => -0.9,
                'lulus' => 0.9, 'gagal' => -0.8, 'berhasil' => 0.8, 'sukses' => 0.9,
                'mudah' => 0.6, 'sulit' => -0.6, 'susah' => -0.7, 'bingung' => -0.5
            ];
            
            // Customize berdasarkan type
            if ($type === 'teacher_student') {
                $baseDict = array_merge($baseDict, [
                    'hormat' => 0.8, 'sopan' => 0.7, 'kasar' => -0.8, 'nakal' => -0.6
                ]);
            }
            
            return $baseDict;
        });
    }

    /**
     * Generate fallback response
     */
    protected function getFallbackResponse($type)
    {
        $responses = [
            'general' => 'Terima kasih atas pesan Anda. Saya akan menyampaikan kepada pihak yang berwenang.',
            'teacher_student' => 'Pesan Anda telah diterima. Guru akan merespons segera.',
            'parent' => 'Terima kasih atas perhatian Anda terhadap pendidikan anak.'
        ];
        
        return [
            'response' => $responses[$type] ?? $responses['general'],
            'intent' => 'unknown',
            'confidence' => 0.3,
            'response_type' => $type,
            'suggestions' => []
        ];
    }

    /**
     * Calculate communication quality
     */
    protected function calculateCommunicationQuality($sentiments)
    {
        if (empty($sentiments)) return 0;
        
        $totalScore = 0;
        $totalConfidence = 0;
        
        foreach ($sentiments as $sentiment) {
            $score = 0;
            if ($sentiment['sentiment'] === 'positive') {
                $score = 1;
            } elseif ($sentiment['sentiment'] === 'negative') {
                $score = -1;
            }
            
            $totalScore += $score * $sentiment['confidence'];
            $totalConfidence += $sentiment['confidence'];
        }
        
        if ($totalConfidence === 0) return 0;
        
        // Normalize to 0-100 scale
        $quality = (($totalScore / $totalConfidence) + 1) * 50;
        
        return round($quality, 2);
    }

    /**
     * Generate communication recommendations
     */
    protected function generateCommunicationRecommendations($analysis)
    {
        $recommendations = [];
        
        if ($analysis['communication_quality'] < 50) {
            $recommendations[] = 'Tingkatkan penggunaan kata-kata positif dalam komunikasi';
            $recommendations[] = 'Berikan feedback konstruktif kepada siswa';
        }
        
        if ($analysis['total_communications'] < 5) {
            $recommendations[] = 'Tingkatkan frekuensi komunikasi dengan siswa';
        }
        
        return $recommendations;
    }

    /**
     * Extract keywords from text
     */
    protected function extractKeywords($text)
    {
        $stopwords = ['dan', 'atau', 'dengan', 'untuk', 'dalam', 'pada', 'dari', 'ke', 'yang', 'adalah', 'ini', 'itu'];
        $words = explode(' ', strtolower($text));
        $keywords = array_diff($words, $stopwords);
        
        return array_slice(array_unique($keywords), 0, 10);
    }

    /**
     * Detect emotions from text
     */
    protected function detectEmotions($text)
    {
        $emotions = [
            'joy' => ['senang', 'gembira', 'bahagia', 'suka'],
            'sadness' => ['sedih', 'kecewa', 'duka'],
            'anger' => ['marah', 'kesal', 'jengkel'],
            'fear' => ['takut', 'khawatir', 'cemas'],
            'surprise' => ['kaget', 'terkejut', 'heran']
        ];
        
        $detectedEmotions = [];
        $text = strtolower($text);
        
        foreach ($emotions as $emotion => $keywords) {
            foreach ($keywords as $keyword) {
                if (strpos($text, $keyword) !== false) {
                    $detectedEmotions[] = $emotion;
                    break;
                }
            }
        }
        
        return array_unique($detectedEmotions);
    }

    /**
     * Get fallback sentiment
     */
    protected function getFallbackSentiment()
    {
        return [
            'sentiment' => 'neutral',
            'confidence' => 0.3,
            'score' => 0,
            'contextual_score' => 0,
            'keywords' => [],
            'emotions' => [],
            'processed_at' => now()
        ];
    }

    /**
     * Get empty analysis
     */
    protected function getEmptyAnalysis()
    {
        return [
            'total_communications' => 0,
            'sentiment_distribution' => [],
            'communication_quality' => 0,
            'interaction_patterns' => [],
            'recommendations' => ['Belum ada data komunikasi yang cukup untuk analisis'],
            'trend_analysis' => []
        ];
    }

    // Placeholder methods - implement as needed
    protected function normalizeSlang($text) { return $text; }
    protected function calculateContextualScore($text, $type) { return 0; }
    protected function identifyInteractionPatterns($communications) { return []; }
    protected function analyzeCommunicationTrends($communications) { return []; }
    protected function buildContextualResponse($intent, $analysis, $context, $type) { return 'Response generated'; }
    protected function personalizeResponse($response, $context) { return $response; }
    protected function generateResponseSuggestions($intent, $context) { return []; }
    protected function extractSubjects($text) { return []; }
    protected function extractGrades($text) { return []; }
    protected function extractDates($text) { return []; }
    protected function extractActivities($text) { return []; }
    protected function extractAchievements($text) { return []; }
    protected function extractConcerns($text) { return []; }
}
