<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Summernote Lite CSS & JS (Untuk Editor Teks Berita) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>

<style>
    .note-editor.note-frame {
        border-radius: 0.75rem;
        border-color: #e2e8f0;
        overflow: hidden;
    }

    .note-toolbar {
        background-color: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }

    .note-editable {
        background-color: #ffffff;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
    }
</style>

<div x-data="{
    modalTambah: false,
    modalEdit: false,
    editData: {},
    bukaEdit(row) {
        this.editData = row;
        this.modalEdit = true;
        this.$nextTick(() => {
            $('#editorEdit').summernote('code', row.isi || '');
        });
    }
}">

    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Berita &amp; Artikel Sekolah</h2>
            <p class="text-xs text-slate-500 mt-1">Kelola publikasi berita kegiatan, prestasi, dan informasi terkini SMK YPPP Wonomulyo.</p>
        </div>
        <button @click="modalTambah = true; $nextTick(() => { $('#editorTambah').summernote('reset'); })" class="inline-flex items-center justify-center px-4 py-2.5 bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
            + Tulis Berita Baru
        </button>
    </div>

    <!-- Flash Message -->
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-medium">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <!-- Tabel Daftar Berita -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 px-4">No</th>
                        <th class="py-3.5 px-4">Thumbnail</th>
                        <th class="py-3.5 px-4">Judul Berita</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4">Tanggal &amp; Penulis</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <?php if (!empty($beritaList)) : ?>
                        <?php $no = 1;
                        foreach ($beritaList as $row) : ?>
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3 px-4 text-slate-500 text-xs"><?= $no++ ?></td>
                                <td class="py-3 px-4">
                                    <div class="w-16 h-11 rounded-lg bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center">
                                        <?php if (!empty($row['gambar'])) : ?>
                                            <img src="<?= base_url('uploads/berita/' . $row['gambar']) ?>" alt="<?= esc($row['judul']) ?>" class="w-full h-full object-cover">
                                        <?php else : ?>
                                            <span class="text-[10px] text-slate-400">No Pic</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="py-3 px-4 max-w-xs">
                                    <p class="font-bold text-slate-800 line-clamp-1"><?= esc($row['judul']) ?></p>
                                    <p class="text-xs text-slate-400 line-clamp-1"><?= esc(strip_tags($row['isi'] ?? '')) ?></p>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-blue-50 text-blue-700">
                                        <?= esc($row['kategori'] ?: 'Berita Sekolah') ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-xs text-slate-600">
                                    <p class="font-semibold"><?= esc($row['tanggal']) ?></p>
                                    <p class="text-slate-400"><?= esc($row['penulis'] ?: 'Admin') ?> &bull; <?= (int)($row['views'] ?? 0) ?>x dilihat</p>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold <?= ($row['status'] ?? '') === 'Publish' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' ?>">
                                        <?= esc($row['status']) ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                    <button @click='bukaEdit(<?= htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8') ?>)' class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg text-xs font-semibold transition">
                                        Edit
                                    </button>
                                    <a href="<?= base_url('admin/berita/hapus/' . $row['id_berita']) ?>" onclick="return confirm('Yakin ingin menghapus berita ini?')" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-semibold transition">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="7" class="py-8 text-center text-xs text-slate-400">Belum ada berita atau artikel yang diterbitkan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL TAMBAH BERITA -->
    <div x-show="modalTambah" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div @click.away="modalTambah = false" class="bg-white rounded-2xl max-w-3xl w-full p-6 shadow-2xl max-h-[92vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <h3 class="text-base font-bold text-slate-800">Tulis Berita / Artikel Baru</h3>
                <button @click="modalTambah = false" class="text-slate-400 hover:text-slate-600 font-bold text-lg">&times;</button>
            </div>

            <form action="<?= base_url('admin/berita/simpan') ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Berita *</label>
                    <input type="text" name="judul" required placeholder="Masukkan judul berita..." class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-blue-600 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kategori</label>
                        <select name="kategori" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Berita Sekolah">Berita Sekolah</option>
                            <option value="Prestasi">Prestasi</option>
                            <option value="Kegiatan Siswa">Kegiatan Siswa</option>
                            <option value="Info PPDB">Info PPDB</option>
                            <option value="Artikel Edukasi">Artikel Edukasi</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Publikasi</label>
                        <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Status</label>
                        <select name="status" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Publish" selected>Publish</option>
                            <option value="Draft">Draft</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Isi / Konten Berita *</label>
                    <textarea id="editorTambah" name="isi" required></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Gambar Utama (Thumbnail)</label>
                    <input type="file" name="gambar" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>

                <div class="flex justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="modalTambah = false" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-blue-700 hover:bg-blue-800 rounded-xl">Publikasikan Berita</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT BERITA -->
    <div x-show="modalEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div @click.away="modalEdit = false" class="bg-white rounded-2xl max-w-3xl w-full p-6 shadow-2xl max-h-[92vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <h3 class="text-base font-bold text-slate-800">Edit Berita / Artikel</h3>
                <button @click="modalEdit = false" class="text-slate-400 hover:text-slate-600 font-bold text-lg">&times;</button>
            </div>

            <form :action="'<?= base_url('admin/berita/update/') ?>' + editData.id_berita" method="POST" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Berita *</label>
                    <input type="text" name="judul" x-model="editData.judul" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-blue-600 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kategori</label>
                        <select name="kategori" x-model="editData.kategori" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Berita Sekolah">Berita Sekolah</option>
                            <option value="Prestasi">Prestasi</option>
                            <option value="Kegiatan Siswa">Kegiatan Siswa</option>
                            <option value="Info PPDB">Info PPDB</option>
                            <option value="Artikel Edukasi">Artikel Edukasi</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Publikasi</label>
                        <input type="date" name="tanggal" x-model="editData.tanggal" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Status</label>
                        <select name="status" x-model="editData.status" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Publish">Publish</option>
                            <option value="Draft">Draft</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Isi / Konten Berita *</label>
                    <textarea id="editorEdit" name="isi" required></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ganti Gambar Utama (Opsional)</label>
                    <input type="file" name="gambar" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>

                <div class="flex justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="modalEdit = false" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-blue-700 hover:bg-blue-800 rounded-xl">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
    $(document).ready(function() {
        const summernoteConfig = {
            placeholder: 'Tuliskan isi berita atau artikel secara lengkap di sini...',
            tabsize: 2,
            height: 240,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'italic', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link']],
                ['view', ['fullscreen', 'codeview']]
            ]
        };

        $('#editorTambah').summernote(summernoteConfig);
        $('#editorEdit').summernote(summernoteConfig);
    });
</script>

<?= $this->endSection() ?>