<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Edit UKM / Organisasi Mahasiswa</h2>
        <p class="text-xs text-slate-500 mt-1">Perbarui informasi organisasi kemahasiswaan STAI DDI Majene.</p>
    </div>
    <a href="<?= base_url('admin/ukm') ?>" class="inline-flex items-center justify-center px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-xl transition">
        &larr; Kembali
    </a>
</div>

<form action="<?= base_url('admin/ukm/update/' . $ukm['id_ukm']) ?>" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="md:col-span-2">
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama UKM / Organisasi Mahasiswa <span class="text-red-500">*</span></label>
            <input type="text" name="nama_ukm" required value="<?= esc($ukm['nama_ukm']) ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori <span class="text-red-500">*</span></label>
            <select name="kategori" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <?php $kat = $ukm['kategori'] ?? 'Unit Kegiatan Mahasiswa'; ?>
                <option value="BEM & DEMA" <?= $kat === 'BEM & DEMA' ? 'selected' : '' ?>>BEM &amp; DEMA</option>
                <option value="HMPS" <?= $kat === 'HMPS' ? 'selected' : '' ?>>HMPS (Himpunan Mahasiswa Prodi)</option>
                <option value="Unit Kegiatan Mahasiswa" <?= $kat === 'Unit Kegiatan Mahasiswa' ? 'selected' : '' ?>>Unit Kegiatan Mahasiswa</option>
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Ketua Umum</label>
            <input type="text" name="ketua_umum" value="<?= esc($ukm['ketua_umum'] ?? '') ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Dosen Pembina</label>
            <input type="text" name="pembina" value="<?= esc($ukm['pembina'] ?? '') ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Status</label>
            <select name="status" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <?php $st = $ukm['status'] ?? 'Aktif'; ?>
                <option value="Aktif" <?= $st === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="Nonaktif" <?= $st === 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Foto / Logo Organisasi (Opsional)</label>
        <?php if (!empty($ukm['foto'])) : ?>
            <div class="mb-2">
                <img src="<?= base_url('uploads/ukm/' . $ukm['foto']) ?>" alt="Foto UKM" class="w-16 h-16 rounded-xl object-cover border border-slate-200">
            </div>
        <?php endif; ?>
        <input type="file" name="foto" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition cursor-pointer">
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi &amp; Program Kerja Singkat</label>
        <textarea name="deskripsi" rows="4"
            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none"><?= esc($ukm['deskripsi'] ?? '') ?></textarea>
    </div>

    <div class="pt-3 border-t border-slate-100 flex justify-end space-x-3">
        <a href="<?= base_url('admin/ukm') ?>" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-md transition">
            Update Data
        </button>
    </div>
</form>

<?= $this->endSection() ?>