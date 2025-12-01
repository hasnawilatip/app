<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use App\Models\Siswa;
use App\Models\Pembayaran;
use App\Models\User;
use App\Traits\HasFormatRupiah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanKonsolidasiController extends Controller
{
    use HasFormatRupiah;
    
    /**
     * Display consolidated reports
     */
    public function index()
    {
        // Count total active lembaga
        $totalLembaga = Lembaga::active()->count();
        
        // Count total siswa - using the correct table name and column
        $totalSiswa = Siswa::where('status_aktif', true)->count();
        
        // Calculate total payments/pendapatan - using correct column name
        $totalPendapatan = Pembayaran::where('status', 'confirmed')
            ->sum('jumlah_bayar');
            
        // Get lembaga data for chart
        $lembagaData = Lembaga::active()->with('yayasan')->get();
        
        // Get data for distribution chart
        $lembagaByJenis = Lembaga::active()
            ->select('jenis', DB::raw('count(*) as total'))
            ->groupBy('jenis')
            ->get();
            
        return view('admin.reports.konsolidasi', compact(
            'totalLembaga', 
            'totalSiswa', 
            'totalPendapatan',
            'lembagaData',
            'lembagaByJenis'
        ));
    }

    /**
     * Financial consolidated report
     */
    public function keuangan()
    {
        // Calculate total confirmed payments (pendapatan) - using correct column names
        $totalPendapatan = Pembayaran::where('status', 'confirmed')
            ->sum('jumlah_bayar');

        // Get per-lembaga breakdown - using correct column names
        $pendapatanPerLembaga = Pembayaran::join('tagihans', 'pembayarans.tagihan_id', '=', 'tagihans.id')
            ->join('siswas', 'tagihans.siswa_id', '=', 'siswas.id')
            ->join('users', 'siswas.user_id', '=', 'users.id')
            ->join('lembaga', 'users.lembaga_id', '=', 'lembaga.id')
            ->where('pembayarans.status', 'confirmed')
            ->select('lembaga.nama', DB::raw('SUM(pembayarans.jumlah_bayar) as total'))
            ->groupBy('lembaga.nama')
            ->get();
            
        // Calculate saldo (we'll need actual pengeluaran data from a proper table)
        // For now, we'll calculate from pembayaran
        $totalPengeluaran = 0; // This should come from actual pengeluaran table
        $saldo = $totalPendapatan - $totalPengeluaran;
            
        return view('admin.reports.keuangan', compact(
            'totalPendapatan',
            'totalPengeluaran',
            'saldo',
            'pendapatanPerLembaga'
        ));
    }

    /**
     * Academic consolidated report
     */
    public function akademik()
    {
        // Get total active students
        $totalSiswa = Siswa::where('status_aktif', true)->count();
        
        // Get student data by gender
        $siswaByGender = Siswa::where('status_aktif', true)
            ->select('jenis_kelamin', DB::raw('count(*) as total'))
            ->groupBy('jenis_kelamin')
            ->get();
            
        // Get student data by institution
        $siswaPerLembaga = Siswa::join('users', 'siswas.user_id', '=', 'users.id')
            ->join('lembaga', 'users.lembaga_id', '=', 'lembaga.id')
            ->where('siswas.status_aktif', true)
            ->select('lembaga.nama', DB::raw('count(*) as total'))
            ->groupBy('lembaga.nama')
            ->get();
            
        // For demo purposes - simulate attendance and grade averages
        // In a real application, this would come from actual attendance and grade tables
        $kehadiranRataRata = 95.7; // This would come from an attendance calculation
        $nilaiRataRata = 85.3;     // This would come from a grades calculation
            
        return view('admin.reports.akademik', compact(
            'totalSiswa',
            'kehadiranRataRata',
            'nilaiRataRata', 
            'siswaByGender', 
            'siswaPerLembaga'
        ));
    }
}
