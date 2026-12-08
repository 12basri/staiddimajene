<?= $this->extend('pages/layout/main') ?>

<?= $this->section('content') ?>

<style>
    /* Animasi Kustom Halaman Beranda */
    @keyframes kenBurnsZoom {
        0% {
            transform: scale(1);
        }

        100% {
            transform: scale(1.08);
        }
    }

    @keyframes shimmerSweep {
        0% {
            transform: translateX(-120%) skewX(-20deg);
        }

        100% {
            transform: translateX(220%) skewX(-20deg);
        }
    }

    @keyframes floatSlow {

        0%,
        100% {
            transform: translateY(0px);
        }

        50% {
            transform: translateY(-6px);
        }
    }

    /* Animasi Teks Berjalan (Marquee Halus) */
    @keyframes marqueeScroll {
        0% {
            transform: translateX(0%);
        }

        100% {
            transform: translateX(-50%);
        }
    }

    .marquee-track {
        display: flex;
        width: max-content;
        animation: marqueeScroll 32s linear infinite;
    }

    .marquee-wrapper:hover .marquee-track {
        animation-play-state: paused;
    }

    /* Efek Ken Burns aktif pada slide yang sedang tampil */
    .hero-slide-item.is-active .hero-bg-img {
        animation: kenBurnsZoom 8s ease-out forwards;
    }

    /* Animasi teks masuk berurutan pada Hero Slide */
    .hero-slide-item .hero-anim {
        opacity: 0;
        transform: translateY(22px);
        transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1), transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .hero-slide-item.is-active .hero-anim {
        opacity: 1;
        transform: translateY(0);
    }

    .hero-slide-item.is-active .hero-delay-1 {
        transition-delay: 0.12s;
    }

    .hero-slide-item.is-active .hero-delay-2 {
        transition-delay: 0.25s;
    }

    .hero-slide-item.is-active .hero-delay-3 {
        transition-delay: 0.38s;
    }

    .hero-slide-item.is-active .hero-delay-4 {
        transition-delay: 0.50s;
    }

    /* Scroll Reveal untuk seluruh section & card */
    .reveal-up {
        opacity: 0;
        transform: translateY(28px);
        transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1), transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .reveal-up.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    /* Efek Kilau Tombol CTA */
    .btn-shimmer {
        position: relative;
        overflow: hidden;
    }

    .btn-shimmer::after {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 45%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.45), transparent);
        animation: shimmerSweep 3.2s infinite;
        pointer-events: none;
    }

    .animate-float-slow {
        animation: floatSlow 5s ease-in-out infinite;
    }
</style>

