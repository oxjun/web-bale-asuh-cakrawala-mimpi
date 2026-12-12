@extends('layouts.admin')

@section('title', 'Data Anak Asuh')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 font-heading fw-bold mb-0">Data Anak Asuh</h1>
        <a href="{{ route('admin.anak-asuh.create') }}" class="btn btn-primary-panti">
            <i class="bi bi-plus-circle me-1"></i> Tambah Anak Asuh
        </a>
    </div>

    <div class="panti-card p-3 p-md-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0 panti-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Anak</th>
                        <th>Jenis Kelamin</th>
                        <th>Tanggal Lahir</th>
                        <th>Tanggal Masuk</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($anakAsuh as $index => $anak)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $anak->nama_anak }}</td>
                            <td>{{ $anak->jenis_kelamin === 'L' ? 'Laki-laki (L)' : 'Perempuan (P)' }}</td>
                            <td>{{ $anak->tanggal_lahir ? $anak->tanggal_lahir->translatedFormat('d M Y') . ' (' . $anak->umur . ' th)' : '-' }}</td>
                            <td>{{ $anak->tanggal_masuk->translatedFormat('d M Y') }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.anak-asuh.edit', $anak->id_anak) }}" class="btn btn-sm btn-accent">
                                        <i class="bi bi-pencil-square"></i> Ubah
                                    </a>
                                    <form action="{{ route('admin.anak-asuh.destroy', $anak->id_anak) }}" method="POST" onsubmit="return confirm('Hapus data anak asuh ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-primary-panti">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">Belum ada data anak asuh.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection