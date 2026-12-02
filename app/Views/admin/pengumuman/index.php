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
    bukaEdit(row) {
        this.editData = {
            id_pengumuman: row.id_pengumuman,
            judul: row.judul || '',
            tanggal: row.tanggal || row.tanggal_publish || '',
            status: (row.status === 'Publish' || row.status === 'Aktif') ? 'Publish' : 'Draft',
            isi: row.isi || ''
        };
        this.modalEdit = true;
        this.$nextTick(() => {
            $('#editorEditPengumuman').summernote('code', this.editData.isi);
        });
    }
}">

    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Pengumuman &amp; Edaran Sekolah</h2>
            <p class="text-xs text-slate-500 mt-1">Kelola pengumuman resmi, jadwal ujian, edaran PPDB, dan informasi akademik SMK YPPP Wonomulyo.</p>
        </div>
        <button @click="modalTambah = true; $nextTick(() => { $('#editorTambahPengumuman').summernote('reset'); })" class="inline-flex items-center justify-center px-4 py-2.5 bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
            + Buat Pengumuman
        </button>
    </div>

    <!-- Flash Message -->
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-medium">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs font-medium">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <!-- Tabel Daftar Pengumuman -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 px-4">No</th>
                        <th class="py-3.5 px-4">Judul Pengumuman</th>
                        <th class="py-3.5 px-4">Tanggal</th>
                        <th class="py-3.5 px-4">Lampiran</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <?php if (!empty($pengumumanList)) : ?>
                        <?php $no = 1;
                        foreach ($pengumumanList as $row) : ?>
                            <?php
                            $tglPengumuman = $row['tanggal'] ?? $row['tanggal_publish'] ?? '';
                            $statusRaw     = $row['status'] ?? 'Publish';
                            $isPublish     = in_array($statusRaw, ['Publish', 'Aktif'], true);
                            ?>
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3 px-4 text-slate-500 text-xs"><?= $no++ ?></td>
                                <td class="py-3 px-4 max-w-md">
                                    <p class="font-bold text-slate-800"><?= esc($row['judul'] ?? '-') ?></p>
                                    <p class="text-xs text-slate-400 line-clamp-1"><?= esc(strip_tags($row['isi'] ?? '')) ?></p>
                                </td>
                                <td class="py-3 px-4 text-xs font-semibold text-slate-600 whitespace-nowrap">
                                    <?= !empty($tglPengumuman) ? esc(date('d M Y', strtotime($tglPengumuman))) : '-' ?>
                                </td>
                                <td class="py-3 px-4 text-xs">
                                    <?php if (!empty($row['file_lampiran'])) : ?>
                                        <a href="<?= base_url('uploads/pengumuman/' . $row['file_lampiran']) ?>" target="_blank" class="inline-flex items-center px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 font-semibold hover:bg-blue-100 transition">
                                            Lihat File
                                        </a>
                                    <?php else : ?>
                                        <span class="text-slate-400">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold <?= $isPublish ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' ?>">
                                        <?= esc($statusRaw) ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                    <button @click='bukaEdit(<?= htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8') ?>)' class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg text-xs font-semibold transition">
                                        Edit
                                    </button>
                                    <a href="<?= base_url('admin/pengumuman/hapus/' . ($row['id_pengumuman'] ?? '')) ?>" onclick="return confirm('Yakin ingin menghapus pengumuman ini?')" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-semibold transition">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" class="py-8 text-center text-xs text-slate-400">Belum ada data pengumuman sekolah.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL TAMBAH PENGUMUMAN -->
    <div x-show="modalTambah" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div @click.away="modalTambah = false" class="bg-white rounded-2xl max-w-3xl w-full p-6 shadow-2xl max-h-[92vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <h3 class="text-base font-bold text-slate-800">Buat Pengumuman Baru</h3>
                <button @click="modalTambah = false" class="text-slate-400 hover:text-slate-600 font-bold text-lg">&times;</button>
            </div>

            <form action="<?= base_url('admin/pengumuman/simpan') ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Pengumuman *</label>
                    <input type="text" name="judul" required placeholder="Contoh: Pengumuman Kelulusan Seleksi PPDB Gelombang I" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-blue-600 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Publish</label>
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
                    <label class="block text-xs font-bold text-slate-700 mb-1">Isi Pengumuman *</label>
                    <textarea id="editorTambahPengumuman" name="isi" required></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">File Lampiran PDF / Gambar (Opsional)</label>
                    <input type="file" name="file_lampiran" accept=".pdf,.doc,.docx,image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>

                <div class="flex justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="modalTambah = false" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-blue-700 hover:bg-blue-800 rounded-xl">Simpan Pengumuman</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT PENGUMUMAN -->
    <div x-show="modalEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div @click.away="modalEdit = false" class="bg-white rounded-2xl max-w-3xl w-full p-6 shadow-2xl max-h-[92vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <h3 class="text-base font-bold text-slate-800">Edit Pengumuman</h3>
                <button @click="modalEdit = false" class="text-slate-400 hover:text-slate-600 font-bold text-lg">&times;</button>
            </div>

            <form :action="'<?= base_url('admin/pengumuman/update/') ?>' + editData.id_pengumuman" method="POST" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Pengumuman *</label>
                    <input type="text" name="judul" x-model="editData.judul" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-blue-600 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Publish</label>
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
                    <label class="block text-xs font-bold text-slate-700 mb-1">Isi Pengumuman *</label>
                    <textarea id="editorEditPengumuman" name="isi" required></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ganti File Lampiran (Opsional)</label>
                    <input type="file" name="file_lampiran" accept=".pdf,.doc,.docx,image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>

                <div class="flex justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="modalEdit = false" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-blue-700 hover:bg-blue-800 rounded-xl">Update Pengumuman</button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
    $(document).ready(function() {
        const summernoteConfig = {
            placeholder: 'Tuliskan isi pengumuman atau surat edaran di sini...',
            tabsize: 2,
            height: 220,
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

        $('#editorTambahPengumuman').summernote(summernoteConfig);
        $('#editorEditPengumuman').summernote(summernoteConfig);
    });
</script>

<?= $this->endSection() ?>