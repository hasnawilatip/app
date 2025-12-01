<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ApiGatewayService;
use App\Services\IntegrationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

/**
 * API Gateway Controller
 * 
 * Manages API gateway configuration, monitoring, and integrations
 */
class ApiGatewayController extends Controller
{
    protected $apiGateway;
    protected $integrationService;
    
    public function __construct(ApiGatewayService $apiGateway, IntegrationService $integrationService)
    {
        $this->apiGateway = $apiGateway;
        $this->integrationService = $integrationService;
        $this->middleware('auth');
        $this->middleware('auth.admin');
    }
    
    /**
     * API Gateway Dashboard
     */
    public function index()
    {
        $healthStatus = $this->apiGateway->checkServiceHealth();
        $analytics = $this->apiGateway->getApiAnalytics();
        $registeredServices = $this->getRegisteredServicesData();
        
        return view('admin.api-gateway.index', compact(
            'healthStatus',
            'analytics', 
            'registeredServices'
        ));
    }
    
    /**
     * Service Management
     */
    public function services()
    {
        $services = $this->getAllServices();
        $presetConfigs = $this->getPresetConfigurations();
        
        return view('admin.api-gateway.services', compact('services', 'presetConfigs'));
    }
    
    /**
     * Register new service
     */
    public function registerService(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:api_gateway_services,name',
            'base_url' => 'required|url',
            'auth_type' => 'required|in:none,bearer,api_key,basic,oauth2',
            'auth_config' => 'array',
            'rate_limit' => 'integer|min:1|max:10000',
            'timeout' => 'integer|min:1|max:300',
            'cache_ttl' => 'integer|min:0|max:86400'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $config = $this->apiGateway->registerService($request->input('name'), $request->all());
            
            return response()->json([
                'success' => true,
                'message' => 'Service registered successfully',
                'service' => $config
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to register API service', [
                'error' => $e->getMessage(),
                'service_name' => $request->input('name')
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to register service: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Test service connection
     */
    public function testService(Request $request)
    {
        $serviceName = $request->input('service');
        $endpoint = $request->input('endpoint', '/health');
        
        try {
            $startTime = microtime(true);
            $response = $this->apiGateway->routeRequest($serviceName, $endpoint, 'GET', [], [
                'timeout' => 10,
                'skip_cache' => true
            ]);
            $responseTime = (microtime(true) - $startTime) * 1000;
            
            return response()->json([
                'success' => true,
                'response_time' => round($responseTime, 2),
                'status' => 'healthy',
                'response' => $response
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'status' => 'unhealthy'
            ], 500);
        }
    }
    
    /**
     * WhatsApp Integration
     */
    public function whatsappConfig()
    {
        $config = $this->integrationService->getWhatsAppConfig();
        return view('admin.api-gateway.whatsapp', compact('config'));
    }
    
    /**
     * Send WhatsApp message
     */
    public function sendWhatsApp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'to' => 'required|string',
            'message' => 'required|string',
            'type' => 'in:text,template'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $result = $this->apiGateway->sendWhatsAppMessage(
                $request->input('to'),
                $request->input('message'),
                $request->only(['type', 'template'])
            );
            
            return response()->json([
                'success' => true,
                'message' => 'WhatsApp message sent successfully',
                'result' => $result
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send WhatsApp message: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Email Integration
     */
    public function emailConfig()
    {
        $providers = $this->integrationService->getEmailProviders();
        return view('admin.api-gateway.email', compact('providers'));
    }
    
    /**
     * Send email via gateway
     */
    public function sendEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'provider' => 'required|string',
            'to' => 'required|email',
            'subject' => 'required|string',
            'content' => 'required|string'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $result = $this->apiGateway->sendEmail(
                $request->input('provider'),
                $request->input('to'),
                $request->input('subject'),
                $request->input('content'),
                $request->only(['template_id', 'attachments', 'tags'])
            );
            
            return response()->json([
                'success' => true,
                'message' => 'Email sent successfully',
                'result' => $result
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send email: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Payment Gateway Integration
     */
    public function paymentConfig()
    {
        $gateways = $this->integrationService->getPaymentGateways();
        return view('admin.api-gateway.payment', compact('gateways'));
    }
    
    /**
     * Create payment
     */
    public function createPayment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'gateway' => 'required|string',
            'amount' => 'required|numeric|min:1',
            'order_id' => 'required|string',
            'customer_name' => 'required|string',
            'customer_email' => 'required|email'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $customerDetails = [
                'first_name' => $request->input('customer_name'),
                'email' => $request->input('customer_email'),
                'phone' => $request->input('customer_phone', '')
            ];
            
            $result = $this->apiGateway->createPayment(
                $request->input('gateway'),
                $request->input('amount'),
                $request->input('order_id'),
                $customerDetails,
                $request->only(['payment_type', 'callback_url', 'expiry_duration'])
            );
            
            return response()->json([
                'success' => true,
                'message' => 'Payment created successfully',
                'result' => $result
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create payment: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Cloud Services Integration
     */
    public function cloudServices()
    {
        $services = $this->integrationService->getCloudServices();
        return view('admin.api-gateway.cloud', compact('services'));
    }
    
    /**
     * IoT Integration
     */
    public function iotIntegration()
    {
        $devices = $this->integrationService->getIoTDevices();
        return view('admin.api-gateway.iot', compact('devices'));
    }
    
    /**
     * AI/ML Services
     */
    public function aiServices()
    {
        $services = $this->integrationService->getAIServices();
        return view('admin.api-gateway.ai', compact('services'));
    }
    
    /**
     * Webhook Management
     */
    public function webhooks()
    {
        $webhooks = $this->integrationService->getWebhooks();
        return view('admin.api-gateway.webhooks', compact('webhooks'));
    }
    
    /**
     * Handle incoming webhook
     */
    public function handleWebhook(Request $request, $service)
    {
        try {
            $event = $request->header('X-Event-Type', 'unknown');
            $signature = $request->header('X-Signature');
            $payload = $request->all();
            
            $result = $this->apiGateway->handleWebhook($service, $event, $payload, $signature);
            
            return response()->json($result);
            
        } catch (\Exception $e) {
            Log::error('Webhook handling failed', [
                'service' => $service,
                'error' => $e->getMessage(),
                'payload' => $request->all()
            ]);
            
            return response()->json([
                'error' => 'Webhook processing failed'
            ], 500);
        }
    }
    
    /**
     * API Analytics
     */
    public function analytics(Request $request)
    {
        $service = $request->input('service');
        $period = $request->input('period', '24h');
        
        $analytics = $this->apiGateway->getApiAnalytics($service, $period);
        
        if ($request->ajax()) {
            return response()->json($analytics);
        }
        
        return view('admin.api-gateway.analytics', compact('analytics', 'service', 'period'));
    }
    
    /**
     * Health monitoring
     */
    public function health(Request $request)
    {
        $service = $request->input('service');
        $healthStatus = $this->apiGateway->checkServiceHealth($service);
        
        if ($request->ajax()) {
            return response()->json($healthStatus);
        }
        
        return view('admin.api-gateway.health', compact('healthStatus'));
    }
    
    /**
     * API Documentation
     */
    public function documentation()
    {
        $services = $this->getAllServices();
        $endpoints = $this->generateApiDocumentation();
        
        return view('admin.api-gateway.documentation', compact('services', 'endpoints'));
    }
    
    /**
     * Rate Limit Configuration
     */
    public function rateLimits()
    {
        $rateLimits = $this->integrationService->getRateLimits();
        return view('admin.api-gateway.rate-limits', compact('rateLimits'));
    }
    
    /**
     * Cache Management
     */
    public function cacheManagement()
    {
        $cacheStats = $this->getCacheStatistics();
        return view('admin.api-gateway.cache', compact('cacheStats'));
    }
    
    /**
     * Clear API cache
     */
    public function clearCache(Request $request)
    {
        $service = $request->input('service');
        $pattern = $service ? "api_gateway.cache.{$service}.*" : "api_gateway.cache.*";
        
        try {
            $this->clearCacheByPattern($pattern);
            
            return response()->json([
                'success' => true,
                'message' => 'Cache cleared successfully'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to clear cache: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Security settings
     */
    public function security()
    {
        $settings = $this->integrationService->getSecuritySettings();
        return view('admin.api-gateway.security', compact('settings'));
    }
    
    /**
     * Helper Methods
     */
    protected function getRegisteredServicesData()
    {
        // Implementation to get registered services with their configurations
        return [];
    }
    
    protected function getAllServices()
    {
        // Implementation to get all configured services
        return [];
    }
    
    protected function getPresetConfigurations()
    {
        return [
            'whatsapp' => [
                'name' => 'WhatsApp Business API',
                'base_url' => 'https://graph.facebook.com/v17.0',
                'auth_type' => 'bearer',
                'rate_limit' => 100
            ],
            'midtrans' => [
                'name' => 'Midtrans Payment Gateway',
                'base_url' => 'https://api.midtrans.com/v2',
                'auth_type' => 'basic',
                'rate_limit' => 1000
            ],
            'google_workspace' => [
                'name' => 'Google Workspace',
                'base_url' => 'https://www.googleapis.com',
                'auth_type' => 'oauth2',
                'rate_limit' => 100
            ],
            'sendgrid' => [
                'name' => 'SendGrid Email',
                'base_url' => 'https://api.sendgrid.com/v3',
                'auth_type' => 'bearer',
                'rate_limit' => 600
            ]
        ];
    }
    
    protected function generateApiDocumentation()
    {
        // Implementation to generate API documentation
        return [];
    }
    
    protected function getCacheStatistics()
    {
        // Implementation to get cache statistics
        return [
            'total_keys' => 0,
            'hit_rate' => 0,
            'memory_usage' => 0
        ];
    }
    
    protected function clearCacheByPattern($pattern)
    {
        // Implementation to clear cache by pattern
        $keys = Cache::getRedis()->keys($pattern);
        if (!empty($keys)) {
            Cache::getRedis()->del($keys);
        }
    }
}
