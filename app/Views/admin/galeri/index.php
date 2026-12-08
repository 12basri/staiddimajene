<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Header Halaman -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Galeri Foto &amp; Video Kampus</h2>
        <p class="text-xs text-slate-500 mt-1">Kelola dokumentasi foto kegiatan dan video embed YouTube STAI DDI Majene.</p>
    </div>
    <a href="<?= base_url('admin/galeri/tambah') ?>" class="inline-flex items-center justify-center px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
        + Tambah Galeri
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

<!-- Grid Galeri -->
<?php if (!empty($galeri)) : ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($galeri as $row) : ?>
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col">
                <!-- Preview Media -->
                <div class="aspect-video bg-slate-100 relative overflow-hidden">
                    <?php if (($row['tipe'] ?? 'Foto') === 'Video') : ?>
                        <iframe src="<?= esc($row['file_atau_url']) ?>" title="<?= esc($row['judul']) ?>" class="w-full h-full border-0" allowfullscreen loading="lazy"></iframe>
                    <?php else : ?>
                        <img src="<?= base_url('uploads/galeri/' . $row['file_atau_url']) ?>" alt="<?= esc($row['judul']) ?>" class="w-full h-full object-cover">
                    <?php endif; ?>
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider shadow-sm <?= ($row['tipe'] ?? 'Foto') === 'Video' ? 'bg-red-600 text-white' : 'bg-emerald-700 text-white' ?>">
                        <?= esc($row['tipe'] ?? 'Foto') ?>
                    </span>
                </div>

                <!-- Konten -->
                <div class="p-4 flex-1 flex flex-col justify-between">
                    <div>
                        <p class="text-[11px] text-slate-400 mb-1"><?= esc($row['tanggal'] ?? '-') ?></p>
                        <h3 class="font-bold text-slate-800 text-sm line-clamp-1"><?= esc($row['judul']) ?></h3>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2"><?= esc($row['keterangan'] ?? '-') ?></p>
                    </div>

                    <div class="pt-4 mt-4 border-t border-slate-100 flex justify-end space-x-2">
                        <a href="<?= base_url('admin/galeri/edit/' . $row['id_galeri']) ?>" class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-semibold rounded-lg transition">Edit</a>
                        <a href="<?= base_url('admin/galeri/hapus/' . $row['id_galeri']) ?>" onclick="return confirm('Yakin ingin menghapus item galeri ini?')" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold rounded-lg transition">Hapus</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else : ?>
    <div class="bg-white rounded-2xl border border-slate-200/80 p-10 text-center text-xs text-slate-400">
        Belum ada dokumentasi foto atau video di galeri kampus.
    </div>
<?php endif; ?>

<?= $this->endSection() ?>