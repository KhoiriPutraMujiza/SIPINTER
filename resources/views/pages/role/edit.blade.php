@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Role</h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Role</h6>
        </div>
        <div class="card-body">
            {{-- Perhatikan, action mengarah ke rute 'update' dan menggunakan @method('PUT') --}}
            <form action="{{ route('role.update', $role->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                {{-- Form untuk Nama Role --}}
                <div class="form-group">
                    <label for="name">Nama Role</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $role->name) }}">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                {{-- Form untuk Deskripsi --}}
                <div class="form-group">
                    <label for="description">Deskripsi (Opsional)</label>
                    <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $role->description) }}</textarea>
                </div>
                
                <a href="{{ route('role.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Perbarui Role
                </button>
            </form>
        </div>
    </div>
@endsection