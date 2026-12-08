<?= $this->extend('pages/layout/main') ?>

<?= $this->section('content') ?>

<?php
try {
    $db = \Config\Database::connect();

    if (empty($identitas)) {
        $identitas = $profilKampus ?? $profilSekolah ?? ($db->table('profil_kampus')->get()->getRowArray() ?? []);
    }

    // Ambil data dosen & tendik jika belum dikirim dari controller
    if (empty($dosen) && empty($daftar_dosen) && empty($tendik)) {
        $tabelDosen = null;
        foreach (['dosen', 'dosen_tendik', 'pegawai', 'guru'] as $tbl) {
            if ($db->tableExists($tbl)) {
                $tabelDosen = $tbl;
                break;
            }
        }

        if ($tabelDosen !== null) {
            $query = $db->table($tabelDosen);
            if ($db->fieldExists('status', $tabelDosen)) {
                $query->where('status', 'Aktif');
            }
            if ($db->fieldExists('urutan', $tabelDosen)) {
                $query->orderBy('urutan', 'ASC');
            } elseif ($db->fieldExists('nama', $tabelDosen)) {
                $query->orderBy('nama', 'ASC');
            } elseif ($db->fieldExists('nama_dosen', $tabelDosen)) {
                $query->orderBy('nama_dosen', 'ASC');
            }
            $dosen = $query->get()->getResultArray();
        }
    }
} catch (\Throwable $e) {
    $identitas = $identitas ?? [];
    $dosen     = $dosen ?? [];
}

$namaKampus  = $identitas['nama_kampus'] ?? $identitas['nama_sekolah'] ?? 'STAI DDI Majene';
$daftarDosen = $dosen ?? $daftar_dosen ?? $pegawai ?? [];

