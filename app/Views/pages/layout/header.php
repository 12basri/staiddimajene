<?php

/**
 * ============================================================================
 * HEADER & NAVIGASI PUBLIK - STAI DDI MAJENE
 * ============================================================================
 */

// 1. Prioritaskan data yang sudah dikirim oleh Home::getNavData()
$identitas  = $profilKampus ?? $profilSekolah ?? $identitas ?? null;
$list_prodi = $navProdi ?? $navJurusan ?? null;

// Fallback kueri database hanya jika halaman dirender di luar HomeController
if ($identitas === null || $list_prodi === null) {
    try {
        $db         = \Config\Database::connect();
        $identitas  = $identitas ?? ($db->table('profil_kampus')->get()->getRowArray() ?? []);
        $list_prodi = $list_prodi ?? $db->table('program_studi')->where('status', 'Aktif')->orderBy('nama_prodi', 'ASC')->get()->getResultArray();
    } catch (\Throwable $e) {
        $identitas  = $identitas ?? [];
        $list_prodi = $list_prodi ?? [];
    }
}

$namaKampus  = $identitas['nama_kampus'] ?? $identitas['nama_sekolah'] ?? 'STAI DDI Majene';
$kodePt      = $identitas['kode_pt'] ?? $identitas['npsn'] ?? '213173';
$telepon     = !empty($identitas['telepon']) ? $identitas['telepon'] : '+62 821-8444-3004';
$emailKampus = !empty($identitas['email']) ? $identitas['email'] : 'info@staiddimajene.ac.id';
$motto       = !empty($identitas['motto']) ? $identitas['motto'] : 'Berilmu Amaliah, Beramal Ilmiah, dan Berakhlakul Karimah';

// Tautan Media Sosial Resmi STAI DDI Majene
$fbUrl = !empty($identitas['facebook']) ? $identitas['facebook'] : 'https://www.facebook.com/share/1CoJ17h3nz/';
$igUrl = !empty($identitas['instagram']) ? $identitas['instagram'] : 'https://www.instagram.com/staiddi.majene?igsh=MWNoeWs1ODZpYmQ1bQ==';
$ytUrl = !empty($identitas['youtube']) ? $identitas['youtube'] : 'https://youtube.com/@staiddimajene1938?si=yLsdecRCiUezh4Io';

// Deteksi otomatis nama kolom & folder penyimpanan logo kampus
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

// 2. Deteksi Segmen URL untuk Indikator Menu Aktif
$uri       = service('uri');
$seg1      = $uri->getTotalSegments() >= 1 ? $uri->getSegment(1) : '';
$isProfil  = in_array($seg1, ['profil', 'struktur-pejabat', 'pejabat', 'dosen', 'lembaga', 'fasilitas'], true);
$isProdi   = in_array($seg1, ['prodi', 'program-studi'], true);
$isInfo    = in_array($seg1, ['berita', 'pengumuman', 'ukm', 'ormawa', 'prestasi', 'galeri'], true);
?>

<style>
    [x-cloak] {
        display: none !important;
    }

    /* Animasi Duplikasi Logo Berjalan (Seamless Running Logo) */
    @keyframes logoMarqueeRun {
        0% {
            transform: translateX(0%);
        }

        100% {
            transform: translateX(-50%);
        }
    }

    .logo-marquee-track {
        display: flex;
        width: max-content;
        animation: logoMarqueeRun 26s linear infinite;
    }

    .brand-banner-wrapper:hover .logo-marquee-track {
        animation-play-state: paused;
    }
</style>

<!-- HEADER UTAMA (WRAPPER ALPINE JS STATE) -->
<div x-data="{ 
    mobileOpen: false, 
    openProfilMobile: <?= $isProfil ? 'true' : 'false' ?>, 
    openProdiMobile: <?= $isProdi ? 'true' : 'false' ?>,
    openInfoMobile: <?= $isInfo ? 'true' : 'false' ?>
}" x-on:resize.window="if (window.innerWidth >= 1024) mobileOpen = false">

    <!-- 1. TOP BAR KONTAK & MEDSOS (EMERALD-950 & AMBER) -->
    <div class="bg-emerald-950 text-emerald-100/85 text-[11px] py-2 px-4 hidden lg:block border-b border-emerald-800/70">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-6">
                <span class="flex items-center gap-1.5 font-semibold text-amber-400">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    Kode PT: <?= esc($kodePt) ?>
                </span>
                <span class="flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    <?= esc($telepon) ?>
                </span>
                <span class="flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <?= esc($emailKampus) ?>
                </span>
            </div>
            <div class="flex items-center space-x-3 text-emerald-100/80">
                <span class="text-[10px] text-emerald-300/70 mr-1">Ikuti Kami:</span>
                <a href="<?= esc($fbUrl) ?>" target="_blank" rel="noopener noreferrer" class="p-1 rounded-full hover:bg-emerald-900 hover:text-amber-400 transition" aria-label="Facebook">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                    </svg>
                </a>
                <a href="<?= esc($igUrl) ?>" target="_blank" rel="noopener noreferrer" class="p-1 rounded-full hover:bg-emerald-900 hover:text-amber-400 transition" aria-label="Instagram">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                    </svg>
                </a>
                <a href="<?= esc($ytUrl) ?>" target="_blank" rel="noopener noreferrer" class="p-1 rounded-full hover:bg-emerald-900 hover:text-amber-400 transition" aria-label="YouTube">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                        <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <!-- 2. BANNER BRAND UTAMA (GRADIENT EMERALD & AMBER + DUPLIKASI LOGO BERJALAN) -->
    <div class="brand-banner-wrapper relative overflow-hidden bg-gradient-to-r from-emerald-950 via-emerald-900 to-teal-950 text-white py-3 sm:py-4 px-4 sm:px-6 lg:px-8 border-b border-emerald-800/60">

        <!-- DUPLIKASI LOGO BERJALAN DI LATAR BELAKANG BANNER -->
        <div aria-hidden="true" class="pointer-events-none select-none absolute inset-0 flex items-center overflow-hidden opacity-[0.14]">
            <div class="logo-marquee-track items-center">
                <?php for ($trackGroup = 0; $trackGroup < 2; $trackGroup++) : ?>
                    <div class="flex items-center gap-10 sm:gap-14 pr-10 sm:pr-14 shrink-0">
                        <?php for ($dup = 0; $dup < 8; $dup++) : ?>
                            <div class="flex items-center gap-3 shrink-0">
                                <img src="<?= esc($logoKampus) ?>"
                                    alt=""
                                    onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=STAI&background=f59e0b&color=022c22&bold=true';"
                                    class="w-10 h-10 sm:w-12 sm:h-12 object-contain grayscale contrast-125">
                                <span class="text-xs sm:text-sm font-black uppercase tracking-widest text-amber-300/80 whitespace-nowrap">
                                    <?= esc($namaKampus) ?>
                                </span>
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400/70"></span>
                            </div>
                        <?php endfor; ?>
                    </div>
                <?php endfor; ?>
            </div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto flex items-center justify-between gap-4">
            <a href="<?= base_url('/') ?>" class="flex items-center space-x-3.5 sm:space-x-4">
                <img src="<?= esc($logoKampus) ?>"
                    alt="Logo <?= esc($namaKampus) ?>"
                    onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=STAI&background=f59e0b&color=022c22&bold=true';"
                    class="w-12 h-12 sm:w-16 sm:h-16 object-contain drop-shadow-md shrink-0 bg-white/10 rounded-xl p-1.5 border border-white/10">
                <div>
                    <span class="inline-block px-2 py-0.5 rounded bg-amber-500/20 border border-amber-400/30 text-amber-300 text-[10px] font-bold uppercase tracking-wider mb-1">
                        Sekolah Tinggi Agama Islam Darud Da'wah Wal-Irsyad
                    </span>
                    <h1 class="text-lg sm:text-2xl font-black tracking-tight text-white leading-tight">
                        <?= esc(strtoupper($namaKampus)) ?>
                    </h1>
                    <p class="text-[11px] sm:text-xs text-emerald-100/85 line-clamp-1 mt-0.5">
                        <?= esc($motto) ?>
                    </p>
                </div>
            </a>

            <!-- CTA PMB Desktop di Banner -->
            <div class="hidden md:flex items-center space-x-3">
                <a href="<?= base_url('pmb') ?>" class="inline-flex items-center gap-2 px-4 py-2.5 bg-amber-500 hover:bg-amber-400 text-emerald-950 text-xs font-extrabold rounded-xl shadow-lg shadow-amber-500/20 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <span>INFO &amp; DAFTAR PMB</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 3. NAVIGATION BAR UTAMA -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-14 sm:h-16">

                <!-- Menu Navigasi Desktop -->
                <nav class="hidden lg:flex items-center space-x-1 xl:space-x-1.5 text-sm font-bold text-slate-700">
                    <!-- Beranda -->
                    <a href="<?= base_url('/') ?>"
                        class="inline-flex items-center gap-1.5 px-3 py-2.5 rounded-lg transition <?= $seg1 === '' ? 'text-emerald-700 bg-emerald-50' : 'hover:text-emerald-700 hover:bg-emerald-50' ?>">
                        <svg class="w-4 h-4 <?= $seg1 === '' ? 'text-emerald-700' : 'text-slate-400' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Beranda</span>
                    </a>

                    <!-- Dropdown Profil Kampus -->
                    <div class="relative group">
                        <button type="button"
                            class="flex items-center gap-1.5 px-3 py-2.5 rounded-lg transition focus:outline-none <?= $isProfil ? 'text-emerald-700 bg-emerald-50' : 'group-hover:text-emerald-700 group-hover:bg-emerald-50' ?>">
                            <svg class="w-4 h-4 <?= $isProfil ? 'text-emerald-700' : 'text-slate-400 group-hover:text-emerald-700' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            <span>Profil</span>
                            <svg class="w-3.5 h-3.5 text-slate-400 group-hover:rotate-180 group-hover:text-emerald-700 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 absolute left-0 top-full w-64 pt-1 z-50 transition-all duration-200 ease-in-out">
                            <div class="bg-white rounded-xl shadow-xl border border-slate-100 py-2 text-xs font-medium space-y-0.5">
                                <a href="<?= base_url('profil') ?>" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition">
                                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <span>Identitas &amp; Sambutan Ketua</span>
                                </a>
                                <a href="<?= base_url('profil/visi-misi') ?>" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition">
                                    <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Visi, Misi &amp; Tujuan</span>
                                </a>
                                <a href="<?= base_url('struktur-pejabat') ?>" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition">
                                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                    </svg>
                                    <span>Struktur Pejabat Kampus</span>
                                </a>
                                <a href="<?= base_url('dosen') ?>" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition">
                                    <svg class="w-4 h-4 text-teal-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>Direktori Dosen &amp; Tendik</span>
                                </a>
                                <a href="<?= base_url('lembaga') ?>" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition">
                                    <svg class="w-4 h-4 text-cyan-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                    <span>Lembaga &amp; Unit (LPM/LPPM)</span>
                                </a>
                                <a href="<?= base_url('fasilitas') ?>" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition">
                                    <svg class="w-4 h-4 text-lime-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z" />
                                    </svg>
                                    <span>Sarana &amp; Prasarana</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Dropdown Program Studi (Prodi Dinamis) -->
                    <div class="relative group">
                        <button type="button"
                            class="flex items-center gap-1.5 px-3 py-2.5 rounded-lg transition focus:outline-none <?= $isProdi ? 'text-emerald-700 bg-emerald-50' : 'group-hover:text-emerald-700 group-hover:bg-emerald-50' ?>">
                            <svg class="w-4 h-4 <?= $isProdi ? 'text-emerald-700' : 'text-slate-400 group-hover:text-emerald-700' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                            </svg>
                            <span>Program Studi</span>
                            <svg class="w-3.5 h-3.5 text-slate-400 group-hover:rotate-180 group-hover:text-emerald-700 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 absolute left-0 top-full w-72 pt-1 z-50 transition-all duration-200 ease-in-out">
                            <div class="bg-white rounded-xl shadow-xl border border-slate-100 py-2 text-xs font-medium space-y-0.5">
                                <a href="<?= base_url('prodi') ?>" class="flex items-center gap-2.5 px-4 py-2.5 font-bold text-emerald-700 hover:bg-emerald-50 transition">
                                    <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                    </svg>
                                    <span>Semua Program Studi</span>
                                </a>
                                <?php if (!empty($list_prodi)) : ?>
                                    <hr class="my-1 border-slate-100">
                                    <?php foreach ($list_prodi as $prd) : ?>
                                        <a href="<?= base_url('prodi/' . esc(!empty($prd['slug']) ? $prd['slug'] : $prd['id_prodi'])) ?>" class="flex items-center gap-2.5 px-4 py-2 text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span>
                                            <span><?= esc($prd['nama_prodi']) ?></span>
                                        </a>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Dropdown Informasi & Kemahasiswaan -->
                    <div class="relative group">
                        <button type="button"
                            class="flex items-center gap-1.5 px-3 py-2.5 rounded-lg transition focus:outline-none <?= $isInfo ? 'text-emerald-700 bg-emerald-50' : 'group-hover:text-emerald-700 group-hover:bg-emerald-50' ?>">
                            <svg class="w-4 h-4 <?= $isInfo ? 'text-emerald-700' : 'text-slate-400 group-hover:text-emerald-700' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                            </svg>
                            <span>Informasi</span>
                            <svg class="w-3.5 h-3.5 text-slate-400 group-hover:rotate-180 group-hover:text-emerald-700 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 absolute left-0 top-full w-64 pt-1 z-50 transition-all duration-200 ease-in-out">
                            <div class="bg-white rounded-xl shadow-xl border border-slate-100 py-2 text-xs font-medium space-y-0.5">
                                <a href="<?= base_url('berita') ?>" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition">
                                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2" />
                                    </svg>
                                    <span>Berita &amp; Artikel</span>
                                </a>
                                <a href="<?= base_url('pengumuman') ?>" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition">
                                    <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                                    </svg>
                                    <span>Pengumuman Akademik</span>
                                </a>
                                <a href="<?= base_url('ukm') ?>" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition">
                                    <svg class="w-4 h-4 text-teal-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>ORMAWA &amp; UKM Mahasiswa</span>
                                </a>
                                <a href="<?= base_url('prestasi') ?>" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition">
                                    <svg class="w-4 h-4 text-yellow-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                    </svg>
                                    <span>Prestasi Mahasiswa &amp; Kampus</span>
                                </a>
                                <a href="<?= base_url('galeri') ?>" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition">
                                    <svg class="w-4 h-4 text-cyan-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span>Galeri Foto &amp; Video</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Mitra Kerja Sama -->
                    <a href="<?= base_url('mitra') ?>"
                        class="inline-flex items-center gap-1.5 px-3 py-2.5 rounded-lg transition <?= $seg1 === 'mitra' ? 'text-emerald-700 bg-emerald-50' : 'hover:text-emerald-700 hover:bg-emerald-50' ?>">
                        <svg class="w-4 h-4 <?= $seg1 === 'mitra' ? 'text-emerald-700' : 'text-slate-400' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span>Mitra</span>
                    </a>

                    <!-- Arsip -->
                    <a href="<?= base_url('dokumen') ?>"
                        class="inline-flex items-center gap-1.5 px-3 py-2.5 rounded-lg transition <?= in_array($seg1, ['dokumen', 'dokumen-arsip'], true) ? 'text-emerald-700 bg-emerald-50' : 'hover:text-emerald-700 hover:bg-emerald-50' ?>">
                        <svg class="w-4 h-4 <?= in_array($seg1, ['dokumen', 'dokumen-arsip'], true) ? 'text-emerald-700' : 'text-slate-400' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                        </svg>
                        <span>Arsip</span>
                    </a>
                </nav>

                <!-- Kanan: Form Search, PMB Mobile & Login Admin -->
                <div class="flex items-center space-x-2 sm:space-x-2.5 w-full lg:w-auto justify-between lg:justify-end">
                    <span class="text-xs font-bold text-slate-800 lg:hidden">MENU UTAMA</span>
                    <div class="flex items-center space-x-2">
                        <form action="<?= base_url('berita') ?>" method="get" class="hidden sm:flex items-center relative">
                            <input type="text" name="q" value="<?= esc($_GET['q'] ?? '') ?>" placeholder="Cari berita / info..." class="w-36 md:w-44 pl-8 pr-3 py-1.5 bg-slate-100 border border-slate-200 rounded-lg text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white transition">
                            <svg class="w-4 h-4 text-slate-400 absolute left-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </form>

                        <a href="<?= base_url('pmb') ?>" class="md:hidden inline-flex items-center gap-1 px-3 py-1.5 bg-amber-500 hover:bg-amber-400 text-emerald-950 text-xs font-extrabold rounded-lg transition shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            <span>PMB</span>
                        </a>

                        <a href="<?= base_url('login') ?>" class="inline-flex items-center gap-1.5 px-3 sm:px-3.5 py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-lg transition shadow-sm">
                            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                            </svg>
                            <span>Admin</span>
                        </a>

                        <button type="button" @click="mobileOpen = !mobileOpen" :aria-expanded="mobileOpen" class="p-2 rounded-lg text-slate-600 hover:bg-slate-100 focus:outline-none lg:hidden border border-slate-200" aria-label="Toggle Navigation">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                <path x-show="mobileOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

            </div>
        </div>

        <!-- 4. DRAWER MENU MOBILE -->
        <div x-show="mobileOpen" x-cloak x-collapse class="lg:hidden bg-white border-t border-slate-200 px-4 pt-3 pb-6 space-y-1.5 text-sm font-semibold shadow-inner">

            <!-- Input Cari versi Mobile -->
            <form action="<?= base_url('berita') ?>" method="get" class="pb-2">
                <div class="relative">
                    <input type="text" name="q" value="<?= esc($_GET['q'] ?? '') ?>" placeholder="Cari berita atau pengumuman..." class="w-full pl-9 pr-3 py-2 bg-slate-100 border border-slate-200 rounded-xl text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </form>

            <!-- Beranda -->
            <a href="<?= base_url('/') ?>" class="block px-3 py-2.5 rounded-lg <?= $seg1 === '' ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-slate-700 hover:bg-emerald-50' ?>">
                Beranda
            </a>

            <!-- Accordion Profil Kampus -->
            <div>
                <button type="button" @click="openProfilMobile = !openProfilMobile" class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-slate-700 hover:bg-emerald-50">
                    <span>Profil Kampus</span>
                    <svg :class="openProfilMobile ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openProfilMobile" x-collapse class="pl-5 pr-2 py-1 space-y-1 text-xs font-medium text-slate-600">
                    <a href="<?= base_url('profil') ?>" class="block py-2 hover:text-emerald-700">Identitas &amp; Sambutan Ketua</a>
                    <a href="<?= base_url('profil/visi-misi') ?>" class="block py-2 hover:text-emerald-700">Visi, Misi &amp; Tujuan</a>
                    <a href="<?= base_url('struktur-pejabat') ?>" class="block py-2 hover:text-emerald-700">Struktur Pejabat Kampus</a>
                    <a href="<?= base_url('dosen') ?>" class="block py-2 hover:text-emerald-700">Direktori Dosen &amp; Tendik</a>
                    <a href="<?= base_url('lembaga') ?>" class="block py-2 hover:text-emerald-700">Lembaga &amp; Unit (LPM/LPPM)</a>
                    <a href="<?= base_url('fasilitas') ?>" class="block py-2 hover:text-emerald-700">Sarana &amp; Prasarana</a>
                </div>
            </div>

            <!-- Accordion Program Studi -->
            <div>
                <button type="button" @click="openProdiMobile = !openProdiMobile" class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-slate-700 hover:bg-emerald-50">
                    <span>Program Studi</span>
                    <svg :class="openProdiMobile ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openProdiMobile" x-collapse class="pl-5 pr-2 py-1 space-y-1 text-xs font-medium text-slate-600">
                    <a href="<?= base_url('prodi') ?>" class="block py-2 font-bold text-emerald-700">Semua Program Studi</a>
                    <?php if (!empty($list_prodi)) : ?>
                        <?php foreach ($list_prodi as $prd) : ?>
                            <a href="<?= base_url('prodi/' . esc(!empty($prd['slug']) ? $prd['slug'] : $prd['id_prodi'])) ?>" class="block py-2 hover:text-emerald-700">
                                &bull; <?= esc($prd['nama_prodi']) ?>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Accordion Informasi & Kemahasiswaan -->
            <div>
                <button type="button" @click="openInfoMobile = !openInfoMobile" class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-slate-700 hover:bg-emerald-50">
                    <span>Informasi &amp; Kemahasiswaan</span>
                    <svg :class="openInfoMobile ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openInfoMobile" x-collapse class="pl-5 pr-2 py-1 space-y-1 text-xs font-medium text-slate-600">
                    <a href="<?= base_url('berita') ?>" class="block py-2 hover:text-emerald-700">Berita &amp; Artikel</a>
                    <a href="<?= base_url('pengumuman') ?>" class="block py-2 hover:text-emerald-700">Pengumuman Akademik</a>
                    <a href="<?= base_url('ukm') ?>" class="block py-2 hover:text-emerald-700">ORMAWA &amp; UKM Mahasiswa</a>
                    <a href="<?= base_url('prestasi') ?>" class="block py-2 hover:text-emerald-700">Prestasi Mahasiswa &amp; Kampus</a>
                    <a href="<?= base_url('galeri') ?>" class="block py-2 hover:text-emerald-700">Galeri Foto &amp; Video</a>
                </div>
            </div>

            <!-- Mitra Kerja Sama -->
            <a href="<?= base_url('mitra') ?>" class="block px-3 py-2.5 rounded-lg <?= $seg1 === 'mitra' ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-slate-700 hover:bg-emerald-50' ?>">
                Mitra Kerja Sama
            </a>

            <!-- Arsip -->
            <a href="<?= base_url('dokumen') ?>" class="block px-3 py-2.5 rounded-lg <?= in_array($seg1, ['dokumen', 'dokumen-arsip'], true) ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-slate-700 hover:bg-emerald-50' ?>">
                Pusat Unduhan &amp; Arsip
            </a>

            <!-- Tombol PMB Mobile Full -->
            <div class="pt-3">
                <a href="<?= base_url('pmb') ?>" class="w-full flex items-center justify-center gap-2 py-3 bg-amber-500 hover:bg-amber-400 text-emerald-950 text-xs font-extrabold rounded-xl shadow">
                    <span>DAFTAR PMB ONLINE</span>
                </a>
            </div>
        </div>
    </header>
</div>