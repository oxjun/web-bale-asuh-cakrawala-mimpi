document.addEventListener('DOMContentLoaded', function () {
    let dashboardChart = null;

    function getCurrentTheme() {
        return document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
    }

    function updateThemeIcons(theme) {
        const buttons = document.querySelectorAll('.js-theme-toggle');
        buttons.forEach(function (btn) {
            if (theme === 'dark') {
                btn.innerHTML = '<i class="bi bi-sun-fill"></i>';
                btn.setAttribute('title', 'Ubah ke Mode Terang');
                btn.setAttribute('aria-label', 'Ubah ke Mode Terang');
            } else {
                btn.innerHTML = '<i class="bi bi-moon-stars-fill"></i>';
                btn.setAttribute('title', 'Ubah ke Mode Gelap');
                btn.setAttribute('aria-label', 'Ubah ke Mode Gelap');
            }
        });
    }

    function updateChartTheme(theme) {
        if (!dashboardChart) return;
        const textColor = theme === 'dark' ? '#EFECE6' : '#2B2B2B';
        const gridColor = theme === 'dark' ? 'rgba(255, 255, 255, 0.1)' : 'rgba(31, 92, 74, 0.12)';
        dashboardChart.options.plugins.legend.labels.color = textColor;
        dashboardChart.options.scales.x.ticks.color = textColor;
        dashboardChart.options.scales.x.grid.color = gridColor;
        dashboardChart.options.scales.y.ticks.color = textColor;
        dashboardChart.options.scales.y.grid.color = gridColor;
        dashboardChart.update();
    }

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('panti_theme', theme);
        updateThemeIcons(theme);
        updateChartTheme(theme);
    }

    updateThemeIcons(getCurrentTheme());

    document.querySelectorAll('.js-theme-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const nextTheme = getCurrentTheme() === 'dark' ? 'light' : 'dark';
            applyTheme(nextTheme);
        });
    });

    // Animasi Progress Bar
    const progressBars = document.querySelectorAll('.panti-progress-bar');
    progressBars.forEach(function (bar) {
        const target = parseInt(bar.getAttribute('data-target-percent') || '0', 10);
        const label = bar.querySelector('.progress-label');
        requestAnimationFrame(function () {
            setTimeout(function () {
                bar.style.width = target + '%';
                if (label) {
                    label.textContent = target + '%';
                }
            }, 150);
        });
    });

    // Animasi Count-Up Statistik
    document.querySelectorAll('.js-count-up').forEach(function (el) {
        const target = parseInt(el.getAttribute('data-count-to') || '0', 10);
        if (target <= 0) return;
        let current = 0;
        const duration = 900;
        const stepTime = Math.max(25, Math.floor(duration / target));
        const timer = setInterval(function () {
            current += 1;
            el.textContent = current;
            if (current >= target) {
                el.textContent = target;
                clearInterval(timer);
            }
        }, stepTime);
    });

    // Animasi Scroll Reveal
    const revealItems = document.querySelectorAll('.reveal-up');
    if ('IntersectionObserver' in window && revealItems.length > 0) {
        const observer = new IntersectionObserver(function (entries, obs) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        revealItems.forEach(function (item) {
            observer.observe(item);
        });
    } else {
        revealItems.forEach(function (item) {
            item.classList.add('is-visible');
        });
    }

    // Simulasi Dampak Donasi Cepat di Beranda
    const impactBtns = document.querySelectorAll('.impact-tier-btn');
    if (impactBtns.length > 0) {
        const badgeEl = document.getElementById('impactNominalBadge');
        const judulEl = document.getElementById('impactJudul');
        const deskripsiEl = document.getElementById('impactDeskripsi');
        const iconBoxEl = document.getElementById('impactIconBox');
        const tag1El = document.getElementById('impactTag1');
        const tag2El = document.getElementById('impactTag2');
        const actionBtnEl = document.getElementById('impactActionBtn');

        impactBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                impactBtns.forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');

                const label = btn.getAttribute('data-label') || '';
                const judul = btn.getAttribute('data-judul') || '';
                const deskripsi = btn.getAttribute('data-deskripsi') || '';
                const icon = btn.getAttribute('data-icon') || 'bi-heart-fill';
                const tag1 = btn.getAttribute('data-tag1') || '';
                const tag2 = btn.getAttribute('data-tag2') || '';
                const url = btn.getAttribute('data-url') || '#';

                if (badgeEl) badgeEl.textContent = 'Kontribusi ' + label;
                if (judulEl) judulEl.textContent = judul;
                if (deskripsiEl) deskripsiEl.textContent = deskripsi;
                if (iconBoxEl) iconBoxEl.innerHTML = '<i class="bi ' + icon + '"></i>';
                if (tag1El) tag1El.textContent = tag1;
                if (tag2El) tag2El.textContent = tag2;
                if (actionBtnEl) {
                    actionBtnEl.href = url;
                    actionBtnEl.innerHTML = '<i class="bi bi-heart-fill me-1"></i> Salurkan ' + label;
                }
            });
        });
    }

    // Modal Lightbox Galeri
    const modalGaleri = document.getElementById('modalGaleri');
    if (modalGaleri) {
        modalGaleri.addEventListener('show.bs.modal', function (event) {
            const trigger = event.relatedTarget;
            if (!trigger) return;
            document.getElementById('modalGaleriImg').src = trigger.getAttribute('data-galeri-img') || '';
            document.getElementById('modalGaleriImg').alt = trigger.getAttribute('data-galeri-judul') || '';
            document.getElementById('modalGaleriKategori').textContent = trigger.getAttribute('data-galeri-kategori') || '';
            document.getElementById('modalGaleriLabel').textContent = trigger.getAttribute('data-galeri-judul') || '';
            document.getElementById('modalGaleriDeskripsi').textContent = trigger.getAttribute('data-galeri-deskripsi') || '';
        });
    }

    const paymentCards = document.querySelectorAll('.payment-logo-card');
    paymentCards.forEach(function (card) {
        card.addEventListener('click', function () {
            paymentCards.forEach(function (c) { c.classList.remove('selected'); });
            card.classList.add('selected');
        });
    });

    const formDonasi = document.getElementById('formDonasiOnline');
    if (formDonasi) {
        const nominalBtns = formDonasi.querySelectorAll('.nominal-btn');
        const inputPilihan = document.getElementById('nominal_pilihan');
        const inputCustom = document.getElementById('nominal_custom');
        const radioUmum = document.getElementById('peruntukan_umum');
        const radioAnak = document.getElementById('peruntukan_anak');
        const wrapAnak = document.getElementById('wrapPilihAnak');
        const selectAnak = document.getElementById('id_anak');
        const ringkasanNominal = document.getElementById('ringkasanNominal');
        const ringkasanPeruntukan = document.getElementById('ringkasanPeruntukan');

        function formatRupiah(angka) {
            return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
        }

        function perbaruiRingkasan() {
            const customVal = parseInt(inputCustom.value || '0', 10);
            const pilihanVal = parseInt(inputPilihan.value || '0', 10);
            const total = customVal > 0 ? customVal : pilihanVal;
            ringkasanNominal.textContent = formatRupiah(total);

            if (radioAnak.checked) {
                wrapAnak.classList.remove('d-none');
                const opt = selectAnak.options[selectAnak.selectedIndex];
                ringkasanPeruntukan.textContent = opt && opt.value ? opt.text : 'Anak Asuh Tertentu';
            } else {
                wrapAnak.classList.add('d-none');
                ringkasanPeruntukan.textContent = 'Operasional Umum';
            }
        }

        nominalBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                nominalBtns.forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                inputPilihan.value = btn.getAttribute('data-nominal');
                inputCustom.value = '';
                perbaruiRingkasan();
            });
        });

        inputCustom.addEventListener('input', function () {
            if (inputCustom.value !== '') {
                nominalBtns.forEach(function (b) { b.classList.remove('active'); });
            }
            perbaruiRingkasan();
        });

        radioUmum.addEventListener('change', perbaruiRingkasan);
        radioAnak.addEventListener('change', perbaruiRingkasan);
        selectAnak.addEventListener('change', perbaruiRingkasan);

        perbaruiRingkasan();
    }

    const statusCard = document.getElementById('statusDonasiCard');
    if (statusCard) {
        const statusUrl = statusCard.getAttribute('data-status-url');
        const isFinal = statusCard.getAttribute('data-is-final') === '1';

        if (!isFinal && statusUrl) {
            const intervalId = setInterval(function () {
                fetch(statusUrl, {
                    headers: { 'Accept': 'application/json' }
                })
                    .then(function (res) { return res.json(); })
                    .then(function (data) {
                        const badge = document.getElementById('statusBadge');
                        const heading = document.getElementById('statusHeading');
                        const info = document.getElementById('statusPollingInfo');
                        const payType = document.getElementById('statusPaymentType');
                        const iconWrap = document.getElementById('statusIconWrap');

                        if (badge) badge.textContent = (data.status || '').toUpperCase();
                        if (heading) heading.textContent = data.status_label || '';
                        if (payType && data.payment_type) payType.textContent = data.payment_type;

                        if (data.is_final) {
                            clearInterval(intervalId);
                            if (info) info.textContent = 'Status transaksi telah selesai dan diperbarui.';
                            if (iconWrap) {
                                iconWrap.innerHTML = data.status === 'berhasil'
                                    ? '<i class="bi bi-check-circle-fill"></i>'
                                    : '<i class="bi bi-exclamation-circle-fill"></i>';
                            }
                        }
                    })
                    .catch(function () {});
            }, 4000);
        }
    }

    const selectJenisDonasi = document.getElementById('jenis_donasi');
    if (selectJenisDonasi) {
        const wrapNilai = document.getElementById('wrapNilaiUang');
        function toggleJenisDonasi() {
            if (selectJenisDonasi.value === 'Barang') {
                wrapNilai.classList.add('d-none');
            } else {
                wrapNilai.classList.remove('d-none');
            }
        }
        selectJenisDonasi.addEventListener('change', toggleJenisDonasi);
        toggleJenisDonasi();
    }

    const chartCanvas = document.getElementById('chartDonasi6Bulan');
    if (chartCanvas && typeof Chart !== 'undefined') {
        const labels = JSON.parse(chartCanvas.getAttribute('data-labels') || '[]');
        const offlineData = JSON.parse(chartCanvas.getAttribute('data-offline') || '[]');
        const onlineData = JSON.parse(chartCanvas.getAttribute('data-online') || '[]');
        const isDark = getCurrentTheme() === 'dark';
        const textColor = isDark ? '#EFECE6' : '#2B2B2B';
        const gridColor = isDark ? 'rgba(255, 255, 255, 0.1)' : 'rgba(31, 92, 74, 0.12)';

        dashboardChart = new Chart(chartCanvas, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Donasi Offline (Rp)',
                        data: offlineData,
                        backgroundColor: '#2D8A6E',
                        borderRadius: 6
                    },
                    {
                        label: 'Donasi Online (Rp)',
                        data: onlineData,
                        backgroundColor: '#E8A33D',
                        borderRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: textColor
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: { color: textColor },
                        grid: { color: gridColor }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: { color: textColor },
                        grid: { color: gridColor }
                    }
                }
            }
        });
    }
});