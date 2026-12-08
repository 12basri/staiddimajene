<?= $this->extend('pages/layout/main') ?>

<?= $this->section('content') ?>

<?php
try {
    $db = \Config\Database::connect();

    if (empty($identitas)) {
        $identitas = $profilKampus ?? $profilSekolah ?? ($db->table('profil_kampus')->get()->getRowArray() ?? []);
    }

    // Ambil data galeri otomatis jika controller belum mengirim variabel $galeri / $galeriList
    $daftarGaleri = $galeri ?? $galeri_list ?? $galeriList ?? $db->table('galeri')
        ->orderBy('tanggal', 'DESC')
        ->orderBy('id_galeri', 'DESC')
        ->get()
        ->getResultArray();
} catch (\Throwable $e) {
    $identitas    = $identitas ?? [];
    $daftarGaleri = $galeri ?? $galeri_list ?? $galeriList ?? [];
}

$namaKampus = $identitas['nama_kampus'] ?? $identitas['nama_sekolah'] ?? 'STAI DDI Majene';

// Daftar filter berdasarkan tipe media di database ('Foto' / 'Video') atau kategori jika ada
$kategoriList = ['Semua', 'Foto', 'Video'];
foreach ($daftarGaleri as $item) {
    $kat = trim((string)($item['kategori'] ?? $item['album'] ?? ''));
    if ($kat !== '' && !in_array($kat, $kategoriList, true)) {
        $kategoriList[] = $kat;
    }
}

// Helper untuk mengekstrak & mengubah berbagai URL video menjadi URL Embed siap pakai
if (!function_exists('parseGalleryVideoEmbed')) {
    function parseGalleryVideoEmbed(?string $input): array
    {
        $raw = trim((string) $input);
        if ($raw === '') {
            return ['embedUrl' => '', 'isDirectFile' => false];
        }

        // Jika tersimpan kode <iframe src="...">, ambil nilai src-nya
        if (preg_match('/<iframe[^>]+src=["\']([^"\']+)["\']/i', $raw, $mIframe)) {
            $raw = trim($mIframe[1]);
        }

        // 1. YouTube (watch?v=, youtu.be/, embed/, shorts/, live/)
        if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?|shorts|live)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $raw, $mYt)) {
            return [
                'embedUrl'     => 'https://www.youtube.com/embed/' . $mYt[1] . '?rel=0',
                'isDirectFile' => false,
            ];
        }

        // 2. Google Drive (/file/d/ID/view atau open?id=ID)
        if (preg_match('~drive\.google\.com/(?:file/d/|open\?id=)([a-zA-Z0-9_-]+)~i', $raw, $mDrive)) {
            return [
                'embedUrl'     => 'https://drive.google.com/file/d/' . $mDrive[1] . '/preview',
                'isDirectFile' => false,
            ];
        }

        // 3. Vimeo (vimeo.com/123456789)
        if (preg_match('~vimeo\.com/(?:video/)?(\d+)~i', $raw, $mVimeo)) {
            return [
                'embedUrl'     => 'https://player.vimeo.com/video/' . $mVimeo[1],
                'isDirectFile' => false,
            ];
        }

        // 4. File video langsung (.mp4, .webm, .ogg)
        if (preg_match('/\.(mp4|webm|ogg)(\?.*)?$/i', $raw)) {
            return [
                'embedUrl'     => $raw,
                'isDirectFile' => true,
            ];
        }

        // Fallback URL embed langsung lainnya
        return [
            'embedUrl'     => $raw,
            'isDirectFile' => false,
        ];
    }
}
?>

