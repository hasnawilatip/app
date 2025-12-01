<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserRole;
use App\Models\Lembaga;
use App\Models\Siswa;
use App\Models\WaliMurid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of users for lembaga admin.
     * Only show wali and siswa users within the current lembaga.
     */
    public function index(Request $request, $lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        // Get users with wali, siswa, or guru roles only within this lembaga
        // Now using direct lembaga_id column - much simpler and faster!
        $users = User::whereHas('userRoles', function ($query) use ($lembagaId) {
                $query->whereIn('role_name', ['wali', 'siswa', 'guru'])
                      ->where('lembaga_id', $lembagaId);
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
            ->with(['userRoles', 'siswa', 'waliMurid', 'guruProfile'])
            ->orderBy('name')
            ->paginate(15);

        return view('lembaga.users.index', compact('lembaga', 'users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        // Get available siswa, wali murid, and guru (show all, not just without user accounts)
        // This allows creating new user accounts or linking existing profiles
        $availableSiswa = Siswa::where('lembaga_id', $lembagaId)
            ->with('kelasRelation')
            ->get();
            
        $availableWaliMurid = WaliMurid::where('lembaga_id', $lembagaId)
            ->get();

        // Get available guru
        $availableGuru = \App\Models\Guru::where('lembaga_id', $lembagaId)
            ->get();

        return view('lembaga.users.create', compact('lembaga', 'availableSiswa', 'availableWaliMurid', 'availableGuru'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request, $lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role_name' => 'required|in:wali,siswa,guru',
            'related_id' => 'nullable|integer',
        ]);

        DB::beginTransaction();
        try {
            // Create user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'status' => true,
            ]);

            // Assign role
            UserRole::create([
                'user_id' => $user->id,
                'role_name' => $request->role_name,
                'lembaga_id' => $lembagaId,
                'is_active' => true
            ]);

            // Link to siswa, wali murid, or guru if selected
            if ($request->filled('related_id')) {
                if ($request->role_name === 'siswa') {
                    $siswa = Siswa::where('lembaga_id', $lembagaId)
                        ->where('id', $request->related_id)
                        ->first();
                    if ($siswa) {
                        // Check if siswa already has user_id
                        if ($siswa->user_id) {
                            return back()->withErrors(['related_id' => 'Siswa ini sudah memiliki user account.']);
                        }
                        $siswa->update(['user_id' => $user->id]);
                    }
                } elseif ($request->role_name === 'wali') {
                    $waliMurid = WaliMurid::where('id', $request->related_id)
                        ->where('lembaga_id', $lembagaId)
                        ->first();
                    if ($waliMurid) {
                        // Check if wali already has user_id
                        if ($waliMurid->user_id) {
                            return back()->withErrors(['related_id' => 'Wali Murid ini sudah memiliki user account.']);
                        }
                        $waliMurid->update(['user_id' => $user->id]);
                    }
                } elseif ($request->role_name === 'guru') {
                    $guru = \App\Models\Guru::where('id', $request->related_id)
                        ->where('lembaga_id', $lembagaId)
                        ->first();
                    if ($guru) {
                        // Check if guru already has user_id
                        if ($guru->user_id) {
                            return back()->withErrors(['related_id' => 'Guru ini sudah memiliki user account.']);
                        }
                        $guru->update(['user_id' => $user->id]);
                    }
                }
            }

            // Create guru profile if role is guru
            if ($request->role_name === 'guru') {
                \App\Models\Guru::create([
                    'user_id' => $user->id,
                    'lembaga_id' => $lembagaId,
                    'nama' => $request->name,
                    'jenis_kelamin' => 'L', // Default, bisa diubah nanti
                    'tempat_lahir' => '-',
                    'tanggal_lahir' => '1990-01-01',
                    'alamat' => '-',
                    'phone' => '',
                    'status_kepegawaian' => 'Tetap',
                    'status' => true
                ]);
            }

            DB::commit();
            
            return redirect()->route('lembaga.users.manage.index', $lembagaId)
                           ->with('success', 'User berhasil dibuat.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Gagal membuat user: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified user.
     */
    public function show($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $user = User::with(['userRoles', 'siswa', 'waliMurid', 'guruProfile'])->findOrFail($id);

        // Ensure user has wali, siswa, or guru role only
        if (!$user->userRoles->whereIn('role_name', ['wali', 'siswa', 'guru'])->count()) {
            abort(404);
        }

        return view('lembaga.users.show', compact('lembaga', 'user'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $user = User::with(['userRoles', 'siswa', 'waliMurid', 'guruProfile'])->findOrFail($id);

        // Ensure user has wali, siswa, or guru role only
        if (!$user->userRoles->whereIn('role_name', ['wali', 'siswa', 'guru'])->count()) {
            abort(404);
        }

        // Get available records for linking
        // Now using direct lembaga_id column - much simpler!
        $availableSiswa = Siswa::where('lembaga_id', $lembagaId)
            ->where(function ($query) use ($user) {
                $query->whereNull('user_id')
                      ->orWhere('user_id', $user->id);
            })
            ->with('kelasRelation')
            ->get();
            
        $availableWaliMurid = WaliMurid::where('lembaga_id', $lembagaId)
            ->where(function ($query) use ($user) {
                $query->whereNull('user_id')
                      ->orWhere('user_id', $user->id);
            })
            ->get();

        return view('lembaga.users.edit', compact('lembaga', 'user', 'availableSiswa', 'availableWaliMurid'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, $lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'status' => 'boolean',
            'role_name' => 'required|in:wali,siswa',
            'related_id' => 'nullable|integer',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'status' => $request->boolean('status', true),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('lembaga.users.manage.index', $lembagaId)
                       ->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $user = User::findOrFail($id);

        // Ensure user has wali, siswa, or guru role only
        if (!$user->userRoles->whereIn('role_name', ['wali', 'siswa', 'guru'])->count()) {
            abort(404);
        }

        DB::beginTransaction();
        try {
            // Remove user_id from related records
            if ($user->siswa) {
                $user->siswa->update(['user_id' => null]);
            }
            if ($user->waliMurid) {
                $user->waliMurid->update(['user_id' => null]);
            }
            if ($user->guruProfile) {
                $user->guruProfile->delete(); // Delete guru profile when user is deleted
            }

            // Delete user roles
            $user->userRoles()->delete();
            
            // Delete user
            $user->delete();

            DB::commit();
            
            return redirect()->route('lembaga.users.manage.index', $lembagaId)
                           ->with('success', 'User berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Gagal menghapus user: ' . $e->getMessage()]);
        }
    }
}
