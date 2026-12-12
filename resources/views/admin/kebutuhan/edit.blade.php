@extends('layouts.admin')

@section('title', 'Ubah Kebutuhan Harian')

@section('content')
    <div class="mb-4">
        <h1 class="h3 font-heading fw-bold mb-0">Ubah Kebutuhan Harian</h1>
    </div>

    <div class="panti-card p-4" style="max-width: 680px;">
        <form action="{{ route('admin.kebutuhan.update', $kebutuhan->id_kebutuhan) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_kebutuhan" class="form-label fw-medium">Nama Kebutuhan</label>
                <input type="text" class="form-control @error('nama_kebutuhan') is-invalid @enderror" id="nama_kebutuhan" name="nama_kebutuhan" value="{{ old('nama_kebutuhan', $kebutuhan->nama_kebutuhan) }}" required>
                @error('nama_kebutuhan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="kategori" class="form-label fw-medium">Kategori</label>
                <select name="kategori" id="kategori" class="form-select" required>
                    @foreach (['Makanan', 'Kebersihan', 'Kesehatan', 'Lainnya'] as $kat)
                        <option value="{{ $kat }}" {{ old('kategori', $kebutuhan->kategori) === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="jumlah" class="form-label fw-medium">Jumlah & Satuan</label>
                <input type="text" class="form-control @error('jumlah') is-invalid @enderror" id="jumlah" name="jumlah" value="{{ old('jumlah', $kebutuhan->jumlah) }}" required>
                @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="status" class="form-label fw-medium">Status</label>
                <select name="status" id="status" class="form-select" required>
                    <option value="Belum Terpenuhi" {{ old('status', $kebutuhan->status) === 'Belum Terpenuhi' ? 'selected' : '' }}>Belum Terpenuhi</option>
                    <option value="Sudah Terpenuhi" {{ old('status', $kebutuhan->status) === 'Sudah Terpenuhi' ? 'selected' : '' }}>Sudah Terpenuhi</option>
                </select>
            </div>

            <div class="mb-4">
                <label for="tanggal_input" class="form-label fw-medium">Tanggal Input</label>
                <input type="date" class="form-control @error('tanggal_input') is-invalid @enderror" id="tanggal_input" name="tanggal_input" value="{{ old('tanggal_input', $kebutuhan->tanggal_input->format('Y-m-d')) }}" required>
                @error('tanggal_input')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary-panti"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
                <a href="{{ route('admin.kebutuhan.index') }}" class="btn btn-outline-primary-panti">Batal</a>
            </div>
        </form>
    </div>
@endsection