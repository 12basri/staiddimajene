<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ==========================================
// 1. ROUTE PUBLIK (Visitor & Halaman Depan)
// ==========================================
$routes->get('/', 'Home::index');

// Profil Sekolah Publik
$routes->group('profil', function ($routes) {
    $routes->get('/', 'Home::profil');
    $routes->get('tentang-kami', 'Home::profil');
    $routes->get('visi-misi', 'Home::visiMisi');
    $routes->get('gtk', 'Home::gtk');
    $routes->get('fasilitas', 'Home::fasilitas');
});
$routes->get('gtk', 'Home::gtk');
$routes->get('fasilitas', 'Home::fasilitas');

// Kompetensi Keahlian (Jurusan)
$routes->get('jurusan', 'Home::jurusan');
$routes->get('jurusan/detail/(:segment)', 'Home::detailJurusan/$1');
$routes->get('jurusan/(:segment)', 'Home::detailJurusan/$1');

// Kesiswaan & DUDI (Ekstrakurikuler, Prestasi, Mitra Industri)
$routes->get('ekstrakurikuler', 'Home::ekstrakurikuler');
$routes->get('prestasi', 'Home::prestasi');
$routes->get('mitra', 'Home::mitraIndustri');
$routes->get('mitra-industri', 'Home::mitraIndustri');

// PPDB Online (Penerimaan Peserta Didik Baru)
$routes->get('ppdb', 'Home::ppdb');
$routes->post('ppdb/daftar', 'Home::daftarPpdb');

// Berita & Pengumuman Publik
$routes->get('berita', 'Home::berita');
$routes->get('berita/detail/(:segment)', 'Home::detailBerita/$1');
$routes->get('berita/(:segment)', 'Home::detailBerita/$1');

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
    $routes->get('dashboard', '\App\Controllers\Dashboard::index');

    // --- PROFIL SEKOLAH (Identitas, Visi Misi, GTK, Fasilitas) ---
    $routes->group('profil', function ($routes) {
        $routes->get('identitas', 'Profil::identitas');
        $routes->post('identitas/update', 'Profil::updateIdentitas');

        $routes->get('visi-misi', 'Profil::visiMisi');
        $routes->post('visi-misi/update', 'Profil::updateVisiMisi');

        $routes->get('gtk', 'Gtk::index');
        $routes->get('gtk/tambah', 'Gtk::tambah');
        $routes->post('gtk/simpan', 'Gtk::simpan');
        $routes->get('gtk/edit/(:num)', 'Gtk::edit/$1');
        $routes->post('gtk/update/(:num)', 'Gtk::update/$1');
        $routes->add('gtk/hapus/(:num)', 'Gtk::hapus/$1');

        $routes->get('fasilitas', 'Fasilitas::index');
        $routes->get('fasilitas/tambah', 'Fasilitas::tambah');
        $routes->post('fasilitas/simpan', 'Fasilitas::simpan');
        $routes->get('fasilitas/edit/(:num)', 'Fasilitas::edit/$1');
        $routes->post('fasilitas/update/(:num)', 'Fasilitas::update/$1');
        $routes->add('fasilitas/hapus/(:num)', 'Fasilitas::hapus/$1');
    });

    // --- KOMPETENSI KEAHLIAN (JURUSAN) ---
    $routes->group('jurusan', function ($routes) {
        $routes->get('/', 'Jurusan::index');
        $routes->get('tambah', 'Jurusan::tambah');
        $routes->post('simpan', 'Jurusan::simpan');
        $routes->get('edit/(:num)', 'Jurusan::edit/$1');
        $routes->post('update/(:num)', 'Jurusan::update/$1');
        $routes->add('hapus/(:num)', 'Jurusan::hapus/$1');
    });

    // --- DATA PPDB ---
    $routes->group('ppdb', function ($routes) {
        $routes->get('/', 'Ppdb::index');
        $routes->get('detail/(:num)', 'Ppdb::detail/$1');
        $routes->post('verifikasi/(:num)', 'Ppdb::verifikasi/$1');
        $routes->get('export', 'Ppdb::export');
        $routes->add('hapus/(:num)', 'Ppdb::hapus/$1');
    });

    // --- EKSTRAKURIKULER ---
    $routes->group('ekskul', function ($routes) {
        $routes->get('/', 'Ekstrakurikuler::index');
        $routes->get('tambah', 'Ekstrakurikuler::tambah');
        $routes->post('simpan', 'Ekstrakurikuler::simpan');
        $routes->get('edit/(:num)', 'Ekstrakurikuler::edit/$1');
        $routes->post('update/(:num)', 'Ekstrakurikuler::update/$1');
        $routes->add('hapus/(:num)', 'Ekstrakurikuler::hapus/$1');
    });

    // --- PRESTASI SISWA & SEKOLAH ---
    $routes->group('prestasi', function ($routes) {
        $routes->get('/', 'Prestasi::index');
        $routes->get('tambah', 'Prestasi::tambah');
        $routes->post('simpan', 'Prestasi::simpan');
        $routes->get('edit/(:num)', 'Prestasi::edit/$1');
        $routes->post('update/(:num)', 'Prestasi::update/$1');
        $routes->add('hapus/(:num)', 'Prestasi::hapus/$1');
    });

    // --- MITRA INDUSTRI & BKK ---
    $routes->group('mitra', function ($routes) {
        $routes->get('/', 'MitraIndustri::index');
        $routes->get('tambah', 'MitraIndustri::tambah');
        $routes->post('simpan', 'MitraIndustri::simpan');
        $routes->get('edit/(:num)', 'MitraIndustri::edit/$1');
        $routes->post('update/(:num)', 'MitraIndustri::update/$1');
        $routes->add('hapus/(:num)', 'MitraIndustri::hapus/$1');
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

    // --- PUSAT UNDUHAN & DOKUMEN ARSIP (Tanda Strip) ---
    $routes->group('dokumen-arsip', function ($routes) {
        $routes->get('/', 'DokumenArsip::index');
        $routes->get('tambah', 'DokumenArsip::tambah');
        $routes->post('simpan', 'DokumenArsip::simpan');
        $routes->get('edit/(:num)', 'DokumenArsip::edit/$1');
        $routes->post('update/(:num)', 'DokumenArsip::update/$1');
        $routes->add('hapus/(:num)', 'DokumenArsip::hapus/$1');
        $routes->get('download/(:num)', 'DokumenArsip::download/$1');
    });

    // --- PUSAT UNDUHAN & DOKUMEN ARSIP (Alias Underscore) ---
    $routes->group('dokumen_arsip', function ($routes) {
        $routes->get('/', 'DokumenArsip::index');
        $routes->get('tambah', 'DokumenArsip::tambah');
        $routes->post('simpan', 'DokumenArsip::simpan');
        $routes->get('edit/(:num)', 'DokumenArsip::edit/$1');
        $routes->post('update/(:num)', 'DokumenArsip::update/$1');
        $routes->add('hapus/(:num)', 'DokumenArsip::hapus/$1');
        $routes->get('download/(:num)', 'DokumenArsip::download/$1');
    });

    // --- MANAJEMEN PENGGUNA (USERS) ---
    $routes->group('users', function ($routes) {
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
    $routes->get('dashboard', 'Dashboard::index');

    // Manajemen Berita khusus Humas
    $routes->get('berita', 'Berita::index');
    $routes->post('berita/simpan', 'Berita::simpan');
    $routes->post('berita/update/(:num)', 'Berita::update/$1');
    $routes->add('berita/hapus/(:num)', 'Berita::hapus/$1');
});
