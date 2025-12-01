<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Absensi;
use App\Models\Jadwal;
use Carbon\Carbon;

class GuruDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('guru');
    }

    /**
     * Display guru dashboard with comprehensive statistics
     */
    public function index(Request $request)
    {
        $guru = $this->getCurrentGuru();
        
        if (!$guru) {
            return redirect()->route('login')->withErrors([
                'access' => 'Anda tidak memiliki akses sebagai guru.'
            ]);
        }

        // Use simple dashboard for demo to avoid complex queries
        return view('guru.dashboard-simple', compact('guru'));
        
        // Uncomment below for full dashboard with stats
        // $dashboardData = $this->getGuruDashboardData($guru);
        // return view('guru.dashboard', compact('dashboardData', 'guru'));
    }

    /**
     * Get comprehensive dashboard data for guru
     */
    private function getGuruDashboardData(Guru $guru): array
    {
        $cacheKey = "guru_dashboard_{$guru->id}";
        
        return cache()->remember($cacheKey, 900, function () use ($guru) { // 15 minutes cache
            return [
                'statistics' => $this->getGuruStatistics($guru),
                'kelas_mengajar' => $this->getKelasAjar($guru),
                'mata_pelajaran' => $this->getMataPelajaranGuru($guru),
                'jadwal_hari_ini' => $this->getJadwalHariIni($guru),
                'absensi_summary' => $this->getAbsensiSummary($guru),
                'nilai_entry_pending' => $this->getNilaiPending($guru),
                'recent_activities' => $this->getRecentActivities($guru),
                'siswa_performance' => $this->getSiswaPerformance($guru),
                'upcoming_events' => $this->getUpcomingEvents($guru),
            ];
        });
    }

    /**
     * Get guru statistics
     */
    private function getGuruStatistics(Guru $guru): array
    {
        $totalKelas = $this->getTotalKelasAjar($guru);
        $totalSiswa = $this->getTotalSiswaAjar($guru);
        $totalMapel = $this->getTotalMataPelajaran($guru);
        
        return [
            'total_kelas' => $totalKelas,
            'total_siswa' => $totalSiswa,
            'total_mata_pelajaran' => $totalMapel,
            'total_jadwal_minggu_ini' => $this->getJadwalMingguIni($guru),
            'absensi_rate' => $this->getAbsensiRate($guru),
            'nilai_completion_rate' => $this->getNilaiCompletionRate($guru),
        ];
    }

    /**
     * Get classes taught by guru
     */
    private function getKelasAjar(Guru $guru): array
    {
        // Assuming there's a relationship or junction table for guru-kelas assignment
        return DB::table('guru_kelas')
            ->join('kelas', 'guru_kelas.kelas_id', '=', 'kelas.id')
            ->join('mata_pelajaran', 'guru_kelas.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->where('guru_kelas.guru_id', $guru->id)
            ->where('kelas.status', true)
            ->select(
                'kelas.id as kelas_id',
                'kelas.nama_kelas',
                'kelas.tingkat',
                'mata_pelajaran.nama_pelajaran',
                'mata_pelajaran.id as mapel_id',
                DB::raw('(SELECT COUNT(*) FROM siswas WHERE kelas_id = kelas.id AND status_aktif = 1) as jumlah_siswa')
            )
            ->get()
            ->toArray();
    }

    /**
     * Get mata pelajaran taught by guru
     */
    private function getMataPelajaranGuru(Guru $guru): array
    {
        return DB::table('guru_mata_pelajaran')
            ->join('mata_pelajaran', 'guru_mata_pelajaran.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->where('guru_mata_pelajaran.guru_id', $guru->id)
            ->where('mata_pelajaran.status', true)
            ->select(
                'mata_pelajaran.id',
                'mata_pelajaran.nama_pelajaran',
                'mata_pelajaran.kode_pelajaran',
                'mata_pelajaran.kategori'
            )
            ->get()
            ->toArray();
    }

    /**
     * Get today's schedule
     */
    private function getJadwalHariIni(Guru $guru): array
    {
        $today = Carbon::now()->format('Y-m-d');
        $dayOfWeek = Carbon::now()->dayOfWeek; // 0 = Sunday, 1 = Monday, etc.
        
        return DB::table('jadwal_pelajaran')
            ->join('kelas', 'jadwal_pelajaran.kelas_id', '=', 'kelas.id')
            ->join('mata_pelajaran', 'jadwal_pelajaran.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->where('jadwal_pelajaran.guru_id', $guru->id)
            ->where('jadwal_pelajaran.hari', $dayOfWeek)
            ->where('jadwal_pelajaran.status', 'aktif')
            ->select(
                'jadwal_pelajaran.*',
                'kelas.nama_kelas',
                'mata_pelajaran.nama_pelajaran',
                'jadwal_pelajaran.jam_mulai',
                'jadwal_pelajaran.jam_selesai',
                'jadwal_pelajaran.ruang_kelas'
            )
            ->orderBy('jadwal_pelajaran.jam_mulai')
            ->get()
            ->toArray();
    }

    /**
     * Get absensi summary
     */
    private function getAbsensiSummary(Guru $guru): array
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();
        
        $kelasIds = $this->getKelasIds($guru);
        
        if (empty($kelasIds)) {
            return [
                'total_hari_mengajar' => 0,
                'total_siswa_hadir' => 0,
                'total_siswa_tidak_hadir' => 0,
                'tingkat_kehadiran' => 0,
            ];
        }

        $absensiData = DB::table('absensi')
            ->whereIn('kelas_id', $kelasIds)
            ->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->selectRaw('
                COUNT(DISTINCT tanggal) as total_hari,
                COUNT(CASE WHEN status = "hadir" THEN 1 END) as total_hadir,
                COUNT(CASE WHEN status IN ("tidak_hadir", "sakit", "izin") THEN 1 END) as total_tidak_hadir
            ')
            ->first();

        $totalSiswa = $this->getTotalSiswaAjar($guru);
        $totalHariMengajar = $absensiData->total_hari ?? 0;
        $expectedAttendance = $totalSiswa * $totalHariMengajar;
        
        return [
            'total_hari_mengajar' => $totalHariMengajar,
            'total_siswa_hadir' => $absensiData->total_hadir ?? 0,
            'total_siswa_tidak_hadir' => $absensiData->total_tidak_hadir ?? 0,
            'tingkat_kehadiran' => $expectedAttendance > 0 ? 
                round((($absensiData->total_hadir ?? 0) / $expectedAttendance) * 100, 2) : 0,
        ];
    }

    /**
     * Get pending nilai entries
     */
    private function getNilaiPending(Guru $guru): array
    {
        $kelasIds = $this->getKelasIds($guru);
        $mapelIds = $this->getMataPelajaranIds($guru);
        
        if (empty($kelasIds) || empty($mapelIds)) {
            return [];
        }

        return DB::table('siswas')
            ->join('kelas', 'siswas.kelas_id', '=', 'kelas.id')
            ->leftJoin('nilai', function($join) use ($mapelIds) {
                $join->on('nilai.siswa_id', '=', 'siswas.id')
                     ->whereIn('nilai.mata_pelajaran_id', $mapelIds)
                     ->where('nilai.semester', $this->getCurrentSemester());
            })
            ->whereIn('siswas.kelas_id', $kelasIds)
            ->where('siswas.status_aktif', true)
            ->whereNull('nilai.id')
            ->select(
                'siswas.id as siswa_id',
                'siswas.nama as nama_siswa',
                'siswas.nisn',
                'kelas.nama_kelas'
            )
            ->limit(10)
            ->get()
            ->toArray();
    }

    /**
     * Get recent activities
     */
    private function getRecentActivities(Guru $guru): array
    {
        $activities = collect();
        
        // Recent nilai entries
        $recentNilai = DB::table('nilai')
            ->join('siswas', 'nilai.siswa_id', '=', 'siswas.id')
            ->join('mata_pelajaran', 'nilai.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->where('nilai.guru_id', $guru->id)
            ->where('nilai.created_at', '>=', Carbon::now()->subDays(7))
            ->select(
                'nilai.created_at',
                'siswas.nama as siswa_nama',
                'mata_pelajaran.nama_pelajaran',
                'nilai.nilai',
                DB::raw('"nilai_entry" as activity_type')
            )
            ->orderBy('nilai.created_at', 'desc')
            ->limit(5)
            ->get();

        // Recent absensi entries
        $recentAbsensi = DB::table('absensi')
            ->join('siswas', 'absensi.siswa_id', '=', 'siswas.id')
            ->join('kelas', 'absensi.kelas_id', '=', 'kelas.id')
            ->whereIn('absensi.kelas_id', $this->getKelasIds($guru))
            ->where('absensi.created_at', '>=', Carbon::now()->subDays(7))
            ->select(
                'absensi.created_at',
                'siswas.nama as siswa_nama',
                'kelas.nama_kelas',
                'absensi.status',
                DB::raw('"absensi_entry" as activity_type')
            )
            ->orderBy('absensi.created_at', 'desc')
            ->limit(5)
            ->get();

        return $activities->merge($recentNilai)
            ->merge($recentAbsensi)
            ->sortByDesc('created_at')
            ->take(10)
            ->values()
            ->toArray();
    }

    /**
     * Get student performance summary
     */
    private function getSiswaPerformance(Guru $guru): array
    {
        $kelasIds = $this->getKelasIds($guru);
        $mapelIds = $this->getMataPelajaranIds($guru);
        
        if (empty($kelasIds) || empty($mapelIds)) {
            return [];
        }

        return DB::table('nilai')
            ->join('siswas', 'nilai.siswa_id', '=', 'siswas.id')
            ->join('kelas', 'siswas.kelas_id', '=', 'kelas.id')
            ->whereIn('siswas.kelas_id', $kelasIds)
            ->whereIn('nilai.mata_pelajaran_id', $mapelIds)
            ->where('nilai.semester', $this->getCurrentSemester())
            ->selectRaw('
                kelas.nama_kelas,
                COUNT(nilai.id) as total_nilai,
                AVG(nilai.nilai) as rata_rata,
                MIN(nilai.nilai) as nilai_terendah,
                MAX(nilai.nilai) as nilai_tertinggi,
                COUNT(CASE WHEN nilai.nilai >= 75 THEN 1 END) as siswa_tuntas,
                COUNT(CASE WHEN nilai.nilai < 75 THEN 1 END) as siswa_tidak_tuntas
            ')
            ->groupBy('kelas.id', 'kelas.nama_kelas')
            ->get()
            ->toArray();
    }

    /**
     * Get upcoming events and deadlines
     */
    private function getUpcomingEvents(Guru $guru): array
    {
        // This would be implemented based on your events/calendar system
        return [
            // Example structure
            [
                'type' => 'deadline',
                'title' => 'Input Nilai UTS',
                'date' => Carbon::now()->addDays(3),
                'description' => 'Batas akhir input nilai UTS semester ini'
            ],
            [
                'type' => 'event',
                'title' => 'Rapat Guru',
                'date' => Carbon::now()->addDays(1),
                'description' => 'Rapat evaluasi pembelajaran bulanan'
            ]
        ];
    }

    /**
     * Helper methods
     */
    private function getCurrentGuru()
    {
        $user = auth()->user();
        
        // Cari guru berdasarkan user_id
        $guru = Guru::where('user_id', $user->id)->first();
        
        // Jika tidak ada dan email mengandung 'guru', buat record baru
        if (!$guru && strpos($user->email, 'guru') !== false) {
            $guru = Guru::create([
                'user_id' => $user->id,
                'nip' => 'AUTO-' . $user->id . '-' . time(),
                'lembaga_id' => 1, // Default lembaga
                'status' => true,
                'jabatan' => 'Guru',
                'status_pegawai' => 'Honorer',
                'tanggal_mulai_tugas' => now()->format('Y-m-d'),
                'keterangan' => 'Auto-created for demo user'
            ]);
        }
        
        return $guru;
    }

    private function getTotalKelasAjar(Guru $guru): int
    {
        return DB::table('guru_kelas')
            ->join('kelas', 'guru_kelas.kelas_id', '=', 'kelas.id')
            ->where('guru_kelas.guru_id', $guru->id)
            ->where('kelas.status', true)
            ->distinct('kelas.id')
            ->count();
    }

    private function getTotalSiswaAjar(Guru $guru): int
    {
        $kelasIds = $this->getKelasIds($guru);
        
        if (empty($kelasIds)) {
            return 0;
        }

        return Siswa::whereIn('kelas_id', $kelasIds)
            ->where('status_aktif', true)
            ->count();
    }

    private function getTotalMataPelajaran(Guru $guru): int
    {
        return DB::table('guru_mata_pelajaran')
            ->where('guru_id', $guru->id)
            ->count();
    }

    private function getJadwalMingguIni(Guru $guru): int
    {
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        
        return DB::table('jadwal_pelajaran')
            ->where('guru_id', $guru->id)
            ->where('status', 'aktif')
            ->whereBetween('hari', [1, 7]) // Monday to Sunday
            ->count();
    }

    private function getAbsensiRate(Guru $guru): float
    {
        $kelasIds = $this->getKelasIds($guru);
        
        if (empty($kelasIds)) {
            return 0;
        }

        $absensiData = DB::table('absensi')
            ->whereIn('kelas_id', $kelasIds)
            ->whereBetween('tanggal', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->selectRaw('
                COUNT(CASE WHEN status = "hadir" THEN 1 END) as hadir,
                COUNT(*) as total
            ')
            ->first();

        return $absensiData && $absensiData->total > 0 ? 
            round(($absensiData->hadir / $absensiData->total) * 100, 2) : 0;
    }

    private function getNilaiCompletionRate(Guru $guru): float
    {
        $totalSiswa = $this->getTotalSiswaAjar($guru);
        $mapelIds = $this->getMataPelajaranIds($guru);
        
        if ($totalSiswa === 0 || empty($mapelIds)) {
            return 0;
        }

        $nilaiCount = DB::table('nilai')
            ->join('siswas', 'nilai.siswa_id', '=', 'siswas.id')
            ->whereIn('siswas.kelas_id', $this->getKelasIds($guru))
            ->whereIn('nilai.mata_pelajaran_id', $mapelIds)
            ->where('nilai.semester', $this->getCurrentSemester())
            ->count();

        $expectedNilai = $totalSiswa * count($mapelIds);
        
        return $expectedNilai > 0 ? round(($nilaiCount / $expectedNilai) * 100, 2) : 0;
    }

    private function getKelasIds(Guru $guru): array
    {
        return DB::table('guru_kelas')
            ->where('guru_id', $guru->id)
            ->pluck('kelas_id')
            ->toArray();
    }

    private function getMataPelajaranIds(Guru $guru): array
    {
        return DB::table('guru_mata_pelajaran')
            ->where('guru_id', $guru->id)
            ->pluck('mata_pelajaran_id')
            ->toArray();
    }

    private function getCurrentSemester(): string
    {
        $month = Carbon::now()->month;
        return $month >= 7 ? 'ganjil' : 'genap'; // July-Dec = Odd, Jan-Jun = Even
    }

    /**
     * Clear guru dashboard cache
     */
    public function clearCache()
    {
        $guru = $this->getCurrentGuru();
        
        if ($guru) {
            cache()->forget("guru_dashboard_{$guru->id}");
            cache()->forget("dashboard_stats_{$guru->lembaga_id}");
        }
        
        return redirect()->back()->with('success', 'Cache dashboard berhasil dibersihkan');
    }
}
