<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use App\Models\User;
use App\Models\Guru;
use App\Models\UserRole;
use App\Traits\HasTableFilters;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GuruController extends Controller
{
    use HasTableFilters;

    /**
     * Display a listing of the resource.
     */
    public function index($lembagaId, Request $request)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        $query = User::guru()
            ->with([
                'guruProfile' => function($query) use ($lembagaId) {
                    $query->with(['jadwalPelajarans' => function($subQuery) use ($lembagaId) {
                        $subQuery->where('lembaga_id', $lembagaId)
                                ->where('status', true)
                                ->with('mataPelajaran');
                    }]);
                }
            ])
            ->whereHas('userRoles', function($q) use ($lembagaId) {
                $q->where('lembaga_id', $lembagaId)
                  ->where('is_active', true);
            });

        // Configure table filters
        $filterConfig = [
            'searchable_columns' => ['name', 'email', 'username'],
            'sortable_columns' => ['name', 'email', 'username', 'created_at'],
            'filterable_columns' => [
                'is_active' => ['type' => 'exact'],
                'date_from' => ['type' => 'date_range', 'column' => 'created_at'],
                'date_to' => ['type' => 'date_range', 'column' => 'created_at']
            ],
            'default_sort' => 'name',
            'default_direction' => 'asc',
            'default_per_page' => 25
        ];

        // Apply filters and sorting
        $query = $this->applyTableFilters($query, $request, $filterConfig);
        
        // Get paginated results
        $guru = $this->getPaginatedResults($query, $request, $filterConfig);

        // Configure filters for view
        $filters = [
            [
                'name' => 'is_active',
                'type' => 'select',
                'placeholder' => 'Semua Status',
                'options' => ['1' => 'Aktif', '0' => 'Tidak Aktif']
            ],
            [
                'name' => 'date_from',
                'type' => 'date',
                'placeholder' => 'Tanggal Dibuat Dari'
            ],
            [
                'name' => 'date_to',
                'type' => 'date',
                'placeholder' => 'Tanggal Dibuat Sampai'
            ]
        ];

        $sorts = [
            'name' => 'Nama',
            'email' => 'Email',
            'username' => 'Username',
            'created_at' => 'Tanggal Dibuat'
        ];

        $exportRoutes = [
            'csv' => route('lembaga.guru.export', ['lembaga' => $lembaga->id, 'format' => 'csv']),
            'xlsx' => route('lembaga.guru.export', ['lembaga' => $lembaga->id, 'format' => 'xlsx']),
        ];

        // Get guru statistics (full data, not paginated)
        $guruStats = [
            'total_guru' => User::guru()
                ->whereHas('userRoles', function($q) use ($lembagaId) {
                    $q->where('lembaga_id', $lembagaId)
                      ->where('is_active', true);
                })->count(),
            'guru_aktif' => User::guru()
                ->whereHas('userRoles', function($q) use ($lembagaId) {
                    $q->where('lembaga_id', $lembagaId)
                      ->where('is_active', true);
                })
                ->where('status', 1)
                ->count(),
            'dengan_nip' => \Illuminate\Support\Facades\DB::table('guru')
                ->where('lembaga_id', $lembagaId)
                ->where('status', true)
                ->whereNotNull('nip')
                ->where('nip', '!=', '')
                ->count(),
            'mata_pelajaran' => \Illuminate\Support\Facades\DB::table('mata_pelajarans')
                ->where('lembaga_id', $lembagaId)
                ->where('status', true)
                ->count()
        ];
        
        return view('lembaga.users.guru.index', compact(
            'lembaga', 
            'guru', 
            'filters', 
            'sorts', 
            'exportRoutes',
            'guruStats'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        return view('lembaga.users.guru.create', compact('lembaga'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $lembagaId)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'nip' => 'nullable|string|max:50',
            'nuptk' => 'nullable|string|max:50',
            'jabatan' => 'nullable|string|max:255',
            'status_pegawai' => 'nullable|string|max:50',
            'tanggal_mulai_tugas' => 'nullable|date',
            'phone' => 'nullable|string|max:20',
            'jenis_kelamin' => 'nullable|in:L,P',
            'alamat' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle foto upload
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('foto_guru', 'public');
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'lembaga_id' => $lembagaId,
            'phone' => $request->phone,
            'jenis_kelamin' => $request->jenis_kelamin ?: 'L',
            'alamat' => $request->alamat,
            'status' => $request->has('status') ? 1 : 0,
        ]);

        // Create guru profile
        \App\Models\Guru::create([
            'user_id' => $user->id,
            'lembaga_id' => $lembagaId,
            'nip' => $request->nip ?? '',
            'nuptk' => $request->nuptk ?? '',
            'jabatan' => $request->jabatan ?? '',
            'status_kepegawaian' => $request->status_pegawai ?: 'Honorer',
            'tanggal_mulai_tugas' => $request->tanggal_mulai_tugas,
            'nama' => $request->name,
            'phone' => $request->phone ?: '',
            'email' => $request->email,
            'jenis_kelamin' => $request->jenis_kelamin ?: 'L',
            'alamat' => $request->alamat ?: '',
            'foto' => $fotoPath,
            'status' => $request->has('status') ? 1 : 0,
        ]);

        // Create the guru role for this user
        $user->userRoles()->create([
            'role_name' => 'guru',
            'lembaga_id' => $lembagaId,
            'is_active' => true
        ]);

        return redirect()->route('lembaga.users.guru.index', $lembagaId)
            ->with('success', 'Data guru berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $guru = User::guru()
            ->with([
                'guruProfile' => function($query) use ($lembagaId) {
                    $query->with(['jadwalPelajarans' => function($subQuery) use ($lembagaId) {
                        $subQuery->where('lembaga_id', $lembagaId)
                                ->where('status', true)
                                ->with('mataPelajaran');
                    }]);
                }
            ])
            ->whereHas('userRoles', function($query) use ($lembagaId) {
                $query->where('lembaga_id', $lembagaId)
                      ->where('is_active', true);
            })
            ->findOrFail($id);
        
        return view('lembaga.users.guru.show', compact('lembaga', 'guru'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $guru = User::guru()
            ->with('guruProfile') // Load the guru profile relationship
            ->whereHas('userRoles', function($query) use ($lembagaId) {
                $query->where('lembaga_id', $lembagaId)
                      ->where('is_active', true);
            })
            ->findOrFail($id);
        
        return view('lembaga.users.guru.edit', compact('lembaga', 'guru'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $lembagaId, $id)
    {
        $guru = User::guru()
            ->with('guruProfile')
            ->whereHas('userRoles', function($query) use ($lembagaId) {
                $query->where('lembaga_id', $lembagaId)
                      ->where('is_active', true);
            })
            ->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $guru->id,
            'password' => 'nullable|string|min:8',
            'nip' => 'nullable|string|max:50',
            'nuptk' => 'nullable|string|max:50',
            'jabatan' => 'nullable|string|max:100',
            'status_pegawai' => 'nullable|string|max:50',
            'tanggal_mulai_tugas' => 'nullable|date',
            'phone' => 'nullable|string|max:20',
            'jenis_kelamin' => 'nullable|in:L,P',
            'alamat' => 'nullable|string',
            'status' => 'nullable|boolean',
        ]);

        // Update User fields
        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'status' => $request->has('status') ? 1 : 0,
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $guru->update($userData);

        // Update or create Guru profile
        if ($guru->guruProfile) {
            $guru->guruProfile->update([
                'nip' => $request->nip ?? $guru->guruProfile->nip,
                'nuptk' => $request->nuptk ?? $guru->guruProfile->nuptk,
                'jabatan' => $request->jabatan ?? $guru->guruProfile->jabatan,
                'status_kepegawaian' => $request->status_pegawai ?: ($guru->guruProfile->status_kepegawaian ?: 'Honorer'),
                'tanggal_mulai_tugas' => $request->tanggal_mulai_tugas ?: $guru->guruProfile->tanggal_mulai_tugas,
                'nama' => $request->name, // Always sync name with user
                'phone' => $request->phone ?: ($guru->guruProfile->phone ?: ''),
                'email' => $request->email, // Always sync email with user
                'jenis_kelamin' => $request->jenis_kelamin ?: ($guru->guruProfile->jenis_kelamin ?: 'L'),
                'alamat' => $request->alamat ?: ($guru->guruProfile->alamat ?: ''),
                'status' => $request->has('status') ? 1 : 0,
            ]);
        } else {
            // Create guru profile if it doesn't exist
            Guru::create([
                'user_id' => $guru->id,
                'lembaga_id' => $lembagaId,
                'nip' => $request->nip ?? '',
                'nuptk' => $request->nuptk ?? '',
                'jabatan' => $request->jabatan ?? 'Guru',
                'status_kepegawaian' => $request->status_pegawai ?: 'Honorer',
                'tanggal_mulai_tugas' => $request->tanggal_mulai_tugas,
                'nama' => $request->name,
                'phone' => $request->phone ?: '',
                'email' => $request->email,
                'jenis_kelamin' => $request->jenis_kelamin ?: 'L',
                'tempat_lahir' => 'Jakarta', // Default value
                'tanggal_lahir' => '1990-01-01', // Default value
                'alamat' => $request->alamat ?: '',
                'status' => $request->has('status') ? 1 : 0,
            ]);
        }

        return redirect()->route('lembaga.users.guru.index', $lembagaId)
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($lembagaId, $id)
    {
        $guru = User::guru()
            ->whereHas('userRoles', function($query) use ($lembagaId) {
                $query->where('lembaga_id', $lembagaId)
                      ->where('is_active', true);
            })
            ->findOrFail($id);
        
        $guru->delete();

        return redirect()->route('lembaga.users.guru.index', $lembagaId)
            ->with('success', 'Data guru berhasil dihapus.');
    }

    /**
     * Download template for import guru
     */
    public function downloadTemplate($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        $filePath = public_path('template_guru.csv');
        
        if (file_exists($filePath)) {
            return response()->download($filePath, 'template_guru.csv');
        }
        
        return redirect()->back()->with('error', 'Template tidak ditemukan.');
    }

    /**
     * Show import form
     */
    public function importForm($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        return view('lembaga.users.guru.import', compact('lembaga'));
    }

    /**
     * Import guru from Excel/CSV
     */
    public function import(Request $request, $lembagaId)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt,xlsx,xls|max:2048'
        ]);

        $lembaga = Lembaga::findOrFail($lembagaId);
        
        try {
            $file = $request->file('file');
            $path = $file->getRealPath();
            
            // Read CSV file
            $csvData = array_map('str_getcsv', file($path));
            $header = array_shift($csvData); // Remove header row
            
            $imported = 0;
            $errors = [];
            
            foreach ($csvData as $index => $row) {
                try {
                    // Skip empty rows
                    if (empty(array_filter($row))) {
                        continue;
                    }
                    
                    // Map CSV columns to array keys
                    $data = array_combine($header, $row);
                    
                    // Validate required fields
                    if (empty($data['nama']) || empty($data['email'])) {
                        $errors[] = "Baris " . ($index + 2) . ": Nama dan email wajib diisi";
                        continue;
                    }
                    
                    // Check if email already exists
                    if (User::where('email', $data['email'])->exists()) {
                        $errors[] = "Baris " . ($index + 2) . ": Email {$data['email']} sudah terdaftar";
                        continue;
                    }
                    
                    // Create user
                    $user = User::create([
                        'name' => $data['nama'],
                        'email' => $data['email'],
                        'password' => Hash::make($data['password'] ?? 'password123'),
                        'nip' => $data['nip'] ?? null,
                        'mata_pelajaran' => $data['mata_pelajaran'] ?? null,
                        'phone' => $data['phone'] ?? null,
                        'jenis_kelamin' => $data['jenis_kelamin'] ?? null,
                        'tanggal_lahir' => !empty($data['tanggal_lahir']) ? $data['tanggal_lahir'] : null,
                        'alamat' => $data['alamat'] ?? null,
                        'lembaga_id' => $lembagaId,
                        'status' => 1
                    ]);
                    
                    // Create the guru role for this user
                    $user->userRoles()->create([
                        'role_name' => 'guru',
                        'lembaga_id' => $lembagaId,
                        'is_active' => true
                    ]);
                    
                    $imported++;
                    
                } catch (\Exception $e) {
                    $errors[] = "Baris " . ($index + 2) . ": " . $e->getMessage();
                }
            }
            
            $message = "Berhasil mengimpor {$imported} data guru.";
            if (!empty($errors)) {
                $message .= " Terdapat " . count($errors) . " error.";
                session()->flash('import_errors', $errors);
            }
            
            return redirect()->route('lembaga.users.guru.index', $lembagaId)
                ->with('success', $message);
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat mengimpor data: ' . $e->getMessage());
        }
    }

    /**
     * Export guru data
     */
    public function export($lembagaId, Request $request)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        $query = User::guru()
            ->whereHas('userRoles', function($q) use ($lembagaId) {
                $q->where('lembaga_id', $lembagaId)
                  ->where('is_active', true);
            });

        // Configure table filters
        $filterConfig = [
            'searchable_columns' => ['name', 'email', 'username'],
            'sortable_columns' => ['name', 'email', 'username', 'created_at'],
            'filterable_columns' => [
                'is_active' => ['type' => 'exact'],
                'date_from' => ['type' => 'date_range', 'column' => 'created_at'],
                'date_to' => ['type' => 'date_range', 'column' => 'created_at']
            ],
            'default_sort' => 'name',
            'default_direction' => 'asc'
        ];

        // Apply same filters as index
        $query = $this->applyTableFilters($query, $request, $filterConfig);
        
        $format = $request->get('format', 'csv');
        $filename = "data_guru_{$lembaga->nama_singkat}_" . date('Y-m-d_H-i-s');

        return $this->exportData($query, $format, $filename);
    }
}
