<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Header Halaman -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Struktur Pejabat Kampus</h2>
        <p class="text-xs text-slate-500 mt-1">Kelola jajaran Ketua, Wakil Ketua, Kaprodi, Kepala Lembaga/UPT beserta foto dan tautan media sosial.</p>
    </div>
    <a href="<?= base_url('admin/pejabat/tambah') ?>" class="inline-flex items-center justify-center px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
        + Tambah Pejabat
    </a>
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

<!-- Tabel Data -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                    <th class="py-3.5 px-4">Urutan</th>
                    <th class="py-3.5 px-4">Pejabat &amp; NIDN</th>
                    <th class="py-3.5 px-4">Jabatan Struktural</th>
                    <th class="py-3.5 px-4">Periode</th>
                    <th class="py-3.5 px-4">Sosial Media &amp; Akademik</th>
                    <th class="py-3.5 px-4">Status</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                <?php if (!empty($pejabat)) : ?>
                    <?php foreach ($pejabat as $row) : ?>
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-bold text-slate-500 text-xs">#<?= esc($row['urutan'] ?? 1) ?></td>
                            <td class="py-3 px-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs overflow-hidden shrink-0 border border-slate-200">
                                        <?php if (!empty($row['foto']) && file_exists(FCPATH . 'uploads/pejabat/' . $row['foto'])) : ?>
                                            <img src="<?= base_url('uploads/pejabat/' . $row['foto']) ?>" alt="<?= esc($row['nama_lengkap']) ?>" class="w-full h-full object-cover">
                                        <?php else : ?>
                                            <?= strtoupper(substr($row['nama_lengkap'], 0, 2)) ?>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-800"><?= esc($row['nama_lengkap']) ?></p>
                                        <p class="text-[11px] text-slate-400">NIDN/NIP: <?= esc($row['nidn_nip'] ?: '-') ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <p class="font-semibold text-slate-700 text-xs"><?= esc($row['jabatan']) ?></p>
                                <span class="inline-block mt-1 px-2 py-0.5 rounded-md text-[10px] font-semibold bg-emerald-50 text-emerald-700">
                                    <?= esc($row['kategori_level'] ?? 'Pimpinan Utama') ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-600 whitespace-nowrap"><?= esc($row['periode'] ?? '2024-2028') ?></td>
                            <td class="py-3 px-4">
                                <div class="flex flex-wrap gap-1.5 text-[11px]">
                                    <?php if (!empty($row['facebook'])) : ?>
                                        <a href="<?= esc($row['facebook']) ?>" target="_blank" class="px-2 py-0.5 rounded bg-blue-50 text-blue-700 font-medium hover:bg-blue-100">FB</a>
                                    <?php endif; ?>
                                    <?php if (!empty($row['instagram'])) : ?>
                                        <a href="<?= esc($row['instagram']) ?>" target="_blank" class="px-2 py-0.5 rounded bg-pink-50 text-pink-700 font-medium hover:bg-pink-100">IG</a>
                                    <?php endif; ?>
                                    <?php if (!empty($row['linkedin'])) : ?>
                                        <a href="<?= esc($row['linkedin']) ?>" target="_blank" class="px-2 py-0.5 rounded bg-sky-50 text-sky-700 font-medium hover:bg-sky-100">IN</a>
                                    <?php endif; ?>
                                    <?php if (!empty($row['scholar_url'])) : ?>
                                        <a href="<?= esc($row['scholar_url']) ?>" target="_blank" class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-medium hover:bg-emerald-100">Scholar</a>
                                    <?php endif; ?>
                                    <?php if (!empty($row['email'])) : ?>
                                        <a href="mailto:<?= esc($row['email']) ?>" class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-medium hover:bg-slate-200">Email</a>
                                    <?php endif; ?>
                                    <?php if (empty($row['facebook']) && empty($row['instagram']) && empty($row['linkedin']) && empty($row['scholar_url']) && empty($row['email'])) : ?>
                                        <span class="text-slate-400">-</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold <?= ($row['status'] ?? 'Aktif') === 'Aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600' ?>">
                                    <?= esc($row['status'] ?? 'Aktif') ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                <a href="<?= base_url('admin/pejabat/edit/' . $row['id_pejabat']) ?>" class="inline-block px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-semibold rounded-lg transition">Edit</a>
                                <a href="<?= base_url('admin/pejabat/hapus/' . $row['id_pejabat']) ?>" onclick="return confirm('Yakin ingin menghapus data pejabat ini?')" class="inline-block px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold rounded-lg transition">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="7" class="py-8 text-center text-xs text-slate-400">Belum ada data pejabat struktural kampus.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>