<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Edit Galeri Foto / Video</h2>
        <p class="text-xs text-slate-500 mt-1">Perbarui dokumentasi foto atau URL embed video STAI DDI Majene.</p>
    </div>
    <a href="<?= base_url('admin/galeri') ?>" class="inline-flex items-center justify-center px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-xl transition">
        &larr; Kembali
    </a>
</div>

<form action="<?= base_url('admin/galeri/update/' . $galeri['id_galeri']) ?>" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
    <?= csrf_field() ?>

    <?php $tipe = $galeri['tipe'] ?? 'Foto'; ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="md:col-span-2">
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Dokumentasi <span class="text-red-500">*</span></label>
            <input type="text" name="judul" required value="<?= esc($galeri['judul']) ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Tipe Media <span class="text-red-500">*</span></label>
            <select name="tipe" id="tipeMedia" onchange="toggleInputMedia()" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <option value="Foto" <?= $tipe === 'Foto' ? 'selected' : '' ?>>Foto (Upload Gambar)</option>
                <option value="Video" <?= $tipe === 'Video' ? 'selected' : '' ?>>Video (Embed URL YouTube)</option>
            </select>
        </div>
    </div>

    <!-- Input Foto -->
    <div id="boxInputFoto" class="<?= $tipe === 'Video' ? 'hidden' : '' ?>">
        <label class="block text-xs font-bold text-slate-700 mb-1.5">File Foto (Opsional jika tidak diganti)</label>
        <?php if ($tipe === 'Foto' && !empty($galeri['file_atau_url'])) : ?>
            <div class="mb-2">
                <img src="<?= base_url('uploads/galeri/' . $galeri['file_atau_url']) ?>" alt="Preview Foto" class="w-32 h-20 rounded-lg object-cover border border-slate-200">
            </div>
        <?php endif; ?>
        <input type="file" name="file_foto" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition cursor-pointer">
    </div>

    <!-- Input Video Embed URL -->
    <div id="boxInputVideo" class="<?= $tipe !== 'Video' ? 'hidden' : '' ?>">
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Embed URL Video YouTube</label>
        <input type="url" name="embed_url" value="<?= $tipe === 'Video' ? esc($galeri['file_atau_url']) : '' ?>" placeholder="https://www.youtube.com/embed/xxxx"
            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Kegiatan</label>
            <input type="date" name="tanggal" value="<?= esc($galeri['tanggal'] ?? date('Y-m-d')) ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div class="md:col-span-2">
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Keterangan Singkat</label>
            <input type="text" name="keterangan" value="<?= esc($galeri['keterangan'] ?? '') ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>
    </div>

    <div class="pt-3 border-t border-slate-100 flex justify-end space-x-3">
        <a href="<?= base_url('admin/galeri') ?>" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-md transition">
            Update Galeri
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