<!-- ================= 1. HERO SLIDER UTAMA (FULL-BLEED 100% LEBAR LAYAR) ================= -->
<?php if (!empty($sliders)) : ?>
    <div id="heroSectionWrapper" class="relative w-full overflow-hidden bg-emerald-950 group border-b border-emerald-900/40">

        <!-- Container Slide -->
        <div id="heroSlider" class="flex transition-transform duration-700 ease-out w-full">
            <?php foreach ($sliders as $idx => $slide) : ?>
                <?php
                $imgSlide  = base_url('uploads/slider/' . $slide['gambar']);
                $linkSlide = $slide['link_tombol'] ?? $slide['link'] ?? '';
                $btnText   = $slide['teks_tombol'] ?? 'Info Selengkapnya';
                ?>

                <div class="hero-slide-item <?= $idx === 0 ? 'is-active' : '' ?> w-full flex-shrink-0 relative">
                    <div class="relative w-full h-[45vh] sm:h-[60vh] md:h-[72vh] lg:h-[82vh] bg-emerald-950 flex items-center justify-center overflow-hidden">
                        <img src="<?= $imgSlide ?>"
                            alt="<?= esc($slide['judul'] ?? 'STAI DDI Majene') ?>"
                            onclick="openPreview('<?= $imgSlide ?>', '<?= esc($slide['judul'] ?? '') ?>')"
                            class="hero-bg-img w-full h-full object-cover object-center cursor-pointer"
                            onerror="this.onerror=null; this.src='https://placehold.co/1920x800/022c22/f59e0b?text=STAI+DDI+MAJENE';">

                        <!-- Gradient Overlay Emerald-Dark -->
                        <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/95 via-emerald-950/45 to-emerald-950/15 pointer-events-none"></div>
                    </div>

                    <!-- Konten Judul, Subjudul & Tombol CTA -->
                    <?php if (!empty($slide['judul']) || !empty($linkSlide)) : ?>
                        <div class="absolute inset-x-0 bottom-12 sm:bottom-16 z-20 pointer-events-none">
                            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                                <div class="max-w-3xl pointer-events-auto">
                                    <span class="hero-anim hero-delay-1 inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-amber-500/20 border border-amber-400/40 text-amber-300 text-[10px] sm:text-xs font-bold uppercase tracking-wider mb-3 backdrop-blur-sm">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                                        STAI DDI Majene
                                    </span>

                                    <?php if (!empty($slide['judul'])) : ?>
                                        <h2 class="hero-anim hero-delay-2 text-white text-xl sm:text-3xl md:text-5xl font-black drop-shadow-lg mb-2.5 line-clamp-2 leading-tight">
                                            <?= esc($slide['judul']) ?>
                                        </h2>
                                    <?php endif; ?>

                                    <?php if (!empty($slide['subjudul'])) : ?>
                                        <p class="hero-anim hero-delay-3 text-emerald-100/90 text-xs sm:text-base max-w-2xl mb-5 line-clamp-2 leading-relaxed">
                                            <?= esc($slide['subjudul']) ?>
                                        </p>
                                    <?php endif; ?>

                                    <?php if (!empty($linkSlide)) : ?>
                                        <div class="hero-anim hero-delay-4">
                                            <a href="<?= esc($linkSlide) ?>" class="btn-shimmer inline-flex items-center gap-2.5 px-5 py-2.5 sm:px-6 sm:py-3.5 bg-amber-500 hover:bg-amber-400 text-emerald-950 font-extrabold text-xs sm:text-sm rounded-xl transition-all duration-300 shadow-xl hover:scale-105 hover:shadow-amber-500/25 group/btn">
                                                <span><?= esc($btnText) ?></span>
                                                <svg class="w-4 h-4 transition-transform duration-300 group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                                </svg>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- CANVAS ANIMASI JARING LABA-LABA PADA SLIDER -->
        <canvas id="spiderWebCanvas" class="absolute inset-0 w-full h-full pointer-events-none z-10 opacity-90"></canvas>

        <!-- Tombol Navigasi Kiri & Kanan -->
        <button onclick="moveHeroSlide(-1)" aria-label="Slide Sebelumnya" class="absolute left-4 sm:left-8 top-1/2 -translate-y-1/2 p-3 sm:p-3.5 rounded-full bg-emerald-950/60 hover:bg-amber-500 hover:text-emerald-950 text-white transition-all duration-300 opacity-0 group-hover:opacity-100 hover:scale-110 backdrop-blur-md z-30 border border-white/15 shadow-xl">
            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
            </svg>
        </button>

        <button onclick="moveHeroSlide(1)" aria-label="Slide Selanjutnya" class="absolute right-4 sm:right-8 top-1/2 -translate-y-1/2 p-3 sm:p-3.5 rounded-full bg-emerald-950/60 hover:bg-amber-500 hover:text-emerald-950 text-white transition-all duration-300 opacity-0 group-hover:opacity-100 hover:scale-110 backdrop-blur-md z-30 border border-white/15 shadow-xl">
            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
            </svg>
        </button>

        <!-- Indikator Dots Bawah -->
        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-30 bg-emerald-950/65 px-4 py-2 rounded-full backdrop-blur-md border border-white/10">
            <?php foreach ($sliders as $index => $slide) : ?>
                <button onclick="goToHeroSlide(<?= $index ?>)" aria-label="Ke Slide <?= $index + 1 ?>" class="hero-dot-indicator w-2.5 h-2.5 rounded-full bg-white/40 hover:bg-amber-400 transition-all duration-300"></button>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<!-- ================= RUNNING TEXT / TEKS BERJALAN (INFO & PENGUMUMAN KAMPUS) ================= -->
<?php
$runningItems = [];

if (!empty($pengumuman) && is_array($pengumuman)) {
    foreach (array_slice($pengumuman, 0, 5) as $pItem) {
        $runningItems[] = [
            'label' => 'PENGUMUMAN',
            'badge' => 'bg-amber-500 text-emerald-950',
            'teks'  => $pItem['judul'] ?? '',
            'url'   => base_url('pengumuman/detail/' . ($pItem['slug'] ?? $pItem['id_pengumuman'] ?? '')),
        ];
    }
}

if (!empty($berita) && is_array($berita)) {
    foreach (array_slice($berita, 0, 4) as $bItem) {
        $runningItems[] = [
            'label' => 'BERITA TERKINI',
            'badge' => 'bg-emerald-600 text-white',
            'teks'  => $bItem['judul'] ?? '',
            'url'   => base_url('berita/detail/' . ($bItem['slug'] ?? $bItem['id_berita'] ?? '')),
        ];
    }
}

