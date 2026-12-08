<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ==========================================
// 1. ROUTE PUBLIK (Visitor & Halaman Depan)
// ==========================================
$routes->get('/', 'Home::index');

// Profil Kampus Publik
$routes->group('profil', function ($routes) {
    $routes->get('/', 'Home::profil');
    $routes->get('tentang-kami', 'Home::profil');
    $routes->get('visi-misi', 'Home::visiMisi');
    $routes->get('pejabat', 'Home::strukturPejabat');
    $routes->get('struktur-pejabat', 'Home::strukturPejabat');
    $routes->get('dosen', 'Home::dosen');
    $routes->get('lembaga', 'Home::lembaga');
    $routes->get('fasilitas', 'Home::fasilitas');
});
$routes->get('pejabat', 'Home::strukturPejabat');
$routes->get('struktur-pejabat', 'Home::strukturPejabat');
$routes->get('dosen', 'Home::dosen');
$routes->get('lembaga', 'Home::lembaga');
$routes->get('fasilitas', 'Home::fasilitas');

// Program Studi
$routes->get('prodi', 'Home::prodi');
$routes->get('prodi/detail/(:segment)', 'Home::detailProdi/$1');
$routes->get('prodi/(:segment)', 'Home::detailProdi/$1');

// Kemahasiswaan & Kerja Sama (ORMAWA/UKM, Prestasi Mahasiswa, Mitra Kerja Sama)
$routes->get('ukm', 'Home::ukm');
$routes->get('ormawa', 'Home::ukm');
$routes->get('prestasi', 'Home::prestasi');
$routes->get('mitra', 'Home::mitraKerjasama');
$routes->get('mitra-kerjasama', 'Home::mitraKerjasama');

// PMB Online (Penerimaan Mahasiswa Baru)
$routes->get('pmb', 'Home::pmb');
$routes->post('pmb/daftar', 'Home::daftarPmb');

// Berita, Opini & Pengumuman Publik
$routes->get('berita', 'Home::berita');
$routes->get('berita/detail/(:segment)', 'Home::detailBerita/$1');
$routes->get('berita/(:segment)', 'Home::detailBerita/$1');

$routes->get('opini', 'Home::opini');
$routes->get('opini/detail/(:segment)', 'Home::detailOpini/$1');
$routes->get('opini/(:segment)', 'Home::detailOpini/$1');

$routes->get('pengumuman', 'Home::pengumuman');
$routes->get('pengumuman/detail/(:segment)', 'Home::detailPengumuman/$1');
$routes->get('pengumuman/(:segment)', 'Home::detailPengumuman/$1');

// Galeri & Pusat Unduhan Dokumen
$routes->get('galeri', 'Home::galeri');
$routes->get('dokumen', 'Home::dokumenArsip');
$routes->get('dokumen/download/(:num)', 'Home::downloadDokumen/$1');
$routes->get('dokumen-arsip', 'Home::dokumenArsip');
$routes->get('dokumen-arsip/download/(:num)', 'Home::downloadDokumen/$1');

// Route Otentikasi & Dashboard Admin Utama
$routes->get('login', 'Auth::index');
$routes->post('login/process', 'Auth::process');
$routes->get('logout', 'Auth::logout');
$routes->get('dashboard', 'Dashboard::index');


