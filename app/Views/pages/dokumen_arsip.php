<?= $this->extend('pages/layout/main') ?>

<?= $this->section('content') ?>

<?php
try {
    $db = \Config\Database::connect();

    if (empty($identitas)) {
        $identitas = $profilKampus ?? $profilSekolah ?? ($db->table('profil_kampus')->get()->getRowArray() ?? []);
    }

    // Fallback otomatis apabila variabel $dokumen belum dikirim oleh controller
    if (!isset($dokumen)) {
        $q        = trim((string)($_GET['q'] ?? ''));
        $kategori = trim((string)($_GET['kategori'] ?? ''));

        $tabelDok = null;
        foreach (['dokumen', 'dokumen_arsip', 'arsip'] as $tbl) {
            if ($db->tableExists($tbl)) {
                $tabelDok = $tbl;
                break;
            }
        }

        if ($tabelDok !== null) {
            $builder = $db->table($tabelDok);
            if ($q !== '') {
                $builder->groupStart()
                    ->like('judul', $q)
                    ->orLike('nomor_dokumen', $q)
                    ->orLike('deskripsi', $q)
                    ->groupEnd();
                $keyword = $q;
            }
            if ($kategori !== '') {
                $builder->where('kategori', $kategori);
                $filterKategori = $kategori;
            }
            if ($db->fieldExists('tanggal_upload', $tabelDok)) {
                $builder->orderBy('tanggal_upload', 'DESC');
            } elseif ($db->fieldExists('tanggal', $tabelDok)) {
                $builder->orderBy('tanggal', 'DESC');
            }
            $dokumen = $builder->get()->getResultArray();
        }
    }
} catch (\Throwable $e) {
    $identitas = $identitas ?? [];
    $dokumen   = $dokumen ?? [];
}

