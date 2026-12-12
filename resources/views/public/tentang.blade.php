@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-lg-7">
                    <span class="badge panti-badge-accent mb-2 px-3 py-2">Profil Lembaga</span>
                    <h1 class="h2 font-heading fw-bold mb-3">Tentang {{ config('panti.nama') }}</h1>
                    <p class="mb-4">
                        {{ config('panti.nama') }} berdiri sejak tahun {{ config('panti.tahun_berdiri') }} sebagai rumah pengasuhan dan pendidikan bagi anak-anak yatim, piatu, dan dhuafa. Kami berkomitmen menghadirkan lingkungan tumbuh kembang yang aman, penuh kasih sayang, dan terarah secara akademik maupun karakter.
                    </p>

                    <div class="panti-card p-4 mb-4">
                        <h2 class="h5 font-heading fw-bold text-primary-panti mb-2"><i class="bi bi-eye-fill me-2"></i>Visi</h2>
                        <p class="mb-0">{{ config('panti.visi') }}</p>
                    </div>

                    <div class="panti-card p-4">
                        <h2 class="h5 font-heading fw-bold text-primary-panti mb-3"><i class="bi bi-bullseye me-2"></i>Misi</h2>
                        <ol class="mb-0 ps-3 d-flex flex-column gap-2">
                            @foreach (config('panti.misi') as $misi)
                                <li>{{ $misi }}</li>
                            @endforeach
                        </ol>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="panti-card p-4">
                        <h2 class="h5 font-heading fw-bold text-primary-panti mb-3"><i class="bi bi-geo-alt-fill me-2"></i>Alamat & Kontak Resmi</h2>
                        <ul class="list-unstyled d-flex flex-column gap-3 mb-4">
                            <li>
                                <div class="small fw-semibold">Legalitas</div>
                                <div>{{ config('panti.nomor_izin') }}</div>
                            </li>
                            <li>
                                <div class="small fw-semibold">Alamat Panti</div>
                                <div>{{ config('panti.alamat') }}</div>
                            </li>
                            <li>
                                <div class="small fw-semibold">Telepon & WhatsApp</div>
                                <div>{{ config('panti.telepon') }} / {{ config('panti.whatsapp') }}</div>
                            </li>
                            <li>
                                <div class="small fw-semibold">Email Sekretariat</div>
                                <div>{{ config('panti.email') }}</div>
                            </li>
                            <li>
                                <div class="small fw-semibold">Jam Kunjungan</div>
                                <div>{{ config('panti.jam_operasional') }}</div>
                            </li>
                        </ul>
                        <a href="{{ route('donasi.form') }}" class="btn btn-accent w-100">
                            <i class="bi bi-heart-fill me-1"></i> Dukung Program Pengasuhan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection