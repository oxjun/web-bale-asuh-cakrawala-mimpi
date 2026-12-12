@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    @php
        $sisaTarget = max(0, $targetDonasi - $donasiBulanIni);

        // Kabar Donatur & Doa Terbaru
        $donaturTerbaru = \App\Models\Transaksi::with('anakAsuh')
            ->where('status', 'berhasil')
            ->latest()
            ->take(4)
            ->get()
            ->map(function ($t) {
                return [
                    'nama' => $t->nama_donatur,
                    'jumlah' => (int) $t->jumlah,
                    'peruntukan' => $t->anakAsuh ? 'Program Pendidikan Anak' : 'Operasional Umum',
                    'doa' => $t->keterangan ?: 'Semoga bermanfaat bagi kesehatan dan pendidikan adik-adik di panti.',
                    'waktu' => $t->updated_at ? $t->updated_at->diffForHumans() : 'Baru saja',
                ];
            });

        if ($donaturTerbaru->count() < 4) {
            $donasiTambahan = \App\Models\Donasi::with('anakAsuh')
                ->where('jenis_donasi', 'Uang')
                ->whereNull('id_transaksi')
                ->latest('tanggal')
                ->take(4 - $donaturTerbaru->count())
                ->get()
                ->map(function ($d) {
                    return [
                        'nama' => $d->nama_donatur,
                        'jumlah' => (int) $d->nilai,
                        'peruntukan' => $d->anakAsuh ? 'Program Pendidikan Anak' : 'Operasional Umum',
                        'doa' => $d->keterangan_barang ?: 'Semoga anak-anak selalu sehat, semangat belajar, dan meraih cita-cita.',
                        'waktu' => $d->tanggal ? \Carbon\Carbon::parse($d->tanggal)->translatedFormat('d M Y') : 'Bulan ini',
                    ];
                });
            $donaturTerbaru = $donaturTerbaru->concat($donasiTambahan);
        }

        // Data Simulasi Dampak Donasi
        $simulasiDampak = [
            [
                'nominal' => 50000,
                'label' => 'Rp 50.000',
                'judul' => 'Paket Alat Tulis & Buku Sekolah',
                'icon' => 'bi-journal-bookmark-fill',
                'deskripsi' => 'Menyediakan 1 paket lengkap buku tulis, alat tulis, dan perlengkapan belajar sore untuk menunjang kegiatan belajar selama satu bulan.',
                'tag1' => 'Perlengkapan Belajar',
                'tag2' => 'Dukungan Pendidikan',
            ],
            [
                'nominal' => 100000,
                'label' => 'Rp 100.000',
                'judul' => 'Paket Gizi & Multivitamin Mingguan',
                'icon' => 'bi-cup-straw',
                'deskripsi' => 'Membantu pemenuhan susu pertumbuhan, buah segar, lauk berprotein tinggi, serta multivitamin harian bagi anak-anak panti.',
                'tag1' => 'Nutrisi Seimbang',
                'tag2' => 'Kesehatan Anak',
            ],
            [
                'nominal' => 250000,
                'label' => 'Rp 250.000',
                'judul' => 'Beasiswa Bimbingan & Perlengkapan Sekolah',
                'icon' => 'bi-backpack2-fill',
                'deskripsi' => 'Mendukung biaya buku paket semester, seragam sekolah, serta kelas bimbingan akademik dan keterampilan kreatif.',
                'tag1' => 'Pendidikan Formal',
                'tag2' => 'Dukungan Semester',
            ],
            [
                'nominal' => 500000,
                'label' => 'Rp 500.000',
                'judul' => 'Dukungan Pangan & Pemeriksaan Kesehatan',
                'icon' => 'bi-house-heart-fill',
                'deskripsi' => 'Berkontribusi langsung pada stok bahan pangan pokok asrama serta pemeriksaan kesehatan dan gigi berkala seluruh penghuni asrama.',
                'tag1' => 'Kebutuhan Asrama',
                'tag2' => 'Dampak Kolektif',
            ],
        ];

        $kategoriIcons = [
            'Makanan' => 'bi-basket2-fill',
            'Kebersihan' => 'bi-droplet-fill',
            'Kesehatan' => 'bi-heart-pulse-fill',
            'Lainnya' => 'bi-box-seam-fill',
        ];

        $galeriItems = [
            [
                'gambar' => 'images/galeri/belajar.svg',
                'kategori' => 'Pendidikan',
                'judul' => 'Pendampingan Belajar Sore',
                'deskripsi' => 'Sesi bimbingan pelajaran sekolah, literasi membaca, dan penguasaan bahasa Inggris bersama relawan pengajar setiap sore hari.',
            ],
            [
                'gambar' => 'images/galeri/kesehatan.svg',
                'kategori' => 'Kesehatan',
                'judul' => 'Pemeriksaan Kesehatan Rutin',
                'deskripsi' => 'Pemantauan tumbuh kembang, pemeriksaan gigi, pemberian multivitamin, serta edukasi pola hidup bersih bagi seluruh penghuni asrama.',
            ],
            [
                'gambar' => 'images/galeri/kreativitas.svg',
                'kategori' => 'Kreativitas',
                'judul' => 'Kelas Kreativitas & Prakarya',
                'deskripsi' => 'Mengasah bakat seni lukis, kerajinan tangan, dan kepercayaan diri anak melalui lokakarya kreatif akhir pekan.',
            ],
            [
                'gambar' => 'images/galeri/berkebun.svg',
                'kategori' => 'Kemandirian',
                'judul' => 'Berkebun & Kerja Bakti Asrama',
                'deskripsi' => 'Menumbuhkan rasa tanggung jawab, kepedulian lingkungan, dan kerja sama merawat kebun sayur produktif di halaman panti.',
            ],
        ];

        // Data FAQ Akordeon
        $daftarFaq = [
            [
                'tanya' => 'Bagaimana cara berkunjung atau mengadakan acara bersama anak-anak?',
                'jawab' => 'Masyarakat, komunitas, maupun instansi dapat berkunjung setiap hari pada pukul 08.00 - 17.00 WIB di ' . config('panti.alamat') . '. Untuk kelancaran jadwal belajar anak, silakan konfirmasi terlebih dahulu melalui WhatsApp sekretariat di ' . config('panti.whatsapp') . '.',
            ],
            [
                'tanya' => 'Bagaimana cara menyalurkan bantuan berupa barang seperti sembako atau buku?',
                'jawab' => 'Bantuan barang berupa bahan makanan pokok, perlengkapan mandi, obat-obatan ringan, maupun buku bacaan layak pakai dapat diantar langsung ke sekretariat panti atau dikirim melalui ekspedisi setelah berkoordinasi dengan pengurus.',
            ],
            [
                'tanya' => 'Metode pembayaran apa saja yang tersedia untuk donasi online?',
                'jawab' => 'Sistem donasi online mendukung transfer Virtual Account (BCA, BNI, BRI, Mandiri), dompet digital (GoPay, OVO, DANA, ShopeePay), serta pemindaian kode QRIS.',
            ],
            [
                'tanya' => 'Bagaimana transparansi pencatatan dan penyaluran dana donasi dilakukan?',
                'jawab' => 'Setiap transaksi donasi online tercatat otomatis dengan kode order unik dan dapat dipantau statusnya secara real-time. Seluruh pemasukan donasi online maupun offline direkapitulasi pengurus untuk pemenuhan kebutuhan harian dan pendidikan.',
            ],
        ];
    @endphp

    {{-- HERO SECTION --}}
    <section class="hero-section position-relative overflow-hidden py-5">
        <div class="hero-orb hero-orb-1"></div>
        <div class="hero-orb hero-orb-2"></div>

        <div class="container position-relative py-lg-4">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-7 reveal-up">
                    <span class="badge panti-badge-accent mb-3 px-3 py-2 rounded-pill">
                        <i class="bi bi-house-heart-fill me-1"></i> Rumah Pengasuhan & Pendidikan
                    </span>
                    <h1 class="display-5 font-heading fw-bold mb-3 lh-sm">
                        Menemani Langkah Kecil Menuju <span class="text-primary-panti">Cakrawala Masa Depan</span>
                    </h1>
                    <p class="lead mb-4 opacity-90">
                        Di {{ config('panti.nama') }}, setiap anak tumbuh dalam suasana kekeluargaan yang hangat, mendapat pendidikan layak, dan bimbingan karakter untuk meraih cita-cita mereka.
                    </p>

                    <div class="d-flex flex-column flex-sm-row gap-3 mb-4">
                        <a href="{{ route('donasi.form') }}" class="btn btn-accent btn-lg px-4 shadow-sm">
                            <i class="bi bi-heart-fill me-2"></i> Donasi Sekarang
                        </a>
                        <a href="{{ route('tentang') }}" class="btn btn-outline-primary-panti btn-lg px-4">
                            <i class="bi bi-info-circle me-2"></i> Tentang Panti Kami
                        </a>
                    </div>
                </div>

                <div class="col-lg-5 reveal-up">
                    <div class="panti-card hero-fundraiser-card p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-semibold text-primary-panti">
                                <i class="bi bi-graph-up-arrow me-1"></i> Target Donasi Bulan Ini
                            </span>
                            <span class="badge panti-badge-primary px-3 py-2 rounded-pill">{{ now()->translatedFormat('F Y') }}</span>
                        </div>

                        <div class="panti-highlight-box p-3 mb-3">
                            <div class="small mb-1">Terkumpul saat ini</div>
                            <div class="fs-2 font-heading fw-bold text-primary-panti lh-1 mb-1">
                                Rp {{ number_format($donasiBulanIni, 0, ',', '.') }}
                            </div>
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 small mt-2">
                                <span>Target: <strong>Rp {{ number_format($targetDonasi, 0, ',', '.') }}</strong></span>
                                @if ($sisaTarget > 0)
                                    <span class="text-primary-panti fw-semibold">Kurang Rp {{ number_format($sisaTarget, 0, ',', '.') }}</span>
                                @else
                                    <span class="badge panti-badge-accent">Target Tercapai!</span>
                                @endif
                            </div>
                        </div>

                        <div class="progress panti-progress mb-3" role="progressbar" aria-label="Progres donasi bulan ini" aria-valuenow="{{ $persentaseDonasi }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar panti-progress-bar progress-shimmer" data-target-percent="{{ $persentaseDonasi }}" style="width: 0%;">
                                <span class="progress-label">0%</span>
                            </div>
                        </div>

                        <p class="small mb-3">
                            Dana disalurkan untuk kebutuhan pangan harian, pendidikan sekolah, layanan kesehatan, dan pembinaan anak asuh.
                        </p>

                        <a href="{{ route('donasi.form') }}" class="btn btn-primary-panti w-100 py-2">
                            <i class="bi bi-hand-thumbs-up-fill me-1"></i> Ikut Berkontribusi Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- PILAR PENGASUHAN & SIMULASI DAMPAK DONASI CEPAT --}}
    <section class="py-4">
        <div class="container">
            <div class="text-center max-w-680 mx-auto mb-4 reveal-up">
                <span class="badge panti-badge-outline mb-2 px-3 py-1 rounded-pill">Fokus Pembinaan</span>
                <h2 class="h3 font-heading fw-bold mb-2">Tiga Pilar Pengasuhan Anak</h2>
                <p class="small mb-0">Pendampingan menyeluruh agar setiap anak asuh tumbuh sehat, cerdas, dan siap mandiri di masa depan.</p>
            </div>

            <div class="row g-3 g-md-4 mb-4">
                <div class="col-md-4 reveal-up">
                    <div class="panti-card pillar-card p-4 h-100">
                        <div class="stat-icon mb-3"><i class="bi bi-mortarboard-fill"></i></div>
                        <h3 class="h5 font-heading fw-bold mb-2">Pendidikan & Bimbingan</h3>
                        <p class="small mb-0">Menjamin pendidikan formal jenjang SD hingga SMA/SMK serta pendampingan belajar rutin setiap sore.</p>
                    </div>
                </div>
                <div class="col-md-4 reveal-up">
                    <div class="panti-card pillar-card p-4 h-100">
                        <div class="stat-icon mb-3"><i class="bi bi-heart-pulse-fill"></i></div>
                        <h3 class="h5 font-heading fw-bold mb-2">Gizi & Kesehatan</h3>
                        <p class="small mb-0">Penyediaan asupan pangan bergizi seimbang setiap hari dan pemeriksaan kesehatan berkala bersama tenaga medis.</p>
                    </div>
                </div>
                <div class="col-md-4 reveal-up">
                    <div class="panti-card pillar-card p-4 h-100">
                        <div class="stat-icon mb-3"><i class="bi bi-stars"></i></div>
                        <h3 class="h5 font-heading fw-bold mb-2">Karakter & Kemandirian</h3>
                        <p class="small mb-0">Pembinaan akhlak, literasi digital, seni kreatif, serta keterampilan hidup untuk bekal kemandirian.</p>
                    </div>
                </div>
            </div>

            {{-- SIMULASI DAMPAK DONASI CEPAT --}}
            <div class="panti-card impact-simulator-card p-4 reveal-up">
                <div class="row align-items-center g-4">
                    <div class="col-lg-5">
                        <span class="badge panti-badge-accent mb-2 px-3 py-1 rounded-pill">
                            <i class="bi bi-calculator-fill me-1"></i> Simulasi Dampak Kebaikan
                        </span>
                        <h3 class="h4 font-heading fw-bold mb-2">Lihat Manfaat Donasi Anda</h3>
                        <p class="small mb-3">Pilih perkiraan nominal di bawah ini untuk melihat bentuk dukungan nyata yang diterima anak-anak asuh:</p>
                        <div class="row g-2">
                            @foreach ($simulasiDampak as $idx => $sim)
                                <div class="col-6">
                                    <button type="button"
                                        class="btn nominal-btn impact-tier-btn w-100 {{ $idx === 1 ? 'active' : '' }}"
                                        data-nominal="{{ $sim['nominal'] }}"
                                        data-label="{{ $sim['label'] }}"
                                        data-judul="{{ $sim['judul'] }}"
                                        data-icon="{{ $sim['icon'] }}"
                                        data-deskripsi="{{ $sim['deskripsi'] }}"
                                        data-tag1="{{ $sim['tag1'] }}"
                                        data-tag2="{{ $sim['tag2'] }}"
                                        data-url="{{ route('donasi.form', ['nominal' => $sim['nominal']]) }}">
                                        {{ $sim['label'] }}
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-lg-7">
                        @php $defaultSim = $simulasiDampak[1]; @endphp
                        <div class="panti-highlight-box p-4 h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="stat-icon flex-shrink-0" id="impactIconBox">
                                        <i class="bi {{ $defaultSim['icon'] }}"></i>
                                    </div>
                                    <div>
                                        <div class="tiny-text text-primary-panti fw-bold text-uppercase" id="impactNominalBadge">
                                            Kontribusi {{ $defaultSim['label'] }}
                                        </div>
                                        <h4 class="h5 font-heading fw-bold mb-0" id="impactJudul">{{ $defaultSim['judul'] }}</h4>
                                    </div>
                                </div>
                                <p class="small mb-3" id="impactDeskripsi">{{ $defaultSim['deskripsi'] }}</p>
                            </div>

                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 border-top">
                                <div class="d-flex gap-2">
                                    <span class="badge panti-badge-outline" id="impactTag1">{{ $defaultSim['tag1'] }}</span>
                                    <span class="badge panti-badge-outline" id="impactTag2">{{ $defaultSim['tag2'] }}</span>
                                </div>
                                <a href="{{ route('donasi.form', ['nominal' => $defaultSim['nominal']]) }}" id="impactActionBtn" class="btn btn-accent btn-sm px-3">
                                    <i class="bi bi-heart-fill me-1"></i> Salurkan {{ $defaultSim['label'] }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- KEBUTUHAN & KEGIATAN --}}
    <section class="py-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6 reveal-up">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h2 class="h4 font-heading fw-bold mb-0">
                                <i class="bi bi-box2-heart-fill text-primary-panti me-2"></i>Kebutuhan yang Sedang Dicari
                            </h2>
                            <div class="tiny-text opacity-75">Kebutuhan logistik mendesak saat ini</div>
                        </div>
                        <a href="{{ route('donasi.form') }}" class="btn btn-sm btn-outline-primary-panti">Bantu Penuhi</a>
                    </div>

                    <div class="d-flex flex-column gap-3">
                        @forelse ($kebutuhanDicari as $item)
                            @php
                                $iconKategori = $kategoriIcons[$item->kategori] ?? 'bi-box-seam-fill';
                            @endphp
                            <div class="panti-card p-3 d-flex justify-content-between align-items-center gap-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="need-icon-box flex-shrink-0">
                                        <i class="bi {{ $iconKategori }}"></i>
                                    </div>
                                    <div>
                                        <span class="badge panti-badge-accent mb-1">{{ $item->kategori }}</span>
                                        <h3 class="h6 fw-bold mb-1">{{ $item->nama_kebutuhan }}</h3>
                                        <div class="small">Dibutuhkan: <strong>{{ $item->jumlah }}</strong></div>
                                    </div>
                                </div>
                                <a href="{{ route('donasi.form') }}" class="btn btn-sm btn-outline-primary-panti flex-shrink-0" title="Bantu Kebutuhan Ini">
                                    <i class="bi bi-heart-fill"></i>
                                </a>
                            </div>
                        @empty
                            <div class="panti-card p-4 text-center">Seluruh kebutuhan harian saat ini sudah terpenuhi.</div>
                        @endforelse
                    </div>
                </div>

                <div class="col-lg-6 reveal-up">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h2 class="h4 font-heading fw-bold mb-0">
                                <i class="bi bi-calendar-week-fill text-primary-panti me-2"></i>Kegiatan Mendatang
                            </h2>
                            <div class="tiny-text opacity-75">Agenda pembinaan & kunjungan terdekat</div>
                        </div>
                        <a href="{{ route('kegiatan') }}" class="btn btn-sm btn-outline-primary-panti">Semua Jadwal</a>
                    </div>

                    <div class="d-flex flex-column gap-3">
                        @forelse ($kegiatanMendatang as $kegiatan)
                            <div class="panti-card p-3 d-flex align-items-center gap-3">
                                <div class="date-badge-box text-center flex-shrink-0">
                                    <div class="fs-5 font-heading fw-bold lh-1">{{ $kegiatan->tanggal->format('d') }}</div>
                                    <div class="tiny-text text-uppercase fw-semibold mt-1">{{ $kegiatan->tanggal->translatedFormat('M') }}</div>
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                        <h3 class="h6 fw-bold mb-0">{{ $kegiatan->nama_kegiatan }}</h3>
                                        <span class="badge {{ $kegiatan->jenis === 'Rutin' ? 'panti-badge-primary' : 'panti-badge-accent' }} flex-shrink-0">{{ $kegiatan->jenis }}</span>
                                    </div>
                                    <div class="small mb-1">
                                        <i class="bi bi-clock me-1 text-primary-panti"></i> {{ \Illuminate\Support\Str::substr($kegiatan->jam_mulai, 0, 5) }} - {{ \Illuminate\Support\Str::substr($kegiatan->jam_selesai, 0, 5) }} WIB
                                    </div>
                                    <div class="tiny-text opacity-85">
                                        <i class="bi bi-person-badge me-1 text-primary-panti"></i> PJ: {{ $kegiatan->penanggung_jawab }}
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="panti-card p-4 text-center">Belum ada jadwal kegiatan mendatang.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- KABAR DONATUR & DOA TERBARU --}}
    @if ($donaturTerbaru->isNotEmpty())
        <section class="py-4">
            <div class="container">
                <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3 reveal-up">
                    <div>
                        <span class="badge panti-badge-accent mb-1 px-3 py-1 rounded-pill">
                            <i class="bi bi-broadcast me-1"></i> Transparansi Real-Time
                        </span>
                        <h2 class="h4 font-heading fw-bold mb-0">
                            <i class="bi bi-chat-heart-fill text-primary-panti me-2"></i>Kabar Donatur & Doa Terbaru
                        </h2>
                    </div>
                    <a href="{{ route('donasi.form') }}" class="btn btn-sm btn-primary-panti">
                        <i class="bi bi-plus-circle me-1"></i> Kirim Donasi & Doa
                    </a>
                </div>

                <div class="row g-3">
                    @foreach ($donaturTerbaru as $donatur)
                        <div class="col-md-6 reveal-up">
                            <div class="panti-card p-3 p-md-4 h-100">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="donor-avatar flex-shrink-0">
                                            <i class="bi bi-heart-fill"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold small">{{ $donatur['nama'] }}</div>
                                            <div class="tiny-text opacity-75">{{ $donatur['peruntukan'] }} • {{ $donatur['waktu'] }}</div>
                                        </div>
                                    </div>
                                    <span class="badge panti-badge-primary px-2 py-1">
                                        Rp {{ number_format($donatur['jumlah'], 0, ',', '.') }}
                                    </span>
                                </div>
                                <div class="panti-highlight-box p-2 px-3 small fst-italic">
                                    <i class="bi bi-quote text-accent me-1"></i>{{ $donatur['doa'] }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- GALERI AKTIVITAS PANTI --}}
    <section class="py-4">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3 reveal-up">
                <div>
                    <h2 class="h4 font-heading fw-bold mb-0">
                        <i class="bi bi-images text-primary-panti me-2"></i>Galeri Aktivitas Panti
                    </h2>
                    <div class="tiny-text opacity-75">Klik kartu aktivitas untuk melihat detail kegiatan</div>
                </div>
                <a href="{{ route('kegiatan') }}" class="small text-primary-panti fw-semibold text-decoration-none">
                    Lihat Agenda Lengkap <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="row g-3">
                @foreach ($galeriItems as $galeri)
                    <div class="col-6 col-lg-3 reveal-up">
                        <div class="panti-card galeri-card overflow-hidden h-100 d-flex flex-column"
                            role="button"
                            tabindex="0"
                            data-bs-toggle="modal"
                            data-bs-target="#modalGaleri"
                            data-galeri-img="{{ asset($galeri['gambar']) }}"
                            data-galeri-judul="{{ $galeri['judul'] }}"
                            data-galeri-kategori="{{ $galeri['kategori'] }}"
                            data-galeri-deskripsi="{{ $galeri['deskripsi'] }}">
                            <div class="galeri-thumb-wrap position-relative">
                                <img src="{{ asset($galeri['gambar']) }}" alt="{{ $galeri['judul'] }}" class="galeri-thumb-img w-100">
                                <span class="badge panti-badge-accent position-absolute top-0 start-0 m-2">{{ $galeri['kategori'] }}</span>
                            </div>
                            <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between">
                                <div class="fw-bold small mb-2">{{ $galeri['judul'] }}</div>
                                <div class="tiny-text text-primary-panti fw-semibold">
                                    <i class="bi bi-zoom-in me-1"></i> Lihat Detail
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- TANYA JAWAB / FAQ AKORDEON --}}
    <section class="py-4">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9 reveal-up">
                    <div class="text-center mb-4">
                        <span class="badge panti-badge-outline mb-2 px-3 py-1 rounded-pill">Informasi Pengunjung & Donatur</span>
                        <h2 class="h4 font-heading fw-bold mb-1">Pertanyaan yang Sering Diajukan (FAQ)</h2>
                        <p class="small mb-0">Panduan singkat seputar kunjungan silaturahmi, penyaluran bantuan barang, dan donasi online.</p>
                    </div>

                    <div class="accordion panti-accordion" id="faqBerandaAccordion">
                        @foreach ($daftarFaq as $i => $faq)
                            <div class="accordion-item mb-2">
                                <h3 class="accordion-header" id="faqHeading{{ $i }}">
                                    <button class="accordion-button {{ $i === 0 ? '' : 'collapsed' }} fw-semibold small"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#faqCollapse{{ $i }}"
                                        aria-expanded="{{ $i === 0 ? 'true' : 'false' }}"
                                        aria-controls="faqCollapse{{ $i }}">
                                        <i class="bi bi-question-circle-fill text-primary-panti me-2"></i> {{ $faq['tanya'] }}
                                    </button>
                                </h3>
                                <div id="faqCollapse{{ $i }}"
                                    class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}"
                                    aria-labelledby="faqHeading{{ $i }}"
                                    data-bs-parent="#faqBerandaAccordion">
                                    <div class="accordion-body small pt-0">
                                        {{ $faq['jawab'] }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA BANNER --}}
    <section class="py-4">
        <div class="container reveal-up">
            <div class="cta-banner p-4 p-md-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="badge panti-badge-accent mb-2 px-3 py-1 rounded-pill">Berbagi Kebahagiaan</span>
                        <h2 class="h3 font-heading fw-bold text-cream mb-2">
                            Ingin Berkunjung atau Menjadi Orang Tua Asuh?
                        </h2>
                        <p class="text-cream opacity-90 mb-2">
                            Pintu {{ config('panti.nama') }} selalu terbuka bagi masyarakat yang ingin bersilaturahmi, berbagi ilmu, maupun menyalurkan bantuan secara langsung.
                        </p>
                        <div class="small text-cream opacity-85">
                            <i class="bi bi-geo-alt-fill text-accent me-1"></i> {{ config('panti.alamat') }} • {{ config('panti.jam_operasional') }}
                        </div>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <div class="d-flex flex-column flex-sm-row flex-lg-column gap-2 justify-content-lg-end">
                            <a href="{{ route('donasi.form') }}" class="btn btn-accent btn-lg px-4">
                                <i class="bi bi-heart-fill me-1"></i> Mulai Berdonasi
                            </a>
                            <a href="{{ route('tentang') }}" class="btn btn-outline-cream px-4">
                                <i class="bi bi-telephone-fill me-1"></i> Hubungi Sekretariat
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MODAL LIGHTBOX GALERI --}}
    <div class="modal fade" id="modalGaleri" tabindex="-1" aria-labelledby="modalGaleriLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content panti-card border-0 overflow-hidden">
                <div class="position-relative">
                    <img src="" alt="" id="modalGaleriImg" class="w-100" style="max-height: 260px; object-fit: cover;">
                    <button type="button" class="btn-close position-absolute top-0 end-0 m-3 bg-light p-2 rounded-circle" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <span class="badge panti-badge-accent mb-2" id="modalGaleriKategori"></span>
                    <h3 class="h5 font-heading fw-bold mb-2" id="modalGaleriLabel"></h3>
                    <p class="small mb-0" id="modalGaleriDeskripsi"></p>
                </div>
            </div>
        </div>
    </div>
@endsection