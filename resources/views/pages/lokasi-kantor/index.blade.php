@extends('layouts.app')

@section('content')
    <!-- Header Halaman -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manajemen Lokasi Kantor</h1>
        {{-- Tombol "Tambah Lokasi Baru" hanya tampil jika pengguna adalah Admin --}}
        @if(Auth::check() && Auth::user()->role && Auth::user()->role->name == 'Admin')
            <a href="{{ route('lokasi-kantor.create') }}" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Lokasi Baru
            </a>
        @endif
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

    {{-- Form Filter --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Data Lokasi</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('lokasi-kantor.index') }}" method="GET">
                <div class="form-row align-items-end"> {{-- Menggunakan align-items-end untuk perataan vertikal --}}
                    <div class="form-group col-md-5 mb-0"> {{-- Mengurangi mb-4 menjadi mb-0 --}}
                        <label for="provinsi">Provinsi</label>
                        <select class="form-control" id="provinsi" name="provinsi_id">
                            <option value="">-- Pilih Provinsi --</option>
                            @foreach ($provinsis as $provinsi)
                                <option value="{{ $provinsi->id }}" {{ request('provinsi_id') == $provinsi->id ? 'selected' : '' }}>
                                    {{ $provinsi->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-5 mb-0"> {{-- Mengurangi mb-4 menjadi mb-0 --}}
                        <label for="kab_kota">Kabupaten/Kota</label>
                        <select class="form-control" id="kab_kota" name="kab_kota_id">
                            <option value="">-- Pilih Kab/Kota --</option>
                            {{-- Data kabKotas akan diisi melalui JavaScript berdasarkan pilihan provinsi --}}
                            @foreach ($kabKotas as $kabKota)
                                <option value="{{ $kabKota->id }}" {{ request('kab_kota_id') == $kabKota->id ? 'selected' : '' }}>
                                    {{ $kabKota->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-2 mb-0"> {{-- Tombol Cari di kolom terpisah --}}
                        <button type="submit" class="btn btn-primary btn-block"> {{-- btn-block agar tombol memenuhi lebar kolom --}}
                            <i class="fas fa-search"></i> Cari
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Konten Tabel --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Lokasi Kantor</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nama Kantor</th>
                            <th>Alamat</th>
                            <th>Telepon</th>
                            <th>Kab/Kota</th>
                            {{-- Kolom Aksi hanya tampil jika pengguna adalah Admin --}}
                            @if(Auth::check() && Auth::user()->role && Auth::user()->role->name == 'Admin')
                                <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lokasiKantors as $lokasiKantor)
                            <tr class="text-center">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $lokasiKantor->nama_kantor }}</td>
                                <td>{{ $lokasiKantor->alamat }}</td>
                                <td>{{ $lokasiKantor->telepon ?? '-' }}</td>
                                <td><span class="badge badge-primary">{{ $lokasiKantor->kabKota->nama ?? '-' }}</span></td> {{-- Tambah badge untuk Kab/Kota --}}
                                {{-- Kolom Aksi hanya tampil jika pengguna adalah Admin --}}
                                @if(Auth::check() && Auth::user()->role && Auth::user()->role->name == 'Admin')
                                    <td>
                                        <a href="{{ route('lokasi-kantor.edit', $lokasiKantor->id) }}" class="btn btn-warning btn-sm mb-1">
                                            <i class="fas fa-edit fa-fw"></i>
                                        </a>
                                        <form id="delete-lokasi-form-{{ $lokasiKantor->id }}" action="{{ route('lokasi-kantor.destroy', $lokasiKantor->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger btn-sm mb-1" onclick="confirmAction('delete-lokasi-form-{{ $lokasiKantor->id }}', 'Hapus Lokasi', 'Apakah Anda yakin ingin menghapus lokasi kantor ini?', 'Ya, Hapus!')">
                                                <i class="fas fa-trash fa-fw"></i>
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ Auth::check() && Auth::user()->role && Auth::user()->role->name == 'Admin' ? '6' : '5' }}" class="text-center">Tidak ada data lokasi kantor.</td>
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
    // Fungsi confirmAction (SweetAlert)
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

    // JavaScript untuk filter dinamis (Provinsi -> Kab/Kota)
    document.addEventListener('DOMContentLoaded', function () {
        const provinsiSelect = document.getElementById('provinsi');
        const kabKotaSelect = document.getElementById('kab_kota');

        // Mengambil semua data kabKotas dari PHP ke JavaScript
        const allKabKotas = @json($kabKotas);

        function loadKabKotas(selectedProvinsiId, selectedKabKotaId = null) {
            kabKotaSelect.innerHTML = '<option value="">-- Pilih Kab/Kota --</option>';

            if (selectedProvinsiId) {
                const filteredKabKotas = allKabKotas.filter(kabKota => kabKota.provinsi_id == selectedProvinsiId);
                filteredKabKotas.forEach(kabKota => {
                    const option = document.createElement('option');
                    option.value = kabKota.id;
                    option.textContent = kabKota.nama;
                    if (selectedKabKotaId && kabKota.id == selectedKabKotaId) {
                        option.selected = true;
                    }
                    kabKotaSelect.appendChild(option);
                });
            }
        }

        // Event listener untuk perubahan Provinsi
        provinsiSelect.addEventListener('change', function () {
            loadKabKotas(this.value);
        });

        // Memuat ulang pilihan saat halaman dimuat (jika ada nilai yang dipilih dari request sebelumnya)
        const initialProvinsiId = provinsiSelect.value;
        const initialKabKotaId = kabKotaSelect.value;

        if (initialProvinsiId) {
            loadKabKotas(initialProvinsiId, initialKabKotaId);
        }
    });
</script>
@endpush
