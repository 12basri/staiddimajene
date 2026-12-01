<?= $this->extend('pages/layout/main') ?>

<?= $this->section('content') ?>

<?php
try {
    $db = \Config\Database::connect();
    // Ambil data GTK langsung jika controller belum mengirim variabel $gtk_list / $gtkList
    $daftarGtk = $gtk_list ?? $gtkList ?? $gtk ?? $db->table('gtk')
        ->where('status', 'Aktif')
        ->orderBy('nama_lengkap', 'ASC')
        ->get()
        ->getResultArray();
} catch (\Throwable $e) {
    $daftarGtk = $gtk_list ?? $gtkList ?? $gtk ?? [];
}
?>

<div x-data="{
    search: '',
    filterJenis: 'Semua',
    matchItem(nama, nip, jabatan, jenis) {
        const q = this.search.toLowerCase().trim();
        const teksMatch = !q ||
            (nama && nama.toLowerCase().includes(q)) ||
            (nip && nip.toLowerCase().includes(q)) ||
            (jabatan && jabatan.toLowerCase().includes(q));
        const jenisMatch = this.filterJenis === 'Semua' || (jenis && jenis.toLowerCase().includes(this.filterJenis.toLowerCase()));
        return teksMatch && jenisMatch;
    }
}" class="max-w-7xl mx-auto px-4 py-6 mb-16 space-y-10">

    <!-- ================= 1. HEADER HALAMAN ================= -->
    <div class="text-center max-w-3xl mx-auto space-y-4">
        <span class="inline-block px-3.5 py-1 rounded-full bg-blue-50 border border-blue-200 text-blue-700 text-xs font-bold uppercase tracking-wider">
            Profil Sekolah
        </span>

        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
            Direktori Guru &amp; Tenaga Kependidikan
        </h1>

        <div class="flex items-center justify-center gap-2">
            <span class="w-8 h-[2px] bg-blue-700 rounded-full"></span>
            <span class="w-2.5 h-2.5 border-2 border-amber-500 rounded-full"></span>
            <span class="w-8 h-[2px] bg-blue-700 rounded-full"></span>
        </div>

        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Tenaga pendidik profesional dan staf kependidikan <strong class="text-slate-800">SMK YPPP Wonomulyo</strong> yang berdedikasi membimbing peserta didik siap kerja dan berkarakter.
        </p>
    </div>

    <!-- ================= 2. FILTER & PENCARIAN ================= -->
    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
        <!-- Tab Filter Jenis GTK -->
        <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
            <button type="button" @click="filterJenis = 'Semua'"
                :class="filterJenis === 'Semua' ? 'bg-blue-700 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                class="px-4 py-2 rounded-xl text-xs font-bold transition">
                Semua (<?= count($daftarGtk) ?>)
            </button>
            <button type="button" @click="filterJenis = 'Guru'"
                :class="filterJenis === 'Guru' ? 'bg-blue-700 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                class="px-4 py-2 rounded-xl text-xs font-bold transition">
                Tenaga Pendidik (Guru)
            </button>
            <button type="button" @click="filterJenis = 'Tendik'"
                :class="filterJenis === 'Tendik' ? 'bg-blue-700 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                class="px-4 py-2 rounded-xl text-xs font-bold transition">
                Tenaga Kependidikan
            </button>
        </div>

        <!-- Input Pencarian -->
        <div class="relative w-full md:w-72">
            <input type="text" x-model="search" placeholder="Cari nama, NIP, atau mapel..."
                class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:bg-white focus:border-blue-600 focus:outline-none transition">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
    </div>

    <!-- ================= 3. GRID KARTU GTK ================= -->
    <?php if (!empty($daftarGtk)) : ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php foreach ($daftarGtk as $row) : ?>
                <?php
                $nama    = $row['nama_lengkap'] ?? $row['nama'] ?? 'Nama GTK';
                $nip     = $row['nip'] ?? $row['nuptk'] ?? '';
                $jabatan = $row['jabatan'] ?? $row['mata_pelajaran'] ?? $row['mapel'] ?? 'Pendidik / Staf';
                $jenis   = $row['jenis_gtk'] ?? $row['kategori'] ?? 'Guru';
                $foto    = !empty($row['foto'])
                    ? base_url('uploads/gtk/' . $row['foto'])
                    : 'https://ui-avatars.com/api/?name=' . urlencode($nama) . '&background=0f172a&color=f59e0b&size=256&bold=true';
                ?>
                <div x-show="matchItem(<?= htmlspecialchars(json_encode($nama), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($nip), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($jabatan), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($jenis), ENT_QUOTES, 'UTF-8') ?>)"
                    x-transition
                    class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden hover:shadow-md hover:border-blue-300 transition group flex flex-col">

                    <!-- Foto Profil GTK -->
                    <div class="relative aspect-[4/4] bg-slate-100 overflow-hidden">
                        <img src="<?= $foto ?>"
                            alt="<?= esc($nama) ?>"
                            class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-500"
                            onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=<?= urlencode($nama) ?>&background=0f172a&color=f59e0b&size=256';">

                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-transparent to-transparent"></div>

                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider <?= stripos($jenis, 'Tendik') !== false ? 'bg-amber-500 text-slate-950' : 'bg-blue-700 text-white' ?> shadow">
                            <?= esc($jenis) ?>
                        </span>
                    </div>

                    <!-- Identitas GTK -->
                    <div class="p-5 text-center flex-1 flex flex-col justify-between space-y-2">
                        <div>
                            <h3 class="font-bold text-slate-800 text-sm sm:text-base group-hover:text-blue-700 transition leading-snug">
                                <?= esc($nama) ?>
                            </h3>
                            <p class="text-xs font-semibold text-amber-600 mt-1">
                                <?= esc($jabatan) ?>
                            </p>
                        </div>

                        <?php if (!empty($nip)) : ?>
                            <div class="pt-2 border-t border-slate-100">
                                <span class="text-[11px] font-mono text-slate-400">
                                    NIP/NUPTK: <?= esc($nip) ?>
                                </span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center">
            <p class="text-sm text-slate-500">Data Guru &amp; Tenaga Kependidikan belum tersedia.</p>
        </div>
    <?php endif; ?>

</div>

<?= $this->endSection() ?>