<?= $this->extend('pages/layout/main') ?>

<?= $this->section('content') ?>

<?php
try {
    $db = \Config\Database::connect();
    // Ambil data galeri otomatis jika controller belum mengirim variabel $galeri / $galeriList
    $daftarGaleri = $galeri ?? $galeri_list ?? $galeriList ?? $db->table('galeri')
        ->orderBy('tanggal', 'DESC')
        ->orderBy('id_galeri', 'DESC')
        ->get()
        ->getResultArray();
} catch (\Throwable $e) {
    $daftarGaleri = $galeri ?? $galeri_list ?? $galeriList ?? [];
}

// Ekstrak daftar kategori unik untuk tombol filter
$kategoriList = ['Semua'];
foreach ($daftarGaleri as $item) {
    $kat = trim((string)($item['kategori'] ?? $item['album'] ?? ''));
    if ($kat !== '' && !in_array($kat, $kategoriList, true)) {
        $kategoriList[] = $kat;
    }
}

// Helper untuk mengekstrak ID video YouTube apabila item galeri berupa tautan video
if (!function_exists('getYoutubeEmbedUrl')) {
    function getYoutubeEmbedUrl(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }
        if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match)) {
            return 'https://www.youtube.com/embed/' . $match[1] . '?autoplay=1';
        }
        return null;
    }
}
?>

