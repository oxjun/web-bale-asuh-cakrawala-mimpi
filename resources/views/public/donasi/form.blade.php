@extends('layouts.app')

@section('title', 'Donasi Online')

@section('content')
    @php
        $defaultAnakId = old('id_anak', $selectedAnakId ?? '');
        $defaultPeruntukan = old('peruntukan', $defaultAnakId !== '' ? 'anak' : 'umum');
        $defaultNominalPilihan = old('nominal_pilihan', in_array((int) ($selectedNominal ?? 100000), $nominalCepat, true) ? (int) $selectedNominal : 0);
        $defaultNominalCustom = old('nominal_custom', ! in_array((int) ($selectedNominal ?? 100000), $nominalCepat, true) ? (int) $selectedNominal : '');
    @endphp
    <section class="py-5">
        <div class="container">
            <div class="mb-4">
                <h1 class="h2 font-heading fw-bold mb-1">Salurkan Donasi Online</h1>
                <p class="mb-0">Kebaikan Anda membantu memenuhi kebutuhan harian dan pendidikan anak asuh di {{ config('panti.nama') }}.</p>
            </div>

            <form action="{{ route('donasi.store') }}" method="POST" id="formDonasiOnline">
                @csrf
                <div class="row g-4">
                    <div class="col-lg-7">
                        <div class="panti-card p-4">
                            <h2 class="h5 font-heading fw-bold text-primary-panti mb-3">1. Pilih Nominal Donasi</h2>
                            <input type="hidden" name="nominal_pilihan" id="nominal_pilihan" value="{{ $defaultNominalPilihan }}">

                            <div class="row g-2 mb-3">
                                @foreach ($nominalCepat as $nom)
                                    <div class="col-6 col-sm-4">
                                        <button type="button"
                                            class="btn nominal-btn w-100 {{ (int) $defaultNominalPilihan === $nom && empty($defaultNominalCustom) ? 'active' : '' }}"
                                            data-nominal="{{ $nom }}">
                                            Rp {{ number_format($nom, 0, ',', '.') }}
                                        </button>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mb-4">
                                <label for="nominal_custom" class="form-label fw-semibold">Atau Masukkan Nominal Lain (Rp)</label>
                                <input type="number"
                                    class="form-control @error('nominal_custom') is-invalid @enderror"
                                    id="nominal_custom"
                                    name="nominal_custom"
                                    min="10000"
                                    step="1000"
                                    value="{{ $defaultNominalCustom }}"
                                    placeholder="Minimal Rp 10.000">
                                @error('nominal_custom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <h2 class="h5 font-heading fw-bold text-primary-panti mb-3">2. Peruntukan Donasi</h2>
                            <div class="d-flex flex-column flex-sm-row gap-3 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="peruntukan" id="peruntukan_umum" value="umum" {{ $defaultPeruntukan === 'umum' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="peruntukan_umum">Operasional & Kebutuhan Umum Panti</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="peruntukan" id="peruntukan_anak" value="anak" {{ $defaultPeruntukan === 'anak' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="peruntukan_anak">Anak Asuh Tertentu</label>
                                </div>
                            </div>

                            <div class="mb-4 {{ $defaultPeruntukan === 'anak' ? '' : 'd-none' }}" id="wrapPilihAnak">
                                <label for="id_anak" class="form-label fw-semibold">Pilih Anak Asuh</label>
                                <select class="form-select @error('id_anak') is-invalid @enderror" id="id_anak" name="id_anak">
                                    <option value="">-- Pilih Nama Anak Asuh --</option>
                                    @foreach ($daftarAnak as $anak)
                                        @php
                                            $anakId = $anak->id_anak ?? $anak->id;
                                            $anakDidik = $anak->pendidikan ?? $anak->jenjang_pendidikan ?? '';
                                        @endphp
                                        <option value="{{ $anakId }}" {{ (string) $defaultAnakId === (string) $anakId ? 'selected' : '' }}>
                                            {{ $anak->nama_anak }}{{ $anakDidik !== '' ? ' (' . $anakDidik . ')' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_anak')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <h2 class="h5 font-heading fw-bold text-primary-panti mb-3">3. Data Donatur</h2>
                            <div class="mb-3">
                                <label for="nama_donatur" class="form-label fw-semibold">Nama Lengkap / Hamba Allah <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama_donatur') is-invalid @enderror" id="nama_donatur" name="nama_donatur" value="{{ old('nama_donatur') }}" required>
                                @error('nama_donatur')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Email (Opsional)</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="keterangan" class="form-label fw-semibold">Doa atau Pesan (Opsional)</label>
                                <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Tuliskan doa terbaik untuk anak-anak asuh...">{{ old('keterangan') }}</textarea>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input @error('persetujuan') is-invalid @enderror" type="checkbox" id="persetujuan" name="persetujuan" value="1" {{ old('persetujuan') ? 'checked' : '' }} required>
                                <label class="form-check-label small" for="persetujuan">
                                    Saya menyetujui bahwa donasi yang disalurkan bersifat sukarela untuk mendukung kegiatan pengasuhan dan pendidikan di {{ config('panti.nama') }}.
                                </label>
                                @error('persetujuan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="panti-card p-4 sticky-lg-top" style="top: 90px;">
                            <h2 class="h5 font-heading fw-bold text-primary-panti mb-3">Ringkasan Donasi</h2>
                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <span>Lembaga Penerima</span>
                                <strong class="text-end">{{ config('panti.nama') }}</strong>
                            </div>
                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <span>Peruntukan</span>
                                <strong id="ringkasanPeruntukan" class="text-end">Operasional Umum</strong>
                            </div>
                            <div class="d-flex justify-content-between align-items-center py-3">
                                <span class="fw-semibold">Total Donasi</span>
                                <span class="fs-4 font-heading fw-bold text-primary-panti" id="ringkasanNominal">Rp 100.000</span>
                            </div>

                            <button type="submit" class="btn btn-accent btn-lg w-100 mb-3">
                                <i class="bi bi-shield-lock-fill me-1"></i> Lanjut ke Pembayaran
                            </button>

                            <div class="small text-center">
                                <i class="bi bi-check2-circle text-primary-panti me-1"></i> Mendukung Virtual Account, E-Wallet & QRIS
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection