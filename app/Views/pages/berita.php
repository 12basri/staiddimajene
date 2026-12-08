<?= $this->extend('pages/layout/main') ?>

<?= $this->section('content') ?>

<?php
try {
    $db = \Config\Database::connect();

    if (empty($identitas)) {
        $identitas = $profilKampus ?? $profilSekolah ?? ($db->table('profil_kampus')->get()->getRowArray() ?? []);
    }

    // Fallback otomatis apabila variabel $berita belum dikirim oleh controller
    if (!isset($berita)) {
        $q = trim((string)($_GET['q'] ?? ''));
        $builder = $db->table('berita')->orderBy('tanggal', 'DESC');
        if ($q !== '') {
            $builder->groupStart()
                ->like('judul', $q)
                ->orLike('isi', $q)
                ->orLike('kategori', $q)
                ->groupEnd();
            $keyword = $q;
        }
        $berita = $builder->get()->getResultArray();
    }
} catch (\Throwable $e) {
    $identitas = $identitas ?? [];
    $berita    = $berita ?? [];
}

$namaKampus = $identitas['nama_kampus'] ?? $identitas['nama_sekolah'] ?? 'STAI DDI Majene';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16 space-y-10">

    <!-- ================= 1. HEADER HALAMAN ================= -->
    <div class="text-center max-w-3xl mx-auto space-y-4">
        <span class="inline-block px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold uppercase tracking-wider">
            Kabar Kampus
        </span>

        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
            Berita &amp; Artikel Terkini
        </h1>

        <div class="flex items-center justify-center gap-2">
            <span class="w-8 h-[2px] bg-emerald-700 rounded-full"></span>
            <span class="w-2.5 h-2.5 border-2 border-amber-500 rounded-full"></span>
            <span class="w-8 h-[2px] bg-emerald-700 rounded-full"></span>
        </div>

        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Informasi kegiatan akademik, Tridharma Perguruan Tinggi, prestasi mahasiswa, agenda kemahasiswaan, dan kabar terbaru dari <strong class="text-slate-800"><?= esc($namaKampus) ?></strong>.
        </p>
    </div>

    <!-- ================= 2. FORM PENCARIAN ================= -->
    <div class="max-w-xl mx-auto">
        <form action="<?= base_url('berita') ?>" method="get" class="flex items-center gap-2">
            <div class="relative w-full">
                <input
                    type="text"
                    name="q"
                    value="<?= esc($keyword ?? $_GET['q'] ?? '') ?>"
                    placeholder="Cari berita, kegiatan, atau artikel kampus..."
                    class="w-full pl-10 pr-4 py-2.5 bg-white rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-transparent text-sm shadow-sm transition">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <button
                type="submit"
                class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm rounded-xl shadow-sm transition duration-150 shrink-0">
                Cari
            </button>
            <?php if (!empty($keyword ?? $_GET['q'] ?? '')) : ?>
                <a href="<?= base_url('berita') ?>" class="px-3.5 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold text-xs rounded-xl transition shrink-0">
                    Reset
                </a>
            <?php endif; ?>
        </form>
    </div>

    <!-- ================= 3. GRID BERITA ================= -->
    <?php if (!empty($berita) && is_array($berita)) : ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            <?php foreach ($berita as $item) : ?>
                <?php
                $slugOrId  = !empty($item['slug']) ? $item['slug'] : ($item['id_berita'] ?? $item['id'] ?? '');
                $urlDetail = base_url('berita/detail/' . $slugOrId);
                $fileImg   = trim((string)($item['gambar'] ?? ''));

                if ($fileImg !== '') {
                    if (str_starts_with($fileImg, 'http://') || str_starts_with($fileImg, 'https://')) {
                        $imgUrl = $fileImg;
                    } elseif (is_file(FCPATH . ltrim($fileImg, '/'))) {
                        $imgUrl = base_url(ltrim($fileImg, '/'));
                    } else {
                        $imgUrl = base_url('uploads/berita/' . ltrim($fileImg, '/'));
                    }
                } else {
                    $imgUrl = '';
                }
                ?>
                <article class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col hover:shadow-md hover:border-emerald-300 transition duration-200 group">
                    <!-- Sampul / Gambar Berita -->
                    <a href="<?= $urlDetail ?>" class="block h-52 w-full overflow-hidden bg-emerald-950 relative">
                        <?php if ($imgUrl !== '') : ?>
                            <img
                                src="<?= esc($imgUrl) ?>"
                                alt="<?= esc($item['judul']) ?>"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                onerror="this.onerror=null; this.src='https://placehold.co/800x500/022c22/f59e0b?text=Berita+STAI+DDI+Majene';">
                        <?php else : ?>
                            <div class="w-full h-full flex items-center justify-center text-amber-400 bg-gradient-to-br from-emerald-950 to-emerald-900">
                                <span class="text-xs font-extrabold tracking-wider uppercase"><?= esc($namaKampus) ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($item['kategori'])) : ?>
                            <span class="absolute top-3.5 left-3.5 px-2.5 py-1 bg-emerald-700 text-white text-[10px] font-bold rounded-lg uppercase tracking-wider shadow">
                                <?= esc($item['kategori']) ?>
                            </span>
                        <?php endif; ?>
                    </a>

                    <!-- Konten Berita -->
                    <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                        <div class="space-y-2.5">
                            <div class="flex items-center gap-2 text-xs text-slate-500">
                                <?php if (!empty($item['penulis'])) : ?>
                                    <span class="font-bold text-amber-600">
                                        <?= esc($item['penulis']) ?>
                                    </span>
                                    <span>&bull;</span>
                                <?php endif; ?>
                                <time datetime="<?= esc($item['tanggal'] ?? '') ?>">
                                    <?= !empty($item['tanggal']) ? date('d M Y', strtotime($item['tanggal'])) : '' ?>
                                </time>
                            </div>

                            <h2 class="text-base sm:text-lg font-extrabold text-slate-800 line-clamp-2 group-hover:text-emerald-700 transition leading-snug">
                                <a href="<?= $urlDetail ?>">
                                    <?= esc($item['judul']) ?>
                                </a>
                            </h2>

                            <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed">
                                <?= esc(strip_tags($item['isi'] ?? '')) ?>
                            </p>
                        </div>

                        <!-- Link Baca Selengkapnya -->
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                            <a
                                href="<?= $urlDetail ?>"
                                class="inline-flex items-center text-xs font-extrabold text-emerald-700 hover:text-amber-600 transition">
                                Baca Selengkapnya
                                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <div class="p-12 bg-white rounded-3xl border border-slate-200 text-center max-w-lg mx-auto space-y-3">
            <p class="text-slate-600 text-sm font-semibold">Belum ada berita atau artikel kampus yang ditemukan.</p>
            <?php if (!empty($keyword ?? $_GET['q'] ?? '')) : ?>
                <a href="<?= base_url('berita') ?>" class="inline-block text-xs font-bold text-emerald-700 hover:underline">
                    Tampilkan semua berita &rarr;
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</div>

<?= $this->endSection() ?>