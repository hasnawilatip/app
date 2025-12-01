@extends('layouts.app_sneat_blank')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Test Upload Foto System</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <h5>Test Upload Foto Siswa</h5>
                    <form action="{{ route('lembaga.users.siswa.store', 1) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Nama</label>
                                <input type="text" name="nama" class="form-control" value="Test Upload Foto" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" value="testfoto{{ time() }}@test.com" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Kelas ID</label>
                                <select name="kelas_id" class="form-control" required>
                                    @php
                                        $kelas = \App\Models\Kelas::where('lembaga_id', 1)->get();
                                    @endphp
                                    @foreach($kelas as $k)
                                        <option value="{{ $k->id }}">{{ $k->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-control" required>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control" value="Jakarta" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control" value="2000-01-01" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control" required>Jl. Test Upload Foto No. 123</textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Agama</label>
                                <select name="agama" class="form-control" required>
                                    <option value="Islam">Islam</option>
                                    <option value="Kristen">Kristen</option>
                                    <option value="Katolik">Katolik</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Buddha">Buddha</option>
                                    <option value="Konghucu">Konghucu</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Tanggal Masuk</label>
                                <input type="date" name="tanggal_masuk" class="form-control" value="2025-01-01" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label>Foto Siswa</label>
                            <input type="file" name="foto" class="form-control" accept="image/*">
                            <small class="text-muted">Format: JPG, PNG, GIF. Max 5MB</small>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Submit Test Upload</button>
                    </form>
                    
                    <hr>
                    
                    <h5>System Status</h5>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <tr>
                                <td>Storage Path</td>
                                <td>{{ storage_path('app/public') }}</td>
                                <td>
                                    @if(is_writable(storage_path('app/public')))
                                        <span class="badge bg-success">Writable</span>
                                    @else
                                        <span class="badge bg-danger">Not Writable</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>foto_siswa Directory</td>
                                <td>{{ storage_path('app/public/foto_siswa') }}</td>
                                <td>
                                    @if(is_dir(storage_path('app/public/foto_siswa')))
                                        <span class="badge bg-success">Exists</span>
                                    @else
                                        <span class="badge bg-warning">Missing</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>Public Storage Link</td>
                                <td>{{ public_path('storage') }}</td>
                                <td>
                                    @if(file_exists(public_path('storage')))
                                        <span class="badge bg-success">Linked</span>
                                    @else
                                        <span class="badge bg-danger">Not Linked</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>Upload Max Filesize</td>
                                <td>{{ ini_get('upload_max_filesize') }}</td>
                                <td><span class="badge bg-info">PHP Config</span></td>
                            </tr>
                            <tr>
                                <td>Post Max Size</td>
                                <td>{{ ini_get('post_max_size') }}</td>
                                <td><span class="badge bg-info">PHP Config</span></td>
                            </tr>
                            <tr>
                                <td>File Uploads</td>
                                <td>{{ ini_get('file_uploads') ? 'ON' : 'OFF' }}</td>
                                <td>
                                    @if(ini_get('file_uploads'))
                                        <span class="badge bg-success">Enabled</span>
                                    @else
                                        <span class="badge bg-danger">Disabled</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <h5>Recent Uploads</h5>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Siswa</th>
                                    <th>Foto</th>
                                    <th>Path</th>
                                    <th>Preview</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $siswa_with_foto = \App\Models\Siswa::whereNotNull('foto')->where('foto', '!=', '')->latest()->take(5)->get();
                                @endphp
                                @foreach($siswa_with_foto as $siswa)
                                <tr>
                                    <td>{{ $siswa->nama }}</td>
                                    <td>{{ $siswa->foto }}</td>
                                    <td>
                                        @if(file_exists(storage_path('app/public/' . $siswa->foto)))
                                            <span class="badge bg-success">Exists</span>
                                        @else
                                            <span class="badge bg-danger">Missing</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($siswa->foto && file_exists(storage_path('app/public/' . $siswa->foto)))
                                            <img src="{{ asset('storage/' . $siswa->foto) }}" style="max-width: 50px; height: auto;" alt="Preview">
                                        @else
                                            <span class="text-muted">No image</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                                @if($siswa_with_foto->count() == 0)
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No uploads found</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