$namaKampus = $identitas['nama_kampus'] ?? $identitas['nama_sekolah'] ?? 'STAI DDI Majene';
$uri        = service('uri');
$seg1       = $uri->getTotalSegments() >= 1 ? $uri->getSegment(1) : 'dokumen';
$formAction = base_url($seg1 === 'dokumen-arsip' ? 'dokumen-arsip' : 'dokumen');
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16 space-y-10">

    <!-- ================= 1. HEADER HALAMAN ================= -->
    <div class="text-center max-w-3xl mx-auto space-y-4">
        <span class="inline-block px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold uppercase tracking-wider">
            Pusat Unduhan
        </span>

        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
            Dokumen &amp; Arsip Kampus
        </h1>

        <div class="flex items-center justify-center gap-2">
            <span class="w-8 h-[2px] bg-emerald-700 rounded-full"></span>
            <span class="w-2.5 h-2.5 border-2 border-amber-500 rounded-full"></span>
            <span class="w-8 h-[2px] bg-emerald-700 rounded-full"></span>
        </div>

        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Layanan pengunduhan Surat Keputusan (SK), pedoman akademik, kalender akademik, borang akreditasi, formulir mahasiswa, serta arsip resmi <strong class="text-slate-800"><?= esc($namaKampus) ?></strong>.
        </p>
    </div>

    <!-- ================= 2. FILTER & SEARCH BAR ================= -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200/80 p-5 sm:p-6">
        <form method="GET" action="<?= esc($formAction) ?>" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">

            <!-- Input Cari -->
            <div class="md:col-span-5">
                <div class="relative">
                    <input type="text"
                        name="q"
                        class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white text-sm text-slate-700 transition"
                        placeholder="Cari judul atau nomor dokumen..."
                        value="<?= esc($keyword ?? $_GET['q'] ?? '') ?>">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Dropdown Kategori -->
            <div class="md:col-span-4">
                <?php $selectedKat = $filterKategori ?? $_GET['kategori'] ?? ''; ?>
                <select name="kategori" class="w-full py-2.5 px-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white text-sm text-slate-700 transition">
                    <option value="">-- Semua Kategori Dokumen --</option>
                    <option value="SK & Peraturan" <?= $selectedKat === 'SK & Peraturan' ? 'selected' : '' ?>>SK &amp; Peraturan</option>
                    <option value="Pedoman Akademik" <?= $selectedKat === 'Pedoman Akademik' ? 'selected' : '' ?>>Pedoman &amp; Kalender Akademik</option>
                    <option value="Surat Edaran" <?= $selectedKat === 'Surat Edaran' ? 'selected' : '' ?>>Surat Edaran</option>
                    <option value="Panduan & Laporan" <?= $selectedKat === 'Panduan & Laporan' ? 'selected' : '' ?>>Panduan, Mutu &amp; Laporan</option>
                    <option value="Formulir" <?= $selectedKat === 'Formulir' ? 'selected' : '' ?>>Formulir Akademik / PMB</option>
                </select>
            </div>

            <!-- Tombol Aksi -->
            <div class="md:col-span-3 flex gap-2">
                <button type="submit" class="flex-1 bg-emerald-700 hover:bg-emerald-800 text-white font-bold py-2.5 px-4 rounded-xl text-sm transition flex items-center justify-center gap-2 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <span>Cari</span>
                </button>
                <?php if (!empty($keyword ?? $_GET['q'] ?? '') || !empty($selectedKat)) : ?>
                    <a href="<?= esc($formAction) ?>" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold py-2.5 px-4 rounded-xl text-sm transition text-center">
                        Reset
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- ================= 3. TABEL DOKUMEN & ARSIP ================= -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-emerald-950 text-emerald-100 text-xs font-bold uppercase tracking-wider">
                        <th class="py-4 px-5 text-center w-14">No</th>
                        <th class="py-4 px-5">Judul / Nama Dokumen</th>
                        <th class="py-4 px-5">Nomor Dokumen</th>
                        <th class="py-4 px-5">Kategori</th>
                        <th class="py-4 px-5 text-center">Tanggal</th>
                        <th class="py-4 px-5 text-center w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <?php if (!empty($dokumen) && is_array($dokumen)) : ?>
                        <?php $no = 1;
                        foreach ($dokumen as $row) : ?>
                            <?php
                            $fileDok = trim((string)($row['nama_file'] ?? $row['file'] ?? $row['lampiran'] ?? ''));
                            if ($fileDok !== '') {
                                if (str_starts_with($fileDok, 'http://') || str_starts_with($fileDok, 'https://')) {
                                    $urlDok = $fileDok;
                                } elseif (is_file(FCPATH . ltrim($fileDok, '/'))) {
                                    $urlDok = base_url(ltrim($fileDok, '/'));
                                } else {
                                    $urlDok = base_url('uploads/dokumen/' . ltrim($fileDok, '/'));
                                }
                            } else {
                                $urlDok = '';
                            }
                            $tglUpload = $row['tanggal_upload'] ?? $row['tanggal'] ?? '';
                            ?>
                            <tr class="hover:bg-emerald-50/40 transition">
                                <td class="py-4 px-5 text-center font-semibold text-slate-400"><?= $no++ ?></td>
                                <td class="py-4 px-5">
                                    <div class="font-bold text-slate-800"><?= esc($row['judul'] ?? 'Tanpa Judul') ?></div>
                                    <?php if (!empty($row['deskripsi'])) : ?>
                                        <p class="text-xs text-slate-500 mt-1 line-clamp-2"><?= esc(strip_tags($row['deskripsi'])) ?></p>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 px-5">
                                    <span class="inline-block px-2.5 py-1 text-xs font-mono bg-slate-100 text-slate-700 rounded-lg border border-slate-200/80">
                                        <?= esc($row['nomor_dokumen'] ?? '-') ?>
                                    </span>
                                </td>
                                <td class="py-4 px-5">
                                    <span class="inline-block px-3 py-1 text-xs font-bold bg-emerald-50 text-emerald-700 rounded-full border border-emerald-200/70">
                                        <?= esc($row['kategori'] ?? 'Arsip Umum') ?>
                                    </span>
                                </td>
                                <td class="py-4 px-5 text-center text-xs font-medium text-slate-500">
                                    <?= !empty($tglUpload) ? date('d/m/Y', strtotime($tglUpload)) : '-' ?>
                                </td>
                                <td class="py-4 px-5 text-center">
                                    <?php if ($urlDok !== '') : ?>
                                        <a href="<?= esc($urlDok) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-amber-500 hover:bg-amber-400 text-emerald-950 font-extrabold text-xs rounded-xl shadow-sm transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                            </svg>
                                            <span>Unduh</span>
                                        </a>
                                    <?php else : ?>
                                        <span class="inline-block px-3 py-1.5 bg-slate-100 text-slate-400 font-medium text-xs rounded-xl cursor-not-allowed">
                                            Tidak ada file
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" class="py-12 px-5 text-center text-slate-500 text-sm">
                                Tidak ada dokumen atau arsip kampus yang ditemukan.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if (isset($pager)) : ?>
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200/80 flex justify-end">
                <?= $pager->links('dokumen', 'default_full') ?>
            </div>
        <?php endif; ?>
    </div>

</div>

<?= $this->endSection() ?>