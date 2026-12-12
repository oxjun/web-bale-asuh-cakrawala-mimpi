@extends('layouts.admin')

@section('title', 'Tambah Jadwal Kegiatan')

@section('content')
    <div class="mb-4">
        <h1 class="h3 font-heading fw-bold mb-0">Tambah Jadwal Kegiatan</h1>
    </div>

    <div class="panti-card p-4" style="max-width: 680px;">
        <form action="{{ route('admin.jadwal.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nama_kegiatan" class="form-label fw-medium">Nama Kegiatan</label>
                <input type="text" class="form-control @error('nama_kegiatan') is-invalid @enderror" id="nama_kegiatan" name="nama_kegiatan" value="{{ old('nama_kegiatan') }}" required>
                @error('nama_kegiatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label for="jenis" class="form-label fw-medium">Jenis Kegiatan</label>
                    <select name="jenis" id="jenis" class="form-select @error('jenis') is-invalid @enderror" required>
                        <option value="Rutin" {{ old('jenis', 'Rutin') === 'Rutin' ? 'selected' : '' }}>Rutin</option>
                        <option value="Insidental" {{ old('jenis') === 'Insidental' ? 'selected' : '' }}>Insidental</option>
                    </select>
                    @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-6">
                    <label for="tanggal" class="form-label fw-medium">Tanggal</label>
                    <input type="date" class="form-control @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" required>
                    @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label for="jam_mulai" class="form-label fw-medium">Jam Mulai</label>
                    <input type="time" class="form-control @error('jam_mulai') is-invalid @enderror" id="jam_mulai" name="jam_mulai" value="{{ old('jam_mulai') }}" required>
                    @error('jam_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-6">
                    <label for="jam_selesai" class="form-label fw-medium">Jam Selesai</label>
                    <input type="time" class="form-control @error('jam_selesai') is-invalid @enderror" id="jam_selesai" name="jam_selesai" value="{{ old('jam_selesai') }}" required>
                    @error('jam_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="penanggung_jawab" class="form-label fw-medium">Penanggung Jawab</label>
                <input type="text" class="form-control @error('penanggung_jawab') is-invalid @enderror" id="penanggung_jawab" name="penanggung_jawab" value="{{ old('penanggung_jawab') }}" required>
                @error('penanggung_jawab')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4">
                <label for="keterangan" class="form-label fw-medium">Keterangan (Opsional)</label>
                <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan" rows="3">{{ old('keterangan') }}</textarea>
                @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary-panti"><i class="bi bi-save me-1"></i> Simpan</button>
                <a href="{{ route('admin.jadwal.index') }}" class="btn btn-outline-primary-panti">Batal</a>
            </div>
        </form>
    </div>
@endsection