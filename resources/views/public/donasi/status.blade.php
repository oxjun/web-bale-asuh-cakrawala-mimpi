@extends('layouts.app')

@section('title', 'Status Donasi')

@section('content')
    @php
        $badgeClass = match ($transaksi->status) {
            'berhasil' => 'panti-badge-primary',
            'gagal' => 'bg-danger text-white',
            default => 'panti-badge-accent',
        };
        $isSimulation = app()->environment('local') && empty(config('services.midtrans.server_key'));
    @endphp
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="panti-card p-4 p-md-5 text-center"
                        id="statusDonasiCard"
                        data-status-url="{{ route('donasi.cek-status', $transaksi->order_id) }}"
                        data-is-final="{{ $transaksi->status !== 'pending' ? '1' : '0' }}">

                        <div class="stat-icon mx-auto mb-3" id="statusIconWrap">
                            @if ($transaksi->status === 'berhasil')
                                <i class="bi bi-check-circle-fill"></i>
                            @elseif ($transaksi->status === 'pending')
                                <i class="bi bi-hourglass-split"></i>
                            @elseif ($transaksi->status === 'gagal')
                                <i class="bi bi-x-circle-fill text-danger"></i>
                            @else
                                <i class="bi bi-exclamation-circle-fill"></i>
                            @endif
                        </div>

                        <span class="badge {{ $badgeClass }} mb-2 px-3 py-2" id="statusBadge">
                            {{ strtoupper($transaksi->status) }}
                        </span>

                        <h1 class="h3 font-heading fw-bold mb-2" id="statusHeading">
                            @if ($transaksi->status === 'berhasil')
                                Donasi Berhasil Diterima
                            @elseif ($transaksi->status === 'pending')
                                Menunggu Konfirmasi Pembayaran
                            @elseif ($transaksi->status === 'kadaluwarsa')
                                Waktu Pembayaran Kadaluwarsa
                            @else
                                Pembayaran Gagal
                            @endif
                        </h1>

                        <p class="small mb-4" id="statusPollingInfo">
                            @if ($transaksi->status === 'pending')
                                Halaman ini memperbarui status secara otomatis setiap 4 detik hingga transaksi selesai.
                            @else
                                Status transaksi telah selesai dan diperbarui.
                            @endif
                        </p>

                        <div class="text-start panti-highlight-box p-3 mb-4">
                            <div class="d-flex justify-content-between py-1 border-bottom">
                                <span class="small">Kode Order</span>
                                <strong class="small">{{ $transaksi->order_id }}</strong>
                            </div>
                            <div class="d-flex justify-content-between py-1 border-bottom">
                                <span class="small">Nama Donatur</span>
                                <strong class="small">{{ $transaksi->nama_donatur }}</strong>
                            </div>
                            <div class="d-flex justify-content-between py-1 border-bottom">
                                <span class="small">Peruntukan</span>
                                <strong class="small">{{ $transaksi->anakAsuh ? $transaksi->anakAsuh->nama_anak : 'Operasional Umum' }}</strong>
                            </div>
                            <div class="d-flex justify-content-between py-1 border-bottom">
                                <span class="small">Nominal</span>
                                <strong class="small text-primary-panti">Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}</strong>
                            </div>
                            <div class="d-flex justify-content-between py-1">
                                <span class="small">Metode</span>
                                <strong class="small" id="statusPaymentType">{{ $transaksi->payment_type ?: '-' }}</strong>
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
                            @if ($transaksi->status === 'pending')
                                <a href="{{ route('donasi.pembayaran', $transaksi->order_id) }}" class="btn btn-accent">
                                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Pembayaran
                                </a>
                            @elseif ($isSimulation)
                                <a href="{{ route('donasi.pembayaran', $transaksi->order_id) }}" class="btn btn-outline-primary-panti">
                                    <i class="bi bi-arrow-repeat me-1"></i> Uji Simulasi Lainnya
                                </a>
                            @endif
                            <a href="{{ route('beranda') }}" class="btn btn-primary-panti">
                                <i class="bi bi-house-fill me-1"></i> Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection