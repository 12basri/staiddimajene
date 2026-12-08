<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Edit Data Prestasi</h2>
        <p class="text-xs text-slate-500 mt-1">Perbarui data prestasi STAI DDI Majene.</p>
    </div>
    <a href="<?= base_url('admin/prestasi') ?>" class="inline-flex items-center justify-center px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-xl transition">
        &larr; Kembali
    </a>
</div>

<form action="<?= base_url('admin/prestasi/update/' . $prestasi['id_prestasi']) ?>" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Prestasi / Nama Kompetisi <span class="text-red-500">*</span></label>
            <input type="text" name="judul_prestasi" required value="<?= esc($prestasi['judul_prestasi']) ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Peraih / Tim <span class="text-red-500">*</span></label>
            <input type="text" name="nama_peraih" required value="<?= esc($prestasi['nama_peraih']) ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Peraih</label>
            <select name="kategori_peraih" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <?php $kat = $prestasi['kategori_peraih'] ?? 'Mahasiswa'; ?>
                <option value="Mahasiswa" <?= $kat === 'Mahasiswa' ? 'selected' : '' ?>>Mahasiswa</option>
                <option value="Dosen" <?= $kat === 'Dosen' ? 'selected' : '' ?>>Dosen</option>
                <option value="Institusi" <?= $kat === 'Institusi' ? 'selected' : '' ?>>Institusi</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Tingkat</label>
            <select name="tingkat" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <?php $tkt = $prestasi['tingkat'] ?? 'Provinsi'; ?>
                <option value="Kabupaten" <?= $tkt === 'Kabupaten' ? 'selected' : '' ?>>Kabupaten</option>
                <option value="Provinsi" <?= $tkt === 'Provinsi' ? 'selected' : '' ?>>Provinsi</option>
                <option value="Regional" <?= $tkt === 'Regional' ? 'selected' : '' ?>>Regional</option>
                <option value="Nasional" <?= $tkt === 'Nasional' ? 'selected' : '' ?>>Nasional</option>
                <option value="Internasional" <?= $tkt === 'Internasional' ? 'selected' : '' ?>>Internasional</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Peringkat / Capaian</label>
            <input type="text" name="peringkat" value="<?= esc($prestasi['peringkat'] ?? '') ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Tahun</label>
            <input type="number" name="tahun" value="<?= esc($prestasi['tahun'] ?? date('Y')) ?>" min="2000" max="2099"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Foto Dokumentasi / Sertifikat (Opsional)</label>
        <?php if (!empty($prestasi['foto'])) : ?>
            <div class="mb-2">
                <img src="<?= base_url('uploads/prestasi/' . $prestasi['foto']) ?>" alt="Foto Prestasi" class="w-24 h-16 rounded-lg object-cover border border-slate-200">
            </div>
        <?php endif; ?>
        <input type="file" name="foto" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition cursor-pointer">
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Singkat</label>
        <textarea name="deskripsi" rows="3"
            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none"><?= esc($prestasi['deskripsi'] ?? '') ?></textarea>
    </div>

    <div class="pt-3 border-t border-slate-100 flex justify-end space-x-3">
        <a href="<?= base_url('admin/prestasi') ?>" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-md transition">
            Update Prestasi
        </button>
    </div>
</form>

<?= $this->endSection() ?>