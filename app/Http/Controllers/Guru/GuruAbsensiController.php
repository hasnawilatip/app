<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Services\CacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Absensi;
use Carbon\Carbon;

class GuruAbsensiController extends Controller
{
    protected CacheService $cache;

    public function __construct(CacheService $cache)
    {
        $this->middleware('auth');
        $this->middleware('guru');
        $this->cache = $cache;
    }

    /**
     * Display absensi interface
     */
    public function index(Request $request)
    {
        $guru = $this->getCurrentGuru();
        
        if (!$guru) {
            return redirect()->route('login')->withErrors([
                'access' => 'Anda tidak memiliki akses sebagai guru.'
            ]);
        }

        $kelas = $this->getKelasAjar($guru);
        
        // Get filter parameters
        $selectedKelas = $request->get('kelas_id');
        $tanggal = $request->get('tanggal', Carbon::now()->format('Y-m-d'));
        
        $siswaList = [];
        $absensiData = [];
        $absensiSummary = [];
        
        if ($selectedKelas) {
            $siswaList = $this->getSiswaByKelas($selectedKelas);
            $absensiData = $this->getAbsensiDataInternal($selectedKelas, $tanggal);
            $absensiSummary = $this->getAbsensiSummary($selectedKelas, $tanggal);
        }
        
        return view('guru.absensi.index', compact(
            'guru', 'kelas', 'selectedKelas', 'tanggal',
            'siswaList', 'absensiData', 'absensiSummary'
        ));
    }

