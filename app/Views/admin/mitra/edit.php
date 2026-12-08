<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Edit Mitra Kerjasama</h2>
        <p class="text-xs text-slate-500 mt-1">Perbarui informasi instansi mitra STAI DDI Majene.</p>
    </div>
    <a href="<?= base_url('admin/mitra') ?>" class="inline-flex items-center justify-center px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-xl transition">
        &larr; Kembali
    </a>
</div>

<form action="<?= base_url('admin/mitra/update/' . $mitra['id_mitra']) ?>" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Instansi / Lembaga Mitra <span class="text-red-500">*</span></label>
            <input type="text" name="nama_instansi" required value="<?= esc($mitra['nama_instansi']) ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Bidang Instansi</label>
            <input type="text" name="bidang_instansi" value="<?= esc($mitra['bidang_instansi'] ?? '') ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Kota / Kabupaten</label>
            <input type="text" name="kota" value="<?= esc($mitra['kota'] ?? '') ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Bentuk Kerjasama</label>
            <input type="text" name="bentuk_kerjasama" value="<?= esc($mitra['bentuk_kerjasama'] ?? '') ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Website Instansi (Opsional)</label>
            <input type="url" name="website" value="<?= esc($mitra['website'] ?? '') ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Logo Instansi (Opsional)</label>
        <?php if (!empty($mitra['logo'])) : ?>
            <div class="mb-2">
                <img src="<?= base_url('uploads/mitra/' . $mitra['logo']) ?>" alt="Logo Mitra" class="w-16 h-16 rounded-xl object-contain border border-slate-200 p-1">
            </div>
        <?php endif; ?>
        <input type="file" name="logo" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition cursor-pointer">
    </div>

    <div class="pt-3 border-t border-slate-100 flex justify-end space-x-3">
        <a href="<?= base_url('admin/mitra') ?>" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-md transition">
            Update Mitra
        </button>
    </div>
</form>

<?= $this->endSection() ?>