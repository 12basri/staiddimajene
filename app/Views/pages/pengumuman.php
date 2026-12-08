<?= $this->extend('pages/layout/main') ?>

<?= $this->section('content') ?>

<?php
try {
    $db = \Config\Database::connect();

    if (empty($identitas)) {
        $identitas = $profilKampus ?? $profilSekolah ?? ($db->table('profil_kampus')->get()->getRowArray() ?? []);
    }

    // Fallback otomatis apabila variabel $pengumuman belum dikirim oleh controller
    if (!isset($pengumuman)) {
        $q = trim((string)($_GET['q'] ?? ''));
        $builder = $db->table('pengumuman')->orderBy('tanggal', 'DESC');
        if ($q !== '') {
            $builder->groupStart()
                ->like('judul', $q)
                ->orLike('isi', $q)
                ->orLike('kategori', $q)
                ->groupEnd();
            $keyword = $q;
        }
        $pengumuman = $builder->get()->getResultArray();
    }
} catch (\Throwable $e) {
    $identitas  = $identitas ?? [];
    $pengumuman = $pengumuman ?? [];
}

$namaKampus = $identitas['nama_kampus'] ?? $identitas['nama_sekolah'] ?? 'STAI DDI Majene';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16 space-y-10">

    <!-- ================= 1. HEADER HALAMAN ================= -->
    <div class="text-center max-w-3xl mx-auto space-y-4">
        <span class="inline-block px-3.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-xs font-bold uppercase tracking-wider">
            Informasi Resmi
        </span>

        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
            Pengumuman &amp; Edaran Kampus
        </h1>

        <div class="flex items-center justify-center gap-2">
            <span class="w-8 h-[2px] bg-emerald-700 rounded-full"></span>
            <span class="w-2.5 h-2.5 border-2 border-amber-500 rounded-full"></span>
            <span class="w-8 h-[2px] bg-emerald-700 rounded-full"></span>
        </div>

        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Pemberitahuan resmi, jadwal kegiatan akademik, ujian semester, edaran sivitas akademika, dan informasi PMB <strong class="text-slate-800"><?= esc($namaKampus) ?></strong>.
        </p>
    </div>

    <!-- ================= 2. FORM PENCARIAN ================= -->
    <div class="max-w-xl mx-auto">
        <form action="<?= base_url('pengumuman') ?>" method="get" class="flex items-center gap-2">
            <div class="relative w-full">
                <input
                    type="text"
                    name="q"
                    value="<?= esc($keyword ?? $_GET['q'] ?? '') ?>"
                    placeholder="Cari judul pengumuman atau nomor edaran..."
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
                <a href="<?= base_url('pengumuman') ?>" class="px-3.5 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold text-xs rounded-xl transition shrink-0">
                    Reset
                </a>
            <?php endif; ?>
        </form>
    </div>

    <!-- ================= 3. DAFTAR PENGUMUMAN ================= -->
    <?php if (!empty($pengumuman) && is_array($pengumuman)) : ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <?php foreach ($pengumuman as $item) : ?>
                <?php
                $slugOrId  = !empty($item['slug']) ? $item['slug'] : ($item['id_pengumuman'] ?? $item['id'] ?? '');
                $urlDetail = base_url('pengumuman/detail/' . $slugOrId);
                $lampiran  = trim((string)($item['file_lampiran'] ?? $item['lampiran'] ?? $item['file'] ?? ''));

                if ($lampiran !== '') {
                    if (str_starts_with($lampiran, 'http://') || str_starts_with($lampiran, 'https://')) {
                        $urlLampiran = $lampiran;
                    } elseif (is_file(FCPATH . ltrim($lampiran, '/'))) {
                        $urlLampiran = base_url(ltrim($lampiran, '/'));
                    } else {
                        $urlLampiran = base_url('uploads/pengumuman/' . ltrim($lampiran, '/'));
                    }
                } else {
                    $urlLampiran = '';
                }
                ?>
                <article class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 flex flex-col justify-between hover:shadow-md hover:border-amber-400 transition group">
                    <div class="space-y-3">
                        <!-- Baris Atas: Tanggal & Kategori -->
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-700 bg-amber-50 px-3 py-1 rounded-lg border border-amber-200/60">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <time datetime="<?= esc($item['tanggal'] ?? '') ?>">
                                    <?= !empty($item['tanggal']) ? date('d M Y', strtotime($item['tanggal'])) : 'Terbaru' ?>
                                </time>
                            </div>

                            <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200/70 text-[11px] font-bold uppercase tracking-wider">
                                <?= esc($item['kategori'] ?? 'Edaran Kampus') ?>
                            </span>
                        </div>

                        <!-- Judul Pengumuman -->
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-800 group-hover:text-emerald-700 transition leading-snug">
                            <a href="<?= $urlDetail ?>">
                                <?= esc($item['judul']) ?>
                            </a>
                        </h2>

                        <!-- Ringkasan Isi -->
                        <p class="text-xs sm:text-sm text-slate-600 line-clamp-3 leading-relaxed">
                            <?= esc(strip_tags($item['isi'] ?? '')) ?>
                        </p>
                    </div>

                    <!-- Footer Kartu: Detail & Lampiran -->
                    <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                        <a href="<?= $urlDetail ?>" class="inline-flex items-center gap-1.5 text-xs font-extrabold text-emerald-700 hover:text-amber-600 transition">
                            <span>Baca Pengumuman</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>

                        <?php if ($urlLampiran !== '') : ?>
                            <a href="<?= esc($urlLampiran) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-amber-500 text-slate-700 hover:text-emerald-950 text-[11px] font-bold transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span>Unduh Lampiran</span>
                            </a>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <div class="p-12 bg-white rounded-3xl border border-slate-200 text-center max-w-lg mx-auto space-y-3">
            <p class="text-slate-600 text-sm font-semibold">Belum ada pengumuman atau edaran kampus yang ditemukan.</p>
            <?php if (!empty($keyword ?? $_GET['q'] ?? '')) : ?>
                <a href="<?= base_url('pengumuman') ?>" class="inline-block text-xs font-bold text-emerald-700 hover:underline">
                    Tampilkan semua pengumuman &rarr;
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</div>

<?= $this->endSection() ?>