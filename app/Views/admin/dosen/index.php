<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Header Halaman -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Dosen &amp; Tenaga Kependidikan</h2>
        <p class="text-xs text-slate-500 mt-1">Kelola data pimpinan, dosen tetap, dosen luar biasa, dan staf akademik STAI DDI Majene.</p>
    </div>
    <a href="<?= base_url('admin/profil/dosen/tambah') ?>" class="inline-flex items-center justify-center px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
        + Tambah Dosen / Tendik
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
                    <th class="py-3.5 px-4">Foto</th>
                    <th class="py-3.5 px-4">Nama &amp; NIDN/NUPTK</th>
                    <th class="py-3.5 px-4">Kategori</th>
                    <th class="py-3.5 px-4">Jabatan / Homebase Prodi</th>
                    <th class="py-3.5 px-4">Pendidikan</th>
                    <th class="py-3.5 px-4">Status</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                <?php if (!empty($dosen)) : ?>
                    <?php $no = 1; foreach ($dosen as $row) : ?>
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 text-slate-500"><?= $no++ ?></td>
                            <td class="py-3 px-4">
                                <div class="w-10 h-10 rounded-full bg-slate-100 overflow-hidden border border-slate-200">
                                    <?php if (!empty($row['foto'])) : ?>
                                        <img src="<?= base_url('uploads/dosen/' . $row['foto']) ?>" alt="<?= esc($row['nama']) ?>" class="w-full h-full object-cover">
                                    <?php else : ?>
                                        <div class="w-full h-full flex items-center justify-center text-xs font-bold text-slate-400">
                                            <?= strtoupper(substr($row['nama'], 0, 1)) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <p class="font-bold text-slate-800"><?= esc($row['nama']) ?></p>
                                <p class="text-xs text-slate-400">NIDN: <?= esc($row['nidn_nuptk'] ?: '-') ?></p>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700">
                                    <?= esc($row['kategori']) ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-slate-600 text-xs"><?= esc($row['jabatan_homebase']) ?></td>
                            <td class="py-3 px-4 text-slate-600 text-xs font-semibold"><?= esc($row['pendidikan_terakhir'] ?: '-') ?></td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold <?= $row['status'] === 'Aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600' ?>">
                                    <?= esc($row['status']) ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right space-x-2">
                                <a href="<?= base_url('admin/profil/dosen/edit/' . $row['id_pegawai']) ?>" class="inline-block px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-semibold rounded-lg transition">Edit</a>
                                <a href="<?= base_url('admin/profil/dosen/hapus/' . $row['id_pegawai']) ?>" onclick="return confirm('Yakin ingin menghapus data ini?')" class="inline-block px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold rounded-lg transition">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="8" class="py-8 text-center text-xs text-slate-400">Belum ada data dosen atau tenaga kependidikan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>