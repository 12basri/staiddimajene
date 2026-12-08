<?= $this->extend('pages/layout/main') ?>

<?= $this->section('content') ?>

<?php
try {
    $db = \Config\Database::connect();

    if (empty($identitas)) {
        $identitas = $profilKampus ?? $profilSekolah ?? ($db->table('profil_kampus')->get()->getRowArray() ?? []);
    }

    // Fallback pengambilan data detail prodi dari segmen URL jika belum dikirim oleh controller
    if (empty($prodi) && empty($detail_prodi) && empty($detail)) {
        $uri  = service('uri');
        $slug = $uri->getTotalSegments() >= 2 ? $uri->getSegment(2) : '';

        if ($slug !== '' && $db->tableExists('program_studi')) {
            $builder = $db->table('program_studi');
            if (is_numeric($slug)) {
                $prodi = $builder->where('id_prodi', $slug)->get()->getRowArray();
            } else {
                $prodi = $builder->where('slug', $slug)->get()->getRowArray();
            }
        }
    }

    // Ambil daftar prodi lain untuk navigasi samping
    if (empty($prodi_lain) && empty($list_prodi) && $db->tableExists('program_studi')) {
        $qLain = $db->table('program_studi');
        if ($db->fieldExists('status', 'program_studi')) {
            $qLain->where('status', 'Aktif');
        }
        $list_prodi = $qLain->orderBy('nama_prodi', 'ASC')->get()->getResultArray();
    }
} catch (\Throwable $e) {
    $identitas  = $identitas ?? [];
    $prodi      = $prodi ?? [];
    $list_prodi = $list_prodi ?? [];
}

$namaKampus = $identitas['nama_kampus'] ?? $identitas['nama_sekolah'] ?? 'STAI DDI Majene';
$dataProdi  = $prodi ?? $detail_prodi ?? $detail ?? [];
$prodiLain  = $prodi_lain ?? $list_prodi ?? [];

$namaProdi  = $dataProdi['nama_prodi'] ?? $dataProdi['nama'] ?? 'Program Studi';
$kodeProdi  = $dataProdi['kode_prodi'] ?? $dataProdi['kode'] ?? '';
$jenjang    = $dataProdi['jenjang'] ?? 'Sarjana (S1)';
$akreditasi = $dataProdi['akreditasi'] ?? 'Terakreditasi BAN-PT';
$gelar      = $dataProdi['gelar'] ?? $dataProdi['gelar_lulusan'] ?? '';
$kaprodi    = $dataProdi['kaprodi'] ?? $dataProdi['ketua_prodi'] ?? '';
$visiProdi  = $dataProdi['visi'] ?? $dataProdi['visi_prodi'] ?? '';
$misiProdi  = $dataProdi['misi'] ?? $dataProdi['misi_prodi'] ?? '';
$deskripsi  = $dataProdi['deskripsi'] ?? $dataProdi['profil'] ?? $dataProdi['keterangan'] ?? '';
$prospek    = $dataProdi['prospek_kerja'] ?? $dataProdi['prospek_karir'] ?? $dataProdi['peluang_kerja'] ?? '';

