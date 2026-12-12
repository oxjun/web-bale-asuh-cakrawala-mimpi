@extends('layouts.admin')

@section('title', 'Jadwal Kegiatan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 font-heading fw-bold mb-0">Jadwal Kegiatan Panti</h1>
        <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary-panti">
            <i class="bi bi-plus-circle me-1"></i> Tambah Jadwal
        </a>
    </div>

    <div class="panti-card p-3 p-md-4 mb-4">
        <form action="{{ route('admin.jadwal.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-sm-5 col-md-4">
                <label for="bulan" class="form-label small fw-semibold">Filter Bulan</label>
                <input type="month" id="bulan" name="bulan" class="form-control" value="{{ $bulanFilter !== 'semua' ? $bulanFilter : '' }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary-panti"><i class="bi bi-funnel me-1"></i> Terapkan</button>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.jadwal.index', ['bulan' => 'semua']) }}" class="btn btn-outline-primary-panti">Semua Bulan</a>
            </div>
        </form>
    </div>

    <div class="panti-card p-3 p-md-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0 panti-table">
                <thead>
                    <tr>
                        <th>Tanggal & Waktu</th>
                        <th>Nama Kegiatan</th>
                        <th>Jenis</th>
                        <th>Penanggung Jawab</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarJadwal as $jadwal)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $jadwal->tanggal->translatedFormat('d M Y') }}</div>
                                <div class="small">{{ \Illuminate\Support\Str::substr($jadwal->jam_mulai, 0, 5) }} - {{ \Illuminate\Support\Str::substr($jadwal->jam_selesai, 0, 5) }} WIB</div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $jadwal->nama_kegiatan }}</div>
                                @if ($jadwal->keterangan)
                                    <div class="small">{{ $jadwal->keterangan }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $jadwal->jenis === 'Rutin' ? 'panti-badge-primary' : 'panti-badge-accent' }}">
                                    {{ $jadwal->jenis }}
                                </span>
                            </td>
                            <td>{{ $jadwal->penanggung_jawab }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.jadwal.edit', $jadwal->id_jadwal) }}" class="btn btn-sm btn-accent">
                                        <i class="bi bi-pencil-square"></i> Ubah
                                    </a>
                                    <form action="{{ route('admin.jadwal.destroy', $jadwal->id_jadwal) }}" method="POST" onsubmit="return confirm('Hapus jadwal kegiatan ini?')">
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
                            <td colspan="5" class="text-center py-4">Belum ada jadwal kegiatan pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection