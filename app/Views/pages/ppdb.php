<?= $this->extend('pages/layout/main') ?>

<?= $this->section('content') ?>

<?php
$namaSekolah = $identitas['nama_sekolah'] ?? $profilSekolah['nama_sekolah'] ?? 'SMK YPPP Wonomulyo';
$telepon     = $identitas['telepon'] ?? '(0428) 51234';
$tahunAjaran = date('Y') . '/' . (date('Y') + 1);
$daftarJurusan = $jurusanList ?? $jurusan_list ?? $navJurusan ?? [];
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16 space-y-10">

    <!-- ================= 1. HERO BANNER PPDB ================= -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-slate-950 via-slate-900 to-blue-950 text-white p-6 sm:p-10 lg:p-12 shadow-xl border border-blue-900/40">
        <div class="max-w-3xl space-y-4">
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-lg bg-amber-500 text-slate-950 text-xs font-extrabold uppercase tracking-wider shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                <span>SPMB Online Tahun Ajaran <?= esc($tahunAjaran) ?></span>
            </span>
            <h1 class="text-2xl sm:text-4xl lg:text-5xl font-black tracking-tight leading-tight">
                Sistem Penerimaan Murid Baru
            </h1>
            <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                Bergabunglah bersama <strong><?= esc($namaSekolah) ?></strong>. Wujudkan masa depan karier dan wirausaha Anda melalui pendidikan vokasi berbasis kompetensi industri.
            </p>
        </div>
    </div>

    <!-- ================= 2. NOTIFIKASI BERHASIL / ERROR ================= -->
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl text-sm flex items-start gap-3 shadow-sm">
            <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div><?= session()->getFlashdata('success') ?></div>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')) : ?>
        <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-2xl text-xs sm:text-sm space-y-1.5 shadow-sm">
            <p class="font-bold">Mohon periksa kembali data pendaftaran Anda:</p>
            <ul class="list-disc list-inside space-y-1">
                <?php foreach (session()->getFlashdata('errors') as $err) : ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- ================= 3. KONTEN UTAMA: INFO SYARAT & FORMULIR ================= -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- Kolom Kiri: Alur, Syarat & Unduhan Brosur -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-5">
                <h2 class="text-lg font-extrabold text-slate-800 border-b border-slate-100 pb-3">
                    Persyaratan Pendaftaran
                </h2>
                <ul class="space-y-3 text-xs sm:text-sm text-slate-600">
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">1</span>
                        <span>Lulusan SMP/MTs atau sederajat yang dibuktikan dengan Ijazah / Surat Keterangan Lulus (SKL).</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">2</span>
                        <span>Memiliki Nomor Induk Siswa Nasional (NISN) yang aktif dan valid.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">3</span>
                        <span>Fotokopi Kartu Keluarga (KK) dan Akta Kelahiran masing-masing 2 lembar saat daftar ulang.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">4</span>
                        <span>Pas foto berwarna ukuran 3x4 sebanyak 4 lembar.</span>
                    </li>
                </ul>
            </div>

            <!-- Brosur / Dokumen PPDB jika ada di tabel dokumen -->
            <?php if (!empty($brosurPpdb)) : ?>
                <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200/80 space-y-3">
                    <h3 class="text-sm font-extrabold text-slate-800">Unduh Brosur &amp; Panduan</h3>
                    <div class="space-y-2">
                        <?php foreach ($brosurPpdb as $doc) : ?>
                            <a href="<?= base_url('dokumen/download/' . ($doc['id_dokumen'] ?? $doc['id'] ?? '')) ?>"
                                class="flex items-center justify-between p-3 bg-white hover:bg-blue-50 border border-slate-200 rounded-xl text-xs font-bold text-blue-700 transition">
                                <span class="truncate pr-2"><?= esc($doc['judul'] ?? 'Brosur PPDB') ?></span>
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Bantuan Panitia -->
            <div class="bg-amber-50 p-6 rounded-3xl border border-amber-200/80 space-y-2">
                <h3 class="text-sm font-extrabold text-amber-900">Butuh Bantuan Pendaftaran?</h3>
                <p class="text-xs text-amber-800 leading-relaxed">
                    Hubungi Sekretariat Panitia PPDB <?= esc($namaSekolah) ?> pada jam kerja melalui telepon <strong><?= esc($telepon) ?></strong>.
                </p>
            </div>
        </div>

        <!-- Kolom Kanan: Formulir Pendaftaran PPDB Online -->
        <div class="lg:col-span-8 bg-white p-6 sm:p-8 lg:p-10 rounded-3xl border border-slate-200/80 shadow-sm">
            <div class="border-b border-slate-100 pb-5 mb-6">
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-800">Formulir Pendaftaran Calon Siswa</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Isi biodata di bawah ini dengan lengkap dan benar sesuai ijazah/akta kelahiran.</p>
            </div>

            <form action="<?= base_url('ppdb/daftar') ?>" method="POST" class="space-y-5">
                <?= csrf_field() ?>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">NISN *</label>
                        <input type="text" name="nisn" value="<?= esc(old('nisn')) ?>" required maxlength="20" placeholder="10 digit nomor NISN"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap Calon Siswa *</label>
                        <input type="text" name="nama_lengkap" value="<?= esc(old('nama_lengkap')) ?>" required placeholder="Sesuai ijazah / akta"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Jenis Kelamin *</label>
                        <select name="jenis_kelamin" required
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white">
                            <option value="">-- Pilih --</option>
                            <option value="L" <?= old('jenis_kelamin') === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                            <option value="P" <?= old('jenis_kelamin') === 'P' ? 'selected' : '' ?>>Perempuan</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" value="<?= esc(old('tempat_lahir')) ?>" placeholder="Contoh: Wonomulyo"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="<?= esc(old('tanggal_lahir')) ?>"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Asal Sekolah (SMP / MTs Sederajat) *</label>
                    <input type="text" name="asal_sekolah" value="<?= esc(old('asal_sekolah')) ?>" required placeholder="Contoh: SMP Negeri 1 Wonomulyo"
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilihan Kompetensi Keahlian 1 *</label>
                        <select name="id_jurusan_pilihan1" required
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white">
                            <option value="">-- Pilih Jurusan Utama --</option>
                            <?php foreach ($daftarJurusan as $jur) : ?>
                                <?php $idJur = $jur['id_jurusan'] ?? $jur['id'] ?? ''; ?>
                                <option value="<?= esc($idJur) ?>" <?= (string)old('id_jurusan_pilihan1') === (string)$idJur ? 'selected' : '' ?>>
                                    <?= esc($jur['nama_jurusan']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilihan Kompetensi Keahlian 2 (Opsional)</label>
                        <select name="id_jurusan_pilihan2"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white">
                            <option value="">-- Pilih Jurusan Cadangan --</option>
                            <?php foreach ($daftarJurusan as $jur) : ?>
                                <?php $idJur = $jur['id_jurusan'] ?? $jur['id'] ?? ''; ?>
                                <option value="<?= esc($idJur) ?>" <?= (string)old('id_jurusan_pilihan2') === (string)$idJur ? 'selected' : '' ?>>
                                    <?= esc($jur['nama_jurusan']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">No. HP / WhatsApp Siswa *</label>
                        <input type="text" name="no_hp_siswa" value="<?= esc(old('no_hp_siswa')) ?>" required placeholder="08xxxxxxxxxx"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Orang Tua / Wali</label>
                        <input type="text" name="nama_orang_tua" value="<?= esc(old('nama_orang_tua')) ?>" placeholder="Nama Ayah / Ibu / Wali"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">No. HP Orang Tua / Wali</label>
                        <input type="text" name="no_hp_ortu" value="<?= esc(old('no_hp_ortu')) ?>" placeholder="08xxxxxxxxxx"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Lengkap Domisili *</label>
                    <textarea name="alamat" rows="3" required placeholder="Jalan, Dusun/Lingkungan, Desa/Kelurahan, Kecamatan, Kabupaten"
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white"><?= esc(old('alamat')) ?></textarea>
                </div>

                <div class="pt-3 flex justify-end">
                    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 bg-blue-700 hover:bg-blue-800 text-white text-sm font-extrabold rounded-xl shadow-md transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Kirim Formulir Pendaftaran</span>
                    </button>
                </div>
            </form>
        </div>

    </div>

</div>

<?= $this->endSection() ?>