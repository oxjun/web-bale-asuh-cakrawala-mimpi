@extends('layouts.app')

@section('title', 'Jadwal Kegiatan')

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="mb-4">
                <h1 class="h2 font-heading fw-bold mb-1">Kegiatan {{ config('panti.nama') }}</h1>
                <p class="mb-0">Agenda pembinaan harian, pendidikan, kesehatan, dan kegiatan bersama para donatur.</p>
            </div>

            <div class="mb-5">
                <h2 class="h4 font-heading fw-bold text-primary-panti mb-3"><i class="bi bi-calendar-event-fill me-2"></i>Kegiatan Mendatang</h2>
                <div class="row g-3">
                    @forelse ($kegiatanMendatang as $item)
                        <div class="col-md-6">
                            <div class="panti-card p-4 h-100">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <h3 class="h5 font-heading fw-bold mb-0">{{ $item->nama_kegiatan }}</h3>
                                    <span class="badge {{ $item->jenis === 'Rutin' ? 'panti-badge-primary' : 'panti-badge-accent' }}">{{ $item->jenis }}</span>
                                </div>
                                <div class="small mb-2">
                                    <i class="bi bi-calendar3 me-1 text-primary-panti"></i> {{ $item->tanggal->translatedFormat('l, d F Y') }}<br>
                                    <i class="bi bi-clock me-1 text-primary-panti"></i> {{ \Illuminate\Support\Str::substr($item->jam_mulai, 0, 5) }} - {{ \Illuminate\Support\Str::substr($item->jam_selesai, 0, 5) }} WIB<br>
                                    <i class="bi bi-person-badge me-1 text-primary-panti"></i> Penanggung Jawab: {{ $item->penanggung_jawab }}
                                </div>
                                @if ($item->keterangan)
                                    <p class="small mb-0">{{ $item->keterangan }}</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="panti-card p-4 text-center">Belum ada jadwal kegiatan mendatang yang tercatat.</div>
                        </div>
                    @endforelse
                </div>
            </div>

            <div>
                <h2 class="h4 font-heading fw-bold text-primary-panti mb-3"><i class="bi bi-clock-history me-2"></i>Kegiatan Terakhir</h2>
                <div class="row g-3">
                    @forelse ($kegiatanTerakhir as $item)
                        <div class="col-md-6">
                            <div class="panti-card p-4 h-100">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <h3 class="h6 fw-bold mb-0">{{ $item->nama_kegiatan }}</h3>
                                    <span class="badge panti-badge-outline">{{ $item->jenis }}</span>
                                </div>
                                <div class="small mb-2">
                                    <i class="bi bi-calendar-check me-1 text-primary-panti"></i> {{ $item->tanggal->translatedFormat('d F Y') }}
                                    ({{ \Illuminate\Support\Str::substr($item->jam_mulai, 0, 5) }} - {{ \Illuminate\Support\Str::substr($item->jam_selesai, 0, 5) }} WIB)
                                    • PJ: {{ $item->penanggung_jawab }}
                                </div>
                                @if ($item->keterangan)
                                    <p class="small mb-0">{{ $item->keterangan }}</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="panti-card p-4 text-center">Belum ada riwayat kegiatan sebelumnya.</div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection