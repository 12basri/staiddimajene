<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Header Halaman -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">UKM &amp; Organisasi Mahasiswa</h2>
        <p class="text-xs text-slate-500 mt-1">Kelola data BEM/DEMA, HMPS, dan Unit Kegiatan Mahasiswa STAI DDI Majene.</p>
    </div>
    <a href="<?= base_url('admin/ukm/tambah') ?>" class="inline-flex items-center justify-center px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
        + Tambah UKM / Organisasi
    </a>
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

<!-- Tabel Data -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                    <th class="py-3.5 px-4">No</th>
                    <th class="py-3.5 px-4">Foto / Logo</th>
                    <th class="py-3.5 px-4">Nama Organisasi / UKM</th>
                    <th class="py-3.5 px-4">Kategori</th>
                    <th class="py-3.5 px-4">Ketua Umum &amp; Pembina</th>
                    <th class="py-3.5 px-4">Status</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                <?php if (!empty($ukm)) : ?>
                    <?php $no = 1;
                    foreach ($ukm as $row) : ?>
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 text-slate-500"><?= $no++ ?></td>
                            <td class="py-3 px-4">
                                <div class="w-12 h-12 rounded-xl bg-slate-100 overflow-hidden border border-slate-200 flex items-center justify-center">
                                    <?php if (!empty($row['foto'])) : ?>
                                        <img src="<?= base_url('uploads/ukm/' . $row['foto']) ?>" alt="<?= esc($row['nama_ukm']) ?>" class="w-full h-full object-cover">
                                    <?php else : ?>
                                        <span class="text-xs font-bold text-emerald-700"><?= strtoupper(substr($row['nama_ukm'], 0, 2)) ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <p class="font-bold text-slate-800"><?= esc($row['nama_ukm']) ?></p>
                                <p class="text-xs text-slate-400 line-clamp-1"><?= esc($row['deskripsi'] ?? '-') ?></p>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700">
                                    <?= esc($row['kategori'] ?? 'Unit Kegiatan Mahasiswa') ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-600">
                                <p class="font-semibold text-slate-700">Ketua: <?= esc($row['ketua_umum'] ?? '-') ?></p>
                                <p class="text-[11px] text-slate-400">Pembina: <?= esc($row['pembina'] ?? '-') ?></p>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold <?= ($row['status'] ?? 'Aktif') === 'Aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600' ?>">
                                    <?= esc($row['status'] ?? 'Aktif') ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                <a href="<?= base_url('admin/ukm/edit/' . $row['id_ukm']) ?>" class="inline-block px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-semibold rounded-lg transition">Edit</a>
                                <a href="<?= base_url('admin/ukm/hapus/' . $row['id_ukm']) ?>" onclick="return confirm('Yakin ingin menghapus data UKM / Organisasi ini?')" class="inline-block px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold rounded-lg transition">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="7" class="py-8 text-center text-xs text-slate-400">Belum ada data UKM atau Organisasi Mahasiswa.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>