<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div x-data="{ modalTambah: false, modalEdit: false, editData: {} }">

    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Hero Slider Beranda</h2>
            <p class="text-xs text-slate-500 mt-1">Kelola gambar banner utama yang tampil bergantian di halaman depan website SMK YPPP Wonomulyo.</p>
        </div>
        <button @click="modalTambah = true" class="inline-flex items-center justify-center px-4 py-2.5 bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
            + Tambah Slider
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

    <!-- Tabel Data Slider -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 px-4">Urutan</th>
                        <th class="py-3.5 px-4">Preview Gambar</th>
                        <th class="py-3.5 px-4">Judul &amp; Deskripsi</th>
                        <th class="py-3.5 px-4">Link Tujuan</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <?php if (!empty($sliderList)) : ?>
                        <?php foreach ($sliderList as $row) : ?>
                            <?php
                            $idSlider  = $row['id'] ?? $row['id_slider'] ?? '';
                            $deskripsi = $row['deskripsi'] ?? $row['subjudul'] ?? '';
                            $link      = $row['link'] ?? $row['link_tombol'] ?? '';
                            $statusRaw = strtolower((string) ($row['status'] ?? 'aktif'));
                            $isAktif   = ($statusRaw === 'aktif');
                            ?>
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3 px-4 text-xs font-bold text-slate-600"><?= esc($row['urutan'] ?? 1) ?></td>
                                <td class="py-3 px-4">
                                    <div class="w-28 h-14 rounded-lg bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center">
                                        <?php if (!empty($row['gambar'])) : ?>
                                            <img src="<?= base_url('uploads/slider/' . $row['gambar']) ?>" alt="<?= esc($row['judul'] ?? 'Slider') ?>" class="w-full h-full object-cover">
                                        <?php else : ?>
                                            <span class="text-[10px] text-slate-400">No Image</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="py-3 px-4 max-w-xs">
                                    <p class="font-bold text-slate-800 line-clamp-1"><?= esc($row['judul'] ?? '-') ?></p>
                                    <p class="text-xs text-slate-400 line-clamp-1"><?= esc($deskripsi !== '' ? $deskripsi : '-') ?></p>
                                </td>
                                <td class="py-3 px-4 text-xs">
                                    <?php if (!empty($link)) : ?>
                                        <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 font-semibold">
                                            Tautan Aktif
                                        </span>
                                        <p class="text-[10px] text-slate-400 mt-1 truncate max-w-[160px]"><?= esc($link) ?></p>
                                    <?php else : ?>
                                        <span class="text-slate-400">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold <?= $isAktif ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' ?>">
                                        <?= $isAktif ? 'Aktif' : 'Nonaktif' ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                    <button @click='editData = <?= htmlspecialchars(json_encode([
                                                                    'id'        => $idSlider,
                                                                    'judul'     => $row['judul'] ?? '',
                                                                    'deskripsi' => $deskripsi,
                                                                    'link'      => $link,
                                                                    'urutan'    => $row['urutan'] ?? 1,
                                                                    'status'    => $statusRaw,
                                                                ]), ENT_QUOTES, 'UTF-8') ?>; modalEdit = true' class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg text-xs font-semibold transition">
                                        Edit
                                    </button>
                                    <a href="<?= base_url('admin/slider/hapus/' . $idSlider) ?>" onclick="return confirm('Yakin ingin menghapus slider ini?')" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-semibold transition">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" class="py-8 text-center text-xs text-slate-400">Belum ada data hero slider beranda.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL TAMBAH SLIDER -->
    <div x-show="modalTambah" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div @click.away="modalTambah = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
            <h3 class="text-base font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4">Tambah Hero Slider Baru</h3>
            <form action="<?= base_url('admin/slider/simpan') ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Utama Slider *</label>
                    <input type="text" name="judul" required placeholder="Contoh: Selamat Datang di SMK YPPP Wonomulyo" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi / Subjudul Singkat</label>
                    <textarea name="deskripsi" rows="2" placeholder="Mencetak Lulusan Kompeten, Berkarakter, dan Siap Kerja..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Link Tujuan (Opsional)</label>
                    <input type="text" name="link" placeholder="Contoh: /ppdb atau https://..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Urutan Tampil</label>
                        <input type="number" name="urutan" value="1" min="1" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Status</label>
                        <select name="status" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="aktif" selected>Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Gambar Banner Slider * (Rekomendasi 1920x800 px)</label>
                    <input type="file" name="gambar" accept="image/*" required class="block w-full text-xs text-slate-500">
                </div>

                <div class="flex justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="modalTambah = false" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-blue-700 hover:bg-blue-800 rounded-xl">Simpan Slider</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT SLIDER -->
    <div x-show="modalEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div @click.away="modalEdit = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
            <h3 class="text-base font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4">Edit Hero Slider</h3>
            <form :action="'<?= base_url('admin/slider/update/') ?>' + editData.id" method="POST" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Utama Slider *</label>
                    <input type="text" name="judul" x-model="editData.judul" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi / Subjudul Singkat</label>
                    <textarea name="deskripsi" x-model="editData.deskripsi" rows="2" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Link Tujuan (Opsional)</label>
                    <input type="text" name="link" x-model="editData.link" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Urutan Tampil</label>
                        <input type="number" name="urutan" x-model="editData.urutan" min="1" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Status</label>
                        <select name="status" x-model="editData.status" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ganti Gambar Banner (Opsional)</label>
                    <input type="file" name="gambar" accept="image/*" class="block w-full text-xs text-slate-500">
                </div>

                <div class="flex justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="modalEdit = false" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-blue-700 hover:bg-blue-800 rounded-xl">Update Slider</button>
                </div>
            </form>
        </div>
    </div>

</div>

<?= $this->endSection() ?>