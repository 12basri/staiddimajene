<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Header Halaman -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Banner Informasi &amp; Promosi</h2>
        <p class="text-xs text-slate-500 mt-1">Kelola banner pengumuman, PMB, dan informasi kampus STAI DDI Majene.</p>
    </div>
    <a href="<?= base_url('admin/banner/tambah') ?>" class="inline-flex items-center justify-center px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
        + Tambah Banner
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

<!-- Tabel Data Banner -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                    <th class="py-3.5 px-4 w-12">No</th>
                    <th class="py-3.5 px-4">Preview Banner</th>
                    <th class="py-3.5 px-4">Judul &amp; Tautan</th>
                    <th class="py-3.5 px-4">Posisi</th>
                    <th class="py-3.5 px-4 text-center">Urutan</th>
                    <th class="py-3.5 px-4">Status</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                <?php if (!empty($banner) && is_array($banner)) : ?>
                    <?php $no = 1;
                    foreach ($banner as $row) : ?>
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 text-slate-500"><?= $no++ ?></td>
                            <td class="py-3 px-4">
                                <div class="w-32 h-16 rounded-lg bg-slate-100 overflow-hidden border border-slate-200">
                                    <?php if (!empty($row['gambar'])) : ?>
                                        <img src="<?= base_url('uploads/banner/' . $row['gambar']) ?>"
                                            alt="<?= esc($row['judul'] ?? 'Banner') ?>"
                                            class="w-full h-full object-cover"
                                            onerror="this.onerror=null; this.src='https://placehold.co/320x160/022c22/f59e0b?text=Banner';">
                                    <?php else : ?>
                                        <div class="w-full h-full flex items-center justify-center text-[10px] text-slate-400">No Image</div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="py-3 px-4 max-w-md">
                                <p class="font-bold text-slate-800"><?= esc($row['judul'] ?? 'Tanpa Judul') ?></p>
                                <?php if (!empty($row['subjudul'])) : ?>
                                    <p class="text-xs text-slate-500 line-clamp-1 mt-0.5"><?= esc($row['subjudul']) ?></p>
                                <?php endif; ?>
                                <?php if (!empty($row['link'])) : ?>
                                    <a href="<?= esc($row['link']) ?>" target="_blank" rel="noopener noreferrer" class="inline-block text-[11px] text-emerald-700 hover:underline mt-0.5">
                                        <?= esc($row['link']) ?>
                                    </a>
                                <?php else : ?>
                                    <span class="block text-[11px] text-slate-400 mt-0.5">Tanpa tautan</span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 capitalize">
                                    <?= esc($row['posisi'] ?? 'tengah') ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200/80">
                                    <?= esc($row['urutan'] ?? 0) ?>
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold capitalize <?= strtolower($row['status'] ?? 'aktif') === 'aktif' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/70' : 'bg-red-50 text-red-600 border border-red-200/70' ?>">
                                    <?= esc($row['status'] ?? 'aktif') ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                <a href="<?= base_url('admin/banner/edit/' . $row['id']) ?>" class="inline-block px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-semibold rounded-lg transition">Edit</a>
                                <a href="<?= base_url('admin/banner/hapus/' . $row['id']) ?>" onclick="return confirm('Yakin ingin menghapus banner ini?')" class="inline-block px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold rounded-lg transition">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="7" class="py-10 text-center text-xs text-slate-400">Belum ada data banner.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>