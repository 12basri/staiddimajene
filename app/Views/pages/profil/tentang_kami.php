<?= $this->extend('pages/layout/main') ?>

<?= $this->section('content') ?>

<?php
try {
    $db = \Config\Database::connect();

    // 1. Deteksi otomatis tabel identitas/profil kampus di database
    if (empty($identitas)) {
        $identitas = $profilKampus ?? $profilSekolah ?? $profil ?? [];
        if (empty($identitas)) {
            foreach (['profil_kampus', 'identitas_kampus', 'identitas', 'profil', 'pengaturan'] as $tbl) {
                if ($db->tableExists($tbl)) {
                    $identitas = $db->table($tbl)->get()->getRowArray() ?? [];
                    if (!empty($identitas)) {
                        break;
                    }
                }
            }
        }
    }

    // 2. Deteksi otomatis tabel slider/banner untuk Hero Carousel
    if (empty($banners)) {
        $tabelSlider = null;
        foreach (['slider', 'sliders', 'banner', 'banners', 'hero_slider'] as $tbl) {
            if ($db->tableExists($tbl)) {
                $tabelSlider = $tbl;
                break;
            }
        }

        if ($tabelSlider !== null) {
            $qBanner = $db->table($tabelSlider);
            if ($db->fieldExists('status', $tabelSlider)) {
                $qBanner->where('status', 'Aktif');
            } elseif ($db->fieldExists('is_active', $tabelSlider)) {
                $qBanner->where('is_active', 1);
            }

            if ($db->fieldExists('urutan', $tabelSlider)) {
                $qBanner->orderBy('urutan', 'ASC');
            } else {
                $qBanner->orderBy($db->fieldExists('id_slider', $tabelSlider) ? 'id_slider' : 'id', 'DESC');
            }
            $banners = $qBanner->get()->getResultArray();
        }
    }
} catch (\Throwable $e) {
    $identitas = $identitas ?? [];
    $banners   = $banners ?? [];
}

// Mapping kolom fleksibel sesuai variasi struktur database
$namaKampus = $identitas['nama_kampus'] ?? $identitas['nama_instansi'] ?? $identitas['nama_sekolah'] ?? $identitas['nama'] ?? 'STAI DDI Majene';
$kodePt     = $identitas['kode_pt'] ?? $identitas['kode_perguruan_tinggi'] ?? $identitas['npsn'] ?? '213173';
$akreditasi = $identitas['akreditasi'] ?? $identitas['status_akreditasi'] ?? 'Terakreditasi BAN-PT';
$naungan    = $identitas['naungan'] ?? $identitas['status_kampus'] ?? $identitas['yayasan'] ?? 'Kopertais Wil. VIII / Kemenag RI';
$namaKetua  = $identitas['nama_ketua'] ?? $identitas['ketua'] ?? $identitas['pimpinan'] ?? $identitas['kepala_sekolah'] ?? 'Ketua STAI DDI Majene';
$motto      = $identitas['motto'] ?? $identitas['tagline'] ?? 'Berilmu Amaliah, Beramal Ilmiah, dan Berakhlakul Karimah.';

// Helper resolusi path file gambar dari berbagai kemungkinan direktori upload
$resolveAssetImg = static function (?string $file, array $folders = ['uploads/profil/', 'uploads/identitas/', 'uploads/slider/', 'uploads/banner/']): string {
    $raw = trim((string) $file);
    if ($raw === '') {
        return '';
    }
    if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
        return $raw;
    }
    $clean = ltrim($raw, '/');
    if (is_file(FCPATH . $clean)) {
        return base_url($clean);
    }
    foreach ($folders as $dir) {
        if (is_file(FCPATH . $dir . $clean)) {
            return base_url($dir . $clean);
        }
    }
    return base_url($folders[0] . $clean);
};

// Deteksi otomatis foto Ketua STAI
$fileKetua = $identitas['foto_ketua'] ?? $identitas['foto_pimpinan'] ?? $identitas['foto_kepsek'] ?? $identitas['foto'] ?? '';
$fotoKetua = $resolveAssetImg($fileKetua, ['uploads/profil/', 'uploads/identitas/', 'uploads/pimpinan/', 'uploads/dosen/']);
if ($fotoKetua === '') {
    $fotoKetua = 'https://ui-avatars.com/api/?name=' . urlencode($namaKetua) . '&background=022c22&color=f59e0b&size=256&bold=true';
}

// Deteksi foto gedung/kampus default jika slider kosong
$fileGedung = $identitas['foto_kampus'] ?? $identitas['gedung_kampus'] ?? $identitas['gambar_hero'] ?? $identitas['gedung_sekolah'] ?? $identitas['banner'] ?? '';
$heroImg    = $resolveAssetImg($fileGedung, ['uploads/profil/', 'uploads/identitas/', 'uploads/banner/']);
if ($heroImg === '') {
    $heroImg = 'https://placehold.co/1200x500/022c22/f59e0b?text=' . urlencode($namaKampus);
}

