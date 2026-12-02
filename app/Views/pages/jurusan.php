<?= $this->extend('pages/layout/main') ?>

<?= $this->section('content') ?>

<?php
try {
    $db = \Config\Database::connect();
    // Ambil data jurusan otomatis jika controller belum mengirim variabel $jurusan_list / $jurusanList
    $daftarJurusan = $jurusan_list ?? $jurusanList ?? $jurusan ?? $db->table('jurusan')
        ->where('status', 'Aktif')
        ->orderBy('nama_jurusan', 'ASC')
        ->get()
        ->getResultArray();
} catch (\Throwable $e) {
    $daftarJurusan = $jurusan_list ?? $jurusanList ?? $jurusan ?? [];
}
?>

<div x-data="{
    search: '',
    matchJurusan(nama, kode, deskripsi) {
        const q = this.search.toLowerCase().trim();
        return !q ||
            (nama && nama.toLowerCase().includes(q)) ||
            (kode && kode.toLowerCase().includes(q)) ||
            (deskripsi && deskripsi.toLowerCase().includes(q));
    }
}" class="max-w-7xl mx-auto px-4 py-6 mb-16 space-y-10">

    <!-- ================= 1. HEADER HALAMAN ================= -->
    <div class="text-center max-w-3xl mx-auto space-y-4">
        <span class="inline-block px-3.5 py-1 rounded-full bg-blue-50 border border-blue-200 text-blue-700 text-xs font-bold uppercase tracking-wider">
            Program Pendidikan Vokasi
        </span>

        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
            Kompetensi Keahlian (Jurusan)
        </h1>

        <div class="flex items-center justify-center gap-2">
            <span class="w-8 h-[2px] bg-blue-700 rounded-full"></span>
            <span class="w-2.5 h-2.5 border-2 border-amber-500 rounded-full"></span>
            <span class="w-8 h-[2px] bg-blue-700 rounded-full"></span>
        </div>

        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Pilihan program keahlian unggulan di <strong class="text-slate-800">SMK YPPP Wonomulyo</strong> yang dirancang selaras dengan standar dunia usaha, dunia industri, dan sertifikasi kompetensi nasional.
        </p>
    </div>

    <!-- ================= 2. BAR PENCARIAN & INFO PPDB ================= -->
    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="text-xs text-slate-600 font-medium">
            Menampilkan <span class="font-extrabold text-blue-700"><?= count($daftarJurusan) ?></span> Kompetensi Keahlian Aktif
        </div>

        <div class="relative w-full sm:w-80">
            <input type="text" x-model="search" placeholder="Cari nama jurusan atau kode keahlian..."
                class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:bg-white focus:border-blue-600 focus:outline-none transition">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
    </div>

    <!-- ================= 3. GRID KARTU KOMPETENSI KEAHLIAN ================= -->
    <?php if (!empty($daftarJurusan)) : ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            <?php foreach ($daftarJurusan as $jur) : ?>
                <?php
                $idJurusan   = $jur['id_jurusan'] ?? $jur['id'] ?? '';
                $slugJurusan = !empty($jur['slug']) ? $jur['slug'] : $idJurusan;
                $namaJurusan = $jur['nama_jurusan'] ?? 'Kompetensi Keahlian';
                $kodeJurusan = $jur['kode_jurusan'] ?? strtoupper(substr($namaJurusan, 0, 4));
                $kajur       = $jur['kepala_jurusan'] ?? $jur['kajur'] ?? '';
                $deskripsi   = strip_tags((string)($jur['deskripsi'] ?? $jur['profil'] ?? 'Program keahlian vokasi SMK YPPP Wonomulyo dengan pembelajaran berbasis proyek dan praktik industri.'));
                $gambar      = !empty($jur['gambar'])
                    ? base_url('uploads/jurusan/' . $jur['gambar'])
                    : 'https://placehold.co/800x480/0f172a/f59e0b?text=' . urlencode($kodeJurusan);
                ?>
                <article x-show="matchJurusan(<?= htmlspecialchars(json_encode($namaJurusan), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($kodeJurusan), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($deskripsi), ENT_QUOTES, 'UTF-8') ?>)"
                    x-transition
                    class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden hover:shadow-lg hover:border-blue-300 transition group flex flex-col justify-between">

                    <div>
                        <!-- Thumbnail Jurusan -->
                        <div class="relative aspect-video bg-slate-900 overflow-hidden">
                            <img src="<?= $gambar ?>"
                                alt="<?= esc($namaJurusan) ?>"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                onerror="this.onerror=null; this.src='https://placehold.co/800x480/0f172a/f59e0b?text=<?= urlencode($kodeJurusan) ?>';">

                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/20 to-transparent"></div>

                            <!-- Badge Kode Jurusan -->
                            <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-xl bg-amber-500 text-slate-950 text-xs font-black uppercase tracking-wider shadow">
                                <?= esc($kodeJurusan) ?>
                            </span>

                            <?php if (!empty($jur['akreditasi'])) : ?>
                                <span class="absolute top-3.5 right-3.5 px-2.5 py-1 rounded-xl bg-slate-950/80 text-white border border-white/15 text-[11px] font-bold backdrop-blur-sm">
                                    Akreditasi <?= esc($jur['akreditasi']) ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- Konten Deskripsi Jurusan -->
                        <div class="p-6 space-y-3">
                            <h2 class="text-lg font-extrabold text-slate-800 group-hover:text-blue-700 transition leading-snug">
                                <a href="<?= base_url('jurusan/' . esc($slugJurusan)) ?>">
                                    <?= esc($namaJurusan) ?>
                                </a>
                            </h2>

                            <?php if (!empty($kajur)) : ?>
                                <div class="flex items-center gap-2 text-xs text-slate-500">
                                    <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <span>Kajur: <strong class="text-slate-700"><?= esc($kajur) ?></strong></span>
                                </div>
                            <?php endif; ?>

                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed line-clamp-3">
                                <?= esc($deskripsi) ?>
                            </p>
                        </div>
                    </div>

                    <!-- Footer Kartu -->
                    <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                        <a href="<?= base_url('jurusan/' . esc($slugJurusan)) ?>" class="inline-flex items-center gap-1.5 text-xs font-extrabold text-blue-700 hover:text-blue-800 transition">
                            <span>Detail Kompetensi</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>

                        <a href="<?= base_url('ppdb') ?>" class="text-[11px] font-bold px-3 py-1.5 rounded-lg bg-amber-100 hover:bg-amber-500 text-amber-800 hover:text-slate-950 transition">
                            Daftar Jurusan Ini
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center">
            <p class="text-sm text-slate-500">Data Program keahlian kompetensi (jurusan) belum tersedia.</p>
        </div>
    <?php endif; ?>

    <!-- ================= 4. CTA PENDAFTARAN PPDB ================= -->
    <div class="bg-gradient-to-r from-slate-950 via-slate-900 to-blue-950 rounded-3xl p-8 text-white shadow-lg border border-blue-900/50 flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="space-y-1.5 text-center md:text-left">
            <h3 class="text-lg sm:text-xl font-extrabold">Sudah Menentukan Pilihan Jurusanmu?</h3>
            <p class="text-xs sm:text-sm text-slate-300">Segera daftarkan diri Anda pada Sistem Penerimaan Murid Baru (SPMB) SMK YPPP Wonomulyo.</p>
        </div>
        <a href="<?= base_url('ppdb') ?>" class="px-6 py-3 bg-amber-500 hover:bg-amber-400 text-slate-950 font-extrabold text-xs sm:text-sm rounded-xl shadow-md transition shrink-0">
            Menuju Halaman Sistem Penerimaan Murid Baru &rarr;
        </a>
    </div>

</div>

<?= $this->endSection() ?>