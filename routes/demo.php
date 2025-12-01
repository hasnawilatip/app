<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

Route::get('/create-guru-demo', function() {
    return view('create-guru-demo');
});

Route::post('/create-guru-demo', function(Request $request) {
    try {
        // Hapus user lama jika ada
        DB::table('users')->where('email', $request->email)->delete();
        
        // Insert user baru langsung ke database
        DB::table('users')->insert([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ]);
        
        return redirect('/create-guru-demo')->with('success', 'User guru berhasil dibuat! Email: ' . $request->email . ' | Password: ' . $request->password);
        
    } catch (\Exception $e) {
        return redirect('/create-guru-demo')->with('error', 'Error: ' . $e->getMessage());
    }
});

// Manual test routes
Route::get('/test-guru-login', function() {
    return view('test-guru-login');
});

Route::post('/manual-create-guru', function(Request $request) {
    try {
        // Hapus user lama jika ada
        DB::table('users')->where('email', $request->email)->delete();
        
        // Insert user baru
        DB::table('users')->insert([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ]);
        
        return redirect('/test-guru-login')->with('success', 'User berhasil dibuat: ' . $request->email . ' / ' . $request->password);
        
    } catch (\Exception $e) {
        return redirect('/test-guru-login')->with('error', 'Error: ' . $e->getMessage());
    }
});

Route::post('/manual-login-test', function(Request $request) {
    try {
        // Test manual login
        $credentials = $request->only('email', 'password');
        
        if (Auth::attempt($credentials)) {
            return redirect('/test-guru-login')->with('success', 'Login berhasil! User: ' . auth()->user()->name);
        } else {
            return redirect('/test-guru-login')->with('error', 'Login gagal! Periksa email dan password.');
        }
        
    } catch (\Exception $e) {
        return redirect('/test-guru-login')->with('error', 'Error: ' . $e->getMessage());
    }
});
