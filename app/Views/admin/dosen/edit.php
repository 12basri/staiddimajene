<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Header Halaman -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Edit Data Dosen / Tendik</h2>
        <p class="text-xs text-slate-500 mt-1">Perbarui informasi pimpinan, dosen, atau staf akademik STAI DDI Majene.</p>
    </div>
    <a href="<?= base_url('admin/profil/dosen') ?>" class="inline-flex items-center justify-center px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-xl transition">
        &larr; Kembali
    </a>
</div>

<!-- Form Edit -->
<form action="<?= base_url('admin/profil/dosen/update/' . $pegawai['id_pegawai']) ?>" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap &amp; Gelar <span class="text-red-500">*</span></label>
            <input type="text" name="nama" required value="<?= esc($pegawai['nama']) ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">NIDN / NUPTK</label>
            <input type="text" name="nidn_nuptk" value="<?= esc($pegawai['nidn_nuptk'] ?? '') ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori <span class="text-red-500">*</span></label>
            <select name="kategori" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <?php $kat = $pegawai['kategori'] ?? 'Dosen Tetap'; ?>
                <option value="Pimpinan" <?= $kat === 'Pimpinan' ? 'selected' : '' ?>>Pimpinan</option>
                <option value="Dosen Tetap" <?= $kat === 'Dosen Tetap' ? 'selected' : '' ?>>Dosen Tetap</option>
                <option value="Dosen Luar Biasa" <?= $kat === 'Dosen Luar Biasa' ? 'selected' : '' ?>>Dosen Luar Biasa</option>
                <option value="Staf Akademik" <?= $kat === 'Staf Akademik' ? 'selected' : '' ?>>Staf Akademik</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Jabatan / Homebase Prodi <span class="text-red-500">*</span></label>
            <input type="text" name="jabatan_homebase" required value="<?= esc($pegawai['jabatan_homebase']) ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Pendidikan Terakhir</label>
            <select name="pendidikan_terakhir" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <?php $pend = $pegawai['pendidikan_terakhir'] ?? ''; ?>
                <option value="">-- Pilih Pendidikan --</option>
                <option value="S3" <?= $pend === 'S3' ? 'selected' : '' ?>>S3 (Doktor)</option>
                <option value="S2" <?= $pend === 'S2' ? 'selected' : '' ?>>S2 (Magister)</option>
                <option value="S1" <?= $pend === 'S1' ? 'selected' : '' ?>>S1 (Sarjana)</option>
                <option value="D3" <?= $pend === 'D3' ? 'selected' : '' ?>>D3 (Diploma)</option>
                <option value="SMA/Sederajat" <?= $pend === 'SMA/Sederajat' ? 'selected' : '' ?>>SMA / Sederajat</option>
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Foto Profil (Biarkan kosong jika tidak diubah)</label>
            <?php if (!empty($pegawai['foto'])) : ?>
                <div class="mb-2">
                    <img src="<?= base_url('uploads/dosen/' . $pegawai['foto']) ?>" alt="Foto Saat Ini" class="w-16 h-16 rounded-full object-cover border border-slate-200">
                </div>
            <?php endif; ?>
            <input type="file" name="foto" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition cursor-pointer">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Urutan Tampil</label>
            <input type="number" name="urutan" value="<?= esc($pegawai['urutan'] ?? 1) ?>" min="1"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Status</label>
            <select name="status" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <?php $st = $pegawai['status'] ?? 'Aktif'; ?>
                <option value="Aktif" <?= $st === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="Nonaktif" <?= $st === 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>
    </div>

    <div class="pt-3 border-t border-slate-100 flex justify-end space-x-3">
        <a href="<?= base_url('admin/profil/dosen') ?>" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-md transition">
            Update Data
        </button>
    </div>
</form>

<?= $this->endSection() ?>