@extends('layouts.admin')

@section('title', 'Ubah Anak Asuh')

@section('content')
    <div class="mb-4">
        <h1 class="h3 font-heading fw-bold mb-0">Ubah Data Anak Asuh</h1>
    </div>

    <div class="panti-card p-4" style="max-width: 680px;">
        <form action="{{ route('admin.anak-asuh.update', $anakAsuh->id_anak) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_anak" class="form-label fw-medium">Nama Lengkap Anak</label>
                <input type="text" class="form-control @error('nama_anak') is-invalid @enderror" id="nama_anak" name="nama_anak" value="{{ old('nama_anak', $anakAsuh->nama_anak) }}" required>
                @error('nama_anak')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="jenis_kelamin" class="form-label fw-medium">Jenis Kelamin</label>
                <select name="jenis_kelamin" id="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                    <option value="L" {{ old('jenis_kelamin', $anakAsuh->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                    <option value="P" {{ old('jenis_kelamin', $anakAsuh->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                </select>
                @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="tanggal_lahir" class="form-label fw-medium">Tanggal Lahir (Opsional)</label>
                <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $anakAsuh->tanggal_lahir?->format('Y-m-d')) }}">
                @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4">
                <label for="tanggal_masuk" class="form-label fw-medium">Tanggal Masuk Panti</label>
                <input type="date" class="form-control @error('tanggal_masuk') is-invalid @enderror" id="tanggal_masuk" name="tanggal_masuk" value="{{ old('tanggal_masuk', $anakAsuh->tanggal_masuk->format('Y-m-d')) }}" required>
                @error('tanggal_masuk')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary-panti"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
                <a href="{{ route('admin.anak-asuh.index') }}" class="btn btn-outline-primary-panti">Batal</a>
            </div>
        </form>
    </div>
@endsection