<?= $this->extend('pages/layout/main') ?>

<?= $this->section('content') ?>

<?php
try {
    $db = \Config\Database::connect();

    if (empty($identitas)) {
        $identitas = $profilKampus ?? $profilSekolah ?? ($db->table('profil_kampus')->get()->getRowArray() ?? []);
    }

    // Ambil data ORMAWA / UKM otomatis jika belum dikirim oleh controller
    if (empty($ukm) && empty($daftar_ukm) && empty($ormawa)) {
        $tabelUkm = null;
        foreach (['ukm', 'ormawa', 'ukm_ormawa', 'ekstrakurikuler'] as $tbl) {
            if ($db->tableExists($tbl)) {
                $tabelUkm = $tbl;
                break;
            }
        }

        if ($tabelUkm !== null) {
            $query = $db->table($tabelUkm);
            if ($db->fieldExists('status', $tabelUkm)) {
                $query->where('status', 'Aktif');
            }
            if ($db->fieldExists('urutan', $tabelUkm)) {
                $query->orderBy('urutan', 'ASC');
            } elseif ($db->fieldExists('nama_ukm', $tabelUkm)) {
                $query->orderBy('nama_ukm', 'ASC');
            } elseif ($db->fieldExists('nama', $tabelUkm)) {
                $query->orderBy('nama', 'ASC');
            }
            $ukm = $query->get()->getResultArray();
        }
    }
} catch (\Throwable $e) {
    $identitas = $identitas ?? [];
    $ukm       = $ukm ?? [];
}

$namaKampus = $identitas['nama_kampus'] ?? $identitas['nama_sekolah'] ?? 'STAI DDI Majene';
$daftarUkm  = $ukm ?? $daftar_ukm ?? $ormawa ?? $ekskul ?? [];

// Ekstrak daftar kategori unik (misal: ORMAWA, HMPS, UKM)
$kategoriList = ['Semua'];
foreach ($daftarUkm as $row) {
    $kat = trim((string)($row['kategori'] ?? $row['jenis'] ?? ''));
    if ($kat !== '' && !in_array($kat, $kategoriList, true)) {
        $kategoriList[] = $kat;
    }
}

// Helper resolusi gambar/logo UKM
$getGambarUkm = static function (array $row): string {
    $nama = $row['nama_ukm'] ?? $row['nama_ormawa'] ?? $row['nama'] ?? 'UKM';
    $file = trim((string)($row['gambar'] ?? $row['logo'] ?? $row['foto'] ?? ''));

    if ($file !== '') {
        if (str_starts_with($file, 'http://') || str_starts_with($file, 'https://')) {
            return $file;
        }
        foreach (['', 'uploads/ukm/', 'uploads/ormawa/', 'uploads/ekskul/', 'uploads/profil/'] as $dir) {
            $path = $dir . ltrim($file, '/');
            if (is_file(FCPATH . $path)) {
                return base_url($path);
            }
        }
        return base_url('uploads/ukm/' . ltrim($file, '/'));
    }

    return 'https://placehold.co/800x500/022c22/f59e0b?text=' . urlencode($nama);
};
?>

