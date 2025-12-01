@extends('layouts.app_sneat_superadmin')

@section('content')
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Manajemen Lembaga /</span> Daftar Lembaga</h4>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Lembaga</h5>
        <a href="{{ route('admin.lembaga.create') }}" class="btn btn-primary">
            <i class="bx bx-plus"></i> Tambah Lembaga
        </a>
    </div>
    <div class="table-responsive text-nowrap">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Lembaga</th>
                    <th>Jenis</th>
                    <th>Alamat</th>
                    <th>Kepala Lembaga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @forelse ($lembaga as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>
                        @if($item->jenis == 'MI')
                            MI (Madrasah Ibtidaiyah)
                        @elseif($item->jenis == 'MTs')
                            MTs (Madrasah Tsanawiyah)
                        @elseif($item->jenis == 'MA')
                            MA (Madrasah Aliyah)
                        @else
                            {{ $item->jenis }}
                        @endif
                    </td>
                    <td>{{ $item->alamat }}</td>
                    <td>{{ $item->kepala_sekolah ?? '-' }}</td>
                    <td>
                        <span class="badge bg-{{ $item->status ? 'success' : 'danger' }}">
                            {{ $item->status ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td>
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ route('admin.lembaga.edit', $item->id) }}">
                                    <i class="bx bx-edit-alt me-1"></i> Edit
                                </a>
                                <a class="dropdown-item toggle-status" href="javascript:void(0);" 
                                   data-id="{{ $item->id }}" 
                                   data-status="{{ $item->status }}">
                                    <i class="bx bx-{{ $item->status ? 'power-off' : 'check' }} me-1"></i> 
                                    {{ $item->status ? 'Nonaktifkan' : 'Aktifkan' }}
                                </a>
                                <a class="dropdown-item" href="{{ route('admin.lembaga.show', $item->id) }}">
                                    <i class="bx bx-detail me-1"></i> Detail
                                </a>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data lembaga</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $lembaga->links() }}
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function() {
        $('.toggle-status').on('click', function() {
            let id = $(this).data('id');
            let status = $(this).data('status');
            let confirmMessage = status 
                ? 'Apakah Anda yakin ingin menonaktifkan lembaga ini?' 
                : 'Apakah Anda yakin ingin mengaktifkan lembaga ini?';
                
            if (confirm(confirmMessage)) {
                $.ajax({
                    url: `{{ url('admin/lembaga') }}/${id}/toggle-status`,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        alert(response.message);
                        location.reload();
                    },
                    error: function(xhr) {
                        alert('Terjadi kesalahan. Silakan coba lagi.');
                    }
                });
            }
        });
    });
</script>
@endpush