// ==========================================
// 2. ROUTE ADMIN (Panel Kontrol Admin)
// ==========================================
$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function ($routes) {

    // Dashboard Admin
    $routes->get('/', '\App\Controllers\Dashboard::index');
    $routes->get('dashboard', '\App\Controllers\Dashboard::index');

    // --- PROFIL KAMPUS (Identitas, Visi Misi, Dosen & Tendik, Lembaga/Unit, Fasilitas) ---
    $routes->group('profil', function ($routes) {
        $routes->get('identitas', 'Profil::identitas');
        $routes->post('identitas/update', 'Profil::updateIdentitas');

        $routes->get('visi-misi', 'Profil::visiMisi');
        $routes->post('visi-misi/update', 'Profil::updateVisiMisi');

        // Alias Struktur Pejabat di bawah /admin/profil/pejabat
        $routes->get('pejabat', 'StrukturPejabat::index');
        $routes->get('pejabat/tambah', 'StrukturPejabat::tambah');
        $routes->post('pejabat/simpan', 'StrukturPejabat::simpan');
        $routes->get('pejabat/edit/(:num)', 'StrukturPejabat::edit/$1');
        $routes->post('pejabat/update/(:num)', 'StrukturPejabat::update/$1');
        $routes->add('pejabat/hapus/(:num)', 'StrukturPejabat::hapus/$1');

        $routes->get('dosen', 'Dosen::index');
        $routes->get('dosen/tambah', 'Dosen::tambah');
        $routes->post('dosen/simpan', 'Dosen::simpan');
        $routes->get('dosen/edit/(:num)', 'Dosen::edit/$1');
        $routes->post('dosen/update/(:num)', 'Dosen::update/$1');
        $routes->add('dosen/hapus/(:num)', 'Dosen::hapus/$1');

        $routes->get('lembaga', 'Lembaga::index');
        $routes->get('lembaga/tambah', 'Lembaga::tambah');
        $routes->post('lembaga/simpan', 'Lembaga::simpan');
        $routes->get('lembaga/edit/(:num)', 'Lembaga::edit/$1');
        $routes->post('lembaga/update/(:num)', 'Lembaga::update/$1');
        $routes->add('lembaga/hapus/(:num)', 'Lembaga::hapus/$1');

        $routes->get('fasilitas', 'Fasilitas::index');
        $routes->get('fasilitas/tambah', 'Fasilitas::tambah');
        $routes->post('fasilitas/simpan', 'Fasilitas::simpan');
        $routes->get('fasilitas/edit/(:num)', 'Fasilitas::edit/$1');
        $routes->post('fasilitas/update/(:num)', 'Fasilitas::update/$1');
        $routes->add('fasilitas/hapus/(:num)', 'Fasilitas::hapus/$1');
    });

    // --- STRUKTUR PEJABAT KAMPUS (/admin/pejabat) ---
    $routes->group('pejabat', function ($routes) {
        $routes->get('/', 'StrukturPejabat::index');
        $routes->get('tambah', 'StrukturPejabat::tambah');
        $routes->post('simpan', 'StrukturPejabat::simpan');
        $routes->get('edit/(:num)', 'StrukturPejabat::edit/$1');
        $routes->post('update/(:num)', 'StrukturPejabat::update/$1');
        $routes->add('hapus/(:num)', 'StrukturPejabat::hapus/$1');
    });

    // --- PROGRAM STUDI ---
    $routes->group('prodi', function ($routes) {
        $routes->get('/', 'Prodi::index');
        $routes->get('tambah', 'Prodi::tambah');
        $routes->post('simpan', 'Prodi::simpan');
        $routes->get('edit/(:num)', 'Prodi::edit/$1');
        $routes->post('update/(:num)', 'Prodi::update/$1');
        $routes->add('hapus/(:num)', 'Prodi::hapus/$1');
    });

    // --- DATA PMB ---
    $routes->group('pmb', function ($routes) {
        $routes->get('/', 'Pmb::index');
        $routes->get('detail/(:num)', 'Pmb::detail/$1');
        $routes->post('verifikasi/(:num)', 'Pmb::verifikasi/$1');
        $routes->get('export', 'Pmb::export');
        $routes->add('hapus/(:num)', 'Pmb::hapus/$1');
    });

    // --- ORMAWA & UKM ---
    $routes->group('ukm', function ($routes) {
        $routes->get('/', 'Ukm::index');
        $routes->get('tambah', 'Ukm::tambah');
        $routes->post('simpan', 'Ukm::simpan');
        $routes->get('edit/(:num)', 'Ukm::edit/$1');
        $routes->post('update/(:num)', 'Ukm::update/$1');
        $routes->add('hapus/(:num)', 'Ukm::hapus/$1');
    });

    // --- PRESTASI MAHASISWA, DOSEN & KAMPUS ---
    $routes->group('prestasi', function ($routes) {
        $routes->get('/', 'Prestasi::index');
        $routes->get('tambah', 'Prestasi::tambah');
        $routes->post('simpan', 'Prestasi::simpan');
        $routes->get('edit/(:num)', 'Prestasi::edit/$1');
        $routes->post('update/(:num)', 'Prestasi::update/$1');
        $routes->add('hapus/(:num)', 'Prestasi::hapus/$1');
    });

    // --- MITRA KERJA SAMA ---
    $routes->group('mitra', function ($routes) {
        $routes->get('/', 'MitraKerjasama::index');
        $routes->get('tambah', 'MitraKerjasama::tambah');
        $routes->post('simpan', 'MitraKerjasama::simpan');
        $routes->get('edit/(:num)', 'MitraKerjasama::edit/$1');
        $routes->post('update/(:num)', 'MitraKerjasama::update/$1');
        $routes->add('hapus/(:num)', 'MitraKerjasama::hapus/$1');
    });

    // --- BERITA & ARTIKEL ---
    $routes->group('berita', function ($routes) {
        $routes->get('/', 'Berita::index');
        $routes->get('tambah', 'Berita::tambah');
        $routes->post('simpan', 'Berita::simpan');
        $routes->get('edit/(:num)', 'Berita::edit/$1');
        $routes->post('update/(:num)', 'Berita::update/$1');
        $routes->add('hapus/(:num)', 'Berita::hapus/$1');
    });

    // --- OPINI & ARTIKEL ILMIAH ---
    $routes->group('opini', function ($routes) {
        $routes->get('/', 'Opini::index');
        $routes->get('tambah', 'Opini::tambah');
        $routes->post('simpan', 'Opini::simpan');
        $routes->get('edit/(:num)', 'Opini::edit/$1');
        $routes->post('update/(:num)', 'Opini::update/$1');
        $routes->add('hapus/(:num)', 'Opini::hapus/$1');
    });

    // --- PENGUMUMAN ---
    $routes->group('pengumuman', function ($routes) {
        $routes->get('/', 'Pengumuman::index');
        $routes->get('tambah', 'Pengumuman::tambah');
        $routes->post('simpan', 'Pengumuman::simpan');
        $routes->get('edit/(:num)', 'Pengumuman::edit/$1');
        $routes->post('update/(:num)', 'Pengumuman::update/$1');
        $routes->add('hapus/(:num)', 'Pengumuman::hapus/$1');
    });

    // --- GALERI FOTO & VIDEO ---
    $routes->group('galeri', function ($routes) {
        $routes->get('/', 'Galeri::index');
        $routes->get('tambah', 'Galeri::tambah');
        $routes->post('simpan', 'Galeri::simpan');
        $routes->get('edit/(:num)', 'Galeri::edit/$1');
        $routes->post('update/(:num)', 'Galeri::update/$1');
        $routes->add('hapus/(:num)', 'Galeri::hapus/$1');
    });

    // --- SLIDER HERO UTAMA ---
    $routes->group('slider', function ($routes) {
        $routes->get('/', 'Slider::index');
        $routes->get('tambah', 'Slider::tambah');
        $routes->post('simpan', 'Slider::simpan');
        $routes->get('edit/(:num)', 'Slider::edit/$1');
        $routes->post('update/(:num)', 'Slider::update/$1');
        $routes->add('hapus/(:num)', 'Slider::hapus/$1');
    });

    // --- BANNER INFORMASI ---
    $routes->group('banner', function ($routes) {
        $routes->get('/', 'Banner::index');
        $routes->get('tambah', 'Banner::tambah');
        $routes->post('simpan', 'Banner::simpan');
        $routes->get('edit/(:num)', 'Banner::edit/$1');
        $routes->post('update/(:num)', 'Banner::update/$1');
        $routes->add('hapus/(:num)', 'Banner::hapus/$1');
    });

    // --- PUSAT UNDUHAN & DOKUMEN ARSIP (Alias Pendek: admin/dokumen) ---
    $routes->group('dokumen', function ($routes) {
        $routes->get('/', 'DokumenArsip::index');
        $routes->get('tambah', 'DokumenArsip::tambah');
        $routes->post('simpan', 'DokumenArsip::simpan');
        $routes->get('edit/(:num)', 'DokumenArsip::edit/$1');
        $routes->post('update/(:num)', 'DokumenArsip::update/$1');
        $routes->add('hapus/(:num)', 'DokumenArsip::hapus/$1');
        $routes->get('download/(:num)', 'DokumenArsip::download/$1');
    });

    // --- PUSAT UNDUHAN & DOKUMEN ARSIP (Tanda Strip: admin/dokumen-arsip) ---
    $routes->group('dokumen-arsip', function ($routes) {
        $routes->get('/', 'DokumenArsip::index');
        $routes->get('tambah', 'DokumenArsip::tambah');
        $routes->post('simpan', 'DokumenArsip::simpan');
        $routes->get('edit/(:num)', 'DokumenArsip::edit/$1');
        $routes->post('update/(:num)', 'DokumenArsip::update/$1');
        $routes->add('hapus/(:num)', 'DokumenArsip::hapus/$1');
        $routes->get('download/(:num)', 'DokumenArsip::download/$1');
    });

    // --- PUSAT UNDUHAN & DOKUMEN ARSIP (Alias Underscore: admin/dokumen_arsip) ---
    $routes->group('dokumen_arsip', function ($routes) {
        $routes->get('/', 'DokumenArsip::index');
        $routes->get('tambah', 'DokumenArsip::tambah');
        $routes->post('simpan', 'DokumenArsip::simpan');
        $routes->get('edit/(:num)', 'DokumenArsip::edit/$1');
        $routes->post('update/(:num)', 'DokumenArsip::update/$1');
        $routes->add('hapus/(:num)', 'DokumenArsip::hapus/$1');
        $routes->get('download/(:num)', 'DokumenArsip::download/$1');
    });

    // --- MANAJEMEN PENGGUNA (admin/users & alias admin/pengguna) ---
    $routes->group('users', function ($routes) {
        $routes->get('/', 'Users::index');
        $routes->get('tambah', 'Users::tambah');
        $routes->post('simpan', 'Users::simpan');
        $routes->get('edit/(:num)', 'Users::edit/$1');
        $routes->post('update/(:num)', 'Users::update/$1');
        $routes->add('hapus/(:num)', 'Users::hapus/$1');
    });

    $routes->group('pengguna', function ($routes) {
        $routes->get('/', 'Users::index');
        $routes->get('tambah', 'Users::tambah');
        $routes->post('simpan', 'Users::simpan');
        $routes->get('edit/(:num)', 'Users::edit/$1');
        $routes->post('update/(:num)', 'Users::update/$1');
        $routes->add('hapus/(:num)', 'Users::hapus/$1');
    });
});


// ==========================================
// 3. ROUTE HUMAS / REDAKSI (Kontribusi Berita)
// ==========================================
$routes->get('dasboard-humas', '\App\Controllers\Humas\Dashboard::index');
$routes->get('dashboard-humas', '\App\Controllers\Humas\Dashboard::index');

$routes->group('humas', ['namespace' => 'App\Controllers\Humas'], function ($routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->get('dashboard', 'Dashboard::index');

    // Manajemen Berita khusus Humas
    $routes->get('berita', 'Berita::index');
    $routes->get('berita/tambah', 'Berita::tambah');
    $routes->post('berita/simpan', 'Berita::simpan');
    $routes->get('berita/edit/(:num)', 'Berita::edit/$1');
    $routes->post('berita/update/(:num)', 'Berita::update/$1');
    $routes->add('berita/hapus/(:num)', 'Berita::hapus/$1');
});
