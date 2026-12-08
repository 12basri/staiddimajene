<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Edit Slider Beranda</h2>
        <p class="text-xs text-slate-500 mt-1">Perbarui informasi slide utama hero carousel STAI DDI Majene.</p>
    </div>
    <a href="<?= base_url('admin/slider') ?>" class="inline-flex items-center justify-center px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-xl transition">
        &larr; Kembali
    </a>
</div>

<?php if (session()->getFlashdata('error')) : ?>
    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs font-medium">
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<form action="<?= base_url('admin/slider/update/' . $slider['id']) ?>" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
    <?= csrf_field() ?>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Slider <span class="text-red-500">*</span></label>
        <input type="text" name="judul" required value="<?= esc(old('judul', $slider['judul'] ?? '')) ?>"
            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Singkat (Opsional)</label>
        <textarea name="deskripsi" rows="3" placeholder="Keterangan singkat yang tampil di atas gambar slider..."
            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none"><?= esc(old('deskripsi', $slider['deskripsi'] ?? '')) ?></textarea>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Link Tujuan (Opsional)</label>
            <input type="url" name="link" value="<?= esc(old('link', $slider['link'] ?? '')) ?>" placeholder="https://staiddimajene.ac.id/pmb"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Urutan Tampil</label>
            <input type="number" name="urutan" value="<?= esc(old('urutan', $slider['urutan'] ?? 0)) ?>" min="0"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Status</label>
            <select name="status" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <?php $st = strtolower(old('status', $slider['status'] ?? 'aktif')); ?>
                <option value="aktif" <?= $st === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="nonaktif" <?= $st === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Gambar Slider (Kosongkan jika tidak diganti)</label>
        <?php if (!empty($slider['gambar'])) : ?>
            <?php
            $srcPreview = is_file(FCPATH . 'uploads/slider/' . $slider['gambar'])
                ? base_url('uploads/slider/' . $slider['gambar'])
                : base_url('uploads/banner/' . $slider['gambar']);
            ?>
            <div class="mb-2">
                <img src="<?= esc($srcPreview) ?>" alt="Preview Slider" class="w-56 h-28 rounded-lg object-cover border border-slate-200">
            </div>
        <?php endif; ?>
        <input type="file" name="gambar" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition cursor-pointer">
        <p class="text-[11px] text-slate-400 mt-1">Rekomendasi ukuran rasio lebar (landscape), misalnya 1600 &times; 600 piksel.</p>
    </div>

    <div class="pt-3 border-t border-slate-100 flex justify-end space-x-3">
        <a href="<?= base_url('admin/slider') ?>" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-md transition">
            Update Slider
        </button>
    </div>
</form>

<?= $this->endSection() ?>