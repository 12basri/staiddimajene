<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div x-data="{ modalTambah: false, modalEdit: false, editData: {} }">

    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Banner Informasi &amp; Promosi</h2>
            <p class="text-xs text-slate-500 mt-1">Kelola banner pengumuman PPDB, spanduk digital, dan info penting di halaman website SMK YPPP Wonomulyo.</p>
        </div>
        <button @click="modalTambah = true" class="inline-flex items-center justify-center px-4 py-2.5 bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
            + Tambah Banner
        </button>
    </div>

    <!-- Flash Message -->
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-medium">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <!-- Tabel Data Banner -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 px-4">No</th>
                        <th class="py-3.5 px-4">Gambar Banner</th>
                        <th class="py-3.5 px-4">Judul Banner</th>
                        <th class="py-3.5 px-4">Posisi / Penempatan</th>
                        <th class="py-3.5 px-4">Link Tujuan</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <?php if (!empty($bannerList)) : ?>
                        <?php $no = 1;
                        foreach ($bannerList as $row) : ?>
                            <?php $idBanner = $row['id'] ?? $row['id_banner']; ?>
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3 px-4 text-slate-500 text-xs"><?= $no++ ?></td>
                                <td class="py-3 px-4">
                                    <div class="w-28 h-14 rounded-lg bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center">
                                        <?php if (!empty($row['gambar'])) : ?>
                                            <img src="<?= base_url('uploads/banner/' . $row['gambar']) ?>" alt="<?= esc($row['judul']) ?>" class="w-full h-full object-cover">
                                        <?php else : ?>
                                            <span class="text-[10px] text-slate-400">No Image</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <p class="font-bold text-slate-800"><?= esc($row['judul']) ?></p>
                                    <p class="text-xs text-slate-400 truncate max-w-xs"><?= esc($row['keterangan'] ?? '-') ?></p>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-indigo-50 text-indigo-700">
                                        <?= esc($row['posisi'] ?? 'Beranda') ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-xs text-blue-600 truncate max-w-[160px]">
                                    <?= esc($row['link'] ?? $row['url'] ?? '-') ?>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold <?= ($row['status'] ?? '') === 'Aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' ?>">
                                        <?= esc($row['status']) ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                    <button @click='editData = <?= htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8') ?>; modalEdit = true' class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg text-xs font-semibold transition">
                                        Edit
                                    </button>
                                    <a href="<?= base_url('admin/banner/hapus/' . $idBanner) ?>" onclick="return confirm('Yakin ingin menghapus banner ini?')" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-semibold transition">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="7" class="py-8 text-center text-xs text-slate-400">Belum ada data banner informasi atau promosi.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL TAMBAH BANNER -->
    <div x-show="modalTambah" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div @click.away="modalTambah = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
            <h3 class="text-base font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4">Tambah Banner Baru</h3>
            <form action="<?= base_url('admin/banner/simpan') ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Banner *</label>
                    <input type="text" name="judul" required placeholder="Contoh: Penerimaan Peserta Didik Baru (PPDB) TA 2026/2027" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Posisi Banner</label>
                        <select name="posisi" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Beranda" selected>Banner Beranda</option>
                            <option value="Popup">Popup Informasi</option>
                            <option value="Sidebar">Sidebar</option>
                        </select>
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
                    <label class="block text-xs font-bold text-slate-700 mb-1">Link Tujuan Saat Diklik (Opsional)</label>
                    <input type="text" name="link" placeholder="Contoh: /ppdb atau https://..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan Singkat</label>
                    <textarea name="keterangan" rows="2" placeholder="Catatan tambahan banner..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">File Gambar Banner *</label>
                    <input type="file" name="gambar" accept="image/*" required class="block w-full text-xs text-slate-500">
                </div>

                <div class="flex justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="modalTambah = false" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-blue-700 hover:bg-blue-800 rounded-xl">Simpan Banner</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT BANNER -->
    <div x-show="modalEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div @click.away="modalEdit = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
            <h3 class="text-base font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4">Edit Banner</h3>
            <form :action="'<?= base_url('admin/banner/update/') ?>' + (editData.id || editData.id_banner)" method="POST" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Banner *</label>
                    <input type="text" name="judul" x-model="editData.judul" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Posisi Banner</label>
                        <select name="posisi" x-model="editData.posisi" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Beranda">Banner Beranda</option>
                            <option value="Popup">Popup Informasi</option>
                            <option value="Sidebar">Sidebar</option>
                        </select>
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
                    <label class="block text-xs font-bold text-slate-700 mb-1">Link Tujuan Saat Diklik</label>
                    <input type="text" name="link" x-model="editData.link" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan Singkat</label>
                    <textarea name="keterangan" x-model="editData.keterangan" rows="2" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ganti Gambar Banner (Opsional)</label>
                    <input type="file" name="gambar" accept="image/*" class="block w-full text-xs text-slate-500">
                </div>

                <div class="flex justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="modalEdit = false" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-blue-700 hover:bg-blue-800 rounded-xl">Update Banner</button>
                </div>
            </form>
        </div>
    </div>

</div>

<?= $this->endSection() ?>