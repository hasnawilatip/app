<?php

require_once 'vendor/autoload.php';

use App\Models\Lembaga;
use App\Models\Kelas;
use Illuminate\Support\Facades\DB;

// Initialize Laravel
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== MEMBERSIHKAN KELAS YANG TIDAK SESUAI JENJANG ===\n\n";

try {
    DB::beginTransaction();
    
    // Lembaga MI (ID: 1) - hanya boleh kelas 1-6
    $lembagaMI = Lembaga::find(1);
    if ($lembagaMI) {
        echo "Membersihkan kelas untuk {$lembagaMI->nama}:\n";
        
        // Hapus atau nonaktifkan kelas yang tidak sesuai (kelas 7-9)
        $wrongClassesMI = Kelas::where('lembaga_id', 1)
            ->where(function($query) {
                $query->where('nama_kelas', 'REGEXP', '^[7-9]')
                      ->orWhere('tingkat', '>', 6)
                      ->orWhere('nama_kelas', '');
            })
            ->get();
            
        foreach ($wrongClassesMI as $kelas) {
            echo "  ❌ Menghapus kelas: {$kelas->nama_kelas} (Tingkat: {$kelas->tingkat}, ID: {$kelas->id})\n";
            $kelas->delete();
        }
    }
    
    echo "\n" . str_repeat("-", 50) . "\n";
    
    // Lembaga MTs (ID: 2) - hanya boleh kelas 7-9  
    $lembagaMTs = Lembaga::find(2);
    if ($lembagaMTs) {
        echo "Membersihkan kelas untuk {$lembagaMTs->nama}:\n";
        
        // Hapus kelas kosong saja
        $wrongClassesMTs = Kelas::where('lembaga_id', 2)
            ->where('nama_kelas', '')
            ->get();
            
        foreach ($wrongClassesMTs as $kelas) {
            echo "  ❌ Menghapus kelas kosong: (Tingkat: {$kelas->tingkat}, ID: {$kelas->id})\n";
            $kelas->delete();
        }
    }
    
    echo "\n" . str_repeat("-", 50) . "\n";
    
    // Lembaga MA (ID: 3) - hanya boleh kelas 10-12
    $lembagaMA = Lembaga::find(3);
    if ($lembagaMA) {
        echo "Membersihkan kelas untuk {$lembagaMA->nama}:\n";
        
        // Hapus kelas yang tidak sesuai (kelas 7-9) 
        $wrongClassesMA = Kelas::where('lembaga_id', 3)
            ->where(function($query) {
                $query->where('nama_kelas', 'REGEXP', '^[1-9][A-Z]?$') // Kelas 1-9
                      ->orWhere('tingkat', '<', 10)
                      ->orWhere('nama_kelas', '');
            })
            ->get();
            
        foreach ($wrongClassesMA as $kelas) {
            echo "  ❌ Menghapus kelas: {$kelas->nama_kelas} (Tingkat: {$kelas->tingkat}, ID: {$kelas->id})\n";
            $kelas->delete();
        }
    }
    
    echo "\n=== MEMBERSIHKAN SELESAI ===\n";
    echo "Data kelas sudah disesuaikan dengan jenjang masing-masing lembaga.\n";
    
    // Tampilkan kelas yang tersisa
    echo "\nKelas yang tersisa:\n";
    $allLembagas = Lembaga::all();
    foreach ($allLembagas as $lembaga) {
        $kelasList = Kelas::where('lembaga_id', $lembaga->id)
            ->where('nama_kelas', '!=', '')
            ->orderBy('nama_kelas')
            ->get();
            
        echo "\n{$lembaga->nama}:\n";
        foreach ($kelasList as $kelas) {
            echo "  ✅ {$kelas->nama_kelas} (Tingkat: {$kelas->tingkat})\n";
        }
    }
    
    DB::commit();
    
} catch (Exception $e) {
    DB::rollBack();
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
