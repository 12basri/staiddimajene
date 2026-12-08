<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Edit Lembaga / Unit</h2>
        <p class="text-xs text-slate-500 mt-1">Perbarui informasi lembaga atau unit pelaksana teknis STAI DDI Majene.</p>
    </div>
    <a href="<?= base_url('admin/profil/lembaga') ?>" class="inline-flex items-center justify-center px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-xl transition">
        &larr; Kembali
    </a>
</div>

<form action="<?= base_url('admin/profil/lembaga/update/' . $lembaga['id_lembaga']) ?>" method="POST" class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Jenis <span class="text-red-500">*</span></label>
            <select name="jenis" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <?php $jenis = $lembaga['jenis'] ?? 'Lembaga'; ?>
                <option value="Lembaga" <?= $jenis === 'Lembaga' ? 'selected' : '' ?>>Lembaga</option>
                <option value="Unit Pelaksana Teknis" <?= $jenis === 'Unit Pelaksana Teknis' ? 'selected' : '' ?>>Unit Pelaksana Teknis (UPT)</option>
            </select>
        </div>

        <div class="md:col-span-2">
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lembaga / Unit <span class="text-red-500">*</span></label>
            <input type="text" name="nama_lembaga" required value="<?= esc($lembaga['nama_lembaga']) ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Ketua / Kepala</label>
            <input type="text" name="ketua" value="<?= esc($lembaga['ketua'] ?? '') ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor SK Penetapan</label>
            <input type="text" name="nomor_sk" value="<?= esc($lembaga['nomor_sk'] ?? '') ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Periode Kepengurusan</label>
            <input type="text" name="periode" value="<?= esc($lembaga['periode'] ?? '') ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Singkat / Tugas Pokok</label>
        <textarea name="deskripsi_singkat" rows="4"
            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none"><?= esc($lembaga['deskripsi_singkat'] ?? '') ?></textarea>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Urutan Tampil</label>
            <input type="number" name="urutan" value="<?= esc($lembaga['urutan'] ?? 1) ?>" min="1"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Status</label>
            <select name="status" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <?php $st = strtolower($lembaga['status'] ?? 'aktif'); ?>
                <option value="aktif" <?= $st === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="tidak aktif" <?= $st === 'tidak aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
            </select>
        </div>
    </div>

    <div class="pt-3 border-t border-slate-100 flex justify-end space-x-3">
        <a href="<?= base_url('admin/profil/lembaga') ?>" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-md transition">
            Update Data
        </button>
    </div>
</form>

<?= $this->endSection() ?>