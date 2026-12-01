<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div x-data="{
    modalTambah: false,
    modalEdit: false,
    tipeTambah: 'Foto',
    editData: {}
}">

    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Galeri Foto &amp; Video</h2>
            <p class="text-xs text-slate-500 mt-1">Kelola dokumentasi foto kegiatan, praktikum jurusan, dan video profil SMK YPPP Wonomulyo.</p>
        </div>
        <button @click="tipeTambah = 'Foto'; modalTambah = true" class="inline-flex items-center justify-center px-4 py-2.5 bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
            + Tambah Galeri
        </button>
    </div>

    <!-- Flash Message -->
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-medium">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <!-- Grid Galeri -->
    <?php if (!empty($galeriList)) : ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            <?php foreach ($galeriList as $row) : ?>
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col justify-between group">
                    <div>
                        <!-- Preview Media -->
                        <div class="relative aspect-video bg-slate-100 overflow-hidden flex items-center justify-center">
                            <?php if (!empty($row['file_media'])) : ?>
                                <img src="<?= base_url('uploads/galeri/' . $row['file_media']) ?>" alt="<?= esc($row['judul']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            <?php else : ?>
                                <div class="text-center p-4">
                                    <span class="text-xs font-bold text-slate-400 block"><?= esc($row['tipe']) ?></span>
                                </div>
                            <?php endif; ?>

                            <!-- Badge Tipe & Kategori -->
                            <div class="absolute top-2.5 left-2.5 flex items-center space-x-1.5">
                                <span class="px-2.5 py-0.5 rounded-md text-[10px] font-bold uppercase <?= $row['tipe'] === 'Video' ? 'bg-red-600 text-white' : 'bg-slate-900/75 text-white' ?>">
                                    <?= esc($row['tipe']) ?>
                                </span>
                                <span class="px-2.5 py-0.5 rounded-md text-[10px] font-semibold bg-white/90 text-slate-700">
                                    <?= esc($row['kategori'] ?: 'Umum') ?>
                                </span>
                            </div>
                        </div>

                        <!-- Info Galeri -->
                        <div class="p-4">
                            <p class="text-[11px] text-slate-400 mb-1"><?= esc($row['tanggal']) ?></p>
                            <h3 class="font-bold text-slate-800 text-sm line-clamp-1"><?= esc($row['judul']) ?></h3>
                            <p class="text-xs text-slate-500 mt-1 line-clamp-2"><?= esc($row['keterangan'] ?: 'Tidak ada keterangan.') ?></p>
                            <?php if ($row['tipe'] === 'Video' && !empty($row['link_video'])) : ?>
                                <a href="<?= esc($row['link_video']) ?>" target="_blank" class="inline-block mt-2 text-[11px] font-semibold text-blue-600 hover:underline">
                                    Buka Tautan Video &rarr;
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="px-4 py-3 bg-slate-50 border-t border-slate-100 flex justify-end space-x-2">
                        <button @click='editData = <?= htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8') ?>; modalEdit = true' class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg text-xs font-semibold transition">
                            Edit
                        </button>
                        <a href="<?= base_url('admin/galeri/hapus/' . $row['id_galeri']) ?>" onclick="return confirm('Yakin ingin menghapus item galeri ini?')" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-semibold transition">
                            Hapus
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-12 text-center">
            <p class="text-xs text-slate-400">Belum ada dokumentasi foto atau video di galeri.</p>
        </div>
    <?php endif; ?>

    <!-- MODAL TAMBAH GALERI -->
    <div x-show="modalTambah" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div @click.away="modalTambah = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
            <h3 class="text-base font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4">Tambah Dokumentasi Galeri</h3>
            <form action="<?= base_url('admin/galeri/simpan') ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Dokumentasi *</label>
                    <input type="text" name="judul" required placeholder="Contoh: Praktikum Jaringan Komputer Kelas XII TKJ" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tipe Media</label>
                        <select name="tipe" x-model="tipeTambah" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Foto">Foto</option>
                            <option value="Video">Video</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kategori</label>
                        <select name="kategori" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Kegiatan Sekolah">Kegiatan Sekolah</option>
                            <option value="Praktikum Jurusan">Praktikum Jurusan</option>
                            <option value="Ekstrakurikuler">Ekstrakurikuler</option>
                            <option value="Prestasi">Prestasi</option>
                            <option value="Fasilitas">Fasilitas</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal</label>
                        <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                </div>

                <div x-show="tipeTambah === 'Video'">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Link Video YouTube</label>
                    <input type="url" name="link_video" placeholder="https://www.youtube.com/watch?v=..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1" x-text="tipeTambah === 'Video' ? 'Thumbnail / Cover Video (Opsional)' : 'Upload File Foto *'"></label>
                    <input type="file" name="file_media" accept="image/*" :required="tipeTambah === 'Foto'" class="block w-full text-xs text-slate-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan Singkat</label>
                    <textarea name="keterangan" rows="2" placeholder="Deskripsi singkat kegiatan..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm"></textarea>
                </div>

                <div class="flex justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="modalTambah = false" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-blue-700 hover:bg-blue-800 rounded-xl">Simpan Galeri</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT GALERI -->
    <div x-show="modalEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div @click.away="modalEdit = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
            <h3 class="text-base font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4">Edit Dokumentasi Galeri</h3>
            <form :action="'<?= base_url('admin/galeri/update/') ?>' + editData.id_galeri" method="POST" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Dokumentasi *</label>
                    <input type="text" name="judul" x-model="editData.judul" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tipe Media</label>
                        <select name="tipe" x-model="editData.tipe" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Foto">Foto</option>
                            <option value="Video">Video</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kategori</label>
                        <select name="kategori" x-model="editData.kategori" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Kegiatan Sekolah">Kegiatan Sekolah</option>
                            <option value="Praktikum Jurusan">Praktikum Jurusan</option>
                            <option value="Ekstrakurikuler">Ekstrakurikuler</option>
                            <option value="Prestasi">Prestasi</option>
                            <option value="Fasilitas">Fasilitas</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal</label>
                        <input type="date" name="tanggal" x-model="editData.tanggal" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                </div>

                <div x-show="editData.tipe === 'Video'">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Link Video YouTube</label>
                    <input type="url" name="link_video" x-model="editData.link_video" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ganti File Foto / Thumbnail (Opsional)</label>
                    <input type="file" name="file_media" accept="image/*" class="block w-full text-xs text-slate-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan Singkat</label>
                    <textarea name="keterangan" x-model="editData.keterangan" rows="2" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm"></textarea>
                </div>

                <div class="flex justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="modalEdit = false" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-blue-700 hover:bg-blue-800 rounded-xl">Update Galeri</button>
                </div>
            </form>
        </div>
    </div>

</div>

<?= $this->endSection() ?>