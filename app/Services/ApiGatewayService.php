<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Config;
use Carbon\Carbon;

/**
 * API Gateway Service
 * 
 * Comprehensive API gateway for managing all external integrations,
 * request routing, authentication, rate limiting, and response caching.
 * 
 * Features:
 * - Centralized API management
 * - Rate limiting and throttling
 * - Request/response transformation
 * - Circuit breaker pattern
 * - API versioning support
 * - Authentication management
 * - Webhook handling
 * - Response caching
 * - Request logging and analytics
 * - Health monitoring
 */
class ApiGatewayService
{
    protected $config;
    protected $rateLimiter;
    protected $circuitBreaker;
    
    public function __construct()
    {
        $this->config = config('api-gateway');
        $this->rateLimiter = new RateLimiter();
        $this->circuitBreaker = new CircuitBreaker();
    }
    
    /**
     * Route API request through gateway
     */
    public function routeRequest($service, $endpoint, $method = 'GET', $data = [], $options = [])
    {
        try {
            // Pre-processing
            $this->validateRequest($service, $endpoint, $method, $data);
            $this->checkRateLimit($service, $options['user_id'] ?? null);
            $this->checkCircuitBreaker($service);
            
            // Build request
            $url = $this->buildUrl($service, $endpoint);
            $headers = $this->buildHeaders($service, $options);
            $transformedData = $this->transformRequest($service, $endpoint, $data);
            
            // Check cache first
            $cacheKey = $this->getCacheKey($service, $endpoint, $transformedData);
            if ($method === 'GET' && $cached = Cache::get($cacheKey)) {
                $this->logRequest($service, $endpoint, $method, 'CACHE_HIT');
                return $this->transformResponse($service, $endpoint, $cached);
            }
            
            // Make request
            $response = $this->makeRequest($url, $method, $transformedData, $headers);
            
            // Post-processing
            $this->recordSuccess($service);
            $this->cacheResponse($cacheKey, $response, $service);
            $this->logRequest($service, $endpoint, $method, 'SUCCESS', $response);
            
            return $this->transformResponse($service, $endpoint, $response);
            
        } catch (\Exception $e) {
            $this->recordFailure($service, $e);
            $this->logRequest($service, $endpoint, $method, 'ERROR', null, $e);
            throw new ApiGatewayException("API Gateway Error: " . $e->getMessage(), 0, $e);
        }
    }
    
    /**
     * Register new API service
     */
    public function registerService($name, $config)
    {
        $serviceConfig = [
            'base_url' => $config['base_url'],
            'auth_type' => $config['auth_type'] ?? 'none',
            'auth_config' => $config['auth_config'] ?? [],
            'rate_limit' => $config['rate_limit'] ?? 100,
            'timeout' => $config['timeout'] ?? 30,
            'retry_attempts' => $config['retry_attempts'] ?? 3,
            'cache_ttl' => $config['cache_ttl'] ?? 300,
            'circuit_breaker' => $config['circuit_breaker'] ?? [
                'failure_threshold' => 5,
                'recovery_timeout' => 60,
                'expected_exception' => 'GuzzleHttp\Exception\RequestException'
            ],
            'transformers' => $config['transformers'] ?? [],
            'webhooks' => $config['webhooks'] ?? [],
            'health_check' => $config['health_check'] ?? '/health'
        ];
        
        Cache::put("api_gateway.services.{$name}", $serviceConfig, 3600);
        
        Log::info("API Gateway: Service registered", [
            'service' => $name,
            'config' => $serviceConfig
        ]);
        
        return $serviceConfig;
    }
    
    /**
     * WhatsApp Business API Integration
     */
    public function sendWhatsAppMessage($to, $message, $options = [])
    {
        $data = [
            'messaging_product' => 'whatsapp',
            'to' => $to,
            'type' => $options['type'] ?? 'text',
            'text' => [
                'body' => $message
            ]
        ];
        
        if (isset($options['template'])) {
            $data['type'] = 'template';
            $data['template'] = $options['template'];
            unset($data['text']);
        }
        
        return $this->routeRequest('whatsapp', 'messages', 'POST', $data, $options);
    }
    
