<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Header Halaman -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Identitas &amp; Sambutan Sekolah</h2>
        <p class="text-xs text-slate-500 mt-1">Kelola informasi profil utama, kepala sekolah, kontak, dan sejarah SMK YPPP Wonomulyo.</p>
    </div>
</div>

<!-- Flash Message Sukses -->
<?php if (session()->getFlashdata('success')) : ?>
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-medium flex items-center justify-between">
        <span><?= session()->getFlashdata('success') ?></span>
    </div>
<?php endif; ?>

<!-- Form Update Profil Sekolah -->
<form action="<?= base_url('admin/profil/identitas/update') ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Kolom Kiri: Logo & Foto Kepala Sekolah -->
        <div class="space-y-6">
            <!-- Card Logo Sekolah -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
                <h3 class="font-bold text-slate-800 text-sm mb-4 border-b border-slate-100 pb-3">Logo Sekolah</h3>
                <div class="flex flex-col items-center text-center">
                    <div class="w-28 h-28 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center p-3 mb-4 overflow-hidden">
                        <?php if (!empty($profil['logo'])) : ?>
                            <img src="<?= base_url('uploads/profil/' . $profil['logo']) ?>" alt="Logo Sekolah" class="w-full h-full object-contain">
                        <?php else : ?>
                            <img src="<?= base_url('assets/images/logo-smk.png') ?>" alt="Default Logo" class="w-full h-full object-contain opacity-60">
                        <?php endif; ?>
                    </div>
                    <input type="file" name="logo" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition cursor-pointer">
                    <p class="text-[11px] text-slate-400 mt-2">Format: PNG/JPG/WEBP (Maks. 2MB)</p>
                </div>
            </div>

            <!-- Card Kepala Sekolah -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
                <h3 class="font-bold text-slate-800 text-sm mb-4 border-b border-slate-100 pb-3">Kepala Sekolah</h3>
                <div class="flex flex-col items-center text-center mb-4">
                    <div class="w-28 h-28 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center overflow-hidden mb-3">
                        <?php if (!empty($profil['foto_kepsek'])) : ?>
                            <img src="<?= base_url('uploads/profil/' . $profil['foto_kepsek']) ?>" alt="Foto Kepala Sekolah" class="w-full h-full object-cover">
                        <?php else : ?>
                            <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        <?php endif; ?>
                    </div>
                    <input type="file" name="foto_kepsek" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition cursor-pointer">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Kepala Sekolah &amp; Gelar</label>
                    <input type="text" name="kepala_sekolah" value="<?= esc($profil['kepala_sekolah'] ?? '') ?>" placeholder="Contoh: Drs. H. Nama Kepsek, M.Pd."
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-blue-600 focus:outline-none">
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Form Detail Sekolah -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Informasi Umum -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
                <h3 class="font-bold text-slate-800 text-sm border-b border-slate-100 pb-3">Informasi Umum Sekolah</h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Sekolah</label>
                        <input type="text" name="nama_sekolah" required value="<?= esc($profil['nama_sekolah'] ?? 'SMK YPPP Wonomulyo') ?>"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-blue-600 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">NPSN</label>
                        <input type="text" name="npsn" value="<?= esc($profil['npsn'] ?? '') ?>" placeholder="Nomor NPSN"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-blue-600 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Akreditasi</label>
                        <select name="akreditasi" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-blue-600 focus:outline-none">
                            <?php $akre = $profil['akreditasi'] ?? 'A'; ?>
                            <option value="A" <?= $akre === 'A' ? 'selected' : '' ?>>A (Unggul)</option>
                            <option value="B" <?= $akre === 'B' ? 'selected' : '' ?>>B (Baik)</option>
                            <option value="C" <?= $akre === 'C' ? 'selected' : '' ?>>C (Cukup)</option>
                            <option value="Belum Akreditasi" <?= $akre === 'Belum Akreditasi' ? 'selected' : '' ?>>Belum Akreditasi</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">No. Telepon</label>
                        <input type="text" name="telepon" value="<?= esc($profil['telepon'] ?? '') ?>" placeholder="(0428) ..."
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-blue-600 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Resmi</label>
                        <input type="email" name="email" value="<?= esc($profil['email'] ?? '') ?>" placeholder="info@smksypppwonomulyo.sch.id"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-blue-600 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kecamatan</label>
                        <input type="text" name="kecamatan" value="<?= esc($profil['kecamatan'] ?? 'Wonomulyo') ?>"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-blue-600 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kabupaten / Kota</label>
                        <input type="text" name="kabupaten_kota" value="<?= esc($profil['kabupaten_kota'] ?? 'Kab. Polewali Mandar') ?>"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-blue-600 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Provinsi</label>
                        <input type="text" name="provinsi" value="<?= esc($profil['provinsi'] ?? 'Sulawesi Barat') ?>"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-blue-600 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Lengkap</label>
                    <textarea name="alamat" rows="2" placeholder="Jl. ..."
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-blue-600 focus:outline-none"><?= esc($profil['alamat'] ?? '') ?></textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Website</label>
                        <input type="url" name="website" value="<?= esc($profil['website'] ?? 'https://smksypppwonomulyo.sch.id/') ?>"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-blue-600 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Link / Embed Google Maps</label>
                        <input type="text" name="maps" value="<?= esc($profil['maps'] ?? '') ?>" placeholder="https://maps.google.com/..."
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-blue-600 focus:outline-none">
                    </div>
                </div>
            </div>

            <!-- Sambutan & Sejarah -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
                <h3 class="font-bold text-slate-800 text-sm border-b border-slate-100 pb-3">Sambutan Kepala Sekolah &amp; Sejarah</h3>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Sambutan Kepala Sekolah</label>
                    <textarea name="sambutan_kepsek" rows="5" placeholder="Tuliskan kata sambutan kepala sekolah..."
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-blue-600 focus:outline-none"><?= esc($profil['sambutan_kepsek'] ?? '') ?></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Sejarah Singkat Sekolah</label>
                    <textarea name="sejarah" rows="6" placeholder="Tuliskan sejarah berdirinya SMK YPPP Wonomulyo..."
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-blue-600 focus:outline-none"><?= esc($profil['sejarah'] ?? '') ?></textarea>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="px-6 py-3 bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold rounded-xl shadow-md transition">
                        Simpan Perubahan Profil
                    </button>
                </div>
            </div>
        </div>

    </div>
</form>

<?= $this->endSection() ?>