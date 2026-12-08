<?= $this->extend('pages/layout/main') ?>

<?= $this->section('content') ?>

<?php
try {
    $db = \Config\Database::connect();

    if (empty($identitas)) {
        $identitas = $profilKampus ?? $profilSekolah ?? ($db->table('profil_kampus')->get()->getRowArray() ?? []);
    }

    // Ambil data lembaga/unit dari database jika belum dikirim controller
    if (empty($lembaga) && empty($daftar_lembaga) && empty($unit)) {
        $tabelLembaga = null;
        foreach (['lembaga', 'lembaga_kampus', 'unit_kampus', 'unit'] as $tbl) {
            if ($db->tableExists($tbl)) {
                $tabelLembaga = $tbl;
                break;
            }
        }

        if ($tabelLembaga !== null) {
            $query = $db->table($tabelLembaga);
            if ($db->fieldExists('status', $tabelLembaga)) {
                $query->where('status', 'Aktif');
            }
            if ($db->fieldExists('urutan', $tabelLembaga)) {
                $query->orderBy('urutan', 'ASC');
            } elseif ($db->fieldExists('nama_lembaga', $tabelLembaga)) {
                $query->orderBy('nama_lembaga', 'ASC');
            } elseif ($db->fieldExists('nama', $tabelLembaga)) {
                $query->orderBy('nama', 'ASC');
            }
            $lembaga = $query->get()->getResultArray();
        }
    }
} catch (\Throwable $e) {
    $identitas = $identitas ?? [];
    $lembaga   = $lembaga ?? [];
}

$namaKampus    = $identitas['nama_kampus'] ?? $identitas['nama_sekolah'] ?? 'STAI DDI Majene';
$daftarLembaga = $lembaga ?? $daftar_lembaga ?? $unit ?? [];

