<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserStoreRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Models\User;
use App\Models\UserRole;
use App\Models\Lembaga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UserManagementController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = User::with(['userRoles.lembaga']);
        
        // Search functionality
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('nohp', 'like', "%{$search}%");
            });
        }
        
        // Filter by role
        if ($request->filled('role')) {
            $query->whereHas('userRoles', function($q) use ($request) {
                $q->where('role_name', $request->role);
            });
        }
        
        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }
        
        // Filter by lembaga
        if ($request->filled('lembaga_id')) {
            $query->whereHas('userRoles', function($q) use ($request) {
                $q->where('lembaga_id', $request->lembaga_id);
            });
        }
        
        $users = $query->orderBy('created_at', 'desc')->paginate(15);
        $users->appends($request->all());
        
        // Data untuk filter dropdown
        $lembagaList = \App\Models\Lembaga::where('status', true)
                                         ->orderBy('nama')
                                         ->get();
        
        return view('admin.users.index', compact('users', 'lembagaList'));
    }

    /**
     * Assign role to user
     */
    public function assignRole(Request $request, User $user)
    {
        Log::info('assignRole method called', [
            'user_id' => $user->id,
            'request_data' => $request->all(),
            'request_method' => $request->method(),
            'request_url' => $request->url(),
            'route_name' => $request->route()->getName(),
            'headers' => $request->headers->all(),
        ]);
        
        // Log setiap tahap validasi
        Log::info('Starting validation for assignRole');
        
        $rules = [
            'role_name' => 'required|in:admin,admin_lembaga,guru,wali_murid'
        ];

        // Only require lembaga_id for non-admin roles
        if ($request->role_name !== 'admin') {
            $rules['lembaga_id'] = 'required|exists:lembaga,id';
        }

        $validated = $request->validate($rules, [
            'role_name.required' => 'Role wajib dipilih',
            'role_name.in' => 'Role yang dipilih tidak valid',
            'lembaga_id.required' => 'Lembaga wajib dipilih untuk role ini',
            'lembaga_id.exists' => 'Lembaga yang dipilih tidak valid'
        ]);

        try {
            $user->assignRole($validated['role_name'], $request->lembaga_id);

            if ($request->wantsJson()) {
                return response()->json(['message' => 'Role berhasil ditambahkan']);
            }

            return redirect()->back()->with('success', 'Role berhasil ditambahkan');
        } catch (\Exception $e) {
            Log::error('Assign Role Error', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            if ($request->wantsJson()) {
                return response()->json(['error' => 'Gagal menambahkan role: ' . $e->getMessage()], 422);
            }

            return redirect()->back()->with('error', 'Gagal menambahkan role: ' . $e->getMessage());
        }
    }

    /**
     * Remove role from user
     */
    public function removeRole(Request $request, User $user)
    {
        $request->validate([
            'role_name' => 'required|string',
            'lembaga_id' => 'nullable'
        ]);

        $user->removeRole($request->role_name, $request->lembaga_id);

        return response()->json(['message' => 'Role berhasil dihapus']);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $lembaga = Lembaga::orderBy('nama')->get();
        return view('admin.users.create', compact('lembaga'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  UserStoreRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(UserStoreRequest $request)
    {
        try {
            $validated = $request->validated();
            $validated['password'] = bcrypt($validated['password']);
            $validated['email_verified_at'] = now();
            
            $user = User::create($validated);
            
            // Assign initial role if provided
            if (!empty($validated['initial_role'])) {
                $lembagaId = ($validated['initial_role'] === 'admin') ? null : $validated['lembaga_id'];
                $user->assignRole($validated['initial_role'], $lembagaId);
            }
            
            return redirect()->route('admin.users.index')
                ->with('success', 'User berhasil dibuat');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal membuat user: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $user = User::with('userRoles.lembaga')->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = User::with('activeRoles.lembaga')->findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  UserUpdateRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UserUpdateRequest $request, $id)
    {
        $user = User::findOrFail($id);
        
        try {
            $validated = $request->validated();
            
            if (!empty($validated['password'])) {
                $validated['password'] = bcrypt($validated['password']);
            } else {
                unset($validated['password']);
            }
            
            $user->update($validated);
            
            return redirect()->route('admin.users.index')
                ->with('success', 'User berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui user: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            // Log untuk debugging
            Log::info('UserManagement Destroy - User ID: ' . $id);
            Log::info('UserManagement Destroy - Request method: ' . request()->method());
            Log::info('UserManagement Destroy - Request data: ', request()->all());
            
            $user = User::findOrFail($id);
            
            // Prevent deleting the super admin account (ID 1) or any superadmin role
            if ($id == 1 || $user->userRoles()->where('role_name', 'superadmin')->exists()) {
                Log::warning('Attempted to delete super admin user: ' . $user->name);
                
                if (request()->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Tidak dapat menghapus akun Super Admin'
                    ], 403);
                }
                
                return redirect()->route('admin.users.index')
                    ->with('error', 'Tidak dapat menghapus akun Super Admin');
            }
            
            Log::info('Deleting user: ' . $user->name . ' (ID: ' . $user->id . ')');
            
            // Remove all user roles before deleting
            $roleCount = $user->userRoles()->count();
            $user->userRoles()->delete();
            
            // Delete the user
            $userName = $user->name;
            $user->delete();
            
            Log::info('User deleted successfully: ' . $userName . ', Roles removed: ' . $roleCount);
            
            if (request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "User '{$userName}' berhasil dihapus"
                ]);
            }
            
            return redirect()->route('admin.users.index')
                ->with('success', "User '{$userName}' berhasil dihapus");
                
        } catch (\Exception $e) {
            Log::error('Error deleting user: ' . $e->getMessage());
            
            if (request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat menghapus user: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->route('admin.users.index')
                ->with('error', 'Terjadi kesalahan saat menghapus user: ' . $e->getMessage());
        }
    }
    
    /**
     * Toggle user status
     */
    public function toggleStatus(Request $request, User $user)
    {
        $user->update(['status' => !$user->status]);
        
        $status = $user->status ? 'diaktifkan' : 'dinonaktifkan';
        
        if ($request->wantsJson()) {
            return response()->json([
                'message' => "User berhasil {$status}",
                'status' => $user->status
            ]);
        }
        
        return redirect()->back()->with('success', "User berhasil {$status}");
    }
    
    /**
     * Bulk actions for users
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id'
        ]);
        
        $userIds = array_filter($request->user_ids, function($id) {
            return $id != 1; // Protect super admin
        });
        
        if (empty($userIds)) {
            return redirect()->back()->with('error', 'Tidak ada user yang dapat diproses');
        }
        
        switch ($request->action) {
            case 'activate':
                User::whereIn('id', $userIds)->update(['status' => true]);
                $message = 'User berhasil diaktifkan';
                break;
            case 'deactivate':
                User::whereIn('id', $userIds)->update(['status' => false]);
                $message = 'User berhasil dinonaktifkan';
                break;
            case 'delete':
                // Remove roles first
                \App\Models\UserRole::whereIn('user_id', $userIds)->delete();
                User::whereIn('id', $userIds)->delete();
                $message = 'User berhasil dihapus';
                break;
        }
        
        return redirect()->back()->with('success', $message);
    }
    
    /**
     * Export users to Excel
     */
    public function export(Request $request)
    {
        $query = User::with(['activeRoles.lembaga']);
        
        // Apply same filters as index
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('role')) {
            $query->whereHas('activeRoles', function($q) use ($request) {
                $q->where('role_name', $request->role);
            });
        }
        
        $users = $query->get();
        
        $filename = 'users_export_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];
        
        $callback = function() use ($users) {
            $file = fopen('php://output', 'w');
            
            // Header CSV
            fputcsv($file, [
                'ID', 'Nama', 'Email', 'Telepon', 'Jenis Kelamin', 
                'Tanggal Lahir', 'Alamat', 'Status', 'Roles', 'Dibuat'
            ]);
            
            foreach ($users as $user) {
                $roles = $user->activeRoles->map(function($role) use ($user) {
                    return $user->getRoleDisplayName($role->role_name) . 
                           ($role->lembaga ? ' (' . $role->lembaga->nama . ')' : '');
                })->implode(', ');
                
                fputcsv($file, [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->phone ?? $user->nohp,
                    $user->jenis_kelamin == 'L' ? 'Laki-laki' : ($user->jenis_kelamin == 'P' ? 'Perempuan' : ''),
                    $user->tanggal_lahir,
                    $user->alamat,
                    $user->status ? 'Aktif' : 'Nonaktif',
                    $roles,
                    $user->created_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Show superadmin users
     */
    public function superadmin()
    {
        $users = User::whereHas('userRoles', function($query) {
            $query->where('role_name', 'super_admin')
                  ->orWhere('role_name', 'superadmin');
        })->with('userRoles')->paginate(15);
        
        return view('admin.users.superadmin', compact('users'));
    }
    
    /**
     * Show admin lembaga users
     */
    public function adminLembaga()
    {
        // Find users with 'admin' role but not 'super_admin'
        $lembagaUsers = User::whereHas('userRoles', function($query) {
            $query->where('role_name', 'admin');
        })->whereDoesntHave('userRoles', function($query) {
            $query->where('role_name', 'super_admin');
        })->with('userRoles.lembaga')->paginate(15);
        
        // If still no users found, try finding all admin users
        if ($lembagaUsers->count() == 0) {
            $lembagaUsers = User::whereHas('userRoles', function($query) {
                $query->where('role_name', 'admin');
            })->with('userRoles.lembaga')->paginate(15);
        }
        
        // Get available role types for debugging
        $availableRoles = \App\Models\UserRole::select('role_name')
            ->distinct()
            ->pluck('role_name')
            ->toArray();
        
        // Add debug info
        $debugInfo = [
            'total_admin_lembaga' => \App\Models\UserRole::where('role_name', 'admin_lembaga')->count(),
            'total_lembaga' => \App\Models\UserRole::where('role_name', 'lembaga')->count(),
            'total_admin' => \App\Models\UserRole::where('role_name', 'admin')->count(),
            'total_super_admin' => \App\Models\UserRole::where('role_name', 'super_admin')->count(),
            'found_users' => $lembagaUsers->count(),
            'available_roles' => $availableRoles
        ];
        
        return view('admin.users.admin-lembaga', compact('lembagaUsers', 'availableRoles', 'debugInfo'))
            ->with('users', $lembagaUsers); // Keep 'users' for backward compatibility
    }
}
