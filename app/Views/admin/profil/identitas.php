<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Header Halaman -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Identitas &amp; Sambutan Kampus</h2>
        <p class="text-xs text-slate-500 mt-1">Kelola informasi profil utama, Ketua STAI, kontak, dan sejarah STAI DDI Majene.</p>
    </div>
</div>

<!-- Flash Message Sukses -->
<?php if (session()->getFlashdata('success')) : ?>
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-medium flex items-center justify-between">
        <span><?= session()->getFlashdata('success') ?></span>
    </div>
<?php endif; ?>

<!-- Form Update Profil Kampus -->
<form action="<?= base_url('admin/profil/identitas/update') ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Kolom Kiri: Logo & Foto Ketua STAI -->
        <div class="space-y-6">
            <!-- Card Logo Kampus -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
                <h3 class="font-bold text-slate-800 text-sm mb-4 border-b border-slate-100 pb-3">Logo Kampus</h3>
                <div class="flex flex-col items-center text-center">
                    <div class="w-28 h-28 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center p-3 mb-4 overflow-hidden">
                        <?php if (!empty($profil['logo'])) : ?>
                            <img src="<?= base_url('uploads/profil/' . $profil['logo']) ?>" alt="Logo STAI DDI Majene" class="w-full h-full object-contain">
                        <?php else : ?>
                            <img src="<?= base_url('assets/images/logo-stai.png') ?>" alt="Default Logo" class="w-full h-full object-contain opacity-60">
                        <?php endif; ?>
                    </div>
                    <input type="file" name="logo" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition cursor-pointer">
                    <p class="text-[11px] text-slate-400 mt-2">Format: PNG/JPG/WEBP (Maks. 2MB)</p>
                </div>
            </div>

            <!-- Card Ketua STAI -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
                <h3 class="font-bold text-slate-800 text-sm mb-4 border-b border-slate-100 pb-3">Ketua STAI DDI Majene</h3>
                <div class="flex flex-col items-center text-center mb-4">
                    <div class="w-28 h-28 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center overflow-hidden mb-3">
                        <?php if (!empty($profil['foto_ketua'])) : ?>
                            <img src="<?= base_url('uploads/profil/' . $profil['foto_ketua']) ?>" alt="Foto Ketua STAI" class="w-full h-full object-cover">
                        <?php else : ?>
                            <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        <?php endif; ?>
                    </div>
                    <input type="file" name="foto_ketua" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition cursor-pointer">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Ketua STAI &amp; Gelar</label>
                    <input type="text" name="ketua_stai" value="<?= esc($profil['ketua_stai'] ?? '') ?>" placeholder="Contoh: Dr. H. Nama Ketua, M.Ag."
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Form Detail Kampus -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Informasi Umum -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
                <h3 class="font-bold text-slate-800 text-sm border-b border-slate-100 pb-3">Informasi Umum Perguruan Tinggi</h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Perguruan Tinggi</label>
                        <input type="text" name="nama_kampus" required value="<?= esc($profil['nama_kampus'] ?? 'STAI DDI Majene') ?>"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kode PT (PDDIKTI)</label>
                        <input type="text" name="kode_pt" value="<?= esc($profil['kode_pt'] ?? '') ?>" placeholder="Contoh: 213049"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Akreditasi Institusi</label>
                        <select name="akreditasi" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                            <?php $akre = $profil['akreditasi'] ?? 'Baik'; ?>
                            <option value="Unggul" <?= $akre === 'Unggul' ? 'selected' : '' ?>>Unggul</option>
                            <option value="Baik Sekali" <?= $akre === 'Baik Sekali' ? 'selected' : '' ?>>Baik Sekali</option>
                            <option value="Baik" <?= $akre === 'Baik' ? 'selected' : '' ?>>Baik</option>
                            <option value="B" <?= $akre === 'B' ? 'selected' : '' ?>>B</option>
                            <option value="C" <?= $akre === 'C' ? 'selected' : '' ?>>C</option>
                            <option value="Belum Akreditasi" <?= $akre === 'Belum Akreditasi' ? 'selected' : '' ?>>Belum Akreditasi</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">No. Telepon</label>
                        <input type="text" name="telepon" value="<?= esc($profil['telepon'] ?? '') ?>" placeholder="(0422) ..."
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Resmi</label>
                        <input type="email" name="email" value="<?= esc($profil['email'] ?? '') ?>" placeholder="info@staiddimajene.ac.id"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kecamatan</label>
                        <input type="text" name="kecamatan" value="<?= esc($profil['kecamatan'] ?? 'Banggae') ?>"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kabupaten / Kota</label>
                        <input type="text" name="kabupaten_kota" value="<?= esc($profil['kabupaten_kota'] ?? 'Kab. Majene') ?>"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Provinsi</label>
                        <input type="text" name="provinsi" value="<?= esc($profil['provinsi'] ?? 'Sulawesi Barat') ?>"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Lengkap Kampus</label>
                    <textarea name="alamat" rows="2" placeholder="Jl. ..."
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none"><?= esc($profil['alamat'] ?? '') ?></textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Website Resmi</label>
                        <input type="url" name="website" value="<?= esc($profil['website'] ?? 'https://staiddimajene.ac.id/') ?>"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Link / Embed Google Maps</label>
                        <input type="text" name="maps" value="<?= esc($profil['maps'] ?? '') ?>" placeholder="https://maps.google.com/..."
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                    </div>
                </div>
            </div>

            <!-- Sambutan & Sejarah -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
                <h3 class="font-bold text-slate-800 text-sm border-b border-slate-100 pb-3">Sambutan Ketua STAI &amp; Sejarah</h3>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Sambutan Ketua STAI</label>
                    <textarea name="sambutan_ketua" rows="5" placeholder="Tuliskan kata sambutan Ketua STAI DDI Majene..."
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none"><?= esc($profil['sambutan_ketua'] ?? '') ?></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Sejarah Singkat Kampus</label>
                    <textarea name="sejarah" rows="6" placeholder="Tuliskan sejarah berdirinya STAI DDI Majene..."
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none"><?= esc($profil['sejarah'] ?? '') ?></textarea>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="px-6 py-3 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-md transition">
                        Simpan Perubahan Profil
                    </button>
                </div>
            </div>
        </div>

    </div>
</form>

<?= $this->endSection() ?>