<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $lembagaId = $request->current_lembaga_id ?? auth()->user()->lembaga_id;
        $lembaga = Lembaga::with(['yayasan'])->findOrFail($lembagaId);

        return view('lembaga.reports.index', compact('lembaga'));
    }

    public function akademik(Request $request)
    {
        $lembagaId = $request->current_lembaga_id ?? auth()->user()->lembaga_id;
        $lembaga = Lembaga::with(['yayasan'])->findOrFail($lembagaId);

        // Statistics for academic report
        $stats = [
            'total_guru' => \DB::table('guru')->where('lembaga_id', $lembagaId)->where('status', true)->count(),
            'total_kelas' => \DB::table('kelas')->where('lembaga_id', $lembagaId)->where('status', true)->count(),
            'total_siswa' => \DB::table('siswas')->whereIn('kelas', function($query) use ($lembagaId) {
                $query->select('nama')->from('kelas')->where('lembaga_id', $lembagaId);
            })->where('status_aktif', true)->count(),
            'total_mata_pelajaran' => \DB::table('mata_pelajarans')->where('lembaga_id', $lembagaId)->where('status', true)->count(),
        ];

        return view('lembaga.reports.akademik', compact('lembaga', 'stats'));
    }

    public function keuangan(Request $request)
    {
        $lembagaId = $request->current_lembaga_id ?? auth()->user()->lembaga_id;
        $lembaga = Lembaga::with(['yayasan'])->findOrFail($lembagaId);

        // Basic financial stats
        $stats = [
            'total_spp' => \DB::table('spp')->where('lembaga_id', $lembagaId)->sum('nominal'),
            'total_tagihan' => \DB::table('tagihans')->sum('jumlah_tagihan'),
            'total_pembayaran' => \DB::table('pembayarans')->sum('jumlah_bayar'),
            'total_biaya' => \DB::table('biaya')->where('lembaga_id', $lembagaId)->sum('nominal'),
        ];

        return view('lembaga.reports.keuangan', compact('lembaga', 'stats'));
    }

    public function siswa(Request $request)
    {
        $lembagaId = $request->current_lembaga_id ?? auth()->user()->lembaga_id;
        $lembaga = Lembaga::with(['yayasan'])->findOrFail($lembagaId);

        // Student statistics by class
        $kelasStats = \DB::table('kelas')
            ->select('kelas.nama', \DB::raw('COUNT(siswas.id) as jumlah_siswa'))
            ->leftJoin('siswas', 'kelas.nama', '=', 'siswas.kelas')
            ->where('kelas.lembaga_id', $lembagaId)
            ->where('kelas.status', true)
            ->where('siswas.status_aktif', true)
            ->groupBy('kelas.id', 'kelas.nama')
            ->get()
            ->map(function($item) {
                return [
                    'nama' => $item->nama,
                    'jumlah_siswa' => $item->jumlah_siswa
                ];
            });

        return view('lembaga.reports.siswa', compact('lembaga', 'kelasStats'));
    }

    public function kehadiran(Request $request)
    {
        $lembagaId = $request->current_lembaga_id ?? auth()->user()->lembaga_id;
        $lembaga = Lembaga::with(['yayasan'])->findOrFail($lembagaId);

        // Get attendance statistics
        $stats = [
            'total_siswa' => \DB::table('siswas')->whereIn('kelas', function($query) use ($lembagaId) {
                $query->select('nama')->from('kelas')->where('lembaga_id', $lembagaId);
            })->where('status_aktif', true)->count(),
            'total_kelas' => \DB::table('kelas')->where('lembaga_id', $lembagaId)->where('status', true)->count(),
            'hadir_hari_ini' => \DB::table('absensi')->whereDate('tanggal', today())->where('status', 'hadir')->count(),
            'tidak_hadir_hari_ini' => \DB::table('absensi')->whereDate('tanggal', today())->where('status', '!=', 'hadir')->count(),
        ];

        // Get attendance data by class for this month
        $attendanceByClass = \DB::table('kelas')
            ->select(
                'kelas.nama',
                \DB::raw('COUNT(DISTINCT siswas.id) as total_siswa'),
                \DB::raw('COUNT(CASE WHEN absensi.status = "hadir" THEN 1 END) as total_hadir'),
                \DB::raw('COUNT(CASE WHEN absensi.status = "tidak_hadir" THEN 1 END) as total_tidak_hadir'),
                \DB::raw('COUNT(CASE WHEN absensi.status = "sakit" THEN 1 END) as total_sakit'),
                \DB::raw('COUNT(CASE WHEN absensi.status = "izin" THEN 1 END) as total_izin')
            )
            ->leftJoin('siswas', 'kelas.nama', '=', 'siswas.kelas')
            ->leftJoin('absensi', function($join) {
                $join->on('siswas.id', '=', 'absensi.siswa_id')
                     ->whereMonth('absensi.tanggal', date('m'))
                     ->whereYear('absensi.tanggal', date('Y'));
            })
            ->where('kelas.lembaga_id', $lembagaId)
            ->where('kelas.status', true)
            ->where('siswas.status_aktif', true)
            ->groupBy('kelas.id', 'kelas.nama')
            ->get();

        // Get recent attendance records
        $recentAttendance = \DB::table('absensi')
            ->join('siswas', 'absensi.siswa_id', '=', 'siswas.id')
            ->join('kelas', 'siswas.kelas', '=', 'kelas.nama')
            ->select('absensi.*', 'siswas.nama as siswa_nama', 'siswas.kelas')
            ->where('kelas.lembaga_id', $lembagaId)
            ->orderBy('absensi.tanggal', 'desc')
            ->orderBy('absensi.created_at', 'desc')
            ->take(50)
            ->get();

        return view('lembaga.reports.kehadiran', compact('lembaga', 'stats', 'attendanceByClass', 'recentAttendance'));
    }
}
