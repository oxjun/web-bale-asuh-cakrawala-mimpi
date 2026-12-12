@extends('layouts.admin')

@section('title', 'Kebutuhan Harian')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 font-heading fw-bold mb-0">Kebutuhan Harian Panti</h1>
        <a href="{{ route('admin.kebutuhan.create') }}" class="btn btn-primary-panti">
            <i class="bi bi-plus-circle me-1"></i> Tambah Kebutuhan
        </a>
    </div>

    <div class="panti-card p-3 p-md-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0 panti-table">
                <thead>
                    <tr>
                        <th>Nama Kebutuhan</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Tanggal Input</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarKebutuhan as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->nama_kebutuhan }}</td>
                            <td><span class="badge panti-badge-outline">{{ $item->kategori }}</span></td>
                            <td>{{ $item->jumlah }}</td>
                            <td>{{ $item->tanggal_input->translatedFormat('d M Y') }}</td>
                            <td>
                                <span class="badge {{ $item->status === 'Sudah Terpenuhi' ? 'panti-badge-primary' : 'panti-badge-accent' }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                    <form action="{{ route('admin.kebutuhan.toggle-status', $item->id_kebutuhan) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-primary-panti">
                                            <i class="bi bi-arrow-repeat"></i>
                                            {{ $item->status === 'Belum Terpenuhi' ? 'Tandai Terpenuhi' : 'Tandai Belum' }}
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.kebutuhan.edit', $item->id_kebutuhan) }}" class="btn btn-sm btn-accent">
                                        <i class="bi bi-pencil-square"></i> Ubah
                                    </a>
                                    <form action="{{ route('admin.kebutuhan.destroy', $item->id_kebutuhan) }}" method="POST" onsubmit="return confirm('Hapus kebutuhan ini?')">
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
                            <td colspan="6" class="text-center py-4">Belum ada data kebutuhan harian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection