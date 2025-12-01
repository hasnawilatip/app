<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserRole;
use App\Models\Lembaga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserAdminController extends Controller
{
    /**
     * Display a listing of lembaga admin users
     */
    public function index()
    {
        // Get users with admin lembaga role only
        $users = User::whereHas('userRoles', function($query) {
                $query->where('role_name', 'admin')
                      ->where('is_active', true);
            })
            ->with(['userRoles' => function($query) {
                $query->where('role_name', 'admin')
                      ->where('is_active', true)
                      ->with('lembaga');
            }])
            ->when(request('search'), function($query, $search) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(request('lembaga_id'), function($query, $lembagaId) {
                $query->whereHas('userRoles', function($q) use ($lembagaId) {
                    $q->where('lembaga_id', $lembagaId);
                });
            })
            ->orderBy('name')
            ->paginate(15);

        // Get lembaga list for filter
        $lembagas = Lembaga::where('is_active', true)->orderBy('nama')->get();

        return view('admin.users.admin.index', compact('users', 'lembagas'));
    }

    /**
     * Show the form for creating a new lembaga admin
     */
    public function create()
    {
        // Get lembaga that don't have admin yet or need additional admin
        $lembagas = Lembaga::where('is_active', true)->orderBy('nama')->get();
        
        return view('admin.users.admin.create', compact('lembagas'));
    }

    /**
     * Store a newly created lembaga admin
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'lembaga_id' => 'required|exists:lembaga,id',
        ]);

        DB::beginTransaction();
        
        try {
            // Create user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'phone' => $request->phone,
            ]);

            // Create admin role for the specified lembaga
            UserRole::create([
                'user_id' => $user->id,
                'role_name' => 'admin',
                'lembaga_id' => $request->lembaga_id,
                'is_active' => true,
            ]);

            DB::commit();
            
            return redirect()->route('admin.users.admin.admin-users.index')
                           ->with('success', 'Admin lembaga berhasil dibuat.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Gagal membuat admin lembaga: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified lembaga admin
     */
    public function show($id)
    {
        $user = User::whereHas('userRoles', function($query) {
                $query->where('role_name', 'admin')->where('is_active', true);
            })
            ->with(['userRoles' => function($query) {
                $query->where('role_name', 'admin')
                      ->where('is_active', true)
                      ->with('lembaga');
            }])
            ->findOrFail($id);

        return view('admin.users.admin.show', compact('user'));
    }

    /**
     * Show the form for editing the specified lembaga admin
     */
    public function edit($id)
    {
        $user = User::whereHas('userRoles', function($query) {
                $query->where('role_name', 'admin')->where('is_active', true);
            })
            ->with(['userRoles' => function($query) {
                $query->where('role_name', 'admin')
                      ->where('is_active', true)
                      ->with('lembaga');
            }])
            ->findOrFail($id);

        $lembagas = Lembaga::where('is_active', true)->orderBy('nama')->get();

        return view('admin.users.admin.edit', compact('user', 'lembagas'));
    }

    /**
     * Update the specified lembaga admin
     */
    public function update(Request $request, $id)
    {
        $user = User::whereHas('userRoles', function($query) {
                $query->where('role_name', 'admin')->where('is_active', true);
            })
            ->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'lembaga_id' => 'required|exists:lembaga,id',
        ]);

        DB::beginTransaction();
        
        try {
            // Update user basic info
            $data = [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
            ];

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            $user->update($data);

            // Update lembaga assignment if changed
            $currentRole = $user->userRoles->where('role_name', 'admin')->where('is_active', true)->first();
            if ($currentRole && $currentRole->lembaga_id != $request->lembaga_id) {
                // Deactivate current role
                $currentRole->update(['is_active' => false]);
                
                // Create new role for new lembaga
                UserRole::create([
                    'user_id' => $user->id,
                    'role_name' => 'admin',
                    'lembaga_id' => $request->lembaga_id,
                    'is_active' => true,
                ]);
            }

            DB::commit();
            
            return redirect()->route('admin.users.admin.admin-users.index')
                           ->with('success', 'Admin lembaga berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Gagal memperbarui admin lembaga: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified lembaga admin
     */
    public function destroy($id)
    {
        $user = User::whereHas('userRoles', function($query) {
                $query->where('role_name', 'admin')->where('is_active', true);
            })
            ->findOrFail($id);

        DB::beginTransaction();
        
        try {
            // Deactivate admin roles
            UserRole::where('user_id', $user->id)
                   ->where('role_name', 'admin')
                   ->update(['is_active' => false]);
            
            // If user has no active roles in any capacity, delete the user
            $activeRoles = UserRole::where('user_id', $user->id)
                                 ->where('is_active', true)
                                 ->count();
            
            if ($activeRoles === 0) {
                $user->delete();
            }

            DB::commit();
            
            return redirect()->route('admin.users.admin.admin-users.index')
                           ->with('success', 'Admin lembaga berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Gagal menghapus admin lembaga: ' . $e->getMessage()]);
        }
    }

    /**
     * Toggle admin status
     */
    public function toggleStatus($id)
    {
        $user = User::whereHas('userRoles', function($query) {
                $query->where('role_name', 'admin');
            })
            ->findOrFail($id);

        $adminRole = UserRole::where('user_id', $user->id)
                           ->where('role_name', 'admin')
                           ->first();

        if ($adminRole) {
            $adminRole->update(['is_active' => !$adminRole->is_active]);
            
            $status = $adminRole->is_active ? 'diaktifkan' : 'dinonaktifkan';
            return redirect()->route('admin.users.admin.admin-users.index')
                           ->with('success', "Admin lembaga berhasil {$status}.");
        }

        return redirect()->route('admin.users.admin.admin-users.index')
                       ->with('error', 'Admin role tidak ditemukan.');
    }
}
