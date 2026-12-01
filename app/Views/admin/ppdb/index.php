<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div x-data="{ modalDetail: false, detailData: {} }">

    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Data Pendaftar PPDB</h2>
            <p class="text-xs text-slate-500 mt-1">Kelola dan verifikasi calon peserta didik baru SMK YPPP Wonomulyo.</p>
        </div>
        <a href="<?= base_url('admin/ppdb/export') ?>" class="inline-flex items-center justify-center px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
            Export CSV / Excel
        </a>
    </div>

    <!-- Flash Message -->
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-medium">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <!-- Filter & Pencarian -->
    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm mb-6">
        <form action="<?= base_url('admin/ppdb') ?>" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <input type="text" name="q" value="<?= esc($keyword ?? '') ?>" placeholder="Cari Nama / NISN / No. Daftar..."
                class="px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:border-blue-600 focus:outline-none">

            <select name="jurusan" class="px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:border-blue-600 focus:outline-none">
                <option value="">-- Semua Jurusan Pilihan 1 --</option>
                <?php foreach ($jurusanList as $j) : ?>
                    <option value="<?= $j['id_jurusan'] ?>" <?= ($filterJurusan == $j['id_jurusan']) ? 'selected' : '' ?>>
                        <?= esc($j['nama_jurusan']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="status" class="px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:border-blue-600 focus:outline-none">
                <option value="">-- Semua Status Seleksi --</option>
                <?php foreach (['Menunggu Verifikasi', 'Diterima', 'Cadangan', 'Ditolak'] as $st) : ?>
                    <option value="<?= $st ?>" <?= ($filterStatus === $st) ? 'selected' : '' ?>><?= $st ?></option>
                <?php endforeach; ?>
            </select>

            <div class="flex space-x-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold rounded-xl transition">
                    Filter
                </button>
                <a href="<?= base_url('admin/ppdb') ?>" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Tabel Pendaftar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 px-4">No. Daftar</th>
                        <th class="py-3.5 px-4">Calon Siswa</th>
                        <th class="py-3.5 px-4">Asal Sekolah</th>
                        <th class="py-3.5 px-4">Jurusan Pilihan</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <?php if (!empty($pendaftarList)) : ?>
                        <?php foreach ($pendaftarList as $row) : ?>
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3 px-4 text-xs font-bold text-blue-700 whitespace-nowrap">
                                    <?= esc($row['no_pendaftaran']) ?>
                                </td>
                                <td class="py-3 px-4">
                                    <p class="font-bold text-slate-800"><?= esc($row['nama_lengkap']) ?> (<?= esc($row['jenis_kelamin']) ?>)</p>
                                    <p class="text-xs text-slate-400">NISN: <?= esc($row['nisn']) ?> &bull; HP: <?= esc($row['no_hp_siswa'] ?: '-') ?></p>
                                </td>
                                <td class="py-3 px-4 text-xs text-slate-600"><?= esc($row['asal_sekolah'] ?: '-') ?></td>
                                <td class="py-3 px-4 text-xs">
                                    <p class="font-semibold text-slate-700">1. <?= esc($row['jurusan_1'] ?? '-') ?></p>
                                    <?php if (!empty($row['jurusan_2'])) : ?>
                                        <p class="text-slate-400">2. <?= esc($row['jurusan_2']) ?></p>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-4">
                                    <?php
                                    $badgeStatus = match ($row['status_seleksi']) {
                                        'Diterima'            => 'bg-emerald-50 text-emerald-700',
                                        'Cadangan'            => 'bg-blue-50 text-blue-700',
                                        'Ditolak'             => 'bg-red-50 text-red-600',
                                        default               => 'bg-amber-50 text-amber-700',
                                    };
                                    ?>
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold <?= $badgeStatus ?>">
                                        <?= esc($row['status_seleksi']) ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                    <button @click='detailData = <?= json_encode($row) ?>; modalDetail = true' class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg text-xs font-semibold transition">
                                        Detail &amp; Verifikasi
                                    </button>
                                    <a href="<?= base_url('admin/ppdb/hapus/' . $row['id_pendaftar']) ?>" onclick="return confirm('Yakin ingin menghapus data pendaftar ini?')" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-semibold transition">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" class="py-8 text-center text-xs text-slate-400">Belum ada data pendaftar PPDB.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL DETAIL & VERIFIKASI PENDAFTAR -->
    <div x-show="modalDetail" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div @click.away="modalDetail = false" class="bg-white rounded-2xl max-w-xl w-full p-6 shadow-2xl max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <div>
                    <h3 class="text-base font-bold text-slate-800" x-text="detailData.nama_lengkap"></h3>
                    <p class="text-xs text-blue-600 font-semibold" x-text="detailData.no_pendaftaran"></p>
                </div>
                <button @click="modalDetail = false" class="text-slate-400 hover:text-slate-600 text-sm font-bold">&times;</button>
            </div>

            <div class="grid grid-cols-2 gap-3 text-xs bg-slate-50 p-4 rounded-xl border border-slate-100 mb-5">
                <div>
                    <span class="text-slate-400 block">NISN</span>
                    <span class="font-bold text-slate-700" x-text="detailData.nisn"></span>
                </div>
                <div>
                    <span class="text-slate-400 block">Jenis Kelamin</span>
                    <span class="font-bold text-slate-700" x-text="detailData.jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'"></span>
                </div>
                <div>
                    <span class="text-slate-400 block">Tempat, Tanggal Lahir</span>
                    <span class="font-bold text-slate-700" x-text="(detailData.tempat_lahir || '-') + ', ' + (detailData.tanggal_lahir || '-')"></span>
                </div>
                <div>
                    <span class="text-slate-400 block">Asal Sekolah</span>
                    <span class="font-bold text-slate-700" x-text="detailData.asal_sekolah || '-'"></span>
                </div>
                <div>
                    <span class="text-slate-400 block">Pilihan Jurusan 1</span>
                    <span class="font-bold text-blue-700" x-text="detailData.jurusan_1 || '-'"></span>
                </div>
                <div>
                    <span class="text-slate-400 block">Pilihan Jurusan 2</span>
                    <span class="font-bold text-slate-700" x-text="detailData.jurusan_2 || '-'"></span>
                </div>
                <div>
                    <span class="text-slate-400 block">No. HP Siswa</span>
                    <span class="font-bold text-slate-700" x-text="detailData.no_hp_siswa || '-'"></span>
                </div>
                <div>
                    <span class="text-slate-400 block">Nama &amp; HP Orang Tua</span>
                    <span class="font-bold text-slate-700" x-text="(detailData.nama_orang_tua || '-') + ' (' + (detailData.no_hp_ortu || '-') + ')'"></span>
                </div>
                <div class="col-span-2">
                    <span class="text-slate-400 block">Alamat Lengkap</span>
                    <span class="font-bold text-slate-700" x-text="detailData.alamat || '-'"></span>
                </div>
            </div>

            <!-- Form Update Status Seleksi -->
            <form :action="'<?= base_url('admin/ppdb/verifikasi/') ?>' + detailData.id_pendaftar" method="POST" class="space-y-4">
                <?= csrf_field() ?>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Ubah Status Seleksi PPDB</label>
                    <select name="status_seleksi" x-model="detailData.status_seleksi" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold">
                        <option value="Menunggu Verifikasi">Menunggu Verifikasi</option>
                        <option value="Diterima">Diterima</option>
                        <option value="Cadangan">Cadangan</option>
                        <option value="Ditolak">Ditolak</option>
                    </select>
                </div>

                <div class="flex justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="modalDetail = false" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 rounded-xl">Tutup</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-blue-700 hover:bg-blue-800 rounded-xl">Simpan Status</button>
                </div>
            </form>
        </div>
    </div>

</div>

<?= $this->endSection() ?>