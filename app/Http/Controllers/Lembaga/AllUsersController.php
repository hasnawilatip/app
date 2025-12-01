<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Lembaga;
use Illuminate\Http\Request;

class AllUsersController extends Controller
{
    /**
     * Display unified view of all users (guru, siswa, wali)
     */
    public function index(Lembaga $lembaga, Request $request)
    {
        $query = User::whereHas('userRoles', function ($q) use ($lembaga) {
                $q->whereIn('role_name', ['guru', 'siswa', 'wali'])
                  ->where('lembaga_id', $lembaga->id);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('role'), function ($query) use ($request) {
                $query->whereHas('userRoles', function ($q) use ($request) {
                    $q->where('role_name', $request->role);
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status === 'active' ? 1 : 0);
            })
            ->with(['userRoles' => function($q) use ($lembaga) {
                $q->where('lembaga_id', $lembaga->id);
            }, 'siswa', 'waliMurid', 'guruProfile'])
            ->orderBy('name')
            ->paginate(20);

        // Statistics
        $stats = [
            'total_users' => User::whereHas('userRoles', function ($q) use ($lembaga) {
                $q->whereIn('role_name', ['guru', 'siswa', 'wali'])
                  ->where('lembaga_id', $lembaga->id);
            })->count(),
            'total_guru' => User::whereHas('userRoles', function ($q) use ($lembaga) {
                $q->where('role_name', 'guru')->where('lembaga_id', $lembaga->id);
            })->count(),
            'total_siswa' => User::whereHas('userRoles', function ($q) use ($lembaga) {
                $q->where('role_name', 'siswa')->where('lembaga_id', $lembaga->id);
            })->count(),
            'total_wali' => User::whereHas('userRoles', function ($q) use ($lembaga) {
                $q->where('role_name', 'wali')->where('lembaga_id', $lembaga->id);
            })->count(),
        ];

        return view('lembaga.users.all-users', compact('lembaga', 'query', 'stats'));
    }
}