// Deteksi path gambar prodi
$fileGambar = trim((string)($dataProdi['gambar'] ?? $dataProdi['foto'] ?? $dataProdi['banner'] ?? ''));
if ($fileGambar !== '') {
    if (str_starts_with($fileGambar, 'http://') || str_starts_with($fileGambar, 'https://')) {
        $urlGambar = $fileGambar;
    } elseif (is_file(FCPATH . ltrim($fileGambar, '/'))) {
        $urlGambar = base_url(ltrim($fileGambar, '/'));
    } elseif (is_file(FCPATH . 'uploads/prodi/' . $fileGambar)) {
        $urlGambar = base_url('uploads/prodi/' . $fileGambar);
    } elseif (is_file(FCPATH . 'uploads/jurusan/' . $fileGambar)) {
        $urlGambar = base_url('uploads/jurusan/' . $fileGambar);
    } else {
        $urlGambar = base_url('uploads/prodi/' . $fileGambar);
    }
} else {
    $urlGambar = 'https://placehold.co/1200x500/022c22/f59e0b?text=' . urlencode($namaProdi);
}
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-16 space-y-8">

    <!-- ================= 1. BREADCRUMB NAVIGASI ================= -->
    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-medium text-slate-500">
        <a href="<?= base_url('/') ?>" class="hover:text-emerald-700 transition">Beranda</a>
        <span>/</span>
        <a href="<?= base_url('prodi') ?>" class="hover:text-emerald-700 transition">Program Studi</a>
        <span>/</span>
        <span class="font-bold text-emerald-700"><?= esc($namaProdi) ?></span>
    </nav>

    <?php if (!empty($dataProdi)) : ?>

        <!-- ================= 2. HERO BANNER PROGRAM STUDI ================= -->
        <div class="relative overflow-hidden rounded-3xl bg-emerald-950 border border-emerald-800/60 shadow-xl">
            <div class="h-[260px] sm:h-[340px] lg:h-[380px] w-full relative">
                <img src="<?= esc($urlGambar) ?>"
                    alt="<?= esc($namaProdi) ?>"
                    class="w-full h-full object-cover opacity-55"
                    onerror="this.onerror=null; this.src='https://placehold.co/1200x500/022c22/f59e0b?text=<?= urlencode($namaProdi) ?>';">

                <div class="absolute inset-0 bg-gradient-to-t from-emerald-950 via-emerald-950/65 to-emerald-950/20"></div>

                <div class="absolute inset-0 flex items-end p-6 sm:p-10 lg:p-12">
                    <div class="max-w-4xl space-y-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-3 py-1 rounded-lg bg-amber-500 text-emerald-950 text-xs font-extrabold uppercase tracking-wider shadow-sm">
                                <?= esc($jenjang) ?>
                            </span>
                            <?php if (!empty($akreditasi)) : ?>
                                <span class="px-3 py-1 rounded-lg bg-emerald-900/90 border border-emerald-700 text-emerald-100 text-xs font-bold">
                                    Akreditasi: <?= esc($akreditasi) ?>
                                </span>
                            <?php endif; ?>
                            <?php if (!empty($kodeProdi)) : ?>
                                <span class="px-3 py-1 rounded-lg bg-white/10 backdrop-blur-sm text-white text-xs font-semibold">
                                    Kode Prodi: <?= esc($kodeProdi) ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight drop-shadow">
                            <?= esc($namaProdi) ?>
                        </h1>

                        <p class="text-xs sm:text-sm text-emerald-100/85">
                            Fakultas / Sekolah Tinggi Agama Islam Darud Da'wah Wal-Irsyad (<?= esc($namaKampus) ?>)
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= 3. KONTEN UTAMA & SIDEBAR INFORMASI ================= -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- KOLOM KIRI (8 KOLOM): DESKRIPSI, VISI-MISI & PROSPEK KARIR -->
            <div class="lg:col-span-8 space-y-8">

                <!-- Kartu Profil & Deskripsi Program Studi -->
                <div class="bg-white p-6 sm:p-8 lg:p-10 rounded-3xl border border-slate-200/80 shadow-sm space-y-5">
                    <div class="flex items-center gap-3.5 border-b border-slate-100 pb-4">
                        <div class="p-3 bg-emerald-50 text-emerald-700 rounded-2xl shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-800">Profil Program Studi</h2>
                            <p class="text-xs text-slate-500">Gambaran keilmuan dan capaian pembelajaran lulusan</p>
                        </div>
                    </div>

                    <div class="prose prose-slate max-w-none text-slate-600 text-sm sm:text-base leading-relaxed space-y-4 text-justify">
                        <?php if (!empty($deskripsi)) : ?>
                            <?php if (strip_tags($deskripsi) === $deskripsi) : ?>
                                <?php foreach (preg_split('/\r\n|\r|\n/', trim($deskripsi)) as $p) : ?>
                                    <?php if (trim($p) !== '') : ?>
                                        <p><?= esc(trim($p)) ?></p>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <?= $deskripsi ?>
                            <?php endif; ?>
                        <?php else : ?>
                            <p>
                                Program Studi <strong><?= esc($namaProdi) ?></strong> merupakan salah satu program studi unggulan di lingkungan <strong><?= esc($namaKampus) ?></strong> yang menyelenggarakan pendidikan akademik jenjang <?= esc($jenjang) ?> dengan memadukan penguasaan keilmuan bidang studi, metodologi penelitian, dan nilai-nilai keislaman DDI.
                            </p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Kartu Visi & Misi Program Studi (jika tersedia di database) -->
                <?php if (!empty($visiProdi) || !empty($misiProdi)) : ?>
                    <div class="bg-white p-6 sm:p-8 lg:p-10 rounded-3xl border border-slate-200/80 shadow-sm space-y-6">
                        <div class="flex items-center gap-3.5 border-b border-slate-100 pb-4">
                            <div class="p-3 bg-amber-50 text-amber-600 rounded-2xl shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-800">Visi &amp; Misi Program Studi</h2>
                                <p class="text-xs text-slate-500">Arah pengembangan keilmuan <?= esc($namaProdi) ?></p>
                            </div>
                        </div>

                        <?php if (!empty($visiProdi)) : ?>
                            <div class="p-5 rounded-2xl bg-emerald-50/80 border border-emerald-200/70 space-y-1.5">
                                <span class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-700">Visi Program Studi</span>
                                <p class="text-sm sm:text-base font-bold text-emerald-950 italic leading-relaxed">
                                    "<?= esc(trim(strip_tags($visiProdi))) ?>"
                                </p>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($misiProdi)) : ?>
                            <div class="space-y-3">
                                <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Misi Program Studi</span>
                                <?php
                                $rawMisi   = str_replace(['</li>', '</p>', '<br>', '<br/>', '<br />'], "\n", $misiProdi);
                                $misiItems = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', strip_tags($rawMisi))));
                                ?>
                                <ul class="space-y-2.5 text-sm text-slate-600">
                                    <?php $no = 1;
                                    foreach ($misiItems as $mItem) : ?>
                                        <?php $teks = trim(preg_replace('/^\d+[\.\)]\s*/', '', $mItem)); ?>
                                        <?php if ($teks !== '') : ?>
                                            <li class="flex items-start gap-3">
                                                <span class="w-6 h-6 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200/70 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">
                                                    <?= $no++ ?>
                                                </span>
                                                <span><?= esc($teks) ?></span>
                                            </li>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <!-- Kartu Prospek Lulusan / Karir -->
                <?php if (!empty($prospek)) : ?>
                    <div class="bg-white p-6 sm:p-8 lg:p-10 rounded-3xl border border-slate-200/80 shadow-sm space-y-5">
                        <div class="flex items-center gap-3.5 border-b border-slate-100 pb-4">
                            <div class="p-3 bg-teal-50 text-teal-700 rounded-2xl shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-800">Profil &amp; Prospek Lulusan</h2>
                                <p class="text-xs text-slate-500">Peluang karir dan bidang profesi bagi alumni</p>
                            </div>
                        </div>

                        <?php
                        $rawProspek   = str_replace(['</li>', '</p>', '<br>', '<br/>', '<br />'], "\n", $prospek);
                        $prospekItems = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', strip_tags($rawProspek))));
                        ?>
                        <?php if (count($prospekItems) > 1) : ?>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <?php foreach ($prospekItems as $pItem) : ?>
                                    <?php $teksP = trim(preg_replace('/^[\-\*\d\.\)]+\s*/', '', $pItem)); ?>
                                    <?php if ($teksP !== '') : ?>
                                        <div class="flex items-center gap-2.5 p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70 text-xs sm:text-sm font-semibold text-slate-700">
                                            <span class="w-2 h-2 rounded-full bg-amber-500 shrink-0"></span>
                                            <span><?= esc($teksP) ?></span>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        <?php else : ?>
                            <p class="text-sm sm:text-base text-slate-600 leading-relaxed"><?= nl2br(esc(trim(strip_tags($prospek)))) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            </div>

            <!-- KOLOM KANAN (4 KOLOM): RINGKASAN PRODI, CTA PMB & PRODI LAINNYA -->
            <aside class="lg:col-span-4 space-y-6">

                <!-- Kartu Informasi Singkat Program Studi -->
                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-5">
                    <h3 class="text-base font-extrabold text-slate-800 border-b border-slate-100 pb-3">
                        Informasi Program Studi
                    </h3>

                    <div class="space-y-3 text-xs">
                        <div class="flex items-center justify-between py-1.5 border-b border-slate-100">
                            <span class="text-slate-400">Jenjang Pendidikan</span>
                            <span class="font-bold text-slate-800"><?= esc($jenjang) ?></span>
                        </div>
                        <?php if (!empty($kodeProdi)) : ?>
                            <div class="flex items-center justify-between py-1.5 border-b border-slate-100">
                                <span class="text-slate-400">Kode Program Studi</span>
                                <span class="font-bold text-slate-800"><?= esc($kodeProdi) ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="flex items-center justify-between py-1.5 border-b border-slate-100">
                            <span class="text-slate-400">Status Akreditasi</span>
                            <span class="font-bold text-emerald-700"><?= esc($akreditasi) ?></span>
                        </div>
                        <?php if (!empty($gelar)) : ?>
                            <div class="flex items-center justify-between py-1.5 border-b border-slate-100">
                                <span class="text-slate-400">Gelar Lulusan</span>
                                <span class="font-bold text-amber-700"><?= esc($gelar) ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($kaprodi)) : ?>
                            <div class="pt-1">
                                <span class="text-slate-400 block mb-1">Ketua Program Studi</span>
                                <span class="font-bold text-slate-800 text-sm"><?= esc($kaprodi) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- CTA Pendaftaran PMB -->
                    <div class="pt-2">
                        <a href="<?= base_url('pmb') ?>" class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 bg-amber-500 hover:bg-amber-400 text-emerald-950 text-xs font-extrabold rounded-xl shadow-md shadow-amber-500/20 transition">
                            <span>DAFTAR PMB PRODI INI</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Navigasi Program Studi Lainnya -->
                <?php if (!empty($prodiLain) && is_array($prodiLain)) : ?>
                    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
                        <h3 class="text-base font-extrabold text-slate-800 border-b border-slate-100 pb-3">
                            Program Studi Lainnya
                        </h3>
                        <div class="space-y-2">
                            <?php foreach ($prodiLain as $item) : ?>
                                <?php
                                $itemSlug = !empty($item['slug']) ? $item['slug'] : ($item['id_prodi'] ?? '');
                                $isCurrent = isset($dataProdi['id_prodi'], $item['id_prodi']) && (string)$dataProdi['id_prodi'] === (string)$item['id_prodi'];
                                ?>
                                <a href="<?= base_url('prodi/' . esc($itemSlug)) ?>"
                                    class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-xs font-bold transition <?= $isCurrent ? 'bg-emerald-700 text-white shadow-sm' : 'bg-slate-50 text-slate-700 hover:bg-emerald-50 hover:text-emerald-700' ?>">
                                    <span class="line-clamp-1"><?= esc($item['nama_prodi'] ?? '-') ?></span>
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

            </aside>
        </div>

    <?php else : ?>
        <!-- Tampilan Jika Data Prodi Tidak Ditemukan -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center max-w-xl mx-auto space-y-4 shadow-sm">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                </svg>
            </div>
            <h2 class="text-xl font-extrabold text-slate-800">Program Studi Tidak Ditemukan</h2>
            <p class="text-sm text-slate-500">Data program studi yang Anda cari tidak tersedia atau telah dipindahkan.</p>
            <div class="pt-2">
                <a href="<?= base_url('prodi') ?>" class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl transition">
                    <span>Lihat Semua Program Studi</span>
                </a>
            </div>
        </div>
    <?php endif; ?>

</div>

<?= $this->endSection() ?>