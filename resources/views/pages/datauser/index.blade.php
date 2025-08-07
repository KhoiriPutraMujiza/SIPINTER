@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manajemen Data User</h1>
        <a href="{{ route('datauser.create') }}" class="btn btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah User
        </a>
    </div>

    {{-- Notifikasi Sukses/Error --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Konten Tabel --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar User</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr class="text-center">
                            <th>NIP</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Unit Kantor</th>
                            <th>No. HP</th>
                            <th>Jabatan</th>
                            <th>Role</th>
                            <th>Status Aktif</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr class="text-center">
                                <td>{{ $user->nip }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->office_unit ?? '-' }}</td>
                                <td>{{ $user->phone_number ?? '-' }}</td>
                                <td>{{ $user->position ?? '-' }}</td>
                                <td><span class="badge badge-info">{{ $user->role->name ?? 'Tidak Ada' }}</span></td>
                                <td>
                                    @if ($user->is_active)
                                        <span class="badge badge-success">Aktif</span>
                                    @else
                                        <span class="badge badge-danger">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('datauser.edit', $user->id) }}" class="btn btn-warning btn-sm mb-1">
                                        <i class="fas fa-edit fa-fw"></i>
                                    </a>
                                    <form id="reset-form-{{ $user->id }}" action="{{ route('datauser.reset-password', $user->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="button" class="btn btn-info btn-sm mb-1" onclick="confirmAction('reset-form-{{ $user->id }}', 'Reset Password', 'Apakah Anda yakin ingin mereset password user ini? Password akan direset menjadi \'password\'.', 'Ya, Reset!')">
                                            <i class="fas fa-key fa-fw"></i>
                                        </button>
                                    </form>
                                    <form id="toggle-form-{{ $user->id }}" action="{{ route('datauser.toggle-status', $user->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="button" class="btn {{ $user->is_active ? 'btn-secondary' : 'btn-success' }} btn-sm mb-1" onclick="confirmAction('toggle-form-{{ $user->id }}', 'Ubah Status', 'Apakah Anda yakin ingin mengubah status user ini?', 'Ya, Ubah Status!')">
                                            <i class="fas fa-power-off fa-fw"></i>
                                        </button>
                                    </form>
                                    <form id="delete-form-{{ $user->id }}" action="{{ route('datauser.destroy', $user->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-danger btn-sm mb-1" onclick="confirmAction('delete-form-{{ $user->id }}', 'Hapus User', 'Apakah Anda yakin ingin menghapus user ini? Tindakan ini tidak dapat dibatalkan.', 'Ya, Hapus!')">
                                            <i class="fas fa-trash fa-fw"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">Tidak ada data user.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function confirmAction(formId, title, text, confirmButtonText) {
    Swal.fire({
        title: title,
        text: text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: confirmButtonText,
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(formId).submit();
        }
    });
}
</script>
@endpush