    /**
     * Email Service Integration (Mailchimp, SendGrid, etc.)
     */
    public function sendEmail($provider, $to, $subject, $content, $options = [])
    {
        $data = [
            'to' => $to,
            'subject' => $subject,
            'content' => $content,
            'from' => $options['from'] ?? config('mail.from.address'),
            'template_id' => $options['template_id'] ?? null,
            'attachments' => $options['attachments'] ?? [],
            'tags' => $options['tags'] ?? []
        ];
        
        return $this->routeRequest($provider, 'send', 'POST', $data, $options);
    }
    
    /**
     * Payment Gateway Integration (Midtrans, Xendit, etc.)
     */
    public function createPayment($gateway, $amount, $orderId, $customerDetails, $options = [])
    {
        $data = [
            'order_id' => $orderId,
            'gross_amount' => $amount,
            'customer_details' => $customerDetails,
            'payment_type' => $options['payment_type'] ?? 'credit_card',
            'callback_url' => $options['callback_url'] ?? url('/payment/callback'),
            'expiry_duration' => $options['expiry_duration'] ?? 1440, // 24 hours
            'custom_field1' => $options['custom_field1'] ?? null,
            'custom_field2' => $options['custom_field2'] ?? null,
            'custom_field3' => $options['custom_field3'] ?? null
        ];
        
        return $this->routeRequest($gateway, 'charge', 'POST', $data, $options);
    }
    
    /**
     * Google Workspace Integration
     */
    public function googleWorkspaceRequest($endpoint, $method = 'GET', $data = [], $options = [])
    {
        return $this->routeRequest('google_workspace', $endpoint, $method, $data, $options);
    }
    
    /**
     * Microsoft Office 365 Integration
     */
    public function office365Request($endpoint, $method = 'GET', $data = [], $options = [])
    {
        return $this->routeRequest('office365', $endpoint, $method, $data, $options);
    }
    
    /**
     * Zoom API Integration
     */
    public function zoomRequest($endpoint, $method = 'GET', $data = [], $options = [])
    {
        return $this->routeRequest('zoom', $endpoint, $method, $data, $options);
    }
    
    /**
     * Google Meet Integration
     */
    public function googleMeetRequest($endpoint, $method = 'GET', $data = [], $options = [])
    {
        return $this->routeRequest('google_meet', $endpoint, $method, $data, $options);
    }
    
    /**
     * IoT Device Integration
     */
    public function iotDeviceRequest($deviceType, $endpoint, $method = 'GET', $data = [], $options = [])
    {
        $service = "iot_{$deviceType}";
        return $this->routeRequest($service, $endpoint, $method, $data, $options);
    }
    
    /**
     * Cloud Storage Integration (AWS S3, Google Cloud, etc.)
     */
    public function cloudStorageRequest($provider, $endpoint, $method = 'GET', $data = [], $options = [])
    {
        return $this->routeRequest("storage_{$provider}", $endpoint, $method, $data, $options);
    }
    
    /**
     * AI/ML Service Integration (OpenAI, Google AI, etc.)
     */
    public function aiServiceRequest($provider, $endpoint, $method = 'POST', $data = [], $options = [])
    {
        return $this->routeRequest("ai_{$provider}", $endpoint, $method, $data, $options);
    }
    
    /**
     * Webhook Handler
     */
    public function handleWebhook($service, $event, $payload, $signature = null)
    {
        try {
            // Verify webhook signature
            if ($signature && !$this->verifyWebhookSignature($service, $payload, $signature)) {
                throw new \Exception('Invalid webhook signature');
            }
            
            // Transform webhook payload
            $transformedPayload = $this->transformWebhook($service, $event, $payload);
            
            // Process webhook
            $result = $this->processWebhook($service, $event, $transformedPayload);
            
            // Log webhook
            $this->logWebhook($service, $event, $payload, 'SUCCESS', $result);
            
            return $result;
            
        } catch (\Exception $e) {
            $this->logWebhook($service, $event, $payload, 'ERROR', null, $e);
            throw $e;
        }
    }
    
