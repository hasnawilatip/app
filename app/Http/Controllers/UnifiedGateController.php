<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use App\Models\GateAttendanceSession;
use App\Models\GateAttendanceRecord;
use App\Models\PersonalQrCode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Crypt;
use Carbon\Carbon;

/**
 * Unified Gate Controller for Shared Gate Scanner
 * 
 * Handles attendance for multiple lembaga using single gate device
 * Perfect for schools with shared entrance gate
 */
class UnifiedGateController extends Controller
{
    /**
     * Display unified scanner interface
     */
    public function scannerInterface()
    {
        // Get all active lembaga
        $lembagas = Lembaga::where('status', 'aktif')
            ->orderBy('nama')
            ->get();
            
        // Get today's active sessions for all lembaga
        $activeSessions = GateAttendanceSession::whereIn('lembaga_id', $lembagas->pluck('id'))
            ->where('session_date', Carbon::today())
            ->where('status', 'aktif')
            ->with('lembaga')
            ->get()
            ->groupBy('lembaga_id');
            
        // Get today's stats for all lembaga
        $stats = $this->getTodayStats($lembagas);
            
        return view('gate.unified-scanner', compact('lembagas', 'activeSessions', 'stats'));
    }
    
    /**
     * Unified scanning endpoint for shared gate
     */
    public function unifiedScan(Request $request)
    {
        DB::beginTransaction();
        
        try {
            // Validate request
            $request->validate([
                'qr_code' => 'required|string'
            ]);
            
            // Try to parse QR Code data (support both JSON and encrypted formats)
            $qrData = null;
            $rawQrData = $request->qr_code;
            
            // First, try JSON format (new permanent QR codes)
            try {
                $qrData = json_decode($rawQrData, true);
                if ($qrData && isset($qrData['id']) && isset($qrData['type']) && isset($qrData['lembaga'])) {
                    // Valid JSON format - map to expected structure
                    $qrData = [
                        'user_id' => $qrData['id'],
                        'lembaga_id' => $qrData['lembaga'],
                        'type' => $qrData['type'],
                        'nama' => $qrData['nama'],
                        'number' => $qrData['number'],
                        'token' => $qrData['token'] ?? null,
                        'timestamp' => $qrData['timestamp'] ?? null
                    ];
                } else {
                    $qrData = null;
                }
            } catch (\Exception $e) {
                $qrData = null;
            }
            
            // If JSON parsing failed, try encrypted format (legacy QR codes)
            if (!$qrData) {
                try {
                    $decryptedData = Crypt::decrypt($rawQrData);
                    $qrData = json_decode($decryptedData, true);
                    if (!$qrData || !isset($qrData['user_id']) || !isset($qrData['lembaga_id'])) {
                        $qrData = null;
                    }
                } catch (\Exception $e) {
                    $qrData = null;
                }
            }
            
            // Final validation
            if (!$qrData || !isset($qrData['user_id']) || !isset($qrData['lembaga_id'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'QR Code tidak valid atau format tidak didukung',
                    'type' => 'error'
                ], 400);
            }
            
            // Extract data from QR
            $userId = $qrData['user_id'];
            $lembagaId = $qrData['lembaga_id'];
            
            // Validate QR expiration (only for encrypted format)
            if (isset($qrData['expires_at'])) {
                $expiresAt = Carbon::parse($qrData['expires_at']);
                if (Carbon::now()->gt($expiresAt)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'QR Code sudah kedaluwarsa',
                        'type' => 'warning'
                    ], 400);
                }
            }
            
            // Find user and lembaga
            $user = User::find($userId);
            $lembaga = Lembaga::find($lembagaId);
            
            if (!$user || !$lembaga) {
                return response()->json([
                    'success' => false,
                    'message' => 'User atau lembaga tidak ditemukan',
                    'type' => 'error'
                ], 404);
            }
            
            // Find current active session for the lembaga
            $session = $this->findActiveSession($lembagaId, $user);
            
            if (!$session) {
                return response()->json([
                    'success' => false,
                    'message' => "Tidak ada session aktif untuk {$lembaga->nama} saat ini",
                    'type' => 'warning',
                    'lembaga_info' => [
                        'nama' => $lembaga->nama,
                        'kode' => $lembaga->kode
                    ]
                ], 400);
            }
            
