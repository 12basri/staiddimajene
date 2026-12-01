<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div x-data="{ modalTambah: false, modalEdit: false, editData: {} }">

    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Dokumen &amp; Arsip Sekolah</h2>
            <p class="text-xs text-slate-500 mt-1">Kelola dokumen resmi, kalender pendidikan, panduan PPDB, dan arsip unduhan publik SMK YPPP Wonomulyo.</p>
        </div>
        <button @click="modalTambah = true" class="inline-flex items-center justify-center px-4 py-2.5 bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
            + Upload Dokumen
        </button>
    </div>

    <!-- Flash Message -->
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-medium">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <!-- Tabel Data Dokumen -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 px-4">No</th>
                        <th class="py-3.5 px-4">Judul Dokumen</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4">Tanggal Upload</th>
                        <th class="py-3.5 px-4">File</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <?php if (!empty($dokumenList)) : ?>
                        <?php $no = 1;
                        foreach ($dokumenList as $row) : ?>
                            <?php
                            $idDok    = $row['id_dokumen'] ?? $row['id'];
                            $fileDok  = $row['file_dokumen'] ?? $row['nama_file'] ?? $row['file'] ?? '';
                            $tglDok   = $row['tanggal'] ?? $row['created_at'] ?? '-';
                            ?>
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3 px-4 text-slate-500 text-xs"><?= $no++ ?></td>
                                <td class="py-3 px-4 max-w-sm">
                                    <p class="font-bold text-slate-800"><?= esc($row['judul']) ?></p>
                                    <p class="text-xs text-slate-400 truncate"><?= esc($row['keterangan'] ?? $row['deskripsi'] ?? '-') ?></p>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-blue-50 text-blue-700">
                                        <?= esc($row['kategori'] ?? 'Dokumen Umum') ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-xs text-slate-600 whitespace-nowrap">
                                    <?= esc(substr((string)$tglDok, 0, 10)) ?>
                                </td>
                                <td class="py-3 px-4 text-xs">
                                    <?php if (!empty($fileDok)) : ?>
                                        <a href="<?= base_url('uploads/dokumen/' . $fileDok) ?>" target="_blank" class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold transition">
                                            Unduh File
                                        </a>
                                    <?php else : ?>
                                        <span class="text-slate-400">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold <?= ($row['status'] ?? 'Publik') === 'Publik' || ($row['status'] ?? '') === 'Aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' ?>">
                                        <?= esc($row['status'] ?? 'Publik') ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                    <button @click='editData = <?= htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8') ?>; modalEdit = true' class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg text-xs font-semibold transition">
                                        Edit
                                    </button>
                                    <a href="<?= base_url('admin/dokumen_arsip/hapus/' . $idDok) ?>" onclick="return confirm('Yakin ingin menghapus dokumen arsip ini?')" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-semibold transition">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="7" class="py-8 text-center text-xs text-slate-400">Belum ada data dokumen atau arsip sekolah.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL TAMBAH DOKUMEN -->
    <div x-show="modalTambah" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div @click.away="modalTambah = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
            <h3 class="text-base font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4">Upload Dokumen / Arsip Baru</h3>
            <form action="<?= base_url('admin/dokumen_arsip/simpan') ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Dokumen *</label>
                    <input type="text" name="judul" required placeholder="Contoh: Kalender Pendidikan TA 2026/2027" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Arsip</label>
                        <select name="kategori" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Akademik & Kurikulum">Akademik &amp; Kurikulum</option>
                            <option value="Info & Brosur PPDB">Info &amp; Brosur PPDB</option>
                            <option value="SK & Surat Edaran">SK &amp; Surat Edaran</option>
                            <option value="Tata Tertib Siswa">Tata Tertib Siswa</option>
                            <option value="Dokumen Umum" selected>Dokumen Umum</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Status Akses</label>
                        <select name="status" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Publik" selected>Publik (Bisa Diunduh)</option>
                            <option value="Internal">Internal (Arsip Admin)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan Singkat</label>
                    <textarea name="keterangan" rows="2" placeholder="Penjelasan singkat isi dokumen..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Pilih File Dokumen (PDF, DOCX, XLSX, ZIP) *</label>
                    <input type="file" name="file_dokumen" required accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>

                <div class="flex justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="modalTambah = false" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-blue-700 hover:bg-blue-800 rounded-xl">Simpan Dokumen</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT DOKUMEN -->
    <div x-show="modalEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div @click.away="modalEdit = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
            <h3 class="text-base font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4">Edit Data Dokumen</h3>
            <form :action="'<?= base_url('admin/dokumen_arsip/update/') ?>' + (editData.id_dokumen || editData.id)" method="POST" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Dokumen *</label>
                    <input type="text" name="judul" x-model="editData.judul" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Arsip</label>
                        <select name="kategori" x-model="editData.kategori" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Akademik & Kurikulum">Akademik &amp; Kurikulum</option>
                            <option value="Info & Brosur PPDB">Info &amp; Brosur PPDB</option>
                            <option value="SK & Surat Edaran">SK &amp; Surat Edaran</option>
                            <option value="Tata Tertib Siswa">Tata Tertib Siswa</option>
                            <option value="Dokumen Umum">Dokumen Umum</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Status Akses</label>
                        <select name="status" x-model="editData.status" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Publik">Publik (Bisa Diunduh)</option>
                            <option value="Internal">Internal (Arsip Admin)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan Singkat</label>
                    <textarea name="keterangan" x-model="editData.keterangan" rows="2" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ganti File Dokumen (Opsional)</label>
                    <input type="file" name="file_dokumen" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar" class="block w-full text-xs text-slate-500">
                </div>

                <div class="flex justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="modalEdit = false" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-blue-700 hover:bg-blue-800 rounded-xl">Update Dokumen</button>
                </div>
            </form>
        </div>
    </div>

</div>

<?= $this->endSection() ?>