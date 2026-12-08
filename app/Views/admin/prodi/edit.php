<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Edit Program Studi</h2>
        <p class="text-xs text-slate-500 mt-1">Perbarui informasi program studi STAI DDI Majene.</p>
    </div>
    <a href="<?= base_url('admin/prodi') ?>" class="inline-flex items-center justify-center px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-xl transition">
        &larr; Kembali
    </a>
</div>

<form action="<?= base_url('admin/prodi/update/' . $prodi['id_prodi']) ?>" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Kode Prodi</label>
            <input type="text" name="kode_prodi" value="<?= esc($prodi['kode_prodi'] ?? '') ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div class="md:col-span-2">
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Program Studi <span class="text-red-500">*</span></label>
            <input type="text" name="nama_prodi" required value="<?= esc($prodi['nama_prodi']) ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Jenjang <span class="text-red-500">*</span></label>
            <select name="jenjang" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <?php $jenj = $prodi['jenjang'] ?? 'S1'; ?>
                <option value="S1" <?= $jenj === 'S1' ? 'selected' : '' ?>>S1 (Sarjana)</option>
                <option value="S2" <?= $jenj === 'S2' ? 'selected' : '' ?>>S2 (Magister)</option>
                <option value="D3" <?= $jenj === 'D3' ? 'selected' : '' ?>>D3 (Diploma)</option>
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Gelar Lulusan</label>
            <input type="text" name="gelar_lulusan" value="<?= esc($prodi['gelar_lulusan'] ?? '') ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Akreditasi Prodi</label>
            <select name="akreditasi_prodi" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <?php $akre = $prodi['akreditasi_prodi'] ?? 'Baik'; ?>
                <option value="Unggul" <?= $akre === 'Unggul' ? 'selected' : '' ?>>Unggul</option>
                <option value="Baik Sekali" <?= $akre === 'Baik Sekali' ? 'selected' : '' ?>>Baik Sekali</option>
                <option value="Baik" <?= $akre === 'Baik' ? 'selected' : '' ?>>Baik</option>
                <option value="A" <?= $akre === 'A' ? 'selected' : '' ?>>A</option>
                <option value="B" <?= $akre === 'B' ? 'selected' : '' ?>>B</option>
                <option value="C" <?= $akre === 'C' ? 'selected' : '' ?>>C</option>
                <option value="Proses Akreditasi" <?= $akre === 'Proses Akreditasi' ? 'selected' : '' ?>>Proses Akreditasi</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Ketua Program Studi</label>
            <input type="text" name="ketua_prodi" value="<?= esc($prodi['ketua_prodi'] ?? '') ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Status</label>
            <select name="status" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <?php $st = $prodi['status'] ?? 'Aktif'; ?>
                <option value="Aktif" <?= $st === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="Nonaktif" <?= $st === 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Gambar / Banner Program Studi (Opsional)</label>
            <?php if (!empty($prodi['gambar'])) : ?>
                <div class="mb-2">
                    <img src="<?= base_url('uploads/prodi/' . $prodi['gambar']) ?>" alt="Gambar Prodi" class="w-28 h-16 rounded-lg object-cover border border-slate-200">
                </div>
            <?php endif; ?>
            <input type="file" name="gambar" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition cursor-pointer">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Icon (Opsional)</label>
            <input type="text" name="icon" value="<?= esc($prodi['icon'] ?? '') ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Program Studi</label>
        <textarea name="deskripsi" rows="4"
            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none"><?= esc($prodi['deskripsi'] ?? '') ?></textarea>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Profil Lulusan &amp; Prospek Karir</label>
        <textarea name="profil_lulusan" rows="4"
            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none"><?= esc($prodi['profil_lulusan'] ?? '') ?></textarea>
    </div>

    <div class="pt-3 border-t border-slate-100 flex justify-end space-x-3">
        <a href="<?= base_url('admin/prodi') ?>" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-md transition">
            Update Program Studi
        </button>
    </div>
</form>

<?= $this->endSection() ?>