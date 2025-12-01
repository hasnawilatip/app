<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $lembagaId = $request->current_lembaga_id ?? auth()->user()->lembaga_id;
        $lembaga = Lembaga::with(['yayasan'])->findOrFail($lembagaId);
        
        return view('lembaga.profile.edit', compact('lembaga'));
    }

    public function update(Request $request)
    {
        $lembagaId = $request->current_lembaga_id ?? auth()->user()->lembaga_id;
        $lembaga = Lembaga::findOrFail($lembagaId);

        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:500',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'kepala_sekolah' => 'nullable|string|max:255',
            'npsn' => 'nullable|string|size:8|regex:/^[0-9]{8}$/',
            'nsm' => 'nullable|string|size:12|regex:/^[0-9]{12}$/',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only([
            'nama', 'alamat', 'phone', 'email', 'kepala_sekolah', 'npsn', 'nsm'
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($lembaga->logo && Storage::exists('public/' . $lembaga->logo)) {
                Storage::delete('public/' . $lembaga->logo);
            }

            // Store new logo
            $logoPath = $request->file('logo')->store('lembaga/logos', 'public');
            $data['logo'] = $logoPath;
        }

        $lembaga->update($data);

        return redirect()
            ->route('lembaga.profile.edit', ['lembaga' => $lembaga->id])
            ->with('success', 'Profile lembaga berhasil diperbarui.');
    }
}
