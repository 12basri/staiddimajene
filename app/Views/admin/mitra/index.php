<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div x-data="{
    modalTambah: false,
    modalEdit: false,
    editData: {},
    bukaEdit(row) {
        this.editData = {
            id_mitra: row.id_mitra || row.id || '',
            nama_perusahaan: row.nama_perusahaan || '',
            bidang_usaha: row.bidang_usaha || '',
            jenis_kerjasama: row.jenis_kerjasama || 'Prakerin & Rekrutmen',
            tahun_mou: row.tahun_mou || '',
            status: row.status || 'Aktif',
            website: row.website || '',
            alamat: row.alamat || row.kota || ''
        };
        this.modalEdit = true;
    }
}">

    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Mitra Industri &amp; DUDI (BKK)</h2>
            <p class="text-xs text-slate-500 mt-1">Kelola daftar Dunia Usaha &amp; Dunia Industri yang bekerja sama dengan SMK YPPP Wonomulyo.</p>
        </div>
        <button @click="modalTambah = true" class="inline-flex items-center justify-center px-4 py-2.5 bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
            + Tambah Mitra Industri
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

    <!-- Tabel Data Mitra Industri -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 px-4">No</th>
                        <th class="py-3.5 px-4">Logo</th>
                        <th class="py-3.5 px-4">Nama Perusahaan / Instansi</th>
                        <th class="py-3.5 px-4">Bidang &amp; Kerjasama</th>
                        <th class="py-3.5 px-4">Tahun MoU</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <?php if (!empty($mitraList)) : ?>
                        <?php $no = 1;
                        foreach ($mitraList as $row) : ?>
                            <?php
                            $idMitra = $row['id_mitra'] ?? $row['id'] ?? '';
                            $status  = $row['status'] ?? 'Aktif';
                            ?>
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3 px-4 text-slate-500 text-xs"><?= $no++ ?></td>
                                <td class="py-3 px-4">
                                    <div class="w-14 h-10 rounded-lg bg-slate-50 border border-slate-200 p-1 overflow-hidden flex items-center justify-center">
                                        <?php if (!empty($row['logo'])) : ?>
                                            <img src="<?= base_url('uploads/mitra/' . $row['logo']) ?>" alt="<?= esc($row['nama_perusahaan'] ?? '') ?>" class="w-full h-full object-contain">
                                        <?php else : ?>
                                            <span class="text-[10px] text-slate-400">No Logo</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <p class="font-bold text-slate-800"><?= esc($row['nama_perusahaan'] ?? '-') ?></p>
                                    <p class="text-xs text-slate-400 truncate max-w-xs"><?= esc($row['alamat'] ?? $row['kota'] ?? '-') ?></p>
                                </td>
                                <td class="py-3 px-4">
                                    <p class="text-xs font-semibold text-slate-700"><?= esc($row['bidang_usaha'] ?? '-') ?></p>
                                    <span class="inline-block mt-0.5 px-2 py-0.5 rounded-md text-[10px] font-semibold bg-blue-50 text-blue-700">
                                        <?= esc($row['jenis_kerjasama'] ?? 'Kerjasama Industri') ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-xs font-bold text-slate-600"><?= esc($row['tahun_mou'] ?? '-') ?></td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold <?= $status === 'Aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' ?>">
                                        <?= esc($status) ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                    <button @click='bukaEdit(<?= htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8') ?>)' class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg text-xs font-semibold transition">
                                        Edit
                                    </button>
                                    <a href="<?= base_url('admin/mitra/hapus/' . $idMitra) ?>" onclick="return confirm('Yakin ingin menghapus data mitra industri ini?')" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-semibold transition">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="7" class="py-8 text-center text-xs text-slate-400">Belum ada data mitra industri / DUDI.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL TAMBAH MITRA -->
    <div x-show="modalTambah" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div @click.away="modalTambah = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl max-h-[90vh] overflow-y-auto">
            <h3 class="text-base font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4">Tambah Mitra Industri Baru</h3>
            <form action="<?= base_url('admin/mitra/simpan') ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Perusahaan / Instansi *</label>
                    <input type="text" name="nama_perusahaan" required placeholder="Contoh: PT. Telkom Indonesia / CV. Mandiri" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Bidang Usaha</label>
                        <input type="text" name="bidang_usaha" placeholder="Contoh: Telekomunikasi / Otomotif" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Kerjasama</label>
                        <select name="jenis_kerjasama" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Prakerin & Rekrutmen" selected>Prakerin &amp; Rekrutmen</option>
                            <option value="Prakerin / Magang">Prakerin / Magang</option>
                            <option value="Rekrutmen Kerja (BKK)">Rekrutmen Kerja (BKK)</option>
                            <option value="Guru Tamu & Sinkronisasi Kurikulum">Guru Tamu &amp; Kurikulum</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tahun MoU</label>
                        <input type="number" name="tahun_mou" value="<?= date('Y') ?>" min="2000" max="2099" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Status</label>
                        <select name="status" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Aktif" selected>Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Website</label>
                        <input type="url" name="website" placeholder="https://..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Perusahaan</label>
                    <textarea name="alamat" rows="2" placeholder="Kota / Kabupaten lokasi perusahaan..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Logo Perusahaan</label>
                    <input type="file" name="logo" accept="image/*" class="block w-full text-xs text-slate-500">
                </div>
                <div class="flex justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="modalTambah = false" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-blue-700 hover:bg-blue-800 rounded-xl">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT MITRA -->
    <div x-show="modalEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div @click.away="modalEdit = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl max-h-[90vh] overflow-y-auto">
            <h3 class="text-base font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4">Edit Data Mitra Industri</h3>
            <form :action="'<?= base_url('admin/mitra/update/') ?>' + editData.id_mitra" method="POST" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Perusahaan / Instansi *</label>
                    <input type="text" name="nama_perusahaan" x-model="editData.nama_perusahaan" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Bidang Usaha</label>
                        <input type="text" name="bidang_usaha" x-model="editData.bidang_usaha" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Kerjasama</label>
                        <select name="jenis_kerjasama" x-model="editData.jenis_kerjasama" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Prakerin & Rekrutmen">Prakerin &amp; Rekrutmen</option>
                            <option value="Prakerin / Magang">Prakerin / Magang</option>
                            <option value="Rekrutmen Kerja (BKK)">Rekrutmen Kerja (BKK)</option>
                            <option value="Guru Tamu & Sinkronisasi Kurikulum">Guru Tamu &amp; Kurikulum</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tahun MoU</label>
                        <input type="number" name="tahun_mou" x-model="editData.tahun_mou" min="2000" max="2099" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Status</label>
                        <select name="status" x-model="editData.status" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Website</label>
                        <input type="url" name="website" x-model="editData.website" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Perusahaan</label>
                    <textarea name="alamat" x-model="editData.alamat" rows="2" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ganti Logo Perusahaan (Opsional)</label>
                    <input type="file" name="logo" accept="image/*" class="block w-full text-xs text-slate-500">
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