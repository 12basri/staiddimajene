<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div x-data="{ modalTambah: false, modalEdit: false, editData: {} }">

    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Ekstrakurikuler Siswa</h2>
            <p class="text-xs text-slate-500 mt-1">Kelola kegiatan pengembangan bakat, minat, dan organisasi siswa SMK YPPP Wonomulyo.</p>
        </div>
        <button @click="modalTambah = true" class="inline-flex items-center justify-center px-4 py-2.5 bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
            + Tambah Ekstrakurikuler
        </button>
    </div>

    <!-- Flash Message -->
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-medium">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <!-- Tabel Data Ekstrakurikuler -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 px-4">No</th>
                        <th class="py-3.5 px-4">Foto</th>
                        <th class="py-3.5 px-4">Nama Ekstrakurikuler</th>
                        <th class="py-3.5 px-4">Pembina</th>
                        <th class="py-3.5 px-4">Jadwal Latihan</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <?php if (!empty($ekskulList)) : ?>
                        <?php $no = 1;
                        foreach ($ekskulList as $row) : ?>
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3 px-4 text-slate-500 text-xs"><?= $no++ ?></td>
                                <td class="py-3 px-4">
                                    <div class="w-14 h-10 rounded-lg bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center">
                                        <?php if (!empty($row['foto'])) : ?>
                                            <img src="<?= base_url('uploads/ekskul/' . $row['foto']) ?>" alt="<?= esc($row['nama_ekskul']) ?>" class="w-full h-full object-cover">
                                        <?php else : ?>
                                            <span class="text-[10px] text-slate-400">No Pic</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <p class="font-bold text-slate-800"><?= esc($row['nama_ekskul']) ?></p>
                                    <p class="text-xs text-slate-400 truncate max-w-xs"><?= esc($row['deskripsi'] ?: '-') ?></p>
                                </td>
                                <td class="py-3 px-4 text-xs text-slate-600 font-medium"><?= esc($row['pembina'] ?: '-') ?></td>
                                <td class="py-3 px-4 text-xs text-slate-600"><?= esc($row['jadwal_latihan'] ?: '-') ?></td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold <?= $row['status'] === 'Aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' ?>">
                                        <?= esc($row['status']) ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                    <button @click='editData = <?= json_encode($row) ?>; modalEdit = true' class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg text-xs font-semibold transition">
                                        Edit
                                    </button>
                                    <a href="<?= base_url('admin/ekskul/hapus/' . $row['id_ekskul']) ?>" onclick="return confirm('Yakin ingin menghapus data ekstrakurikuler ini?')" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-semibold transition">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="7" class="py-8 text-center text-xs text-slate-400">Belum ada data ekstrakurikuler siswa.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL TAMBAH EKSKUL -->
    <div x-show="modalTambah" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div @click.away="modalTambah = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
            <h3 class="text-base font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4">Tambah Ekstrakurikuler Baru</h3>
            <form action="<?= base_url('admin/ekskul/simpan') ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Ekstrakurikuler *</label>
                    <input type="text" name="nama_ekskul" required placeholder="Contoh: Pramuka, Paskibra, Futsal, Rohis" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Pembina</label>
                        <input type="text" name="pembina" placeholder="Nama Guru Pembina" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jadwal Latihan</label>
                        <input type="text" name="jadwal_latihan" placeholder="Contoh: Sabtu, 15.00 WITA" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Kegiatan</label>
                    <textarea name="deskripsi" rows="3" placeholder="Penjelasan singkat kegiatan ekstrakurikuler..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm"></textarea>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Status</label>
                        <select name="status" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Aktif" selected>Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Foto Kegiatan</label>
                        <input type="file" name="foto" accept="image/*" class="block w-full text-xs text-slate-500 pt-1">
                    </div>
                </div>
                <div class="flex justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="modalTambah = false" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-blue-700 hover:bg-blue-800 rounded-xl">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT EKSKUL -->
    <div x-show="modalEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div @click.away="modalEdit = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
            <h3 class="text-base font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4">Edit Data Ekstrakurikuler</h3>
            <form :action="'<?= base_url('admin/ekskul/update/') ?>' + editData.id_ekskul" method="POST" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Ekstrakurikuler *</label>
                    <input type="text" name="nama_ekskul" x-model="editData.nama_ekskul" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Pembina</label>
                        <input type="text" name="pembina" x-model="editData.pembina" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jadwal Latihan</label>
                        <input type="text" name="jadwal_latihan" x-model="editData.jadwal_latihan" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Kegiatan</label>
                    <textarea name="deskripsi" x-model="editData.deskripsi" rows="3" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm"></textarea>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Status</label>
                        <select name="status" x-model="editData.status" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Ganti Foto (Opsional)</label>
                        <input type="file" name="foto" accept="image/*" class="block w-full text-xs text-slate-500 pt-1">
                    </div>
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