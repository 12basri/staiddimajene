<?= $this->extend('pages/layout/main') ?>

<?= $this->section('content') ?>

<?php
try {
    $db = \Config\Database::connect();

    if (empty($identitas)) {
        $identitas = $profilKampus ?? $profilSekolah ?? ($db->table('profil_kampus')->get()->getRowArray() ?? []);
    }

    // Ambil data fasilitas otomatis jika controller belum mengirim variabel $fasilitas_list / $fasilitasList
    $daftarFasilitas = $fasilitas_list ?? $fasilitasList ?? $fasilitas ?? $db->table('fasilitas')
        ->orderBy('id_fasilitas', 'DESC')
        ->get()
        ->getResultArray();
} catch (\Throwable $e) {
    $identitas       = $identitas ?? [];
    $daftarFasilitas = $fasilitas_list ?? $fasilitasList ?? $fasilitas ?? [];
}

$namaKampus = $identitas['nama_kampus'] ?? $identitas['nama_sekolah'] ?? 'STAI DDI Majene';

// Ekstrak daftar kategori unik untuk tombol filter
$kategoriList = ['Semua'];
foreach ($daftarFasilitas as $item) {
    $kat = trim((string)($item['kategori'] ?? $item['jenis'] ?? ''));
    if ($kat !== '' && !in_array($kat, $kategoriList, true)) {
        $kategoriList[] = $kat;
    }
}
?>