// Helper resolusi gambar/logo lembaga
$getGambarLembaga = static function (array $row): string {
    $file = trim((string)($row['gambar'] ?? $row['logo'] ?? $row['foto'] ?? ''));

    if ($file !== '') {
        if (str_starts_with($file, 'http://') || str_starts_with($file, 'https://')) {
            return $file;
        }
        foreach (['', 'uploads/lembaga/', 'uploads/unit/', 'uploads/profil/'] as $dir) {
            $path = $dir . ltrim($file, '/');
            if (is_file(FCPATH . $path)) {
                return base_url($path);
            }
        }
        return base_url('uploads/lembaga/' . ltrim($file, '/'));
    }

    return '';
};
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16 space-y-10"
    x-data="{ modalOpen: false, activeTitle: '', activeSub: '', activeDesc: '', activeKetua: '', activeImg: '' }">

    <!-- ================= 1. HEADER HALAMAN ================= -->
    <div class="text-center max-w-3xl mx-auto space-y-4">
        <span class="inline-block px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold uppercase tracking-wider">
            Kelembagaan &amp; Unit Kerja
        </span>

        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
            Lembaga &amp; Unit Pelaksana
        </h1>

        <div class="flex items-center justify-center gap-2">
            <span class="w-8 h-[2px] bg-emerald-700 rounded-full"></span>
            <span class="w-2.5 h-2.5 border-2 border-amber-500 rounded-full"></span>
            <span class="w-8 h-[2px] bg-emerald-700 rounded-full"></span>
        </div>

        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Unsur pelaksana akademik, penjaminan mutu internal, penelitian, pengabdian kepada masyarakat, serta unit penunjang di lingkungan <strong class="text-slate-800"><?= esc($namaKampus) ?></strong>.
        </p>
    </div>

    <!-- ================= 2. DAFTAR LEMBAGA & UNIT ================= -->
    <?php if (!empty($daftarLembaga) && is_array($daftarLembaga)) : ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($daftarLembaga as $item) : ?>
                <?php
                $nama      = $item['nama_lembaga'] ?? $item['nama_unit'] ?? $item['nama'] ?? 'Lembaga Kampus';
                $singkatan = $item['singkatan'] ?? $item['kode'] ?? '';
                $ketua     = $item['ketua'] ?? $item['kepala'] ?? $item['pimpinan'] ?? '';
                $deskripsi = $item['deskripsi'] ?? $item['tugas_pokok'] ?? $item['keterangan'] ?? '';
                $cleanDesc = trim(strip_tags($deskripsi));
                $gambar    = $getGambarLembaga($item);
                ?>
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-lg hover:border-emerald-300 transition overflow-hidden flex flex-col justify-between group">
                    <div>
                        <!-- Header / Banner Kartu -->
                        <?php if ($gambar !== '') : ?>
                            <div class="h-44 w-full bg-emerald-950 overflow-hidden relative">
                                <img src="<?= esc($gambar) ?>"
                                    alt="<?= esc($nama) ?>"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                    onerror="this.parentElement.style.display='none';">
                                <?php if (!empty($singkatan)) : ?>
                                    <span class="absolute top-3 left-3 px-3 py-1 rounded-lg bg-amber-500 text-emerald-950 text-[11px] font-extrabold uppercase tracking-wider shadow">
                                        <?= esc($singkatan) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        <?php else : ?>
                            <div class="p-6 pb-0 flex items-center justify-between">
                                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 border border-emerald-200/70 flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <?php if (!empty($singkatan)) : ?>
                                    <span class="px-3 py-1 rounded-lg bg-amber-50 text-amber-800 border border-amber-200/80 text-xs font-extrabold uppercase tracking-wider">
                                        <?= esc($singkatan) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Isi Konten -->
                        <div class="p-6 space-y-3">
                            <h2 class="text-lg font-extrabold text-slate-800 group-hover:text-emerald-700 transition leading-snug">
                                <?= esc($nama) ?>
                            </h2>

                            <?php if (!empty($ketua)) : ?>
                                <div class="flex items-center gap-2 text-xs text-slate-600 bg-slate-50 px-3 py-2 rounded-xl border border-slate-100">
                                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <span>Ketua/Kepala: <strong class="text-slate-800"><?= esc($ketua) ?></strong></span>
                                </div>
                            <?php endif; ?>

                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed line-clamp-3">
                                <?= !empty($cleanDesc) ? esc($cleanDesc) : 'Unit pelaksana dan penunjang penyelenggaraan Tridharma Perguruan Tinggi di lingkungan ' . esc($namaKampus) . '.' ?>
                            </p>
                        </div>
                    </div>

                    <!-- Footer Kartu -->
                    <div class="px-6 pb-6 pt-2">
                        <button type="button"
                            @click="
                                activeTitle = <?= esc(json_encode($nama), 'attr') ?>;
                                activeSub = <?= esc(json_encode($singkatan), 'attr') ?>;
                                activeKetua = <?= esc(json_encode($ketua), 'attr') ?>;
                                activeDesc = <?= esc(json_encode($cleanDesc !== '' ? $cleanDesc : 'Unit pelaksana dan penunjang penyelenggaraan Tridharma Perguruan Tinggi di lingkungan ' . $namaKampus . '.'), 'attr') ?>;
                                activeImg = <?= esc(json_encode($gambar), 'attr') ?>;
                                modalOpen = true;
                            "
                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-emerald-50 hover:bg-emerald-700 text-emerald-800 hover:text-white text-xs font-bold rounded-xl border border-emerald-200/80 hover:border-emerald-700 transition">
                            <span>Detail Tugas &amp; Fungsi</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    <?php else : ?>
        <!-- Tampilan Default Lembaga Utama Kampus jika tabel database masih kosong -->
        <?php
        $defaultLembaga = [
            [
                'singkatan' => 'LPM',
                'nama'      => 'Lembaga Penjaminan Mutu',
                'deskripsi' => 'Bertanggung jawab merencanakan, menerapkan, mengendalikan, dan mengembangkan Sistem Penjaminan Mutu Internal (SPMI) serta pendampingan akreditasi institusi dan program studi.',
            ],
            [
                'singkatan' => 'LPPM',
                'nama'      => 'Lembaga Penelitian dan Pengabdian kepada Masyarakat',
                'deskripsi' => 'Mengoordinasikan, memantau, dan menilai pelaksanaan kegiatan penelitian dosen/mahasiswa, publikasi jurnal ilmiah, serta pengabdian kepada masyarakat (KKN dan pembinaan umat).',
            ],
            [
                'singkatan' => 'PERPUSTAKAAN',
                'nama'      => 'Unit Pelaksana Teknis (UPT) Perpustakaan',
                'deskripsi' => 'Menyediakan layanan bahan pustaka keislaman, literatur akademik, repositori karya ilmiah mahasiswa, serta akses sumber referensi digital untuk sivitas akademika.',
            ],
            [
                'singkatan' => 'PTIPD',
                'nama'      => 'Pusat Teknologi Informasi dan Pangkalan Data',
                'deskripsi' => 'Mengelola infrastruktur jaringan kampus, sistem informasi akademik (SIAKAD), portal resmi kampus, serta pelaporan Pangkalan Data Pendidikan Tinggi (PDDikti).',
            ],
        ];
        ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <?php foreach ($defaultLembaga as $def) : ?>
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm hover:shadow-md hover:border-emerald-300 transition space-y-4">
                    <div class="flex items-center justify-between gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 border border-emerald-200/70 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <span class="px-3 py-1 rounded-lg bg-amber-50 text-amber-800 border border-amber-200/80 text-xs font-extrabold uppercase tracking-wider">
                            <?= esc($def['singkatan']) ?>
                        </span>
                    </div>
                    <h2 class="text-lg sm:text-xl font-extrabold text-slate-800">
                        <?= esc($def['nama']) ?>
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        <?= esc($def['deskripsi']) ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- ================= 3. MODAL DETAIL LEMBAGA ================= -->
    <div x-show="modalOpen"
        x-cloak
        @keydown.escape.window="modalOpen = false"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-emerald-950/80 backdrop-blur-sm">
        <div @click.away="modalOpen = false"
            class="bg-white rounded-3xl max-w-xl w-full overflow-hidden shadow-2xl border border-slate-200">
            <template x-if="activeImg">
                <div class="h-48 w-full bg-emerald-950 overflow-hidden">
                    <img :src="activeImg" :alt="activeTitle" class="w-full h-full object-cover">
                </div>
            </template>

            <div class="p-6 sm:p-8 space-y-4">
                <div class="flex items-start justify-between gap-4">
                    <div class="space-y-1.5">
                        <span x-show="activeSub" x-text="activeSub" class="inline-block px-3 py-0.5 rounded-md bg-amber-100 text-amber-800 text-[11px] font-extrabold uppercase tracking-wider"></span>
                        <h3 x-text="activeTitle" class="text-xl font-extrabold text-slate-900"></h3>
                    </div>
                    <button type="button" @click="modalOpen = false" class="p-2 rounded-xl text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div x-show="activeKetua" class="text-xs text-slate-600 bg-emerald-50/70 px-3.5 py-2.5 rounded-xl border border-emerald-200/70">
                    Ketua / Kepala Unit: <strong class="text-emerald-900" x-text="activeKetua"></strong>
                </div>

                <p x-text="activeDesc" class="text-sm text-slate-600 leading-relaxed whitespace-pre-line"></p>

                <div class="pt-3 flex justify-end">
                    <button type="button" @click="modalOpen = false" class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl transition">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>