<div x-data="{
    search: '',
    filterKategori: 'Semua',
    modalOpen: false,
    activeNama: '',
    activeSingkatan: '',
    activeKategori: '',
    activeKetua: '',
    activePembina: '',
    activeJadwal: '',
    activeDesc: '',
    activeImg: '',
    matchItem(nama, kategori, desc) {
        const q = this.search.toLowerCase().trim();
        const teksMatch = !q ||
            (nama && nama.toLowerCase().includes(q)) ||
            (kategori && kategori.toLowerCase().includes(q)) ||
            (desc && desc.toLowerCase().includes(q));
        const katMatch = this.filterKategori === 'Semua' || (kategori && kategori === this.filterKategori);
        return teksMatch && katMatch;
    },
    bukaDetail(data) {
        this.activeNama = data.nama;
        this.activeSingkatan = data.singkatan;
        this.activeKategori = data.kategori;
        this.activeKetua = data.ketua;
        this.activePembina = data.pembina;
        this.activeJadwal = data.jadwal;
        this.activeDesc = data.desc;
        this.activeImg = data.img;
        this.modalOpen = true;
    }
}" @keydown.escape.window="modalOpen = false" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16 space-y-10">

    <!-- ================= 1. HEADER HALAMAN ================= -->
    <div class="text-center max-w-3xl mx-auto space-y-4">
        <span class="inline-block px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold uppercase tracking-wider">
            Kemahasiswaan &amp; Organisasi
        </span>

        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
            ORMAWA &amp; Unit Kegiatan Mahasiswa
        </h1>

        <div class="flex items-center justify-center gap-2">
            <span class="w-8 h-[2px] bg-emerald-700 rounded-full"></span>
            <span class="w-2.5 h-2.5 border-2 border-amber-500 rounded-full"></span>
            <span class="w-8 h-[2px] bg-emerald-700 rounded-full"></span>
        </div>

        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Wadah pengembangan kepemimpinan, penalaran ilmiah, dakwah, seni budaya, olahraga, serta minat dan bakat mahasiswa <strong class="text-slate-800"><?= esc($namaKampus) ?></strong>.
        </p>
    </div>

    <!-- ================= 2. FILTER KATEGORI & PENCARIAN ================= -->
    <?php if (!empty($daftarUkm) && is_array($daftarUkm)) : ?>
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
            <!-- Tab Filter Kategori -->
            <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
                <?php foreach ($kategoriList as $kat) : ?>
                    <button type="button"
                        @click="filterKategori = <?= htmlspecialchars(json_encode($kat), ENT_QUOTES, 'UTF-8') ?>"
                        :class="filterKategori === <?= htmlspecialchars(json_encode($kat), ENT_QUOTES, 'UTF-8') ?> ? 'bg-emerald-700 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition">
                        <?= esc($kat) ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- Input Pencarian -->
            <div class="relative w-full md:w-72">
                <input type="text"
                    x-model="search"
                    placeholder="Cari ORMAWA, HMPS, atau UKM..."
                    class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:bg-white focus:border-emerald-600 focus:outline-none transition">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>

        <!-- ================= 3. GRID KARTU ORMAWA & UKM ================= -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($daftarUkm as $row) : ?>
                <?php
                $namaUkm   = $row['nama_ukm'] ?? $row['nama_ormawa'] ?? $row['nama'] ?? 'Unit Kegiatan Mahasiswa';
                $singkatan = $row['singkatan'] ?? $row['kode'] ?? '';
                $kategori  = $row['kategori'] ?? $row['jenis'] ?? 'UKM Mahasiswa';
                $ketua     = $row['ketua'] ?? $row['ketua_umum'] ?? '';
                $pembina   = $row['pembina'] ?? $row['dosen_pembina'] ?? '';
                $jadwal    = $row['jadwal'] ?? $row['jadwal_kegiatan'] ?? '';
                $deskripsi = trim(strip_tags((string)($row['deskripsi'] ?? $row['keterangan'] ?? 'Organisasi kemahasiswaan di lingkungan ' . $namaKampus . '.')));
                $urlFoto   = $getGambarUkm($row);

                $payloadDetail = [
                    'nama'      => $namaUkm,
                    'singkatan' => $singkatan,
                    'kategori'  => $kategori,
                    'ketua'     => $ketua,
                    'pembina'   => $pembina,
                    'jadwal'    => $jadwal,
                    'desc'      => $deskripsi,
                    'img'       => $urlFoto,
                ];
                ?>
                <div x-show="matchItem(<?= htmlspecialchars(json_encode($namaUkm . ' ' . $singkatan), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($kategori), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($deskripsi), ENT_QUOTES, 'UTF-8') ?>)"
                    x-transition
                    class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden hover:shadow-md hover:border-emerald-300 transition group flex flex-col justify-between">

                    <div>
                        <!-- Sampul / Logo UKM -->
                        <div class="relative aspect-video bg-emerald-950 overflow-hidden">
                            <img src="<?= esc($urlFoto) ?>"
                                alt="<?= esc($namaUkm) ?>"
                                @click="bukaDetail(<?= htmlspecialchars(json_encode($payloadDetail), ENT_QUOTES, 'UTF-8') ?>)"
                                class="w-full h-full object-cover cursor-pointer group-hover:scale-105 transition duration-500"
                                onerror="this.onerror=null; this.src='https://placehold.co/800x500/022c22/f59e0b?text=<?= urlencode($namaUkm) ?>';">

                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/75 via-transparent to-transparent pointer-events-none"></div>

                            <div class="absolute top-3 left-3 flex items-center gap-1.5">
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-700 text-white text-[10px] font-bold uppercase tracking-wider shadow">
                                    <?= esc($kategori) ?>
                                </span>
                                <?php if (!empty($singkatan)) : ?>
                                    <span class="px-2.5 py-1 rounded-lg bg-amber-500 text-emerald-950 text-[10px] font-extrabold uppercase tracking-wider shadow">
                                        <?= esc($singkatan) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Detail Informasi -->
                        <div class="p-5 space-y-2.5">
                            <h2 class="font-extrabold text-slate-800 text-base group-hover:text-emerald-700 transition leading-snug">
                                <?= esc($namaUkm) ?>
                            </h2>

                            <?php if (!empty($ketua)) : ?>
                                <p class="text-xs text-slate-500">
                                    Ketua Umum: <strong class="text-slate-700"><?= esc($ketua) ?></strong>
                                </p>
                            <?php endif; ?>

                            <p class="text-xs text-slate-600 leading-relaxed line-clamp-3">
                                <?= esc($deskripsi) ?>
                            </p>
                        </div>
                    </div>

                    <!-- Footer Kartu -->
                    <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[11px] font-medium text-slate-400"><?= esc($namaKampus) ?></span>
                        <button type="button"
                            @click="bukaDetail(<?= htmlspecialchars(json_encode($payloadDetail), ENT_QUOTES, 'UTF-8') ?>)"
                            class="text-xs font-extrabold text-emerald-700 hover:text-amber-600 transition">
                            Detail Organisasi &rarr;
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    <?php else : ?>
        <!-- Tampilan Default ORMAWA & UKM jika tabel database belum diisi -->
        <?php
        $defaultOrmawa = [
            [
                'kategori'  => 'ORMAWA',
                'singkatan' => 'SEMA & DEMA',
                'nama'      => 'Senat Mahasiswa & Dewan Eksekutif Mahasiswa',
                'deskripsi' => 'Lembaga legislatif dan eksekutif tertinggi mahasiswa di tingkat perguruan tinggi yang menyalurkan aspirasi mahasiswa serta mengoordinasikan program kerja kemahasiswaan.',
            ],
            [
                'kategori'  => 'HMPS',
                'singkatan' => 'HMPS',
                'nama'      => 'Himpunan Mahasiswa Program Studi',
                'deskripsi' => 'Organisasi kemahasiswaan di tingkat program studi sebagai wadah pengembangan keilmuan, diskusi akademik, dan penalaran ilmiah sesuai bidang studi.',
            ],
            [
                'kategori'  => 'UKM',
                'singkatan' => 'LDK',
                'nama'      => 'UKM Lembaga Dakwah Kampus',
                'deskripsi' => 'Unit kegiatan mahasiswa yang bergerak dalam pembinaan keislaman, kajian keagamaan, tahsin/tahfidz Al-Qur\'an, dan syiar Islam di lingkungan kampus dan masyarakat.',
            ],
            [
                'kategori'  => 'UKM',
                'singkatan' => 'PRAMUKA',
                'nama'      => 'UKM Racana Pramuka & Kepanduan',
                'deskripsi' => 'Wadah pembinaan karakter kepemimpinan, kemandirian, kepedulian sosial, serta pengabdian masyarakat melalui gerakan kepramukaan perguruan tinggi.',
            ],
            [
                'kategori'  => 'UKM',
                'singkatan' => 'SENI & OLAHRAGA',
                'nama'      => 'UKM Seni Budaya, Olahraga & Jurnalistik',
                'deskripsi' => 'Mengembangkan kreativitas mahasiswa dalam bidang seni islami, olahraga prestasi, literasi kepenulisan ilmiah, dan publikasi media kampus.',
            ],
            [
                'kategori'  => 'UKM',
                'singkatan' => 'KSR-PMI',
                'nama'      => 'UKM Korps Sukarela & Kepalangmerahan',
                'deskripsi' => 'Unit kegiatan mahasiswa yang berfokus pada pelatihan pertolongan pertama, kesiapsiagaan bencana, donor darah, dan aksi kemanusiaan.',
            ],
        ];
        ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($defaultOrmawa as $def) : ?>
                <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md hover:border-emerald-300 transition space-y-3.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200/70 text-[10px] font-bold uppercase tracking-wider">
                            <?= esc($def['kategori']) ?>
                        </span>
                        <span class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-800 border border-amber-200/80 text-[10px] font-extrabold uppercase tracking-wider">
                            <?= esc($def['singkatan']) ?>
                        </span>
                    </div>
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-800 leading-snug">
                        <?= esc($def['nama']) ?>
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        <?= esc($def['deskripsi']) ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- ================= 4. MODAL DETAIL ORMAWA / UKM ================= -->
    <div x-show="modalOpen"
        x-cloak
        @click.self="modalOpen = false"
        class="fixed inset-0 z-50 bg-emerald-950/85 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-2xl w-full overflow-hidden shadow-2xl border border-slate-200">
            <div class="relative h-52 bg-emerald-950">
                <img :src="activeImg" :alt="activeNama" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/90 via-emerald-950/30 to-transparent"></div>

                <button type="button" @click="modalOpen = false" aria-label="Tutup" class="absolute top-4 right-4 p-2 rounded-full bg-black/40 hover:bg-amber-500 text-white hover:text-emerald-950 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="absolute bottom-4 left-6 right-6 space-y-1.5">
                    <div class="flex items-center gap-2">
                        <span x-text="activeKategori" class="px-2.5 py-0.5 rounded-md bg-emerald-700 text-white text-[10px] font-bold uppercase tracking-wider"></span>
                        <span x-show="activeSingkatan" x-text="activeSingkatan" class="px-2.5 py-0.5 rounded-md bg-amber-500 text-emerald-950 text-[10px] font-extrabold uppercase tracking-wider"></span>
                    </div>
                    <h3 x-text="activeNama" class="text-xl font-extrabold text-white leading-snug"></h3>
                </div>
            </div>

            <div class="p-6 sm:p-8 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div x-show="activeKetua" class="p-3 rounded-xl bg-slate-50 border border-slate-200/70">
                        <span class="text-slate-400 block">Ketua Umum</span>
                        <strong class="text-slate-800" x-text="activeKetua"></strong>
                    </div>
                    <div x-show="activePembina" class="p-3 rounded-xl bg-slate-50 border border-slate-200/70">
                        <span class="text-slate-400 block">Dosen Pembina</span>
                        <strong class="text-slate-800" x-text="activePembina"></strong>
                    </div>
                    <div x-show="activeJadwal" class="sm:col-span-2 p-3 rounded-xl bg-emerald-50/70 border border-emerald-200/70">
                        <span class="text-emerald-700 font-bold block">Jadwal Kegiatan Rutin</span>
                        <span class="text-slate-700" x-text="activeJadwal"></span>
                    </div>
                </div>

                <p x-text="activeDesc" class="text-sm text-slate-600 leading-relaxed whitespace-pre-line"></p>

                <div class="pt-2 flex justify-end">
                    <button type="button" @click="modalOpen = false" class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl transition">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>