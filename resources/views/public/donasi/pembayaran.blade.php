@extends('layouts.app')

@section('title', 'Pembayaran Donasi')

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="panti-card p-4 p-md-5">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 pb-3 border-bottom">
                            <div>
                                <span class="badge panti-badge-accent mb-1">Menunggu Pembayaran</span>
                                <h1 class="h4 font-heading fw-bold mb-0">Selesaikan Donasi Anda</h1>
                            </div>
                            <div class="text-md-end">
                                <div class="small">Kode Transaksi</div>
                                <strong>{{ $transaksi->order_id }}</strong>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <div class="small">Nama Donatur</div>
                                <div class="fw-semibold">{{ $transaksi->nama_donatur }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small">Peruntukan</div>
                                <div class="fw-semibold">{{ $transaksi->anakAsuh ? $transaksi->anakAsuh->nama_anak : 'Operasional Umum Panti' }}</div>
                            </div>
                            <div class="col-12">
                                <div class="panti-highlight-box p-3 d-flex justify-content-between align-items-center">
                                    <span class="fw-semibold">Total Pembayaran</span>
                                    <span class="fs-3 font-heading fw-bold text-primary-panti">Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        <h2 class="h6 font-heading fw-bold text-primary-panti mb-3">Saluran Pembayaran yang Didukung</h2>

                        <div class="mb-3">
                            <div class="small fw-semibold mb-2"><i class="bi bi-bank me-1"></i> Transfer Virtual Account Bank</div>
                            <div class="row g-2">
                                @foreach (config('panti.metode_pembayaran.bank') as $bank)
                                    <div class="col-6 col-sm-3">
                                        <div class="payment-logo-card p-3 text-center h-100 d-flex flex-column justify-content-center align-items-center" role="button" tabindex="0">
                                            <img src="{{ asset('images/payment/' . $bank['file']) }}" alt="{{ $bank['nama'] }}" class="payment-logo-img mb-2">
                                            <div class="small fw-semibold">{{ $bank['nama'] }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="small fw-semibold mb-2"><i class="bi bi-wallet2 me-1"></i> E-Wallet</div>
                            <div class="row g-2">
                                @foreach (config('panti.metode_pembayaran.ewallet') as $ewallet)
                                    <div class="col-6 col-sm-3">
                                        <div class="payment-logo-card p-3 text-center h-100 d-flex flex-column justify-content-center align-items-center" role="button" tabindex="0">
                                            <img src="{{ asset('images/payment/' . $ewallet['file']) }}" alt="{{ $ewallet['nama'] }}" class="payment-logo-img mb-2">
                                            <div class="small fw-semibold">{{ $ewallet['nama'] }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="small fw-semibold mb-2"><i class="bi bi-qr-code me-1"></i> QRIS</div>
                            <div class="row g-2">
                                @foreach (config('panti.metode_pembayaran.qris') as $qris)
                                    <div class="col-6 col-sm-4">
                                        <div class="payment-logo-card p-3 text-center d-flex flex-column justify-content-center align-items-center" role="button" tabindex="0">
                                            <img src="{{ asset('images/payment/' . $qris['file']) }}" alt="{{ $qris['nama'] }}" class="payment-logo-img mb-2">
                                            <div class="small fw-semibold">{{ $qris['nama'] }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        @if ($isSimulation)
                            <div class="panti-highlight-box p-4 mb-3">
                                <h3 class="h6 font-heading fw-bold text-primary-panti mb-2">
                                    <i class="bi bi-cpu-fill me-1"></i> Mode Simulasi Pembayaran Lokal (Offline)
                                </h3>
                                <p class="small mb-3">
                                    <code>APP_ENV=local</code> dan <code>MIDTRANS_SERVER_KEY</code> kosong. Pilih hasil simulasi untuk menguji perubahan status tanpa koneksi internet:
                                </p>
                                <div class="d-flex flex-column flex-sm-row gap-2">
                                    <form action="{{ route('donasi.simulasi', $transaksi->order_id) }}" method="POST" class="flex-fill">
                                        @csrf
                                        <input type="hidden" name="status" value="berhasil">
                                        <button type="submit" class="btn btn-primary-panti w-100">
                                            <i class="bi bi-check-circle-fill me-1"></i> Simulasi Berhasil
                                        </button>
                                    </form>
                                    <form action="{{ route('donasi.simulasi', $transaksi->order_id) }}" method="POST" class="flex-fill">
                                        @csrf
                                        <input type="hidden" name="status" value="gagal">
                                        <button type="submit" class="btn btn-outline-primary-panti w-100">
                                            <i class="bi bi-x-circle-fill me-1"></i> Simulasi Gagal
                                        </button>
                                    </form>
                                    <form action="{{ route('donasi.simulasi', $transaksi->order_id) }}" method="POST" class="flex-fill">
                                        @csrf
                                        <input type="hidden" name="status" value="kadaluwarsa">
                                        <button type="submit" class="btn btn-accent w-100">
                                            <i class="bi bi-hourglass-bottom me-1"></i> Simulasi Kadaluwarsa
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <button type="button" id="btnBayarSnap" class="btn btn-accent btn-lg w-100 mb-3">
                                <i class="bi bi-credit-card-fill me-1"></i> Bayar Melalui Midtrans Snap
                            </button>
                        @endif

                        <div class="text-center">
                            <a href="{{ route('donasi.status', $transaksi->order_id) }}" class="small text-primary-panti fw-semibold">
                                Lihat Halaman Pemantauan Status Donasi <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@if (! $isSimulation && $transaksi->snap_token)
    @push('scripts')
        <script src="{{ $isProduction ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ $clientKey }}"></script>
        <script>
            document.getElementById('btnBayarSnap')?.addEventListener('click', function () {
                window.snap.pay(@json($transaksi->snap_token), {
                    onSuccess: function () {
                        window.location.href = @json(route('donasi.status', $transaksi->order_id));
                    },
                    onPending: function () {
                        window.location.href = @json(route('donasi.status', $transaksi->order_id));
                    },
                    onError: function () {
                        window.location.href = @json(route('donasi.status', $transaksi->order_id));
                    },
                    onClose: function () {
                        window.location.href = @json(route('donasi.status', $transaksi->order_id));
                    }
                });
            });
        </script>
    @endpush
@endif