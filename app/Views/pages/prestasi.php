<?= $this->extend('pages/layout/main') ?>

<?= $this->section('content') ?>

<?php
try {
    $db = \Config\Database::connect();

    if (empty($identitas)) {
        $identitas = $profilKampus ?? $profilSekolah ?? ($db->table('profil_kampus')->get()->getRowArray() ?? []);
    }

    // Ambil data prestasi otomatis jika controller belum mengirim variabel $prestasi / $prestasiList
    $daftarPrestasi = $prestasi ?? $prestasi_list ?? $prestasiList ?? $db->table('prestasi')
        ->orderBy('tahun', 'DESC')
        ->orderBy('id_prestasi', 'DESC')
        ->get()
        ->getResultArray();
} catch (\Throwable $e) {
    $identitas      = $identitas ?? [];
    $daftarPrestasi = $prestasi ?? $prestasi_list ?? $prestasiList ?? [];
}

$namaKampus = $identitas['nama_kampus'] ?? $identitas['nama_sekolah'] ?? 'STAI DDI Majene';

// Ekstrak daftar tingkat prestasi unik untuk tab filter
$tingkatList = ['Semua'];
foreach ($daftarPrestasi as $item) {
    $tkt = trim((string)($item['tingkat'] ?? $item['level'] ?? ''));
    if ($tkt !== '' && !in_array($tkt, $tingkatList, true)) {
        $tingkatList[] = $tkt;
    }
}
?>