    /**
     * API Health Monitoring
     */
    public function checkServiceHealth($service = null)
    {
        $services = $service ? [$service] : $this->getRegisteredServices();
        $healthStatus = [];
        
        foreach ($services as $serviceName) {
            try {
                $config = $this->getServiceConfig($serviceName);
                $healthEndpoint = $config['health_check'] ?? '/health';
                
                $startTime = microtime(true);
                $response = $this->routeRequest($serviceName, $healthEndpoint, 'GET', [], [
                    'timeout' => 10,
                    'skip_cache' => true
                ]);
                $responseTime = (microtime(true) - $startTime) * 1000;
                
                $healthStatus[$serviceName] = [
                    'status' => 'healthy',
                    'response_time' => round($responseTime, 2),
                    'last_check' => Carbon::now()->toISOString(),
                    'circuit_breaker' => $this->circuitBreaker->getState($serviceName)
                ];
                
            } catch (\Exception $e) {
                $healthStatus[$serviceName] = [
                    'status' => 'unhealthy',
                    'error' => $e->getMessage(),
                    'last_check' => Carbon::now()->toISOString(),
                    'circuit_breaker' => $this->circuitBreaker->getState($serviceName)
                ];
            }
        }
        
        return $healthStatus;
    }
    
    /**
     * API Analytics
     */
    public function getApiAnalytics($service = null, $period = '24h')
    {
        $cacheKey = "api_gateway.analytics.{$service}.{$period}";
        
        return Cache::remember($cacheKey, 300, function () use ($service, $period) {
            $analytics = [
                'total_requests' => $this->getTotalRequests($service, $period),
                'success_rate' => $this->getSuccessRate($service, $period),
                'average_response_time' => $this->getAverageResponseTime($service, $period),
                'error_breakdown' => $this->getErrorBreakdown($service, $period),
                'top_endpoints' => $this->getTopEndpoints($service, $period),
                'rate_limit_hits' => $this->getRateLimitHits($service, $period),
                'cache_hit_rate' => $this->getCacheHitRate($service, $period)
            ];
            
            return $analytics;
        });
    }
    
    /**
     * Request Transformation
     */
    protected function transformRequest($service, $endpoint, $data)
    {
        $config = $this->getServiceConfig($service);
        $transformers = $config['transformers']['request'] ?? [];
        
        foreach ($transformers as $transformer) {
            if (class_exists($transformer)) {
                $data = (new $transformer)->transform($endpoint, $data);
            }
        }
        
        return $data;
    }
    
    /**
     * Response Transformation
     */
    protected function transformResponse($service, $endpoint, $response)
    {
        $config = $this->getServiceConfig($service);
        $transformers = $config['transformers']['response'] ?? [];
        
        foreach ($transformers as $transformer) {
            if (class_exists($transformer)) {
                $response = (new $transformer)->transform($endpoint, $response);
            }
        }
        
        return $response;
    }
    
    /**
     * Build request URL
     */
    protected function buildUrl($service, $endpoint)
    {
        $config = $this->getServiceConfig($service);
        $baseUrl = rtrim($config['base_url'], '/');
        $endpoint = ltrim($endpoint, '/');
        
        return "{$baseUrl}/{$endpoint}";
    }
    
    /**
     * Build request headers
     */
    protected function buildHeaders($service, $options = [])
    {
        $config = $this->getServiceConfig($service);
        $headers = [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'User-Agent' => 'YayasanApp-ApiGateway/1.0'
        ];
        
        // Add authentication headers
        switch ($config['auth_type']) {
            case 'bearer':
                $headers['Authorization'] = 'Bearer ' . $config['auth_config']['token'];
                break;
            case 'api_key':
                $headers[$config['auth_config']['header']] = $config['auth_config']['key'];
                break;
            case 'basic':
                $credentials = base64_encode($config['auth_config']['username'] . ':' . $config['auth_config']['password']);
                $headers['Authorization'] = 'Basic ' . $credentials;
                break;
        }
        
        // Add custom headers
        if (isset($options['headers'])) {
            $headers = array_merge($headers, $options['headers']);
        }
        
        return $headers;
    }
    
