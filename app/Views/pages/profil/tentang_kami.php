<?= $this->extend('pages/layout/main') ?>

<?= $this->section('content') ?>

<!-- Include Swiper.js CSS & JS untuk Banner Carousel/Slider -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<div class="max-w-7xl mx-auto space-y-10 mb-12">

    <!-- ================= 1. HERO SLIDER BANNER (SEPERTI BERANDA) ================= -->
    <div class="relative overflow-hidden rounded-3xl shadow-xl bg-slate-900 border border-slate-200/80">
        <div class="swiper heroSwiper w-full h-[320px] sm:h-[420px] lg:h-[480px]">
            <div class="swiper-wrapper">

                <?php if (!empty($banners) && is_array($banners)): ?>
                    <?php foreach ($banners as $banner): ?>
                        <div class="swiper-slide relative overflow-hidden group">
                            <?php $imgSrc = base_url('uploads/banner/' . $banner['gambar']); ?>
                            <img src="<?= $imgSrc ?>"
                                alt="<?= esc($banner['judul'] ?? 'Banner') ?>"
                                onclick="openPreview('<?= $imgSrc ?>', '<?= esc($banner['judul'] ?? 'Banner') ?>')"
                                class="w-full h-full object-cover cursor-pointer group-hover:scale-105 transition duration-700 opacity-90"
                                onerror="this.onerror=null; this.src='https://placehold.co/1200x500?text=Banner+Profil';">

                            <!-- Gradient Overlay & Caption -->
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent flex items-end p-6 md:p-12">
                                <div class="space-y-3 max-w-3xl">
                                    <span class="px-3.5 py-1 bg-blue-600/90 backdrop-blur-md text-white text-xs font-semibold uppercase tracking-wider rounded-lg inline-block border border-blue-400/30 shadow-sm">
                                        <?= esc($banner['kategori'] ?? 'Profil Utama') ?>
                                    </span>
                                    <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight drop-shadow-md">
                                        <?= esc($banner['judul'] ?? $profil['nama_organisasi'] ?? 'Gambaran Umum Organisasi') ?>
                                    </h1>
                                    <?php if (!empty($banner['deskripsi'])): ?>
                                        <p class="text-slate-200 text-sm sm:text-base line-clamp-2 font-light">
                                            <?= esc($banner['deskripsi']) ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Default Slide jika data $banners dari controller kosong -->
                    <div class="swiper-slide relative overflow-hidden group">
                        <?php
                        $heroImg = !empty($profil['gambar_hero'])
                            ? base_url('uploads/profil/' . $profil['gambar_hero'])
                            : 'https://placehold.co/1200x500?text=Gambaran+Umum';
                        ?>
                        <img src="<?= $heroImg ?>"
                            alt="Gambaran Umum"
                            onclick="openPreview('<?= $heroImg ?>', 'Gambaran Umum Profil')"
                            class="w-full h-full object-cover cursor-pointer group-hover:scale-105 transition duration-700 opacity-90"
                            onerror="this.onerror=null; this.src='https://placehold.co/1200x500?text=Gambaran+Umum';">

                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/50 to-transparent flex items-end p-6 md:p-12">
                            <div class="space-y-3 max-w-3xl">
                                <span class="px-3.5 py-1 bg-blue-600/90 backdrop-blur-md text-white text-xs font-semibold uppercase tracking-wider rounded-lg inline-block border border-blue-400/30 shadow-sm">
                                    Profil Layanan
                                </span>
                                <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight drop-shadow-md">
                                    <?= esc($profil['nama_organisasi'] ?? 'Gambaran Umum Organisasi') ?>
                                </h1>
                                <p class="text-slate-200 text-sm sm:text-base line-clamp-2 font-light">
                                    <?= esc($profil['subjudul'] ?? 'Mengenal lebih dekat latar belakang, peran, dan dedikasi kami dalam memberikan pelayanan terbaik.') ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

            </div>

            <!-- Navigasi & Pagination Slider -->
            <div class="swiper-pagination !bottom-5"></div>
            <div class="swiper-button-next !text-white/80 hover:!text-white after:!text-xl hidden sm:flex"></div>
            <div class="swiper-button-prev !text-white/80 hover:!text-white after:!text-xl hidden sm:flex"></div>
        </div>
    </div>

    <!-- ================= 2. KONTEN UTAMA: GAMBARAN UMUM (WIDE LAYOUT) ================= -->
    <div class="bg-white p-6 sm:p-10 lg:p-12 rounded-3xl border border-slate-200/80 shadow-sm space-y-8">

        <!-- Header Judul Section -->
        <div class="flex items-center gap-4 border-b border-slate-100 pb-6">
            <div class="p-3.5 bg-blue-50 text-blue-600 rounded-2xl shadow-sm">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0V11m0 0h4m-4 0H7" />
                </svg>
            </div>
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-800">Gambaran Umum</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Profil resmi, eksistensi, dan dedikasi pelayanan organisasi</p>
            </div>
        </div>

        <!-- Isi Teks Deskripsi (Format Luas & Nyaman Dibaca) -->
        <div class="prose prose-slate max-w-none text-slate-600 text-base sm:text-lg leading-relaxed space-y-5">
            <?php if (!empty($profil['deskripsi'])): ?>
                <?= $profil['deskripsi'] ?>
            <?php else: ?>
                <p>
                    Selamat datang di portal resmi kami. Kami merupakan lembaga yang berdedikasi tinggi untuk menyelenggarakan pelayanan publik yang transparan, akuntabel, dan berorientasi pada hasil terbaik demi kepentingan seluruh lapisan masyarakat.
                </p>
                <p>
                    Dalam menjalankan tugas pokok dan fungsinya, organisasi ini senantiasa mengintegrasikan nilai-nilai profesionalisme, inovasi digital, serta komitmen penuh dalam menyelaraskan setiap program kerja dengan kebutuhan strategis daerah dan nasional.
                </p>
            <?php endif; ?>
        </div>

        <!-- HIGHLIGHT FEATURE CARDS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-6 border-t border-slate-100">
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100/80 flex items-center gap-4 hover:shadow-md transition">
                <div class="p-3 bg-blue-100 text-blue-600 rounded-2xl shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Prinsip Kerja</h4>
                    <p class="text-sm sm:text-base font-extrabold text-slate-800">Transparan & Akuntabel</p>
                </div>
            </div>

            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100/80 flex items-center gap-4 hover:shadow-md transition">
                <div class="p-3 bg-emerald-100 text-emerald-600 rounded-2xl shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Inovasi Layanan</h4>
                    <p class="text-sm sm:text-base font-extrabold text-slate-800">Solusi Berkelanjutan</p>
                </div>
            </div>

            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100/80 flex items-center gap-4 hover:shadow-md transition">
                <div class="p-3 bg-amber-100 text-amber-600 rounded-2xl shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Orientasi</h4>
                    <p class="text-sm sm:text-base font-extrabold text-slate-800">Pelayanan Masyarakat</p>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- ================= 3. MODAL PREVIEW GAMBAR (LIGHTBOX) ================= -->
<div id="imagePreviewModal" class="fixed inset-0 z-50 hidden bg-black/90 backdrop-blur-md flex items-center justify-center p-4 transition-opacity duration-300">
    <button onclick="closePreview()" class="absolute top-5 right-5 p-2.5 bg-white/10 hover:bg-white/20 text-white rounded-full transition z-10" title="Tutup (ESC)">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
    <div class="max-w-4xl max-h-[90vh] flex flex-col items-center">
        <img id="previewImage" src="" alt="Preview Gambar" class="max-w-full max-h-[80vh] rounded-2xl object-contain shadow-2xl">
        <p id="previewTitle" class="mt-4 text-white font-semibold text-sm sm:text-base text-center"></p>
    </div>
</div>

<!-- ================= 4. SCRIPT INITIALIZATION ================= -->
<script>
    // Inisialisasi Swiper Slider Banner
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

    // Function Lightbox Preview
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