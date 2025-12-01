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
use App\Models\OrangTua;
use App\Models\Komunikasi;
use Carbon\Carbon;

class GuruKomunikasiController extends Controller
{
    protected CacheService $cache;

    public function __construct(CacheService $cache)
    {
        $this->middleware('auth');
        $this->middleware('guru');
        $this->cache = $cache;
    }

    /**
     * Display komunikasi interface
     */
    public function index(Request $request)
    {
        $guru = $this->getCurrentGuru();
        
        if (!$guru) {
            return redirect()->route('login')->withErrors([
                'access' => 'Anda tidak memiliki akses sebagai guru.'
            ]);
        }

        $kelasAjar = $this->getKelasAjar($guru);
        
        // Get filter parameters
        $selectedKelas = $request->get('kelas_id');
        $tipeKomunikasi = $request->get('tipe', 'semua');
        $status = $request->get('status', 'semua');
        
        $komunikasiData = $this->getKomunikasiData($guru, $selectedKelas, $tipeKomunikasi, $status);
        $statistikKomunikasi = $this->getStatistikKomunikasi($guru);
        
        return view('guru.komunikasi.index', compact(
            'guru', 'kelasAjar', 'selectedKelas', 'tipeKomunikasi', 'status',
            'komunikasiData', 'statistikKomunikasi'
        ));
    }

    /**
     * Show form to create new communication
     */
    public function create(Request $request)
    {
        $guru = $this->getCurrentGuru();
        
        if (!$guru) {
            return redirect()->route('login')->withErrors([
                'access' => 'Anda tidak memiliki akses sebagai guru.'
            ]);
        }

        $kelasAjar = $this->getKelasAjar($guru);
        $siswaId = $request->get('siswa_id');
        $kelasId = $request->get('kelas_id');
        
        $siswaList = [];
        if ($kelasId) {
            $siswaList = $this->getSiswaByKelas($kelasId);
        }
        
        $selectedSiswa = null;
        if ($siswaId) {
            $selectedSiswa = $this->getSiswaDetail($siswaId);
        }
        
        return view('guru.komunikasi.create', compact(
            'guru', 'kelasAjar', 'siswaList', 'selectedSiswa', 'kelasId', 'siswaId'
        ));
    }

