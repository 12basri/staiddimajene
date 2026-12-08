<!-- Footer Publik STAI DDI Majene -->
<?php
$identitas   = $profilKampus ?? $profilSekolah ?? $identitas ?? [];
$namaKampus  = $identitas['nama_kampus'] ?? $identitas['nama_sekolah'] ?? 'STAI DDI Majene';
$tagline     = !empty($identitas['motto']) ? $identitas['motto'] : 'Berilmu Amaliah, Beramal Ilmiah, dan Berakhlakul Karimah.';
$alamat      = !empty($identitas['alamat']) ? $identitas['alamat'] : 'Jl. KH. Muhammad Saleh, Kel. Baru, Kec. Banggae, Kab. Majene, Sulawesi Barat';
$emailKampus = !empty($identitas['email']) ? $identitas['email'] : 'info@staiddimajene.ac.id';
$telepon     = !empty($identitas['telepon']) ? $identitas['telepon'] : '+62 821-8444-3004';
$rawWa       = !empty($identitas['whatsapp']) ? $identitas['whatsapp'] : (!empty($identitas['telepon']) ? $identitas['telepon'] : '6282184443004');
$waNumber    = preg_replace('/[^0-9]/', '', $rawWa);
if (str_starts_with($waNumber, '0')) {
    $waNumber = '62' . substr($waNumber, 1);
}

// Tautan Media Sosial Resmi STAI DDI Majene
$fbUrl = !empty($identitas['facebook']) ? $identitas['facebook'] : 'https://www.facebook.com/share/1CoJ17h3nz/';
$igUrl = !empty($identitas['instagram']) ? $identitas['instagram'] : 'https://www.instagram.com/staiddi.majene?igsh=MWNoeWs1ODZpYmQ1bQ==';
$ytUrl = !empty($identitas['youtube']) ? $identitas['youtube'] : 'https://youtube.com/@staiddimajene1938?si=yLsdecRCiUezh4Io';

// Deteksi otomatis nama kolom & folder penyimpanan logo kampus (selaras dengan header.php)
$fileLogo = trim((string)($identitas['logo'] ?? $identitas['logo_kampus'] ?? ''));

if ($fileLogo !== '') {
    if (str_starts_with($fileLogo, 'http://') || str_starts_with($fileLogo, 'https://')) {
        $logoKampus = $fileLogo;
    } elseif (is_file(FCPATH . ltrim($fileLogo, '/'))) {
        $logoKampus = base_url(ltrim($fileLogo, '/'));
    } elseif (is_file(FCPATH . 'uploads/profil/' . $fileLogo)) {
        $logoKampus = base_url('uploads/profil/' . $fileLogo);
    } elseif (is_file(FCPATH . 'uploads/identitas/' . $fileLogo)) {
        $logoKampus = base_url('uploads/identitas/' . $fileLogo);
    } elseif (is_file(FCPATH . 'uploads/logo/' . $fileLogo)) {
        $logoKampus = base_url('uploads/logo/' . $fileLogo);
    } else {
        $logoKampus = base_url('uploads/profil/' . $fileLogo);
    }
} else {
    $logoKampus = is_file(FCPATH . 'assets/images/logo-stai.png')
        ? base_url('assets/images/logo-stai.png')
        : 'https://ui-avatars.com/api/?name=STAI&background=f59e0b&color=022c22&bold=true';
}
?>