            // Check if already scanned in this session
            $existingRecord = GateAttendanceRecord::where('session_id', $session->id)
                ->where('user_id', $userId)
                ->first();
                
            if ($existingRecord) {
                return response()->json([
                    'success' => false,
                    'message' => "Sudah melakukan absensi {$session->session_type_name}",
                    'type' => 'info',
                    'lembaga_info' => [
                        'nama' => $lembaga->nama,
                        'session_type' => $session->session_type_name
                    ],
                    'existing_record' => [
                        'scan_time' => $existingRecord->scan_time->format('H:i:s'),
                        'status' => $existingRecord->status
                    ]
                ], 400);
            }
            
            // Determine scan status and type
            $scanTime = Carbon::now();
            $scanType = str_contains($session->session_type, 'masuk') ? 'masuk' : 'keluar';
            $status = $this->determineScanStatus($session, $scanTime);
            
            // Create attendance record
            $record = GateAttendanceRecord::create([
                'session_id' => $session->id,
                'user_id' => $userId,
                'user_type' => $user->hasRole('guru') ? 'guru' : 'siswa',
                'user_reference_id' => $this->getUserReferenceId($user),
                'scan_type' => $scanType,
                'scan_time' => $scanTime,
                'status' => $status,
                'lokasi_gate' => 'Gerbang Bersama Kompleks',
                'device_info' => $request->header('User-Agent'),
                'ip_address' => $request->ip(),
                'is_valid' => true,
                'keterangan' => "Scan via Unified Gate - {$lembaga->nama}"
            ]);
            
            DB::commit();
            
            // Prepare response data
            $responseData = [
                'user_name' => $user->name,
                'user_type' => $user->hasRole('guru') ? 'Guru' : 'Siswa',
                'lembaga_name' => $lembaga->nama,
                'lembaga_kode' => $lembaga->kode,
                'session_type' => $session->session_type_name,
                'scan_type' => ucfirst($scanType),
                'scan_time' => $scanTime->format('H:i:s'),
                'scan_date' => $scanTime->format('d/m/Y'),
                'status' => $status,
                'status_label' => $this->getStatusLabel($status),
                'status_color' => $this->getStatusColor($status)
            ];
            
