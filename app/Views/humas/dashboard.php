<?= $this->extend('humas/layout/main') ?>

<?= $this->section('content') ?>

<?php if (session()->getFlashdata('success')) : ?>
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-semibold">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<!-- Banner Sambutan -->
<div class="bg-gradient-to-r from-slate-950 via-slate-900 to-blue-950 rounded-2xl p-6 sm:p-7 text-white mb-6 shadow-lg flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <span class="inline-block px-2.5 py-0.5 rounded-md bg-amber-500/20 border border-amber-400/30 text-amber-300 text-[10px] font-bold uppercase tracking-wider mb-2">
            Ruang Redaksi &amp; Humas
        </span>
        <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">
            Halo, <?= esc(session()->get('nama_lengkap') ?? 'Tim Humas') ?>!
        </h2>
        <p class="text-xs sm:text-sm text-slate-300 mt-1">
            Kelola dan publikasikan berita kegiatan, prestasi siswa, serta informasi terbaru SMK YPPP Wonomulyo.
        </p>
    </div>
    <a href="<?= base_url('humas/berita') ?>" class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-extrabold rounded-xl shadow-lg shadow-amber-500/20 transition shrink-0">
        <span>+ Tulis Berita Baru</span>
    </a>
</div>

<!-- Kartu Statistik Berita -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
        <p class="text-xs font-semibold text-slate-400">Total Semua Berita</p>
        <p class="text-2xl font-black text-slate-900 mt-1"><?= (int) ($total_berita ?? 0) ?></p>
        <p class="text-[11px] text-blue-700 font-medium mt-1">Artikel tersimpan</p>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
        <p class="text-xs font-semibold text-slate-400">Status Publish</p>
        <p class="text-2xl font-black text-emerald-600 mt-1"><?= (int) ($berita_publish ?? 0) ?></p>
        <p class="text-[11px] text-slate-500 mt-1">Tayang di website publik</p>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
        <p class="text-xs font-semibold text-slate-400">Status Draft</p>
        <p class="text-2xl font-black text-amber-500 mt-1"><?= (int) ($berita_draft ?? 0) ?></p>
        <p class="text-[11px] text-slate-500 mt-1">Menunggu publikasi</p>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
        <p class="text-xs font-semibold text-slate-400">Kontribusi Anda</p>
        <p class="text-2xl font-black text-blue-700 mt-1"><?= (int) ($berita_saya ?? 0) ?></p>
        <p class="text-[11px] text-slate-500 mt-1">Ditulis oleh <?= esc(session()->get('nama_lengkap') ?? 'Anda') ?></p>
    </div>
</div>

<!-- Daftar Berita Terbaru -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <div>
            <h3 class="text-sm font-bold text-slate-800">Publikasi Berita Terbaru</h3>
            <p class="text-xs text-slate-400">Daftar artikel terkini yang masuk ke redaksi</p>
        </div>
        <a href="<?= base_url('humas/berita') ?>" class="text-xs font-bold text-blue-700 hover:underline">
            Kelola Semua Berita &rarr;
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                    <th class="py-3 px-5">Judul Berita</th>
                    <th class="py-3 px-4">Kategori</th>
                    <th class="py-3 px-4">Penulis</th>
                    <th class="py-3 px-4">Tanggal</th>
                    <th class="py-3 px-5 text-right">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
                <?php if (!empty($berita_terbaru)) : ?>
                    <?php foreach ($berita_terbaru as $b) : ?>
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-5 font-bold text-slate-800"><?= esc($b['judul']) ?></td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 font-semibold">
                                    <?= esc($b['kategori'] ?: 'Berita Sekolah') ?>
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600"><?= esc($b['penulis'] ?: 'Tim Humas') ?></td>
                            <td class="py-3.5 px-4 text-slate-500"><?= esc($b['tanggal']) ?></td>
                            <td class="py-3.5 px-5 text-right">
                                <span class="px-2.5 py-1 rounded-full font-semibold <?= ($b['status'] ?? '') === 'Publish' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' ?>">
                                    <?= esc($b['status']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="5" class="py-8 text-center text-slate-400">Belum ada berita yang diterbitkan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>