<?= $this->extend('pages/layout/main') ?>

<?= $this->section('content') ?>

<?php
$daftarMitra = $mitraList ?? $mitra_list ?? $mitra ?? null;

try {
    $db = \Config\Database::connect();

    if (empty($identitas)) {
        $identitas = $profilKampus ?? $profilSekolah ?? ($db->table('profil_kampus')->get()->getRowArray() ?? []);
    }

    if (!isset($daftarMitra)) {
        $tabelMitra = null;
        foreach (['mitra', 'mitra_kampus', 'mitra_kerjasama', 'mitra_industri'] as $tbl) {
            if ($db->tableExists($tbl)) {
                $tabelMitra = $tbl;
                break;
            }
        }

        if ($tabelMitra !== null) {
            $query = $db->table($tabelMitra);
            if ($db->fieldExists('status', $tabelMitra)) {
                $query->where('status', 'Aktif');
            }
            if ($db->fieldExists('nama_instansi', $tabelMitra)) {
                $query->orderBy('nama_instansi', 'ASC');
            } elseif ($db->fieldExists('nama_mitra', $tabelMitra)) {
                $query->orderBy('nama_mitra', 'ASC');
            } elseif ($db->fieldExists('nama_perusahaan', $tabelMitra)) {
                $query->orderBy('nama_perusahaan', 'ASC');
            }
            $daftarMitra = $query->get()->getResultArray();
        }
    }
} catch (\Throwable $e) {
    $identitas   = $identitas ?? [];
    $daftarMitra = $daftarMitra ?? [];
}

$namaKampus = $identitas['nama_kampus'] ?? $identitas['nama_sekolah'] ?? 'STAI DDI Majene';

// Ekstrak daftar kategori / sektor kemitraan unik untuk tab filter
$bidangList = ['Semua'];
foreach ($daftarMitra as $item) {
    $bid = trim((string)($item['kategori'] ?? $item['bidang_usaha'] ?? $item['sektor'] ?? ''));
    if ($bid !== '' && !in_array($bid, $bidangList, true)) {
        $bidangList[] = $bid;
    }
}
?>

