<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Tambah Galeri Foto / Video</h2>
        <p class="text-xs text-slate-500 mt-1">Unggah foto kegiatan atau masukkan URL Embed video YouTube kampus.</p>
    </div>
    <a href="<?= base_url('admin/galeri') ?>" class="inline-flex items-center justify-center px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-xl transition">
        &larr; Kembali
    </a>
</div>

<?php if (session()->getFlashdata('error')) : ?>
    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs font-medium">
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<form action="<?= base_url('admin/galeri/simpan') ?>" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="md:col-span-2">
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Dokumentasi <span class="text-red-500">*</span></label>
            <input type="text" name="judul" required placeholder="Contoh: Seminar Nasional Keislaman STAI DDI Majene"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Tipe Media <span class="text-red-500">*</span></label>
            <select name="tipe" id="tipeMedia" onchange="toggleInputMedia()" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <option value="Foto" selected>Foto (Upload Gambar)</option>
                <option value="Video">Video (Embed URL YouTube)</option>
            </select>
        </div>
    </div>

    <!-- Input Foto -->
    <div id="boxInputFoto">
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih File Foto <span class="text-red-500">*</span></label>
        <input type="file" name="file_foto" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition cursor-pointer">
    </div>

    <!-- Input Video Embed URL -->
    <div id="boxInputVideo" class="hidden">
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Embed URL Video YouTube <span class="text-red-500">*</span></label>
        <input type="url" name="embed_url" placeholder="Contoh: https://www.youtube.com/watch?v=xxxx atau https://www.youtube.com/embed/xxxx"
            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        <p class="text-[11px] text-slate-400 mt-1">Tautan YouTube biasa akan otomatis dikonversi menjadi format Embed URL.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Kegiatan</label>
            <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div class="md:col-span-2">
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Keterangan Singkat</label>
            <input type="text" name="keterangan" placeholder="Deskripsi singkat kegiatan..."
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>
    </div>

    <div class="pt-3 border-t border-slate-100 flex justify-end space-x-3">
        <a href="<?= base_url('admin/galeri') ?>" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-md transition">
            Simpan ke Galeri
        </button>
    </div>
</form>

<script>
function toggleInputMedia() {
    const tipe = document.getElementById('tipeMedia').value;
    document.getElementById('boxInputFoto').classList.toggle('hidden', tipe === 'Video');
    document.getElementById('boxInputVideo').classList.toggle('hidden', tipe !== 'Video');
}
</script>

<?= $this->endSection() ?>