<?= $this->extend('pages/layout/main') ?>

<?= $this->section('content') ?>

<!-- ================= 1. HERO SLIDER UTAMA (FULL-BLEED 100% LEBAR LAYAR) ================= -->
<?php if (!empty($sliders)) : ?>
    <div class="relative w-full overflow-hidden bg-slate-950 group border-b border-blue-900/40">

        <!-- Container Slide -->
        <div id="heroSlider" class="flex transition-transform duration-700 ease-in-out w-full">
            <?php foreach ($sliders as $slide) : ?>
                <?php
                $imgSlide  = base_url('uploads/slider/' . $slide['gambar']);
                $linkSlide = $slide['link_tombol'] ?? $slide['link'] ?? '';
                $btnText   = $slide['teks_tombol'] ?? 'Info Selengkapnya';
                ?>

                <div class="w-full flex-shrink-0 relative">
                    <div class="relative w-full h-[45vh] sm:h-[60vh] md:h-[72vh] lg:h-[82vh] bg-slate-900 flex items-center justify-center overflow-hidden">
                        <img src="<?= $imgSlide ?>"
                            alt="<?= esc($slide['judul'] ?? 'SMK YPPP Wonomulyo') ?>"
                            onclick="openPreview('<?= $imgSlide ?>', '<?= esc($slide['judul'] ?? '') ?>')"
                            class="w-full h-full object-cover object-center cursor-pointer hover:scale-105 transition-transform duration-700"
                            onerror="this.onerror=null; this.src='https://placehold.co/1920x800/0f172a/f59e0b?text=SMK+YPPP+WONOMULYO';">

                        <!-- Gradient Overlay Slate-Navy -->
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/95 via-slate-950/40 to-transparent pointer-events-none"></div>
                    </div>

                    <!-- Konten Judul, Subjudul & Tombol CTA (Center sejajar container) -->
                    <?php if (!empty($slide['judul']) || !empty($linkSlide)) : ?>
                        <div class="absolute inset-x-0 bottom-10 sm:bottom-14 z-10 pointer-events-none">
                            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                                <div class="max-w-3xl pointer-events-auto">
                                    <span class="inline-block px-3 py-1 rounded-full bg-amber-500/20 border border-amber-400/40 text-amber-300 text-[10px] sm:text-xs font-bold uppercase tracking-wider mb-3 backdrop-blur-sm">
                                        SMK YPPP Wonomulyo
                                    </span>

                                    <?php if (!empty($slide['judul'])) : ?>
                                        <h2 class="text-white text-xl sm:text-3xl md:text-5xl font-black drop-shadow-lg mb-2.5 line-clamp-2 leading-tight">
                                            <?= esc($slide['judul']) ?>
                                        </h2>
                                    <?php endif; ?>

                                    <?php if (!empty($slide['subjudul'])) : ?>
                                        <p class="text-slate-200 text-xs sm:text-base max-w-2xl mb-4 line-clamp-2">
                                            <?= esc($slide['subjudul']) ?>
                                        </p>
                                    <?php endif; ?>

                                    <?php if (!empty($linkSlide)) : ?>
                                        <a href="<?= esc($linkSlide) ?>" class="inline-flex items-center gap-2.5 px-5 py-2.5 sm:px-6 sm:py-3 bg-amber-500 hover:bg-amber-400 text-slate-950 font-extrabold text-xs sm:text-sm rounded-xl transition-all duration-300 shadow-xl hover:scale-105">
                                            <span><?= esc($btnText) ?></span>
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                            </svg>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Tombol Navigasi Kiri & Kanan -->
        <button onclick="moveHeroSlide(-1)" aria-label="Slide Sebelumnya" class="absolute left-4 sm:left-8 top-1/2 -translate-y-1/2 p-3 sm:p-3.5 rounded-full bg-slate-950/50 hover:bg-amber-500 hover:text-slate-950 text-white transition-all duration-300 opacity-0 group-hover:opacity-100 backdrop-blur-md z-20 border border-white/15 shadow-xl">
            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
            </svg>
        </button>

        <button onclick="moveHeroSlide(1)" aria-label="Slide Selanjutnya" class="absolute right-4 sm:right-8 top-1/2 -translate-y-1/2 p-3 sm:p-3.5 rounded-full bg-slate-950/50 hover:bg-amber-500 hover:text-slate-950 text-white transition-all duration-300 opacity-0 group-hover:opacity-100 backdrop-blur-md z-20 border border-white/15 shadow-xl">
            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
            </svg>
        </button>

        <!-- Indikator Dots Bawah -->
        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-20 bg-slate-950/50 px-4 py-2 rounded-full backdrop-blur-md border border-white/10">
            <?php foreach ($sliders as $index => $slide) : ?>
                <button onclick="goToHeroSlide(<?= $index ?>)" aria-label="Ke Slide <?= $index + 1 ?>" class="hero-dot-indicator w-2.5 h-2.5 rounded-full bg-white/40 hover:bg-amber-400 transition-all duration-300"></button>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<!-- ================= PEMBUNGKUS KONTEN UTAMA CENTER (MAX-W-7XL MX-AUTO) ================= -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-10">

    <!-- ================= 2. QUICK BANNER PPDB & INFO SEKOLAH ================= -->
    <div class="bg-gradient-to-r from-slate-900 via-blue-950 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-lg border border-blue-900/50 flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="space-y-2 text-center md:text-left">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 text-xs font-bold border border-amber-400/30">
                <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
                Sistem Penerimaan Murid Baru (SPMB)
            </span>
            <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">
                Wujudkan Masa Depan Vokasi Bersama <span class="text-amber-400">SMK YPPP Wonomulyo</span>
            </h2>
            <p class="text-xs sm:text-sm text-slate-300 max-w-2xl">
                Pilih kompetensi keahlian unggulan dengan dukungan fasilitas praktik modern, tenaga pendidik tersertifikasi, dan jaringan mitra industri luas.
            </p>
        </div>
        <div class="flex flex-wrap items-center justify-center gap-3 shrink-0">
            <a href="<?= base_url('ppdb') ?>" class="px-5 py-3 bg-amber-500 hover:bg-amber-400 text-slate-950 font-extrabold text-xs sm:text-sm rounded-xl shadow-lg transition">
                Daftar SPMB Sekarang &rarr;
            </a>
            <a href="<?= base_url('jurusan') ?>" class="px-5 py-3 bg-white/10 hover:bg-white/20 text-white font-bold text-xs sm:text-sm rounded-xl border border-white/15 transition">
                Lihat Jurusan
            </a>
        </div>
    </div>

    <!-- ================= 3. CONTAINER UTAMA (BANNER SAMPING & BERITA/PENGUMUMAN) ================= -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- KOLOM KIRI: BANNER INFORMASI / PPDB SLIDER -->
        <?php if (!empty($banners)) : ?>
            <div class="lg:col-span-5 order-2 lg:order-1 lg:sticky lg:top-20">
                <div class="relative overflow-hidden rounded-3xl shadow-md bg-slate-900 group border border-slate-200/80">
                    <div id="bannerSlider" class="flex transition-transform duration-500 ease-in-out w-full">
                        <?php foreach ($banners as $banner) : ?>
                            <?php $imagePath = base_url('uploads/banner/' . $banner['gambar']); ?>

                            <div class="w-full flex-shrink-0 relative h-auto aspect-[4/5] sm:aspect-square lg:h-[580px]">
                                <img src="<?= $imagePath ?>"
                                    alt="<?= esc($banner['judul']) ?>"
                                    onclick="openPreview('<?= $imagePath ?>', '<?= esc($banner['judul']) ?>')"
                                    class="w-full h-full object-cover cursor-pointer"
                                    onerror="this.onerror=null; this.src='https://placehold.co/800x800/0f172a/f59e0b?text=Info+SMK+YPPP';">

                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/45 to-transparent flex items-end pointer-events-none">
                                    <div class="p-5 sm:p-6 text-white space-y-2.5 pointer-events-auto w-full">
                                        <span class="px-3 py-1 bg-blue-700/90 backdrop-blur-md text-[10px] sm:text-[11px] font-bold uppercase tracking-wider rounded-lg border border-blue-400/30 inline-block">
                                            <?= esc($banner['posisi'] ?? 'Informasi') ?>
                                        </span>
                                        <h3 class="text-lg sm:text-2xl font-extrabold text-white leading-snug line-clamp-2">
                                            <?= esc($banner['judul']) ?>
                                        </h3>
                                        <?php if (!empty($banner['link'])) : ?>
                                            <a href="<?= esc($banner['link']) ?>" class="inline-flex items-center gap-2 px-4 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs rounded-xl transition shadow-md w-full justify-center mt-2">
                                                <span>Lihat Detail Informasi</span>
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                    <button onclick="moveSlide(-1)" aria-label="Banner Sebelumnya" class="absolute left-3 top-1/2 -translate-y-1/2 p-2 rounded-full bg-slate-950/50 hover:bg-slate-950/80 text-white transition opacity-0 group-hover:opacity-100 backdrop-blur-sm z-10">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <button onclick="moveSlide(1)" aria-label="Banner Selanjutnya" class="absolute right-3 top-1/2 -translate-y-1/2 p-2 rounded-full bg-slate-950/50 hover:bg-slate-950/80 text-white transition opacity-0 group-hover:opacity-100 backdrop-blur-sm z-10">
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

        <!-- KOLOM KANAN: STATISTIK SEKOLAH, BERITA & PENGUMUMAN -->
        <div class="<?= !empty($banners) ? 'lg:col-span-7' : 'lg:col-span-12' ?> order-1 lg:order-2 space-y-8">

            <!-- STATISTIK KUNCI SEKOLAH -->
            <section class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-3">
                    <div class="p-2.5 bg-blue-50 text-blue-700 rounded-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div>
                        <span class="block text-xl font-extrabold text-slate-800"><?= $total_jurusan ?? count($jurusan_list ?? []) ?></span>
                        <span class="text-[11px] text-slate-500 font-semibold">Kompetensi Keahlian</span>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-3">
                    <div class="p-2.5 bg-amber-50 text-amber-600 rounded-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <span class="block text-xl font-extrabold text-slate-800"><?= $total_gtk ?? 0 ?></span>
                        <span class="text-[11px] text-slate-500 font-semibold">Guru &amp; Tendik</span>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-3">
                    <div class="p-2.5 bg-emerald-50 text-emerald-600 rounded-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <span class="block text-xl font-extrabold text-slate-800"><?= $total_mitra ?? count($mitra_list ?? []) ?></span>
                        <span class="text-[11px] text-slate-500 font-semibold">Mitra Industri</span>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-3">
                    <div class="p-2.5 bg-indigo-50 text-indigo-600 rounded-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                        </svg>
                    </div>
                    <div>
                        <span class="block text-xl font-extrabold text-slate-800"><?= $total_prestasi ?? 0 ?></span>
                        <span class="text-[11px] text-slate-500 font-semibold">Prestasi Siswa</span>
                    </div>
                </div>
            </section>

            <!-- BERITA & ARTIKEL SEKOLAH TERKINI -->
            <section class="space-y-4">
                <div class="flex items-center justify-between border-b-2 border-blue-700 pb-2">
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                        <span class="w-3 h-3 bg-blue-700 rounded-full inline-block"></span>
                        Berita &amp; Kegiatan Terbaru
                    </h2>
                    <a href="<?= base_url('berita') ?>" class="text-xs font-bold text-blue-700 hover:underline">
                        Semua Berita &rarr;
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

                        <?php foreach ($beritaTerbaru as $item) : ?>
                            <?php
                            $urlDetail = base_url('berita/detail/' . ($item['slug'] ?? $item['id_berita'] ?? ''));
                            $imgBerita = !empty($item['gambar'])
                                ? base_url('uploads/berita/' . $item['gambar'])
                                : 'https://placehold.co/600x400/0f172a/f59e0b?text=SMK+YPPP+Wonomulyo';
                            ?>
                            <article class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden hover:shadow-md transition group flex flex-col justify-between">
                                <div>
                                    <div class="relative h-44 overflow-hidden bg-slate-100">
                                        <img src="<?= $imgBerita ?>"
                                            alt="<?= esc($item['judul']) ?>"
                                            onclick="openPreview('<?= $imgBerita ?>', '<?= esc($item['judul']) ?>')"
                                            class="w-full h-full object-cover cursor-pointer group-hover:scale-105 transition duration-300"
                                            onerror="this.onerror=null; this.src='https://placehold.co/600x400/0f172a/f59e0b?text=Berita+Sekolah';">
                                        <span class="absolute top-3 left-3 px-2.5 py-1 bg-blue-700 text-white text-[10px] font-bold rounded-lg uppercase tracking-wider shadow">
                                            <?= esc($item['kategori'] ?? 'Berita') ?>
                                        </span>
                                    </div>
                                    <div class="p-4 space-y-2">
                                        <div class="flex items-center justify-between text-[11px] text-slate-400 font-medium">
                                            <span><?= date('d M Y', strtotime($item['tanggal'])) ?></span>
                                            <span>Oleh <?= esc($item['penulis'] ?? 'Admin') ?></span>
                                        </div>
                                        <h3 class="font-bold text-slate-800 text-sm group-hover:text-blue-700 transition line-clamp-2">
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
                                    <a href="<?= $urlDetail ?>" class="inline-flex items-center text-xs font-bold text-blue-700 hover:underline gap-1">
                                        Baca Selengkapnya &rarr;
                                    </a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <div class="col-span-2 p-8 text-center text-xs text-slate-500 bg-white rounded-2xl border border-slate-200">
                            Belum ada berita sekolah yang dipublikasikan.
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            <!-- PENGUMUMAN & EDARAN RESMI TERKINI -->
            <section class="space-y-4 pt-2">
                <div class="flex items-center justify-between border-b-2 border-amber-500 pb-2">
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                        <span class="w-3 h-3 bg-amber-500 rounded-full inline-block"></span>
                        Pengumuman &amp; Edaran Sekolah
                    </h2>
                    <a href="<?= base_url('pengumuman') ?>" class="text-xs font-bold text-amber-600 hover:underline">
                        Semua Pengumuman &rarr;
                    </a>
                </div>

                <div class="space-y-3">
                    <?php if (!empty($pengumuman)) : ?>
                        <?php
                        $pengumumanTerbaru = array_slice($pengumuman, 0, 4);
                        foreach ($pengumumanTerbaru as $info) :
                            $urlPengumuman = base_url('pengumuman/detail/' . ($info['slug'] ?? $info['id_pengumuman'] ?? ''));
                        ?>
                            <a href="<?= $urlPengumuman ?>" class="block bg-white p-4 rounded-2xl border border-slate-200/80 hover:border-amber-400 hover:shadow-sm transition group">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="space-y-1">
                                        <span class="text-[11px] font-semibold text-amber-600">
                                            <?= date('d M Y', strtotime($info['tanggal'])) ?>
                                        </span>
                                        <h3 class="text-sm font-bold text-slate-800 group-hover:text-blue-700 transition">
                                            <?= esc($info['judul']) ?>
                                        </h3>
                                        <p class="text-xs text-slate-500 line-clamp-1">
                                            <?= esc(strip_tags($info['isi'] ?? '')) ?>
                                        </p>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 group-hover:bg-amber-500 group-hover:text-slate-950 text-slate-600 text-[11px] font-bold shrink-0 transition">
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

    <!-- ================= 4. KOMPETENSI KEAHLIAN (JURUSAN) ================= -->
    <?php if (!empty($jurusan_list)) : ?>
        <section class="bg-white p-6 md:p-8 rounded-3xl border border-slate-200/80 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-6 gap-2">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-800">Program Kompetensi Keahlian (Jurusan)</h2>
                    <p class="text-xs text-slate-500">Program keahlian terakreditasi yang relevan dengan kebutuhan dunia usaha dan industri</p>
                </div>
                <a href="<?= base_url('jurusan') ?>" class="text-xs font-bold text-blue-700 hover:underline">
                    Lihat Detail Kurikulum &amp; Prospek Kerja &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <?php foreach ($jurusan_list as $jur) : ?>
                    <a href="<?= base_url('jurusan/' . esc($jur['slug'] ?? $jur['id_jurusan'])) ?>" class="p-5 rounded-2xl border border-slate-200/80 bg-slate-50/60 hover:bg-blue-50/60 hover:border-blue-300 transition group flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-blue-900 text-amber-400 flex items-center justify-center font-black text-sm shrink-0 group-hover:bg-amber-500 group-hover:text-slate-950 transition">
                            <?= esc($jur['kode_jurusan'] ?? strtoupper(substr($jur['nama_jurusan'], 0, 3))) ?>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-800 group-hover:text-blue-700 transition">
                                <?= esc($jur['nama_jurusan']) ?>
                            </h3>
                            <p class="text-xs text-slate-500 mt-1 line-clamp-2">
                                <?= esc(strip_tags($jur['deskripsi'] ?? 'Kompetensi keahlian unggulan SMK YPPP Wonomulyo.')) ?>
                            </p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- ================= 5. MITRA INDUSTRI & BKK ================= -->
    <?php if (!empty($mitra_list)) : ?>
        <section class="bg-white p-6 md:p-8 rounded-3xl border border-slate-200/80 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-6 gap-2">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-800">Mitra Dunia Usaha &amp; Dunia Industri (DUDI)</h2>
                    <p class="text-xs text-slate-500">Jaringan kemitraan Praktik Kerja Lapangan (PKL) dan rekrutmen lulusan melalui BKK</p>
                </div>
                <a href="<?= base_url('mitra') ?>" class="text-xs font-bold text-blue-700 hover:underline">
                    Seluruh Mitra Industri &rarr;
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4 text-center">
                <?php foreach (array_slice($mitra_list, 0, 12) as $mitra) : ?>
                    <div class="p-4 rounded-2xl border border-slate-100 bg-slate-50/50 hover:bg-white hover:border-blue-200 hover:shadow-sm transition flex flex-col items-center justify-center">
                        <?php if (!empty($mitra['logo'])) : ?>
                            <img src="<?= base_url('uploads/mitra/' . $mitra['logo']) ?>" alt="<?= esc($mitra['nama_perusahaan']) ?>" class="h-12 object-contain mb-2">
                        <?php else : ?>
                            <div class="w-10 h-10 mb-2 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-xs">
                                <?= strtoupper(substr($mitra['nama_perusahaan'], 0, 2)) ?>
                            </div>
                        <?php endif; ?>
                        <span class="block text-[11px] font-bold text-slate-700 line-clamp-1">
                            <?= esc($mitra['nama_perusahaan']) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