// Konten deskripsi / sambutan / sejarah
$deskripsi = $identitas['profil_singkat']
    ?? $identitas['tentang_kami']
    ?? $identitas['sambutan_ketua']
    ?? $identitas['sambutan']
    ?? $identitas['sejarah']
    ?? $identitas['sambutan_kepsek']
    ?? $identitas['deskripsi']
    ?? '';
?>

<!-- Include Swiper.js CSS & JS untuk Hero Carousel -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-14 space-y-10">

    <!-- ================= 1. HERO SLIDER PROFIL KAMPUS ================= -->
    <div class="relative overflow-hidden rounded-3xl shadow-xl bg-emerald-950 border border-emerald-800/60">
        <div class="swiper heroSwiper w-full h-[300px] sm:h-[400px] lg:h-[460px]">
            <div class="swiper-wrapper">

                <?php if (!empty($banners) && is_array($banners)) : ?>
                    <?php foreach ($banners as $banner) : ?>
                        <?php
                        $fileBanner = $banner['gambar'] ?? $banner['foto'] ?? $banner['image'] ?? '';
                        $imgSrc     = $resolveAssetImg($fileBanner, ['uploads/slider/', 'uploads/banner/', 'uploads/profil/']);
                        if ($imgSrc === '') {
                            $imgSrc = 'https://placehold.co/1200x500/022c22/f59e0b?text=' . urlencode($namaKampus);
                        }
                        $judulBanner = $banner['judul'] ?? $banner['title'] ?? $namaKampus;
                        $subBanner   = $banner['subjudul'] ?? $banner['deskripsi'] ?? $banner['keterangan'] ?? '';
                        ?>
                        <div class="swiper-slide relative overflow-hidden group">
                            <img src="<?= esc($imgSrc) ?>"
                                alt="<?= esc($judulBanner) ?>"
                                onclick="openPreview('<?= esc($imgSrc) ?>', '<?= esc($judulBanner) ?>')"
                                class="w-full h-full object-cover cursor-pointer group-hover:scale-105 transition duration-700 opacity-85"
                                onerror="this.onerror=null; this.src='https://placehold.co/1200x500/022c22/f59e0b?text=STAI+DDI+Majene';">

                            <!-- Gradient Overlay Emerald-950 -->
                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950 via-emerald-950/50 to-transparent flex items-end p-6 md:p-12">
                                <div class="space-y-3 max-w-3xl">
                                    <span class="px-3.5 py-1 bg-amber-500 text-emerald-950 text-xs font-extrabold uppercase tracking-wider rounded-lg inline-block shadow-sm">
                                        Profil Perguruan Tinggi
                                    </span>
                                    <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight drop-shadow-md">
                                        <?= esc($judulBanner) ?>
                                    </h1>
                                    <?php if (!empty($subBanner)) : ?>
                                        <p class="text-emerald-100/90 text-sm sm:text-base line-clamp-2 font-normal">
                                            <?= esc(strip_tags($subBanner)) ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <!-- Default Slide jika data slider/banner kosong -->
                    <div class="swiper-slide relative overflow-hidden group">
                        <img src="<?= esc($heroImg) ?>"
                            alt="Profil <?= esc($namaKampus) ?>"
                            onclick="openPreview('<?= esc($heroImg) ?>', 'Profil <?= esc($namaKampus) ?>')"
                            class="w-full h-full object-cover cursor-pointer group-hover:scale-105 transition duration-700 opacity-85"
                            onerror="this.onerror=null; this.src='https://placehold.co/1200x500/022c22/f59e0b?text=STAI+DDI+MAJENE';">

                        <div class="absolute inset-0 bg-gradient-to-t from-emerald-950 via-emerald-950/55 to-transparent flex items-end p-6 md:p-12">
                            <div class="space-y-3 max-w-3xl">
                                <span class="px-3.5 py-1 bg-amber-500 text-emerald-950 text-xs font-extrabold uppercase tracking-wider rounded-lg inline-block shadow-sm">
                                    Profil Perguruan Tinggi Keagamaan Islam
                                </span>
                                <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight drop-shadow-md">
                                    <?= esc($namaKampus) ?>
                                </h1>
                                <p class="text-emerald-100/90 text-sm sm:text-base line-clamp-2">
                                    <?= esc(strip_tags($motto)) ?>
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

    <!-- ================= 2. KONTEN UTAMA: PROFIL & GAMBARAN UMUM KAMPUS ================= -->
    <div class="bg-white p-6 sm:p-10 lg:p-12 rounded-3xl border border-slate-200/80 shadow-sm space-y-8">

        <!-- Header Judul Section -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-6">
            <div class="flex items-center gap-4">
                <div class="p-3.5 bg-emerald-50 text-emerald-700 rounded-2xl shadow-sm shrink-0">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-800">Gambaran Umum Kampus</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Identitas institusi, sejarah singkat, dan komitmen Tridharma Perguruan Tinggi <?= esc($namaKampus) ?></p>
                </div>
            </div>

            <a href="<?= base_url('profil/visi-misi') ?>" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-sm transition shrink-0">
                <span>Lihat Visi, Misi &amp; Tujuan</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </a>
        </div>

        <!-- Grid Sambutan Ketua & Deskripsi Profil -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Kartu Ketua STAI -->
            <div class="lg:col-span-4 bg-slate-50 rounded-2xl p-6 border border-slate-200/80 text-center space-y-4">
                <div class="w-32 h-32 mx-auto rounded-2xl overflow-hidden border-4 border-white shadow-md bg-emerald-950">
                    <img src="<?= esc($fotoKetua) ?>"
                        alt="<?= esc($namaKetua) ?>"
                        class="w-full h-full object-cover object-top"
                        onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=<?= urlencode($namaKetua) ?>&background=022c22&color=f59e0b&size=256';">
                </div>
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-md bg-amber-100 text-amber-800 text-[10px] font-bold uppercase tracking-wider mb-1">
                        Ketua STAI
                    </span>
                    <h3 class="text-base font-extrabold text-slate-800"><?= esc($namaKetua) ?></h3>
                    <p class="text-xs text-slate-500 mt-0.5"><?= esc($namaKampus) ?></p>
                </div>
                <div class="pt-3 border-t border-slate-200/80 text-left space-y-2 text-xs text-slate-600">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Kode PT</span>
                        <span class="font-bold text-slate-800"><?= esc($kodePt) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Naungan</span>
                        <span class="font-bold text-slate-800 text-right"><?= esc($naungan) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Akreditasi</span>
                        <span class="font-bold text-emerald-700"><?= esc($akreditasi) ?></span>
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
                        Selamat datang di portal resmi <strong><?= esc($namaKampus) ?></strong>. Sebagai perguruan tinggi keagamaan Islam di bawah naungan Darud Da'wah Wal-Irsyad (DDI) di Kabupaten Majene, Sulawesi Barat, kami berkomitmen menyelenggarakan pendidikan tinggi yang unggul dalam memadukan khazanah keislaman, keilmuan modern, dan nilai-nilai kearifan lokal Mandar.
                    </p>
                    <p>
                        Melalui penyelenggaraan Tridharma Perguruan Tinggi yang bermutu—meliputi pendidikan dan pengajaran, penelitian ilmiah, serta pengabdian kepada masyarakat—kami membina mahasiswa agar menjadi sarjana muslim yang berilmu amaliah, beramal ilmiah, berakhlakul karimah, serta siap berkontribusi bagi kemajuan umat dan bangsa.
                    </p>
                <?php endif; ?>

                <?php if (!empty($identitas['sejarah']) && $deskripsi !== $identitas['sejarah']) : ?>
                    <div class="pt-4 border-t border-slate-100 space-y-2">
                        <h3 class="text-lg font-extrabold text-slate-800">Sejarah Singkat</h3>
                        <?php if (strip_tags($identitas['sejarah']) === $identitas['sejarah']) : ?>
                            <p><?= nl2br(esc(trim($identitas['sejarah']))) ?></p>
                        <?php else : ?>
                            <?= $identitas['sejarah'] ?>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- HIGHLIGHT PILAR PENDIDIKAN KAMPUS (TRIDHARMA & KARAKTER DDI) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-6 border-t border-slate-100">
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/70 flex items-center gap-4 hover:shadow-md transition">
                <div class="p-3 bg-emerald-100 text-emerald-700 rounded-2xl shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                    </svg>
                </div>
                <div>
                    <h4 class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Pilar Pertama</h4>
                    <p class="text-sm sm:text-base font-extrabold text-slate-800">Pendidikan Islami &amp; Unggul</p>
                </div>
            </div>

            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/70 flex items-center gap-4 hover:shadow-md transition">
                <div class="p-3 bg-amber-100 text-amber-600 rounded-2xl shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                    </svg>
                </div>
                <div>
                    <h4 class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Pilar Kedua</h4>
                    <p class="text-sm sm:text-base font-extrabold text-slate-800">Riset &amp; Pengabdian Masyarakat</p>
                </div>
            </div>

            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/70 flex items-center gap-4 hover:shadow-md transition">
                <div class="p-3 bg-teal-100 text-teal-700 rounded-2xl shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <div>
                    <h4 class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Pilar Ketiga</h4>
                    <p class="text-sm sm:text-base font-extrabold text-slate-800">Berakhlakul Karimah</p>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- ================= 3. MODAL PREVIEW GAMBAR (LIGHTBOX) ================= -->
<div id="imagePreviewModal" onclick="if(event.target === this) closePreview()" class="fixed inset-0 z-50 hidden bg-emerald-950/90 backdrop-blur-md flex items-center justify-center p-4 transition-opacity duration-300">
    <button onclick="closePreview()" class="absolute top-5 right-5 p-2.5 bg-white/10 hover:bg-amber-500 hover:text-emerald-950 text-white rounded-full transition z-10" title="Tutup (ESC)">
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