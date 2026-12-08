<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Edit Sarana &amp; Prasarana</h2>
        <p class="text-xs text-slate-500 mt-1">Perbarui data fasilitas kampus STAI DDI Majene.</p>
    </div>
    <a href="<?= base_url('admin/profil/fasilitas') ?>" class="inline-flex items-center justify-center px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-xl transition">
        &larr; Kembali
    </a>
</div>

<form action="<?= base_url('admin/profil/fasilitas/update/' . $fasilitas['id_fasilitas']) ?>" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Fasilitas <span class="text-red-500">*</span></label>
            <input type="text" name="nama_fasilitas" required value="<?= esc($fasilitas['nama_fasilitas']) ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori <span class="text-red-500">*</span></label>
            <select name="kategori" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <?php $kat = $fasilitas['kategori'] ?? 'Ruang Kuliah'; ?>
                <option value="Ruang Kuliah" <?= $kat === 'Ruang Kuliah' ? 'selected' : '' ?>>Ruang Kuliah</option>
                <option value="Laboratorium & Perpustakaan" <?= $kat === 'Laboratorium & Perpustakaan' ? 'selected' : '' ?>>Laboratorium &amp; Perpustakaan</option>
                <option value="Masjid Kampus" <?= $kat === 'Masjid Kampus' ? 'selected' : '' ?>>Masjid Kampus</option>
                <option value="Olahraga" <?= $kat === 'Olahraga' ? 'selected' : '' ?>>Olahraga</option>
                <option value="Lainnya" <?= $kat === 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Jumlah Unit</label>
            <input type="number" name="jumlah" value="<?= esc($fasilitas['jumlah'] ?? 1) ?>" min="1"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Kondisi</label>
            <select name="kondisi" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <?php $kond = $fasilitas['kondisi'] ?? 'Baik'; ?>
                <option value="Baik" <?= $kond === 'Baik' ? 'selected' : '' ?>>Baik</option>
                <option value="Perlu Perbaikan" <?= $kond === 'Perlu Perbaikan' ? 'selected' : '' ?>>Perlu Perbaikan</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Foto Fasilitas (Opsional)</label>
            <?php if (!empty($fasilitas['foto'])) : ?>
                <div class="mb-2">
                    <img src="<?= base_url('uploads/fasilitas/' . $fasilitas['foto']) ?>" alt="Foto Saat Ini" class="w-24 h-16 rounded-lg object-cover border border-slate-200">
                </div>
            <?php endif; ?>
            <input type="file" name="foto" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition cursor-pointer">
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Fasilitas</label>
        <textarea name="deskripsi" rows="4"
            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none"><?= esc($fasilitas['deskripsi'] ?? '') ?></textarea>
    </div>

    <div class="pt-3 border-t border-slate-100 flex justify-end space-x-3">
        <a href="<?= base_url('admin/profil/fasilitas') ?>" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-md transition">
            Update Fasilitas
        </button>
    </div>
</form>

<?= $this->endSection() ?>