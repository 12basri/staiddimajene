<?= $this->extend('pages/layout/main') ?>

<?= $this->section('content') ?>

<?php
try {
    $db = \Config\Database::connect();
    // Ambil data ekstrakurikuler otomatis jika controller belum mengirim variabel
    if (isset($ekstrakurikuler)) {
        $daftarEkskul = $ekstrakurikuler;
    } elseif (isset($ekskul_list)) {
        $daftarEkskul = $ekskul_list;
    } elseif (isset($ekskulList)) {
        $daftarEkskul = $ekskulList;
    } else {
        // Cek tabel 'ekstrakurikuler', jika tidak ada coba tabel 'ekskul'
        $namaTabel = $db->tableExists('ekstrakurikuler') ? 'ekstrakurikuler' : ($db->tableExists('ekskul') ? 'ekskul' : '');
        if ($namaTabel !== '') {
            $builder = $db->table($namaTabel);
            if ($db->fieldExists('status', $namaTabel)) {
                $builder->where('status', 'Aktif');
            }
            $kolomUrut = $db->fieldExists('nama_ekskul', $namaTabel) ? 'nama_ekskul' : ($db->fieldExists('nama', $namaTabel) ? 'nama' : 'id');
            $daftarEkskul = $builder->orderBy($kolomUrut, 'ASC')->get()->getResultArray();
        } else {
            $daftarEkskul = [];
        }
    }
} catch (\Throwable $e) {
    $daftarEkskul = $ekstrakurikuler ?? $ekskul_list ?? $ekskulList ?? [];
}

// Ekstrak daftar kategori unik untuk tab filter
$kategoriList = ['Semua'];
foreach ($daftarEkskul as $item) {
    $kat = trim((string)($item['kategori'] ?? $item['jenis'] ?? ''));
    if ($kat !== '' && !in_array($kat, $kategoriList, true)) {
        $kategoriList[] = $kat;
    }
}
?>

