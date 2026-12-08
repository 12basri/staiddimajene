<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Edit Dokumen / Arsip</h2>
        <p class="text-xs text-slate-500 mt-1">Perbarui metadata atau file dokumen STAI DDI Majene.</p>
    </div>
    <a href="<?= base_url('admin/dokumen') ?>" class="inline-flex items-center justify-center px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-xl transition">
        &larr; Kembali
    </a>
</div>

<form action="<?= base_url('admin/dokumen/update/' . $dokumen['id_dokumen']) ?>" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="md:col-span-2">
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Dokumen <span class="text-red-500">*</span></label>
            <input type="text" name="judul" required value="<?= esc($dokumen['judul']) ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor Dokumen / SK</label>
            <input type="text" name="nomor_dokumen" value="<?= esc($dokumen['nomor_dokumen'] ?? '') ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Dokumen <span class="text-red-500">*</span></label>
            <select name="kategori" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <?php $kat = $dokumen['kategori'] ?? 'Akademik'; ?>
                <option value="PMB" <?= $kat === 'PMB' ? 'selected' : '' ?>>PMB (Penerimaan Mahasiswa Baru)</option>
                <option value="Akademik" <?= $kat === 'Akademik' ? 'selected' : '' ?>>Akademik</option>
                <option value="Kemahasiswaan" <?= $kat === 'Kemahasiswaan' ? 'selected' : '' ?>>Kemahasiswaan</option>
                <option value="SK & Edaran" <?= $kat === 'SK & Edaran' ? 'selected' : '' ?>>SK &amp; Edaran</option>
                <option value="LPPM & Jurnal" <?= $kat === 'LPPM & Jurnal' ? 'selected' : '' ?>>LPPM &amp; Jurnal</option>
                <option value="Lainnya" <?= $kat === 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Hak Akses</label>
            <select name="akses" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <?php $aks = $dokumen['akses'] ?? 'Publik'; ?>
                <option value="Publik" <?= $aks === 'Publik' ? 'selected' : '' ?>>Publik (Dapat Diunduh Pengunjung)</option>
                <option value="Internal" <?= $aks === 'Internal' ? 'selected' : '' ?>>Internal (Khusus Admin / Sivitas)</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Upload</label>
            <input type="date" name="tanggal_upload" value="<?= esc($dokumen['tanggal_upload'] ?? date('Y-m-d')) ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Ganti File Dokumen (Opsional)</label>
        <?php if (!empty($dokumen['nama_file'])) : ?>
            <p class="text-xs text-slate-500 mb-2">File saat ini: <a href="<?= base_url('uploads/dokumen/' . $dokumen['nama_file']) ?>" target="_blank" class="text-emerald-700 font-semibold underline"><?= esc($dokumen['nama_file']) ?></a> (<?= esc($dokumen['ukuran_file'] ?? '-') ?>)</p>
        <?php endif; ?>
        <input type="file" name="nama_file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition cursor-pointer">
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Singkat</label>
        <textarea name="deskripsi" rows="3"
            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none"><?= esc($dokumen['deskripsi'] ?? '') ?></textarea>
    </div>

    <div class="pt-3 border-t border-slate-100 flex justify-end space-x-3">
        <a href="<?= base_url('admin/dokumen') ?>" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-md transition">
            Update Dokumen
        </button>
    </div>
</form>

<?= $this->endSection() ?>