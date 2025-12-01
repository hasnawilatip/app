<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Services\AnalyticsService;
use App\Services\CacheService;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function testAnalytics()
    {
        try {
            $output = [];
            
            // Test 1: Basic Kelas count
            $output[] = "Total kelas: " . Kelas::count();
            
            // Test 2: Test withCount siswa
            try {
                $kelas = Kelas::withCount('siswa')->first();
                if ($kelas) {
                    $output[] = "First kelas: " . $kelas->nama . " (siswa count: " . $kelas->siswa_count . ")";
                } else {
                    $output[] = "No kelas found";
                }
            } catch (\Exception $e) {
                $output[] = "Error with withCount: " . $e->getMessage();
            }
            
            // Test 3: Test analytics service
            try {
                $cacheService = new CacheService();
                $analyticsService = new AnalyticsService($cacheService);
                $output[] = "AnalyticsService created successfully";
                
                // Test specific method that was causing error
                $analytics = $analyticsService->getDashboardAnalytics();
                $output[] = "getDashboardAnalytics successful, keys: " . implode(', ', array_keys($analytics));
                
            } catch (\Exception $e) {
                $output[] = "Error in AnalyticsService: " . $e->getMessage();
                $output[] = "File: " . $e->getFile() . " Line: " . $e->getLine();
            }
            
            return response('<pre>' . implode("\n", $output) . '</pre>');
            
        } catch (\Exception $e) {
            return response('<pre>General Error: ' . $e->getMessage() . "\nFile: " . $e->getFile() . " Line: " . $e->getLine() . '</pre>');
        }
    }
}
