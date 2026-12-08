<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Welcome Banner (Emerald-to-Slate Gradient Accent) -->
<div class="bg-gradient-to-r from-emerald-800 via-emerald-950 to-slate-950 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden mb-8 border border-emerald-900/30">
    <div class="relative z-10">
        <h2 class="text-2xl font-bold flex items-center space-x-2">
            <span>Selamat Datang di Portal Admin!</span>
            <span>👋</span>
        </h2>
        <p class="text-emerald-100/80 text-sm mt-1">
            Sistem Informasi Akademik, PMB &amp; Manajemen Konten Website STAI DDI Majene.
        </p>
    </div>
    <!-- Ambient circle background accent -->
    <div class="absolute -right-12 -bottom-12 w-48 h-48 bg-emerald-500/10 rounded-full blur-xl pointer-events-none"></div>
</div>

<!-- Stat Cards (4 Columns) -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

    <!-- Card 1: Total Pendaftar PMB -->
    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">PENDAFTAR PMB</p>
            <h3 class="text-3xl font-extrabold text-slate-800 mt-1"><?= $total_pmb ?? 0 ?></h3>
        </div>
        <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
            </svg>
        </div>
    </div>

    <!-- Card 2: Program Studi Aktif -->
    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">PROGRAM STUDI</p>
            <h3 class="text-3xl font-extrabold text-slate-800 mt-1"><?= $total_prodi ?? 0 ?></h3>
        </div>
        <div class="w-12 h-12 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
            </svg>
        </div>
    </div>

    <!-- Card 3: Dosen & Tenaga Kependidikan -->
    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">DOSEN &amp; TENDIK</p>
            <h3 class="text-3xl font-extrabold text-slate-800 mt-1"><?= $total_dosen ?? 0 ?></h3>
        </div>
        <div class="w-12 h-12 bg-cyan-50 text-cyan-600 rounded-xl flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
        </div>
    </div>

    <!-- Card 4: Berita & Artikel -->
    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">TOTAL BERITA</p>
            <h3 class="text-3xl font-extrabold text-slate-800 mt-1"><?= $total_berita ?? 0 ?></h3>
        </div>
        <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
            </svg>
        </div>
    </div>

</div>

<!-- Quick Action Buttons Section -->
<div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm mb-8">
    <h3 class="font-bold text-slate-800 text-sm mb-5">Aksi Cepat Pengelolaan</h3>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

        <!-- Button 1 -->
        <a href="<?= base_url('admin/pmb') ?>" class="flex items-center justify-center p-4 border border-dashed border-slate-300 rounded-xl hover:border-emerald-600 hover:bg-emerald-50/50 text-slate-700 hover:text-emerald-700 transition font-medium text-xs">
            <span>Kelola Pendaftar PMB</span>
        </a>

        <!-- Button 2 -->
        <a href="<?= base_url('admin/berita') ?>" class="flex items-center justify-center p-4 border border-dashed border-slate-300 rounded-xl hover:border-emerald-600 hover:bg-emerald-50/50 text-slate-700 hover:text-emerald-700 transition font-medium text-xs">
            <span>+ Tambah Berita Baru</span>
        </a>

        <!-- Button 3 -->
        <a href="<?= base_url('admin/pengumuman') ?>" class="flex items-center justify-center p-4 border border-dashed border-slate-300 rounded-xl hover:border-emerald-600 hover:bg-emerald-50/50 text-slate-700 hover:text-emerald-700 transition font-medium text-xs">
            <span>+ Buat Pengumuman</span>
        </a>

        <!-- Button 4 -->
        <a href="<?= base_url('admin/profil/dosen') ?>" class="flex items-center justify-center p-4 border border-dashed border-slate-300 rounded-xl hover:border-emerald-600 hover:bg-emerald-50/50 text-slate-700 hover:text-emerald-700 transition font-medium text-xs">
            <span>+ Tambah Dosen &amp; Tendik</span>
        </a>

    </div>
</div>

<!-- Recent Data Grids (PMB Terbaru & Berita Terbaru) -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    <!-- Pendaftar PMB Terbaru -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-slate-800 text-sm">Pendaftar PMB Terbaru</h3>
            <a href="<?= base_url('admin/pmb') ?>" class="text-xs font-semibold text-emerald-700 hover:underline">Lihat Semua</a>
        </div>

        <?php if (!empty($pmb_terbaru)) : ?>
            <div class="divide-y divide-slate-100">
                <?php foreach ($pmb_terbaru as $p) : ?>
                    <div class="py-3 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-slate-800"><?= esc($p['nama_lengkap']) ?></p>
                            <p class="text-xs text-slate-500">
                                <?= esc($p['no_pendaftaran']) ?> &bull;
                                <?= !empty($p['jenjang']) ? esc($p['jenjang']) . ' - ' : '' ?><?= esc($p['nama_prodi'] ?? '-') ?>
                            </p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700">
                            <?= esc($p['status_seleksi']) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p class="text-xs text-slate-400 py-6 text-center">Belum ada data pendaftar PMB.</p>
        <?php endif; ?>
    </div>

    <!-- Berita Terbaru -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-slate-800 text-sm">Berita Terbaru</h3>
            <a href="<?= base_url('admin/berita') ?>" class="text-xs font-semibold text-emerald-700 hover:underline">Lihat Semua</a>
        </div>

        <?php if (!empty($berita_terbaru)) : ?>
            <div class="divide-y divide-slate-100">
                <?php foreach ($berita_terbaru as $b) : ?>
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-800 truncate"><?= esc($b['judul']) ?></p>
                            <p class="text-xs text-slate-500"><?= esc($b['tanggal']) ?> &bull; <?= esc($b['penulis'] ?? 'Admin') ?></p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold shrink-0 <?= ($b['status'] ?? '') === 'Publish' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' ?>">
                            <?= esc($b['status']) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p class="text-xs text-slate-400 py-6 text-center">Belum ada berita yang dipublikasikan.</p>
        <?php endif; ?>
    </div>

</div>

<?= $this->endSection() ?>