    /**
     * Make HTTP request
     */
    protected function makeRequest($url, $method, $data, $headers)
    {
        $httpClient = Http::withHeaders($headers)->timeout(30);
        
        switch (strtoupper($method)) {
            case 'GET':
                $response = $httpClient->get($url, $data);
                break;
            case 'POST':
                $response = $httpClient->post($url, $data);
                break;
            case 'PUT':
                $response = $httpClient->put($url, $data);
                break;
            case 'PATCH':
                $response = $httpClient->patch($url, $data);
                break;
            case 'DELETE':
                $response = $httpClient->delete($url, $data);
                break;
            default:
                throw new \Exception("Unsupported HTTP method: {$method}");
        }
        
        if (!$response->successful()) {
            throw new \Exception("HTTP {$response->status()}: {$response->body()}");
        }
        
        return $response->json();
    }
    
    /**
     * Validate request
     */
    protected function validateRequest($service, $endpoint, $method, $data)
    {
        if (!$this->serviceExists($service)) {
            throw new \Exception("Service '{$service}' not registered");
        }
        
        // Additional validation logic here
        return true;
    }
    
    /**
     * Rate limiting
     */
    protected function checkRateLimit($service, $userId = null)
    {
        $config = $this->getServiceConfig($service);
        $limit = $config['rate_limit'] ?? 100;
        $key = "rate_limit.{$service}." . ($userId ?? 'global');
        
        $attempts = Cache::get($key, 0);
        if ($attempts >= $limit) {
            throw new \Exception("Rate limit exceeded for service '{$service}'");
        }
        
        Cache::put($key, $attempts + 1, 3600);
        return true;
    }
    
    /**
     * Circuit breaker check
     */
    protected function checkCircuitBreaker($service)
    {
        if ($this->circuitBreaker->isOpen($service)) {
            throw new \Exception("Circuit breaker open for service '{$service}'");
        }
        
        return true;
    }
    
    /**
     * Get service configuration
     */
    protected function getServiceConfig($service)
    {
        $config = Cache::get("api_gateway.services.{$service}");
        if (!$config) {
            throw new \Exception("Service '{$service}' configuration not found");
        }
        
        return $config;
    }
    
    /**
     * Check if service exists
     */
    protected function serviceExists($service)
    {
        return Cache::has("api_gateway.services.{$service}");
    }
    
    /**
     * Get registered services
     */
    protected function getRegisteredServices()
    {
        $pattern = "api_gateway.services.*";
        $keys = Cache::getRedis()->keys($pattern);
        
        return array_map(function ($key) {
            return str_replace('api_gateway.services.', '', $key);
        }, $keys);
    }
    
    /**
     * Cache response
     */
    protected function cacheResponse($cacheKey, $response, $service)
    {
        $config = $this->getServiceConfig($service);
        $ttl = $config['cache_ttl'] ?? 300;
        
        if ($ttl > 0) {
            Cache::put($cacheKey, $response, $ttl);
        }
    }
    
    /**
     * Get cache key
     */
    protected function getCacheKey($service, $endpoint, $data)
    {
        return "api_gateway.cache.{$service}." . md5($endpoint . serialize($data));
    }
    
    /**
     * Record success for circuit breaker
     */
    protected function recordSuccess($service)
    {
        $this->circuitBreaker->recordSuccess($service);
    }
    
    /**
     * Record failure for circuit breaker
     */
    protected function recordFailure($service, $exception)
    {
        $this->circuitBreaker->recordFailure($service, $exception);
    }
    
    /**
     * Log API request
     */
    protected function logRequest($service, $endpoint, $method, $status, $response = null, $exception = null)
    {
        $logData = [
            'service' => $service,
            'endpoint' => $endpoint,
            'method' => $method,
            'status' => $status,
            'timestamp' => Carbon::now()->toISOString()
        ];
        
        if ($exception) {
            $logData['error'] = $exception->getMessage();
        }
        
        if ($response && $status === 'SUCCESS') {
            $logData['response_size'] = strlen(json_encode($response));
        }
        
        Log::info('API Gateway Request', $logData);
        
        // Store in analytics cache
        $this->storeAnalytics($service, $endpoint, $method, $status);
    }
    
    /**
     * Log webhook
     */
    protected function logWebhook($service, $event, $payload, $status, $result = null, $exception = null)
    {
        $logData = [
            'service' => $service,
            'event' => $event,
            'status' => $status,
            'payload_size' => strlen(json_encode($payload)),
            'timestamp' => Carbon::now()->toISOString()
        ];
        
        if ($exception) {
            $logData['error'] = $exception->getMessage();
        }
        
        Log::info('API Gateway Webhook', $logData);
    }
    