    /**
     * Store new communication
     */
    public function store(Request $request)
    {
        $guru = $this->getCurrentGuru();
        
        if (!$guru) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'tipe_komunikasi' => 'required|in:umum,individual,grup,pengumuman',
            'subjek' => 'required|string|max:255',
            'pesan' => 'required|string|max:2000',
            'prioritas' => 'required|in:rendah,normal,tinggi,urgent',
            'target_type' => 'required|in:siswa,kelas,orang_tua',
            'target_ids' => 'required|array',
            'target_ids.*' => 'required|integer',
            'jadwal_kirim' => 'nullable|date|after:now',
            'lampiran' => 'nullable|file|max:5120|mimes:pdf,doc,docx,jpg,jpeg,png,gif',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Validation failed',
                'messages' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();
            
            // Handle file upload if exists
            $lampiranPath = null;
            if ($request->hasFile('lampiran')) {
                $lampiranPath = $request->file('lampiran')->store('komunikasi/lampiran', 'public');
            }

            // Create main communication record
            $komunikasi = Komunikasi::create([
                'guru_id' => $guru->id,
                'lembaga_id' => $guru->lembaga_id,
                'tipe_komunikasi' => $request->tipe_komunikasi,
                'subjek' => $request->subjek,
                'pesan' => $request->pesan,
                'prioritas' => $request->prioritas,
                'target_type' => $request->target_type,
                'lampiran' => $lampiranPath,
                'jadwal_kirim' => $request->jadwal_kirim ?? Carbon::now(),
                'status' => $request->jadwal_kirim ? 'dijadwalkan' : 'terkirim',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);

            // Create communication recipients
            $this->createKomunikasiRecipients($komunikasi, $request->target_type, $request->target_ids);
            
            // Send notifications if not scheduled
            if (!$request->jadwal_kirim) {
                $this->sendKomunikasiNotifications($komunikasi);
            }
            
            DB::commit();
            
            // Clear cache
            $this->clearKomunikasiCache($guru);
            
            return response()->json([
                'success' => true,
                'message' => $request->jadwal_kirim ? 
                    'Komunikasi berhasil dijadwalkan' : 
                    'Komunikasi berhasil dikirim',
                'komunikasi_id' => $komunikasi->id
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'error' => 'Gagal mengirim komunikasi: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show specific communication detail
     */
    public function show($id)
    {
        $guru = $this->getCurrentGuru();
        
        if (!$guru) {
            return redirect()->route('login')->withErrors([
                'access' => 'Anda tidak memiliki akses sebagai guru.'
            ]);
        }

        $komunikasi = $this->getKomunikasiDetail($id, $guru);
        
        if (!$komunikasi) {
            return redirect()->route('guru.komunikasi.index')->withErrors([
                'error' => 'Komunikasi tidak ditemukan atau Anda tidak memiliki akses.'
            ]);
        }

        $recipients = $this->getKomunikasiRecipients($id);
        $balasan = $this->getKomunikasiBalasan($id);
        
        return view('guru.komunikasi.show', compact(
            'guru', 'komunikasi', 'recipients', 'balasan'
        ));
    }

    /**
     * Reply to communication
     */
    public function reply(Request $request, $id)
    {
        $guru = $this->getCurrentGuru();
        
        if (!$guru) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'pesan_balasan' => 'required|string|max:1000',
            'lampiran' => 'nullable|file|max:5120|mimes:pdf,doc,docx,jpg,jpeg,png,gif',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Validation failed',
                'messages' => $validator->errors()
            ], 422);
        }

        try {
            $komunikasi = Komunikasi::where('id', $id)
                ->where('guru_id', $guru->id)
                ->first();

            if (!$komunikasi) {
                return response()->json(['error' => 'Komunikasi tidak ditemukan'], 404);
            }

            // Handle file upload if exists
            $lampiranPath = null;
            if ($request->hasFile('lampiran')) {
                $lampiranPath = $request->file('lampiran')->store('komunikasi/balasan', 'public');
            }

            // Create reply record
            DB::table('komunikasi_balasan')->insert([
                'komunikasi_id' => $id,
                'pengirim_id' => $guru->id,
                'pengirim_type' => 'guru',
                'pesan' => $request->pesan_balasan,
                'lampiran' => $lampiranPath,
                'created_at' => Carbon::now(),
            ]);

            // Update communication status
            $komunikasi->update([
                'last_reply_at' => Carbon::now(),
                'status' => 'dibalas'
            ]);
            
            // Send notifications to original recipients
            $this->sendBalasanNotifications($komunikasi, $request->pesan_balasan);
            
            return response()->json([
                'success' => true,
                'message' => 'Balasan berhasil dikirim'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal mengirim balasan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get siswa list for communication
     */
    public function getSiswaForKomunikasi(Request $request)
    {
        $guru = $this->getCurrentGuru();
        
        if (!$guru) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Verify guru has access to this class
        if (!$this->verifyGuruAccessToKelas($guru, $request->kelas_id)) {
            return response()->json(['error' => 'Unauthorized access'], 403);
        }

        $siswaList = $this->getSiswaWithParents($request->kelas_id);

        return response()->json([
            'siswa' => $siswaList
        ]);
    }

    /**
     * Mark communication as read
     */
    public function markAsRead($id)
    {
        $guru = $this->getCurrentGuru();
        
        if (!$guru) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        try {
            $komunikasi = Komunikasi::where('id', $id)
                ->where('guru_id', $guru->id)
                ->first();

            if (!$komunikasi) {
                return response()->json(['error' => 'Komunikasi tidak ditemukan'], 404);
            }

            $komunikasi->update(['dibaca_at' => Carbon::now()]);
            
            return response()->json([
                'success' => true,
                'message' => 'Komunikasi ditandai sebagai telah dibaca'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal menandai sebagai dibaca: ' . $e->getMessage()
            ], 500);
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
        return DB::table('siswas')
            ->where('kelas_id', $kelasId)
            ->where('status_aktif', true)
            ->select('id', 'nama', 'nisn', 'nis')
            ->orderBy('nama')
            ->get()
            ->toArray();
    }

    private function getSiswaWithParents(int $kelasId): array
    {
        return DB::table('siswas')
            ->leftJoin('orang_tua', 'siswas.orang_tua_id', '=', 'orang_tua.id')
            ->where('siswas.kelas_id', $kelasId)
            ->where('siswas.status_aktif', true)
            ->select(
                'siswas.id',
                'siswas.nama as nama_siswa',
                'siswas.nisn',
                'orang_tua.id as orang_tua_id',
                'orang_tua.nama_ayah',
                'orang_tua.nama_ibu',
                'orang_tua.no_hp',
                'orang_tua.email'
            )
            ->orderBy('siswas.nama')
            ->get()
            ->toArray();
    }

    private function getSiswaDetail(int $siswaId)
    {
        return DB::table('siswas')
            ->leftJoin('orang_tua', 'siswas.orang_tua_id', '=', 'orang_tua.id')
            ->leftJoin('kelas', 'siswas.kelas_id', '=', 'kelas.id')
            ->where('siswas.id', $siswaId)
            ->select(
                'siswas.*',
                'orang_tua.nama_ayah',
                'orang_tua.nama_ibu',
                'orang_tua.no_hp',
                'orang_tua.email',
                'kelas.nama_kelas'
            )
            ->first();
    }

    private function getKomunikasiData(Guru $guru, $kelasId = null, $tipe = 'semua', $status = 'semua'): array
    {
        $query = DB::table('komunikasi')
            ->where('guru_id', $guru->id)
            ->orderBy('created_at', 'desc');

        if ($tipe !== 'semua') {
            $query->where('tipe_komunikasi', $tipe);
        }

        if ($status !== 'semua') {
            $query->where('status', $status);
        }

        // If specific class filter
        if ($kelasId) {
            $query->whereExists(function($q) use ($kelasId) {
                $q->select(DB::raw(1))
                  ->from('komunikasi_recipients')
                  ->whereRaw('komunikasi_recipients.komunikasi_id = komunikasi.id')
                  ->where('komunikasi_recipients.kelas_id', $kelasId);
            });
        }

        return $query->paginate(15)->toArray();
    }

    private function getKomunikasiDetail($id, Guru $guru)
    {
        return DB::table('komunikasi')
            ->where('id', $id)
            ->where('guru_id', $guru->id)
            ->first();
    }

    private function getKomunikasiRecipients($komunikasiId): array
    {
        return DB::table('komunikasi_recipients')
            ->leftJoin('siswas', function($join) {
                $join->on('komunikasi_recipients.recipient_id', '=', 'siswas.id')
                     ->where('komunikasi_recipients.recipient_type', '=', 'siswa');
            })
            ->leftJoin('orang_tua', function($join) {
                $join->on('komunikasi_recipients.recipient_id', '=', 'orang_tua.id')
                     ->where('komunikasi_recipients.recipient_type', '=', 'orang_tua');
            })
            ->leftJoin('kelas', 'komunikasi_recipients.kelas_id', '=', 'kelas.id')
            ->where('komunikasi_recipients.komunikasi_id', $komunikasiId)
            ->select(
                'komunikasi_recipients.*',
                'siswas.nama as nama_siswa',
                'orang_tua.nama_ayah',
                'orang_tua.nama_ibu',
                'kelas.nama_kelas'
            )
            ->get()
            ->toArray();
    }

    private function getKomunikasiBalasan($komunikasiId): array
    {
        return DB::table('komunikasi_balasan')
            ->where('komunikasi_id', $komunikasiId)
            ->orderBy('created_at', 'asc')
            ->get()
            ->toArray();
    }

    private function getStatistikKomunikasi(Guru $guru): array
    {
        $stats = DB::table('komunikasi')
            ->where('guru_id', $guru->id)
            ->selectRaw('
                COUNT(*) as total_komunikasi,
                COUNT(CASE WHEN status = "terkirim" THEN 1 END) as terkirim,
                COUNT(CASE WHEN status = "dibaca" THEN 1 END) as dibaca,
                COUNT(CASE WHEN status = "dibalas" THEN 1 END) as dibalas,
                COUNT(CASE WHEN status = "dijadwalkan" THEN 1 END) as dijadwalkan,
                COUNT(CASE WHEN prioritas = "urgent" THEN 1 END) as urgent,
                COUNT(CASE WHEN created_at >= ? THEN 1 END) as bulan_ini
            ', [Carbon::now()->startOfMonth()])
            ->first();

        return [
            'total_komunikasi' => $stats->total_komunikasi ?? 0,
            'terkirim' => $stats->terkirim ?? 0,
            'dibaca' => $stats->dibaca ?? 0,
            'dibalas' => $stats->dibalas ?? 0,
            'dijadwalkan' => $stats->dijadwalkan ?? 0,
            'urgent' => $stats->urgent ?? 0,
            'bulan_ini' => $stats->bulan_ini ?? 0,
            'response_rate' => $stats->total_komunikasi > 0 ? 
                round(($stats->dibalas / $stats->total_komunikasi) * 100, 2) : 0
        ];
    }

    private function createKomunikasiRecipients(Komunikasi $komunikasi, string $targetType, array $targetIds)
    {
        $recipients = [];
        $timestamp = Carbon::now();

        foreach ($targetIds as $targetId) {
            if ($targetType === 'kelas') {
                // Get all students and parents in the class
                $siswaList = $this->getSiswaWithParents($targetId);
                
                foreach ($siswaList as $siswa) {
                    // Add student
                    $recipients[] = [
                        'komunikasi_id' => $komunikasi->id,
                        'recipient_type' => 'siswa',
                        'recipient_id' => $siswa->id,
                        'kelas_id' => $targetId,
                        'status' => 'belum_dibaca',
                        'created_at' => $timestamp,
                    ];
                    
                    // Add parent if exists
                    if ($siswa->orang_tua_id) {
                        $recipients[] = [
                            'komunikasi_id' => $komunikasi->id,
                            'recipient_type' => 'orang_tua',
                            'recipient_id' => $siswa->orang_tua_id,
                            'kelas_id' => $targetId,
                            'status' => 'belum_dibaca',
                            'created_at' => $timestamp,
                        ];
                    }
                }
            } else {
                // Individual target
                $recipients[] = [
                    'komunikasi_id' => $komunikasi->id,
                    'recipient_type' => $targetType,
                    'recipient_id' => $targetId,
                    'kelas_id' => null,
                    'status' => 'belum_dibaca',
                    'created_at' => $timestamp,
                ];
            }
        }

        if (!empty($recipients)) {
            DB::table('komunikasi_recipients')->insert($recipients);
        }
    }

    private function sendKomunikasiNotifications(Komunikasi $komunikasi)
    {
        // This would be implemented based on your notification system
        // Could send SMS, email, push notifications, etc.
        
        try {
            $recipients = $this->getKomunikasiRecipients($komunikasi->id);
            
            foreach ($recipients as $recipient) {
                // Send notification based on recipient type and contact preferences
                $this->sendNotificationToRecipient($recipient, $komunikasi);
            }
            
        } catch (\Exception $e) {
            \Log::warning("Failed to send komunikasi notifications for komunikasi {$komunikasi->id}: " . $e->getMessage());
        }
    }

    private function sendBalasanNotifications(Komunikasi $komunikasi, string $pesanBalasan)
    {
        try {
            // Send notifications about the reply
            // Implementation depends on your notification system
            
        } catch (\Exception $e) {
            \Log::warning("Failed to send balasan notifications for komunikasi {$komunikasi->id}: " . $e->getMessage());
        }
    }

    private function sendNotificationToRecipient($recipient, Komunikasi $komunikasi)
    {
        // Implementation would depend on notification preferences and methods
        // Example: SMS for urgent messages, email for regular communication
    }

    private function verifyGuruAccessToKelas(Guru $guru, int $kelasId): bool
    {
        return DB::table('guru_kelas')
            ->where('guru_id', $guru->id)
            ->where('kelas_id', $kelasId)
            ->exists();
    }

    private function clearKomunikasiCache(Guru $guru)
    {
        // Clear related caches
        cache()->forget("guru_dashboard_{$guru->id}");
        cache()->forget("komunikasi_stats_{$guru->id}");
        $this->cache->clearDashboardCache($guru->lembaga_id);
    }
}
