-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Waktu pembuatan: 01 Des 2026 pada 13.18
-- Versi server: 8.0.31
-- Versi PHP: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_smkyppp`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `aum`
--

DROP TABLE IF EXISTS `aum`;
CREATE TABLE IF NOT EXISTS `aum` (
  `id_aum` int NOT NULL AUTO_INCREMENT,
  `nama_aum` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `kabupaten_kota` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kecamatan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `maps` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `pimpinan` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telepon` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_aum`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `aum`
--

INSERT INTO `aum` (`id_aum`, `nama_aum`, `jenis`, `alamat`, `kabupaten_kota`, `kecamatan`, `maps`, `pimpinan`, `telepon`, `email`, `website`, `deskripsi`, `foto`, `created_at`) VALUES
(5, 'adad1', 'Masjid', 'sdff', 'Kab. Polewali Mandar', 'Wonomulyo', 'https://maps.app.goo.gl/3Ho3GWwgCN1ndpwT6', 'dss', '0888', 'cabangpol@gmail.com', NULL, 'sfasafss', '1786082591_df756ffd309a8e61ce7d.png', '2026-08-07 06:03:11'),
(6, 'ddoifkd', 'Ekonomi', 'sdsffs', 'Kab. Mamuju', 'Tommo', 'https://maps.app.goo.gl/3Ho3GWwgCN1ndpwT6', 'fssffs', '(0426) 1234561', 'aco2@gmail.com', 'https://smksypppwonomulyo.sch.id/', 'sfsfsf', '1786087618_8497adc0880783a4d594.jpeg', '2026-08-07 07:26:58');

-- --------------------------------------------------------

--
-- Struktur dari tabel `banner`
--

DROP TABLE IF EXISTS `banner`;
CREATE TABLE IF NOT EXISTS `banner` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `link` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `posisi` enum('utama','samping','bawah') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'utama',
  `status` enum('aktif','nonaktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'aktif',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `berita`
--

DROP TABLE IF EXISTS `berita`;
CREATE TABLE IF NOT EXISTS `berita` (
  `id_berita` int NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` enum('Berita Sekolah','Kegiatan Siswa','Prestasi','Artikel') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Berita Sekolah',
  `isi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `gambar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `penulis` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `views` int DEFAULT '0',
  `status` enum('Draft','Publish') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Draft',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_berita`),
  UNIQUE KEY `idx_slug_berita` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dokumen_arsip`
--

DROP TABLE IF EXISTS `dokumen_arsip`;
CREATE TABLE IF NOT EXISTS `dokumen_arsip` (
  `id_dokumen` int NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_dokumen` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kategori` enum('PPDB','Akademik','Kesiswaan','SK & Edaran','Lainnya') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Lainnya',
  `nama_file` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ukuran_file` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipe_file` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_upload` date DEFAULT NULL,
  `akses` enum('Publik','Internal') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Publik',
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_dokumen`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ekstrakurikuler`
--