if (empty($runningItems)) {
    $runningItems = [
        [
            'label' => 'INFO PMB',
            'badge' => 'bg-amber-500 text-emerald-950',
            'teks'  => 'Selamat Datang di Portal Resmi STAI DDI Majene — Penerimaan Mahasiswa Baru (PMB) Telah Dibuka!',
            'url'   => base_url('pmb'),
        ],
        [
            'label' => 'KAMPUS UNGGUL',
            'badge' => 'bg-emerald-600 text-white',
            'teks'  => 'Mencetak Sarjana Islam yang Berilmu Amaliah, Beramal Ilmiah, dan Berakhlakul Karimah.',
            'url'   => base_url('prodi'),
        ],
    ];
}
?>
<div class="bg-emerald-950 border-b border-emerald-800/60 text-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center h-11">
        <!-- Label Tetap Kiri -->
        <div class="flex items-center gap-2 pr-4 py-1.5 bg-emerald-950 z-10 shrink-0 border-r border-emerald-800">
            <span class="relative flex h-2.5 w-2.5">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-amber-500"></span>
            </span>
            <span class="text-[11px] sm:text-xs font-extrabold uppercase tracking-wider text-amber-400">
                Info Sekilas
            </span>
        </div>

        <!-- Area Teks Berjalan (Pause saat hover) -->
        <div class="marquee-wrapper relative flex-1 overflow-hidden pl-4">
            <div class="marquee-track items-center gap-10">
                <?php for ($loop = 0; $loop < 2; $loop++) : ?>
                    <div class="flex items-center gap-10 shrink-0">
                        <?php foreach ($runningItems as $rItem) : ?>
                            <a href="<?= esc($rItem['url']) ?>" class="inline-flex items-center gap-2.5 text-xs text-emerald-50 hover:text-amber-300 transition group">
                                <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-wider <?= esc($rItem['badge']) ?>">
                                    <?= esc($rItem['label']) ?>
                                </span>
                                <span class="font-medium group-hover:underline">
                                    <?= esc($rItem['teks']) ?>
                                </span>
                                <span class="text-emerald-700 ml-3">&bull;</span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </div>
</div>

