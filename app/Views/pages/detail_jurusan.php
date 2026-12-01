<?= $this->extend('pages/layout/main') ?>

<?= $this->section('content') ?>

<?php
$namaJurusan   = $jurusan['nama_jurusan'] ?? 'Kompetensi Keahlian';
$kodeJurusan   = $jurusan['kode_jurusan'] ?? strtoupper(substr($namaJurusan, 0, 4));
$akreditasi    = $jurusan['akreditasi'] ?? '';
$kajur         = $jurusan['kepala_jurusan'] ?? $jurusan['kajur'] ?? '';
$fotoKajur     = !empty($jurusan['foto_kajur'])
    ? base_url('uploads/jurusan/' . $jurusan['foto_kajur'])
    : 'https://ui-avatars.com/api/?name=' . urlencode($kajur ?: $kodeJurusan) . '&background=0f172a&color=f59e0b&size=256&bold=true';
$gambarHero    = !empty($jurusan['gambar'])
    ? base_url('uploads/jurusan/' . $jurusan['gambar'])
    : 'https://placehold.co/1200x540/0f172a/f59e0b?text=' . urlencode($namaJurusan);
$deskripsi     = $jurusan['deskripsi'] ?? $jurusan['profil'] ?? '';
$prospekKerja  = $jurusan['prospek_kerja'] ?? $jurusan['peluang_kerja'] ?? '';
$kompetensi    = $jurusan['kompetensi'] ?? $jurusan['materi_unggulan'] ?? '';
?>

