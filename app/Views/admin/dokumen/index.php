<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Header Halaman -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Dokumen &amp; Arsip Kampus</h2>
        <p class="text-xs text-slate-500 mt-1">Kelola dokumen pedoman akademik, SK &amp; edaran, brosur PMB, dan jurnal LPPM STAI DDI Majene.</p>
    </div>
    <a href="<?= base_url('admin/dokumen/tambah') ?>" class="inline-flex items-center justify-center px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
        + Unggah Dokumen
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
                    <th class="py-3.5 px-4">Judul &amp; Nomor Dokumen</th>
                    <th class="py-3.5 px-4">Kategori</th>
                    <th class="py-3.5 px-4">Info File</th>
                    <th class="py-3.5 px-4">Akses</th>
                    <th class="py-3.5 px-4">Tanggal</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                <?php if (!empty($dokumen)) : ?>
                    <?php $no = 1; foreach ($dokumen as $row) : ?>
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 text-slate-500"><?= $no++ ?></td>
                            <td class="py-3 px-4">
                                <p class="font-bold text-slate-800"><?= esc($row['judul']) ?></p>
                                <?php if (!empty($row['nomor_dokumen'])) : ?>
                                    <p class="text-[11px] text-slate-400">No: <?= esc($row['nomor_dokumen']) ?></p>
                                <?php endif; ?>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 whitespace-nowrap">
                                    <?= esc($row['kategori'] ?? 'Lainnya') ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-600">
                                <span class="font-bold text-slate-700"><?= esc($row['tipe_file'] ?? 'FILE') ?></span>
                                <span class="text-slate-400">(<?= esc($row['ukuran_file'] ?? '-') ?>)</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold <?= ($row['akses'] ?? 'Publik') === 'Publik' ? 'bg-teal-50 text-teal-700' : 'bg-amber-50 text-amber-700' ?>">
                                    <?= esc($row['akses'] ?? 'Publik') ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-500 whitespace-nowrap"><?= esc($row['tanggal_upload'] ?? '-') ?></td>
                            <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                <?php if (!empty($row['nama_file'])) : ?>
                                    <a href="<?= base_url('uploads/dokumen/' . $row['nama_file']) ?>" target="_blank" class="inline-block px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-semibold rounded-lg transition">Unduh</a>
                                <?php endif; ?>
                                <a href="<?= base_url('admin/dokumen/edit/' . $row['id_dokumen']) ?>" class="inline-block px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-semibold rounded-lg transition">Edit</a>
                                <a href="<?= base_url('admin/dokumen/hapus/' . $row['id_dokumen']) ?>" onclick="return confirm('Yakin ingin menghapus dokumen arsip ini?')" class="inline-block px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold rounded-lg transition">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="7" class="py-8 text-center text-xs text-slate-400">Belum ada dokumen arsip yang diunggah.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>