// Helper resolusi foto dosen/tendik
$getFotoDosen = static function (array $row): string {
    $nama = $row['nama'] ?? $row['nama_dosen'] ?? $row['nama_lengkap'] ?? 'Dosen';
    $file = trim((string)($row['foto'] ?? $row['gambar'] ?? ''));

    if ($file !== '') {
        if (str_starts_with($file, 'http://') || str_starts_with($file, 'https://')) {
            return $file;
        }
        foreach (['', 'uploads/dosen/', 'uploads/pegawai/', 'uploads/guru/', 'uploads/profil/'] as $dir) {
            $path = $dir . ltrim($file, '/');
            if (is_file(FCPATH . $path)) {
                return base_url($path);
            }
        }
        return base_url('uploads/dosen/' . ltrim($file, '/'));
    }

    return 'https://ui-avatars.com/api/?name=' . urlencode($nama) . '&background=022c22&color=f59e0b&size=256&bold=true';
};
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16 space-y-10"
    x-data="{
        search: '',
        kategori: 'semua',
        matches(nama, nidn, jabatan, jenis) {
            const q = this.search.toLowerCase().trim();
            const j = (jenis || '').toLowerCase();
            const matchKat = this.kategori === 'semua'
                || (this.kategori === 'dosen' && !j.includes('tendik') && !j.includes('staf') && !j.includes('administrasi'))
                || (this.kategori === 'tendik' && (j.includes('tendik') || j.includes('staf') || j.includes('administrasi')));
            if (!matchKat) return false;
            if (!q) return true;
            return (nama + ' ' + nidn + ' ' + jabatan).toLowerCase().includes(q);
        }
    }">

    <!-- ================= 1. HEADER HALAMAN ================= -->
    <div class="text-center max-w-3xl mx-auto space-y-4">
        <span class="inline-block px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold uppercase tracking-wider">
            Sumber Daya Manusia
        </span>

        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
            Direktori Dosen &amp; Tendik
        </h1>

        <div class="flex items-center justify-center gap-2">
            <span class="w-8 h-[2px] bg-emerald-700 rounded-full"></span>
            <span class="w-2.5 h-2.5 border-2 border-amber-500 rounded-full"></span>
            <span class="w-8 h-[2px] bg-emerald-700 rounded-full"></span>
        </div>

        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Tenaga pendidik profesional, akademisi, peneliti, serta tenaga kependidikan yang mendukung mutu akademik di <strong class="text-slate-800"><?= esc($namaKampus) ?></strong>.
        </p>
    </div>

    <!-- ================= 2. FILTER & PENCARIAN ================= -->
    <?php if (!empty($daftarDosen) && is_array($daftarDosen)) : ?>
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
            <!-- Tab Filter Kategori -->
            <div class="flex flex-wrap items-center gap-2">
                <button type="button"
                    @click="kategori = 'semua'"
                    :class="kategori === 'semua' ? 'bg-emerald-700 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition">
                    Semua (<?= count($daftarDosen) ?>)
                </button>
                <button type="button"
                    @click="kategori = 'dosen'"
                    :class="kategori === 'dosen' ? 'bg-emerald-700 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition">
                    Dosen
                </button>
                <button type="button"
                    @click="kategori = 'tendik'"
                    :class="kategori === 'tendik' ? 'bg-emerald-700 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition">
                    Tenaga Kependidikan
                </button>
            </div>

            <!-- Input Pencarian -->
            <div class="relative w-full md:w-80">
                <input type="text"
                    x-model="search"
                    placeholder="Cari nama, NIDN, atau bidang ilmu..."
                    class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>

        <!-- ================= 3. GRID KARTU DOSEN & TENDIK ================= -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php foreach ($daftarDosen as $item) : ?>
                <?php
                $nama       = $item['nama'] ?? $item['nama_dosen'] ?? $item['nama_lengkap'] ?? '-';
                $nidn       = $item['nidn'] ?? $item['nuptk'] ?? $item['nip'] ?? '';
                $jabatan    = $item['jabatan'] ?? $item['jabatan_fungsional'] ?? $item['bidang_keahlian'] ?? $item['homebase'] ?? 'Dosen Tetap';
                $pendidikan = $item['pendidikan'] ?? $item['pendidikan_terakhir'] ?? '';
                $prodi      = $item['prodi'] ?? $item['nama_prodi'] ?? $item['homebase'] ?? '';
                $jenis      = $item['kategori'] ?? $item['jenis'] ?? $jabatan;
                $foto       = $getFotoDosen($item);
                ?>
                <div x-show="matches(<?= esc(json_encode($nama), 'attr') ?>, <?= esc(json_encode($nidn), 'attr') ?>, <?= esc(json_encode($jabatan . ' ' . $prodi), 'attr') ?>, <?= esc(json_encode($jenis), 'attr') ?>)"
                    x-transition
                    class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md hover:border-emerald-300 transition text-center flex flex-col justify-between space-y-4">

                    <div class="space-y-4">
                        <div class="w-28 h-28 mx-auto rounded-2xl overflow-hidden border-4 border-emerald-50 shadow-sm bg-emerald-950">
                            <img src="<?= esc($foto) ?>"
                                alt="<?= esc($nama) ?>"
                                class="w-full h-full object-cover object-top"
                                onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=<?= urlencode($nama) ?>&background=022c22&color=f59e0b&size=256';">
                        </div>

                        <div class="space-y-1.5">
                            <span class="inline-block px-2.5 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200/70 text-[10px] font-bold uppercase tracking-wider">
                                <?= esc($jabatan) ?>
                            </span>

                            <h2 class="text-base font-extrabold text-slate-800 leading-snug">
                                <?= esc($nama) ?>
                            </h2>

                            <?php if (!empty($prodi) && $prodi !== $jabatan) : ?>
                                <p class="text-xs text-amber-700 font-semibold">
                                    <?= esc($prodi) ?>
                                </p>
                            <?php endif; ?>

                            <?php if (!empty($pendidikan)) : ?>
                                <p class="text-[11px] text-slate-500">
                                    Pendidikan: <span class="font-medium text-slate-700"><?= esc($pendidikan) ?></span>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 text-[11px] text-slate-500">
                        <?php if (!empty($nidn)) : ?>
                            NIDN/NUPTK: <span class="font-semibold text-slate-700"><?= esc($nidn) ?></span>
                        <?php else : ?>
                            <span class="text-slate-400"><?= esc($namaKampus) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    <?php else : ?>
        <!-- Tampilan Kosong (Empty State) -->
        <div class="bg-white rounded-3xl p-10 sm:p-14 border border-slate-200/80 shadow-sm text-center max-w-2xl mx-auto space-y-4">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <h2 class="text-xl font-extrabold text-slate-800">Data Dosen &amp; Tendik Belum Tersedia</h2>
            <p class="text-sm text-slate-500 leading-relaxed">
                Direktori tenaga pendidik dan tenaga kependidikan <?= esc($namaKampus) ?> sedang dalam tahap pemutakhiran data.
            </p>
            <div class="pt-2">
                <a href="<?= base_url('profil') ?>" class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl transition">
                    <span>Kembali ke Profil Kampus</span>
                </a>
            </div>
        </div>
    <?php endif; ?>

</div>

<?= $this->endSection() ?>