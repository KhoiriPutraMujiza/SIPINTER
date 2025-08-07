@extends('layouts.app')

@section('content')
    <!-- Header Halaman -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Lokasi Kantor</h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Lokasi Kantor</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('lokasi-kantor.update', $lokasiKantor->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <h5 class="mb-3 text-gray-800">Informasi Kantor</h5>
                <div class="form-group">
                    <label for="nama_kantor">Nama Kantor / ATM <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nama_kantor') is-invalid @enderror" id="nama_kantor" name="nama_kantor" value="{{ old('nama_kantor', $lokasiKantor->nama_kantor) }}" placeholder="Contoh: Kantor Cabang Utama Pekanbaru">
                    @error('nama_kantor')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="alamat">Alamat Lengkap <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat lengkap lokasi kantor">{{ old('alamat', $lokasiKantor->alamat) }}</textarea>
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="telepon">Nomor Telepon <span class="text-secondary">(Opsional)</span></label>
                    <input type="text" class="form-control @error('telepon') is-invalid @enderror" id="telepon" name="telepon" value="{{ old('telepon', $lokasiKantor->telepon) }}" placeholder="Contoh: 0761123456">
                    @error('telepon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr class="my-4">

                <h5 class="mb-3 text-gray-800">Informasi Wilayah</h5>
                <div class="form-group">
                    <label for="provinsi_id_edit">Provinsi <span class="text-danger">*</span></label>
                    <select class="form-control @error('provinsi_id') is-invalid @enderror" id="provinsi_id_edit" name="provinsi_id">
                        <option value="">-- Pilih Provinsi --</option>
                        @foreach ($provinsis as $provinsi)
                            <option value="{{ $provinsi->id }}" {{ old('provinsi_id', $lokasiKantor->kabKota->provinsi_id ?? '') == $provinsi->id ? 'selected' : '' }}>
                                {{ $provinsi->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('provinsi_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="kab_kota_id">Kabupaten / Kota <span class="text-danger">*</span></label>
                    <select class="form-control @error('kab_kota_id') is-invalid @enderror" id="kab_kota_id" name="kab_kota_id">
                        <option value="">-- Pilih Kab/Kota --</option>
                        {{-- Opsi akan diisi oleh JavaScript --}}
                    </select>
                    @error('kab_kota_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('lokasi-kantor.index') }}" class="btn btn-secondary mr-2">Kembali</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Perbarui Lokasi
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const provinsiSelect = document.getElementById('provinsi_id_edit');
        const kabKotaSelect = document.getElementById('kab_kota_id');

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

        // Memuat pilihan awal saat halaman dimuat
        const initialProvinsiId = provinsiSelect.value;
        const initialKabKotaId = "{{ old('kab_kota_id', $lokasiKantor->kab_kota_id ?? '') }}"; // Mengambil dari old() atau data lokasiKantor

        if (initialProvinsiId) {
            loadKabKotas(initialProvinsiId, initialKabKotaId);
        }
    });
</script>
@endpush
