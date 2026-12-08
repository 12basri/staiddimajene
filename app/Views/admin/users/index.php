<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Header Halaman -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Manajemen Pengguna &amp; Hak Akses</h2>
        <p class="text-xs text-slate-500 mt-1">Kelola akun administrator, operator akademik, panitia PMB, dan humas STAI DDI Majene.</p>
    </div>
    <a href="<?= base_url('admin/users/tambah') ?>" class="inline-flex items-center justify-center px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
        + Tambah Pengguna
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
                    <th class="py-3.5 px-4">No</th>
                    <th class="py-3.5 px-4">Pengguna</th>
                    <th class="py-3.5 px-4">Username &amp; Email</th>
                    <th class="py-3.5 px-4">Role / Hak Akses</th>
                    <th class="py-3.5 px-4">Login Terakhir</th>
                    <th class="py-3.5 px-4">Status</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                <?php if (!empty($pengguna)) : ?>
                    <?php $no = 1;
                    foreach ($pengguna as $row) : ?>
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 text-slate-500"><?= $no++ ?></td>
                            <td class="py-3 px-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs overflow-hidden shrink-0">
                                        <?php if (!empty($row['foto']) && file_exists('uploads/users/' . $row['foto'])) : ?>
                                            <img src="<?= base_url('uploads/users/' . $row['foto']) ?>" alt="<?= esc($row['nama_lengkap']) ?>" class="w-full h-full object-cover">
                                        <?php else : ?>
                                            <?= strtoupper(substr($row['nama_lengkap'], 0, 2)) ?>
                                        <?php endif; ?>
                                    </div>
                                    <p class="font-bold text-slate-800"><?= esc($row['nama_lengkap']) ?></p>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-xs">
                                <p class="font-semibold text-slate-700">@<?= esc($row['username']) ?></p>
                                <p class="text-slate-400"><?= esc($row['email']) ?></p>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700">
                                    <?= esc($row['role']) ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-500"><?= esc($row['last_login'] ?? 'Belum pernah') ?></td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold <?= ($row['status'] ?? 'Aktif') === 'Aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600' ?>">
                                    <?= esc($row['status'] ?? 'Aktif') ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                <a href="<?= base_url('admin/users/edit/' . $row['id_user']) ?>" class="inline-block px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-semibold rounded-lg transition">Edit</a>
                                <a href="<?= base_url('admin/users/hapus/' . $row['id_user']) ?>" onclick="return confirm('Yakin ingin menghapus akun pengguna ini?')" class="inline-block px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold rounded-lg transition">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="7" class="py-8 text-center text-xs text-slate-400">Belum ada data pengguna.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>