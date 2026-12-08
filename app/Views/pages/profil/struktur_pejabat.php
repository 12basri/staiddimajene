<?= $this->extend('pages/layout/main') ?>

<?= $this->section('content') ?>

<?php
try {
    $db = \Config\Database::connect();

    if (empty($identitas)) {
        $identitas = $profilKampus ?? $profilSekolah ?? ($db->table('profil_kampus')->get()->getRowArray() ?? []);
    }

    // Ambil data struktur pejabat jika belum dikirim dari controller
    if (empty($pejabat) && empty($struktur)) {
        $tabelPejabat = null;
        foreach (['struktur_pejabat', 'pejabat_kampus', 'pejabat'] as $tbl) {
            if ($db->tableExists($tbl)) {
                $tabelPejabat = $tbl;
                break;
            }
        }

        if ($tabelPejabat !== null) {
            $query = $db->table($tabelPejabat);
            if ($db->fieldExists('status', $tabelPejabat)) {
                $query->where('status', 'Aktif');
            }
            if ($db->fieldExists('urutan', $tabelPejabat)) {
                $query->orderBy('urutan', 'ASC');
            }
            $pejabat = $query->get()->getResultArray();
        }
    }
} catch (\Throwable $e) {
    $identitas = $identitas ?? [];
    $pejabat   = $pejabat ?? [];
}

$namaKampus    = $identitas['nama_kampus'] ?? $identitas['nama_sekolah'] ?? 'STAI DDI Majene';
$daftarPejabat = $pejabat ?? $struktur ?? [];

// Helper resolusi foto pejabat
$getFotoPejabat = static function (array $row): string {
    $nama = $row['nama'] ?? $row['nama_pejabat'] ?? $row['nama_lengkap'] ?? 'Pejabat';
    $file = trim((string)($row['foto'] ?? $row['gambar'] ?? ''));

    if ($file !== '') {
        if (str_starts_with($file, 'http://') || str_starts_with($file, 'https://')) {
            return $file;
        }
        foreach (['', 'uploads/pejabat/', 'uploads/struktur/', 'uploads/dosen/', 'uploads/profil/'] as $dir) {
            $path = $dir . ltrim($file, '/');
            if (is_file(FCPATH . $path)) {
                return base_url($path);
            }
        }
        return base_url('uploads/pejabat/' . ltrim($file, '/'));
    }

    return 'https://ui-avatars.com/api/?name=' . urlencode($nama) . '&background=022c22&color=f59e0b&size=256&bold=true';
};
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16 space-y-10">

    <!-- ================= 1. HEADER HALAMAN ================= -->
    <div class="text-center max-w-3xl mx-auto space-y-4">
        <span class="inline-block px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold uppercase tracking-wider">
            Profil Perguruan Tinggi
        </span>

        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
            Struktur Pejabat &amp; Pimpinan
        </h1>

        <div class="flex items-center justify-center gap-2">
            <span class="w-8 h-[2px] bg-emerald-700 rounded-full"></span>
            <span class="w-2.5 h-2.5 border-2 border-amber-500 rounded-full"></span>
            <span class="w-8 h-[2px] bg-emerald-700 rounded-full"></span>
        </div>

        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Jajaran pimpinan struktural, pengelola program studi, serta ketua lembaga dan unit pelaksana teknis di lingkungan <strong class="text-slate-800"><?= esc($namaKampus) ?></strong>.
        </p>
    </div>

    <!-- ================= 2. DAFTAR PEJABAT STRUKTURAL ================= -->
    <?php if (!empty($daftarPejabat) && is_array($daftarPejabat)) : ?>
        <?php
        // Pisahkan pimpinan utama (urutan 1 / Ketua) jika ada
        $pimpinanUtama = $daftarPejabat[0];
        $jajaranLain   = array_slice($daftarPejabat, 1);
        ?>

        <!-- Kartu Pimpinan Tertinggi (Ketua STAI) -->
        <div class="max-w-md mx-auto">
            <?php
            $namaUtama    = $pimpinanUtama['nama'] ?? $pimpinanUtama['nama_pejabat'] ?? $pimpinanUtama['nama_lengkap'] ?? 'Ketua STAI DDI Majene';
            $jabatanUtama = $pimpinanUtama['jabatan'] ?? 'Ketua STAI DDI Majene';
            $nidnUtama    = $pimpinanUtama['nidn'] ?? $pimpinanUtama['nip'] ?? '';
            $fotoUtama    = $getFotoPejabat($pimpinanUtama);
            ?>
            <div class="bg-gradient-to-b from-emerald-950 to-emerald-900 text-white rounded-3xl p-7 shadow-xl border border-emerald-800 text-center space-y-4 relative overflow-hidden">
                <div class="absolute -right-8 -top-8 w-32 h-32 bg-amber-500/15 rounded-full blur-xl pointer-events-none"></div>

                <div class="w-32 h-32 mx-auto rounded-2xl overflow-hidden border-4 border-amber-400/80 shadow-lg bg-emerald-950 relative z-10">
                    <img src="<?= esc($fotoUtama) ?>"
                        alt="<?= esc($namaUtama) ?>"
                        class="w-full h-full object-cover object-top"
                        onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=<?= urlencode($namaUtama) ?>&background=022c22&color=f59e0b&size=256';">
                </div>

                <div class="space-y-1.5 relative z-10">
                    <span class="inline-block px-3 py-1 rounded-full bg-amber-500 text-emerald-950 text-[11px] font-extrabold uppercase tracking-wider">
                        <?= esc($jabatanUtama) ?>
                    </span>
                    <h2 class="text-lg sm:text-xl font-extrabold text-white pt-1">
                        <?= esc($namaUtama) ?>
                    </h2>
                    <?php if (!empty($nidnUtama)) : ?>
                        <p class="text-xs text-emerald-200/80 font-medium">
                            NIDN/NUPTK: <?= esc($nidnUtama) ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Grid Wakil Ketua, Kaprodi, Ketua Lembaga & Unit -->
        <?php if (!empty($jajaranLain)) : ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 pt-2">
                <?php foreach ($jajaranLain as $item) : ?>
                    <?php
                    $nama    = $item['nama'] ?? $item['nama_pejabat'] ?? $item['nama_lengkap'] ?? '-';
                    $jabatan = $item['jabatan'] ?? 'Pejabat Struktural';
                    $nidn    = $item['nidn'] ?? $item['nip'] ?? '';
                    $foto    = $getFotoPejabat($item);
                    ?>
                    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md hover:border-emerald-300 transition text-center space-y-4 flex flex-col justify-between">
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
                                <h3 class="text-base font-extrabold text-slate-800 leading-snug">
                                    <?= esc($nama) ?>
                                </h3>
                            </div>
                        </div>

                        <?php if (!empty($nidn)) : ?>
                            <div class="pt-3 border-t border-slate-100 text-[11px] text-slate-500">
                                NIDN/NUPTK: <span class="font-semibold text-slate-700"><?= esc($nidn) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    <?php else : ?>
        <!-- Tampilan Kosong (Empty State) jika tabel struktur pejabat belum diisi -->
        <div class="bg-white rounded-3xl p-10 sm:p-14 border border-slate-200/80 shadow-sm text-center max-w-2xl mx-auto space-y-4">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <h2 class="text-xl font-extrabold text-slate-800">Data Struktur Pejabat Belum Tersedia</h2>
            <p class="text-sm text-slate-500 leading-relaxed">
                Informasi susunan pimpinan dan pejabat struktural <?= esc($namaKampus) ?> sedang dalam proses pembaruan oleh administrator.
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