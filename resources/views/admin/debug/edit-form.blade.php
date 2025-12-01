@extends('layouts.app_sneat_superadmin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">🔧 DEBUG: Edit Form Test</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <strong>Test Purpose:</strong> Verify if user data populates in edit form properly
                    </div>
                    
                    <!-- Debug Information -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6>📋 Debug Information</h6>
                        </div>
                        <div class="card-body">
                            <pre>{{ json_encode($debugInfo, JSON_PRETTY_PRINT) }}</pre>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- The Actual Edit Form (Same as original) -->
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <h5 class="card-header">🧪 TEST: Edit User - {{ $user->name }}</h5>
                <div class="card-body">
                    {!! Form::model($user, ['route' => ['admin.users.update', $user->id], 'method' => 'PUT']) !!}
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama</label>
                                {!! Form::text('name', null, ['class' => 'form-control', 'required', 'placeholder' => 'Masukkan nama lengkap']) !!}
                                <small class="text-muted">Expected: {{ $user->name }}</small>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                {!! Form::email('email', null, ['class' => 'form-control', 'required', 'placeholder' => 'email@example.com']) !!}
                                <small class="text-muted">Expected: {{ $user->email }}</small>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Nomor Telepon</label>
                                {!! Form::text('phone', null, ['class' => 'form-control', 'placeholder' => 'contoh: 08123456789']) !!}
                                <small class="text-muted">Expected: {{ $user->phone ?: '(empty)' }}</small>
                            </div>

                            <div class="mb-3">
                                <label for="nohp" class="form-label">Nomor HP (Legacy)</label>
                                {!! Form::text('nohp', null, ['class' => 'form-control', 'placeholder' => 'contoh: 08123456789']) !!}
                                <small class="text-muted">Expected: {{ $user->nohp ?: '(empty)' }}</small>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                {!! Form::select('jenis_kelamin', ['L' => 'Laki-laki', 'P' => 'Perempuan'], null, ['class' => 'form-control', 'placeholder' => 'Pilih Jenis Kelamin']) !!}
                                <small class="text-muted">Expected: {{ $user->jenis_kelamin ?: '(empty)' }}</small>
                            </div>

                            <div class="mb-3">
                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                {!! Form::date('tanggal_lahir', null, ['class' => 'form-control']) !!}
                                <small class="text-muted">Expected: {{ $user->tanggal_lahir ?: '(empty)' }}</small>
                            </div>

                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                {!! Form::textarea('alamat', null, ['class' => 'form-control', 'rows' => 3]) !!}
                                <small class="text-muted">Expected: {{ $user->alamat ?: '(empty)' }}</small>
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <div class="form-check form-switch">
                                    {!! Form::checkbox('status', 1, null, ['class' => 'form-check-input', 'id' => 'status']) !!}
                                    <label class="form-check-label" for="status">Aktif</label>
                                </div>
                                <small class="text-muted">Expected: {{ $user->status ? 'Checked (Active)' : 'Unchecked (Inactive)' }}</small>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">User Roles</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Role</th>
                                            <th>Lembaga</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($user->activeRoles as $role)
                                        <tr>
                                            <td>{{ $user->getRoleDisplayName($role->role_name) }}</td>
                                            <td>{{ $role->lembaga->nama ?? 'Tidak ada lembaga' }}</td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="2" class="text-center">Tidak ada role</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-warning">
                        <strong>🔍 Test Instructions:</strong>
                        <ol>
                            <li>Check if form fields are populated with user data</li>
                            <li>Compare with "Expected" values shown below each field</li>
                            <li>Verify that checkbox status matches expected state</li>
                            <li>Check browser console for JavaScript errors</li>
                        </ol>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                            ← Back to Users List
                        </a>
                        <div>
                            <button type="button" class="btn btn-info me-2" onclick="checkFormValues()">
                                🔧 Check Form Values
                            </button>
                            <button type="submit" class="btn btn-primary">
                                💾 Test Save
                            </button>
                        </div>
                    </div>

                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function checkFormValues() {
    const fields = ['name', 'email', 'phone', 'nohp', 'jenis_kelamin', 'tanggal_lahir', 'alamat'];
    const statusCheckbox = document.getElementById('status');
    
    console.log('=== FORM VALUES DEBUG ===');
    
    fields.forEach(field => {
        const element = document.querySelector(`[name="${field}"]`);
        if (element) {
            console.log(`${field}: "${element.value}"`);
        } else {
            console.log(`${field}: ELEMENT NOT FOUND`);
        }
    });
    
    console.log(`status checkbox: ${statusCheckbox ? (statusCheckbox.checked ? 'CHECKED' : 'UNCHECKED') : 'NOT FOUND'}`);
    
    alert('Form values logged to console. Press F12 to view.');
}

// Auto-check on page load
document.addEventListener('DOMContentLoaded', function() {
    console.log('Page loaded. Form::model() binding test:');
    checkFormValues();
});
</script>
@endsection