<!-- ================= PEMBUNGKUS KONTEN UTAMA CENTER (MAX-W-7XL MX-AUTO) ================= -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-10">

    <!-- ================= 2. QUICK BANNER PMB & INFO KAMPUS ================= -->
    <div class="reveal-up relative overflow-hidden bg-gradient-to-r from-emerald-950 via-emerald-900 to-teal-950 rounded-3xl p-6 sm:p-8 text-white shadow-lg border border-emerald-800/60 flex flex-col md:flex-row items-center justify-between gap-6">
        <!-- Dekorasi Cahaya Halus -->
        <div class="absolute -right-12 -top-12 w-48 h-48 bg-amber-500/15 rounded-full blur-2xl pointer-events-none animate-float-slow"></div>
        <div class="absolute -left-12 -bottom-12 w-48 h-48 bg-emerald-400/10 rounded-full blur-2xl pointer-events-none"></div>

        <div class="relative z-10 space-y-2 text-center md:text-left">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 text-xs font-bold border border-amber-400/30">
                <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
                Penerimaan Mahasiswa Baru (PMB Online)
            </span>
            <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">
                Raih Masa Depan Gemilang Bersama <span class="text-amber-400">STAI DDI Majene</span>
            </h2>
            <p class="text-xs sm:text-sm text-emerald-100/85 max-w-2xl">
                Pilih program studi unggulan berbasis nilai keislaman, didukung dosen berkompeten, fasilitas akademik modern, dan peluang beasiswa pendidikan.
            </p>
        </div>
        <div class="relative z-10 flex flex-wrap items-center justify-center gap-3 shrink-0">
            <a href="<?= base_url('pmb') ?>" class="btn-shimmer px-5 py-3 bg-amber-500 hover:bg-amber-400 text-emerald-950 font-extrabold text-xs sm:text-sm rounded-xl shadow-lg hover:-translate-y-0.5 transition-all duration-300">
                Daftar PMB Sekarang &rarr;
            </a>
            <a href="<?= base_url('prodi') ?>" class="px-5 py-3 bg-white/10 hover:bg-white/20 text-white font-bold text-xs sm:text-sm rounded-xl border border-white/15 hover:-translate-y-0.5 transition-all duration-300">
                Lihat Program Studi
            </a>
        </div>
    </div>

    <!-- ================= 3. CONTAINER UTAMA (BANNER SAMPING & BERITA/PENGUMUMAN) ================= -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- KOLOM KIRI: BANNER INFORMASI / PMB SLIDER -->
        <?php if (!empty($banners)) : ?>
            <div class="reveal-up lg:col-span-5 order-2 lg:order-1 lg:sticky lg:top-20">
                <div class="relative overflow-hidden rounded-3xl shadow-md hover:shadow-xl transition-shadow duration-500 bg-emerald-950 group border border-slate-200/80">
                    <div id="bannerSlider" class="flex transition-transform duration-500 ease-out w-full">
                        <?php foreach ($banners as $banner) : ?>
                            <?php $imagePath = base_url('uploads/banner/' . $banner['gambar']); ?>

                            <div class="w-full flex-shrink-0 relative h-auto aspect-[4/5] sm:aspect-square lg:h-[580px] overflow-hidden">
                                <img src="<?= $imagePath ?>"
                                    alt="<?= esc($banner['judul']) ?>"
                                    onclick="openPreview('<?= $imagePath ?>', '<?= esc($banner['judul']) ?>')"
                                    class="w-full h-full object-cover cursor-pointer transition-transform duration-700 group-hover:scale-105"
                                    onerror="this.onerror=null; this.src='https://placehold.co/800x800/022c22/f59e0b?text=Info+STAI+DDI+Majene';">

                                <div class="absolute inset-0 bg-gradient-to-t from-emerald-950 via-emerald-950/45 to-transparent flex items-end pointer-events-none">
                                    <div class="p-5 sm:p-6 text-white space-y-2.5 pointer-events-auto w-full">
                                        <span class="px-3 py-1 bg-emerald-700/90 backdrop-blur-md text-[10px] sm:text-[11px] font-bold uppercase tracking-wider rounded-lg border border-emerald-400/30 inline-block">
                                            <?= esc($banner['posisi'] ?? 'Informasi Kampus') ?>
                                        </span>
                                        <h3 class="text-lg sm:text-2xl font-extrabold text-white leading-snug line-clamp-2">
                                            <?= esc($banner['judul']) ?>
                                        </h3>
                                        <?php if (!empty($banner['link'])) : ?>
                                            <a href="<?= esc($banner['link']) ?>" class="btn-shimmer inline-flex items-center gap-2 px-4 py-2.5 bg-amber-500 hover:bg-amber-400 text-emerald-950 font-bold text-xs rounded-xl transition-all duration-300 shadow-md w-full justify-center mt-2 group/banner">
                                                <span>Lihat Detail Informasi</span>
                                                <svg class="w-4 h-4 transition-transform duration-300 group-hover/banner:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                                </svg>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Navigasi Banner Slider -->
                    <button onclick="moveSlide(-1)" aria-label="Banner Sebelumnya" class="absolute left-3 top-1/2 -translate-y-1/2 p-2 rounded-full bg-emerald-950/60 hover:bg-amber-500 hover:text-emerald-950 text-white transition-all duration-300 opacity-0 group-hover:opacity-100 backdrop-blur-sm z-10">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <button onclick="moveSlide(1)" aria-label="Banner Selanjutnya" class="absolute right-3 top-1/2 -translate-y-1/2 p-2 rounded-full bg-emerald-950/60 hover:bg-amber-500 hover:text-emerald-950 text-white transition-all duration-300 opacity-0 group-hover:opacity-100 backdrop-blur-sm z-10">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>

                    <!-- Indikator Banner -->
                    <div class="absolute bottom-3 right-4 flex gap-1.5 z-10">
                        <?php foreach ($banners as $index => $banner) : ?>
                            <button onclick="goToSlide(<?= $index ?>)" class="dot-indicator w-2 h-2 rounded-full bg-white/50 transition-all duration-300"></button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- KOLOM KANAN: STATISTIK KAMPUS, BERITA & PENGUMUMAN -->
        <div class="<?= !empty($banners) ? 'lg:col-span-7' : 'lg:col-span-12' ?> order-1 lg:order-2 space-y-8">

            <!-- STATISTIK KUNCI KAMPUS (DENGAN ANIMASI HITUNG ANGKA) -->
            <section class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="reveal-up bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md hover:-translate-y-1 hover:border-emerald-300 transition-all duration-300 flex items-center gap-3 group" style="transition-delay: 0.05s;">
                    <div class="p-2.5 bg-emerald-50 text-emerald-700 rounded-xl group-hover:scale-110 group-hover:bg-emerald-700 group-hover:text-white transition-all duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                        </svg>
                    </div>
                    <div>
                        <span class="counter-number block text-xl font-extrabold text-slate-800" data-target="<?= (int) ($total_prodi ?? count($prodi_list ?? [])) ?>">0</span>
                        <span class="text-[11px] text-slate-500 font-semibold">Program Studi</span>
                    </div>
                </div>

                <div class="reveal-up bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md hover:-translate-y-1 hover:border-amber-300 transition-all duration-300 flex items-center gap-3 group" style="transition-delay: 0.12s;">
                    <div class="p-2.5 bg-amber-50 text-amber-600 rounded-xl group-hover:scale-110 group-hover:bg-amber-500 group-hover:text-emerald-950 transition-all duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <span class="counter-number block text-xl font-extrabold text-slate-800" data-target="<?= (int) ($total_dosen ?? 0) ?>">0</span>
                        <span class="text-[11px] text-slate-500 font-semibold">Dosen &amp; Tendik</span>
                    </div>
                </div>

                <div class="reveal-up bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md hover:-translate-y-1 hover:border-teal-300 transition-all duration-300 flex items-center gap-3 group" style="transition-delay: 0.19s;">
                    <div class="p-2.5 bg-teal-50 text-teal-600 rounded-xl group-hover:scale-110 group-hover:bg-teal-600 group-hover:text-white transition-all duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <span class="counter-number block text-xl font-extrabold text-slate-800" data-target="<?= (int) ($total_mitra ?? count($mitra_list ?? [])) ?>">0</span>
                        <span class="text-[11px] text-slate-500 font-semibold">Mitra Kerja Sama</span>
                    </div>
                </div>

                <div class="reveal-up bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md hover:-translate-y-1 hover:border-lime-300 transition-all duration-300 flex items-center gap-3 group" style="transition-delay: 0.26s;">
                    <div class="p-2.5 bg-lime-50 text-lime-700 rounded-xl group-hover:scale-110 group-hover:bg-lime-600 group-hover:text-white transition-all duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                        </svg>
                    </div>
                    <div>
                        <span class="counter-number block text-xl font-extrabold text-slate-800" data-target="<?= (int) ($total_prestasi ?? 0) ?>">0</span>
                        <span class="text-[11px] text-slate-500 font-semibold">Prestasi Kampus</span>
                    </div>
                </div>
            </section>

            <!-- BERITA & ARTIKEL KAMPUS TERKINI -->
            <section class="reveal-up space-y-4">
                <div class="flex items-center justify-between border-b-2 border-emerald-700 pb-2">
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                        <span class="w-3 h-3 bg-emerald-700 rounded-full inline-block animate-pulse"></span>
                        Berita &amp; Kegiatan Terbaru
                    </h2>
                    <a href="<?= base_url('berita') ?>" class="text-xs font-bold text-emerald-700 hover:underline inline-flex items-center gap-1 group">
                        <span>Semua Berita</span>
                        <span class="transition-transform duration-300 group-hover:translate-x-1">&rarr;</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <?php if (!empty($berita)) : ?>
                        <?php
                        usort($berita, function ($a, $b) {
                            return strtotime($b['tanggal']) - strtotime($a['tanggal']);
                        });
                        $beritaTerbaru = array_slice($berita, 0, 4);
                        ?>

                        <?php foreach ($beritaTerbaru as $bIdx => $item) : ?>
                            <?php
                            $urlDetail = base_url('berita/detail/' . ($item['slug'] ?? $item['id_berita'] ?? ''));
                            $imgBerita = !empty($item['gambar'])
                                ? base_url('uploads/berita/' . $item['gambar'])
                                : 'https://placehold.co/600x400/022c22/f59e0b?text=STAI+DDI+Majene';
                            ?>
                            <article class="reveal-up bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden hover:shadow-lg hover:-translate-y-1.5 hover:border-emerald-300 transition-all duration-300 group flex flex-col justify-between" style="transition-delay: <?= $bIdx * 0.08 ?>s;">
                                <div>
                                    <div class="relative h-44 overflow-hidden bg-slate-100">
                                        <img src="<?= $imgBerita ?>"
                                            alt="<?= esc($item['judul']) ?>"
                                            onclick="openPreview('<?= $imgBerita ?>', '<?= esc($item['judul']) ?>')"
                                            class="w-full h-full object-cover cursor-pointer group-hover:scale-110 transition-transform duration-500 ease-out"
                                            onerror="this.onerror=null; this.src='https://placehold.co/600x400/022c22/f59e0b?text=Berita+Kampus';">
                                        <span class="absolute top-3 left-3 px-2.5 py-1 bg-emerald-700 text-white text-[10px] font-bold rounded-lg uppercase tracking-wider shadow">
                                            <?= esc($item['kategori'] ?? 'Berita') ?>
                                        </span>
                                    </div>
                                    <div class="p-4 space-y-2">
                                        <div class="flex items-center justify-between text-[11px] text-slate-400 font-medium">
                                            <span><?= date('d M Y', strtotime($item['tanggal'])) ?></span>
                                            <span>Oleh <?= esc($item['penulis'] ?? 'Humas') ?></span>
                                        </div>
                                        <h3 class="font-bold text-slate-800 text-sm group-hover:text-emerald-700 transition line-clamp-2">
                                            <a href="<?= $urlDetail ?>">
                                                <?= esc($item['judul']) ?>
                                            </a>
                                        </h3>
                                        <p class="text-slate-600 text-xs line-clamp-3 leading-relaxed">
                                            <?= esc(strip_tags($item['isi'] ?? '')) ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="p-4 pt-0">
                                    <a href="<?= $urlDetail ?>" class="inline-flex items-center text-xs font-bold text-emerald-700 hover:underline gap-1 group/link">
                                        <span>Baca Selengkapnya</span>
                                        <span class="transition-transform duration-300 group-hover/link:translate-x-1">&rarr;</span>
                                    </a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <div class="col-span-2 p-8 text-center text-xs text-slate-500 bg-white rounded-2xl border border-slate-200">
                            Belum ada berita kampus yang dipublikasikan.
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            <!-- PENGUMUMAN & EDARAN RESMI TERKINI -->
            <section class="reveal-up space-y-4 pt-2">
                <div class="flex items-center justify-between border-b-2 border-amber-500 pb-2">
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                        <span class="w-3 h-3 bg-amber-500 rounded-full inline-block animate-pulse"></span>
                        Pengumuman &amp; Edaran Akademik
                    </h2>
                    <a href="<?= base_url('pengumuman') ?>" class="text-xs font-bold text-amber-600 hover:underline inline-flex items-center gap-1 group">
                        <span>Semua Pengumuman</span>
                        <span class="transition-transform duration-300 group-hover:translate-x-1">&rarr;</span>
                    </a>
                </div>

                <div class="space-y-3">
                    <?php if (!empty($pengumuman)) : ?>
                        <?php
                        $pengumumanTerbaru = array_slice($pengumuman, 0, 4);
                        foreach ($pengumumanTerbaru as $pIdx => $info) :
                            $urlPengumuman = base_url('pengumuman/detail/' . ($info['slug'] ?? $info['id_pengumuman'] ?? ''));
                        ?>
                            <a href="<?= $urlPengumuman ?>" class="reveal-up block bg-white p-4 rounded-2xl border border-slate-200/80 hover:border-amber-400 hover:shadow-md hover:translate-x-1 transition-all duration-300 group" style="transition-delay: <?= $pIdx * 0.07 ?>s;">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="space-y-1">
                                        <span class="text-[11px] font-semibold text-amber-600">
                                            <?= date('d M Y', strtotime($info['tanggal'])) ?>
                                        </span>
                                        <h3 class="text-sm font-bold text-slate-800 group-hover:text-emerald-700 transition">
                                            <?= esc($info['judul']) ?>
                                        </h3>
                                        <p class="text-xs text-slate-500 line-clamp-1">
                                            <?= esc(strip_tags($info['isi'] ?? '')) ?>
                                        </p>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 group-hover:bg-amber-500 group-hover:text-emerald-950 text-slate-600 text-[11px] font-bold shrink-0 transition-colors duration-300">
                                        Detail
                                    </span>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <div class="p-6 text-center text-xs text-slate-500 bg-white rounded-2xl border border-slate-200">
                            Belum ada pengumuman terbaru.
                        </div>
                    <?php endif; ?>
                </div>
            </section>

        </div>

    </div>

    <!-- ================= 4. PROGRAM STUDI (PRODI) ================= -->
    <?php if (!empty($prodi_list)) : ?>
        <section class="reveal-up bg-white p-6 md:p-8 rounded-3xl border border-slate-200/80 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-6 gap-2">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-800">Program Studi (S1)</h2>
                    <p class="text-xs text-slate-500">Program studi terakreditasi yang memadukan keilmuan Islam dan kompetensi profesional</p>
                </div>
                <a href="<?= base_url('prodi') ?>" class="text-xs font-bold text-emerald-700 hover:underline inline-flex items-center gap-1 group">
                    <span>Lihat Detail Kurikulum &amp; Akreditasi</span>
                    <span class="transition-transform duration-300 group-hover:translate-x-1">&rarr;</span>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <?php foreach ($prodi_list as $pIdx => $prodi) : ?>
                    <a href="<?= base_url('prodi/' . esc($prodi['slug'] ?? $prodi['id_prodi'])) ?>" class="reveal-up p-5 rounded-2xl border border-slate-200/80 bg-slate-50/60 hover:bg-emerald-50/70 hover:border-emerald-300 hover:shadow-md hover:-translate-y-1 transition-all duration-300 group flex items-start gap-4" style="transition-delay: <?= $pIdx * 0.07 ?>s;">
                        <div class="w-12 h-12 rounded-xl bg-emerald-900 text-amber-400 flex items-center justify-center font-black text-sm shrink-0 group-hover:bg-amber-500 group-hover:text-emerald-950 group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                            <?= esc($prodi['kode_prodi'] ?? strtoupper(substr($prodi['nama_prodi'], 0, 3))) ?>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-800 group-hover:text-emerald-700 transition">
                                <?= esc($prodi['nama_prodi']) ?>
                            </h3>
                            <p class="text-xs text-slate-500 mt-1 line-clamp-2">
                                <?= esc(strip_tags($prodi['deskripsi'] ?? 'Program Studi unggulan STAI DDI Majene.')) ?>
                            </p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- ================= 5. MITRA KERJA SAMA & LEMBAGA ================= -->
    <?php if (!empty($mitra_list)) : ?>
        <section class="reveal-up bg-white p-6 md:p-8 rounded-3xl border border-slate-200/80 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-6 gap-2">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-800">Mitra Kerja Sama &amp; Kelembagaan</h2>
                    <p class="text-xs text-slate-500">Jaringan kemitraan Tri Dharma Perguruan Tinggi, PPL/KKN, serta lembaga pendidikan dan pemerintahan</p>
                </div>
                <a href="<?= base_url('mitra') ?>" class="text-xs font-bold text-emerald-700 hover:underline inline-flex items-center gap-1 group">
                    <span>Seluruh Mitra Kerja Sama</span>
                    <span class="transition-transform duration-300 group-hover:translate-x-1">&rarr;</span>
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4 text-center">
                <?php foreach (array_slice($mitra_list, 0, 12) as $mIdx => $mitra) : ?>
                    <?php $namaMitra = $mitra['nama_mitra'] ?? $mitra['nama_perusahaan'] ?? 'Mitra'; ?>
                    <div class="reveal-up p-4 rounded-2xl border border-slate-100 bg-slate-50/50 hover:bg-white hover:border-emerald-200 hover:shadow-md hover:-translate-y-1 transition-all duration-300 flex flex-col items-center justify-center group" style="transition-delay: <?= $mIdx * 0.04 ?>s;">
                        <?php if (!empty($mitra['logo'])) : ?>
                            <img src="<?= base_url('uploads/mitra/' . $mitra['logo']) ?>" alt="<?= esc($namaMitra) ?>" class="h-12 object-contain mb-2 transition-transform duration-300 group-hover:scale-110">
                        <?php else : ?>
                            <div class="w-10 h-10 mb-2 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs transition-transform duration-300 group-hover:scale-110">
                                <?= strtoupper(substr($namaMitra, 0, 2)) ?>
                            </div>
                        <?php endif; ?>
                        <span class="block text-[11px] font-bold text-slate-700 line-clamp-1">
                            <?= esc($namaMitra) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

