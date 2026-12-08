<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Edit Pejabat Kampus</h2>
        <p class="text-xs text-slate-500 mt-1">Perbarui data jabatan, foto resmi, atau tautan sosial media pejabat.</p>
    </div>
    <a href="<?= base_url('admin/pejabat') ?>" class="inline-flex items-center justify-center px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-xl transition">
        &larr; Kembali
    </a>
</div>

<form action="<?= base_url('admin/pejabat/update/' . $pejabat['id_pejabat']) ?>" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
    <?= csrf_field() ?>

    <!-- Identitas & Jabatan -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="md:col-span-2">
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap &amp; Gelar <span class="text-red-500">*</span></label>
            <input type="text" name="nama_lengkap" required value="<?= esc($pejabat['nama_lengkap']) ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">NIDN / NIP</label>
            <input type="text" name="nidn_nip" value="<?= esc($pejabat['nidn_nip'] ?? '') ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Jabatan Struktural <span class="text-red-500">*</span></label>
            <input type="text" name="jabatan" required value="<?= esc($pejabat['jabatan']) ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Kelompok Hierarki</label>
            <?php $lvl = $pejabat['kategori_level'] ?? 'Pimpinan Utama'; ?>
            <select name="kategori_level" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <option value="Pimpinan Utama" <?= $lvl === 'Pimpinan Utama' ? 'selected' : '' ?>>Pimpinan Utama (Ketua)</option>
                <option value="Wakil Ketua" <?= $lvl === 'Wakil Ketua' ? 'selected' : '' ?>>Wakil Ketua (Waket I, II, III)</option>
                <option value="Ketua Program Studi" <?= $lvl === 'Ketua Program Studi' ? 'selected' : '' ?>>Ketua Program Studi</option>
                <option value="Kepala Lembaga & UPT" <?= $lvl === 'Kepala Lembaga & UPT' ? 'selected' : '' ?>>Kepala Lembaga &amp; UPT</option>
                <option value="Staf Pimpinan" <?= $lvl === 'Staf Pimpinan' ? 'selected' : '' ?>>Staf Pimpinan / Kabag</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Periode Jabatan</label>
            <input type="text" name="periode" value="<?= esc($pejabat['periode'] ?? '2024-2028') ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>
    </div>

    <!-- Foto, Urutan & Status -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Foto Resmi Pejabat (Opsional)</label>
            <?php if (!empty($pejabat['foto']) && file_exists(FCPATH . 'uploads/pejabat/' . $pejabat['foto'])) : ?>
                <div class="mb-2">
                    <img src="<?= base_url('uploads/pejabat/' . $pejabat['foto']) ?>" alt="Foto Pejabat" class="w-16 h-16 rounded-xl object-cover border border-slate-200">
                </div>
            <?php endif; ?>
            <input type="file" name="foto" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition cursor-pointer">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor Urut Tampil</label>
            <input type="number" name="urutan" value="<?= esc($pejabat['urutan'] ?? 1) ?>" min="1"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Status</label>
            <?php $st = $pejabat['status'] ?? 'Aktif'; ?>
            <select name="status" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <option value="Aktif" <?= $st === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="Nonaktif" <?= $st === 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>
    </div>

    <!-- Sosial Media & Tautan Akademik -->
    <div class="pt-4 border-t border-slate-100">
        <h3 class="text-xs font-bold text-emerald-700 uppercase tracking-wider mb-3">Tautan Sosial Media &amp; Profil Akademik (Opsional)</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">URL Facebook</label>
                <input type="url" name="facebook" value="<?= esc($pejabat['facebook'] ?? '') ?>" placeholder="https://facebook.com/username"
                    class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">URL Instagram</label>
                <input type="url" name="instagram" value="<?= esc($pejabat['instagram'] ?? '') ?>" placeholder="https://instagram.com/username"
                    class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">URL LinkedIn</label>
                <input type="url" name="linkedin" value="<?= esc($pejabat['linkedin'] ?? '') ?>" placeholder="https://linkedin.com/in/username"
                    class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">URL Google Scholar / SINTA</label>
                <input type="url" name="scholar_url" value="<?= esc($pejabat['scholar_url'] ?? '') ?>" placeholder="https://scholar.google.com/citations?user=..."
                    class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Email Resmi</label>
                <input type="email" name="email" value="<?= esc($pejabat['email'] ?? '') ?>" placeholder="pejabat@staiddimajene.ac.id"
                    class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
            </div>
        </div>
    </div>

    <div class="pt-3 border-t border-slate-100 flex justify-end space-x-3">
        <a href="<?= base_url('admin/pejabat') ?>" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-md transition">
            Update Data Pejabat
        </button>
    </div>
</form>

<?= $this->endSection() ?>