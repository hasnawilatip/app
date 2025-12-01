<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        
        // Redirect based on user role
        // Check for superadmin first
        if ($user->hasRole('superadmin')) {
            return redirect()->route('admin.beranda');
        }
        
        // Check for regular admin
        if ($user->hasRole('admin')) {
            return redirect()->route('admin.beranda');
        }
        
        // Check for lembaga admin
        if ($user->hasRole('lembaga')) {
            $lembagaRole = $user->activeRoles()->where('role_name', 'lembaga')->first();
            if ($lembagaRole && $lembagaRole->lembaga_id) {
                return redirect()->route('lembaga.dashboard', ['lembaga' => $lembagaRole->lembaga_id]);
            }
        }
        
        if ($user->hasRole('admin_lembaga')) {
            $lembagaRole = $user->activeRoles()->where('role_name', 'admin_lembaga')->first();
            if ($lembagaRole && $lembagaRole->lembaga_id) {
                return redirect()->route('lembaga.dashboard', ['lembaga' => $lembagaRole->lembaga_id]);
            }
        }
        
        if ($user->hasRole('guru')) {
            return redirect()->route('guru.dashboard');
        }
        
        if ($user->hasRole('wali_murid')) {
            return redirect()->route('wali.dashboard');
        }
        
        if ($user->hasRole('wali')) {
            return redirect()->route('wali.dashboard');
        }
        
        if ($user->hasRole('siswa')) {
            return redirect()->route('siswa.dashboard');
        }
        
        // Default fallback view
        return view('home');
    }
}