<div x-data="{
    search: '',
    filterKategori: 'Semua',
    previewOpen: false,
    previewImg: '',
    previewTitle: '',
    previewDesc: '',
    matchItem(nama, kategori, keterangan) {
        const q = this.search.toLowerCase().trim();
        const teksMatch = !q ||
            (nama && nama.toLowerCase().includes(q)) ||
            (kategori && kategori.toLowerCase().includes(q)) ||
            (keterangan && keterangan.toLowerCase().includes(q));
        const katMatch = this.filterKategori === 'Semua' || (kategori && kategori === this.filterKategori);
        return teksMatch && katMatch;
    },
    bukaPreview(img, title, desc) {
        this.previewImg = img;
        this.previewTitle = title;
        this.previewDesc = desc;
        this.previewOpen = true;
    }
}" @keydown.escape.window="previewOpen = false" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16 space-y-10">

    <!-- ================= 1. HEADER HALAMAN ================= -->
    <div class="text-center max-w-3xl mx-auto space-y-4">
        <span class="inline-block px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold uppercase tracking-wider">
            Profil Perguruan Tinggi
        </span>

        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
            Sarana &amp; Prasarana Kampus
        </h1>

        <div class="flex items-center justify-center gap-2">
            <span class="w-8 h-[2px] bg-emerald-700 rounded-full"></span>
            <span class="w-2.5 h-2.5 border-2 border-amber-500 rounded-full"></span>
            <span class="w-8 h-[2px] bg-emerald-700 rounded-full"></span>
        </div>

        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Fasilitas ruang perkuliahan, laboratorium praktik program studi, perpustakaan, masjid kampus, dan sarana penunjang Tridharma Perguruan Tinggi di <strong class="text-slate-800"><?= esc($namaKampus) ?></strong>.
        </p>
    </div>

    <!-- ================= 2. FILTER KATEGORI & PENCARIAN ================= -->
    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
        <!-- Tab Filter Kategori -->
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
            <input type="text" x-model="search" placeholder="Cari ruang kuliah / laboratorium..."
                class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:bg-white focus:border-emerald-600 focus:outline-none transition">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
    </div>

    <!-- ================= 3. GRID KARTU SARANA & PRASARANA ================= -->
    <?php if (!empty($daftarFasilitas)) : ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($daftarFasilitas as $row) : ?>
                <?php
                $namaFasilitas = $row['nama_fasilitas'] ?? $row['nama'] ?? 'Fasilitas Kampus';
                $kategori      = $row['kategori'] ?? $row['jenis'] ?? 'Sarana Akademik';
                $jumlah        = $row['jumlah'] ?? $row['kapasitas'] ?? '';
                $kondisi       = $row['kondisi'] ?? 'Baik';
                $keterangan    = strip_tags((string)($row['keterangan'] ?? $row['deskripsi'] ?? 'Fasilitas penunjang kegiatan perkuliahan dan akademik ' . $namaKampus . '.'));
                $fileFoto      = trim((string)($row['gambar'] ?? $row['foto'] ?? ''));

                if ($fileFoto !== '') {
                    if (str_starts_with($fileFoto, 'http://') || str_starts_with($fileFoto, 'https://')) {
                        $urlFoto = $fileFoto;
                    } elseif (is_file(FCPATH . ltrim($fileFoto, '/'))) {
                        $urlFoto = base_url(ltrim($fileFoto, '/'));
                    } else {
                        $urlFoto = base_url('uploads/fasilitas/' . ltrim($fileFoto, '/'));
                    }
                } else {
                    $urlFoto = 'https://placehold.co/800x500/022c22/f59e0b?text=' . urlencode($namaFasilitas);
                }
                ?>
                <div x-show="matchItem(<?= htmlspecialchars(json_encode($namaFasilitas), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($kategori), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($keterangan), ENT_QUOTES, 'UTF-8') ?>)"
                    x-transition
                    class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden hover:shadow-md hover:border-emerald-300 transition group flex flex-col justify-between">

                    <div>
                        <!-- Gambar Fasilitas -->
                        <div class="relative aspect-video bg-emerald-950 overflow-hidden">
                            <img src="<?= esc($urlFoto) ?>"
                                alt="<?= esc($namaFasilitas) ?>"
                                @click="bukaPreview(<?= htmlspecialchars(json_encode($urlFoto), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($namaFasilitas), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($keterangan), ENT_QUOTES, 'UTF-8') ?>)"
                                class="w-full h-full object-cover cursor-pointer group-hover:scale-105 transition duration-500"
                                onerror="this.onerror=null; this.src='https://placehold.co/800x500/022c22/f59e0b?text=Sarana+STAI+DDI+Majene';">

                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/75 via-transparent to-transparent pointer-events-none"></div>

                            <!-- Badge Kategori & Kondisi -->
                            <div class="absolute top-3 left-3 flex items-center gap-1.5">
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-700 text-white text-[10px] font-bold uppercase tracking-wider shadow">
                                    <?= esc($kategori) ?>
                                </span>
                                <?php if (!empty($kondisi)) : ?>
                                    <span class="px-2.5 py-1 rounded-lg bg-emerald-950/80 text-amber-300 text-[10px] font-bold backdrop-blur-sm border border-amber-400/20">
                                        <?= esc($kondisi) ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($jumlah)) : ?>
                                <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-lg bg-amber-500 text-emerald-950 text-[10px] font-extrabold shadow">
                                    <?= esc($jumlah) ?> Unit / Ruang
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- Detail Informasi -->
                        <div class="p-5 space-y-2">
                            <h3 class="font-bold text-slate-800 text-base group-hover:text-emerald-700 transition">
                                <?= esc($namaFasilitas) ?>
                            </h3>
                            <p class="text-xs text-slate-600 leading-relaxed line-clamp-3">
                                <?= esc($keterangan) ?>
                            </p>
                        </div>
                    </div>

                    <!-- Footer Kartu -->
                    <div class="px-5 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[11px] font-medium text-slate-400"><?= esc($namaKampus) ?></span>
                        <button type="button"
                            @click="bukaPreview(<?= htmlspecialchars(json_encode($urlFoto), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($namaFasilitas), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($keterangan), ENT_QUOTES, 'UTF-8') ?>)"
                            class="text-xs font-bold text-emerald-700 hover:text-amber-600 transition">
                            Perbesar Foto &rarr;
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center space-y-3">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z" />
                </svg>
            </div>
            <h2 class="text-lg font-extrabold text-slate-800">Data Sarana &amp; Prasarana Belum Tersedia</h2>
            <p class="text-sm text-slate-500">Informasi fasilitas dan infrastruktur kampus <?= esc($namaKampus) ?> sedang dalam proses pembaruan.</p>
        </div>
    <?php endif; ?>

    <!-- ================= 4. MODAL PREVIEW FOTO FASILITAS ================= -->
    <div x-show="previewOpen" x-cloak @click.self="previewOpen = false" class="fixed inset-0 z-50 bg-emerald-950/90 backdrop-blur-md flex items-center justify-center p-4">
        <button type="button" @click="previewOpen = false" aria-label="Tutup Preview" class="absolute top-5 right-5 p-2.5 rounded-full bg-white/10 hover:bg-amber-500 hover:text-emerald-950 text-white transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <div class="max-w-4xl w-full bg-emerald-950 rounded-3xl overflow-hidden border border-emerald-800/80 shadow-2xl">
            <img :src="previewImg" :alt="previewTitle" class="w-full max-h-[68vh] object-contain bg-black/40">
            <div class="p-5 sm:p-6 text-white space-y-1.5 border-t border-emerald-800/60">
                <h3 class="text-lg font-extrabold text-amber-400" x-text="previewTitle"></h3>
                <p class="text-xs sm:text-sm text-emerald-100/85 leading-relaxed" x-text="previewDesc"></p>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>