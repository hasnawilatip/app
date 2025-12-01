<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;

class SettingsController extends Controller
{
    // Tampilkan halaman pengaturan profil yayasan
    public function index()
    {
        // Data profil yayasan dari config dan storage
        $profilYayasan = [
            'nama_yayasan' => Config::get('app.name', 'Nama Yayasan'),
            'nama_kepala' => Config::get('app.nama_kepala', 'Nama Kepala Yayasan'),
            'alamat' => Config::get('app.alamat', 'Alamat Yayasan'),
            'telepon' => Config::get('app.telepon', ''),
            'email' => Config::get('app.email', ''),
            'website' => Config::get('app.website', ''),
            'npsn' => Config::get('app.npsn', ''),
            'nsm' => Config::get('app.nsm', ''),
            'status_sekolah' => Config::get('app.status_sekolah', 'Swasta'),
            'akreditasi' => Config::get('app.akreditasi', ''),
            'tahun_berdiri' => Config::get('app.tahun_berdiri', ''),
        ];
        
        $logo = file_exists(public_path('storage/logo.png')) ? asset('storage/logo.png') : asset('sneat/assets/img/favicon/favicon.ico');
        
        return view('settings.index', compact('profilYayasan', 'logo'));
    }

    // Update profil yayasan lengkap
    public function updateProfilYayasan(Request $request)
    {
        $request->validate([
            'nama_yayasan' => 'required|string|max:255',
            'nama_kepala' => 'required|string|max:255',
            'alamat' => 'required|string|max:500',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'npsn' => 'nullable|string|max:20',
            'nsm' => 'nullable|string|max:20',
            'status_sekolah' => 'required|in:Negeri,Swasta',
            'akreditasi' => 'nullable|in:A,B,C,Belum Terakreditasi',
            'tahun_berdiri' => 'nullable|integer|min:1900|max:2025',
        ]);
        
        // Update semua data di file .env
        $envPath = base_path('.env');
        $envContent = file_get_contents($envPath);
        
        $dataToUpdate = [
            'APP_NAME' => $request->nama_yayasan,
            'APP_NAMA_KEPALA' => $request->nama_kepala,
            'APP_ALAMAT' => $request->alamat,
            'APP_TELEPON' => $request->telepon ?? '',
            'APP_EMAIL' => $request->email ?? '',
            'APP_WEBSITE' => $request->website ?? '',
            'APP_NPSN' => $request->npsn ?? '',
            'APP_NSM' => $request->nsm ?? '',
            'APP_STATUS_SEKOLAH' => $request->status_sekolah,
            'APP_AKREDITASI' => $request->akreditasi ?? '',
            'APP_TAHUN_BERDIRI' => $request->tahun_berdiri ?? '',
        ];
        
        foreach ($dataToUpdate as $key => $value) {
            if (preg_match('/^' . preg_quote($key, '/') . '=.*$/m', $envContent)) {
                $envContent = preg_replace('/^' . preg_quote($key, '/') . '=.*$/m', $key . '="' . $value . '"', $envContent);
            } else {
                $envContent = $key . '="' . $value . '"' . "\n" . $envContent;
            }
        }
        
        file_put_contents($envPath, $envContent);
        
        // Clear all relevant caches agar perubahan langsung terlihat
        Artisan::call('config:clear');
        Artisan::call('cache:clear');
        Artisan::call('view:clear');
        
        // Force config reload
        Config::set('app.name', $request->nama_yayasan);
        Config::set('app.nama_kepala', $request->nama_kepala);
        Config::set('app.alamat', $request->alamat);
        
        return back()->with([
            'success' => 'Profil yayasan berhasil diupdate! Nama aplikasi sekarang: ' . config('app.name'),
            'updated_name' => $request->nama_yayasan
        ]);
    }

    // Update nama sekolah (kept for backward compatibility)
    public function updateSchoolName(Request $request)
    {
        $request->validate(['school_name' => 'required|string|max:255']);
        
        // Update APP_NAME di file .env
        $envPath = base_path('.env');
        $envContent = file_get_contents($envPath);
        
        // Replace atau tambah APP_NAME
        if (preg_match('/^APP_NAME=.*$/m', $envContent)) {
            $envContent = preg_replace('/^APP_NAME=.*$/m', 'APP_NAME="' . $request->school_name . '"', $envContent);
        } else {
            $envContent = "APP_NAME=\"" . $request->school_name . "\"\n" . $envContent;
        }
        
        file_put_contents($envPath, $envContent);
        
        // Clear all relevant caches agar perubahan langsung terlihat
        Artisan::call('config:clear');
        Artisan::call('cache:clear');
        
        // Force config reload
        Config::set('app.name', $request->school_name);
        
        return back()->with([
            'success' => 'Nama sekolah berhasil diupdate! Nama aplikasi sekarang: ' . config('app.name'),
            'updated_name' => $request->school_name
        ]);
    }

    // Upload logo sekolah
    public function uploadLogo(Request $request)
    {
        $request->validate(['logo' => 'required|image|mimes:png,jpg,jpeg|max:2048']);
        $path = $request->file('logo')->storeAs('public', 'logo.png');
        return back()->with('success', 'Logo berhasil diupload');
    }

    // Backup database
    public function backupDatabase()
    {
        $filename = 'backup_' . date('Ymd_His') . '.sql';
        $path = storage_path('app/public/' . $filename);
        // Jalankan perintah backup database
        $db = config('database.connections.mysql');
        $command = sprintf(
            'mysqldump -u%s -p%s %s > %s',
            $db['username'],
            $db['password'],
            $db['database'],
            $path
        );
        exec($command);
        return response()->download($path);
    }
}