            return response()->json([
                'success' => true,
                'message' => "Absensi berhasil dicatat - {$lembaga->nama}",
                'type' => 'success',
                'data' => $responseData
            ]);
            
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'QR Code tidak dapat dibaca atau rusak',
                'type' => 'error'
            ], 400);
            
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Unified gate scan error: ' . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem. Silakan coba lagi.',
                'type' => 'error',
                'debug' => app()->environment('local') ? $e->getMessage() : null
            ], 500);
        }
    }
    
    /**
     * Get real-time statistics for all lembaga
     */
    public function getUnifiedStats()
    {
        $today = Carbon::today();
        $stats = [];
        
        $lembagas = Lembaga::where('status', 'aktif')
            ->orderBy('nama')
            ->get();
        
        foreach ($lembagas as $lembaga) {
            $sessions = GateAttendanceSession::where('lembaga_id', $lembaga->id)
                ->where('session_date', $today)
                ->pluck('id');
                
            $totalAttendance = GateAttendanceRecord::whereIn('session_id', $sessions)->count();
            $onTimeCount = GateAttendanceRecord::whereIn('session_id', $sessions)
                ->where('status', 'tepat_waktu')
                ->count();
            $lateCount = GateAttendanceRecord::whereIn('session_id', $sessions)
                ->where('status', 'terlambat')  
                ->count();
            $normalCount = GateAttendanceRecord::whereIn('session_id', $sessions)
                ->where('status', 'normal')
                ->count();
                
            $stats[$lembaga->id] = [
                'id' => $lembaga->id,
                'nama' => $lembaga->nama,
                'kode' => $lembaga->kode,
                'total_attendance' => $totalAttendance,
                'on_time' => $onTimeCount,
                'late' => $lateCount,
                'normal' => $normalCount,
                'attendance_rate' => $totalAttendance > 0 ? round(($onTimeCount / $totalAttendance) * 100, 1) : 0,
                'updated_at' => now()->format('H:i:s')
            ];
        }
        
        return response()->json([
            'success' => true,
            'data' => $stats,
            'timestamp' => now()->format('Y-m-d H:i:s')
        ]);
    }
    
    /**
     * Get recent attendance activity from all lembaga
     */
    public function getRecentActivity($limit = 10)
    {
        $recentRecords = GateAttendanceRecord::with(['user', 'session.lembaga'])
            ->whereHas('session', function($q) {
                $q->where('session_date', Carbon::today());
            })
            ->orderBy('scan_time', 'desc')
            ->take($limit)
            ->get();
            
        $activity = $recentRecords->map(function($record) {
            return [
                'user_name' => $record->user->name,
                'user_type' => ucfirst($record->user_type),
                'lembaga_name' => $record->session->lembaga->nama,
                'scan_time' => $record->scan_time->format('H:i:s'),
                'status' => $this->getStatusLabel($record->status),
                'status_color' => $this->getStatusColor($record->status),
                'session_type' => $record->session->session_type_name
            ];
        });
        
        return response()->json([
            'success' => true,
            'data' => $activity
        ]);
    }
    
    /**
     * Find active session for user's lembaga
     */
    private function findActiveSession($lembagaId, $user)
    {
        $now = Carbon::now();
        $currentTime = $now->format('H:i:s');
        
        // Determine user type for session type filtering
        $userType = $user->hasRole('guru') ? 'guru' : 'siswa';
        
        return GateAttendanceSession::where('lembaga_id', $lembagaId)
            ->where('session_date', Carbon::today())
            ->where('status', 'aktif')
            ->where('jam_mulai', '<=', $currentTime)
            ->where('jam_selesai', '>=', $currentTime)
            ->where('session_type', 'like', "%{$userType}%")
            ->orderBy('jam_mulai')
            ->first();
    }
    
    /**
     * Determine scan status based on session timing
     */
    private function determineScanStatus($session, $scanTime)
    {
        // For pulang sessions, status is always normal
        if (str_contains($session->session_type, 'pulang')) {
            return 'normal';
        }
        
        // For masuk sessions, check against batas_terlambat
        if ($session->batas_terlambat) {
            $batasTerlambat = Carbon::parse($session->batas_terlambat);
            return $scanTime->lte($batasTerlambat) ? 'tepat_waktu' : 'terlambat';
        }
        
        return 'normal';
    }
    
    /**
     * Get user reference ID for guru/siswa
     */
    private function getUserReferenceId($user)
    {
        if ($user->hasRole('guru') && $user->guru) {
            return $user->guru->id;
        } elseif ($user->hasRole('siswa') && $user->siswa) {
            return $user->siswa->id;
        }
        
        return null;
    }
    
    /**
     * Get status label for display
     */
    private function getStatusLabel($status)
    {
        return [
            'tepat_waktu' => 'Tepat Waktu',
            'terlambat' => 'Terlambat',
            'normal' => 'Normal',
            'pulang_awal' => 'Pulang Awal'
        ][$status] ?? ucfirst($status);
    }
    
    /**
     * Get status color for UI
     */
    private function getStatusColor($status)
    {
        return [
            'tepat_waktu' => 'success',
            'terlambat' => 'danger',
            'normal' => 'primary',
            'pulang_awal' => 'warning'
        ][$status] ?? 'secondary';
    }
    
    /**
     * Get today's statistics for lembaga
     */
    private function getTodayStats($lembagas)
    {
        $today = Carbon::today();
        $stats = [];
        
        foreach ($lembagas as $lembaga) {
            $sessions = GateAttendanceSession::where('lembaga_id', $lembaga->id)
                ->where('session_date', $today)
                ->pluck('id');
                
            $stats[$lembaga->id] = [
                'total' => GateAttendanceRecord::whereIn('session_id', $sessions)->count(),
                'on_time' => GateAttendanceRecord::whereIn('session_id', $sessions)->where('status', 'tepat_waktu')->count(),
                'late' => GateAttendanceRecord::whereIn('session_id', $sessions)->where('status', 'terlambat')->count()
            ];
        }
        
        return $stats;
    }
}
