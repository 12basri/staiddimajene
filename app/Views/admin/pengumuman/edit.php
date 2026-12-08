<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Edit Pengumuman</h2>
        <p class="text-xs text-slate-500 mt-1">Perbarui pengumuman atau surat edaran resmi STAI DDI Majene.</p>
    </div>
    <a href="<?= base_url('admin/pengumuman') ?>" class="inline-flex items-center justify-center px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-xl transition">
        &larr; Kembali
    </a>
</div>

<form action="<?= base_url('admin/pengumuman/update/' . $pengumuman['id_pengumuman']) ?>" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
    <?= csrf_field() ?>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Pengumuman / Edaran <span class="text-red-500">*</span></label>
        <input type="text" name="judul" required value="<?= esc($pengumuman['judul']) ?>"
            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Unit / Penulis</label>
            <input type="text" name="penulis" value="<?= esc($pengumuman['penulis'] ?? '') ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal</label>
            <input type="date" name="tanggal" value="<?= esc($pengumuman['tanggal'] ?? date('Y-m-d')) ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Status</label>
            <select name="status" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <?php $st = $pengumuman['status'] ?? 'Publish'; ?>
                <option value="Publish" <?= $st === 'Publish' ? 'selected' : '' ?>>Publish</option>
                <option value="Draft" <?= $st === 'Draft' ? 'selected' : '' ?>>Draft</option>
            </select>
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">File Lampiran (Opsional)</label>
        <?php if (!empty($pengumuman['file_lampiran'])) : ?>
            <p class="text-xs text-slate-500 mb-2">File saat ini: <a href="<?= base_url('uploads/pengumuman/' . $pengumuman['file_lampiran']) ?>" target="_blank" class="text-emerald-700 font-semibold underline"><?= esc($pengumuman['file_lampiran']) ?></a></p>
        <?php endif; ?>
        <input type="file" name="file_lampiran" accept=".pdf,image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition cursor-pointer">
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Isi Pengumuman <span class="text-red-500">*</span></label>
        <textarea name="isi" rows="8" required
            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none"><?= esc($pengumuman['isi'] ?? '') ?></textarea>
    </div>

    <div class="pt-3 border-t border-slate-100 flex justify-end space-x-3">
        <a href="<?= base_url('admin/pengumuman') ?>" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-md transition">
            Update Pengumuman
        </button>
    </div>
</form>

<?= $this->endSection() ?>