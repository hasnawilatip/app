<?php
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Siswa;

echo "=== CLEANUP ORPHAN FOTO FILES ===\n\n";

$fotoDir = storage_path('app/public/foto_siswa/');
$publicFotoDir = public_path('storage/foto_siswa/');

echo "1. Scanning files in storage directory...\n";
if (is_dir($fotoDir)) {
    $files = scandir($fotoDir);
    foreach ($files as $file) {
        if ($file != '.' && $file != '..' && $file != '.gitignore') {
            $filePath = 'foto_siswa/' . $file;
            
            // Check if any siswa has this file
            $siswa = Siswa::where('foto', $filePath)->first();
            
            if (!$siswa) {
                echo "ORPHAN FILE: $file (tidak ada siswa yang menggunakan)\n";
                // Uncomment to delete: unlink($fotoDir . $file);
            } else {
                echo "USED FILE: $file (digunakan siswa: {$siswa->nama})\n";
            }
        }
    }
}

echo "\n2. Checking siswa with foto but file not found...\n";
$siswaWithFoto = Siswa::whereNotNull('foto')->get();
foreach ($siswaWithFoto as $siswa) {
    $fullPath = storage_path('app/public/' . $siswa->foto);
    if (!file_exists($fullPath)) {
        echo "MISSING FILE: {$siswa->nama} has foto '{$siswa->foto}' but file not found\n";
    }
}

echo "\n=== END CLEANUP ===\n";