<div x-data="{
    search: '',
    filterKategori: 'Semua',
    lightboxOpen: false,
    lightboxData: {},
    matchItem(judul, kategori, keterangan) {
        const q = this.search.toLowerCase().trim();
        const teksMatch = !q ||
            (judul && judul.toLowerCase().includes(q)) ||
            (kategori && kategori.toLowerCase().includes(q)) ||
            (keterangan && keterangan.toLowerCase().includes(q));
        const katMatch = this.filterKategori === 'Semua' || (kategori && kategori === this.filterKategori);
        return teksMatch && katMatch;
    },
    bukaLightbox(data) {
        this.lightboxData = data;
        this.lightboxOpen = true;
    },
    tutupLightbox() {
        this.lightboxOpen = false;
        this.lightboxData = {};
    }
}" @keydown.escape.window="tutupLightbox()" class="max-w-7xl mx-auto px-4 py-6 mb-16 space-y-10">

    <!-- ================= 1. HEADER HALAMAN ================= -->
    <div class="text-center max-w-3xl mx-auto space-y-4">
        <span class="inline-block px-3.5 py-1 rounded-full bg-blue-50 border border-blue-200 text-blue-700 text-xs font-bold uppercase tracking-wider">
            Dokumentasi Kegiatan
        </span>

        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
            Galeri Foto &amp; Video Sekolah
        </h1>

        <div class="flex items-center justify-center gap-2">
            <span class="w-8 h-[2px] bg-blue-700 rounded-full"></span>
            <span class="w-2.5 h-2.5 border-2 border-amber-500 rounded-full"></span>
            <span class="w-8 h-[2px] bg-blue-700 rounded-full"></span>
        </div>

        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Arsip visual kegiatan pembelajaran praktik, kunjungan industri, upacara, prestasi, dan berbagai momentum berharga di <strong class="text-slate-800">SMK YPPP Wonomulyo</strong>.
        </p>
    </div>

    <!-- ================= 2. FILTER ALBUM / KATEGORI & PENCARIAN ================= -->
    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
        <!-- Tab Filter Kategori -->
        <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
            <?php foreach ($kategoriList as $kat) : ?>
                <button type="button" @click="filterKategori = <?= htmlspecialchars(json_encode($kat), ENT_QUOTES, 'UTF-8') ?>"
                    :class="filterKategori === <?= htmlspecialchars(json_encode($kat), ENT_QUOTES, 'UTF-8') ?> ? 'bg-blue-700 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition">
                    <?= esc($kat) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Input Pencarian -->
        <div class="relative w-full md:w-72">
            <input type="text" x-model="search" placeholder="Cari judul foto atau kegiatan..."
                class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:bg-white focus:border-blue-600 focus:outline-none transition">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
    </div>

    <!-- ================= 3. GRID GALERI FOTO & VIDEO ================= -->
    <?php if (!empty($daftarGaleri)) : ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
            <?php foreach ($daftarGaleri as $row) : ?>
                <?php
                $judul      = $row['judul'] ?? 'Dokumentasi SMK YPPP Wonomulyo';
                $kategori   = $row['kategori'] ?? $row['album'] ?? 'Kegiatan Sekolah';
                $keterangan = strip_tags((string)($row['keterangan'] ?? $row['deskripsi'] ?? ''));
                $tanggal    = !empty($row['tanggal']) ? date('d M Y', strtotime($row['tanggal'])) : '';
                $linkVideo  = $row['link_video'] ?? $row['url_video'] ?? '';
                $embedUrl   = getYoutubeEmbedUrl($linkVideo);
                $isVideo    = !empty($embedUrl) || strtolower((string)($row['tipe'] ?? '')) === 'video';

                $fileFoto   = $row['gambar'] ?? $row['foto'] ?? $row['file'] ?? '';
                $urlFoto    = !empty($fileFoto)
                    ? base_url('uploads/galeri/' . $fileFoto)
                    : 'https://placehold.co/800x550/0f172a/f59e0b?text=' . urlencode($judul);

                $payloadModal = [
                    'judul'      => $judul,
                    'kategori'   => $kategori,
                    'keterangan' => $keterangan,
                    'tanggal'    => $tanggal,
                    'foto'       => $urlFoto,
                    'isVideo'    => $isVideo,
                    'embedUrl'   => $embedUrl ?? $linkVideo,
                ];
                ?>
                <div x-show="matchItem(<?= htmlspecialchars(json_encode($judul), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($kategori), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($keterangan), ENT_QUOTES, 'UTF-8') ?>)"
                    x-transition
                    @click='bukaLightbox(<?= htmlspecialchars(json_encode($payloadModal), ENT_QUOTES, 'UTF-8') ?>)'
                    class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden hover:shadow-lg hover:border-blue-300 transition cursor-pointer group flex flex-col justify-between">

                    <div>
                        <!-- Thumbnail Media -->
                        <div class="relative aspect-[4/3] bg-slate-900 overflow-hidden">
                            <img src="<?= $urlFoto ?>"
                                alt="<?= esc($judul) ?>"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                onerror="this.onerror=null; this.src='https://placehold.co/800x550/0f172a/f59e0b?text=Galeri+SMK+YPPP';">

                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/20 to-transparent"></div>

                            <!-- Badge Kategori -->
                            <span class="absolute top-3.5 left-3.5 px-2.5 py-1 rounded-lg bg-blue-700/90 backdrop-blur-sm text-white text-[10px] font-bold uppercase tracking-wider shadow">
                                <?= esc($kategori) ?>
                            </span>

                            <!-- Ikon Play jika Video, atau Zoom jika Foto -->
                            <?php if ($isVideo) : ?>
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="w-12 h-12 rounded-full bg-amber-500 text-slate-950 flex items-center justify-center shadow-xl group-hover:scale-110 transition">
                                        <svg class="w-6 h-6 ml-0.5 fill-current" viewBox="0 0 24 24">
                                            <path d="M8 5v14l11-7z" />
                                        </svg>
                                    </div>
                                </div>
                            <?php else : ?>
                                <div class="absolute top-3.5 right-3.5 p-2 rounded-lg bg-slate-950/60 text-white opacity-0 group-hover:opacity-100 transition backdrop-blur-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                                    </svg>
                                </div>
                            <?php endif; ?>

                            <!-- Judul Overlay Bawah -->
                            <div class="absolute bottom-3.5 left-4 right-4 text-white">
                                <?php if (!empty($tanggal)) : ?>
                                    <span class="block text-[10px] font-semibold text-amber-400 mb-0.5"><?= esc($tanggal) ?></span>
                                <?php endif; ?>
                                <h3 class="text-sm sm:text-base font-extrabold leading-snug line-clamp-2 group-hover:text-amber-300 transition">
                                    <?= esc($judul) ?>
                                </h3>
                            </div>
                        </div>

                        <?php if (!empty($keterangan)) : ?>
                            <div class="p-4">
                                <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                                    <?= esc($keterangan) ?>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="px-4 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="font-semibold text-slate-400"><?= $isVideo ? 'Video Dokumentasi' : 'Foto Dokumentasi' ?></span>
                        <span class="font-bold text-blue-700 group-hover:text-amber-600 transition">
                            <?= $isVideo ? 'Putar Video' : 'Lihat Foto' ?> &rarr;
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center">
            <p class="text-sm text-slate-500">Belum ada foto atau video dokumentasi yang dipublikasikan.</p>
        </div>
    <?php endif; ?>

    <!-- ================= 4. MODAL LIGHTBOX FOTO & VIDEO ================= -->
    <div x-show="lightboxOpen" x-cloak @click.self="tutupLightbox()" class="fixed inset-0 z-50 bg-slate-950/95 backdrop-blur-md flex items-center justify-center p-4">
        <button type="button" @click="tutupLightbox()" aria-label="Tutup Lightbox" class="absolute top-5 right-5 p-2.5 rounded-full bg-white/10 hover:bg-amber-500 hover:text-slate-950 text-white transition z-10">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <div class="max-w-4xl w-full bg-slate-900 rounded-3xl overflow-hidden border border-white/10 shadow-2xl">
            <template x-if="lightboxData.isVideo && lightboxData.embedUrl">
                <div class="aspect-video w-full bg-black">
                    <iframe :src="lightboxData.embedUrl" class="w-full h-full" frameborder="0" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>
                </div>
            </template>

            <template x-if="!lightboxData.isVideo || !lightboxData.embedUrl">
                <div class="bg-slate-950 flex items-center justify-center">
                    <img :src="lightboxData.foto" :alt="lightboxData.judul" class="max-h-[70vh] w-auto object-contain">
                </div>
            </template>

            <div class="p-5 sm:p-6 text-white space-y-1.5">
                <div class="flex items-center gap-2 text-xs">
                    <span class="px-2.5 py-0.5 rounded bg-amber-500 text-slate-950 font-extrabold uppercase" x-text="lightboxData.kategori"></span>
                    <span class="text-slate-400" x-show="lightboxData.tanggal" x-text="lightboxData.tanggal"></span>
                </div>
                <h3 class="text-lg sm:text-xl font-extrabold text-white" x-text="lightboxData.judul"></h3>
                <p x-show="lightboxData.keterangan" class="text-xs sm:text-sm text-slate-300 leading-relaxed" x-text="lightboxData.keterangan"></p>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>