<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class DebugEditController extends Controller
{
    public function debugEditForm($userId = null)
    {
        if (!$userId) {
            $userId = 230; // Default to existing user
        }
        
        try {
            $user = User::with('activeRoles.lembaga')->findOrFail($userId);
            
            $debugInfo = [
                'user_found' => true,
                'user_data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'nohp' => $user->nohp,
                    'jenis_kelamin' => $user->jenis_kelamin,
                    'tanggal_lahir' => $user->tanggal_lahir,
                    'alamat' => $user->alamat,
                    'status' => $user->status,
                ],
                'roles' => $user->activeRoles->map(function($role) {
                    return [
                        'role_name' => $role->role_name,
                        'lembaga' => $role->lembaga ? $role->lembaga->nama : 'Tidak ada'
                    ];
                }),
                'form_model_test' => 'Form::model() should populate with above data'
            ];
            
            return view('admin.debug.edit-form', compact('user', 'debugInfo'));
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'available_users' => User::select('id', 'name', 'email')->limit(5)->get()
            ]);
        }
    }
}
