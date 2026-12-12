@extends('layouts.admin')

@section('title', 'Ubah Donasi Offline')

@section('content')
    <div class="mb-4">
        <h1 class="h3 font-heading fw-bold mb-0">Ubah Donasi Offline</h1>
    </div>

    <div class="panti-card p-4" style="max-width: 680px;">
        <form action="{{ route('admin.donasi.update', $donasi->id_donasi) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_donatur" class="form-label fw-medium">Nama Donatur</label>
                <input type="text" class="form-control @error('nama_donatur') is-invalid @enderror" id="nama_donatur" name="nama_donatur" value="{{ old('nama_donatur', $donasi->nama_donatur) }}" required>
                @error('nama_donatur')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="id_anak" class="form-label fw-medium">Peruntukan Anak Asuh (Opsional)</label>
                <select name="id_anak" id="id_anak" class="form-select">
                    <option value="">Operasional Umum Panti</option>
                    @foreach ($daftarAnak as $anak)
                        <option value="{{ $anak->id_anak }}" {{ (string) old('id_anak', $donasi->id_anak) === (string) $anak->id_anak ? 'selected' : '' }}>{{ $anak->nama_anak }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="jenis_donasi" class="form-label fw-medium">Jenis Donasi</label>
                <select name="jenis_donasi" id="jenis_donasi" class="form-select @error('jenis_donasi') is-invalid @enderror" required>
                    <option value="Uang" {{ old('jenis_donasi', $donasi->jenis_donasi) === 'Uang' ? 'selected' : '' }}>Uang</option>
                    <option value="Barang" {{ old('jenis_donasi', $donasi->jenis_donasi) === 'Barang' ? 'selected' : '' }}>Barang</option>
                </select>
                @error('jenis_donasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3" id="wrapNilaiUang">
                <label for="nilai" class="form-label fw-medium">Nominal Uang (Rp)</label>
                <input type="number" min="0" class="form-control @error('nilai') is-invalid @enderror" id="nilai" name="nilai" value="{{ old('nilai', $donasi->nilai) }}">
                @error('nilai')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3" id="wrapKeteranganBarang">
                <label for="keterangan_barang" class="form-label fw-medium">Keterangan Barang / Catatan</label>
                <textarea class="form-control @error('keterangan_barang') is-invalid @enderror" id="keterangan_barang" name="keterangan_barang" rows="3">{{ old('keterangan_barang', $donasi->keterangan_barang) }}</textarea>
                @error('keterangan_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4">
                <label for="tanggal" class="form-label fw-medium">Tanggal Diterima</label>
                <input type="date" class="form-control @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal" value="{{ old('tanggal', $donasi->tanggal->format('Y-m-d')) }}" required>
                @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary-panti"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
                <a href="{{ route('admin.donasi.index') }}" class="btn btn-outline-primary-panti">Batal</a>
            </div>
        </form>
    </div>
@endsection