<div x-data="{
    search: '',
    filterTingkat: 'Semua',
    previewOpen: false,
    previewData: {},
    matchItem(judul, pemenang, tingkat, penyelenggara, tahun) {
        const q = this.search.toLowerCase().trim();
        const teksMatch = !q ||
            (judul && judul.toLowerCase().includes(q)) ||
            (pemenang && pemenang.toLowerCase().includes(q)) ||
            (tingkat && tingkat.toLowerCase().includes(q)) ||
            (penyelenggara && penyelenggara.toLowerCase().includes(q)) ||
            (tahun && String(tahun).includes(q));
        const tktMatch = this.filterTingkat === 'Semua' || (tingkat && tingkat === this.filterTingkat);
        return teksMatch && tktMatch;
    },
    bukaPreview(data) {
        this.previewData = data;
        this.previewOpen = true;
    }
}" @keydown.escape.window="previewOpen = false" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16 space-y-10">

    <!-- ================= 1. HEADER HALAMAN ================= -->
    <div class="text-center max-w-3xl mx-auto space-y-4">
        <span class="inline-block px-3.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-xs font-bold uppercase tracking-wider">
            Rekam Jejak Keunggulan
        </span>

        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
            Prestasi Mahasiswa &amp; Kampus
        </h1>

        <div class="flex items-center justify-center gap-2">
            <span class="w-8 h-[2px] bg-emerald-700 rounded-full"></span>
            <span class="w-2.5 h-2.5 border-2 border-amber-500 rounded-full"></span>
            <span class="w-8 h-[2px] bg-emerald-700 rounded-full"></span>
        </div>

        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Capaian membanggakan mahasiswa, dosen, dan institusi <strong class="text-slate-800"><?= esc($namaKampus) ?></strong> di berbagai kompetisi akademik, karya ilmiah, MTQ, olahraga, dan seni budaya.
        </p>
    </div>

    <!-- ================= 2. FILTER TINGKAT & PENCARIAN ================= -->
    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
        <!-- Tab Filter Tingkat Kejuaraan -->
        <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
            <?php foreach ($tingkatList as $tkt) : ?>
                <button type="button" @click="filterTingkat = <?= htmlspecialchars(json_encode($tkt), ENT_QUOTES, 'UTF-8') ?>"
                    :class="filterTingkat === <?= htmlspecialchars(json_encode($tkt), ENT_QUOTES, 'UTF-8') ?> ? 'bg-emerald-700 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition">
                    <?= esc($tkt) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Input Pencarian -->
        <div class="relative w-full md:w-72">
            <input type="text" x-model="search" placeholder="Cari kompetisi, mahasiswa, atau tahun..."
                class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:bg-white focus:border-emerald-600 focus:outline-none transition">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
    </div>

    <!-- ================= 3. GRID KARTU PRESTASI ================= -->
    <?php if (!empty($daftarPrestasi)) : ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
            <?php foreach ($daftarPrestasi as $row) : ?>
                <?php
                $judulLomba    = $row['judul_prestasi'] ?? $row['nama_lomba'] ?? $row['judul'] ?? 'Prestasi Mahasiswa';
                $peringkat     = $row['peringkat'] ?? $row['juara'] ?? 'Juara';
                $pemenang      = $row['nama_pemenang'] ?? $row['nama_mahasiswa'] ?? $row['nama_siswa'] ?? $row['peraih'] ?? 'Delegasi ' . $namaKampus;
                $tingkat       = $row['tingkat'] ?? $row['level'] ?? 'Kabupaten';
                $tahun         = $row['tahun'] ?? (!empty($row['tanggal']) ? date('Y', strtotime($row['tanggal'])) : date('Y'));
                $penyelenggara = $row['penyelenggara'] ?? '';
                $keterangan    = strip_tags((string)($row['keterangan'] ?? $row['deskripsi'] ?? ''));
                $fileFoto      = trim((string)($row['gambar'] ?? $row['foto'] ?? ''));

                if ($fileFoto !== '') {
                    if (str_starts_with($fileFoto, 'http://') || str_starts_with($fileFoto, 'https://')) {
                        $urlFoto = $fileFoto;
                    } elseif (is_file(FCPATH . ltrim($fileFoto, '/'))) {
                        $urlFoto = base_url(ltrim($fileFoto, '/'));
                    } else {
                        $urlFoto = base_url('uploads/prestasi/' . ltrim($fileFoto, '/'));
                    }
                } else {
                    $urlFoto = 'https://placehold.co/800x500/022c22/f59e0b?text=' . urlencode($peringkat);
                }

                $payloadModal = [
                    'judul'         => $judulLomba,
                    'peringkat'     => $peringkat,
                    'pemenang'      => $pemenang,
                    'tingkat'       => $tingkat,
                    'tahun'         => $tahun,
                    'penyelenggara' => $penyelenggara,
                    'keterangan'    => $keterangan,
                    'foto'          => $urlFoto,
                ];
                ?>
                <article x-show="matchItem(<?= htmlspecialchars(json_encode($judulLomba), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($pemenang), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($tingkat), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($penyelenggara), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($tahun), ENT_QUOTES, 'UTF-8') ?>)"
                    x-transition
                    class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden hover:shadow-md hover:border-amber-400 transition group flex flex-col justify-between">

                    <div>
                        <!-- Foto Dokumentasi Prestasi -->
                        <div class="relative aspect-video bg-emerald-950 overflow-hidden">
                            <img src="<?= esc($urlFoto) ?>"
                                alt="<?= esc($judulLomba) ?>"
                                @click='bukaPreview(<?= htmlspecialchars(json_encode($payloadModal), ENT_QUOTES, 'UTF-8') ?>)'
                                class="w-full h-full object-cover cursor-pointer group-hover:scale-105 transition duration-500"
                                onerror="this.onerror=null; this.src='https://placehold.co/800x500/022c22/f59e0b?text=Prestasi+STAI+DDI+Majene';">

                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/85 via-emerald-950/20 to-transparent pointer-events-none"></div>

                            <!-- Badge Peringkat / Juara (Amber) -->
                            <span class="absolute top-3.5 left-3.5 inline-flex items-center gap-1 px-3 py-1 rounded-xl bg-amber-500 text-emerald-950 text-xs font-black uppercase tracking-wider shadow">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <?= esc($peringkat) ?>
                            </span>

                            <!-- Badge Tingkat & Tahun -->
                            <div class="absolute bottom-3 left-3.5 right-3.5 flex items-center justify-between text-[11px] font-bold">
                                <span class="px-2.5 py-0.5 rounded-lg bg-emerald-700/90 text-white backdrop-blur-sm">
                                    Tingkat <?= esc($tingkat) ?>
                                </span>
                                <span class="px-2.5 py-0.5 rounded-lg bg-emerald-950/85 text-amber-300 border border-amber-400/20">
                                    <?= esc($tahun) ?>
                                </span>
                            </div>
                        </div>

                        <!-- Detail Prestasi -->
                        <div class="p-6 space-y-2.5">
                            <h2 class="text-base sm:text-lg font-extrabold text-slate-800 group-hover:text-emerald-700 transition leading-snug line-clamp-2">
                                <?= esc($judulLomba) ?>
                            </h2>

                            <div class="flex items-center gap-2 text-xs text-slate-600">
                                <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span>Peraih: <strong class="text-slate-800"><?= esc($pemenang) ?></strong></span>
                            </div>

                            <?php if (!empty($penyelenggara)) : ?>
                                <p class="text-[11px] text-slate-400">
                                    Penyelenggara: <span class="text-slate-600 font-medium"><?= esc($penyelenggara) ?></span>
                                </p>
                            <?php endif; ?>

                            <?php if (!empty($keterangan)) : ?>
                                <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed pt-1">
                                    <?= esc($keterangan) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Footer Kartu -->
                    <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[11px] font-semibold text-slate-400"><?= esc($namaKampus) ?></span>
                        <button type="button"
                            @click='bukaPreview(<?= htmlspecialchars(json_encode($payloadModal), ENT_QUOTES, 'UTF-8') ?>)'
                            class="text-xs font-extrabold text-emerald-700 hover:text-amber-600 transition">
                            Lihat Dokumentasi &rarr;
                        </button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center space-y-2">
            <p class="text-sm font-semibold text-slate-600">Data prestasi mahasiswa dan kampus belum tersedia.</p>
            <p class="text-xs text-slate-400">Capaian kompetisi sivitas akademika <?= esc($namaKampus) ?> akan segera diperbarui.</p>
        </div>
    <?php endif; ?>

    <!-- ================= 4. MODAL DETAIL & FOTO DOKUMENTASI PRESTASI ================= -->
    <div x-show="previewOpen" x-cloak @click.self="previewOpen = false" class="fixed inset-0 z-50 bg-emerald-950/90 backdrop-blur-md flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-2xl w-full overflow-hidden shadow-2xl border border-slate-200">
            <div class="relative aspect-video bg-emerald-950">
                <img :src="previewData.foto" :alt="previewData.judul" class="w-full h-full object-contain">
                <button type="button" @click="previewOpen = false" aria-label="Tutup Modal" class="absolute top-4 right-4 p-2 rounded-full bg-emerald-950/80 hover:bg-amber-500 hover:text-emerald-950 text-white transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <span class="absolute bottom-4 left-5 px-3 py-1 rounded-xl bg-amber-500 text-emerald-950 text-xs font-black uppercase tracking-wider" x-text="previewData.peringkat"></span>
            </div>

            <div class="p-6 sm:p-8 space-y-4">
                <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900" x-text="previewData.judul"></h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70 text-xs">
                    <div>
                        <span class="block text-slate-400 font-medium">Peraih Prestasi</span>
                        <span class="font-bold text-slate-800" x-text="previewData.pemenang"></span>
                    </div>
                    <div>
                        <span class="block text-slate-400 font-medium">Tingkat &amp; Tahun</span>
                        <span class="font-bold text-emerald-700" x-text="'Tingkat ' + previewData.tingkat + ' (' + previewData.tahun + ')'"></span>
                    </div>
                    <div>
                        <span class="block text-slate-400 font-medium">Penyelenggara</span>
                        <span class="font-bold text-slate-800" x-text="previewData.penyelenggara || '-'"></span>
                    </div>
                </div>

                <p x-show="previewData.keterangan" class="text-xs sm:text-sm text-slate-600 leading-relaxed" x-text="previewData.keterangan"></p>

                <div class="pt-2 flex justify-end">
                    <button type="button" @click="previewOpen = false" class="px-5 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl transition">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>