DROP TABLE IF EXISTS `ekstrakurikuler`;
CREATE TABLE IF NOT EXISTS `ekstrakurikuler` (
  `id_ekskul` int NOT NULL AUTO_INCREMENT,
  `nama_ekskul` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `pembina` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jadwal_latihan` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_ekskul`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `ekstrakurikuler`
--

INSERT INTO `ekstrakurikuler` (`id_ekskul`, `nama_ekskul`, `pembina`, `jadwal_latihan`, `deskripsi`, `foto`, `status`, `created_at`) VALUES
(1, 'Osis', 'Hamka, S.Pd', '13.00', 'ffdfdfdfdfd', '1796128473_4d1259c4b3913ff769f6.jpeg', 'Aktif', '2026-12-01 12:34:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `fasilitas`
--

DROP TABLE IF EXISTS `fasilitas`;
CREATE TABLE IF NOT EXISTS `fasilitas` (
  `id_fasilitas` int NOT NULL AUTO_INCREMENT,
  `nama_fasilitas` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` enum('Ruang Kelas','Laboratorium','Olahraga','Ibadah','Lainnya') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Lainnya',
  `jumlah` int DEFAULT '1',
  `kondisi` enum('Baik','Rusak Ringan','Rusak Berat') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Baik',
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_fasilitas`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `galeri`
--

DROP TABLE IF EXISTS `galeri`;
CREATE TABLE IF NOT EXISTS `galeri` (
  `id_galeri` int NOT NULL AUTO_INCREMENT,
  `judul` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe` enum('Foto','Video') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Foto',
  `file_atau_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `tanggal` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_galeri`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `gtk`
--

DROP TABLE IF EXISTS `gtk`;
CREATE TABLE IF NOT EXISTS `gtk` (
  `id_gtk` int NOT NULL AUTO_INCREMENT,
  `nip_nuptk` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` enum('Pimpinan','Guru','Staf TU') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Guru',
  `jabatan_mapel` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `pendidikan_terakhir` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `urutan` int DEFAULT '1',
  `status` enum('Aktif','Nonaktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_gtk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jurusan`
--

DROP TABLE IF EXISTS `jurusan`;
CREATE TABLE IF NOT EXISTS `jurusan` (
  `id_jurusan` int NOT NULL AUTO_INCREMENT,
  `kode_jurusan` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_jurusan` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ketua_jurusan` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `prospek_kerja` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `gambar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_jurusan`),
  UNIQUE KEY `idx_slug_jurusan` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `jurusan`
--

INSERT INTO `jurusan` (`id_jurusan`, `kode_jurusan`, `nama_jurusan`, `slug`, `ketua_jurusan`, `deskripsi`, `prospek_kerja`, `gambar`, `icon`, `status`, `created_at`) VALUES
(1, 'TKJT', 'Teknik Komputer Jarigan Dan Telkomunikasi', 'teknik-komputer-jarigan-dan-telkomunikasi-8599', 'Ali Joni, ST', 'aaaa', 'aaaaaa', NULL, NULL, 'Aktif', '2026-12-01 10:05:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `majelis_anggota_bidang`
--

DROP TABLE IF EXISTS `majelis_anggota_bidang`;
CREATE TABLE IF NOT EXISTS `majelis_anggota_bidang` (
  `id_anggota` int NOT NULL AUTO_INCREMENT,
  `id_bidang` int NOT NULL,
  `nama` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `urutan` int DEFAULT '1',
  PRIMARY KEY (`id_anggota`),
  KEY `fk_anggota_bidang` (`id_bidang`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `majelis_bidang`
--

DROP TABLE IF EXISTS `majelis_bidang`;
CREATE TABLE IF NOT EXISTS `majelis_bidang` (
  `id_bidang` int NOT NULL AUTO_INCREMENT,
  `id_majelis` int NOT NULL,
  `nama_bidang` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ketua_bidang` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `urutan` int DEFAULT '1',
  PRIMARY KEY (`id_bidang`),
  KEY `fk_bidang_majelis` (`id_majelis`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `majelis_lembaga`
--

DROP TABLE IF EXISTS `majelis_lembaga`;
CREATE TABLE IF NOT EXISTS `majelis_lembaga` (
  `id_majelis` int NOT NULL AUTO_INCREMENT,
  `jenis` enum('Majelis','Lembaga') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Majelis',
  `nama_majelis` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi_singkat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `nomor_sk` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_sk_masehi` date DEFAULT NULL,
  `tanggal_sk_hijriah` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `periode` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ditetapkan_oleh` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `urutan` int DEFAULT '0',
  `status` enum('aktif','tidak aktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'aktif',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_majelis`),
  UNIQUE KEY `idx_slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `majelis_pakar`
--

DROP TABLE IF EXISTS `majelis_pakar`;
CREATE TABLE IF NOT EXISTS `majelis_pakar` (
  `id_pakar` int NOT NULL AUTO_INCREMENT,
  `id_majelis` int NOT NULL,
  `nama` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `urutan` int DEFAULT '1',
  PRIMARY KEY (`id_pakar`),
  KEY `fk_pakar_majelis` (`id_majelis`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `majelis_pimpinan`
--

DROP TABLE IF EXISTS `majelis_pimpinan`;
CREATE TABLE IF NOT EXISTS `majelis_pimpinan` (
  `id_pimpinan` int NOT NULL AUTO_INCREMENT,
  `id_majelis` int NOT NULL,
  `jabatan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `urutan` int DEFAULT '1',
  PRIMARY KEY (`id_pimpinan`),
  KEY `fk_pimpinan_majelis` (`id_majelis`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mitra_industri`
--

DROP TABLE IF EXISTS `mitra_industri`;
CREATE TABLE IF NOT EXISTS `mitra_industri` (
  `id_mitra` int NOT NULL AUTO_INCREMENT,
  `nama_perusahaan` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `bidang_usaha` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kota` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bentuk_kerjasama` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_mitra`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `opini`
--

DROP TABLE IF EXISTS `opini`;
CREATE TABLE IF NOT EXISTS `opini` (
  `id_opini` int NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `penulis` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profesi_penulis` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `status` enum('Draft','Publish') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Draft',
  `views` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_opini`),
  UNIQUE KEY `idx_slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `organisasi`
--

DROP TABLE IF EXISTS `organisasi`;
CREATE TABLE IF NOT EXISTS `organisasi` (
  `id_organisasi` int NOT NULL AUTO_INCREMENT,
  `nama_organisasi` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `logo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `urutan` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_organisasi`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `organisasi_otonom`
--

DROP TABLE IF EXISTS `organisasi_otonom`;
CREATE TABLE IF NOT EXISTS `organisasi_otonom` (
  `id_ortom` int NOT NULL AUTO_INCREMENT,
  `nama_ortom` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ketua` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sekretaris` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bendahara` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `logo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_ortom`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pdm`
--

DROP TABLE IF EXISTS `pdm`;
CREATE TABLE IF NOT EXISTS `pdm` (
  `id_pdm` int NOT NULL AUTO_INCREMENT,
  `nama_pdm` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `pimpinan` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `telepon` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pdm`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengumuman`
--

DROP TABLE IF EXISTS `pengumuman`;
CREATE TABLE IF NOT EXISTS `pengumuman` (
  `id_pengumuman` int NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `file_lampiran` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `penulis` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `status` enum('Draft','Publish') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Publish',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pengumuman`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengurus_pdm`
--

DROP TABLE IF EXISTS `pengurus_pdm`;
CREATE TABLE IF NOT EXISTS `pengurus_pdm` (
  `id_pengurus` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jabatan` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_pdm` int DEFAULT NULL,
  `pdm` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `periode` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pengurus`),
  KEY `fk_pengurus_pdm` (`id_pdm`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pengurus_pdm`
--

INSERT INTO `pengurus_pdm` (`id_pengurus`, `nama`, `jabatan`, `id_pdm`, `pdm`, `foto`, `periode`, `created_at`) VALUES
(2, 'Muh. agung, S.Pd., M.Pd1', 'Ketua Harian ', NULL, 'Polewali Mandar', '1785846021_3b917e66dcbfade153f7.jpg', '2022-2027', '2026-08-04 04:20:21');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ppdb_pendaftar`
--

DROP TABLE IF EXISTS `ppdb_pendaftar`;
CREATE TABLE IF NOT EXISTS `ppdb_pendaftar` (
  `id_pendaftar` int NOT NULL AUTO_INCREMENT,
  `no_pendaftaran` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nisn` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_lengkap` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('L','P') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `asal_sekolah` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_jurusan_pilihan1` int NOT NULL,
  `id_jurusan_pilihan2` int DEFAULT NULL,
  `no_hp_siswa` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_orang_tua` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_hp_ortu` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status_seleksi` enum('Menunggu Verifikasi','Diterima','Cadangan','Ditolak') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Menunggu Verifikasi',
  `tahun_ajaran` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pendaftar`),
  UNIQUE KEY `idx_no_pendaftaran` (`no_pendaftaran`),
  KEY `fk_ppdb_jurusan1` (`id_jurusan_pilihan1`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `prestasi`
--

DROP TABLE IF EXISTS `prestasi`;
CREATE TABLE IF NOT EXISTS `prestasi` (
  `id_prestasi` int NOT NULL AUTO_INCREMENT,
  `judul_prestasi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_peraih` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tingkat` enum('Kecamatan','Kabupaten','Provinsi','Nasional','Internasional') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Kabupaten',
  `peringkat` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun` year DEFAULT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_prestasi`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `prestasi`
--

INSERT INTO `prestasi` (`id_prestasi`, `judul_prestasi`, `nama_peraih`, `tingkat`, `peringkat`, `tahun`, `deskripsi`, `foto`, `created_at`) VALUES
(1, 'LKSN Siber Security ', 'Rendy', 'Provinsi', '1', 2026, 'LKS Tingkat Nasional ', '1796128351_59df79ad517a00a680b3.jpeg', '2026-12-01 12:32:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `profil_sekolah`
--

DROP TABLE IF EXISTS `profil_sekolah`;
CREATE TABLE IF NOT EXISTS `profil_sekolah` (
  `id_profil` int NOT NULL AUTO_INCREMENT,
  `npsn` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_sekolah` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'SMK YPPP Wonomulyo',
  `akreditasi` enum('A','B','C','Belum Akreditasi') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'A',
  `kepala_sekolah` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_kepsek` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sambutan_kepsek` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `sejarah` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `alamat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `kecamatan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Wonomulyo',
  `kabupaten_kota` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Kab. Polewali Mandar',
  `provinsi` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Sulawesi Barat',
  `telepon` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'https://smksypppwonomulyo.sch.id/',
  `maps` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `logo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_profil`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `profil_sekolah`
--

INSERT INTO `profil_sekolah` (`id_profil`, `npsn`, `nama_sekolah`, `akreditasi`, `kepala_sekolah`, `foto_kepsek`, `sambutan_kepsek`, `sejarah`, `alamat`, `kecamatan`, `kabupaten_kota`, `provinsi`, `telepon`, `email`, `website`, `maps`, `logo`, `updated_at`) VALUES
(1, '40600635', 'SMK YPPP Wonomulyo', 'A', 'Muhammad Thalib, S.Pd.I., M.Pd', '1796112939_c18024dd0afd3df688f8.jpg', 'Assalamu’alaikum Warahmatullahi Wabarakatuh.\r\nPuji syukur kita panjatkan ke hadirat Allah SWT atas segala rahmat dan karunia-Nya sehingga SMKS YPPP Wonomulyo terus berkomitmen untuk berkontribusi dalam mencerdaskan kehidupan bangsa melalui penyelenggaraan pendidikan vokasi yang berkualitas, inovatif, dan berorientasi pada kebutuhan dunia kerja.\r\nSelamat datang di website resmi SMKS YPPP Wonomulyo. Website ini merupakan salah satu media informasi dan komunikasi sekolah dalam menyampaikan berbagai informasi mengenai profil, program pendidikan, kegiatan, prestasi, serta perkembangan sekolah kepada masyarakat luas.\r\nSebagai lembaga pendidikan kejuruan, SMKS YPPP Wonomulyo memiliki komitmen untuk menghasilkan lulusan yang kompeten, berkarakter, mandiri, dan mampu bersaing di dunia kerja maupun dunia usaha. Dengan berbagai kompetensi keahlian yang dimiliki, yaitu Teknik Komputer dan Jaringan, Keperawatan, Teknik Instalasi Tenaga Listrik, Agribisnis Tanaman Perkebunan, Teknik Bisnis Sepeda Motor, dan Akuntansi, kami terus berupaya mengembangkan pendidikan yang selaras dengan perkembangan teknologi, kebutuhan industri, serta potensi daerah.\r\nKami menyadari bahwa tantangan pendidikan di era digital dan revolusi industri terus berkembang. Oleh karena itu, sekolah senantiasa mendorong penguatan kompetensi peserta didik melalui pembelajaran berbasis praktik, pengembangan karakter, peningkatan literasi digital, penguatan kewirausahaan, serta kerja sama dengan dunia usaha dan dunia industri.\r\nSebagai salah satu SMK Pusat Keunggulan di Provinsi Sulawesi Barat, kami berupaya menghadirkan pendidikan vokasi yang adaptif, produktif, dan berdampak nyata bagi masyarakat. Hal ini diwujudkan melalui penguatan pembelajaran berbasis dunia kerja, pengembangan Teaching Factory (TeFa), peningkatan kompetensi pendidik dan tenaga kependidikan, serta pengembangan budaya inovasi di lingkungan sekolah.\r\nKami mengucapkan terima kasih kepada seluruh guru, tenaga kependidikan, peserta didik, orang tua/wali, alumni, mitra industri, pemerintah, dan seluruh pihak yang telah memberikan dukungan terhadap kemajuan SMKS YPPP Wonomulyo.\r\nAkhir kata, kami berharap website ini dapat menjadi jendela informasi sekaligus sarana untuk mempererat hubungan dan kolaborasi antara sekolah dengan masyarakat.\r\nSMKS YPPP Wonomulyo, bersama membangun generasi yang kompeten, berkarakter, mandiri, dan siap menghadapi masa depan.\r\nWassalamu’alaikum Warahmatullahi Wabarakatuh.\r\n', 'SEJARAH SINGKAT\r\nSMKS YPPP WONOMULYO\r\nSMKS YPPP Wonomulyo merupakan salah satu lembaga pendidikan kejuruan swasta yang berada di Kecamatan Wonomulyo, Kabupaten Polewali Mandar, Provinsi Sulawesi Barat. Sekolah ini hadir sebagai bagian dari komitmen Yayasan Perguruan YPPP dalam memberikan kontribusi nyata terhadap pengembangan sumber daya manusia melalui pendidikan kejuruan.\r\nBerawal dari semangat untuk memperluas akses pendidikan dan meningkatkan kualitas sumber daya manusia, SMKS YPPP Wonomulyo terus berkembang menjadi lembaga pendidikan yang menyelenggarakan berbagai program keahlian sesuai dengan kebutuhan masyarakat, perkembangan teknologi, dan dunia kerja.\r\nDalam perjalanannya, SMKS YPPP Wonomulyo mengembangkan enam kompetensi keahlian, yaitu Teknik Komputer dan Jaringan (TKJ), Keperawatan, Teknik Instalasi Tenaga Listrik (TITL), Agribisnis Tanaman Perkebunan (ATP), Teknik Bisnis Sepeda Motor (TBSM), dan Akuntansi. Keberagaman kompetensi keahlian tersebut menjadi wujud komitmen sekolah dalam mempersiapkan lulusan yang memiliki keterampilan profesional, berkarakter, mandiri, dan siap menghadapi tantangan dunia kerja.\r\nSeiring dengan perkembangan pendidikan vokasi di Indonesia, SMKS YPPP Wonomulyo terus melakukan pembenahan dan inovasi dalam penyelenggaraan pendidikan. Berbagai program penguatan pembelajaran, peningkatan kompetensi guru, pengembangan sarana dan prasarana, serta kemitraan dengan dunia usaha dan dunia industri terus dikembangkan.\r\nSalah satu capaian penting dalam perjalanan sekolah adalah kepercayaan sebagai SMK Pusat Keunggulan (SMK PK) di Provinsi Sulawesi Barat. Capaian ini menjadi motivasi untuk terus meningkatkan mutu pembelajaran, mengembangkan Teaching Factory (TeFa), memperkuat keterkaitan dengan dunia industri, serta menerapkan pembelajaran yang lebih kontekstual dan berorientasi pada kebutuhan masa depan.\r\nSaat ini, di bawah kepemimpinan Muhammad Thalib, S.Pd.I., M.Pd., SMKS YPPP Wonomulyo terus berkomitmen menjadi lembaga pendidikan vokasi yang unggul, inovatif, adaptif terhadap perkembangan teknologi, serta mampu menghasilkan lulusan yang kompeten dan berdaya saing.\r\nDengan semangat kolaborasi dan pengembangan berkelanjutan, SMKS YPPP Wonomulyo akan terus mengambil bagian dalam mencetak generasi muda yang siap bekerja, berwirausaha, dan melanjutkan pendidikan ke jenjang yang lebih tinggi.\r\nSMKS YPPP Wonomulyo – Membangun Kompetensi, Mencetak Generasi Mandiri, dan Menyiapkan Masa Depan.\r\n\r\n', 'Jl. Gatot Subroto No.1 Wonomulyo, Kelurahan Sidodadi, Kec. Wonomulyo, Kab. Polewali Mandar, Prov. Sulawesi Barat', 'Wonomulyo', 'Kab. Polewali Mandar', 'Sulawesi Barat', '+62 852-4227-0828', 'smkyppp16@gmail.com', 'https://smksypppwonomulyo.sch.id/', 'https://maps.app.goo.gl/jELay873nEnBMs5B8', '1796124933_01bcf82973b9739816df.png', '2026-12-01 04:52:02');

-- --------------------------------------------------------

--
-- Struktur dari tabel `program_kerja`
--

DROP TABLE IF EXISTS `program_kerja`;
CREATE TABLE IF NOT EXISTS `program_kerja` (
  `id_program` int NOT NULL AUTO_INCREMENT,
  `id_majelis` int DEFAULT NULL,
  `nama_program` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `tahun` year DEFAULT NULL,
  `status` enum('Aktif','Selesai','Perencanaan') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_program`),
  KEY `idx_filter` (`tahun`,`status`,`kategori`),
  KEY `fk_program_majelis` (`id_majelis`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `refleksi`
--

DROP TABLE IF EXISTS `refleksi`;
CREATE TABLE IF NOT EXISTS `refleksi` (
  `id_refleksi` int NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `isi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `penulis` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_refleksi`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sejarah_pdm`
--

DROP TABLE IF EXISTS `sejarah_pdm`;
CREATE TABLE IF NOT EXISTS `sejarah_pdm` (
  `id_sejarah` int NOT NULL AUTO_INCREMENT,
  `id_pdm` int DEFAULT NULL,
  `nama_pdm` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `isi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `gambar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_sejarah`),
  KEY `fk_sejarah_pdm` (`id_pdm`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sejarah_pwm`
--

DROP TABLE IF EXISTS `sejarah_pwm`;
CREATE TABLE IF NOT EXISTS `sejarah_pwm` (
  `id_sejarah` int NOT NULL AUTO_INCREMENT,
  `judul` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `isi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `gambar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_sejarah`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sekolah`
--

DROP TABLE IF EXISTS `sekolah`;
CREATE TABLE IF NOT EXISTS `sekolah` (
  `id` int NOT NULL AUTO_INCREMENT,
  `npsn` varchar(10) DEFAULT NULL,
  `nama_sekolah` varchar(255) NOT NULL,
  `jenjang` enum('SD','MI','SMP','MTS','SMA','MA','SMK','SLB') NOT NULL,
  `akreditasi` enum('A','B','C','Belum Akreditasi') DEFAULT 'Belum Akreditasi',
  `kabupaten_kota` varchar(100) NOT NULL,
  `kecamatan` varchar(100) DEFAULT NULL,
  `alamat` text,
  `kepala_sekolah` varchar(150) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `slider`
--

DROP TABLE IF EXISTS `slider`;
CREATE TABLE IF NOT EXISTS `slider` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `gambar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `link` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `urutan` int DEFAULT '0',
  `status` enum('aktif','nonaktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'aktif',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `slider`
--

INSERT INTO `slider` (`id`, `judul`, `deskripsi`, `gambar`, `link`, `urutan`, `status`, `created_at`, `updated_at`) VALUES
(1, 'SMK YPPP Wonomulyo', NULL, '1796128763_d54d403dd2e7fb7a6bb1.jpeg', NULL, 1, 'aktif', '2026-12-01 12:39:23', '2026-12-01 12:39:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `struktur_organisasi`
--

DROP TABLE IF EXISTS `struktur_organisasi`;
CREATE TABLE IF NOT EXISTS `struktur_organisasi` (
  `id_struktur` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `urutan` int DEFAULT '1',
  `periode` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_struktur`),
  KEY `idx_periode_urutan` (`periode`,`urutan`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_kampus`
--

DROP TABLE IF EXISTS `tb_kampus`;
CREATE TABLE IF NOT EXISTS `tb_kampus` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_kampus` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `singkatan` varchar(50) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `bentuk` enum('Universitas','Institut','Politeknik','Sekolah Tinggi') NOT NULL DEFAULT 'Universitas',
  `akreditasi` varchar(20) DEFAULT 'Belum Akreditasi',
  `kabupaten_kota` varchar(100) NOT NULL,
  `kecamatan` varchar(100) DEFAULT NULL,
  `rektor_ketua` varchar(150) DEFAULT NULL,
  `alamat` text,
  `website` varchar(255) DEFAULT NULL,
  `link_pddikti` varchar(255) DEFAULT NULL,
  `deskripsi` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tentang_kami`
--

DROP TABLE IF EXISTS `tentang_kami`;
CREATE TABLE IF NOT EXISTS `tentang_kami` (
  `id_tentang` int NOT NULL AUTO_INCREMENT,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `judul` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `isi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `gambar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_tentang`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tokoh`
--

DROP TABLE IF EXISTS `tokoh`;
CREATE TABLE IF NOT EXISTS `tokoh` (
  `id_tokoh` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan_peran` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `biografi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `kutipan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_tokoh`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_hp` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `level` enum('Super Admin','Admin','Operator PPDB','Editor') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Admin',
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama_lengkap`, `username`, `password`, `email`, `no_hp`, `level`, `foto`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Administrator SMK YPPP', 'admin_yppp', '123456', 'admin@smksypppwonomulyo.sch.id', '081234567890', 'Super Admin', 'default.png', 'Aktif', '2026-12-01 07:37:12', '2026-12-01 07:37:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `visi_misi_tujuan`
--

DROP TABLE IF EXISTS `visi_misi_tujuan`;
CREATE TABLE IF NOT EXISTS `visi_misi_tujuan` (
  `id_visi` int NOT NULL AUTO_INCREMENT,
  `visi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `misi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `tujuan` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_visi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `website_pdm`
--

DROP TABLE IF EXISTS `website_pdm`;
CREATE TABLE IF NOT EXISTS `website_pdm` (
  `id_website` int NOT NULL AUTO_INCREMENT,
  `id_pdm` int DEFAULT NULL,
  `url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_website`),
  KEY `fk_website_pdm` (`id_pdm`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `majelis_anggota_bidang`
--
ALTER TABLE `majelis_anggota_bidang`
  ADD CONSTRAINT `fk_anggota_bidang` FOREIGN KEY (`id_bidang`) REFERENCES `majelis_bidang` (`id_bidang`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `majelis_bidang`
--
ALTER TABLE `majelis_bidang`
  ADD CONSTRAINT `fk_bidang_majelis` FOREIGN KEY (`id_majelis`) REFERENCES `majelis_lembaga` (`id_majelis`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `majelis_pakar`
--
ALTER TABLE `majelis_pakar`
  ADD CONSTRAINT `fk_pakar_majelis` FOREIGN KEY (`id_majelis`) REFERENCES `majelis_lembaga` (`id_majelis`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `majelis_pimpinan`
--
ALTER TABLE `majelis_pimpinan`
  ADD CONSTRAINT `fk_pimpinan_majelis` FOREIGN KEY (`id_majelis`) REFERENCES `majelis_lembaga` (`id_majelis`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pengurus_pdm`
--
ALTER TABLE `pengurus_pdm`
  ADD CONSTRAINT `fk_pengurus_pdm` FOREIGN KEY (`id_pdm`) REFERENCES `pdm` (`id_pdm`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `ppdb_pendaftar`
--
ALTER TABLE `ppdb_pendaftar`
  ADD CONSTRAINT `fk_ppdb_jurusan1` FOREIGN KEY (`id_jurusan_pilihan1`) REFERENCES `jurusan` (`id_jurusan`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `program_kerja`
--
ALTER TABLE `program_kerja`
  ADD CONSTRAINT `fk_program_majelis` FOREIGN KEY (`id_majelis`) REFERENCES `majelis_lembaga` (`id_majelis`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `sejarah_pdm`
--
ALTER TABLE `sejarah_pdm`
  ADD CONSTRAINT `fk_sejarah_pdm` FOREIGN KEY (`id_pdm`) REFERENCES `pdm` (`id_pdm`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `website_pdm`
--
ALTER TABLE `website_pdm`
  ADD CONSTRAINT `fk_website_pdm` FOREIGN KEY (`id_pdm`) REFERENCES `pdm` (`id_pdm`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
