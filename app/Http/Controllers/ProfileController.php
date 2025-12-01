<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // Menampilkan daftar profil (Index Profil)
    public function index()
    {
        $profiles = Profile::all();
        return view('profile.index', compact('profiles'));
    }

    // Menampilkan form untuk membuat profil baru (Buat Profil)
    public function create()
    {
        return view('profile.formprofil');
    }

    // Menampilkan form untuk edit profil
    public function edit($id = null)
    {
        $profile = $id ? Profile::findOrFail($id) : Profile::first();
        return view('profile.formprofil', compact('profile'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nsm' => 'required',
            'npsn' => 'required',
            'namalembaga' => 'required',
            'email' => 'required|email',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'nohp' => 'required',
            'alamatlembaga' => 'required',
            'namakepala' => 'required',
            'alamatkepala' => 'required',
            'hpkepala' => 'required',
        ]);


        $data = $request->except(['_token', 'foto', 'cv']);

        // Handle foto upload
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('public/profiles');
            $data['foto'] = str_replace('public/', '', $fotoPath);
        }

        // Handle CV upload
        if ($request->hasFile('cv')) {
            $cvPath = $request->file('cv')->store('public/cvs');
            $data['cv'] = str_replace('public/', '', $cvPath);
        }

        // Cek apakah sudah ada data profil
        $profile = Profile::first();

        if ($profile) {
            // Update existing profile
            if ($request->hasFile('foto') && $profile->foto) {
                Storage::delete('public/' . $profile->foto);
            }
            if ($request->hasFile('cv') && $profile->cv) {
                Storage::delete('public/' . $profile->cv);
            }
            $profile->update($data);
        } else {
            // Create new profile
            Profile::create($data);
        }

        return redirect()->route('profile.index')->with('success', 'Profil berhasil disimpan!');
    }

    // Menampilkan detail profil
    public function show($id)
    {
        $profile = Profile::findOrFail($id);
        return view('profile.show', compact('profile'));
    }

    // Menghapus profil
    public function destroy($id)
    {
        $profile = Profile::findOrFail($id);
        
        // Hapus file foto jika ada
        if ($profile->foto) {
            Storage::delete('public/' . $profile->foto);
        }
        
        // Hapus file CV jika ada
        if ($profile->cv) {
            Storage::delete('public/' . $profile->cv);
        }
        
        $profile->delete();
        
        return redirect()->route('profile.index')->with('success', 'Profil berhasil dihapus!');
    }
}
