<?= $this->extend('pages/layout/main') ?>

<?= $this->section('content') ?>

<?php
try {
    $db = \Config\Database::connect();
    // Ambil data otomatis dari tabel identitas_sekolah jika variabel $identitas / $profil belum dikirim controller
    if (empty($identitas)) {
        $identitas = $db->table('identitas_sekolah')->get()->getRowArray() ?? [];
    }
    if (empty($banners)) {
        $banners = $db->table('slider')->where('status', 'Aktif')->orderBy('urutan', 'ASC')->get()->getResultArray();
    }
} catch (\Throwable $e) {
    $identitas = $identitas ?? [];
    $banners   = $banners ?? [];
}

$namaSekolah   = $identitas['nama_sekolah'] ?? $profil['nama_organisasi'] ?? 'SMK YPPP Wonomulyo';
$npsn          = $identitas['npsn'] ?? '40600656';
$akreditasi    = $identitas['akreditasi'] ?? 'B / Unggul';
$kepalaSekolah = $identitas['kepala_sekolah'] ?? 'Kepala SMK YPPP Wonomulyo';

// Deteksi otomatis path foto Kepala Sekolah
$fileKepsek = trim((string)($identitas['foto_kepsek'] ?? ''));
if ($fileKepsek !== '') {
    if (str_starts_with($fileKepsek, 'http://') || str_starts_with($fileKepsek, 'https://')) {
        $fotoKepsek = $fileKepsek;
    } elseif (is_file(FCPATH . ltrim($fileKepsek, '/'))) {
        $fotoKepsek = base_url(ltrim($fileKepsek, '/'));
    } elseif (is_file(FCPATH . 'uploads/identitas/' . $fileKepsek)) {
        $fotoKepsek = base_url('uploads/identitas/' . $fileKepsek);
    } elseif (is_file(FCPATH . 'uploads/profil/' . $fileKepsek)) {
        $fotoKepsek = base_url('uploads/profil/' . $fileKepsek);
    } else {
        $fotoKepsek = base_url('uploads/identitas/' . $fileKepsek);
    }
} else {
    $fotoKepsek = 'https://ui-avatars.com/api/?name=' . urlencode($kepalaSekolah) . '&background=0f172a&color=f59e0b&size=256&bold=true';
}

$deskripsi = $identitas['profil_singkat'] ?? $identitas['sambutan_kepsek'] ?? $profil['deskripsi'] ?? '';
?>

