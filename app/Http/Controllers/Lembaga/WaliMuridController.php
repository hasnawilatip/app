<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use App\Models\WaliMurid;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class WaliMuridController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        $waliMurid = WaliMurid::byLembaga($lembagaId)
            ->with(['siswa.kelasRelation'])
            ->when(request('search'), function($query, $search) {
                $query->where('nama', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
            })
            ->when(request('status') !== null, function($query) {
                $query->where('status', request('status'));
            })
            ->orderBy('nama')
            ->paginate(10);
        
        return view('lembaga.users.wali-murid.index', compact('lembaga', 'waliMurid'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        // Get siswa from this lembaga
        $siswaList = Siswa::whereHas('kelasRelation', function($query) use ($lembagaId) {
                $query->where('lembaga_id', $lembagaId);
            })
            ->with('kelasRelation')
            ->orderBy('nama')
            ->get();
        
        return view('lembaga.users.wali-murid.create', compact('lembaga', 'siswaList'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:wali_murids,email',
            'phone' => 'required|string|max:20',
            'jenis_kelamin' => 'nullable|in:L,P',
            'alamat' => 'nullable|string',
            'pekerjaan' => 'nullable|string|max:100',
            'hubungan' => 'nullable|string|max:50',
        ]);
        
        $waliMurid = WaliMurid::create([
            'siswa_id' => $request->siswa_id,
            'lembaga_id' => $lembagaId,
            'nama' => $request->nama,
            'email' => $request->email,
            'phone' => $request->phone,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'pekerjaan' => $request->pekerjaan,
            'hubungan' => $request->hubungan,
            'status' => 1,
        ]);
        
        return redirect()->route('lembaga.users.wali-murid.index', $lembagaId)
                        ->with('success', 'Wali murid berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        $waliMurid = WaliMurid::byLembaga($lembagaId)
            ->with(['siswa.kelasRelation'])
            ->findOrFail($id);
        
        return view('lembaga.users.wali-murid.show', compact('lembaga', 'waliMurid'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        $waliMurid = WaliMurid::byLembaga($lembagaId)
            ->with(['siswa.kelasRelation'])
            ->findOrFail($id);
        
        // Get siswa from this lembaga
        $siswaList = Siswa::whereHas('kelasRelation', function($query) use ($lembagaId) {
                $query->where('lembaga_id', $lembagaId);
            })
            ->with('kelasRelation')
            ->orderBy('nama')
            ->get();
        
        return view('lembaga.users.wali-murid.edit', compact('lembaga', 'waliMurid', 'siswaList'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $lembagaId, $id)
    {
        // ENHANCED DEBUG LOGGING
        \Log::info('WaliMurid Update Request - FULL DEBUG:', [
            'request_data' => $request->all(),
            'request_method' => $request->method(),
            'content_type' => $request->header('Content-Type'),
            'form_data_keys' => array_keys($request->all()),
            'has_role_name' => $request->has('role_name'),
            'role_name_value' => $request->input('role_name'),
            'url' => $request->fullUrl(),
            'route_params' => $request->route()->parameters(),
        ]);

        $lembaga = Lembaga::findOrFail($lembagaId);
        
        $waliMurid = WaliMurid::byLembaga($lembagaId)
            ->findOrFail($id);

        // Remove role_name from request if it exists (since it's not needed)
        $requestData = $request->except(['role_name']);
        $cleanRequest = new \Illuminate\Http\Request();
        $cleanRequest->merge($requestData);

        \Log::info('WaliMurid Update - Clean Request Data:', [
            'clean_data' => $requestData,
            'removed_role_name' => $request->has('role_name')
        ]);

        try {
            $validatedData = $cleanRequest->validate([
                'siswa_id' => 'required|exists:siswas,id',
                'nama' => 'required|string|max:255',
                'email' => 'required|email|unique:wali_murids,email,' . $waliMurid->id,
                'phone' => 'required|string|max:20',
                'jenis_kelamin' => 'nullable|in:L,P',
                'alamat' => 'nullable|string',
                'pekerjaan' => 'nullable|string|max:100',
                'hubungan' => 'nullable|string|max:50',
                'status' => 'nullable|boolean',
            ]);

            \Log::info('WaliMurid Update - Validation SUCCESS:', [
                'validated_data' => $validatedData
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('WaliMurid Update - Validation FAILED:', [
                'validation_errors' => $e->errors(),
                'original_request' => $request->all(),
                'clean_request' => $requestData,
            ]);
            
            throw $e;
        }

        // Update basic wali murid data
        $waliMurid->update([
            'nama' => $cleanRequest->nama,
            'email' => $cleanRequest->email,
            'no_telp' => $cleanRequest->phone, // phone maps to no_telp in database
            'jenis_kelamin' => $cleanRequest->jenis_kelamin,
            'alamat' => $cleanRequest->alamat,
            'pekerjaan' => $cleanRequest->pekerjaan,
            'status' => $cleanRequest->has('status') ? 1 : 0,
        ]);

        // Update siswa relationship through pivot table
        if ($cleanRequest->siswa_id) {
            try {
                // First, detach all existing siswa relationships
                $waliMurid->siswa()->detach();
                
                // Then attach the new siswa with hubungan data
                $waliMurid->siswa()->attach($cleanRequest->siswa_id, [
                    'hubungan' => $cleanRequest->hubungan ?? 'wali',
                    'is_primary' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                \Log::info('WaliMurid siswa relationship updated successfully', [
                    'wali_murid_id' => $waliMurid->id,
                    'siswa_id' => $cleanRequest->siswa_id,
                    'hubungan' => $cleanRequest->hubungan ?? 'wali'
                ]);

            } catch (\Exception $e) {
                \Log::error('Error updating WaliMurid siswa relationship:', [
                    'error' => $e->getMessage(),
                    'wali_murid_id' => $waliMurid->id,
                    'siswa_id' => $cleanRequest->siswa_id
                ]);
                
                return redirect()->back()
                    ->withErrors(['siswa_id' => 'Gagal mengupdate hubungan siswa. Silakan coba lagi.'])
                    ->withInput();
            }
        }

        return redirect()->route('lembaga.users.wali-murid.index', $lembagaId)
            ->with('success', 'Data wali murid berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        $waliMurid = WaliMurid::byLembaga($lembagaId)
            ->findOrFail($id);
        
        $waliMurid->delete();

        return redirect()->route('lembaga.users.wali-murid.index', $lembagaId)
            ->with('success', 'Data wali murid berhasil dihapus.');
    }

    /**
     * Download template for import wali murid
     */
    public function downloadTemplate($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        $filePath = public_path('template_wali_murid.csv');
        
        if (file_exists($filePath)) {
            return response()->download($filePath, 'template_wali_murid.csv');
        }
        
        return redirect()->back()->with('error', 'Template tidak ditemukan.');
    }

    /**
     * Show import form
     */
    public function importForm($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        return view('lembaga.users.wali-murid.import', compact('lembaga'));
    }

    /**
     * Import wali murid from Excel/CSV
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
                    if (empty($data['nama']) || empty($data['email']) || empty($data['phone'])) {
                        $errors[] = "Baris " . ($index + 2) . ": Nama, email, dan phone wajib diisi";
                        continue;
                    }
                    
                    // Check if email already exists
                    if (WaliMurid::where('email', $data['email'])->exists()) {
                        $errors[] = "Baris " . ($index + 2) . ": Email {$data['email']} sudah terdaftar";
                        continue;
                    }
                    
                    // Find siswa by NIS or name
                    $siswa = null;
                    if (!empty($data['siswa_nis'])) {
                        $siswa = Siswa::where('nis', $data['siswa_nis'])
                                     ->where('lembaga_id', $lembagaId)
                                     ->first();
                    }
                    
                    if (!$siswa && !empty($data['siswa_nama'])) {
                        $siswa = Siswa::where('nama', 'like', '%' . $data['siswa_nama'] . '%')
                                     ->where('lembaga_id', $lembagaId)
                                     ->first();
                    }
                    
                    if (!$siswa) {
                        $errors[] = "Baris " . ($index + 2) . ": Siswa dengan NIS {$data['siswa_nis']} atau nama {$data['siswa_nama']} tidak ditemukan";
                        continue;
                    }
                    
                    // Create wali murid
                    $waliMurid = WaliMurid::create([
                        'siswa_id' => $siswa->id,
                        'lembaga_id' => $lembagaId,
                        'nama' => $data['nama'],
                        'email' => $data['email'],
                        'phone' => $data['phone'],
                        'jenis_kelamin' => $data['jenis_kelamin'] ?? null,
                        'alamat' => $data['alamat'] ?? null,
                        'pekerjaan' => $data['pekerjaan'] ?? null,
                        'hubungan' => $data['hubungan'] ?? null,
                        'status' => 1
                    ]);
                    
                    $imported++;
                    
                } catch (\Exception $e) {
                    $errors[] = "Baris " . ($index + 2) . ": " . $e->getMessage();
                }
            }
            
            $message = "Berhasil mengimpor {$imported} data wali murid.";
            if (!empty($errors)) {
                $message .= " Terdapat " . count($errors) . " error.";
                session()->flash('import_errors', $errors);
            }
            
            return redirect()->route('lembaga.users.wali-murid.index', $lembagaId)
                ->with('success', $message);
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat mengimpor data: ' . $e->getMessage());
        }
    }
}