    /**
     * Store or update absensi
     */
    public function store(Request $request)
    {
        $guru = $this->getCurrentGuru();
        
        if (!$guru) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal' => 'required|date|before_or_equal:today',
            'absensi_data' => 'required|array',
            'absensi_data.*.siswa_id' => 'required|exists:siswas,id',
            'absensi_data.*.status' => 'required|in:hadir,tidak_hadir,sakit,izin,terlambat',
            'absensi_data.*.keterangan' => 'nullable|string|max:255',
            'absensi_data.*.jam_masuk' => 'nullable|date_format:H:i',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Validation failed',
                'messages' => $validator->errors()
            ], 422);
        }

        // Verify guru has access to this class
        if (!$this->verifyGuruAccessToKelas($guru, $request->kelas_id)) {
            return response()->json(['error' => 'Anda tidak memiliki akses untuk kelas ini'], 403);
        }

        try {
            DB::beginTransaction();
            
            $savedCount = 0;
            $updatedCount = 0;
            $errors = [];
            
            foreach ($request->absensi_data as $absensiItem) {
                try {
                    // Check if absensi already exists
                    $existingAbsensi = Absensi::where([
                        'siswa_id' => $absensiItem['siswa_id'],
                        'kelas_id' => $request->kelas_id,
                        'tanggal' => $request->tanggal,
                    ])->first();

                    $absensiData = [
                        'siswa_id' => $absensiItem['siswa_id'],
                        'kelas_id' => $request->kelas_id,
                        'guru_id' => $guru->id,
                        'tanggal' => $request->tanggal,
                        'status' => $absensiItem['status'],
                        'keterangan' => $absensiItem['keterangan'] ?? null,
                        'jam_masuk' => $absensiItem['jam_masuk'] ?? null,
                        'updated_at' => Carbon::now(),
                    ];

                    if ($existingAbsensi) {
                        $existingAbsensi->update($absensiData);
                        $updatedCount++;
                    } else {
                        $absensiData['created_at'] = Carbon::now();
                        Absensi::create($absensiData);
                        $savedCount++;
                    }

                    // Send notification to parent if student is absent
                    if (in_array($absensiItem['status'], ['tidak_hadir', 'sakit', 'izin'])) {
                        $this->sendParentAbsensiNotification($absensiItem['siswa_id'], $absensiItem['status'], $request->tanggal);
                    }

                } catch (\Exception $e) {
                    $siswa = Siswa::find($absensiItem['siswa_id']);
                    $errors[] = "Error untuk siswa {$siswa->nama}: " . $e->getMessage();
                }
            }
            
            DB::commit();
            
            // Clear related caches
            $this->clearAbsensiCache($guru, $request->kelas_id);
            
            $message = "Berhasil menyimpan {$savedCount} absensi baru dan memperbarui {$updatedCount} absensi.";
            if (!empty($errors)) {
                $message .= " Namun ada beberapa error: " . implode(', ', $errors);
            }
            
            return response()->json([
                'success' => true,
                'message' => $message,
                'saved' => $savedCount,
                'updated' => $updatedCount,
                'errors' => $errors
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'error' => 'Gagal menyimpan absensi: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get absensi data for specific date and class
     */
    public function getAbsensiData(Request $request)
    {
        $guru = $this->getCurrentGuru();
        
        if (!$guru) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Verify access
        if (!$this->verifyGuruAccessToKelas($guru, $request->kelas_id)) {
            return response()->json(['error' => 'Unauthorized access'], 403);
        }

        $siswaList = $this->getSiswaByKelas($request->kelas_id);
        $absensiData = $this->getAbsensiDataInternal($request->kelas_id, $request->tanggal);
        $absensiSummary = $this->getAbsensiSummary($request->kelas_id, $request->tanggal);

        return response()->json([
            'siswa' => $siswaList,
            'absensi' => $absensiData,
            'summary' => $absensiSummary
        ]);
    }

    /**
     * Get absensi report
     */
    public function report(Request $request)
    {
        $guru = $this->getCurrentGuru();
        
        if (!$guru) {
            return redirect()->route('login')->withErrors([
                'access' => 'Anda tidak memiliki akses sebagai guru.'
            ]);
        }

        $validator = Validator::make($request->all(), [
            'kelas_id' => 'required|exists:kelas,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        if (!$this->verifyGuruAccessToKelas($guru, $request->kelas_id)) {
            return redirect()->back()->withErrors(['kelas_id' => 'Anda tidak memiliki akses untuk kelas ini']);
        }

        $kelas = Kelas::find($request->kelas_id);
        $reportData = $this->generateAbsensiReport($request->kelas_id, $request->start_date, $request->end_date);
        
        return view('guru.absensi.report', compact('guru', 'kelas', 'reportData', 'request'));
    }

    /**
     * Export absensi report
     */
    public function export(Request $request)
    {
        $guru = $this->getCurrentGuru();
        
        $validator = Validator::make($request->all(), [
            'kelas_id' => 'required|exists:kelas,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'format' => 'required|in:pdf,excel',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }

        if (!$this->verifyGuruAccessToKelas($guru, $request->kelas_id)) {
            return redirect()->back()->withErrors(['export' => 'Anda tidak memiliki akses untuk kelas ini']);
        }

        try {
            // This would be implemented with PDF/Excel generation packages
            return redirect()->back()->with('success', 'Fitur export absensi akan segera tersedia');
            
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['export' => 'Gagal mengekspor data: ' . $e->getMessage()]);
        }
    }

    /**
     * Helper methods
     */
    private function getCurrentGuru()
    {
        $user = auth()->user();
        return Guru::where('user_id', $user->id)->first();
    }

    private function getKelasAjar(Guru $guru): array
    {
        return DB::table('guru_kelas')
            ->join('kelas', 'guru_kelas.kelas_id', '=', 'kelas.id')
            ->where('guru_kelas.guru_id', $guru->id)
            ->where('kelas.status', true)
            ->select('kelas.id', 'kelas.nama_kelas', 'kelas.tingkat')
            ->orderBy('kelas.tingkat')
            ->orderBy('kelas.nama_kelas')
            ->get()
            ->toArray();
    }

    private function getSiswaByKelas(int $kelasId): array
    {
        return Siswa::where('kelas_id', $kelasId)
            ->where('status_aktif', true)
            ->select('id', 'nama', 'nisn', 'nis')
            ->orderBy('nama')
            ->get()
            ->toArray();
    }

    private function getAbsensiDataInternal(int $kelasId, string $tanggal): array
    {
        return DB::table('absensi')
            ->join('siswas', 'absensi.siswa_id', '=', 'siswas.id')
            ->where('absensi.kelas_id', $kelasId)
            ->where('absensi.tanggal', $tanggal)
            ->select(
                'absensi.*',
                'siswas.nama as nama_siswa',
                'siswas.nisn'
            )
            ->orderBy('siswas.nama')
            ->get()
            ->toArray();
    }

    private function getAbsensiDataForClass(int $kelasId, string $tanggal): array
    {
        return $this->getAbsensiDataInternal($kelasId, $tanggal);
    }

    private function getAbsensiSummary(int $kelasId, string $tanggal): array
    {
        $summary = DB::table('absensi')
            ->where('kelas_id', $kelasId)
            ->where('tanggal', $tanggal)
            ->selectRaw('
                COUNT(CASE WHEN status = "hadir" THEN 1 END) as hadir,
                COUNT(CASE WHEN status = "tidak_hadir" THEN 1 END) as tidak_hadir,
                COUNT(CASE WHEN status = "sakit" THEN 1 END) as sakit,
                COUNT(CASE WHEN status = "izin" THEN 1 END) as izin,
                COUNT(CASE WHEN status = "terlambat" THEN 1 END) as terlambat,
                COUNT(*) as total
            ')
            ->first();

        $totalSiswa = Siswa::where('kelas_id', $kelasId)
            ->where('status_aktif', true)
            ->count();

        return [
            'hadir' => $summary->hadir ?? 0,
            'tidak_hadir' => $summary->tidak_hadir ?? 0,
            'sakit' => $summary->sakit ?? 0,
            'izin' => $summary->izin ?? 0,
            'terlambat' => $summary->terlambat ?? 0,
            'total_absensi' => $summary->total ?? 0,
            'total_siswa' => $totalSiswa,
            'belum_absen' => $totalSiswa - ($summary->total ?? 0),
            'persentase_kehadiran' => $totalSiswa > 0 ? 
                round((($summary->hadir ?? 0) / $totalSiswa) * 100, 2) : 0
        ];
    }

    private function generateAbsensiReport(int $kelasId, string $startDate, string $endDate): array
    {
        // Get all students in the class
        $siswaList = $this->getSiswaByKelas($kelasId);
        
        // Get absensi data for the date range
        $absensiData = DB::table('absensi')
            ->where('kelas_id', $kelasId)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->select('siswa_id', 'tanggal', 'status', 'keterangan')
            ->orderBy('tanggal')
            ->get()
            ->groupBy('siswa_id');

        // Generate date range
        $dateRange = [];
        $currentDate = Carbon::parse($startDate);
        $endDateCarbon = Carbon::parse($endDate);
        
        while ($currentDate <= $endDateCarbon) {
            $dateRange[] = $currentDate->format('Y-m-d');
            $currentDate->addDay();
        }

        // Compile report data
        $reportData = [];
        foreach ($siswaList as $siswa) {
            $siswaAbsensi = $absensiData->get($siswa['id'], collect());
            $siswaReport = [
                'siswa' => $siswa,
                'absensi' => [],
                'summary' => [
                    'hadir' => 0,
                    'tidak_hadir' => 0,
                    'sakit' => 0,
                    'izin' => 0,
                    'terlambat' => 0,
                ]
            ];

            foreach ($dateRange as $date) {
                $absensiHari = $siswaAbsensi->where('tanggal', $date)->first();
                $status = $absensiHari ? $absensiHari->status : null;
                
                $siswaReport['absensi'][$date] = [
                    'status' => $status,
                    'keterangan' => $absensiHari ? $absensiHari->keterangan : null
                ];

                if ($status) {
                    $siswaReport['summary'][$status]++;
                }
            }

            $reportData[] = $siswaReport;
        }

        return [
            'siswa_data' => $reportData,
            'date_range' => $dateRange,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_days' => count($dateRange)
        ];
    }

    private function verifyGuruAccessToKelas(Guru $guru, int $kelasId): bool
    {
        return DB::table('guru_kelas')
            ->where('guru_id', $guru->id)
            ->where('kelas_id', $kelasId)
            ->exists();
    }

    private function sendParentAbsensiNotification(int $siswaId, string $status, string $tanggal)
    {
        try {
            $siswa = Siswa::with('orangTua')->find($siswaId);
            
            if ($siswa && $siswa->orangTua) {
                // Send notification logic here
                // Example: SMS, Email, or internal notification
                $message = "Anak Anda {$siswa->nama} {$status} pada tanggal {$tanggal}";
                
                // Implementation would depend on your notification system
            }
            
        } catch (\Exception $e) {
            // Log notification error but don't fail the absensi save
            \Log::warning("Failed to send parent notification for siswa {$siswaId}: " . $e->getMessage());
        }
    }

    private function clearAbsensiCache(Guru $guru, int $kelasId)
    {
        // Clear related caches
        cache()->forget("guru_dashboard_{$guru->id}");
        cache()->forget("absensi_summary_{$kelasId}");
        $this->cache->clearDashboardCache($guru->lembaga_id);
    }
}
