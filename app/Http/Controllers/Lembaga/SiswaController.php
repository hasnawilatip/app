<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\User;
use App\Models\UserRole;
use App\Models\WaliMurid;
use App\Traits\HasTableFilters;
use App\Traits\HasFormValidation;
use App\Http\Requests\SiswaRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SiswaController extends Controller
{
    use HasTableFilters, HasFormValidation;

    /**
     * Display a listing of the resource.
     */
    public function index(Lembaga $lembaga, Request $request)
    {
        $query = Siswa::where('lembaga_id', $lembaga->id)
            ->with(['kelasRelation', 'user']);

        // Configure table filters (disederhanakan)
        $filterConfig = [
            'searchable_columns' => ['nama', 'nis', 'nisn', 'email', 'no_telp'],
            'sortable_columns' => ['nama', 'nis', 'nisn', 'tanggal_lahir', 'tanggal_masuk', 'created_at'],
            'filterable_columns' => [
                'kelas_id' => ['type' => 'exact'],
                'jenis_kelamin' => ['type' => 'exact'],
                'status_aktif' => ['type' => 'exact']
            ],
            'default_sort' => 'nama',
            'default_direction' => 'asc',
            'default_per_page' => 25
        ];

        // Apply filters and sorting
        $query = $this->applyTableFilters($query, $request, $filterConfig);
        
        // Get paginated results
        $siswa = $this->getPaginatedResults($query, $request, $filterConfig);
        
        // Get filter options
        $kelasList = $lembaga->kelas()->orderBy('nama_kelas')->pluck('nama_kelas', 'id')->toArray();
        $agamaList = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
        $statusList = ['1' => 'Aktif', '0' => 'Tidak Aktif'];
        $jenisKelaminList = ['L' => 'Laki-laki', 'P' => 'Perempuan'];

        // Configure simplified filters for view (hanya yang penting)
        $filters = [
            [
                'name' => 'kelas_id',
                'type' => 'select',
                'placeholder' => 'Semua Kelas',
                'options' => $kelasList
            ],
            [
                'name' => 'jenis_kelamin',
                'type' => 'select',
                'placeholder' => 'Semua Jenis Kelamin',
                'options' => $jenisKelaminList
            ],
            [
                'name' => 'status_aktif',
                'type' => 'select',
                'placeholder' => 'Semua Status',
                'options' => $statusList
            ]
        ];

        $sorts = [
            'nama' => 'Nama',
            'nis' => 'NIS',
            'nisn' => 'NISN',
            'tanggal_lahir' => 'Tanggal Lahir',
            'tanggal_masuk' => 'Tanggal Masuk',
            'created_at' => 'Tanggal Dibuat'
        ];

        $exportRoutes = [
            'csv' => route('lembaga.siswa.export', ['lembaga' => $lembaga->id, 'format' => 'csv']),
            'xlsx' => route('lembaga.siswa.export', ['lembaga' => $lembaga->id, 'format' => 'xlsx']),
        ];

        // Data untuk statistik dan backward compatibility
        $kelasList = $lembaga->kelas()->get(); // Collection untuk count
        
        return view('lembaga.siswa.index', compact(
            'lembaga', 
            'siswa', 
            'filters', 
            'sorts', 
            'exportRoutes',
            'kelasList'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Lembaga $lembaga)
    {
        $kelasList = $lembaga->kelas()->orderBy('nama_kelas')->get();
        $waliMurid = WaliMurid::where('lembaga_id', $lembaga->id)->orderBy('nama')->get();
        return view('lembaga.siswa.create', compact('lembaga', 'kelasList', 'waliMurid'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SiswaRequest $request, Lembaga $lembaga)
    {
        Log::info('Lembaga Siswa store method called', [
            'lembaga_id' => $lembaga->id,
            'request_data' => $request->all()
        ]);
        
        DB::beginTransaction();
        
        try {
            $kelas = Kelas::findOrFail($request->kelas_id);
            Log::info('Kelas found', ['kelas_id' => $kelas->id, 'kelas_nama' => $kelas->nama]);
            
            // Generate NIS otomatis berdasarkan tahun masuk
            $tahunMasuk = date('Y', strtotime($request->tanggal_masuk));
            $nisOtomatis = $lembaga->generateNis($tahunMasuk);
            Log::info('NIS generated', ['nis' => $nisOtomatis, 'tahun' => $tahunMasuk]);
            
            // Jika NIS sudah ada, tambahkan suffix random untuk memastikan unique
            $originalNis = $nisOtomatis;
            $attempt = 0;
            while (Siswa::where('nis', $nisOtomatis)->exists() && $attempt < 10) {
                $attempt++;
                // Tambahkan suffix angka random di akhir
                $nisOtomatis = $originalNis . str_pad($attempt, 2, '0', STR_PAD_LEFT);
            }
            
            // Jika masih belum unique setelah 10 percobaan, gunakan timestamp
            if (Siswa::where('nis', $nisOtomatis)->exists()) {
                $nisOtomatis = $originalNis . date('His');
            }
            Log::info('Final NIS', ['final_nis' => $nisOtomatis, 'attempts' => $attempt]);

            $siswaData = [
                'lembaga_id' => $lembaga->id,
                'nis' => $nisOtomatis,
                'nama' => $request->nama,
                'nisn' => $request->nisn,
                'kelas_id' => $request->kelas_id,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat' => $request->alamat,
                'no_telp' => $request->no_telp,
                'email' => $request->email,
                'agama' => $request->agama,
                'tanggal_masuk' => $request->tanggal_masuk,
                'status_aktif' => 1,
            ];

            // Add optional fields if provided
            if ($request->filled('nama_ayah')) {
                $siswaData['nama_ayah'] = $request->nama_ayah;
            }
            if ($request->filled('nama_ibu')) {
                $siswaData['nama_ibu'] = $request->nama_ibu;
            }

            // Handle foto upload
            if ($request->hasFile('foto')) {
                $fotoPath = $request->file('foto')->store('foto_siswa', 'public');
                $siswaData['foto'] = $fotoPath;
                Log::info('Foto uploaded', ['foto_path' => $fotoPath]);
            }

            Log::info('Creating siswa with data', ['siswa_data' => $siswaData]);
            $siswa = Siswa::create($siswaData);
            Log::info('Siswa created successfully', ['siswa_id' => $siswa->id, 'siswa_nama' => $siswa->nama]);

            DB::commit();
            Log::info('Transaction committed successfully');

            return redirect()
                ->route('lembaga.siswa.index', $lembaga)
                ->with('success', 'Data siswa berhasil ditambahkan dengan NIS: ' . $nisOtomatis);
                
        } catch (\Exception $e) {
            Log::error('Error creating siswa', [
                'error_message' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'lembaga_id' => $lembaga->id,
                'request_data' => $request->all()
            ]);
            
            DB::rollback();
            
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan data siswa: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Lembaga $lembaga, Siswa $siswa)
    {
        return view('lembaga.siswa.show', compact('lembaga', 'siswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lembaga $lembaga, Siswa $siswa)
    {
        $kelas = $lembaga->kelas()->orderBy('nama_kelas')->get();
        $waliMurid = WaliMurid::where('lembaga_id', $lembaga->id)->orderBy('nama')->get();
        return view('lembaga.siswa.edit', compact('lembaga', 'siswa', 'kelas', 'waliMurid'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SiswaRequest $request, Lembaga $lembaga, Siswa $siswa)
    {
        DB::beginTransaction();
        
        try {
            $updateData = [
                'nama' => $request->nama,
                'nisn' => $request->nisn,
                'kelas_id' => $request->kelas_id,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat' => $request->alamat,
                'no_telp' => $request->no_telp,
                'email' => $request->email,
                'agama' => $request->agama,
                'tanggal_masuk' => $request->tanggal_masuk,
            ];

            // Add optional fields if provided
            if ($request->filled('nama_ayah')) {
                $updateData['nama_ayah'] = $request->nama_ayah;
            }
            if ($request->filled('nama_ibu')) {
                $updateData['nama_ibu'] = $request->nama_ibu;
            }

            // Handle foto upload
            if ($request->hasFile('foto')) {
                // Delete old foto if exists
                if ($siswa->foto) {
                    \Storage::disk('public')->delete($siswa->foto);
                }
                $fotoPath = $request->file('foto')->store('foto_siswa', 'public');
                $updateData['foto'] = $fotoPath;
            }

            $siswa->update($updateData);

            DB::commit();

            return redirect()
                ->route('lembaga.siswa.index', $lembaga)
                ->with('success', 'Data siswa berhasil diperbarui.');
                
        } catch (\Exception $e) {
            DB::rollback();
            
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui data siswa: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lembaga $lembaga, Siswa $siswa)
    {
        try {
            $siswa->delete();
            
            return redirect()
                ->route('lembaga.siswa.index', $lembaga)
                ->with('success', 'Data siswa berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menghapus data siswa: ' . $e->getMessage()]);
        }
    }

    /**
     * Export siswa data
     */
    public function export(Lembaga $lembaga, Request $request)
    {
        $query = Siswa::where('lembaga_id', $lembaga->id)
            ->with(['kelasRelation']);

        // Configure table filters
        $filterConfig = [
            'searchable_columns' => ['nama', 'nis', 'nisn', 'email', 'no_telp'],
            'sortable_columns' => ['nama', 'nis', 'nisn', 'tanggal_lahir', 'tanggal_masuk', 'created_at'],
            'filterable_columns' => [
                'kelas_id' => ['type' => 'exact'],
                'jenis_kelamin' => ['type' => 'exact'],
                'status_aktif' => ['type' => 'exact'],
                'agama' => ['type' => 'exact'],
                'date_from' => ['type' => 'date_range', 'column' => 'tanggal_masuk'],
                'date_to' => ['type' => 'date_range', 'column' => 'tanggal_masuk']
            ],
            'default_sort' => 'nama',
            'default_direction' => 'asc'
        ];

        // Apply same filters as index
        $query = $this->applyTableFilters($query, $request, $filterConfig);
        
        $format = $request->get('format', 'csv');
        $filename = "data_siswa_{$lembaga->nama_singkat}_" . date('Y-m-d_H-i-s');

        return $this->exportData($query, $format, $filename);
    }
}
