<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;

class SettingsController extends Controller
{
    /**
     * Display system settings
     */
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
        
        return view('admin.settings.index', compact('profilYayasan', 'logo'));
    }

    /**
     * Update system settings
     */
    public function update(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:255',
            'nama_kepala' => 'nullable|string|max:255',
            'alamat' => 'nullable|string|max:500',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'npsn' => 'nullable|string|max:20',
            'nsm' => 'nullable|string|max:20',
            'status_sekolah' => 'nullable|in:Negeri,Swasta',
            'akreditasi' => 'nullable|in:A,B,C,Belum Terakreditasi',
            'tahun_berdiri' => 'nullable|integer|min:1900|max:2025',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg|max:2048'
        ]);
        
        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            $oldLogoPath = public_path('storage/logo.png');
            if (file_exists($oldLogoPath)) {
                unlink($oldLogoPath);
            }
            
            // Store new logo with fixed name
            $logoFile = $request->file('logo');
            $logoFile->storeAs('', 'logo.png', 'public');
        }
        
        // Update semua data di file .env
        $envPath = base_path('.env');
        $envContent = file_get_contents($envPath);
        
        $dataToUpdate = [
            'APP_NAME' => $request->app_name,
            'APP_NAMA_KEPALA' => $request->nama_kepala ?? '',
            'APP_ALAMAT' => $request->alamat ?? '',
            'APP_TELEPON' => $request->telepon ?? '',
            'APP_EMAIL' => $request->email ?? '',
            'APP_WEBSITE' => $request->website ?? '',
            'APP_NPSN' => $request->npsn ?? '',
            'APP_NSM' => $request->nsm ?? '',
            'APP_STATUS_SEKOLAH' => $request->status_sekolah ?? 'Swasta',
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
        Config::set('app.name', $request->app_name);
        Config::set('app.nama_kepala', $request->nama_kepala);
        Config::set('app.alamat', $request->alamat);
        
        return redirect()->route('admin.settings')
                        ->with([
                            'success' => 'Pengaturan sistem berhasil diperbarui! Nama aplikasi sekarang: ' . config('app.name'),
                            'updated_name' => $request->app_name
                        ]);
    }
}
