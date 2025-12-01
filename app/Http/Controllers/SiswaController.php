<?php

namespace App\Http\Controllers;

use import;
use App\Imports\SiswaImport;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use \App\Models\Siswa as Model;
use Illuminate\Foundation\Auth\User;
use Maatwebsite\Excel\Facades\Excel;
use DragonCode\Contracts\Cache\Store;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreSiswaRequest;
use App\Http\Requests\UpdateSiswaRequest;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;


class SiswaController extends Controller
{
    private $viewIndex = 'siswa_index';
    private $viewCreate = 'siswa_form';
    private $viewEdit = 'siswa_form';
    private $viewShow = 'siswa_show';
    private $routePrefix = 'siswa';
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->filled('q')) {
            $models = Model::search($request->q)->paginate(10);
        }else{
            $models = Model::latest()->paginate(10);
        }
        return view('operator.' . $this->viewIndex, [
            'models' => $models,
            'routePrefix' => $this->routePrefix,
            'title' => 'Data Siswa'
        ]);
    }

    
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // Gunakan optimized NIS generation dari Lembaga model
        $lembaga = auth()->user()->lembaga;
        $newNIS = $lembaga ? $lembaga->generateNis() : date('y') . '001';
        
        $data = [
            'model' => new Model(),
            'method' => 'POST',
            'route' => $this->routePrefix . '.store',
            'button' => 'SIMPAN',
            'title' => 'FORM DATA SISWA',
            'wali' => User::join('user_roles', 'users.id', '=', 'user_roles.user_id')
                ->where('user_roles.role_name', 'wali_murid')
                ->where('user_roles.is_active', true)
                ->pluck('users.name', 'users.id'),
            'generatedNIS' => $newNIS,
        ];

        return view('operator.' . $this->viewCreate, $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreSiswaRequest $request)
    {
        Log::info('Siswa store method called', ['request_data' => $request->all()]);
        
        try {
            $requestdata = $request->validated();
            Log::info('Validation passed', ['validated_data' => $requestdata]);
            
            // Handle file upload
            if ($request->hasFile('foto')) {
                $requestdata['foto'] = $request->file('foto')->store('public');
                Log::info('File uploaded', ['foto' => $requestdata['foto']]);
            }
            
            // Handle wali status
            if ($request->filled('wali_id')) {
                $requestdata['wali_status'] = 'ok';
            }
            $requestdata['wali_status'] = 'ok';
            $requestdata['user_id'] = auth()->user()->id;
            
            // Generate NIS using optimized method
            $lembaga = auth()->user()->lembaga;
            Log::info('Lembaga check', ['lembaga' => $lembaga ? $lembaga->id : 'null']);
            
            if ($lembaga && empty($requestdata['nis'])) {
                $maxAttempts = 10;
                $attempts = 0;
                
                do {
                    $generatedNis = $lembaga->generateNis();
                    $attempts++;
                    
                    // Check if NIS already exists
                    $existingNis = Model::where('nis', $generatedNis)->exists();
                    
                    if (!$existingNis) {
                        $requestdata['nis'] = $generatedNis;
                        Log::info('NIS generated successfully', ['nis' => $generatedNis, 'attempts' => $attempts]);
                        break;
                    }
                    
                    // Add small delay to avoid collision
                    usleep(1000); // 1ms delay
                    
                } while ($attempts < $maxAttempts);
                
                // Fallback if all attempts failed
                if (empty($requestdata['nis'])) {
                    $requestdata['nis'] = $lembaga->generateNis() . '_' . time();
                    Log::warning('NIS fallback used', ['nis' => $requestdata['nis']]);
                }
            }
            
            // Set lembaga_id
            if ($lembaga) {
                $requestdata['lembaga_id'] = $lembaga->id;
            }
            
            Log::info('Creating siswa record', ['final_data' => $requestdata]);
            $siswa = Model::create($requestdata);
            Log::info('Siswa created successfully', ['siswa_id' => $siswa->id]);
            
            flash('Data berhasil disimpan');
            return back();
            
        } catch (\Exception $e) {
            Log::error('Error in siswa store', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            flash('Terjadi kesalahan: ' . $e->getMessage())->error();
            return back()->withInput();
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
        return view('operator.' . $this->viewShow, [
            'model' => Model::findorfail($id),
            'title' => 'Detail Siswa'
        ]);
    }
    
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = [
            'model' => Model::findorfail($id),
            'method' => 'PUT',
            'route' => [$this->routePrefix . '.update', $id],
            'button' => 'UPDATE',
            'title' => 'FORM DATA SISWA',
            'wali' => User::whereHas('userRoles', function($query) {
                $query->where('role_name', 'wali_murid')
                      ->where('is_active', true);
            })->pluck('name', 'id')
            
        ];
        return view('operator.' . $this->viewEdit, $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateSiswaRequest $request, $id)
    {
        $requestdata = $request->validated();
        $model = Model::findorfail($id);
        if ($request->hasFile('foto')) {
            // Hapus foto lama dari storage disk 'public'
            Storage::disk('public')->delete($model->foto);

            // Simpan foto baru ke folder 'foto_siswa' di disk 'public'
            $requestdata['foto'] = $request->file('foto')->store('foto_siswa', 'public');
        }
        // if ($request->hasFile('foto')) {
        //     Storage::delete($model->foto);
        //     $requestdata['foto'] = $request->file('foto')->store('foto_siswa', 'public');
        // }
        if ($request->filled('wali_id')) {
            $requestdata['wali_status'] = 'ok';
        }
        $requestdata['user_id'] = auth()->user()->id;
        $model->fill($requestdata);
        $model->save();
        flash('Data berhasil diubah');
        return redirect()->route('siswa.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $model = Model::findOrFail($id);

        // Jika ingin menghapus pengecualian untuk ID 1, hapus bagian pertama
        if ($model->tagihan()->exists()) {
            flash('Data tidak bisa dihapus karena siswa memiliki tagihan')->error();
            return redirect()->route('siswa.index');
        }

        // Jika ingin memastikan tagihan benar-benar terhapus
        $model->tagihan()->delete(); // Hapus semua tagihan terlebih dahulu

        // Kemudian hapus siswa
        $model->delete();
        flash('Data siswa berhasil dihapus')->success();
        return redirect()->route('siswa.index');

        try {
            $model->delete();
            flash('Data berhasil dihapus')->success();
        } catch (\Exception $e) {
            flash('Gagal menghapus data: ' . $e->getMessage())->error();
        }

        return redirect()->route('siswa.index');
        // $model = model::findorfail($id);
        // if ($model->id == 1) {
        //     flash('Data tidak bisa di hapus')->error();
        // }
        // $model->delete();
        // flash('Data berhasil dihapus');
        // return redirect()->route('siswa.index');
    }

    
}