<div class="max-w-7xl mx-auto px-4 py-6 mb-16 space-y-10">

    <!-- ================= 1. BREADCRUMB NAVIGASI ================= -->
    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-semibold text-slate-500">
        <a href="<?= base_url('/') ?>" class="hover:text-blue-700 transition">Beranda</a>
        <span>/</span>
        <a href="<?= base_url('jurusan') ?>" class="hover:text-blue-700 transition">Kompetensi Keahlian</a>
        <span>/</span>
        <span class="text-slate-800 font-bold"><?= esc($namaJurusan) ?></span>
    </nav>

    <!-- ================= 2. HERO BANNER JURUSAN ================= -->
    <div class="relative rounded-3xl overflow-hidden bg-slate-950 shadow-xl border border-blue-900/40">
        <div class="h-[260px] sm:h-[360px] lg:h-[420px] w-full relative">
            <img src="<?= $gambarHero ?>"
                alt="<?= esc($namaJurusan) ?>"
                class="w-full h-full object-cover opacity-75"
                onerror="this.onerror=null; this.src='https://placehold.co/1200x540/0f172a/f59e0b?text=<?= urlencode($kodeJurusan) ?>';">

            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/60 to-transparent flex items-end p-6 sm:p-10 lg:p-12">
                <div class="max-w-4xl space-y-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-3.5 py-1 rounded-xl bg-amber-500 text-slate-950 text-xs font-black uppercase tracking-wider shadow">
                            <?= esc($kodeJurusan) ?>
                        </span>
                        <?php if (!empty($akreditasi)) : ?>
                            <span class="px-3 py-1 rounded-xl bg-blue-700/90 text-white border border-blue-400/30 text-xs font-bold backdrop-blur-sm">
                                Akreditasi <?= esc($akreditasi) ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight drop-shadow">
                        <?= esc($namaJurusan) ?>
                    </h1>

                    <p class="text-slate-200 text-xs sm:text-sm max-w-2xl">
                        Program Pendidikan Vokasi Unggulan &mdash; <strong class="text-amber-400">SMK YPPP Wonomulyo</strong>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= 3. KONTEN UTAMA & SIDEBAR ================= -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- KOLOM KIRI: DESKRIPSI, KOMPETENSI & PROSPEK KARIER -->
        <div class="lg:col-span-8 space-y-8">

            <!-- Profil Kompetensi Keahlian -->
            <div class="bg-white p-6 sm:p-8 lg:p-10 rounded-3xl border border-slate-200/80 shadow-sm space-y-5">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                    <div class="p-2.5 bg-blue-50 text-blue-700 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-800">Profil Kompetensi Keahlian</h2>
                        <p class="text-xs text-slate-500">Gambaran pembelajaran dan capaian keahlian peserta didik</p>
                    </div>
                </div>

                <div class="prose prose-slate max-w-none text-slate-600 text-sm sm:text-base leading-relaxed space-y-4">
                    <?php if (!empty($deskripsi)) : ?>
                        <?= $deskripsi ?>
                    <?php else : ?>
                        <p>
                            Kompetensi Keahlian <strong><?= esc($namaJurusan) ?></strong> di SMK YPPP Wonomulyo membekali peserta didik dengan pengetahuan teoritis serta keterampilan praktik intensif yang selaras dengan kebutuhan dunia usaha dan dunia industri (DUDI).
                        </p>
                        <p>
                            Siswa dibimbing langsung oleh tenaga pendidik berkompeten dengan fasilitas laboratorium praktik modern, program Praktik Kerja Lapangan (PKL) di perusahaan mitra, serta uji sertifikasi kompetensi sebelum kelulusan.
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Materi / Kompetensi Inti (jika diisi di database) -->
            <?php if (!empty($kompetensi)) : ?>
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
                    <h3 class="text-lg sm:text-xl font-extrabold text-slate-800 flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-700"></span>
                        <span>Materi &amp; Keterampilan Utama</span>
                    </h3>
                    <div class="prose prose-slate max-w-none text-slate-600 text-sm sm:text-base leading-relaxed">
                        <?= $kompetensi ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Prospek Kerja & Karier Lulusan -->
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
                <h3 class="text-lg sm:text-xl font-extrabold text-slate-800 flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    <span>Prospek Karier &amp; Peluang Lulusan</span>
                </h3>

                <?php if (!empty($prospekKerja)) : ?>
                    <div class="prose prose-slate max-w-none text-slate-600 text-sm sm:text-base leading-relaxed">
                        <?= $prospekKerja ?>
                    </div>
                <?php else : ?>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-1">
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 space-y-1">
                            <span class="text-xs font-extrabold text-blue-700 uppercase">Bekerja</span>
                            <p class="text-xs text-slate-600 leading-relaxed">Siap terserap di perusahaan mitra industri, instansi swasta, maupun BUMN melalui BKK sekolah.</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 space-y-1">
                            <span class="text-xs font-extrabold text-amber-600 uppercase">Melanjutkan</span>
                            <p class="text-xs text-slate-600 leading-relaxed">Melanjutkan pendidikan ke jenjang perguruan tinggi negeri/swasta maupun sekolah kedinasan.</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 space-y-1">
                            <span class="text-xs font-extrabold text-emerald-600 uppercase">Wirausaha</span>
                            <p class="text-xs text-slate-600 leading-relaxed">Membuka usaha mandiri profesional sesuai bidang keahlian yang telah dikuasai.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

        </div>

        <!-- KOLOM KANAN: SIDEBAR KAJUR, CTA PPDB & JURUSAN LAINNYA -->
        <aside class="lg:col-span-4 space-y-6">

            <!-- Kartu Ketua Kompetensi Keahlian (jika tersedia) -->
            <?php if (!empty($kajur)) : ?>
                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm text-center space-y-3">
                    <div class="w-24 h-24 mx-auto rounded-2xl overflow-hidden border-4 border-slate-100 shadow bg-slate-900">
                        <img src="<?= $fotoKajur ?>"
                            alt="<?= esc($kajur) ?>"
                            class="w-full h-full object-cover object-top"
                            onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=<?= urlencode($kajur) ?>&background=0f172a&color=f59e0b&size=256';">
                    </div>
                    <div>
                        <span class="inline-block px-2.5 py-0.5 rounded-md bg-blue-50 text-blue-700 text-[10px] font-bold uppercase tracking-wider">
                            Ketua Kompetensi Keahlian
                        </span>
                        <h3 class="text-base font-extrabold text-slate-800 mt-1"><?= esc($kajur) ?></h3>
                        <p class="text-xs text-slate-500"><?= esc($namaJurusan) ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Kartu CTA Pendaftaran PPDB -->
            <div class="bg-gradient-to-br from-slate-950 via-slate-900 to-blue-950 rounded-3xl p-6 text-white shadow-lg border border-blue-900/50 space-y-4">
                <span class="inline-block px-3 py-1 rounded-lg bg-amber-500/20 border border-amber-400/30 text-amber-300 text-[11px] font-bold uppercase tracking-wider">
                    PPDB Online
                </span>
                <h3 class="text-lg font-extrabold leading-snug">
                    Tertarik Bergabung di Jurusan <?= esc($kodeJurusan) ?>?
                </h3>
                <p class="text-xs text-slate-300 leading-relaxed">
                    Daftarkan diri Anda secara daring dan pilih <strong><?= esc($namaJurusan) ?></strong> sebagai kompetensi keahlian pilihan Anda.
                </p>
                <a href="<?= base_url('ppdb') ?>" class="block w-full text-center py-3 px-4 bg-amber-500 hover:bg-amber-400 text-slate-950 font-extrabold text-xs rounded-xl shadow transition">
                    Daftar PPDB Sekarang &rarr;
                </a>
            </div>

            <!-- Daftar Kompetensi Keahlian Lainnya -->
            <?php if (!empty($jurusanLainnya) && is_array($jurusanLainnya)) : ?>
                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
                    <h3 class="text-sm font-extrabold text-slate-800 uppercase tracking-wider border-b border-slate-100 pb-3">
                        Jurusan Lainnya
                    </h3>
                    <ul class="space-y-2.5">
                        <?php foreach ($jurusanLainnya as $lain) : ?>
                            <?php $slugLain = !empty($lain['slug']) ? $lain['slug'] : ($lain['id_jurusan'] ?? ''); ?>
                            <li>
                                <a href="<?= base_url('jurusan/' . esc($slugLain)) ?>"
                                    class="flex items-center justify-between gap-3 p-3 rounded-2xl bg-slate-50 hover:bg-blue-50 border border-slate-100 hover:border-blue-200 transition group">
                                    <div class="min-w-0">
                                        <span class="block text-[10px] font-black text-amber-600 uppercase">
                                            <?= esc($lain['kode_jurusan'] ?? 'SMK') ?>
                                        </span>
                                        <span class="block text-xs font-bold text-slate-700 group-hover:text-blue-700 truncate">
                                            <?= esc($lain['nama_jurusan']) ?>
                                        </span>
                                    </div>
                                    <svg class="w-4 h-4 text-slate-400 group-hover:text-blue-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

        </aside>

    </div>

</div>

<?= $this->endSection() ?>