<footer class="bg-emerald-950 text-emerald-100/80 border-t border-emerald-900/80 pt-12 pb-6 mt-auto flex-shrink-0 w-full">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Main Footer Grid (4 Kolom) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 pb-10 border-b border-emerald-900/80">

            <!-- Kolom 1: Profil Singkat & Sosmed -->
            <div class="space-y-4">
                <div class="flex items-center space-x-3">
                    <img src="<?= esc($logoKampus) ?>"
                        alt="Logo <?= esc($namaKampus) ?>"
                        onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=STAI&background=f59e0b&color=022c22&bold=true';"
                        class="w-11 h-11 object-contain drop-shadow rounded-lg bg-white/10 p-1 border border-white/10">
                    <div>
                        <h2 class="font-bold text-base text-white tracking-wide leading-tight">STAI DDI</h2>
                        <p class="text-[11px] text-amber-400 font-bold uppercase tracking-wider">Majene</p>
                    </div>
                </div>
                <p class="text-xs text-emerald-200/75 leading-relaxed">
                    <?= esc($tagline) ?> Portal resmi informasi akademik, program studi, penelitian &amp; pengabdian (LPPM), kemahasiswaan, serta Penerimaan Mahasiswa Baru (PMB) <?= esc($namaKampus) ?>.
                </p>
                <!-- Media Sosial -->
                <div class="flex space-x-3 pt-2">
                    <a href="<?= esc($fbUrl) ?>" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-lg bg-emerald-900/70 border border-emerald-800 hover:bg-amber-500 hover:border-amber-500 hover:text-emerald-950 flex items-center justify-center transition" aria-label="Facebook">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" />
                        </svg>
                    </a>
                    <a href="<?= esc($igUrl) ?>" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-lg bg-emerald-900/70 border border-emerald-800 hover:bg-amber-500 hover:border-amber-500 hover:text-emerald-950 flex items-center justify-center transition" aria-label="Instagram">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                        </svg>
                    </a>
                    <a href="<?= esc($ytUrl) ?>" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-lg bg-emerald-900/70 border border-emerald-800 hover:bg-amber-500 hover:border-amber-500 hover:text-emerald-950 flex items-center justify-center transition" aria-label="YouTube">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Kolom 2: Navigasi Utama -->
            <div class="space-y-3">
                <h3 class="text-xs font-bold text-white uppercase tracking-wider border-b border-emerald-900 pb-2">Navigasi Utama</h3>
                <ul class="space-y-2 text-xs text-emerald-200/75">
                    <li><a href="<?= base_url('/') ?>" class="hover:text-amber-400 transition">Beranda</a></li>
                    <li><a href="<?= base_url('profil') ?>" class="hover:text-amber-400 transition">Profil &amp; Visi Misi</a></li>
                    <li><a href="<?= base_url('struktur-pejabat') ?>" class="hover:text-amber-400 transition">Struktur Pejabat Kampus</a></li>
                    <li><a href="<?= base_url('dosen') ?>" class="hover:text-amber-400 transition">Direktori Dosen &amp; Tendik</a></li>
                    <li><a href="<?= base_url('berita') ?>" class="hover:text-amber-400 transition">Berita &amp; Artikel</a></li>
                    <li><a href="<?= base_url('pengumuman') ?>" class="hover:text-amber-400 transition">Pengumuman Akademik</a></li>
                </ul>
            </div>

            <!-- Kolom 3: Akademik & Kemahasiswaan -->
            <div class="space-y-3">
                <h3 class="text-xs font-bold text-white uppercase tracking-wider border-b border-emerald-900 pb-2">Akademik &amp; Layanan</h3>
                <ul class="space-y-2 text-xs text-emerald-200/75">
                    <li><a href="<?= base_url('prodi') ?>" class="hover:text-amber-400 transition">Program Studi (S1)</a></li>
                    <li><a href="<?= base_url('lembaga') ?>" class="hover:text-amber-400 transition">Lembaga &amp; Unit (LPM/LPPM)</a></li>
                    <li><a href="<?= base_url('ukm') ?>" class="hover:text-amber-400 transition">ORMAWA &amp; UKM Mahasiswa</a></li>
                    <li><a href="<?= base_url('prestasi') ?>" class="hover:text-amber-400 transition">Prestasi Mahasiswa &amp; Kampus</a></li>
                    <li><a href="<?= base_url('mitra') ?>" class="hover:text-amber-400 transition">Mitra Kerja Sama</a></li>
                    <li><a href="<?= base_url('dokumen') ?>" class="hover:text-amber-400 transition">Pusat Unduhan &amp; Arsip</a></li>
                    <li><a href="<?= base_url('pmb') ?>" class="text-amber-400 font-semibold hover:text-amber-300 transition">Info &amp; Pendaftaran PMB &rarr;</a></li>
                </ul>
            </div>

            <!-- Kolom 4: Kontak & Lokasi Kampus -->
            <div class="space-y-3">
                <h3 class="text-xs font-bold text-white uppercase tracking-wider border-b border-emerald-900 pb-2">Kontak Kampus</h3>
                <ul class="space-y-2.5 text-xs text-emerald-200/75">
                    <li class="flex items-start space-x-2.5">
                        <svg class="w-4 h-4 text-amber-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span><?= esc($alamat) ?></span>
                    </li>
                    <li class="flex items-center space-x-2.5">
                        <svg class="w-4 h-4 text-amber-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span><?= esc($emailKampus) ?></span>
                    </li>
                    <li class="flex items-center space-x-2.5">
                        <a href="https://wa.me/<?= esc($waNumber) ?>?text=Assalamu'alaikum%20Admin%20STAI%20DDI%20Majene,%20saya%20ingin%20bertanya%20informasi%20kampus/PMB..." target="_blank" rel="noopener noreferrer" class="flex items-center space-x-2.5 hover:text-amber-400 transition group">
                            <svg class="w-4 h-4 text-emerald-400 group-hover:scale-110 transition-transform flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.572-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                            </svg>
                            <span class="font-medium hover:underline"><?= esc($telepon) ?></span>
                        </a>
                    </li>
                </ul>
            </div>

        </div>

        <!-- Bottom Footer (Copyright & Legal) -->
        <div class="pt-6 flex flex-col md:flex-row items-center justify-between gap-3 text-xs text-emerald-300/60">
            <div>
                &copy; <?= date('Y') ?> <span class="font-semibold text-emerald-100"><?= esc($namaKampus) ?></span>. Seluruh Hak Cipta Dilindungi.
            </div>
            <div class="flex items-center space-x-4">
                <a href="<?= base_url('fasilitas') ?>" class="hover:text-amber-400 transition">Sarana &amp; Prasarana</a>
                <span>&bull;</span>
                <a href="<?= base_url('galeri') ?>" class="hover:text-amber-400 transition">Galeri Kampus</a>
                <span>&bull;</span>
                <a href="<?= base_url('login') ?>" class="text-emerald-200/80 hover:text-amber-400 transition font-medium">Portal Admin</a>
            </div>
        </div>

    </div>
</footer>

<!-- Floating WhatsApp Button (Layanan Informasi & PMB) -->
<a href="https://wa.me/<?= esc($waNumber) ?>?text=Assalamu'alaikum%20Admin%20STAI%20DDI%20Majene,%20saya%20ingin%20bertanya%20informasi%20kampus/PMB..." target="_blank" rel="noopener noreferrer" class="fixed bottom-6 right-6 bg-emerald-600 hover:bg-emerald-500 text-white p-3.5 rounded-full shadow-lg hover:shadow-emerald-500/30 transition-all duration-300 z-50 flex items-center justify-center group" aria-label="Chat Via WhatsApp">
    <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.572-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
    </svg>
    <span class="max-w-0 overflow-hidden whitespace-nowrap group-hover:max-w-xs group-hover:ml-2 text-xs font-semibold transition-all duration-300 ease-in-out">
        Info &amp; PMB
    </span>
</a>