</div>

<!-- ================= MODAL PREVIEW GAMBAR (SLIDER, BANNER & BERITA) ================= -->
<div id="imagePreviewModal" onclick="if(event.target === this) closePreview()" class="fixed inset-0 z-50 hidden opacity-0 bg-emerald-950/90 backdrop-blur-md flex items-center justify-center p-4 transition-opacity duration-300">
    <button onclick="closePreview()" aria-label="Tutup Preview" class="absolute top-5 right-5 p-2.5 rounded-full bg-white/10 hover:bg-amber-500 hover:text-emerald-950 text-white transition-all duration-300 hover:rotate-90">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
    <div id="previewModalBox" class="max-w-5xl w-full flex flex-col items-center transform scale-95 transition-transform duration-300">
        <img id="previewModalImg" src="" alt="Preview" class="max-h-[80vh] w-auto rounded-2xl shadow-2xl border border-white/10 object-contain">
        <p id="previewModalCaption" class="text-white text-sm font-semibold mt-4 text-center max-w-2xl"></p>
    </div>
</div>

<!-- ================= SCRIPT HERO SLIDER, JARING LABA-LABA, BANNER SLIDER & REVEAL ================= -->
<script>
    // 0. EFEK JARING LABA-LABA INTERAKTIF PADA SLIDER (EMERALD & GOLD)
    (function initSpiderWebNetwork() {
        const wrapper = document.getElementById('heroSectionWrapper');
        const canvas = document.getElementById('spiderWebCanvas');
        if (!wrapper || !canvas) return;

        const ctx = canvas.getContext('2d');
        let width = 0;
        let height = 0;
        let nodes = [];
        const mouse = {
            x: null,
            y: null,
            radius: 175
        };

        function setupWeb() {
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            const rect = wrapper.getBoundingClientRect();
            width = rect.width;
            height = rect.height;
            canvas.width = width * dpr;
            canvas.height = height * dpr;
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

            const nodeCount = Math.max(30, Math.min(72, Math.floor((width * height) / 13500)));
            nodes = [];

            for (let i = 0; i < nodeCount; i++) {
                nodes.push({
                    x: Math.random() * width,
                    y: Math.random() * height,
                    vx: (Math.random() - 0.5) * 0.65,
                    vy: (Math.random() - 0.5) * 0.65,
                    radius: Math.random() * 1.8 + 1.2,
                    isGold: i % 3 === 0
                });
            }
        }

        setupWeb();
        window.addEventListener('resize', setupWeb);

        wrapper.addEventListener('mousemove', (e) => {
            const rect = wrapper.getBoundingClientRect();
            mouse.x = e.clientX - rect.left;
            mouse.y = e.clientY - rect.top;
        });

        wrapper.addEventListener('mouseleave', () => {
            mouse.x = null;
            mouse.y = null;
        });

        function animateWeb() {
            ctx.clearRect(0, 0, width, height);
            const maxDist = width < 640 ? 115 : 150;

            for (let i = 0; i < nodes.length; i++) {
                const p1 = nodes[i];

                p1.x += p1.vx;
                p1.y += p1.vy;

                if (p1.x <= 0 || p1.x >= width) p1.vx *= -1;
                if (p1.y <= 0 || p1.y >= height) p1.vy *= -1;

                // Benang jaring antar simpul yang berdekatan
                for (let j = i + 1; j < nodes.length; j++) {
                    const p2 = nodes[j];
                    const dx = p1.x - p2.x;
                    const dy = p1.y - p2.y;
                    const dist = Math.hypot(dx, dy);

                    if (dist < maxDist) {
                        const alpha = (1 - dist / maxDist) * 0.45;
                        ctx.beginPath();
                        ctx.moveTo(p1.x, p1.y);
                        ctx.lineTo(p2.x, p2.y);
                        ctx.strokeStyle = (p1.isGold || p2.isGold) ?
                            `rgba(251, 191, 36, ${alpha})` :
                            `rgba(110, 231, 183, ${alpha})`;
                        ctx.lineWidth = 1;
                        ctx.stroke();
                    }
                }

                // Benang jaring interaktif yang tertarik ke kursor mouse
                if (mouse.x !== null && mouse.y !== null) {
                    const mdx = p1.x - mouse.x;
                    const mdy = p1.y - mouse.y;
                    const mDist = Math.hypot(mdx, mdy);

                    if (mDist < mouse.radius) {
                        const mAlpha = (1 - mDist / mouse.radius) * 0.78;
                        ctx.beginPath();
                        ctx.moveTo(p1.x, p1.y);
                        ctx.lineTo(mouse.x, mouse.y);
                        ctx.strokeStyle = `rgba(245, 158, 11, ${mAlpha})`;
                        ctx.lineWidth = 1.25;
                        ctx.stroke();

                        p1.x -= mdx * 0.004;
                        p1.y -= mdy * 0.004;
                    }
                }

                // Titik simpul bercahaya
                ctx.beginPath();
                ctx.arc(p1.x, p1.y, p1.radius, 0, Math.PI * 2);
                ctx.fillStyle = p1.isGold ?
                    'rgba(253, 224, 71, 0.9)' :
                    'rgba(167, 243, 208, 0.85)';
                ctx.fill();
            }

            requestAnimationFrame(animateWeb);
        }

        animateWeb();
    })();

    // 1. HERO SLIDER + TRIGGER ANIMASI TEKS & KEN BURNS
    let currentHero = 0;
    const heroSlider = document.getElementById('heroSlider');
    const heroSlideItems = document.querySelectorAll('.hero-slide-item');
    const heroDots = document.querySelectorAll('.hero-dot-indicator');
    const totalHero = heroDots.length;

    function updateHeroSlider() {
        if (!heroSlider || totalHero === 0) return;
        heroSlider.style.transform = `translateX(-${currentHero * 100}%)`;

        heroSlideItems.forEach((slideEl, idx) => {
            if (idx === currentHero) {
                slideEl.classList.remove('is-active');
                void slideEl.offsetWidth; // reset animasi CSS agar berulang mulus
                slideEl.classList.add('is-active');
            } else {
                slideEl.classList.remove('is-active');
            }
        });

        heroDots.forEach((dot, idx) => {
            dot.classList.toggle('bg-amber-400', idx === currentHero);
            dot.classList.toggle('w-6', idx === currentHero);
            dot.classList.toggle('bg-white/40', idx !== currentHero);
        });
    }

    function moveHeroSlide(step) {
        if (totalHero === 0) return;
        currentHero = (currentHero + step + totalHero) % totalHero;
        updateHeroSlider();
    }

    function goToHeroSlide(index) {
        currentHero = index;
        updateHeroSlider();
    }

    if (totalHero > 0) {
        updateHeroSlider();
        setInterval(() => moveHeroSlide(1), 6500);
    }

    // 2. BANNER SLIDER
    let currentBanner = 0;
    const bannerSlider = document.getElementById('bannerSlider');
    const bannerDots = document.querySelectorAll('.dot-indicator');
    const totalBanner = bannerDots.length;

    function updateBannerSlider() {
        if (!bannerSlider || totalBanner === 0) return;
        bannerSlider.style.transform = `translateX(-${currentBanner * 100}%)`;
        bannerDots.forEach((dot, idx) => {
            dot.classList.toggle('bg-amber-400', idx === currentBanner);
            dot.classList.toggle('w-5', idx === currentBanner);
            dot.classList.toggle('bg-white/50', idx !== currentBanner);
        });
    }

    function moveSlide(step) {
        if (totalBanner === 0) return;
        currentBanner = (currentBanner + step + totalBanner) % totalBanner;
        updateBannerSlider();
    }

    function goToSlide(index) {
        currentBanner = index;
        updateBannerSlider();
    }

    if (totalBanner > 0) {
        updateBannerSlider();
        setInterval(() => moveSlide(1), 5000);
    }

    // 3. MODAL PREVIEW GAMBAR DENGAN TRANSISI HALUS
    function openPreview(src, caption = '') {
        const modal = document.getElementById('imagePreviewModal');
        const box = document.getElementById('previewModalBox');
        const img = document.getElementById('previewModalImg');
        const cap = document.getElementById('previewModalCaption');

        img.src = src;
        cap.textContent = caption;
        modal.classList.remove('hidden');

        requestAnimationFrame(() => {
            modal.classList.remove('opacity-0');
            box.classList.remove('scale-95');
            box.classList.add('scale-100');
        });
    }

    function closePreview() {
        const modal = document.getElementById('imagePreviewModal');
        const box = document.getElementById('previewModalBox');

        modal.classList.add('opacity-0');
        box.classList.remove('scale-100');
        box.classList.add('scale-95');

        setTimeout(() => {
            modal.classList.add('hidden');
        }, 280);
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closePreview();
    });

    // 4. SCROLL REVEAL & COUNTER ANGKA STATISTIK
    document.addEventListener('DOMContentLoaded', () => {
        const revealEls = document.querySelectorAll('.reveal-up');
        const counterEls = document.querySelectorAll('.counter-number');

        const animateCounter = (el) => {
            if (el.dataset.counted === 'true') return;
            el.dataset.counted = 'true';

            const target = parseInt(el.dataset.target || '0', 10);
            if (target <= 0) {
                el.textContent = '0';
                return;
            }

            const duration = 1200;
            const startTime = performance.now();

            const step = (now) => {
                const progress = Math.min((now - startTime) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = Math.floor(eased * target);

                if (progress < 1) {
                    requestAnimationFrame(step);
                } else {
                    el.textContent = target;
                }
            };

            requestAnimationFrame(step);
        };

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');

                        entry.target.querySelectorAll('.counter-number').forEach(animateCounter);
                        if (entry.target.classList.contains('counter-number')) {
                            animateCounter(entry.target);
                        }

                        obs.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.12,
                rootMargin: '0px 0px -30px 0px'
            });

            revealEls.forEach((el) => observer.observe(el));
            counterEls.forEach((el) => observer.observe(el));
        } else {
            revealEls.forEach((el) => el.classList.add('is-visible'));
            counterEls.forEach((el) => (el.textContent = el.dataset.target || '0'));
        }
    });
</script>

<?= $this->endSection() ?>