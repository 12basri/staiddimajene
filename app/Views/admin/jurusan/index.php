<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Summernote Lite CSS & JS -->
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
    bukaTambah() {
        this.modalTambah = true;
        this.$nextTick(() => {
            $('#editorTambahDeskripsi').summernote('reset');
            $('#editorTambahProspek').summernote('reset');
        });
    },
    bukaEdit(row) {
        this.editData = row;
        this.modalEdit = true;
        this.$nextTick(() => {
            $('#editorEditDeskripsi').summernote('code', row.deskripsi || '');
            $('#editorEditProspek').summernote('code', row.prospek_kerja || '');
        });
    }
}">

    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Kompetensi Keahlian (Jurusan)</h2>
            <p class="text-xs text-slate-500 mt-1">Kelola program studi / jurusan yang tersedia di SMK YPPP Wonomulyo.</p>
        </div>
        <button @click="bukaTambah()" class="inline-flex items-center justify-center px-4 py-2.5 bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
            + Tambah Jurusan
        </button>
    </div>

    <!-- Flash Message -->
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-medium">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <!-- Tabel Data Jurusan -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 px-4">No</th>
                        <th class="py-3.5 px-4">Gambar</th>
                        <th class="py-3.5 px-4">Kode</th>
                        <th class="py-3.5 px-4">Nama Kompetensi Keahlian</th>
                        <th class="py-3.5 px-4">Ketua Jurusan</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <?php if (!empty($jurusanList)) : ?>
                        <?php $no = 1;
                        foreach ($jurusanList as $row) : ?>
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3 px-4 text-slate-500 text-xs"><?= $no++ ?></td>
                                <td class="py-3 px-4">
                                    <div class="w-14 h-10 rounded-lg bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center">
                                        <?php if (!empty($row['gambar'])) : ?>
                                            <img src="<?= base_url('uploads/jurusan/' . $row['gambar']) ?>" alt="<?= esc($row['nama_jurusan']) ?>" class="w-full h-full object-cover">
                                        <?php else : ?>
                                            <span class="text-[10px] text-slate-400">No Pic</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-indigo-50 text-indigo-700 uppercase">
                                        <?= esc($row['kode_jurusan'] ?: '-') ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <p class="font-bold text-slate-800"><?= esc($row['nama_jurusan']) ?></p>
                                    <p class="text-xs text-slate-400 truncate max-w-xs"><?= esc(strip_tags($row['deskripsi'] ?? '') ?: '-') ?></p>
                                </td>
                                <td class="py-3 px-4 text-xs text-slate-600 font-medium"><?= esc($row['ketua_jurusan'] ?: '-') ?></td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold <?= $row['status'] === 'Aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' ?>">
                                        <?= esc($row['status']) ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                    <button @click='bukaEdit(<?= htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8') ?>)' class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg text-xs font-semibold transition">
                                        Edit
                                    </button>
                                    <a href="<?= base_url('admin/jurusan/hapus/' . $row['id_jurusan']) ?>" onclick="return confirm('Yakin ingin menghapus jurusan ini?')" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-semibold transition">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="7" class="py-8 text-center text-xs text-slate-400">Belum ada data kompetensi keahlian / jurusan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL TAMBAH JURUSAN -->
    <div x-show="modalTambah" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div @click.away="modalTambah = false" class="bg-white rounded-2xl max-w-3xl w-full p-6 shadow-2xl max-h-[92vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <h3 class="text-base font-bold text-slate-800">Tambah Kompetensi Keahlian</h3>
                <button @click="modalTambah = false" class="text-slate-400 hover:text-slate-600 font-bold text-lg">&times;</button>
            </div>
            <form action="<?= base_url('admin/jurusan/simpan') ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kode / Singkatan *</label>
                        <input type="text" name="kode_jurusan" required placeholder="Contoh: TKJ / RPL" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm uppercase">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Kompetensi Keahlian *</label>
                        <input type="text" name="nama_jurusan" required placeholder="Contoh: Teknik Komputer dan Jaringan" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Ketua Jurusan (Kajur)</label>
                        <input type="text" name="ketua_jurusan" placeholder="Nama Ketua Program Keahlian" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Status</label>
                        <select name="status" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Aktif" selected>Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Jurusan</label>
                    <textarea id="editorTambahDeskripsi" name="deskripsi"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Prospek Kerja Lulusan</label>
                    <textarea id="editorTambahProspek" name="prospek_kerja"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Foto / Banner Jurusan</label>
                    <input type="file" name="gambar" accept="image/*" class="block w-full text-xs text-slate-500">
                </div>
                <div class="flex justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="modalTambah = false" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-blue-700 hover:bg-blue-800 rounded-xl">Simpan Jurusan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT JURUSAN -->
    <div x-show="modalEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div @click.away="modalEdit = false" class="bg-white rounded-2xl max-w-3xl w-full p-6 shadow-2xl max-h-[92vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <h3 class="text-base font-bold text-slate-800">Edit Kompetensi Keahlian</h3>
                <button @click="modalEdit = false" class="text-slate-400 hover:text-slate-600 font-bold text-lg">&times;</button>
            </div>
            <form :action="'<?= base_url('admin/jurusan/update/') ?>' + editData.id_jurusan" method="POST" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kode / Singkatan *</label>
                        <input type="text" name="kode_jurusan" x-model="editData.kode_jurusan" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm uppercase">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Kompetensi Keahlian *</label>
                        <input type="text" name="nama_jurusan" x-model="editData.nama_jurusan" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Ketua Jurusan (Kajur)</label>
                        <input type="text" name="ketua_jurusan" x-model="editData.ketua_jurusan" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Status</label>
                        <select name="status" x-model="editData.status" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Jurusan</label>
                    <textarea id="editorEditDeskripsi" name="deskripsi"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Prospek Kerja Lulusan</label>
                    <textarea id="editorEditProspek" name="prospek_kerja"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ganti Foto / Banner Jurusan (Opsional)</label>
                    <input type="file" name="gambar" accept="image/*" class="block w-full text-xs text-slate-500">
                </div>
                <div class="flex justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="modalEdit = false" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-blue-700 hover:bg-blue-800 rounded-xl">Update Jurusan</button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
    $(document).ready(function() {
        const toolbarJurusan = [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'italic', 'clear']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['view', ['codeview']]
        ];

        $('#editorTambahDeskripsi, #editorEditDeskripsi').summernote({
            placeholder: 'Tuliskan deskripsi kompetensi keahlian di sini...',
            tabsize: 2,
            height: 160,
            toolbar: toolbarJurusan
        });

        $('#editorTambahProspek, #editorEditProspek').summernote({
            placeholder: 'Tuliskan daftar prospek kerja lulusan (gunakan tombol penomoran / poin di atas)...',
            tabsize: 2,
            height: 150,
            toolbar: toolbarJurusan
        });
    });
</script>

<?= $this->endSection() ?>