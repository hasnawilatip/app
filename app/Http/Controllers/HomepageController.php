<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lembaga;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Berita;
use App\Models\Setting;
use App\Models\HeroSlide;
use Illuminate\Support\Facades\DB;

class HomepageController extends Controller
{
    /**
     * Display the public homepage with all lembaga profiles
     */
    public function index()
    {
        try {
            // Get all lembaga with their statistics
            $lembagas = Lembaga::with(['kelas', 'users'])->get();
            
            // Calculate statistics for each lembaga
            $lembagaData = [];
            
            foreach ($lembagas as $lembaga) {
                // Count students in this lembaga
                $totalSiswa = Siswa::whereIn('kelas_id', 
                    $lembaga->kelas->pluck('id')
                )->count();
                
                // Count teachers/staff
                $totalGuru = User::whereHas('userRoles', function($query) use ($lembaga) {
                    $query->where('lembaga_id', $lembaga->id)
                          ->whereIn('role_name', ['guru', 'staff', 'admin_lembaga']);
                })->count();
                
                // Count classes - fix potential null count issue
                $totalKelas = $lembaga->kelas ? $lembaga->kelas->count() : 0;
                
                $lembagaData[] = [
                    'lembaga' => $lembaga,
                    'total_siswa' => $totalSiswa,
                    'total_guru' => $totalGuru,
                    'total_kelas' => $totalKelas,
                    'jenjang' => $this->determineJenjang($lembaga->nama)
                ];
            }
            
            // Get overall statistics
            $overallStats = [
                'total_lembaga' => $lembagas->count(),
                'total_siswa_semua' => collect($lembagaData)->sum('total_siswa'),
                'total_guru_semua' => collect($lembagaData)->sum('total_guru'),
                'total_kelas_semua' => collect($lembagaData)->sum('total_kelas')
            ];
            
        // Get yayasan information
        $yayasanInfo = [
            'nama' => config('app.name', 'Yayasan Pendidikan'),
            'nama_kepala' => config('app.nama_kepala', ''),
            'alamat' => config('app.alamat', ''),
            'telepon' => config('app.telepon', ''),
            'email' => config('app.email', ''),
            'website' => config('app.website', ''),
            'tahun_berdiri' => config('app.tahun_berdiri', ''),
            'akreditasi' => config('app.akreditasi', '')
        ];
        
        // Get latest news/berita
        $latestBerita = Berita::published()
            ->with(['lembaga', 'author'])
            ->latest('published_at')
            ->take(6)
            ->get();
        
        // Get featured news
        $featuredBerita = Berita::published()
            ->featured()
            ->with(['lembaga', 'author'])
            ->latest('published_at')
            ->take(3)
            ->get();
        
        // Get penerimaan siswa baru settings
        $penerimaanSettings = [
            'aktif' => Setting::get('penerimaan_siswa_baru_aktif', true),
            'judul' => Setting::get('penerimaan_siswa_baru_judul', 'Pendaftaran Siswa Baru'),
            'deskripsi' => Setting::get('penerimaan_siswa_baru_deskripsi', 'Bergabunglah dengan kami'),
            'tanggal_mulai' => Setting::get('penerimaan_siswa_baru_tanggal_mulai', now()->format('Y-m-d')),
            'tanggal_selesai' => Setting::get('penerimaan_siswa_baru_tanggal_selesai', now()->addMonths(6)->format('Y-m-d'))
        ];
        
        // Get hero slides
        $heroSlides = HeroSlide::active()->ordered()->get();
        
        return view('homepage.index', compact('lembagaData', 'overallStats', 'yayasanInfo', 'latestBerita', 'featuredBerita', 'penerimaanSettings', 'heroSlides'));
        
        } catch (\Exception $e) {
            // Debug: Log the error
            \Log::error('Homepage controller error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Fallback if there's an error
            return view('homepage.index', [
                'lembagaData' => [],
                'overallStats' => [
                    'total_lembaga' => 0,
                    'total_siswa_semua' => 0,
                    'total_guru_semua' => 0,
                    'total_kelas_semua' => 0
                ],
                'yayasanInfo' => [
                    'nama' => config('app.name', 'Yayasan Pendidikan'),
                    'nama_kepala' => config('app.nama_kepala', ''),
                    'alamat' => config('app.alamat', ''),
                    'telepon' => config('app.telepon', ''),
                    'email' => config('app.email', ''),
                    'website' => config('app.website', ''),
                    'tahun_berdiri' => config('app.tahun_berdiri', ''),
                    'akreditasi' => config('app.akreditasi', '')
                ],
                'latestBerita' => collect([]), // Empty collection as fallback
                'featuredBerita' => collect([]), // Empty collection as fallback
                'penerimaanSettings' => [
                    'aktif' => false,
                    'judul' => 'Pendaftaran Siswa Baru',
                    'deskripsi' => 'Bergabunglah dengan kami',
                    'tanggal_mulai' => now()->format('Y-m-d'),
                    'tanggal_selesai' => now()->addMonths(6)->format('Y-m-d')
                ],
                'error' => $e->getMessage()
            ]);
        }
    }
    
    /**
     * Show detailed profile for a specific lembaga
     */
    public function lembagaProfile($id)
    {
        try {
            $lembaga = Lembaga::with(['kelas.siswas', 'user_roles.user'])->findOrFail($id);
            
            // Get detailed statistics - fix potential null count issues
            $totalSiswa = $lembaga->kelas ? $lembaga->kelas->sum(function($kelas) {
                return $kelas->siswas ? $kelas->siswas->count() : 0;
            }) : 0;
            
            $totalGuru = User::whereHas('userRoles', function($query) use ($lembaga) {
                $query->where('lembaga_id', $lembaga->id)
                      ->whereIn('role_name', ['guru', 'staff', 'admin_lembaga']);
            })->count();
            
            // Get classes with student counts - fix potential null count issues
            $kelasData = $lembaga->kelas ? $lembaga->kelas->map(function($kelas) {
                return [
                    'nama' => $kelas->nama,
                    'tingkat' => $kelas->tingkat,
                    'jumlah_siswa' => $kelas->siswas ? $kelas->siswas->count() : 0
                ];
            }) : collect([]);
            
            // Get recent achievements or news (placeholder)
            $achievements = [
                ['title' => 'Juara 1 Olimpiade Sains', 'date' => '2024-12-15'],
                ['title' => 'Akreditasi A', 'date' => '2024-11-20'],
                ['title' => 'Prestasi Olahraga Regional', 'date' => '2024-10-10']
            ];
            
            $lembagaStats = [
                'total_siswa' => $totalSiswa,
                'total_guru' => $totalGuru,
                'total_kelas' => $lembaga->kelas ? $lembaga->kelas->count() : 0,
                'jenjang' => $this->determineJenjang($lembaga->nama)
            ];
            
            return view('homepage.lembaga-profile', compact('lembaga', 'lembagaStats', 'kelasData', 'achievements'));
            
        } catch (\Exception $e) {
            return redirect()->route('homepage')->with('error', 'Lembaga tidak ditemukan');
        }
    }
    
    /**
     * Determine education level based on lembaga name
     */
    private function determineJenjang($namaLembaga)
    {
        $nama = strtolower($namaLembaga);
        
        if (strpos($nama, 'mi ') !== false || strpos($nama, 'madrasah ibtidaiyah') !== false) {
            return ['name' => 'Madrasah Ibtidaiyah', 'level' => 'SD/MI', 'color' => 'success'];
        } elseif (strpos($nama, 'mts') !== false || strpos($nama, 'madrasah tsanawiyah') !== false) {
            return ['name' => 'Madrasah Tsanawiyah', 'level' => 'SMP/MTs', 'color' => 'info'];
        } elseif (strpos($nama, 'ma ') !== false || strpos($nama, 'madrasah aliyah') !== false) {
            return ['name' => 'Madrasah Aliyah', 'level' => 'SMA/MA', 'color' => 'warning'];
        } elseif (strpos($nama, 'sd') !== false) {
            return ['name' => 'Sekolah Dasar', 'level' => 'SD', 'color' => 'success'];
        } elseif (strpos($nama, 'smp') !== false) {
            return ['name' => 'Sekolah Menengah Pertama', 'level' => 'SMP', 'color' => 'info'];
        } elseif (strpos($nama, 'sma') !== false || strpos($nama, 'smk') !== false) {
            return ['name' => 'Sekolah Menengah Atas', 'level' => 'SMA/SMK', 'color' => 'warning'];
        }
        
        return ['name' => 'Lembaga Pendidikan', 'level' => 'Umum', 'color' => 'secondary'];
    }
}
