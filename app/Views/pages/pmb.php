<?= $this->extend('pages/layout/main') ?>

<?= $this->section('content') ?>

<?php
try {
    $db = \Config\Database::connect();

    if (empty($identitas)) {
        $identitas = $profilKampus ?? $profilSekolah ?? ($db->table('profil_kampus')->get()->getRowArray() ?? []);
    }

    // Ambil daftar program studi aktif untuk pilihan pendaftaran
    if (empty($list_prodi) && $db->tableExists('program_studi')) {
        $qProdi = $db->table('program_studi');
        if ($db->fieldExists('status', 'program_studi')) {
            $qProdi->where('status', 'Aktif');
        }
        $list_prodi = $qProdi->orderBy('nama_prodi', 'ASC')->get()->getResultArray();
    }

    // Ambil informasi PMB dari database jika tabel tersedia
    if (empty($info_pmb) && empty($pmb)) {
        foreach (['pmb', 'info_pmb', 'gelombang_pmb', 'ppdb'] as $tbl) {
            if ($db->tableExists($tbl)) {
                $info_pmb = $db->table($tbl)->get()->getResultArray();
                break;
            }
        }
    }
} catch (\Throwable $e) {
    $identitas  = $identitas ?? [];
    $list_prodi = $list_prodi ?? [];
    $info_pmb   = $info_pmb ?? [];
}

$namaKampus  = $identitas['nama_kampus'] ?? $identitas['nama_sekolah'] ?? 'STAI DDI Majene';
$alamat      = !empty($identitas['alamat']) ? $identitas['alamat'] : 'Jl. KH. Muhammad Saleh, Kel. Baru, Kec. Banggae, Kab. Majene, Sulawesi Barat';
$telepon     = !empty($identitas['telepon']) ? $identitas['telepon'] : '+62 821-8444-3004';
$rawWa       = !empty($identitas['whatsapp']) ? $identitas['whatsapp'] : (!empty($identitas['telepon']) ? $identitas['telepon'] : '6282184443004');
$waNumber    = preg_replace('/[^0-9]/', '', $rawWa);
if (str_starts_with($waNumber, '0')) {
    $waNumber = '62' . substr($waNumber, 1);
}

