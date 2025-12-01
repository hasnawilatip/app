<?php
// Script untuk memaksa sinkronisasi siswa ke buku induk

echo "Force Sync Siswa ke Buku Induk\n";
echo "==============================\n\n";

// Artisan commands untuk debug dan fix
echo "STEP 1: Debug dengan Artisan Tinker\n";
echo "===================================\n";
echo "php artisan tinker\n\n";

echo "// 1. Cek jumlah siswa vs buku induk\n";
echo "\\App\\Models\\Siswa::count();\n";
echo "\\App\\Models\\BukuInduk::count();\n\n";

echo "// 2. Cek siswa tanpa buku induk\n";
echo "\$missing = \\App\\Models\\Siswa::whereDoesntHave('bukuInduk')->get();\n";
echo "\$missing->count();\n";
echo "\$missing->pluck('nama', 'id');\n\n";

echo "// 3. Cek error saat create buku induk manual\n";
echo "\$siswa = \\App\\Models\\Siswa::whereDoesntHave('bukuInduk')->first();\n";
echo "if(\$siswa) {\n";
echo "    try {\n";
echo "        \\App\\Models\\Siswa::createBukuIndukForSiswa(\$siswa);\n";
echo "        echo 'Success!';\n";
echo "    } catch(\\Exception \$e) {\n";
echo "        echo 'Error: ' . \$e->getMessage();\n";
echo "    }\n";
echo "}\n\n";

echo "STEP 2: Manual Fix Script\n";
echo "=========================\n";
echo "// Jika ada error, coba create manual dengan data minimal:\n";
echo "\$siswa = \\App\\Models\\Siswa::whereDoesntHave('bukuInduk')->first();\n";
echo "if(\$siswa) {\n";
echo "    \\App\\Models\\BukuInduk::create([\n";
echo "        'siswa_id' => \$siswa->id,\n";
echo "        'nomor_induk' => 'BI/' . date('Y') . '/' . str_pad(\$siswa->id, 4, '0', STR_PAD_LEFT),\n";
echo "        'no_induk' => 'BI' . date('Y') . str_pad(\$siswa->id, 4, '0', STR_PAD_LEFT),\n";
echo "        'tahun_masuk' => date('Y'),\n";
echo "        'tanggal_masuk' => now(),\n";
echo "        'status_verifikasi' => 'pending'\n";
echo "    ]);\n";
echo "}\n\n";

echo "STEP 3: Bulk Fix All Missing\n";
echo "============================\n";
echo "// Fix semua siswa yang tidak punya buku induk:\n";
echo "\$siswaList = \\App\\Models\\Siswa::whereDoesntHave('bukuInduk')->get();\n";
echo "foreach(\$siswaList as \$siswa) {\n";
echo "    try {\n";
echo "        \\App\\Models\\BukuInduk::create([\n";
echo "            'siswa_id' => \$siswa->id,\n";
echo "            'nomor_induk' => 'BI/' . date('Y') . '/' . str_pad(\$siswa->id, 4, '0', STR_PAD_LEFT),\n";
echo "            'no_induk' => 'BI' . date('Y') . str_pad(\$siswa->id, 4, '0', STR_PAD_LEFT),\n";
echo "            'tahun_masuk' => \$siswa->created_at ? \$siswa->created_at->year : date('Y'),\n";
echo "            'tanggal_masuk' => \$siswa->created_at ?? now(),\n";
echo "            'status_verifikasi' => 'pending'\n";
echo "        ]);\n";
echo "        echo \"Created buku induk for {\$siswa->nama}\\n\";\n";
echo "    } catch(\\Exception \$e) {\n";
echo "        echo \"Error for {\$siswa->nama}: \" . \$e->getMessage() . \"\\n\";\n";
echo "    }\n";
echo "}\n\n";

echo "STEP 4: Verification\n";
echo "===================\n";
echo "// Cek lagi setelah fix:\n";
echo "\\App\\Models\\Siswa::whereDoesntHave('bukuInduk')->count(); // Should be 0\n";
echo "\\App\\Models\\BukuInduk::count(); // Should equal total siswa\n\n";

echo "INSTRUKSI:\n";
echo "==========\n";
echo "1. Jalankan: php artisan tinker\n";
echo "2. Copy-paste commands di atas satu per satu\n";
echo "3. Perhatikan error message jika ada\n";
echo "4. Setelah selesai, refresh halaman Buku Induk Siswa\n";
echo "5. Atau klik tombol 'Sync Siswa' yang sudah saya tambahkan\n\n";

echo "Jika masih bermasalah, kemungkinan:\n";
echo "1. Field required di BukuInduk table tidak ter-handle\n";
echo "2. Unique constraint conflict\n";
echo "3. Database permission issue\n";
echo "4. Model relationship error\n";
?>