<div x-data="{
    search: '',
    filterKategori: 'Semua',
    detailOpen: false,
    detailData: {},
    matchItem(nama, kategori, pembina, deskripsi) {
        const q = this.search.toLowerCase().trim();
        const teksMatch = !q ||
            (nama && nama.toLowerCase().includes(q)) ||
            (kategori && kategori.toLowerCase().includes(q)) ||
            (pembina && pembina.toLowerCase().includes(q)) ||
            (deskripsi && deskripsi.toLowerCase().includes(q));
        const katMatch = this.filterKategori === 'Semua' || (kategori && kategori === this.filterKategori);
        return teksMatch && katMatch;
    },
    bukaDetail(data) {
        this.detailData = data;
        this.detailOpen = true;
    }
}" @keydown.escape.window="detailOpen = false" class="max-w-7xl mx-auto px-4 py-6 mb-16 space-y-10">

    <!-- ================= 1. HEADER HALAMAN ================= -->
    <div class="text-center max-w-3xl mx-auto space-y-4">
        <span class="inline-block px-3.5 py-1 rounded-full bg-blue-50 border border-blue-200 text-blue-700 text-xs font-bold uppercase tracking-wider">
            Kesiswaan &amp; Pengembangan Diri
        </span>

        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
            Ekstrakurikuler Siswa
        </h1>

        <div class="flex items-center justify-center gap-2">
            <span class="w-8 h-[2px] bg-blue-700 rounded-full"></span>
            <span class="w-2.5 h-2.5 border-2 border-amber-500 rounded-full"></span>
            <span class="w-8 h-[2px] bg-blue-700 rounded-full"></span>
        </div>

        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Wadah pembinaan minat, bakat, kepemimpinan, olahraga, seni, dan karakter peserta didik <strong class="text-slate-800">SMK YPPP Wonomulyo</strong> di luar jam pelajaran intrakurikuler.
        </p>
    </div>

    <!-- ================= 2. FILTER KATEGORI & PENCARIAN ================= -->
    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
        <!-- Tab Filter Kategori -->
        <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
            <?php foreach ($kategoriList as $kat) : ?>
                <button type="button" @click="filterKategori = <?= htmlspecialchars(json_encode($kat), ENT_QUOTES, 'UTF-8') ?>"
                    :class="filterKategori === <?= htmlspecialchars(json_encode($kat), ENT_QUOTES, 'UTF-8') ?> ? 'bg-blue-700 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition">
                    <?= esc($kat) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Input Pencarian -->
        <div class="relative w-full md:w-72">
            <input type="text" x-model="search" placeholder="Cari nama ekskul atau pembina..."
                class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:bg-white focus:border-blue-600 focus:outline-none transition">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
    </div>

    <!-- ================= 3. GRID KARTU EKSTRAKURIKULER ================= -->
    <?php if (!empty($daftarEkskul)) : ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
            <?php foreach ($daftarEkskul as $row) : ?>
                <?php
                $namaEkskul = $row['nama_ekskul'] ?? $row['nama'] ?? 'Ekstrakurikuler';
                $kategori   = $row['kategori'] ?? $row['jenis'] ?? 'Pilihan';
                $pembina    = $row['pembina'] ?? $row['pelatih'] ?? 'Pembina Sekolah';
                $jadwal     = $row['jadwal'] ?? $row['hari_latihan'] ?? 'Terjadwal Mingguan';
                $tempat     = $row['tempat'] ?? $row['lokasi'] ?? 'Lingkungan Sekolah';
                $deskripsi  = strip_tags((string)($row['deskripsi'] ?? $row['keterangan'] ?? 'Kegiatan pengembangan minat dan bakat siswa SMK YPPP Wonomulyo.'));

                // Ambil nama file gambar dari berbagai kemungkinan nama kolom di database
                $fileFoto = trim((string)(
                    $row['gambar'] ??
                    $row['foto'] ??
                    $row['foto_ekskul'] ??
                    $row['image'] ??
                    $row['file_gambar'] ??
                    $row['thumbnail'] ??
                    $row['sampul'] ?? ''
                ));

                // Tentukan URL gambar yang valid sesuai letak file di folder public/
                if ($fileFoto !== '') {
                    $cleanPath = ltrim($fileFoto, '/');

                    if (preg_match('/^https?:\/\//i', $fileFoto)) {
                        $urlFoto = $fileFoto;
                    } elseif (is_file(FCPATH . $cleanPath)) {
                        // Jika di database sudah menyimpan path lengkap relatif terhadap public/ (misal: uploads/ekstrakurikuler/abc.jpg)
                        $urlFoto = base_url($cleanPath);
                    } elseif (is_file(FCPATH . 'uploads/ekstrakurikuler/' . $cleanPath)) {
                        $urlFoto = base_url('uploads/ekstrakurikuler/' . $cleanPath);
                    } elseif (is_file(FCPATH . 'uploads/ekskul/' . $cleanPath)) {
                        $urlFoto = base_url('uploads/ekskul/' . $cleanPath);
                    } elseif (is_file(FCPATH . 'uploads/' . $cleanPath)) {
                        $urlFoto = base_url('uploads/' . $cleanPath);
                    } elseif (is_file(FCPATH . 'img/ekstrakurikuler/' . $cleanPath)) {
                        $urlFoto = base_url('img/ekstrakurikuler/' . $cleanPath);
                    } else {
                        $urlFoto = base_url('uploads/ekstrakurikuler/' . $cleanPath);
                    }
                } else {
                    $urlFoto = 'https://placehold.co/800x480/0f172a/f59e0b?text=' . urlencode($namaEkskul);
                }

                $payloadModal = [
                    'nama'      => $namaEkskul,
                    'kategori'  => $kategori,
                    'pembina'   => $pembina,
                    'jadwal'    => $jadwal,
                    'tempat'    => $tempat,
                    'deskripsi' => $deskripsi,
                    'foto'      => $urlFoto,
                ];
                ?>
                <article x-show="matchItem(<?= htmlspecialchars(json_encode($namaEkskul), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($kategori), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($pembina), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($deskripsi), ENT_QUOTES, 'UTF-8') ?>)"
                    x-transition
                    class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden hover:shadow-md hover:border-blue-300 transition group flex flex-col justify-between">

                    <div>
                        <!-- Gambar Kegiatan Ekskul -->
                        <div class="relative aspect-video bg-slate-900 overflow-hidden">
                            <img src="<?= esc($urlFoto, 'attr') ?>"
                                alt="<?= esc($namaEkskul) ?>"
                                loading="lazy"
                                @click='bukaDetail(<?= htmlspecialchars(json_encode($payloadModal), ENT_QUOTES, 'UTF-8') ?>)'
                                class="w-full h-full object-cover cursor-pointer group-hover:scale-105 transition duration-500"
                                onerror="this.onerror=null; this.src='https://placehold.co/800x480/0f172a/f59e0b?text=Ekskul+SMK+YPPP';">

                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent pointer-events-none"></div>

                            <!-- Badge Kategori -->
                            <span class="absolute top-3.5 left-3.5 px-2.5 py-1 rounded-lg bg-amber-500 text-slate-950 text-[10px] font-extrabold uppercase tracking-wider shadow">
                                <?= esc($kategori) ?>
                            </span>

                            <!-- Info Jadwal di Sudut Bawah Gambar -->
                            <span class="absolute bottom-3 left-3.5 inline-flex items-center gap-1.5 text-[11px] font-semibold text-white/95">
                                <svg class="w-3.5 h-3.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <?= esc($jadwal) ?>
                            </span>
                        </div>

                        <!-- Konten Kartu -->
                        <div class="p-6 space-y-3">
                            <h2 class="text-lg font-extrabold text-slate-800 group-hover:text-blue-700 transition leading-snug">
                                <?= esc($namaEkskul) ?>
                            </h2>

                            <div class="flex items-center gap-2 text-xs text-slate-500">
                                <svg class="w-4 h-4 text-blue-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span>Pembina: <strong class="text-slate-700"><?= esc($pembina) ?></strong></span>
                            </div>

                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed line-clamp-3">
                                <?= esc($deskripsi) ?>
                            </p>
                        </div>
                    </div>

                    <!-- Footer Kartu -->
                    <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[11px] font-medium text-slate-400 truncate max-w-[160px]">
                            <?= esc($tempat) ?>
                        </span>
                        <button type="button"
                            @click='bukaDetail(<?= htmlspecialchars(json_encode($payloadModal), ENT_QUOTES, 'UTF-8') ?>)'
                            class="text-xs font-extrabold text-blue-700 hover:text-amber-600 transition">
                            Detail Kegiatan &rarr;
                        </button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center">
            <p class="text-sm text-slate-500">Data kegiatan ekstrakurikuler belum tersedia.</p>
        </div>
    <?php endif; ?>

    <!-- ================= 4. MODAL DETAIL EKSTRAKURIKULER ================= -->
    <div x-show="detailOpen" x-cloak @click.self="detailOpen = false" class="fixed inset-0 z-50 bg-slate-950/85 backdrop-blur-md flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-2xl w-full overflow-hidden shadow-2xl border border-slate-200">
            <div class="relative aspect-video bg-slate-900">
                <img :src="detailData.foto" :alt="detailData.nama" class="w-full h-full object-cover">
                <button type="button" @click="detailOpen = false" aria-label="Tutup Modal" class="absolute top-4 right-4 p-2 rounded-full bg-slate-950/60 hover:bg-amber-500 hover:text-slate-950 text-white transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <span class="absolute bottom-4 left-5 px-3 py-1 rounded-lg bg-amber-500 text-slate-950 text-xs font-extrabold uppercase tracking-wider" x-text="detailData.kategori"></span>
            </div>

            <div class="p-6 sm:p-8 space-y-4">
                <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900" x-text="detailData.nama"></h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70 text-xs">
                    <div>
                        <span class="block text-slate-400 font-medium">Pembina / Pelatih</span>
                        <span class="font-bold text-slate-800" x-text="detailData.pembina"></span>
                    </div>
                    <div>
                        <span class="block text-slate-400 font-medium">Jadwal Latihan</span>
                        <span class="font-bold text-blue-700" x-text="detailData.jadwal"></span>
                    </div>
                    <div>
                        <span class="block text-slate-400 font-medium">Lokasi Kegiatan</span>
                        <span class="font-bold text-slate-800" x-text="detailData.tempat"></span>
                    </div>
                </div>

                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed" x-text="detailData.deskripsi"></p>

                <div class="pt-2 flex justify-end">
                    <button type="button" @click="detailOpen = false" class="px-5 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>