<!-- Include Swiper.js CSS & JS untuk Hero Carousel -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-14 space-y-10">

    <!-- ================= 1. HERO SLIDER PROFIL SEKOLAH ================= -->
    <div class="relative overflow-hidden rounded-3xl shadow-xl bg-slate-950 border border-blue-900/40">
        <div class="swiper heroSwiper w-full h-[300px] sm:h-[400px] lg:h-[460px]">
            <div class="swiper-wrapper">

                <?php if (!empty($banners) && is_array($banners)) : ?>
                    <?php foreach ($banners as $banner) : ?>
                        <?php
                        $folderImg = is_file(FCPATH . 'uploads/slider/' . ($banner['gambar'] ?? ''))
                            ? 'uploads/slider/'
                            : 'uploads/banner/';
                        $imgSrc    = base_url($folderImg . $banner['gambar']);
                        ?>
                        <div class="swiper-slide relative overflow-hidden group">
                            <img src="<?= esc($imgSrc) ?>"
                                alt="<?= esc($banner['judul'] ?? $namaSekolah) ?>"
                                onclick="openPreview('<?= esc($imgSrc) ?>', '<?= esc($banner['judul'] ?? $namaSekolah) ?>')"
                                class="w-full h-full object-cover cursor-pointer group-hover:scale-105 transition duration-700 opacity-85"
                                onerror="this.onerror=null; this.src='https://placehold.co/1200x500/0f172a/f59e0b?text=SMK+YPPP+Wonomulyo';">

                            <!-- Gradient Overlay Slate-Navy -->
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/50 to-transparent flex items-end p-6 md:p-12">
                                <div class="space-y-3 max-w-3xl">
                                    <span class="px-3.5 py-1 bg-amber-500 text-slate-950 text-xs font-extrabold uppercase tracking-wider rounded-lg inline-block shadow-sm">
                                        Profil Sekolah
                                    </span>
                                    <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight drop-shadow-md">
                                        <?= esc($banner['judul'] ?? $namaSekolah) ?>
                                    </h1>
                                    <?php if (!empty($banner['subjudul'] ?? $banner['deskripsi'] ?? '')) : ?>
                                        <p class="text-slate-200 text-sm sm:text-base line-clamp-2 font-normal">
                                            <?= esc($banner['subjudul'] ?? $banner['deskripsi']) ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <!-- Default Slide jika data slider/banner kosong -->
                    <div class="swiper-slide relative overflow-hidden group">
                        <?php
                        $fileGedung = trim((string)($identitas['gedung_sekolah'] ?? $profil['gambar_hero'] ?? ''));
                        if ($fileGedung !== '') {
                            $folderGedung = is_file(FCPATH . 'uploads/identitas/' . $fileGedung) ? 'uploads/identitas/' : 'uploads/profil/';
                            $heroImg = base_url($folderGedung . $fileGedung);
                        } else {
                            $heroImg = 'https://placehold.co/1200x500/0f172a/f59e0b?text=SMK+YPPP+WONOMULYO';
                        }
                        ?>
                        <img src="<?= esc($heroImg) ?>"
                            alt="Profil <?= esc($namaSekolah) ?>"
                            onclick="openPreview('<?= esc($heroImg) ?>', 'Profil <?= esc($namaSekolah) ?>')"
                            class="w-full h-full object-cover cursor-pointer group-hover:scale-105 transition duration-700 opacity-85"
                            onerror="this.onerror=null; this.src='https://placehold.co/1200x500/0f172a/f59e0b?text=SMK+YPPP+WONOMULYO';">

                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/55 to-transparent flex items-end p-6 md:p-12">
                            <div class="space-y-3 max-w-3xl">
                                <span class="px-3.5 py-1 bg-amber-500 text-slate-950 text-xs font-extrabold uppercase tracking-wider rounded-lg inline-block shadow-sm">
                                    Profil Satuan Pendidikan
                                </span>
                                <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight drop-shadow-md">
                                    <?= esc($namaSekolah) ?>
                                </h1>
                                <p class="text-slate-200 text-sm sm:text-base line-clamp-2">
                                    <?= esc($identitas['motto'] ?? 'Mencetak Lulusan Kompeten, Berkarakter, Siap Kerja & Berwirausaha.') ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

            </div>

            <!-- Navigasi & Pagination Slider -->
            <div class="swiper-pagination !bottom-5"></div>
            <div class="swiper-button-next !text-amber-400 hover:!text-white after:!text-xl hidden sm:flex"></div>
            <div class="swiper-button-prev !text-amber-400 hover:!text-white after:!text-xl hidden sm:flex"></div>
        </div>
    </div>

    <!-- ================= 2. KONTEN UTAMA: PROFIL & GAMBARAN UMUM SEKOLAH ================= -->
    <div class="bg-white p-6 sm:p-10 lg:p-12 rounded-3xl border border-slate-200/80 shadow-sm space-y-8">

        <!-- Header Judul Section -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-6">
            <div class="flex items-center gap-4">
                <div class="p-3.5 bg-blue-50 text-blue-700 rounded-2xl shadow-sm shrink-0">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-800">Gambaran Umum Sekolah</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Identitas institusi, sejarah singkat, dan komitmen pendidikan vokasi <?= esc($namaSekolah) ?></p>
                </div>
            </div>

            <a href="<?= base_url('profil/visi-misi') ?>" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold rounded-xl shadow-sm transition shrink-0">
                <span>Lihat Visi, Misi &amp; Tujuan</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </a>
        </div>

        <!-- Grid Sambutan Kepala Sekolah & Deskripsi Profil -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Kartu Kepala Sekolah -->
            <div class="lg:col-span-4 bg-slate-50 rounded-2xl p-6 border border-slate-200/80 text-center space-y-4">
                <div class="w-32 h-32 mx-auto rounded-2xl overflow-hidden border-4 border-white shadow-md bg-slate-900">
                    <img src="<?= esc($fotoKepsek) ?>"
                        alt="<?= esc($kepalaSekolah) ?>"
                        class="w-full h-full object-cover object-top"
                        onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=<?= urlencode($kepalaSekolah) ?>&background=0f172a&color=f59e0b&size=256';">
                </div>
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-md bg-amber-100 text-amber-800 text-[10px] font-bold uppercase tracking-wider mb-1">
                        Kepala Sekolah
                    </span>
                    <h3 class="text-base font-extrabold text-slate-800"><?= esc($kepalaSekolah) ?></h3>
                    <p class="text-xs text-slate-500 mt-0.5"><?= esc($namaSekolah) ?></p>
                </div>
                <div class="pt-3 border-t border-slate-200/80 text-left space-y-2 text-xs text-slate-600">
                    <div class="flex justify-between">
                        <span class="text-slate-400">NPSN</span>
                        <span class="font-bold text-slate-800"><?= esc($npsn) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Status</span>
                        <span class="font-bold text-slate-800"><?= esc($identitas['status_sekolah'] ?? 'Swasta / Terakreditasi') ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Akreditasi</span>
                        <span class="font-bold text-blue-700"><?= esc($akreditasi) ?></span>
                    </div>
                </div>
            </div>

            <!-- Isi Teks Deskripsi / Sambutan (Rata Kiri-Kanan / Justify & Rapi Antarparagraf) -->
            <div class="lg:col-span-8 prose prose-slate max-w-none text-slate-600 text-sm sm:text-base leading-relaxed space-y-4 text-justify">
                <?php if (!empty($deskripsi)) : ?>
                    <?php if (strip_tags($deskripsi) === $deskripsi) : ?>
                        <?php
                        $paragraf = preg_split('/\r\n|\r|\n/', trim($deskripsi));
                        foreach ($paragraf as $p) :
                            if (trim($p) !== '') :
                        ?>
                                <p><?= esc(trim($p)) ?></p>
                        <?php
                            endif;
                        endforeach;
                        ?>
                    <?php else : ?>
                        <?= $deskripsi ?>
                    <?php endif; ?>
                <?php else : ?>
                    <p>
                        Selamat datang di portal resmi <strong><?= esc($namaSekolah) ?></strong>. Sebagai lembaga pendidikan menengah kejuruan di Kabupaten Polewali Mandar, Sulawesi Barat, kami berkomitmen menyelenggarakan pendidikan vokasi yang adaptif terhadap perkembangan teknologi dan kebutuhan dunia kerja.
                    </p>
                    <p>
                        Melalui kurikulum berbasis kompetensi industri, pembelajaran praktik di laboratorium berstandar dunia usaha, serta penguatan karakter disiplin dan berakhlak mulia, kami mempersiapkan peserta didik untuk siap bekerja, melanjutkan studi ke perguruan tinggi, maupun berwirausaha secara mandiri.
                    </p>
                <?php endif; ?>
            </div>
        </div>

        <!-- HIGHLIGHT PILAR PENDIDIKAN SEKOLAH -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-6 border-t border-slate-100">
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/70 flex items-center gap-4 hover:shadow-md transition">
                <div class="p-3 bg-blue-100 text-blue-700 rounded-2xl shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <div>
                    <h4 class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Pilar Pertama</h4>
                    <p class="text-sm sm:text-base font-extrabold text-slate-800">Kompeten &amp; Tersertifikasi</p>
                </div>
            </div>

            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/70 flex items-center gap-4 hover:shadow-md transition">
                <div class="p-3 bg-amber-100 text-amber-600 rounded-2xl shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <h4 class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Pilar Kedua</h4>
                    <p class="text-sm sm:text-base font-extrabold text-slate-800">Link &amp; Match Industri</p>
                </div>
            </div>

            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/70 flex items-center gap-4 hover:shadow-md transition">
                <div class="p-3 bg-emerald-100 text-emerald-700 rounded-2xl shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <div>
                    <h4 class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Pilar Ketiga</h4>
                    <p class="text-sm sm:text-base font-extrabold text-slate-800">Berkarakter &amp; Berakhlak</p>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- ================= 3. MODAL PREVIEW GAMBAR (LIGHTBOX) ================= -->
