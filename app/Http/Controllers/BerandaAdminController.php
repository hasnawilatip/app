<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BerandaAdminController extends Controller
{
    public function index()
{
    return view('admin.beranda_index');
}

    // Dashboard untuk admin lembaga
    public function dashboard($lembaga)
    {
        $lembagaModel = \App\Models\Lembaga::findOrFail($lembaga);
        
        // Get statistics for this lembaga
        $stats = [
            'total_guru' => DB::table('users')
                ->join('user_roles', 'users.id', '=', 'user_roles.user_id')
                ->where('user_roles.role_name', 'guru')
                ->where('users.lembaga_id', $lembaga)
                ->where('users.status', 1)
                ->count(),
            'total_kelas' => DB::table('kelas')
                ->where('lembaga_id', $lembaga)
                ->where('status', true)
                ->count(),
            'total_siswa' => DB::table('siswas')
                ->join('kelas', 'siswas.kelas_id', '=', 'kelas.id')
                ->where('kelas.lembaga_id', $lembaga)
                ->where('siswas.status_aktif', 1)
                ->count(),
            'total_mata_pelajaran' => DB::table('mata_pelajarans')
                ->where('lembaga_id', $lembaga)
                ->where('status', true)
                ->count(),
            'total_wali_murid' => DB::table('wali_murids')
                ->where('lembaga_id', $lembaga)
                ->where('status', 1)
                ->count(),
            'total_jurusan' => DB::table('jurusan')
                ->where('lembaga_id', $lembaga)
                ->where('status', true)
                ->count()
        ];
        
        return view('admin.lembaga_dashboard', [
            'lembaga' => $lembagaModel,
            'stats' => $stats
        ]);
    }

}