</div>

<!-- ================= MODAL PREVIEW GAMBAR (SLIDER, BANNER & BERITA) ================= -->
<div id="imagePreviewModal" onclick="if(event.target === this) closePreview()" class="fixed inset-0 z-50 hidden bg-slate-950/90 backdrop-blur-md flex items-center justify-center p-4 transition-opacity duration-300">
    <button onclick="closePreview()" aria-label="Tutup Preview" class="absolute top-5 right-5 p-2.5 rounded-full bg-white/10 hover:bg-amber-500 hover:text-slate-950 text-white transition">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
    <div class="max-w-5xl w-full flex flex-col items-center">
        <img id="previewModalImg" src="" alt="Preview" class="max-h-[80vh] w-auto rounded-2xl shadow-2xl border border-white/10 object-contain">
        <p id="previewModalCaption" class="text-white text-sm font-semibold mt-4 text-center max-w-2xl"></p>
    </div>
</div>

<!-- ================= SCRIPT HERO SLIDER, BANNER SLIDER & MODAL PREVIEW ================= -->
<script>
    // 1. HERO SLIDER
    let currentHero = 0;
    const heroSlider = document.getElementById('heroSlider');
    const heroDots = document.querySelectorAll('.hero-dot-indicator');
    const totalHero = heroDots.length;

    function updateHeroSlider() {
        if (!heroSlider || totalHero === 0) return;
        heroSlider.style.transform = `translateX(-${currentHero * 100}%)`;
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
        setInterval(() => moveHeroSlide(1), 6000);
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

    // 3. MODAL PREVIEW GAMBAR
    function openPreview(src, caption = '') {
        const modal = document.getElementById('imagePreviewModal');
        const img = document.getElementById('previewModalImg');
        const cap = document.getElementById('previewModalCaption');
        img.src = src;
        cap.textContent = caption;
        modal.classList.remove('hidden');
    }

    function closePreview() {
        document.getElementById('imagePreviewModal').classList.add('hidden');
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closePreview();
    });
</script>

<?= $this->endSection() ?>