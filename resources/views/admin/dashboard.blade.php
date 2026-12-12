@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 font-heading fw-bold mb-0">Dashboard Pengelola</h1>
            <p class="small mb-0">Ringkasan operasional {{ config('panti.nama') }}</p>
        </div>
        <span class="badge panti-badge-primary px-3 py-2">{{ now()->translatedFormat('l, d F Y') }}</span>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="panti-card p-4 h-100">
                <div class="small fw-semibold mb-1"><i class="bi bi-cash-stack text-primary-panti me-1"></i> Total Donasi Uang Bulan Ini</div>
                <div class="fs-3 font-heading fw-bold text-primary-panti">Rp {{ number_format($totalDonasiBulanIni, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="panti-card p-4 h-100">
                <div class="small fw-semibold mb-1"><i class="bi bi-box-seam text-primary-panti me-1"></i> Kebutuhan Belum Terpenuhi</div>
                <div class="fs-3 font-heading fw-bold text-primary-panti">{{ $kebutuhanBelumTerpenuhi->count() }} Item</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="panti-card p-4 h-100">
                <div class="small fw-semibold mb-1"><i class="bi bi-people-fill text-primary-panti me-1"></i> Total Anak Asuh Aktif</div>
                <div class="fs-3 font-heading fw-bold text-primary-panti">{{ $totalAnakAsuh }} Anak</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="panti-card p-4 h-100">
                <h2 class="h5 font-heading fw-bold text-primary-panti mb-3">Grafik Donasi Uang 6 Bulan Terakhir</h2>
                <div style="position: relative; height: 290px;">
                    <canvas id="chartDonasi6Bulan"
                        data-labels='@json($chartLabels)'
                        data-offline='@json($chartOffline)'
                        data-online='@json($chartOnline)'></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="panti-card p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 font-heading fw-bold text-primary-panti mb-0">Kegiatan 7 Hari ke Depan</h2>
                    <a href="{{ route('admin.jadwal.index') }}" class="small text-primary-panti fw-semibold">Kelola</a>
                </div>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                    @forelse ($kegiatan7Hari as $jadwal)
                        <li class="panti-highlight-box p-2">
                            <div class="fw-semibold small">{{ $jadwal->nama_kegiatan }}</div>
                            <div class="tiny-text">{{ $jadwal->tanggal->translatedFormat('d M Y') }} • {{ \Illuminate\Support\Str::substr($jadwal->jam_mulai, 0, 5) }} - {{ \Illuminate\Support\Str::substr($jadwal->jam_selesai, 0, 5) }}</div>
                        </li>
                    @empty
                        <li class="small">Tidak ada jadwal dalam 7 hari ke depan.</li>
                    @endforelse
                </ul>
            </div>

            <div class="panti-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 font-heading fw-bold text-primary-panti mb-0">Kebutuhan Belum Terpenuhi</h2>
                    <a href="{{ route('admin.kebutuhan.index') }}" class="small text-primary-panti fw-semibold">Kelola</a>
                </div>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                    @forelse ($kebutuhanBelumTerpenuhi->take(5) as $keb)
                        <li class="d-flex justify-content-between align-items-center border-bottom pb-2">
                            <span class="small fw-medium">{{ $keb->nama_kebutuhan }}</span>
                            <span class="badge panti-badge-accent">{{ $keb->jumlah }}</span>
                        </li>
                    @empty
                        <li class="small">Semua kebutuhan telah terpenuhi.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
@endpush