    /**
     * Store analytics data
     */
    protected function storeAnalytics($service, $endpoint, $method, $status)
    {
        $key = "api_gateway.analytics.raw." . date('Y-m-d-H');
        $data = Cache::get($key, []);
        
        $entry = [
            'service' => $service,
            'endpoint' => $endpoint,
            'method' => $method,
            'status' => $status,
            'timestamp' => time()
        ];
        
        $data[] = $entry;
        Cache::put($key, $data, 86400); // Store for 24 hours
    }
    
    /**
     * Verify webhook signature
     */
    protected function verifyWebhookSignature($service, $payload, $signature)
    {
        $config = $this->getServiceConfig($service);
        $secret = $config['webhook_secret'] ?? null;
        
        if (!$secret) {
            return true; // No signature verification required
        }
        
        $expectedSignature = hash_hmac('sha256', json_encode($payload), $secret);
        return hash_equals($expectedSignature, $signature);
    }
    
    /**
     * Transform webhook payload
     */
    protected function transformWebhook($service, $event, $payload)
    {
        $config = $this->getServiceConfig($service);
        $transformers = $config['transformers']['webhook'] ?? [];
        
        foreach ($transformers as $transformer) {
            if (class_exists($transformer)) {
                $payload = (new $transformer)->transform($event, $payload);
            }
        }
        
        return $payload;
    }
    
    /**
     * Process webhook
     */
    protected function processWebhook($service, $event, $payload)
    {
        // Dispatch webhook event
        event(new \App\Events\WebhookReceived($service, $event, $payload));
        
        return ['status' => 'processed', 'timestamp' => Carbon::now()->toISOString()];
    }
    
    /**
     * Analytics helper methods
     */
    protected function getTotalRequests($service, $period)
    {
        // Implementation for getting total requests from analytics data
        return 0;
    }
    
    protected function getSuccessRate($service, $period)
    {
        // Implementation for calculating success rate
        return 0.0;
    }
    
    protected function getAverageResponseTime($service, $period)
    {
        // Implementation for calculating average response time
        return 0.0;
    }
    
    protected function getErrorBreakdown($service, $period)
    {
        // Implementation for getting error breakdown
        return [];
    }
    
    protected function getTopEndpoints($service, $period)
    {
        // Implementation for getting top endpoints
        return [];
    }
    
    protected function getRateLimitHits($service, $period)
    {
        // Implementation for getting rate limit hits
        return 0;
    }
    
    protected function getCacheHitRate($service, $period)
    {
        // Implementation for calculating cache hit rate
        return 0.0;
    }
}

/**
 * Rate Limiter Class
 */
class RateLimiter
{
    public function checkLimit($key, $limit, $window = 3600)
    {
        $attempts = Cache::get($key, 0);
        if ($attempts >= $limit) {
            return false;
        }
        
        Cache::put($key, $attempts + 1, $window);
        return true;
    }
}

/**
 * Circuit Breaker Class
 */
class CircuitBreaker
{
    protected $states = [];
    
    public function isOpen($service)
    {
        $state = $this->getState($service);
        return $state['status'] === 'open';
    }
    
    public function recordSuccess($service)
    {
        $key = "circuit_breaker.{$service}";
        Cache::forget($key);
    }
    
    public function recordFailure($service, $exception)
    {
        $key = "circuit_breaker.{$service}";
        $failures = Cache::get($key, 0) + 1;
        
        if ($failures >= 5) {
            Cache::put($key . '.status', 'open', 300); // Open for 5 minutes
        }
        
        Cache::put($key, $failures, 300);
    }
    
    public function getState($service)
    {
        $key = "circuit_breaker.{$service}";
        $failures = Cache::get($key, 0);
        $status = Cache::get($key . '.status', 'closed');
        
        return [
            'status' => $status,
            'failures' => $failures,
            'last_failure' => Cache::get($key . '.last_failure')
        ];
    }
}

/**
 * API Gateway Exception
 */
class ApiGatewayException extends \Exception
{
    public function __construct($message = "", $code = 0, \Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
