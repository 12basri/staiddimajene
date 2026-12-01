<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div x-data="{ modalTambah: false, modalEdit: false, editData: {} }">

    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Prestasi Siswa &amp; Sekolah</h2>
            <p class="text-xs text-slate-500 mt-1">Kelola pencapaian kejuaraan akademik maupun non-akademik SMK YPPP Wonomulyo.</p>
        </div>
        <button @click="modalTambah = true" class="inline-flex items-center justify-center px-4 py-2.5 bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
            + Tambah Prestasi
        </button>
    </div>

    <!-- Flash Message -->
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-medium">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <!-- Tabel Data Prestasi -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 px-4">No</th>
                        <th class="py-3.5 px-4">Foto</th>
                        <th class="py-3.5 px-4">Nama Kejuaraan / Prestasi</th>
                        <th class="py-3.5 px-4">Peraih</th>
                        <th class="py-3.5 px-4">Tingkat &amp; Peringkat</th>
                        <th class="py-3.5 px-4">Tahun</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <?php if (!empty($prestasiList)) : ?>
                        <?php $no = 1;
                        foreach ($prestasiList as $row) : ?>
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3 px-4 text-slate-500 text-xs"><?= $no++ ?></td>
                                <td class="py-3 px-4">
                                    <div class="w-14 h-10 rounded-lg bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center">
                                        <?php if (!empty($row['foto'])) : ?>
                                            <img src="<?= base_url('uploads/prestasi/' . $row['foto']) ?>" alt="<?= esc($row['judul_prestasi']) ?>" class="w-full h-full object-cover">
                                        <?php else : ?>
                                            <span class="text-[10px] text-slate-400">No Pic</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <p class="font-bold text-slate-800"><?= esc($row['judul_prestasi']) ?></p>
                                    <p class="text-xs text-slate-400 truncate max-w-xs"><?= esc($row['deskripsi'] ?: '-') ?></p>
                                </td>
                                <td class="py-3 px-4 text-xs font-semibold text-slate-700"><?= esc($row['nama_peraih']) ?></td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-amber-50 text-amber-700">
                                        <?= esc($row['peringkat'] ?: 'Juara') ?>
                                    </span>
                                    <span class="text-xs text-slate-500 ml-1">Tk. <?= esc($row['tingkat']) ?></span>
                                </td>
                                <td class="py-3 px-4 text-xs font-bold text-slate-600"><?= esc($row['tahun']) ?></td>
                                <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                    <button @click='editData = <?= json_encode($row) ?>; modalEdit = true' class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg text-xs font-semibold transition">
                                        Edit
                                    </button>
                                    <a href="<?= base_url('admin/prestasi/hapus/' . $row['id_prestasi']) ?>" onclick="return confirm('Yakin ingin menghapus data prestasi ini?')" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-semibold transition">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="7" class="py-8 text-center text-xs text-slate-400">Belum ada data prestasi siswa atau sekolah.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL TAMBAH PRESTASI -->
    <div x-show="modalTambah" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div @click.away="modalTambah = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
            <h3 class="text-base font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4">Tambah Prestasi Baru</h3>
            <form action="<?= base_url('admin/prestasi/simpan') ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Kejuaraan / Lomba *</label>
                    <input type="text" name="judul_prestasi" required placeholder="Contoh: Lomba Kompetensi Siswa (LKS) Bidang IT Network" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Peraih / Tim *</label>
                        <input type="text" name="nama_peraih" required placeholder="Nama Siswa / Tim Sekolah" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Peringkat / Medali</label>
                        <input type="text" name="peringkat" placeholder="Contoh: Juara 1 / Medali Emas" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tingkat Kejuaraan</label>
                        <select name="tingkat" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Kecamatan">Kecamatan</option>
                            <option value="Kabupaten" selected>Kabupaten</option>
                            <option value="Provinsi">Provinsi</option>
                            <option value="Nasional">Nasional</option>
                            <option value="Internasional">Internasional</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tahun</label>
                        <input type="number" name="tahun" value="<?= date('Y') ?>" min="2000" max="2099" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan Singkat</label>
                    <textarea name="deskripsi" rows="2" placeholder="Penyelenggara atau catatan tambahan..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Foto Dokumentasi / Piala</label>
                    <input type="file" name="foto" accept="image/*" class="block w-full text-xs text-slate-500">
                </div>
                <div class="flex justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="modalTambah = false" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-blue-700 hover:bg-blue-800 rounded-xl">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT PRESTASI -->
    <div x-show="modalEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div @click.away="modalEdit = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
            <h3 class="text-base font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4">Edit Data Prestasi</h3>
            <form :action="'<?= base_url('admin/prestasi/update/') ?>' + editData.id_prestasi" method="POST" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Kejuaraan / Lomba *</label>
                    <input type="text" name="judul_prestasi" x-model="editData.judul_prestasi" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Peraih / Tim *</label>
                        <input type="text" name="nama_peraih" x-model="editData.nama_peraih" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Peringkat / Medali</label>
                        <input type="text" name="peringkat" x-model="editData.peringkat" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tingkat Kejuaraan</label>
                        <select name="tingkat" x-model="editData.tingkat" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Kecamatan">Kecamatan</option>
                            <option value="Kabupaten">Kabupaten</option>
                            <option value="Provinsi">Provinsi</option>
                            <option value="Nasional">Nasional</option>
                            <option value="Internasional">Internasional</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tahun</label>
                        <input type="number" name="tahun" x-model="editData.tahun" min="2000" max="2099" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan Singkat</label>
                    <textarea name="deskripsi" x-model="editData.deskripsi" rows="2" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ganti Foto Dokumentasi (Opsional)</label>
                    <input type="file" name="foto" accept="image/*" class="block w-full text-xs text-slate-500">
                </div>
                <div class="flex justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="modalEdit = false" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-blue-700 hover:bg-blue-800 rounded-xl">Update Data</button>
                </div>
            </form>
        </div>
    </div>

</div>

<?= $this->endSection() ?>