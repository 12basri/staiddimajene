<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Tambah Program Studi</h2>
        <p class="text-xs text-slate-500 mt-1">Tambahkan program studi baru di STAI DDI Majene.</p>
    </div>
    <a href="<?= base_url('admin/prodi') ?>" class="inline-flex items-center justify-center px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-xl transition">
        &larr; Kembali
    </a>
</div>

<form action="<?= base_url('admin/prodi/simpan') ?>" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Kode Prodi</label>
            <input type="text" name="kode_prodi" placeholder="Contoh: PAI / 86208"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div class="md:col-span-2">
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Program Studi <span class="text-red-500">*</span></label>
            <input type="text" name="nama_prodi" required placeholder="Contoh: Pendidikan Agama Islam"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Jenjang <span class="text-red-500">*</span></label>
            <select name="jenjang" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <option value="S1" selected>S1 (Sarjana)</option>
                <option value="S2">S2 (Magister)</option>
                <option value="D3">D3 (Diploma)</option>
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Gelar Lulusan</label>
            <input type="text" name="gelar_lulusan" placeholder="Contoh: S.Pd."
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Akreditasi Prodi</label>
            <select name="akreditasi_prodi" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <option value="Unggul">Unggul</option>
                <option value="Baik Sekali">Baik Sekali</option>
                <option value="Baik" selected>Baik</option>
                <option value="A">A</option>
                <option value="B">B</option>
                <option value="C">C</option>
                <option value="Proses Akreditasi">Proses Akreditasi</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Ketua Program Studi</label>
            <input type="text" name="ketua_prodi" placeholder="Nama Kaprodi & Gelar"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Status</label>
            <select name="status" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <option value="Aktif" selected>Aktif</option>
                <option value="Nonaktif">Nonaktif</option>
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Gambar / Banner Program Studi</label>
            <input type="file" name="gambar" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition cursor-pointer">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Icon (Opsional)</label>
            <input type="text" name="icon" placeholder="Contoh: fa-graduation-cap / book-open"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Program Studi</label>
        <textarea name="deskripsi" rows="4" placeholder="Penjelasan singkat tentang program studi..."
            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none"></textarea>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Profil Lulusan &amp; Prospek Karir</label>
        <textarea name="profil_lulusan" rows="4" placeholder="Contoh: Pendidik Agama Islam, Peneliti Pendidikan, Penyuluh Agama..."
            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none"></textarea>
    </div>

    <div class="pt-3 border-t border-slate-100 flex justify-end space-x-3">
        <a href="<?= base_url('admin/prodi') ?>" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-md transition">
            Simpan Program Studi
        </button>
    </div>
</form>

<?= $this->endSection() ?>