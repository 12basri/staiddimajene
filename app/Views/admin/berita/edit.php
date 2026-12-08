<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Edit Berita Kampus</h2>
        <p class="text-xs text-slate-500 mt-1">Perbarui konten berita STAI DDI Majene.</p>
    </div>
    <a href="<?= base_url('admin/berita') ?>" class="inline-flex items-center justify-center px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-xl transition">
        &larr; Kembali
    </a>
</div>

<form action="<?= base_url('admin/berita/update/' . $berita['id_berita']) ?>" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
    <?= csrf_field() ?>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Berita <span class="text-red-500">*</span></label>
        <input type="text" name="judul" required value="<?= esc($berita['judul']) ?>"
            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori <span class="text-red-500">*</span></label>
            <select name="kategori" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <?php $kat = $berita['kategori'] ?? 'Berita Kampus'; ?>
                <option value="Berita Kampus" <?= $kat === 'Berita Kampus' ? 'selected' : '' ?>>Berita Kampus</option>
                <option value="Kegiatan Mahasiswa" <?= $kat === 'Kegiatan Mahasiswa' ? 'selected' : '' ?>>Kegiatan Mahasiswa</option>
                <option value="Prestasi" <?= $kat === 'Prestasi' ? 'selected' : '' ?>>Prestasi</option>
                <option value="Artikel & Opini" <?= $kat === 'Artikel & Opini' ? 'selected' : '' ?>>Artikel &amp; Opini</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Penulis</label>
            <input type="text" name="penulis" value="<?= esc($berita['penulis'] ?? '') ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Publikasi</label>
            <input type="date" name="tanggal" value="<?= esc($berita['tanggal'] ?? date('Y-m-d')) ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Status</label>
            <select name="status" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <?php $st = $berita['status'] ?? 'Publish'; ?>
                <option value="Publish" <?= $st === 'Publish' ? 'selected' : '' ?>>Publish</option>
                <option value="Draft" <?= $st === 'Draft' ? 'selected' : '' ?>>Draft</option>
            </select>
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Gambar Utama (Opsional)</label>
        <?php if (!empty($berita['gambar'])) : ?>
            <div class="mb-2">
                <img src="<?= base_url('uploads/berita/' . $berita['gambar']) ?>" alt="Gambar Berita" class="w-28 h-16 rounded-lg object-cover border border-slate-200">
            </div>
        <?php endif; ?>
        <input type="file" name="gambar" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition cursor-pointer">
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Isi Berita <span class="text-red-500">*</span></label>
        <textarea name="isi" rows="10" required
            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none"><?= esc($berita['isi'] ?? '') ?></textarea>
    </div>

    <div class="pt-3 border-t border-slate-100 flex justify-end space-x-3">
        <a href="<?= base_url('admin/berita') ?>" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-md transition">
            Update Berita
        </button>
    </div>
</form>

<?= $this->endSection() ?>