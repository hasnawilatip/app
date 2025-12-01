<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    /**
     * Display guru dashboard
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        
        // Get guru's lembaga using trait methods
        $lembaga = collect([]);
        $accessibleLembaga = collect([]);
        
        // Get lembaga data from user roles
        try {
            // Use dynamic method call to avoid IDE errors
            $lembaga = call_user_func([$user, 'getLembagaWithRoles']);
            $accessibleLembaga = call_user_func([$user, 'getAccessibleLembaga']);
        } catch (\Exception $e) {
            Log::warning('Error getting lembaga data: ' . $e->getMessage());
            $lembaga = collect([]);
            $accessibleLembaga = collect([]);
        }
        
        // Get statistics
        $statistics = [
            'user_name' => $user->name,
            'user_email' => $user->email,
            'total_lembaga' => $lembaga->count(),
            'accessible_lembaga' => $accessibleLembaga->count(),
            'total_kelas' => $this->getTotalKelas($user),
            'total_siswa' => $this->getTotalSiswa($user),
        ];
        
        return view('guru.dashboard', compact('lembaga', 'statistics'));
    }
    
    /**
     * Get total kelas for guru
     */
    private function getTotalKelas($user)
    {
        try {
            // Get kelas where guru is wali kelas or mengajar
            $kelasIds = \App\Models\Kelas::whereHas('lembaga', function($query) use ($user) {
                $query->whereIn('id', $user->getAccessibleLembaga()->pluck('id'));
            })->pluck('id');
            
            // Count kelas where guru teaches or is wali kelas
            $totalKelas = \App\Models\Kelas::where(function($query) use ($user, $kelasIds) {
                $query->where('wali_kelas', $user->id)
                      ->orWhereHas('jadwalPelajaran', function($subQuery) use ($user) {
                          $subQuery->whereHas('guru', function($guruQuery) use ($user) {
                              $guruQuery->where('user_id', $user->id);
                          });
                      });
            })->whereIn('id', $kelasIds)->count();
            
            return $totalKelas;
        } catch (\Exception $e) {
            Log::warning('Error getting total kelas for guru: ' . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Get total siswa for guru
     */
    private function getTotalSiswa($user)
    {
        try {
            // Get siswa from kelas where guru teaches or is wali kelas
            $totalSiswa = \App\Models\Siswa::whereHas('kelas', function($query) use ($user) {
                $query->where('wali_kelas', $user->id)
                      ->orWhereHas('jadwalPelajaran', function($subQuery) use ($user) {
                          $subQuery->whereHas('guru', function($guruQuery) use ($user) {
                              $guruQuery->where('user_id', $user->id);
                          });
                      });
            })->where('status_aktif', true)->count();
            
            return $totalSiswa;
        } catch (\Exception $e) {
            Log::warning('Error getting total siswa for guru: ' . $e->getMessage());
            return 0;
        }
    }
}
