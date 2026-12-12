@extends('layouts.admin')

@section('title', 'Data Donasi')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 font-heading fw-bold mb-0">Data Donasi Masuk</h1>
            <p class="small mb-0">Donasi online tercatat otomatis dan tidak dapat diubah atau dihapus.</p>
        </div>
        <a href="{{ route('admin.donasi.create') }}" class="btn btn-primary-panti">
            <i class="bi bi-plus-circle me-1"></i> Catat Donasi Offline
        </a>
    </div>

    <div class="panti-card p-3 p-md-4 mb-4">
        <form action="{{ route('admin.donasi.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-sm-5 col-md-4">
                <label for="bulan" class="form-label small fw-semibold">Filter Bulan</label>
                <input type="month" id="bulan" name="bulan" class="form-control" value="{{ $bulanFilter !== 'semua' ? $bulanFilter : '' }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary-panti"><i class="bi bi-funnel me-1"></i> Terapkan</button>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.donasi.index', ['bulan' => 'semua']) }}" class="btn btn-outline-primary-panti">Semua Bulan</a>
            </div>
            <div class="col-md text-md-end mt-3 mt-md-0">
                <div class="small">Rekap Total Donasi Uang (Filter Aktif)</div>
                <div class="fs-4 font-heading fw-bold text-primary-panti">Rp {{ number_format($totalRekapUang, 0, ',', '.') }}</div>
            </div>
        </form>
    </div>

    <div class="panti-card p-3 p-md-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0 panti-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Donatur</th>
                        <th>Peruntukan</th>
                        <th>Jenis</th>
                        <th>Nominal / Barang</th>
                        <th>Sumber</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarDonasi as $donasi)
                        <tr>
                            <td>{{ $donasi->tanggal->translatedFormat('d M Y') }}</td>
                            <td class="fw-semibold">{{ $donasi->nama_donatur }}</td>
                            <td>{{ $donasi->anakAsuh ? $donasi->anakAsuh->nama_anak : 'Umum' }}</td>
                            <td>{{ $donasi->jenis_donasi }}</td>
                            <td>
                                @if ($donasi->jenis_donasi === 'Uang')
                                    <strong>Rp {{ number_format($donasi->nilai, 0, ',', '.') }}</strong>
                                @else
                                    <span>{{ $donasi->keterangan_barang }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $donasi->sumber === 'Online' ? 'panti-badge-primary' : 'panti-badge-accent' }}">
                                    {{ $donasi->sumber }}
                                </span>
                            </td>
                            <td class="text-end">
                                @if ($donasi->sumber === 'Offline')
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.donasi.edit', $donasi->id_donasi) }}" class="btn btn-sm btn-accent">
                                            <i class="bi bi-pencil-square"></i> Ubah
                                        </a>
                                        <form action="{{ route('admin.donasi.destroy', $donasi->id_donasi) }}" method="POST" onsubmit="return confirm('Hapus catatan donasi offline ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-primary-panti">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="small"><i class="bi bi-lock-fill me-1"></i>Terkunci</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">Tidak ada data donasi pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection