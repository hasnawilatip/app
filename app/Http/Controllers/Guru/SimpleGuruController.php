<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SimpleGuruController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $user = Auth::user();
        
        // Sample statistics data for guru dashboard
        $statistics = [
            'total_kelas' => 5,
            'total_siswa' => 125,
            'total_mapel' => 3,
            'jadwal_hari_ini' => 4
        ];
        
        // Sample jadwal data for count() function in view
        $jadwal_hari_ini = [
            ['waktu' => '08:00', 'mata_pelajaran' => 'Matematika', 'kelas' => 'X IPA 1', 'ruangan' => 'R.101'],
            ['waktu' => '10:00', 'mata_pelajaran' => 'Bahasa Indonesia', 'kelas' => 'X IPA 2', 'ruangan' => 'R.102'],
            ['waktu' => '13:00', 'mata_pelajaran' => 'IPA', 'kelas' => 'X IPS 1', 'ruangan' => 'Lab IPA'],
            ['waktu' => '15:00', 'mata_pelajaran' => 'Bahasa Inggris', 'kelas' => 'X IPS 2', 'ruangan' => 'R.103']
        ];
        
        // Sample tugas data for the view
        $tugas_terbaru = [
            ['judul' => 'Tugas Matematika Bab 1', 'kelas' => 'X IPA 1', 'deadline' => '2025-08-15', 'status' => 'Aktif'],
            ['judul' => 'Essay Bahasa Indonesia', 'kelas' => 'X IPA 2', 'deadline' => '2025-08-12', 'status' => 'Aktif'],
            ['judul' => 'Praktikum IPA', 'kelas' => 'X IPS 1', 'deadline' => '2025-08-10', 'status' => 'Selesai']
        ];
        
        return response()->view('guru.dashboard-clean', compact('user', 'statistics', 'jadwal_hari_ini', 'tugas_terbaru'));
    }

    public function index()
    {
        return $this->dashboard();
    }
}