<div x-data="{
    search: '',
    filterKategori: 'Semua',
    lightboxOpen: false,
    lightboxData: {},
    matchItem(judul, tipe, kategori, keterangan) {
        const q = this.search.toLowerCase().trim();
        const teksMatch = !q ||
            (judul && judul.toLowerCase().includes(q)) ||
            (tipe && tipe.toLowerCase().includes(q)) ||
            (kategori && kategori.toLowerCase().includes(q)) ||
            (keterangan && keterangan.toLowerCase().includes(q));
        const katMatch = this.filterKategori === 'Semua' ||
            (tipe && tipe.toLowerCase() === this.filterKategori.toLowerCase()) ||
            (kategori && kategori === this.filterKategori);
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
}" @keydown.escape.window="tutupLightbox()" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16 space-y-10">

    <!-- ================= 1. HEADER HALAMAN ================= -->
    <div class="text-center max-w-3xl mx-auto space-y-4">
        <span class="inline-block px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold uppercase tracking-wider">
            Dokumentasi Kegiatan
        </span>

        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
            Galeri Foto &amp; Video Kampus
        </h1>

        <div class="flex items-center justify-center gap-2">
            <span class="w-8 h-[2px] bg-emerald-700 rounded-full"></span>
            <span class="w-2.5 h-2.5 border-2 border-amber-500 rounded-full"></span>
            <span class="w-8 h-[2px] bg-emerald-700 rounded-full"></span>
        </div>

        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Arsip visual kegiatan perkuliahan, seminar akademik, pengabdian masyarakat (KKN), wisuda, dan berbagai momentum berharga di <strong class="text-slate-800"><?= esc($namaKampus) ?></strong>.
        </p>
    </div>

    <!-- ================= 2. FILTER TIPE / KATEGORI & PENCARIAN ================= -->
    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
        <!-- Tab Filter -->
        <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
            <?php foreach ($kategoriList as $kat) : ?>
                <button type="button" @click="filterKategori = <?= htmlspecialchars(json_encode($kat), ENT_QUOTES, 'UTF-8') ?>"
                    :class="filterKategori === <?= htmlspecialchars(json_encode($kat), ENT_QUOTES, 'UTF-8') ?> ? 'bg-emerald-700 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition">
                    <?= esc($kat) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Input Pencarian -->
        <div class="relative w-full md:w-72">
            <input type="text" x-model="search" placeholder="Cari judul foto atau video..."
                class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:bg-white focus:border-emerald-600 focus:outline-none transition">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
    </div>

    <!-- ================= 3. GRID GALERI FOTO & VIDEO EMBED ================= -->
    <?php if (!empty($daftarGaleri)) : ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
            <?php foreach ($daftarGaleri as $row) : ?>
                <?php
                $judul        = $row['judul'] ?? 'Dokumentasi ' . $namaKampus;
                $tipe         = ucfirst(strtolower(trim((string)($row['tipe'] ?? 'Foto'))));
                $kategori     = $row['kategori'] ?? $row['album'] ?? ($tipe === 'Video' ? 'Video Kegiatan' : 'Galeri Foto');
                $keterangan   = strip_tags((string)($row['keterangan'] ?? $row['deskripsi'] ?? ''));
                $tanggal      = !empty($row['tanggal']) ? date('d M Y', strtotime($row['tanggal'])) : '';

                // Baca kolom utama file_atau_url (dengan fallback kolom lama jika ada)
                $fileAtauUrl  = trim((string)($row['file_atau_url'] ?? $row['gambar'] ?? $row['link_video'] ?? ''));
                $isVideo      = ($tipe === 'Video') || (filter_var($fileAtauUrl, FILTER_VALIDATE_URL) !== false) || str_contains($fileAtauUrl, '<iframe');

                $videoInfo    = $isVideo ? parseGalleryVideoEmbed($fileAtauUrl) : ['embedUrl' => '', 'isDirectFile' => false];
                $embedUrl     = $videoInfo['embedUrl'];
                $isDirectFile = $videoInfo['isDirectFile'];

                if (!$isVideo && $fileAtauUrl !== '') {
                    if (str_starts_with($fileAtauUrl, 'http://') || str_starts_with($fileAtauUrl, 'https://')) {
                        $urlFoto = $fileAtauUrl;
                    } elseif (is_file(FCPATH . ltrim($fileAtauUrl, '/'))) {
                        $urlFoto = base_url(ltrim($fileAtauUrl, '/'));
                    } else {
                        $urlFoto = base_url('uploads/galeri/' . ltrim($fileAtauUrl, '/'));
                    }
                } else {
                    $urlFoto = 'https://placehold.co/800x550/022c22/f59e0b?text=' . urlencode($judul);
                }

                $payloadModal = [
                    'judul'        => $judul,
                    'tipe'         => $tipe,
                    'kategori'     => $kategori,
                    'keterangan'   => $keterangan,
                    'tanggal'      => $tanggal,
                    'foto'         => $urlFoto,
                    'isVideo'      => $isVideo,
                    'embedUrl'     => $embedUrl,
                    'isDirectFile' => $isDirectFile,
                ];
                ?>
                <div x-show="matchItem(<?= htmlspecialchars(json_encode($judul), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($tipe), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($kategori), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($keterangan), ENT_QUOTES, 'UTF-8') ?>)"
                    x-transition
                    class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden hover:shadow-lg hover:border-emerald-300 transition flex flex-col justify-between">

                    <div>
                        <?php if ($isVideo && !empty($embedUrl)) : ?>
                            <!-- VIDEO LANGSUNG TER-EMBED DI KARTU -->
                            <div class="relative aspect-video bg-black overflow-hidden">
                                <?php if ($isDirectFile) : ?>
                                    <video src="<?= esc($embedUrl) ?>" controls preload="metadata" class="w-full h-full object-cover"></video>
                                <?php else : ?>
                                    <iframe
                                        src="<?= esc($embedUrl) ?>"
                                        title="<?= esc($judul) ?>"
                                        class="w-full h-full border-0"
                                        loading="lazy"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        referrerpolicy="strict-origin-when-cross-origin"
                                        allowfullscreen>
                                    </iframe>
                                <?php endif; ?>
                            </div>

                            <!-- Judul & Tanggal Video -->
                            <div class="p-4 pb-2 space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded bg-rose-50 text-rose-700 text-[10px] font-bold uppercase">
                                        Video
                                    </span>
                                    <?php if (!empty($tanggal)) : ?>
                                        <span class="text-[11px] font-semibold text-slate-400"><?= esc($tanggal) ?></span>
                                    <?php endif; ?>
                                </div>
                                <h3 class="text-sm sm:text-base font-extrabold text-slate-800 leading-snug line-clamp-2">
                                    <?= esc($judul) ?>
                                </h3>
                            </div>
                        <?php else : ?>
                            <!-- FOTO (KLIK UNTUK LIGHTBOX) -->
                            <div @click='bukaLightbox(<?= htmlspecialchars(json_encode($payloadModal), ENT_QUOTES, 'UTF-8') ?>)' class="relative aspect-[4/3] bg-emerald-950 overflow-hidden cursor-pointer group">
                                <img src="<?= esc($urlFoto) ?>"
                                    alt="<?= esc($judul) ?>"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                    onerror="this.onerror=null; this.src='https://placehold.co/800x550/022c22/f59e0b?text=Galeri+STAI+DDI+Majene';">

                                <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/90 via-emerald-950/20 to-transparent"></div>

                                <span class="absolute top-3.5 left-3.5 px-2.5 py-1 rounded-lg bg-emerald-700/90 backdrop-blur-sm text-white text-[10px] font-bold uppercase tracking-wider shadow">
                                    Foto
                                </span>

                                <div class="absolute top-3.5 right-3.5 p-2 rounded-lg bg-emerald-950/70 text-white opacity-0 group-hover:opacity-100 transition backdrop-blur-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                                    </svg>
                                </div>

                                <div class="absolute bottom-3.5 left-4 right-4 text-white">
                                    <?php if (!empty($tanggal)) : ?>
                                        <span class="block text-[10px] font-semibold text-amber-400 mb-0.5"><?= esc($tanggal) ?></span>
                                    <?php endif; ?>
                                    <h3 class="text-sm sm:text-base font-extrabold leading-snug line-clamp-2 group-hover:text-amber-300 transition">
                                        <?= esc($judul) ?>
                                    </h3>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($keterangan)) : ?>
                            <div class="px-4 py-3">
                                <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                                    <?= esc($keterangan) ?>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="px-4 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="font-semibold text-slate-400"><?= $isVideo ? 'Video Dokumentasi' : 'Foto Dokumentasi' ?></span>
                        <button type="button" @click='bukaLightbox(<?= htmlspecialchars(json_encode($payloadModal), ENT_QUOTES, 'UTF-8') ?>)' class="font-bold text-emerald-700 hover:text-amber-600 transition">
                            <?= $isVideo ? 'Perbesar Layar' : 'Lihat Foto' ?> &rarr;
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center space-y-2">
            <p class="text-sm font-semibold text-slate-600">Belum ada foto atau video dokumentasi yang dipublikasikan.</p>
            <p class="text-xs text-slate-400">Dokumentasi kegiatan sivitas akademika <?= esc($namaKampus) ?> akan segera diperbarui.</p>
        </div>
    <?php endif; ?>

    <!-- ================= 4. MODAL LIGHTBOX FOTO & VIDEO ================= -->
    <div x-show="lightboxOpen" x-cloak @click.self="tutupLightbox()" class="fixed inset-0 z-50 bg-emerald-950/95 backdrop-blur-md flex items-center justify-center p-4">
        <button type="button" @click="tutupLightbox()" aria-label="Tutup Lightbox" class="absolute top-5 right-5 p-2.5 rounded-full bg-white/10 hover:bg-amber-500 hover:text-emerald-950 text-white transition z-10">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <div class="max-w-4xl w-full bg-emerald-950 rounded-3xl overflow-hidden border border-emerald-800/80 shadow-2xl">
            <template x-if="lightboxData.isVideo && lightboxData.embedUrl">
                <div class="aspect-video w-full bg-black">
                    <template x-if="lightboxData.isDirectFile">
                        <video :src="lightboxData.embedUrl" controls autoplay class="w-full h-full"></video>
                    </template>
                    <template x-if="!lightboxData.isDirectFile">
                        <iframe :src="lightboxData.embedUrl" class="w-full h-full border-0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </template>
                </div>
            </template>

            <template x-if="!lightboxData.isVideo || !lightboxData.embedUrl">
                <div class="bg-black/40 flex items-center justify-center">
                    <img :src="lightboxData.foto" :alt="lightboxData.judul" class="max-h-[70vh] w-auto object-contain">
                </div>
            </template>

            <div class="p-5 sm:p-6 text-white space-y-1.5 border-t border-emerald-800/60">
                <div class="flex items-center gap-2 text-xs">
                    <span class="px-2.5 py-0.5 rounded bg-amber-500 text-emerald-950 font-extrabold uppercase" x-text="lightboxData.tipe"></span>
                    <span class="text-emerald-200/80" x-show="lightboxData.tanggal" x-text="lightboxData.tanggal"></span>
                </div>
                <h3 class="text-lg sm:text-xl font-extrabold text-white" x-text="lightboxData.judul"></h3>
                <p x-show="lightboxData.keterangan" class="text-xs sm:text-sm text-emerald-100/85 leading-relaxed" x-text="lightboxData.keterangan"></p>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>