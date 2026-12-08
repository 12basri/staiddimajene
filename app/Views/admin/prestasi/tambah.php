<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Tambah Data Prestasi</h2>
        <p class="text-xs text-slate-500 mt-1">Tambahkan prestasi mahasiswa, dosen, atau institusi STAI DDI Majene.</p>
    </div>
    <a href="<?= base_url('admin/prestasi') ?>" class="inline-flex items-center justify-center px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-xl transition">
        &larr; Kembali
    </a>
</div>

<form action="<?= base_url('admin/prestasi/simpan') ?>" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Prestasi / Nama Kompetisi <span class="text-red-500">*</span></label>
            <input type="text" name="judul_prestasi" required placeholder="Contoh: Musabaqah Tilawatil Quran Mahasiswa"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Peraih / Tim <span class="text-red-500">*</span></label>
            <input type="text" name="nama_peraih" required placeholder="Contoh: Ahmad Fauzi (Prodi PAI)"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Peraih</label>
            <select name="kategori_peraih" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <option value="Mahasiswa" selected>Mahasiswa</option>
                <option value="Dosen">Dosen</option>
                <option value="Institusi">Institusi</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Tingkat</label>
            <select name="tingkat" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <option value="Kabupaten">Kabupaten</option>
                <option value="Provinsi" selected>Provinsi</option>
                <option value="Regional">Regional</option>
                <option value="Nasional">Nasional</option>
                <option value="Internasional">Internasional</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Peringkat / Capaian</label>
            <input type="text" name="peringkat" placeholder="Contoh: Juara 1 / Medali Emas"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Tahun</label>
            <input type="number" name="tahun" value="<?= date('Y') ?>" min="2000" max="2099"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Foto Dokumentasi / Sertifikat</label>
        <input type="file" name="foto" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition cursor-pointer">
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Singkat</label>
        <textarea name="deskripsi" rows="3" placeholder="Keterangan tambahan mengenai penyelenggara atau cabang lomba..."
            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none"></textarea>
    </div>

    <div class="pt-3 border-t border-slate-100 flex justify-end space-x-3">
        <a href="<?= base_url('admin/prestasi') ?>" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-md transition">
            Simpan Prestasi
        </button>
    </div>
</form>

<?= $this->endSection() ?>