<div x-data="{
    search: <?= htmlspecialchars(json_encode($keyword ?? ''), ENT_QUOTES, 'UTF-8') ?>,
    filterBidang: 'Semua',
    matchMitra(nama, bidang, alamat, kerjasama) {
        const q = this.search.toLowerCase().trim();
        const teksMatch = !q ||
            (nama && nama.toLowerCase().includes(q)) ||
            (bidang && bidang.toLowerCase().includes(q)) ||
            (alamat && alamat.toLowerCase().includes(q)) ||
            (kerjasama && kerjasama.toLowerCase().includes(q));
        const bidMatch = this.filterBidang === 'Semua' || (bidang && bidang === this.filterBidang);
        return teksMatch && bidMatch;
    }
}" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16 space-y-10">

    <!-- ================= 1. HEADER HALAMAN ================= -->
    <div class="text-center max-w-3xl mx-auto space-y-4">
        <span class="inline-block px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold uppercase tracking-wider">
            Jejaring &amp; Kemitraan
        </span>

        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
            Mitra Kerja Sama &amp; Kelembagaan
        </h1>

        <div class="flex items-center justify-center gap-2">
            <span class="w-8 h-[2px] bg-emerald-700 rounded-full"></span>
            <span class="w-2.5 h-2.5 border-2 border-amber-500 rounded-full"></span>
            <span class="w-8 h-[2px] bg-emerald-700 rounded-full"></span>
        </div>

        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Jaringan kemitraan perguruan tinggi, instansi pemerintah, lembaga pendidikan Islam, perbankan syariah, dan dunia usaha yang bersinergi dengan <strong class="text-slate-800"><?= esc($namaKampus) ?></strong> dalam pelaksanaan Tridharma Perguruan Tinggi, PPL/KKN, penelitian, dan pengembangan karier lulusan.
        </p>
    </div>

    <!-- ================= 2. BANNER INFO KERJA SAMA & TRIDHARMA ================= -->
    <div class="bg-gradient-to-r from-emerald-950 via-emerald-900 to-teal-950 rounded-3xl p-6 sm:p-8 text-white shadow-lg border border-emerald-800/60 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
        <div class="lg:col-span-8 space-y-2">
            <span class="inline-block px-3 py-1 rounded-lg bg-amber-500/20 border border-amber-400/30 text-amber-300 text-xs font-bold uppercase tracking-wider">
                Sinergi Tridharma Perguruan Tinggi
            </span>
            <h2 class="text-xl sm:text-2xl font-extrabold">
                Kolaborasi Akademik, Riset &amp; Pengabdian Masyarakat
            </h2>
            <p class="text-xs sm:text-sm text-emerald-100/85 leading-relaxed">
                <?= esc($namaKampus) ?> menjalin nota kesepahaman (MoU) dan perjanjian kerja sama (MoA) untuk mendukung Praktik Pengalaman Lapangan (PPL), Kuliah Kerja Nyata (KKN), publikasi ilmiah, serta penyerapan lulusan di berbagai instansi.
            </p>
        </div>
        <div class="lg:col-span-4 grid grid-cols-2 gap-3 text-center">
            <div class="p-4 rounded-2xl bg-white/5 border border-white/10">
                <span class="block text-2xl font-black text-amber-400"><?= count($daftarMitra) ?>+</span>
                <span class="text-[11px] text-emerald-100/80 font-semibold">Instansi Mitra</span>
            </div>
            <div class="p-4 rounded-2xl bg-white/5 border border-white/10">
                <span class="block text-2xl font-black text-emerald-300">MoU &amp; MoA</span>
                <span class="text-[11px] text-emerald-100/80 font-semibold">Pendidikan, Riset &amp; KKN</span>
            </div>
        </div>
    </div>

    <!-- ================= 3. FILTER SEKTOR KEMITRAAN & PENCARIAN ================= -->
    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
        <!-- Tab Filter Kategori -->
        <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
            <?php foreach ($bidangList as $bid) : ?>
                <button type="button" @click="filterBidang = <?= htmlspecialchars(json_encode($bid), ENT_QUOTES, 'UTF-8') ?>"
                    :class="filterBidang === <?= htmlspecialchars(json_encode($bid), ENT_QUOTES, 'UTF-8') ?> ? 'bg-emerald-700 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition">
                    <?= esc($bid) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Input Pencarian -->
        <div class="relative w-full md:w-72">
            <input type="text" x-model="search" placeholder="Cari nama instansi, lembaga, atau kota..."
                class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:bg-white focus:border-emerald-600 focus:outline-none transition">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
    </div>

    <!-- ================= 4. GRID KARTU MITRA KERJA SAMA ================= -->
    <?php if (!empty($daftarMitra)) : ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($daftarMitra as $row) : ?>
                <?php
                $namaInstansi   = $row['nama_instansi'] ?? $row['nama_mitra'] ?? $row['nama_perusahaan'] ?? 'Mitra Kerja Sama';
                $bidangUsaha    = $row['kategori'] ?? $row['bidang_usaha'] ?? $row['sektor'] ?? 'Lembaga & Instansi';
                $alamat         = $row['alamat'] ?? $row['kota'] ?? 'Sulawesi Barat & Sekitarnya';
                $jenisKerjasama = $row['jenis_kerjasama'] ?? $row['bentuk_kerjasama'] ?? 'Tridharma Perguruan Tinggi, PPL/KKN & Pengembangan SDM';
                $website        = $row['website'] ?? $row['link'] ?? '';
                $logoFile       = trim((string)($row['logo'] ?? $row['gambar'] ?? ''));

                if ($logoFile !== '') {
                    if (str_starts_with($logoFile, 'http://') || str_starts_with($logoFile, 'https://')) {
                        $logoUrl = $logoFile;
                    } elseif (is_file(FCPATH . ltrim($logoFile, '/'))) {
                        $logoUrl = base_url(ltrim($logoFile, '/'));
                    } else {
                        $logoUrl = base_url('uploads/mitra/' . ltrim($logoFile, '/'));
                    }
                } else {
                    $logoUrl = '';
                }
                ?>
                <div x-show="matchMitra(<?= htmlspecialchars(json_encode($namaInstansi), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($bidangUsaha), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($alamat), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($jenisKerjasama), ENT_QUOTES, 'UTF-8') ?>)"
                    x-transition
                    class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 hover:shadow-md hover:border-emerald-300 transition flex flex-col justify-between space-y-5 group">

                    <div class="space-y-4">
                        <!-- Baris Logo & Sektor -->
                        <div class="flex items-center justify-between gap-3">
                            <div class="w-14 h-14 rounded-2xl bg-emerald-50/70 border border-emerald-200/70 flex items-center justify-center p-2 shrink-0 overflow-hidden">
                                <?php if (!empty($logoUrl)) : ?>
                                    <img src="<?= esc($logoUrl) ?>"
                                        alt="<?= esc($namaInstansi) ?>"
                                        class="w-full h-full object-contain"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <span style="display:none" class="w-full h-full items-center justify-center font-black text-emerald-700 text-sm">
                                        <?= strtoupper(substr($namaInstansi, 0, 3)) ?>
                                    </span>
                                <?php else : ?>
                                    <span class="font-black text-emerald-700 text-sm">
                                        <?= strtoupper(substr($namaInstansi, 0, 3)) ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <span class="px-3 py-1 rounded-lg bg-amber-50 border border-amber-200/70 text-amber-800 text-[11px] font-bold">
                                <?= esc($bidangUsaha) ?>
                            </span>
                        </div>

                        <!-- Nama Instansi & Alamat -->
                        <div>
                            <h2 class="text-base sm:text-lg font-extrabold text-slate-800 group-hover:text-emerald-700 transition leading-snug">
                                <?= esc($namaInstansi) ?>
                            </h2>
                            <p class="text-xs text-slate-500 mt-1 flex items-start gap-1.5">
                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span><?= esc($alamat) ?></span>
                            </p>
                        </div>

                        <!-- Bentuk Kerja Sama -->
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 text-xs">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-0.5">Bentuk Kemitraan</span>
                            <span class="font-semibold text-slate-700"><?= esc($jenisKerjasama) ?></span>
                        </div>
                    </div>

                    <!-- Footer Kartu -->
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="inline-flex items-center gap-1.5 text-emerald-700 font-bold text-[11px]">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            Mitra Aktif
                        </span>

                        <?php if (!empty($website)) : ?>
                            <a href="<?= esc($website) ?>" target="_blank" rel="noopener noreferrer" class="font-bold text-emerald-700 hover:text-amber-600 transition">
                                Kunjungi Situs &rarr;
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center space-y-2">
            <p class="text-sm font-semibold text-slate-600">Data mitra kerja sama belum tersedia.</p>
            <p class="text-xs text-slate-400">Daftar instansi dan lembaga mitra <?= esc($namaKampus) ?> sedang dalam tahap pemutakhiran.</p>
        </div>
    <?php endif; ?>

</div>

<?= $this->endSection() ?>