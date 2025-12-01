<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\AbsensiSession;
use App\Models\AbsensiRecord;
use App\Models\Kelas;
use App\Models\User;
use App\Models\Lembaga;
use App\Traits\HasTableFilters;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AbsensiSessionController extends Controller
{
    use HasTableFilters;

    public function index(Request $request, Lembaga $lembaga)
    {
        $user = Auth::user();
        $lembagaId = $lembaga->id;

        $query = AbsensiSession::with(['kelas', 'guru'])
                              ->where('lembaga_id', $lembagaId);

        // Apply filters
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }
        
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }
        
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('guru_id')) {
            $query->where('guru_id', $request->guru_id);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('mata_pelajaran', 'LIKE', "%{$search}%")
                  ->orWhere('catatan', 'LIKE', "%{$search}%");
            });
        }

        // Apply sorting
        $sortBy = $request->get('sort', 'tanggal');
        $sortDirection = $request->get('direction', 'desc');
        $query->orderBy($sortBy, $sortDirection);

        $sessions = $query->paginate(15)->appends($request->query());

        // Data untuk filter dropdown
        $kelasList = Kelas::where('lembaga_id', $lembagaId)
                          ->orderBy('nama')
                          ->get();
        
        $guruList = User::where('lembaga_id', $lembagaId)
                       ->orderBy('name')
                       ->get();

        $statusList = [
            'aktif' => 'Aktif',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan'
        ];

        return view('lembaga.absensi.sessions.index', compact(
            'sessions', 'kelasList', 'guruList', 'statusList', 'lembaga'
        ));
    }

    public function create(Lembaga $lembaga)
    {
        $user = Auth::user();
        $lembagaId = $lembaga->id;

        $kelasList = Kelas::where('lembaga_id', $lembagaId)
                          ->where('status', true)
                          ->orderBy('nama')
                          ->get();
        
        $guruList = User::whereHas('userRoles', function($q) use ($lembagaId) {
                        $q->where('role_name', 'guru')
                          ->where('lembaga_id', $lembagaId)
                          ->where('is_active', true);
                    })
                    ->where('status', 1)
                    ->orderBy('name')
                    ->get();

        $mataPelajaranList = DB::table('mata_pelajarans')
                               ->where('lembaga_id', $lembagaId)
                               ->where('status', true)
                               ->orderBy('nama')
                               ->get(['id', 'nama', 'kode']);

        return view('lembaga.absensi.sessions.create', compact('kelasList', 'guruList', 'mataPelajaranList', 'lembaga'));
    }

    public function store(Request $request, Lembaga $lembaga)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'guru_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
            'catatan' => 'nullable|string|max:500'
        ]);

        $user = Auth::user();
        $lembagaId = $lembaga->id;
        
        // Cek apakah sudah ada session aktif untuk kelas ini di tanggal yang sama
        $existingSession = AbsensiSession::where('kelas_id', $request->kelas_id)
                                        ->where('tanggal', $request->tanggal)
                                        ->where('status', 'aktif')
                                        ->whereTime('jam_mulai', '<=', $request->jam_selesai)
                                        ->whereTime('jam_selesai', '>=', $request->jam_mulai)
                                        ->exists();

        if ($existingSession) {
            return back()->withErrors(['jam_mulai' => 'Sudah ada session aktif untuk kelas ini pada jam yang bertabrakan.']);
        }

        // Get mata pelajaran name from ID
        $mataPelajaran = DB::table('mata_pelajarans')
                          ->where('id', $request->mata_pelajaran_id)
                          ->first();

        $session = AbsensiSession::create([
            'lembaga_id' => $lembagaId,
            'kelas_id' => $request->kelas_id,
            'guru_id' => $request->guru_id,
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'mata_pelajaran' => $mataPelajaran->nama ?? 'Unknown',
            'status' => 'aktif',
            'catatan' => $request->catatan
        ]);

        // Check if user wants to generate QR code immediately
        if ($request->action === 'save_and_generate_qr') {
            return redirect()->route('lembaga.absensi.sessions.show', [$lembaga, $session])
                            ->with('success', 'Session absensi berhasil dibuat.')
                            ->with('generate_qr', true);
        }

        return redirect()->route('lembaga.absensi.sessions.index', $lembaga)
                        ->with('success', 'Session absensi berhasil dibuat.');
    }

    public function show(Lembaga $lembaga, AbsensiSession $session)
    {
        $this->authorize('view', $session);
        
        $session->load(['kelas.siswa', 'guru', 'records.siswa']);
        
        // Statistik session
        $statistik = $session->getStatistik();
        
        // Daftar siswa dan status absensi mereka
        $siswaList = $session->kelas->siswa->map(function($siswa) use ($session) {
            $record = $session->records->where('siswa_id', $siswa->id)->first();
            
            return [
                'siswa' => $siswa,
                'record' => $record,
                'status' => $record ? $record->status : 'belum_absen'
            ];
        });

        return view('lembaga.absensi.sessions.show', compact('session', 'statistik', 'siswaList', 'lembaga'));
    }

    public function edit(Lembaga $lembaga, AbsensiSession $session)
    {
        $this->authorize('update', $session);
        
        $user = Auth::user();
        $lembagaId = $lembaga->id;

        $kelasList = Kelas::where('lembaga_id', $lembagaId)
                          ->where('status', true)
                          ->orderBy('nama')
                          ->get();
        
        $guruList = User::whereHas('userRoles', function($query) use ($lembagaId) {
                           $query->where('role_name', 'guru')
                                 ->where('lembaga_id', $lembagaId)
                                 ->where('is_active', true);
                       })
                       ->where('status', 1)
                       ->orderBy('name')
                       ->get();

        $mataPelajaranList = DB::table('mata_pelajarans')
                               ->where('lembaga_id', $lembagaId)
                               ->where('status', true)
                               ->orderBy('nama')
                               ->get(['id', 'nama', 'kode']);

        return view('lembaga.absensi.sessions.edit', compact('session', 'kelasList', 'guruList', 'mataPelajaranList', 'lembaga'));
    }

    public function update(Request $request, Lembaga $lembaga, AbsensiSession $session)
    {
        $this->authorize('update', $session);
        
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'guru_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
            'catatan' => 'nullable|string|max:500'
        ]);

        // Cek konflik waktu jika ada perubahan
        if ($request->kelas_id != $session->kelas_id || 
            $request->tanggal != $session->tanggal->format('Y-m-d') ||
            $request->jam_mulai != $session->jam_mulai ||
            $request->jam_selesai != $session->jam_selesai) {
            
            $existingSession = AbsensiSession::where('id', '!=', $session->id)
                                            ->where('kelas_id', $request->kelas_id)
                                            ->where('tanggal', $request->tanggal)
                                            ->where('status', 'aktif')
                                            ->whereTime('jam_mulai', '<=', $request->jam_selesai)
                                            ->whereTime('jam_selesai', '>=', $request->jam_mulai)
                                            ->exists();

            if ($existingSession) {
                return back()->withErrors(['jam_mulai' => 'Sudah ada session aktif untuk kelas ini pada jam yang bertabrakan.']);
            }
        }

        // Get mata pelajaran name from ID
        $mataPelajaran = DB::table('mata_pelajarans')
                          ->where('id', $request->mata_pelajaran_id)
                          ->first();

        $session->update([
            'kelas_id' => $request->kelas_id,
            'guru_id' => $request->guru_id,
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'mata_pelajaran' => $mataPelajaran->nama ?? 'Unknown',
            'catatan' => $request->catatan
        ]);

        return redirect()->route('lembaga.absensi.sessions.show', [$lembaga, $session])
                        ->with('success', 'Session absensi berhasil diperbarui.');
    }

    public function destroy(Lembaga $lembaga, AbsensiSession $session)
    {
        try {
            // Temporary disable authorization for debugging
            // $this->authorize('delete', $session);
            
            \Log::info('Starting deletion of AbsensiSession ID: ' . $session->id);
            
            // Check if session belongs to the lembaga
            if ($session->lembaga_id !== $lembaga->id) {
                \Log::warning('Session does not belong to this lembaga');
                if (request()->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Session tidak ditemukan.'
                    ], 404);
                }
                return redirect()->back()->with('error', 'Session tidak ditemukan.');
            }

            // Get related records count for logging
            $recordsCount = $session->records()->count();
            \Log::info('Found ' . $recordsCount . ' related absensi records');

            // Hapus semua records terkait terlebih dahulu
            if ($recordsCount > 0) {
                $deleted = $session->records()->delete();
                \Log::info('Deleted ' . $deleted . ' absensi records');
            }
            
            // Hapus session
            $sessionId = $session->id;
            $session->delete();
            \Log::info('Successfully deleted AbsensiSession ID: ' . $sessionId);

            // Return JSON response untuk AJAX request
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Session absensi berhasil dihapus.'
                ]);
            }

            // Return redirect untuk form submission biasa
            return redirect()->route('lembaga.absensi.sessions.index', $lembaga)
                            ->with('success', 'Session absensi berhasil dihapus.');
                            
        } catch (\Exception $e) {
            \Log::error('Error deleting absensi session: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus session: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Gagal menghapus session absensi: ' . $e->getMessage());
        }
    }

    public function generateQrCode(Lembaga $lembaga, AbsensiSession $session)
    {
        try {
            // Temporary disable authorization for debugging
            // $this->authorize('view', $session);
            
            \Log::info('Generating QR Code for session ID: ' . $session->id);
            
            // Check if session is active and can be scanned
            if ($session->status !== 'aktif') {
                \Log::warning('Session is not active: ' . $session->status);
                return response()->json([
                    'success' => false,
                    'error' => 'Session tidak aktif atau sudah selesai'
                ], 400);
            }

            // Generate QR data
            $qrData = $session->generateQrCode();
            \Log::info('QR Data generated: ' . $qrData);
            
            // Generate QR Code using BaconQrCode directly
            $qrCode = null;
            
            try {
                // Use BaconQrCode directly (this is what SimpleSoftwareIO uses underneath)
                $renderer = new \BaconQrCode\Renderer\ImageRenderer(
                    new \BaconQrCode\Renderer\RendererStyle\RendererStyle(300),
                    new \BaconQrCode\Renderer\Image\SvgImageBackEnd()
                );
                $writer = new \BaconQrCode\Writer($renderer);
                $qrCode = $writer->writeString($qrData);
                \Log::info('QR Code generated successfully with BaconQrCode');
            } catch (\Exception $e) {
                \Log::error('QR Code generation failed: ' . $e->getMessage());
                $qrCode = null;
            }
            
            // If all methods fail, use enhanced SVG placeholder
            if (!$qrCode) {
                \Log::info('Using enhanced SVG placeholder');
                $qrCode = '<svg width="300" height="300" viewBox="0 0 300 300" xmlns="http://www.w3.org/2000/svg">
                    <!-- Background -->
                    <rect width="300" height="300" fill="#ffffff" stroke="#e0e0e0" stroke-width="2"/>
                    
                    <!-- Placeholder QR pattern -->
                    <g fill="#000000">
                        <!-- Corner markers -->
                        <rect x="20" y="20" width="60" height="60" fill="none" stroke="#000000" stroke-width="3"/>
                        <rect x="30" y="30" width="40" height="40"/>
                        
                        <rect x="220" y="20" width="60" height="60" fill="none" stroke="#000000" stroke-width="3"/>
                        <rect x="230" y="30" width="40" height="40"/>
                        
                        <rect x="20" y="220" width="60" height="60" fill="none" stroke="#000000" stroke-width="3"/>
                        <rect x="30" y="230" width="40" height="40"/>
                        
                        <!-- Random pattern -->
                        <rect x="100" y="100" width="10" height="10"/>
                        <rect x="120" y="100" width="10" height="10"/>
                        <rect x="140" y="120" width="10" height="10"/>
                        <rect x="160" y="100" width="10" height="10"/>
                        <rect x="180" y="120" width="10" height="10"/>
                    </g>
                    
                    <!-- Session info -->
                    <text x="150" y="170" text-anchor="middle" font-family="Arial, sans-serif" font-size="12" font-weight="bold" fill="#333">QR Code Session</text>
                    <text x="150" y="190" text-anchor="middle" font-family="Arial, sans-serif" font-size="10" fill="#666">' . $session->qr_code . '</text>
                    <text x="150" y="280" text-anchor="middle" font-family="Arial, sans-serif" font-size="8" fill="#999">Scan untuk absensi</text>
                </svg>';
            }

            return response()->json([
                'success' => true,
                'qr_code' => $qrCode,
                'qr_data' => $qrData,
                'has_real_qr' => $qrCode && strpos($qrCode, 'svg') !== false && strpos($qrCode, 'QR Code Session') === false,
                'qr_length' => $qrCode ? strlen($qrCode) : 0,
                'session_info' => [
                    'id' => $session->id,
                    'kelas' => $session->kelas->nama ?? 'Unknown',
                    'mata_pelajaran' => $session->mata_pelajaran,
                    'tanggal' => $session->tanggal->format('d/m/Y'),
                    'jam' => $session->jam_mulai . ' - ' . $session->jam_selesai,
                    'qr_code_text' => $session->qr_code
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error generating QR Code: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'error' => 'Gagal generate QR Code: ' . $e->getMessage()
            ], 500);
        }
    }

    public function closeSession(Lembaga $lembaga, AbsensiSession $session)
    {
        $this->authorize('update', $session);
        
        DB::transaction(function() use ($session) {
            // Update status session
            $session->update(['status' => 'selesai']);
            
            // Buat record alpha untuk siswa yang belum absen
            $siswaIds = $session->kelas->siswa->pluck('id');
            $sudahAbsenIds = $session->records->pluck('siswa_id');
            $belumAbsenIds = $siswaIds->diff($sudahAbsenIds);
            
            foreach ($belumAbsenIds as $siswaId) {
                AbsensiRecord::create([
                    'absensi_session_id' => $session->id,
                    'siswa_id' => $siswaId,
                    'status' => 'alpha',
                    'keterangan' => 'Otomatis oleh sistem karena tidak hadir'
                ]);
                
                // Kirim notifikasi tidak hadir
                $siswa = \App\Models\Siswa::find($siswaId);
                \App\Models\AbsensiNotification::createTidakHadirNotification($session, $siswa);
            }
        });

        return redirect()->route('lembaga.absensi.sessions.show', [$lembaga, $session])
                        ->with('success', 'Session berhasil ditutup dan status alpha otomatis dibuat untuk siswa yang tidak hadir.');
    }

    public function dashboard(Request $request, Lembaga $lembaga)
    {
        $user = Auth::user();
        $lembagaId = $lembaga->id;

        // Session hari ini
        $sessionsHariIni = AbsensiSession::where('lembaga_id', $lembagaId)
                                        ->whereDate('tanggal', today())
                                        ->with(['kelas', 'guru'])
                                        ->orderBy('jam_mulai')
                                        ->get();

        // Statistik hari ini
        $statistikHariIni = [
            'total_sessions' => $sessionsHariIni->count(),
            'sessions_aktif' => $sessionsHariIni->where('status', 'aktif')->count(),
            'sessions_selesai' => $sessionsHariIni->where('status', 'selesai')->count(),
        ];

        // Records hari ini
        $recordsHariIni = AbsensiRecord::whereHas('session', function($q) use ($lembagaId) {
                                       $q->where('lembaga_id', $lembagaId)
                                         ->whereDate('tanggal', today());
                                   })->get();

        $statistikKehadiran = [
            'total_records' => $recordsHariIni->count(),
            'hadir' => $recordsHariIni->where('status', 'hadir')->count(),
            'terlambat' => $recordsHariIni->where('status', 'terlambat')->count(),
            'sakit' => $recordsHariIni->where('status', 'sakit')->count(),
            'izin' => $recordsHariIni->where('status', 'izin')->count(),
            'alpha' => $recordsHariIni->where('status', 'alpha')->count(),
        ];

        // Session aktif yang bisa di-scan
        $sessionsAktif = $sessionsHariIni->filter(function($session) {
            return $session->canScan();
        });

        return view('lembaga.absensi.dashboard', compact(
            'sessionsHariIni', 'statistikHariIni', 'statistikKehadiran', 'sessionsAktif', 'lembaga'
        ));
    }

    public function export(Request $request, Lembaga $lembaga)
    {
        $query = AbsensiSession::with(['kelas', 'guru', 'records.siswa'])
                              ->where('lembaga_id', $lembaga->id);

        // Apply same filters as index
        $this->applyDateFilter($query, $request, 'tanggal');
        $this->applySelectFilter($query, $request, 'kelas_id');
        $this->applySelectFilter($query, $request, 'status');
        $this->applySelectFilter($query, $request, 'guru_id');

        $sessions = $query->get();

        return $this->exportSessionsToCsv($sessions, 'absensi_sessions_' . date('Y-m-d'), [
            'Tanggal' => fn($item) => $item->tanggal->format('d/m/Y'),
            'Kelas' => fn($item) => $item->kelas->nama,
            'Mata Pelajaran' => fn($item) => $item->mata_pelajaran,
            'Guru' => fn($item) => $item->guru->name,
            'Jam Mulai' => fn($item) => $item->jam_mulai,
            'Jam Selesai' => fn($item) => $item->jam_selesai,
            'Status' => fn($item) => ucfirst($item->status),
            'Total Siswa' => fn($item) => $item->kelas->siswa->count(),
            'Hadir' => fn($item) => $item->records->where('status', 'hadir')->count(),
            'Terlambat' => fn($item) => $item->records->where('status', 'terlambat')->count(),
            'Sakit' => fn($item) => $item->records->where('status', 'sakit')->count(),
            'Izin' => fn($item) => $item->records->where('status', 'izin')->count(),
            'Alpha' => fn($item) => $item->records->where('status', 'alpha')->count(),
            'Persentase Kehadiran' => fn($item) => $item->getStatistik()['persentase_kehadiran'] . '%',
        ]);
    }

    /**
     * Export sessions data to CSV with custom columns
     */
    private function exportSessionsToCsv($data, $filename, $columns)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '.csv"',
        ];

        return response()->stream(function() use ($data, $columns) {
            $file = fopen('php://output', 'w');
            
            // Write header
            fputcsv($file, array_keys($columns));
            
            // Write data
            foreach ($data as $item) {
                $row = [];
                foreach ($columns as $key => $callback) {
                    $row[] = is_callable($callback) ? $callback($item) : $item->{$callback};
                }
                fputcsv($file, $row);
            }
            
            fclose($file);
        }, 200, $headers);
    }
}
