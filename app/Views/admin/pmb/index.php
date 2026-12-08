<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Header Halaman -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Penerimaan Mahasiswa Baru (PMB)</h2>
        <p class="text-xs text-slate-500 mt-1">Verifikasi dan kelola data calon mahasiswa baru STAI DDI Majene.</p>
    </div>

    <!-- Filter Status Seleksi -->
    <form method="GET" action="<?= base_url('admin/pmb') ?>" class="flex items-center gap-2">
        <select name="status" onchange="this.form.submit()" class="px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:border-emerald-600 focus:outline-none">
            <option value="">Semua Status (<?= $totalSemua ?? 0 ?>)</option>
            <option value="Menunggu Verifikasi" <?= ($statusFilter ?? '') === 'Menunggu Verifikasi' ? 'selected' : '' ?>>Menunggu Verifikasi (<?= $totalMenunggu ?? 0 ?>)</option>
            <option value="Lulus" <?= ($statusFilter ?? '') === 'Lulus' ? 'selected' : '' ?>>Lulus (<?= $totalLulus ?? 0 ?>)</option>
            <option value="Cadangan" <?= ($statusFilter ?? '') === 'Cadangan' ? 'selected' : '' ?>>Cadangan</option>
            <option value="Tidak Lulus" <?= ($statusFilter ?? '') === 'Tidak Lulus' ? 'selected' : '' ?>>Tidak Lulus</option>
        </select>
    </form>
</div>

<!-- Flash Message -->
<?php if (session()->getFlashdata('success')) : ?>
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-medium">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')) : ?>
    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs font-medium">
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<!-- Tabel Data Pendaftar -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                    <th class="py-3.5 px-4">No</th>
                    <th class="py-3.5 px-4">No. Pendaftaran &amp; Nama</th>
                    <th class="py-3.5 px-4">Asal Sekolah / Madrasah</th>
                    <th class="py-3.5 px-4">Pilihan Program Studi</th>
                    <th class="py-3.5 px-4">Jalur / Tahun</th>
                    <th class="py-3.5 px-4">Status Seleksi</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                <?php if (!empty($pendaftar)) : ?>
                    <?php $no = 1;
                    foreach ($pendaftar as $row) : ?>
                        <?php
                        $status     = $row['status_seleksi'] ?? 'Menunggu Verifikasi';
                        $badgeClass = match ($status) {
                            'Lulus'       => 'bg-emerald-50 text-emerald-700',
                            'Cadangan'    => 'bg-teal-50 text-teal-700',
                            'Tidak Lulus' => 'bg-red-50 text-red-600',
                            default       => 'bg-amber-50 text-amber-700',
                        };
                        ?>
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 text-slate-500"><?= $no++ ?></td>
                            <td class="py-3 px-4">
                                <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">
                                    <?= esc($row['no_pendaftaran']) ?>
                                </span>
                                <p class="font-bold text-slate-800 mt-1"><?= esc($row['nama_lengkap']) ?></p>
                                <p class="text-[11px] text-slate-400">HP: <?= esc($row['no_hp_mahasiswa'] ?? '-') ?></p>
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-600">
                                <p class="font-medium"><?= esc($row['asal_sekolah_madrasah'] ?? '-') ?></p>
                                <p class="text-[11px] text-slate-400">NIK/NISN: <?= esc($row['nik_nisn'] ?? '-') ?></p>
                            </td>
                            <td class="py-3 px-4 text-xs">
                                <p class="font-semibold text-slate-700">1. <?= esc($row['nama_prodi_1'] ?? '-') ?></p>
                                <?php if (!empty($row['nama_prodi_2'])) : ?>
                                    <p class="text-slate-500 mt-0.5">2. <?= esc($row['nama_prodi_2']) ?></p>
                                <?php endif; ?>
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-600">
                                <p class="font-semibold"><?= esc($row['jalur_masuk'] ?? 'Reguler') ?></p>
                                <p class="text-[11px] text-slate-400">TA: <?= esc($row['tahun_akademik'] ?? '-') ?></p>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold <?= $badgeClass ?>">
                                    <?= esc($status) ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                <a href="<?= base_url('admin/pmb/detail/' . $row['id_pendaftar']) ?>" class="inline-block px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-semibold rounded-lg transition">Detail &amp; Verifikasi</a>
                                <a href="<?= base_url('admin/pmb/hapus/' . $row['id_pendaftar']) ?>" onclick="return confirm('Yakin ingin menghapus data pendaftar ini?')" class="inline-block px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold rounded-lg transition">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="7" class="py-8 text-center text-xs text-slate-400">Belum ada data calon mahasiswa baru yang mendaftar.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>