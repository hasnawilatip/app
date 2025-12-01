<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use App\Models\QrAttendanceSession;
use App\Models\QrAttendanceRecord;
use App\Models\QrAttendanceSettings;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Staf;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Carbon\Carbon;

/**
 * QR Attendance Controller
 * 
 * Handles QR code-based attendance system for all user types
 */
class QrAttendanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display attendance dashboard
     */
    public function index(Request $request, Lembaga $lembaga)
    {
        // Get today's active sessions
        $activeSessions = QrAttendanceSession::where('lembaga_id', $lembaga->id)
                                          ->whereDate('tanggal', today())
                                          ->where('status', 'aktif')
                                          ->with(['attendanceRecords', 'kelas'])
                                          ->orderBy('jam_mulai')
                                          ->get();

        // Get recent attendance records
        $recentAttendance = QrAttendanceRecord::whereHas('session', function($query) use ($lembaga) {
                                                $query->where('lembaga_id', $lembaga->id);
                                            })
                                            ->with(['user', 'session', 'siswa', 'staf'])
                                            ->orderBy('waktu_scan', 'desc')
                                            ->limit(10)
                                            ->get();

        // Calculate statistics
        $todayActiveSessions = $activeSessions->count();
        $todayAttendance = QrAttendanceRecord::whereHas('session', function($query) use ($lembaga) {
                                               $query->where('lembaga_id', $lembaga->id)
                                                     ->whereDate('tanggal', today());
                                           })->count();
        
        $todayLateAttendance = QrAttendanceRecord::whereHas('session', function($query) use ($lembaga) {
                                                   $query->where('lembaga_id', $lembaga->id)
                                                         ->whereDate('tanggal', today());
                                               })
                                               ->where('status', 'terlambat')
                                               ->count();
        
        // Calculate attendance percentage (example calculation)
        $totalExpected = 100; // This should be calculated based on active users
        $attendancePercentage = $totalExpected > 0 ? ($todayAttendance / $totalExpected) * 100 : 0;

        return view('lembaga.qr-attendance.index', compact(
            'lembaga',
            'activeSessions',
            'recentAttendance',
            'todayActiveSessions',
            'todayAttendance',
            'todayLateAttendance',
            'attendancePercentage'
        ));
    }

    /**
     * Show session management page
     */
    public function sessions(Request $request, Lembaga $lembaga)
    {
        $query = QrAttendanceSession::byLembaga($lembaga->id)
                                   ->with(['kelas', 'creator', 'attendanceRecords'])
                                   ->orderBy('tanggal', 'desc')
                                   ->orderBy('jam_mulai', 'desc');

        // Apply filters
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('user_type')) {
            $query->where('user_type', $request->user_type);
        }

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        $sessions = $query->paginate(15);

        // Get filter options
        $kelasList = Kelas::byLembaga($lembaga->id)->orderBy('nama')->get();

        return view('lembaga.attendance.qr.sessions', compact(
            'lembaga',
            'sessions',
            'kelasList'
        ));
    }

    /**
     * Show create session form
     */
    public function createSession(Request $request, Lembaga $lembaga)
    {
        $kelas = Kelas::byLembaga($lembaga->id)->orderBy('nama')->get();
        $type = $request->get('type', '');
        
        return view('lembaga.qr-attendance.create', compact('lembaga', 'kelas', 'type'));
    }

    /**
     * Store new attendance session
     */
    public function storeSession(Request $request, Lembaga $lembaga)
    {
        $request->validate([
            'session_name' => 'required|string|max:255',
            'session_type' => 'required|in:general,class,meeting',
            'user_type' => 'required|in:siswa,guru,staf,all',
            'kelas_id' => 'nullable|exists:kelas,id',
            'tanggal' => 'required|date|after_or_equal:today',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'lokasi' => 'nullable|string',
            'radius_meter' => 'nullable|integer|min:10|max:1000',
            'deskripsi' => 'nullable|string'
        ]);

        try {
            DB::beginTransaction();

            $session = QrAttendanceSession::create([
                'lembaga_id' => $lembaga->id,
                'session_name' => $request->session_name,
                'session_type' => $request->session_type,
                'user_type' => $request->user_type,
                'kelas_id' => $request->session_type === 'class' ? $request->kelas_id : null,
                'tanggal' => $request->tanggal,
                'jam_mulai' => $request->jam_mulai,
                'jam_selesai' => $request->jam_selesai,
                'lokasi' => $request->lokasi,
                'radius_meter' => $request->radius_meter ?? QrAttendanceSettings::getValue($lembaga->id, 'default_radius_meter', 50),
                'deskripsi' => $request->deskripsi,
                'status' => 'aktif',
                'created_by' => Auth::id()
            ]);

            DB::commit();

            Log::info('QR Attendance session created', [
                'session_id' => $session->id,
                'lembaga_id' => $lembaga->id,
                'created_by' => Auth::id()
            ]);

            return redirect()->route('lembaga.attendance.qr.show-session', [
                'lembaga' => $lembaga->id,
                'session' => $session->id
            ])->with('success', 'Sesi absensi berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Failed to create QR attendance session', [
                'error' => $e->getMessage(),
                'lembaga_id' => $lembaga->id
            ]);

            return back()->withErrors(['error' => 'Gagal membuat sesi absensi: ' . $e->getMessage()])
                        ->withInput();
        }
    }

    /**
     * Show specific session with QR code
     */
    public function showSession(Request $request, Lembaga $lembaga, QrAttendanceSession $session)
    {
        // Ensure session belongs to this lembaga
        if ($session->lembaga_id !== $lembaga->id) {
            abort(404);
        }

        // Load relationships
        $session->load(['kelas', 'creator', 'attendanceRecords.user']);

        // Generate QR code data
        $qrData = $session->generateQrCodeData();
        $encryptedData = encrypt($qrData);
        
        // Generate QR code - suppress IDE warning as method exists at runtime
        $qrCodeSvg = QrCode::size(200)->generate($encryptedData);

        // Get attendance statistics
        $stats = $session->getAttendanceStats();

        // Get attendance records with user details
        $records = $session->attendanceRecords()
                          ->with(['user'])
                          ->orderBy('scan_time')
                          ->get();

        return view('lembaga.attendance.qr.show-session', compact(
            'lembaga',
            'session',
            'qrCodeSvg',
            'stats',
            'records'
        ));
    }

    /**
     * QR code scanner page
     */
    public function scanner(Request $request, Lembaga $lembaga)
    {
        $user = Auth::user();
        
        // Get user type and reference
        $userType = $this->getUserType($user);
        $userReference = $this->getUserReference($user, $userType);

        if (!$userReference) {
            return redirect()->back()->withErrors(['error' => 'Profil pengguna tidak ditemukan untuk absensi.']);
        }

        // Get available sessions for this user
        $availableSessions = QrAttendanceSession::byLembaga($lembaga->id)
                                               ->byUserType($userType)
                                               ->ongoing()
                                               ->get();

        return view('lembaga.attendance.qr.scanner', compact(
            'lembaga',
            'user',
            'userType',
            'userReference',
            'availableSessions'
        ));
    }

    /**
     * Process QR code scan
     */
    public function processScan(Request $request, Lembaga $lembaga)
    {
        $request->validate([
            'qr_data' => 'required|string',
            'location' => 'nullable|array',
            'location.latitude' => 'nullable|numeric',
            'location.longitude' => 'nullable|numeric'
        ]);

        try {
            // Decrypt and validate QR data
            $qrData = decrypt($request->qr_data);
            
            if (!is_array($qrData) || !isset($qrData['session_id'], $qrData['qr_code'], $qrData['secret'])) {
                return response()->json(['success' => false, 'message' => 'QR Code tidak valid']);
            }

            // Find session
            $session = QrAttendanceSession::find($qrData['session_id']);
            
            if (!$session || $session->lembaga_id !== $lembaga->id) {
                return response()->json(['success' => false, 'message' => 'Sesi tidak ditemukan']);
            }

            // Validate session
            if (!$session->isActive()) {
                return response()->json(['success' => false, 'message' => 'Sesi absensi sudah tidak aktif']);
            }

            // Validate QR code and secret
            if ($session->qr_code !== $qrData['qr_code'] || $session->qr_secret !== $qrData['secret']) {
                return response()->json(['success' => false, 'message' => 'QR Code tidak valid untuk sesi ini']);
            }

            $user = Auth::user();
            $userType = $this->getUserType($user);
            $userReference = $this->getUserReference($user, $userType);

            if (!$userReference) {
                return response()->json(['success' => false, 'message' => 'Profil pengguna tidak ditemukan']);
            }

            // Check if user can attend this session
            if (!$session->canUserAttend($user)) {
                return response()->json(['success' => false, 'message' => 'Anda tidak dapat menggunakan sesi absensi ini']);
            }

            // Check if already recorded
            $existingRecord = QrAttendanceRecord::where('session_id', $session->id)
                                              ->where('user_id', $user->id)
                                              ->first();

            if ($existingRecord) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Anda sudah melakukan absensi untuk sesi ini',
                    'existing_record' => [
                        'status' => $existingRecord->status_label,
                        'scan_time' => $existingRecord->formatted_scan_time
                    ]
                ]);
            }

            DB::beginTransaction();

            // Validate location if required
            $locationData = $this->validateLocation($session, $request->location);

            // Record attendance
            $record = QrAttendanceRecord::recordAttendance(
                $session->id,
                $user->id,
                $userType,
                $userReference->id,
                $locationData
            );

            DB::commit();

            Log::info('QR Attendance recorded', [
                'session_id' => $session->id,
                'user_id' => $user->id,
                'user_type' => $userType,
                'status' => $record->status
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Absensi berhasil dicatat!',
                'record' => [
                    'status' => $record->status_label,
                    'scan_time' => $record->formatted_scan_time,
                    'session_name' => $session->session_name
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            
            Log::error('Failed to process QR attendance scan', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id(),
                'lembaga_id' => $lembaga->id
            ]);

            return response()->json(['success' => false, 'message' => 'Gagal memproses absensi: ' . $e->getMessage()]);
        }
    }

    /**
     * Show attendance reports
     */
    public function reports(Request $request, Lembaga $lembaga)
    {
        // Get filter parameters
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $userType = $request->get('user_type', 'all');
        $kelasId = $request->get('kelas_id');

        // Build query for sessions
        $sessionsQuery = QrAttendanceSession::byLembaga($lembaga->id)
                                           ->whereBetween('tanggal', [$startDate, $endDate])
                                           ->with(['attendanceRecords']);

        if ($userType !== 'all') {
            $sessionsQuery->byUserType($userType);
        }

        if ($kelasId) {
            $sessionsQuery->where('kelas_id', $kelasId);
        }

        $sessions = $sessionsQuery->get();

        // Calculate summary statistics
        $totalSessions = $sessions->count();
        $totalRecords = $sessions->sum(function ($session) {
            return $session->attendanceRecords->count();
        });

        $statusCounts = [
            'hadir' => 0,
            'terlambat' => 0,
            'izin' => 0,
            'sakit' => 0,
            'alpha' => 0
        ];

        foreach ($sessions as $session) {
            foreach ($session->attendanceRecords as $record) {
                if (isset($statusCounts[$record->status])) {
                    $statusCounts[$record->status]++;
                }
            }
        }

        $attendanceRate = $totalRecords > 0 ? round(($statusCounts['hadir'] + $statusCounts['terlambat']) / $totalRecords * 100, 2) : 0;

        // Get filter options
        $kelasList = Kelas::byLembaga($lembaga->id)->orderBy('nama')->get();

        return view('lembaga.attendance.qr.reports', compact(
            'lembaga',
            'sessions',
            'totalSessions',
            'totalRecords',
            'statusCounts',
            'attendanceRate',
            'kelasList',
            'startDate',
            'endDate',
            'userType',
            'kelasId'
        ));
    }

    /**
     * Settings page
     */
    public function settings(Request $request, Lembaga $lembaga)
    {
        $settings = QrAttendanceSettings::byLembaga($lembaga->id)->get()->keyBy('key');
        
        // Initialize default settings if none exist
        if ($settings->isEmpty()) {
            QrAttendanceSettings::initializeDefaultSettings($lembaga->id);
            $settings = QrAttendanceSettings::byLembaga($lembaga->id)->get()->keyBy('key');
        }

        return view('lembaga.attendance.qr.settings', compact('lembaga', 'settings'));
    }

    /**
     * Update settings
     */
    public function updateSettings(Request $request, Lembaga $lembaga)
    {
        $request->validate([
            'auto_close_sessions' => 'boolean',
            'default_radius_meter' => 'integer|min:10|max:1000',
            'late_tolerance_minutes' => 'integer|min:0|max:60',
            'enable_location_validation' => 'boolean',
            'enable_notifications' => 'boolean'
        ]);

        try {
            foreach ($request->except(['_token', '_method']) as $key => $value) {
                QrAttendanceSettings::setValue($lembaga->id, $key, $value);
            }

            return redirect()->route('lembaga.attendance.qr.settings', $lembaga->id)
                           ->with('success', 'Pengaturan berhasil disimpan!');
                           
        } catch (\Exception $e) {
            Log::error('Failed to update attendance settings', [
                'error' => $e->getMessage(),
                'lembaga_id' => $lembaga->id
            ]);

            return back()->withErrors(['error' => 'Gagal menyimpan pengaturan: ' . $e->getMessage()]);
        }
    }

    // Helper methods
    private function getUserType($user)
    {
        $roles = $user->getRoles();
        
        if (in_array('siswa', $roles)) return 'siswa';
        if (in_array('guru', $roles)) return 'guru';
        if (in_array('staf', $roles)) return 'staf';
        
        return 'guru'; // Default fallback
    }

    private function getUserReference($user, $userType)
    {
        return match($userType) {
            'siswa' => Siswa::where('user_id', $user->id)->first(),
            'guru' => $user, // For guru, just return the user since guru data is in users table
            'staf' => Staf::where('user_id', $user->id)->first(),
            default => null
        };
    }

    private function validateLocation($session, $location)
    {
        $locationData = [
            'coordinates' => null,
            'distance' => null,
            'device' => request()->header('User-Agent')
        ];

        if (!QrAttendanceSettings::getValue($session->lembaga_id, 'enable_location_validation', true)) {
            return $locationData;
        }

        if (!$location || !isset($location['latitude'], $location['longitude'])) {
            return $locationData;
        }

        $locationData['coordinates'] = $location['latitude'] . ',' . $location['longitude'];

        // If session has location requirement, validate distance
        if ($session->lokasi && $session->radius_meter > 0) {
            $sessionCoords = explode(',', $session->lokasi);
            if (count($sessionCoords) === 2) {
                $distance = $this->calculateDistance(
                    (float) $sessionCoords[0], (float) $sessionCoords[1],
                    (float) $location['latitude'], (float) $location['longitude']
                );
                
                $locationData['distance'] = $distance;
                
                if ($distance > $session->radius_meter) {
                    throw new \Exception("Anda berada terlalu jauh dari lokasi absensi (jarak: {$distance}m, maksimal: {$session->radius_meter}m)");
                }
            }
        }

        return $locationData;
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // meters

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));

        return round($earthRadius * $c);
    }

    private function getTodayStatistics($lembagaId)
    {
        // Add statistics calculation here
        return [
            'total_sessions' => 0,
            'total_attendance' => 0,
            'attendance_percentage' => 0,
        ];
    }
    
    /**
     * Get user reference ID
     */
    private function getUserReferenceId($user)
    {
        if ($user->siswa) return $user->siswa->id;
        
        // Check if user has guru role
        if ($user->userRoles()->where('role_name', 'guru')->where('is_active', true)->exists()) {
            return $user->id; // For guru, use user ID since guru data is in users table
        }
        
        if ($user->staf) return $user->staf->id;
        return null;
    }
}