$dataPmb     = $pmb ?? $info_pmb ?? [];
$tahunAjaran = date('Y') . '/' . (date('Y') + 1);
$linkDaftar  = $identitas['link_pmb'] ?? $identitas['url_pmb'] ?? '';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16 space-y-12">

    <!-- ================= 1. HERO BANNER PMB ================= -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-950 via-emerald-900 to-teal-950 text-white p-8 sm:p-12 lg:p-14 shadow-xl border border-emerald-800/60">
        <!-- Aksen Dekoratif -->
        <div class="absolute -right-12 -top-12 w-72 h-72 bg-amber-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-12 -bottom-12 w-64 h-64 bg-emerald-400/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-8 space-y-4">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-amber-500/20 border border-amber-400/30 text-amber-300 text-xs font-extrabold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                    Penerimaan Mahasiswa Baru TA <?= esc($tahunAjaran) ?>
                </span>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight leading-tight">
                    Bergabung Bersama <span class="text-amber-400"><?= esc($namaKampus) ?></span>
                </h1>

                <p class="text-emerald-100/85 text-sm sm:text-base leading-relaxed max-w-2xl">
                    Wujudkan cita-cita menjadi sarjana muslim yang berilmu amaliah, beramal ilmiah, dan berakhlakul karimah. Pendaftaran mahasiswa baru dibuka melalui jalur reguler, prestasi, dan beasiswa.
                </p>

                <div class="pt-3 flex flex-wrap items-center gap-3">
                    <?php if (!empty($linkDaftar)) : ?>
                        <a href="<?= esc($linkDaftar) ?>" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 px-6 py-3.5 bg-amber-500 hover:bg-amber-400 text-emerald-950 text-xs sm:text-sm font-extrabold rounded-xl shadow-lg shadow-amber-500/20 transition">
                            <span>FORMULIR PENDAFTARAN ONLINE</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    <?php else : ?>
                        <a href="#form-konfirmasi-pmb"
                            class="inline-flex items-center gap-2 px-6 py-3.5 bg-amber-500 hover:bg-amber-400 text-emerald-950 text-xs sm:text-sm font-extrabold rounded-xl shadow-lg shadow-amber-500/20 transition">
                            <span>DAFTAR SEKARANG</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                            </svg>
                        </a>
                    <?php endif; ?>

                    <a href="https://wa.me/<?= esc($waNumber) ?>?text=Assalamu'alaikum%20Panitia%20PMB%20STAI%20DDI%20Majene,%20saya%20ingin%20konsultasi%20pendaftaran%20mahasiswa%20baru..."
                        target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 px-5 py-3.5 bg-white/10 hover:bg-white/20 border border-white/15 text-white text-xs sm:text-sm font-bold rounded-xl backdrop-blur-sm transition">
                        <span>Tanya Panitia via WhatsApp</span>
                    </a>
                </div>
            </div>

            <!-- Kartu Kontak Cepat Panitia PMB -->
            <div class="lg:col-span-4 bg-white/10 backdrop-blur-md border border-white/15 rounded-3xl p-6 space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl bg-amber-500 text-emerald-950 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                    </div>
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-amber-300 block">Layanan Informasi PMB</span>
                        <span class="text-base font-extrabold text-white"><?= esc($telepon) ?></span>
                    </div>
                </div>
                <p class="text-xs text-emerald-100/80 leading-relaxed">
                    Sekretariat Panitia PMB buka setiap hari kerja (Senin &ndash; Sabtu, pukul 08.00 &ndash; 16.00 WITA) di Kampus <?= esc($namaKampus) ?>.
                </p>
                <div class="pt-2 border-t border-white/10 text-[11px] text-emerald-200/80">
                    <?= esc($alamat) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= 2. PILIHAN PROGRAM STUDI (S1) ================= -->
    <div class="space-y-6">
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-extrabold uppercase tracking-wider text-emerald-700">Pilihan Akademik</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Program Studi Sarjana (S1)</h2>
            <p class="text-xs sm:text-sm text-slate-500">Pilih program studi sesuai minat keilmuan dan rencana masa depan Anda.</p>
        </div>

        <?php if (!empty($list_prodi) && is_array($list_prodi)) : ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($list_prodi as $prd) : ?>
                    <?php
                    $namaProdi  = $prd['nama_prodi'] ?? 'Program Studi';
                    $jenjang    = $prd['jenjang'] ?? 'Sarjana (S1)';
                    $akreditasi = $prd['akreditasi'] ?? 'Terakreditasi BAN-PT';
                    $gelar      = $prd['gelar'] ?? $prd['gelar_lulusan'] ?? '';
                    $slugProdi  = !empty($prd['slug']) ? $prd['slug'] : ($prd['id_prodi'] ?? '');
                    ?>
                    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md hover:border-emerald-300 transition flex flex-col justify-between space-y-4">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200/70 text-[11px] font-bold">
                                    <?= esc($jenjang) ?>
                                </span>
                                <span class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-800 border border-amber-200/70 text-[11px] font-bold">
                                    <?= esc($akreditasi) ?>
                                </span>
                            </div>

                            <h3 class="text-lg font-extrabold text-slate-800 leading-snug">
                                <?= esc($namaProdi) ?>
                            </h3>

                            <?php if (!empty($gelar)) : ?>
                                <p class="text-xs text-slate-500">
                                    Gelar Lulusan: <strong class="text-slate-700"><?= esc($gelar) ?></strong>
                                </p>
                            <?php endif; ?>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                            <a href="<?= base_url('prodi/' . esc($slugProdi)) ?>" class="text-xs font-bold text-emerald-700 hover:text-amber-600 transition">
                                Profil Prodi &rarr;
                            </a>
                            <a href="https://wa.me/<?= esc($waNumber) ?>?text=Assalamu'alaikum%20Admin%20PMB%20STAI%20DDI%20Majene,%20saya%20berminat%20mendaftar%20pada%20Program%20Studi%20<?= urlencode($namaProdi) ?>"
                                target="_blank" rel="noopener noreferrer"
                                class="px-3 py-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-[11px] font-bold transition">
                                Daftar Prodi Ini
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="bg-white rounded-3xl p-8 border border-slate-200/80 text-center text-sm text-slate-500">
                Informasi daftar program studi sedang diperbarui. Silakan hubungi panitia PMB melalui WhatsApp <strong class="text-emerald-700"><?= esc($telepon) ?></strong>.
            </div>
        <?php endif; ?>
    </div>

    <!-- ================= 3. PERSYARATAN & ALUR PENDAFTARAN ================= -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <!-- Kartu Persyaratan Pendaftaran -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm space-y-5">
            <div class="flex items-center gap-3.5 border-b border-slate-100 pb-4">
                <div class="p-3 bg-emerald-50 text-emerald-700 rounded-2xl shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-extrabold text-slate-800">Persyaratan Pendaftaran</h2>
                    <p class="text-xs text-slate-500">Berkas administrasi calon mahasiswa baru</p>
                </div>
            </div>

            <ul class="space-y-3 text-xs sm:text-sm text-slate-600">
                <li class="flex items-start gap-3">
                    <span class="w-6 h-6 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">1</span>
                    <span>Lulusan SMA / MA / SMK / Pondok Pesantren Mu'adalah atau Paket C sederajat.</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="w-6 h-6 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">2</span>
                    <span>Fotokopi Ijazah terakhir atau Surat Keterangan Lulus (SKL) yang telah dilegalisir (2 rangkap).</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="w-6 h-6 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">3</span>
                    <span>Fotokopi Kartu Keluarga (KK) dan Kartu Tanda Penduduk (KTP) masing-masing 2 lembar.</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="w-6 h-6 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">4</span>
                    <span>Pas foto berwarna terbaru ukuran 3&times;4 dan 4&times;6 masing-masing 4 lembar (latar merah).</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="w-6 h-6 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">5</span>
                    <span>Mengisi formulir pendaftaran secara daring (online) atau langsung di Sekretariat Panitia PMB.</span>
                </li>
            </ul>
        </div>

        <!-- Kartu Alur & Jalur Beasiswa -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm space-y-5">
            <div class="flex items-center gap-3.5 border-b border-slate-100 pb-4">
                <div class="p-3 bg-amber-50 text-amber-600 rounded-2xl shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-extrabold text-slate-800">Alur Pendaftaran &amp; Beasiswa</h2>
                    <p class="text-xs text-slate-500">Tahapan seleksi dan program bantuan pendidikan</p>
                </div>
            </div>

            <div class="space-y-3 text-xs sm:text-sm text-slate-600">
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70">
                    <strong class="text-slate-800 block mb-0.5">1. Pengisian Biodata &amp; Pemilihan Prodi</strong>
                    <span>Calon mahasiswa mengisi formulir pendaftaran dan memilih Program Studi tujuan.</span>
                </div>
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70">
                    <strong class="text-slate-800 block mb-0.5">2. Verifikasi Berkas &amp; Tes Seleksi</strong>
                    <span>Verifikasi kelengkapan dokumen oleh panitia serta mengikuti tes potensi akademik dan baca tulis Al-Qur'an.</span>
                </div>
                <div class="p-3.5 rounded-2xl bg-emerald-50/80 border border-emerald-200/70">
                    <strong class="text-emerald-900 block mb-0.5">3. Program Beasiswa Tersedia</strong>
                    <span class="text-emerald-800">Tersedia informasi beasiswa KIP Kuliah, Beasiswa Tahfidz Al-Qur'an, Beasiswa Prestasi Akademik, serta Bantuan Pendidikan Yayasan DDI.</span>
                </div>
            </div>
        </div>

    </div>

    <!-- ================= 4. FORMULIR PENDAFTARAN CEPAT VIA WHATSAPP PANITIA ================= -->
    <div id="form-konfirmasi-pmb"
        x-data="{
            nama: '',
            asalSekolah: '',
            noHp: '',
            prodiPilihan: '',
            jalur: 'Reguler',
            kirimWa() {
                if (!this.nama.trim()) {
                    alert('Silakan isi nama lengkap calon mahasiswa terlebih dahulu.');
                    return;
                }
                const pesan = `Assalamu'alaikum Panitia PMB STAI DDI Majene,%0A%0ASaya ingin mendaftar sebagai Calon Mahasiswa Baru:%0A- *Nama Lengkap*: ${encodeURIComponent(this.nama)}%0A- *Asal Sekolah/Madrasah*: ${encodeURIComponent(this.asalSekolah || '-')}%0A- *No. WhatsApp*: ${encodeURIComponent(this.noHp || '-')}%0A- *Pilihan Program Studi*: ${encodeURIComponent(this.prodiPilihan || '-')}%0A- *Jalur Pendaftaran*: ${encodeURIComponent(this.jalur)}%0A%0AMohon informasi langkah pendaftaran selanjutnya. Terima kasih.`;
                window.open('https://wa.me/<?= esc($waNumber) ?>?text=' + pesan, '_blank');
            }
        }"
        class="bg-white p-6 sm:p-10 rounded-3xl border border-slate-200/80 shadow-sm space-y-6">

        <div class="max-w-2xl space-y-1.5">
            <span class="text-xs font-extrabold uppercase tracking-wider text-emerald-700">Registrasi Cepat</span>
            <h2 class="text-2xl font-extrabold text-slate-900">Formulir Pendaftaran Awal Calon Mahasiswa</h2>
            <p class="text-xs sm:text-sm text-slate-500">
                Isi data singkat di bawah ini untuk terhubung langsung dengan Panitia PMB <?= esc($namaKampus) ?> melalui WhatsApp.
            </p>
        </div>

        <form @submit.prevent="kirimWa()" class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700">Nama Lengkap (Sesuai Ijazah) <span class="text-rose-600">*</span></label>
                <input type="text" x-model="nama" required placeholder="Masukkan nama lengkap Anda"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:border-emerald-600 focus:outline-none transition">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700">Asal Sekolah / Madrasah / Pesantren</label>
                <input type="text" x-model="asalSekolah" placeholder="Contoh: MA DDI Majene / SMAN 1 Majene"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:border-emerald-600 focus:outline-none transition">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700">Nomor WhatsApp Aktif</label>
                <input type="tel" x-model="noHp" placeholder="Contoh: 0821xxxxxxxx"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:border-emerald-600 focus:outline-none transition">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700">Pilihan Program Studi (S1)</label>
                <select x-model="prodiPilihan"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:border-emerald-600 focus:outline-none transition">
                    <option value="">-- Pilih Program Studi --</option>
                    <?php if (!empty($list_prodi)) : ?>
                        <?php foreach ($list_prodi as $prd) : ?>
                            <option value="<?= esc($prd['nama_prodi']) ?>"><?= esc($prd['nama_prodi']) ?></option>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <option value="Pendidikan Agama Islam (PAI)">Pendidikan Agama Islam (PAI)</option>
                        <option value="Hukum Keluarga Islam (Ahwal Syakhshiyyah)">Hukum Keluarga Islam (Ahwal Syakhshiyyah)</option>
                        <option value="Ekonomi Syariah">Ekonomi Syariah</option>
                    <?php endif; ?>
                </select>
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700">Jalur Pendaftaran</label>
                <select x-model="jalur"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:border-emerald-600 focus:outline-none transition">
                    <option value="Reguler">Jalur Reguler</option>
                    <option value="Beasiswa KIP Kuliah">Jalur Beasiswa KIP Kuliah</option>
                    <option value="Beasiswa Tahfidz / Prestasi">Jalur Beasiswa Tahfidz / Prestasi</option>
                    <option value="Pindahan / Lanjutan">Jalur Mahasiswa Pindahan</option>
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 bg-emerald-700 hover:bg-emerald-800 text-white text-xs sm:text-sm font-extrabold rounded-xl shadow-md transition">
                    <span>KIRIM DATA PENDAFTARAN KE PANITIA PMB</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </div>
        </form>
    </div>

</div>

<?= $this->endSection() ?>