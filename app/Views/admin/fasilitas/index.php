<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Header Halaman -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Sarana &amp; Prasarana Kampus</h2>
        <p class="text-xs text-slate-500 mt-1">Kelola fasilitas ruang kuliah, laboratorium, perpustakaan, dan masjid kampus STAI DDI Majene.</p>
    </div>
    <a href="<?= base_url('admin/profil/fasilitas/tambah') ?>" class="inline-flex items-center justify-center px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
        + Tambah Fasilitas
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
                    <th class="py-3.5 px-4">Nama Fasilitas</th>
                    <th class="py-3.5 px-4">Kategori</th>
                    <th class="py-3.5 px-4">Jumlah</th>
                    <th class="py-3.5 px-4">Kondisi</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                <?php if (!empty($fasilitas)) : ?>
                    <?php $no = 1;
                    foreach ($fasilitas as $row) : ?>
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 text-slate-500"><?= $no++ ?></td>
                            <td class="py-3 px-4">
                                <div class="w-16 h-12 rounded-lg bg-slate-100 overflow-hidden border border-slate-200">
                                    <?php if (!empty($row['foto'])) : ?>
                                        <img src="<?= base_url('uploads/fasilitas/' . $row['foto']) ?>" alt="<?= esc($row['nama_fasilitas']) ?>" class="w-full h-full object-cover">
                                    <?php else : ?>
                                        <div class="w-full h-full flex items-center justify-center text-[10px] text-slate-400">No Image</div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <p class="font-bold text-slate-800"><?= esc($row['nama_fasilitas']) ?></p>
                                <p class="text-xs text-slate-400 line-clamp-1"><?= esc($row['deskripsi'] ?: '-') ?></p>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700">
                                    <?= esc($row['kategori']) ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-slate-700 font-semibold text-xs"><?= esc($row['jumlah']) ?> Unit</td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold <?= $row['kondisi'] === 'Baik' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' ?>">
                                    <?= esc($row['kondisi']) ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                <a href="<?= base_url('admin/profil/fasilitas/edit/' . $row['id_fasilitas']) ?>" class="inline-block px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-semibold rounded-lg transition">Edit</a>
                                <a href="<?= base_url('admin/profil/fasilitas/hapus/' . $row['id_fasilitas']) ?>" onclick="return confirm('Yakin ingin menghapus fasilitas ini?')" class="inline-block px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold rounded-lg transition">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="7" class="py-8 text-center text-xs text-slate-400">Belum ada data sarana dan prasarana kampus.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>