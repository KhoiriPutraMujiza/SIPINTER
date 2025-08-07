@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Data User</h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit User</h6>
        </div>
        <div class="card-body">
            {{-- Perhatikan, action mengarah ke rute 'update' dan menggunakan @method('PUT') --}}
            <form action="{{ route('datauser.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                {{-- Bagian Informasi Pribadi --}}
                <h5 class="mb-3 text-gray-800">Informasi Pribadi</h5>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="nip">NIP <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nip') is-invalid @enderror" id="nip" name="nip" value="{{ old('nip', $user->nip) }}" placeholder="Masukkan NIP">
                        @error('nip')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="name">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" placeholder="Masukkan Nama Lengkap">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="email">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" placeholder="Masukkan Email">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="noHp">Nomor Telepon <span class="text-secondary">(Opsional)</span></label>
                        <input type="text" class="form-control @error('noHp') is-invalid @enderror" id="noHp" name="noHp" value="{{ old('noHp', $user->phone_number) }}" placeholder="Contoh: 081234567890">
                        @error('noHp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr class="my-4">

                {{-- Bagian Informasi Jabatan dan Role --}}
                <h5 class="mb-3 text-gray-800">Informasi Organisasi</h5>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="unitKantor">Unit Kantor <span class="text-secondary">(Opsional)</span></label>
                        <input type="text" class="form-control @error('unitKantor') is-invalid @enderror" id="unitKantor" name="unitKantor" value="{{ old('unitKantor', $user->office_unit) }}" placeholder="Masukkan Unit Kantor">
                        @error('unitKantor')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="jabatan">Jabatan <span class="text-secondary">(Opsional)</span></label>
                        <input type="text" class="form-control @error('jabatan') is-invalid @enderror" id="jabatan" name="jabatan" value="{{ old('jabatan', $user->position) }}" placeholder="Masukkan Jabatan">
                        @error('jabatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="role_id">Role User <span class="text-danger">*</span></label>
                    <select class="form-control @error('role_id') is-invalid @enderror" id="role_id" name="role_id">
                        <option value="">-- Pilih Role --</option>
                        {{-- Memanggil data roles dari controller --}}
                        @foreach ($roles as $role)
                            {{-- Memilih role yang sedang dimiliki user --}}
                            <option value="{{ $role->id }}" {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('role_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('datauser.index') }}" class="btn btn-secondary mr-2">Kembali</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Perbarui User
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection