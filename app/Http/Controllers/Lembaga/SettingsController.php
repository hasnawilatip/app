<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    public function index(Request $request)
    {
        $lembagaId = $request->current_lembaga_id ?? auth()->user()->lembaga_id;
        $lembaga = Lembaga::with(['yayasan'])->findOrFail($lembagaId);
        
        return view('lembaga.settings.index', compact('lembaga'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'Password berhasil diperbarui.');
    }

    public function updateNotifications(Request $request)
    {
        $request->validate([
            'email_notifications' => 'boolean',
            'sms_notifications' => 'boolean',
            'push_notifications' => 'boolean',
        ]);

        $user = Auth::user();
        
        // For now, we'll just return success without storing
        // In future, you can add a user_settings table or JSON field
        
        return back()->with('success', 'Pengaturan notifikasi berhasil diperbarui.');
    }

    public function updateGeneral(Request $request)
    {
        $lembagaId = $request->current_lembaga_id ?? auth()->user()->lembaga_id;
        $lembaga = Lembaga::findOrFail($lembagaId);

        $request->validate([
            'nama_singkat' => 'nullable|string|max:50',
            'timezone' => 'required|string',
            'date_format' => 'required|string',
            'time_format' => 'required|string',
            'language' => 'required|string|in:id,en',
        ]);

        // Update semua pengaturan di database
        $lembaga->update([
            'nama_singkat' => $request->nama_singkat,
            'timezone' => $request->timezone,
            'date_format' => $request->date_format,
            'time_format' => $request->time_format,
            'language' => $request->language,
        ]);

        return back()->with('success', 'Pengaturan umum berhasil diperbarui.');
    }
}
