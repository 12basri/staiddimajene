<?= $this->extend('pages/layout/main') ?>

<?= $this->section('content') ?>

<?php
try {
    $db = \Config\Database::connect();
    // Ambil data dari tabel visi_misi jika variabel $visi_misi belum dikirim oleh controller
    if (empty($visi_misi)) {
        $visi_misi = $db->table('visi_misi')->get()->getRowArray() ?? [];
    }
    if (empty($identitas)) {
        $identitas = $profilKampus ?? $profilSekolah ?? ($db->table('profil_kampus')->get()->getRowArray() ?? []);
    }
} catch (\Throwable $e) {
    $visi_misi = $visi_misi ?? [];
    $identitas = $identitas ?? [];
}

$namaKampus = $identitas['nama_kampus'] ?? $identitas['nama_sekolah'] ?? 'STAI DDI Majene';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16 space-y-10">

    <!-- ================= 1. HEADER HALAMAN ================= -->
    <div class="text-center max-w-3xl mx-auto space-y-4">
        <span class="inline-block px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold uppercase tracking-wider">
            Profil Perguruan Tinggi
        </span>

        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
            Visi, Misi &amp; Tujuan
        </h1>

        <!-- Aksen Dekorasi Line (Emerald & Amber) -->
        <div class="flex items-center justify-center gap-2">
            <span class="w-8 h-[2px] bg-emerald-700 rounded-full"></span>
            <span class="w-2.5 h-2.5 border-2 border-amber-500 rounded-full"></span>
            <span class="w-8 h-[2px] bg-emerald-700 rounded-full"></span>
        </div>

        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Arah pandang strategis, komitmen penyelenggaraan Tridharma Perguruan Tinggi, dan sasaran utama <strong class="text-slate-800"><?= esc($namaKampus) ?></strong>.
        </p>
    </div>

    <!-- ================= 2. CARD VISI UTAMA (HERO SECTION) ================= -->
    <div class="bg-gradient-to-br from-emerald-950 via-emerald-900 to-teal-950 rounded-3xl p-8 sm:p-12 text-white shadow-xl border border-emerald-800/60 relative overflow-hidden">
        <!-- Pattern background dekoratif -->
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-amber-500/15 rounded-full blur-2xl pointer-events-none"></div>
        <div class="absolute -left-10 -top-10 w-56 h-56 bg-emerald-500/15 rounded-full blur-2xl pointer-events-none"></div>

        <div class="max-w-4xl mx-auto text-center space-y-5 relative z-10">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-amber-500/20 backdrop-blur-md border border-amber-400/30 text-amber-300 text-xs font-bold uppercase tracking-wider">
                <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                Visi Utama Kampus
            </div>

            <div class="text-xl sm:text-2xl lg:text-3xl font-extrabold leading-relaxed tracking-wide italic text-white">
                <?php if (!empty($visi_misi['visi'])) : ?>
                    <?php
                    // Hilangkan awalan "VISI:" maupun tag HTML jika disimpan lewat rich text editor
                    $clean_visi = trim(preg_replace('/^VISI:\s*/i', '', strip_tags($visi_misi['visi'])));
                    ?>
                    "<?= esc($clean_visi) ?>"
                <?php else : ?>
                    <span class="opacity-80 font-normal not-italic text-lg">Data visi kampus belum diisi.</span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ================= 3. GRID MISI & TUJUAN ================= -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <!-- CARD MISI KAMPUS -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm space-y-6 flex flex-col justify-between hover:shadow-md transition">
            <div class="space-y-6">
                <div class="flex items-center gap-4 border-b border-slate-100 pb-5">
                    <div class="p-3.5 bg-emerald-50 text-emerald-700 rounded-2xl shrink-0">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800">Misi Kampus</h2>
                        <p class="text-xs text-slate-500">Langkah dan strategi pencapaian mutu pendidikan tinggi</p>
                    </div>
                </div>

                <div class="text-slate-600 text-sm sm:text-base leading-relaxed">
                    <?php if (!empty($visi_misi['misi'])) : ?>
                        <?php
                        // Bersihkan tag HTML jika menggunakan Summernote/editor, lalu pecah per baris
                        $raw_misi   = str_replace(['</li>', '</p>', '<br>', '<br/>', '<br />'], "\n", $visi_misi['misi']);
                        $clean_misi = trim(preg_replace('/^MISI:\s*/i', '', strip_tags($raw_misi)));
                        $misi_items = preg_split('/\r\n|\r|\n/', $clean_misi);
                        ?>
                        <ul class="space-y-3.5">
                            <?php $noMisi = 1;
                            foreach ($misi_items as $item) : ?>
                                <?php $teksMisi = trim(preg_replace('/^\d+[\.\)]\s*/', '', trim($item))); ?>
                                <?php if (!empty($teksMisi)) : ?>
                                    <li class="flex items-start gap-3">
                                        <span class="flex-shrink-0 w-6 h-6 mt-0.5 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-xs flex items-center justify-center border border-emerald-200/70">
                                            <?= $noMisi++ ?>
                                        </span>
                                        <span><?= esc($teksMisi) ?></span>
                                    </li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    <?php else : ?>
                        <p class="text-slate-400 italic">Data misi kampus belum diisi.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- CARD TUJUAN KAMPUS -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm space-y-6 flex flex-col justify-between hover:shadow-md transition">
            <div class="space-y-6">
                <div class="flex items-center gap-4 border-b border-slate-100 pb-5">
                    <div class="p-3.5 bg-amber-50 text-amber-600 rounded-2xl shrink-0">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800">Tujuan Kampus</h2>
                        <p class="text-xs text-slate-500">Target capaian kompetensi lulusan &amp; institusi</p>
                    </div>
                </div>

                <div class="text-slate-600 text-sm sm:text-base leading-relaxed">
                    <?php if (!empty($visi_misi['tujuan'])) : ?>
                        <?php
                        $raw_tujuan   = str_replace(['</li>', '</p>', '<br>', '<br/>', '<br />'], "\n", $visi_misi['tujuan']);
                        $clean_tujuan = trim(preg_replace('/^TUJUAN:\s*/i', '', strip_tags($raw_tujuan)));
                        $tujuan_items = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $clean_tujuan)));
                        ?>
                        <?php if (count($tujuan_items) > 1) : ?>
                            <ul class="space-y-3.5">
                                <?php foreach ($tujuan_items as $tujuanItem) : ?>
                                    <?php $teksTujuan = trim(preg_replace('/^\d+[\.\)]\s*/', '', $tujuanItem)); ?>
                                    <?php if (!empty($teksTujuan)) : ?>
                                        <li class="flex items-start gap-3">
                                            <span class="flex-shrink-0 w-2 h-2 mt-2.5 rounded-full bg-amber-500"></span>
                                            <span><?= esc($teksTujuan) ?></span>
                                        </li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </ul>
                        <?php else : ?>
                            <p><?= nl2br(esc($clean_tujuan)) ?></p>
                        <?php endif; ?>
                    <?php else : ?>
                        <p class="text-slate-400 italic">Data tujuan kampus belum diisi.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>

</div>

<?= $this->endSection() ?>