<div id="imagePreviewModal" onclick="if(event.target === this) closePreview()" class="fixed inset-0 z-50 hidden bg-slate-950/90 backdrop-blur-md flex items-center justify-center p-4 transition-opacity duration-300">
    <button onclick="closePreview()" class="absolute top-5 right-5 p-2.5 bg-white/10 hover:bg-amber-500 hover:text-slate-950 text-white rounded-full transition z-10" title="Tutup (ESC)">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
    <div class="max-w-4xl max-h-[90vh] flex flex-col items-center">
        <img id="previewImage" src="" alt="Preview Gambar" class="max-w-full max-h-[80vh] rounded-2xl object-contain shadow-2xl border border-white/10">
        <p id="previewTitle" class="mt-4 text-white font-semibold text-sm sm:text-base text-center"></p>
    </div>
</div>

<!-- ================= 4. SCRIPT INITIALIZATION ================= -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        new Swiper(".heroSwiper", {
            loop: true,
            autoplay: {
                delay: 4500,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            effect: "fade",
            fadeEffect: {
                crossFade: true
            }
        });
    });

    function openPreview(src, title) {
        document.getElementById('previewImage').src = src;
        document.getElementById('previewTitle').innerText = title;
        document.getElementById('imagePreviewModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closePreview() {
        document.getElementById('imagePreviewModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closePreview();
    });
</script>

<?= $this->endSection() ?>