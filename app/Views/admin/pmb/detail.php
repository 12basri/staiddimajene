<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Header Halaman -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Detail &amp; Verifikasi Pendaftar PMB</h2>
        <p class="text-xs text-slate-500 mt-1">No. Pendaftaran: <strong class="text-emerald-700"><?= esc($pendaftar['no_pendaftaran']) ?></strong></p>
    </div>
    <a href="<?= base_url('admin/pmb') ?>" class="inline-flex items-center justify-center px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-xl transition">
        &larr; Kembali ke Daftar
    </a>
</div>

<?php if (session()->getFlashdata('success')) : ?>
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-medium">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Kolom Kiri: Biodata & Pilihan Prodi -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
            <h3 class="font-bold text-slate-800 text-sm border-b border-slate-100 pb-3 mb-4">Biodata Calon Mahasiswa</h3>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-xs">
                <div>
                    <dt class="text-slate-400">Nama Lengkap</dt>
                    <dd class="font-bold text-slate-800 mt-0.5"><?= esc($pendaftar['nama_lengkap']) ?></dd>
                </div>
                <div>
                    <dt class="text-slate-400">NIK / NISN</dt>
                    <dd class="font-semibold text-slate-700 mt-0.5"><?= esc($pendaftar['nik_nisn'] ?? '-') ?></dd>
                </div>
                <div>
                    <dt class="text-slate-400">Tempat, Tanggal Lahir</dt>
                    <dd class="font-semibold text-slate-700 mt-0.5"><?= esc($pendaftar['tempat_lahir'] ?? '-') ?>, <?= esc($pendaftar['tanggal_lahir'] ?? '-') ?></dd>
                </div>
                <div>
                    <dt class="text-slate-400">Jenis Kelamin</dt>
                    <dd class="font-semibold text-slate-700 mt-0.5"><?= ($pendaftar['jenis_kelamin'] ?? '') === 'L' ? 'Laki-laki' : 'Perempuan' ?></dd>
                </div>
                <div>
                    <dt class="text-slate-400">No. HP / WhatsApp Mahasiswa</dt>
                    <dd class="font-semibold text-slate-700 mt-0.5"><?= esc($pendaftar['no_hp_mahasiswa'] ?? '-') ?></dd>
                </div>
                <div>
                    <dt class="text-slate-400">Tahun Akademik</dt>
                    <dd class="font-semibold text-slate-700 mt-0.5"><?= esc($pendaftar['tahun_akademik'] ?? '-') ?></dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-slate-400">Alamat Lengkap</dt>
                    <dd class="font-semibold text-slate-700 mt-0.5"><?= esc($pendaftar['alamat'] ?? '-') ?></dd>
                </div>
            </dl>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
            <h3 class="font-bold text-slate-800 text-sm border-b border-slate-100 pb-3 mb-4">Asal Sekolah, Program Studi &amp; Orang Tua</h3>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-xs">
                <div>
                    <dt class="text-slate-400">Asal Sekolah / Madrasah</dt>
                    <dd class="font-bold text-slate-800 mt-0.5"><?= esc($pendaftar['asal_sekolah_madrasah'] ?? '-') ?></dd>
                </div>
                <div>
                    <dt class="text-slate-400">Jalur Masuk</dt>
                    <dd class="font-semibold text-slate-700 mt-0.5"><?= esc($pendaftar['jalur_masuk'] ?? 'Reguler') ?></dd>
                </div>
                <div>
                    <dt class="text-slate-400">Pilihan Program Studi 1</dt>
                    <dd class="font-bold text-emerald-700 mt-0.5"><?= esc($pendaftar['nama_prodi_1'] ?? '-') ?></dd>
                </div>
                <div>
                    <dt class="text-slate-400">Pilihan Program Studi 2</dt>
                    <dd class="font-semibold text-slate-700 mt-0.5"><?= esc($pendaftar['nama_prodi_2'] ?? '-') ?></dd>
                </div>
                <div>
                    <dt class="text-slate-400">Nama Orang Tua / Wali</dt>
                    <dd class="font-semibold text-slate-700 mt-0.5"><?= esc($pendaftar['nama_orang_tua'] ?? '-') ?></dd>
                </div>
                <div>
                    <dt class="text-slate-400">No. HP Orang Tua / Wali</dt>
                    <dd class="font-semibold text-slate-700 mt-0.5"><?= esc($pendaftar['no_hp_ortu'] ?? '-') ?></dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- Kolom Kanan: Keputusan Seleksi Panitia PMB -->
    <div>
        <form action="<?= base_url('admin/pmb/verifikasi/' . $pendaftar['id_pendaftar']) ?>" method="POST" class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
            <?= csrf_field() ?>
            <h3 class="font-bold text-slate-800 text-sm border-b border-slate-100 pb-3">Keputusan Panitia PMB</h3>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Status Seleksi</label>
                <select name="status_seleksi" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                    <?php $st = $pendaftar['status_seleksi'] ?? 'Menunggu Verifikasi'; ?>
                    <option value="Menunggu Verifikasi" <?= $st === 'Menunggu Verifikasi' ? 'selected' : '' ?>>Menunggu Verifikasi</option>
                    <option value="Lulus" <?= $st === 'Lulus' ? 'selected' : '' ?>>Lulus</option>
                    <option value="Cadangan" <?= $st === 'Cadangan' ? 'selected' : '' ?>>Cadangan</option>
                    <option value="Tidak Lulus" <?= $st === 'Tidak Lulus' ? 'selected' : '' ?>>Tidak Lulus</option>
                </select>
            </div>

            <button type="submit" class="w-full py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-md transition">
                Simpan Status Seleksi
            </button>
        </form>
    </div>
</div>

<?= $this->endSection() ?>