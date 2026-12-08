-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Waktu pembuatan: 08 Des 2026 pada 20.07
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
-- Database: `db_staiddimajene`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `banner`
--

INSERT INTO `banner` (`id`, `judul`, `gambar`, `link`, `posisi`, `status`, `created_at`, `updated_at`) VALUES
(2, 'Pamplet Penerimaan Mahasiswa Baru', '1796758666_7af65be0d3767b3ee25f.jpg', 'pmb.staiddimajene.ac.od', 'utama', 'aktif', '2026-12-09 03:37:46', '2026-12-09 03:37:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `berita`
--

DROP TABLE IF EXISTS `berita`;
CREATE TABLE IF NOT EXISTS `berita` (
  `id_berita` int NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` enum('Berita Kampus','Kegiatan Mahasiswa','Prestasi','Artikel & Opini') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Berita Kampus',
  `isi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `gambar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `penulis` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `views` int DEFAULT '0',
  `status` enum('Draft','Publish') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Draft',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_berita`),
  UNIQUE KEY `idx_slug_berita` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `berita`
--

INSERT INTO `berita` (`id_berita`, `judul`, `slug`, `kategori`, `isi`, `gambar`, `penulis`, `tanggal`, `views`, `status`, `created_at`) VALUES
(1, 'Wisuda Sarjana Angkatan Terbaru STAI DDI Majene', 'wisuda-sarjana-stai-ddi-majene', 'Berita Kampus', '<p>STAI DDI Majene kembali meluluskan ratusan sarjana yang siap mengabdi di tengah masyarakat.</p>', 'wisuda_stai.jpeg', 'Humas STAI DDI Majene', '2026-12-02', 7, 'Publish', '2026-12-01 22:53:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `dokumen_arsip`
--

DROP TABLE IF EXISTS `dokumen_arsip`;
CREATE TABLE IF NOT EXISTS `dokumen_arsip` (
  `id_dokumen` int NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_dokumen` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kategori` enum('PMB','Akademik','Kemahasiswaan','SK & Edaran','LPPM & Jurnal','Lainnya') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Lainnya',
  `nama_file` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ukuran_file` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipe_file` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_upload` date DEFAULT NULL,
  `akses` enum('Publik','Internal') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Publik',
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_dokumen`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dosen_tendik`
--

DROP TABLE IF EXISTS `dosen_tendik`;
CREATE TABLE IF NOT EXISTS `dosen_tendik` (
  `id_pegawai` int NOT NULL AUTO_INCREMENT,
  `nidn_nuptk` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` enum('Pimpinan','Dosen Tetap','Dosen Luar Biasa','Staf Akademik') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Dosen Tetap',
  `jabatan_homebase` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `pendidikan_terakhir` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `urutan` int DEFAULT '1',
  `status` enum('Aktif','Nonaktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pegawai`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `fasilitas`
--

DROP TABLE IF EXISTS `fasilitas`;
CREATE TABLE IF NOT EXISTS `fasilitas` (
  `id_fasilitas` int NOT NULL AUTO_INCREMENT,
  `nama_fasilitas` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` enum('Ruang Kuliah','Laboratorium & Perpustakaan','Olahraga','Masjid Kampus','Lainnya') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Lainnya',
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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `galeri`
--

INSERT INTO `galeri` (`id_galeri`, `judul`, `tipe`, `file_atau_url`, `keterangan`, `tanggal`, `created_at`) VALUES
(1, 'Seminar Nasional Keislaman', 'Foto', 'seminar_nasional.jpeg', 'Kegiatan akademik mahasiswa dan dosen STAI DDI Majene', '2026-12-02', '2026-12-02 01:09:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `lembaga_unit`
--

DROP TABLE IF EXISTS `lembaga_unit`;
CREATE TABLE IF NOT EXISTS `lembaga_unit` (
  `id_lembaga` int NOT NULL AUTO_INCREMENT,
  `jenis` enum('Lembaga','Unit Pelaksana Teknis') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Lembaga',
  `nama_lembaga` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ketua` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi_singkat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `nomor_sk` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `periode` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `urutan` int DEFAULT '0',
  `status` enum('aktif','tidak aktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'aktif',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_lembaga`),
  UNIQUE KEY `idx_slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `lembaga_unit`
--

INSERT INTO `lembaga_unit` (`id_lembaga`, `jenis`, `nama_lembaga`, `slug`, `ketua`, `deskripsi_singkat`, `nomor_sk`, `periode`, `urutan`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Lembaga', 'Lembaga Penjaminan Mutu (LPM)', 'lembaga-penjaminan-mutu', NULL, 'Bertanggung jawab atas standar mutu akademik dan tata kelola perguruan tinggi.', NULL, '2024-2028', 1, 'aktif', '2026-12-08 15:36:59', '2026-12-08 15:36:59'),
(2, 'Lembaga', 'Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM)', 'lppm', NULL, 'Mengelola penelitian dosen, publikasi jurnal ilmiah, dan KKN mahasiswa.', NULL, '2024-2028', 2, 'aktif', '2026-12-08 15:36:59', '2026-12-08 15:36:59');

-- --------------------------------------------------------

--
-- Struktur dari tabel `mitra_kerjasama`
--

DROP TABLE IF EXISTS `mitra_kerjasama`;
CREATE TABLE IF NOT EXISTS `mitra_kerjasama` (
  `id_mitra` int NOT NULL AUTO_INCREMENT,
  `nama_instansi` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `bidang_instansi` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kota` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bentuk_kerjasama` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_mitra`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pengumuman`
--

INSERT INTO `pengumuman` (`id_pengumuman`, `judul`, `slug`, `isi`, `file_lampiran`, `penulis`, `tanggal`, `status`, `created_at`) VALUES
(1, 'Jadwal Pengisian KRS Semester Genap', 'jadwal-pengisian-krs-semester-genap', '<p>Diberitahukan kepada seluruh mahasiswa STAI DDI Majene agar segera melakukan pengisian KRS sesuai jadwal akademik.</p>', 'edaran_krs.jpg', 'Bagian Akademik', '2026-12-02', 'Publish', '2026-12-01 23:11:57');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pmb_pendaftar`
--

DROP TABLE IF EXISTS `pmb_pendaftar`;
CREATE TABLE IF NOT EXISTS `pmb_pendaftar` (
  `id_pendaftar` int NOT NULL AUTO_INCREMENT,
  `no_pendaftaran` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik_nisn` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_lengkap` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('L','P') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `asal_sekolah_madrasah` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_prodi_pilihan1` int NOT NULL,
  `id_prodi_pilihan2` int DEFAULT NULL,
  `jalur_masuk` enum('Reguler','Prestasi','KIP Kuliah','Beasiswa Yayasan') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Reguler',
  `no_hp_mahasiswa` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_orang_tua` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_hp_ortu` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status_seleksi` enum('Menunggu Verifikasi','Lulus','Cadangan','Tidak Lulus') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Menunggu Verifikasi',
  `tahun_akademik` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pendaftar`),
  UNIQUE KEY `idx_no_pendaftaran` (`no_pendaftaran`),
  KEY `fk_pmb_prodi1` (`id_prodi_pilihan1`)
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
  `kategori_peraih` enum('Mahasiswa','Dosen','Institusi') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Mahasiswa',
  `tingkat` enum('Kabupaten','Provinsi','Regional','Nasional','Internasional') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Provinsi',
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

INSERT INTO `prestasi` (`id_prestasi`, `judul_prestasi`, `nama_peraih`, `kategori_peraih`, `tingkat`, `peringkat`, `tahun`, `deskripsi`, `foto`, `created_at`) VALUES
(1, 'Musabaqah Tilawatil Quran Mahasiswa', 'Ahmad Fauzi', 'Mahasiswa', 'Provinsi', 'Juara 1', 2026, 'Meraih Juara 1 cabang Fahmil Quran tingkat Provinsi Sulawesi Barat', 'prestasi_mtq.jpeg', '2026-12-01 12:32:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `profil_kampus`
--

DROP TABLE IF EXISTS `profil_kampus`;
CREATE TABLE IF NOT EXISTS `profil_kampus` (
  `id_profil` int NOT NULL AUTO_INCREMENT,
  `kode_pt` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_kampus` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'STAI DDI Majene',
  `akreditasi` enum('Unggul','Baik Sekali','Baik','B','C','Belum Akreditasi') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Baik',
  `ketua_stai` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_ketua` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sambutan_ketua` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `sejarah` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `visi_misi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `alamat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `kecamatan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Banggae',
  `kabupaten_kota` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Kab. Majene',
  `provinsi` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Sulawesi Barat',
  `telepon` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'https://staiddimajene.ac.id/',
  `maps` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `logo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_profil`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `profil_kampus`
--

INSERT INTO `profil_kampus` (`id_profil`, `kode_pt`, `nama_kampus`, `akreditasi`, `ketua_stai`, `foto_ketua`, `sambutan_ketua`, `sejarah`, `visi_misi`, `alamat`, `kecamatan`, `kabupaten_kota`, `provinsi`, `telepon`, `email`, `website`, `maps`, `logo`, `updated_at`) VALUES
(1, '213049', 'STAI DDI Majene', 'Baik', 'Dr. (H.C.) Zainuddin, S.Pd.I., M.Pd', '1796755704_1171f7358b465b50886f.jpg', 'Assalamu’alaikum Warahmatullahi Wabarakatuh.\r\nPuji syukur ke hadirat Allah SWT atas segala limpahan rahmat dan karunia-Nya. Selamat datang di website resmi Sekolah Tinggi Agama Islam Darud Da’wah wal Irsyad (STAI DDI) Majene.\r\nSebagai perguruan tinggi keagamaan Islam yang bernaung di bawah organisasi Darud Da’wah wal Irsyad (DDI), STAI DDI Majene berkomitmen menyelenggarakan Tri Dharma Perguruan Tinggi—pendidikan, penelitian, dan pengabdian kepada masyarakat—untuk melahirkan sarjana muslim yang unggul secara intelektual, berakhlak karimah, moderat, dan berdaya saing.\r\nWebsite ini hadir sebagai pusat informasi akademik, kemahasiswaan, penelitian, serta jendela komunikasi antara sivitas akademika dengan masyarakat luas.\r\nWassalamu’alaikum Warahmatullahi Wabarakatuh.', 'SEJARAH SINGKAT STAI DDI MAJENE\r\nSekolah Tinggi Agama Islam Darud Da’wah wal Irsyad (STAI DDI) Majene merupakan perguruan tinggi Islam swasta yang berlokasi di Kabupaten Majene, Provinsi Sulawesi Barat. Berdiri atas semangat dakwah dan pengembangan pendidikan Islam yang dirintis oleh Anregurutta H. Abdurrahman Ambo Dalle melalui organisasi DDI, kampus ini terus berkembang menjadi pusat kajian keislaman dan pencetak tenaga pendidik serta praktisi hukum Islam di Sulawesi Barat.', 'Menjadi Perguruan Tinggi Keagamaan Islam yang Unggul dalam Pengembangan Ilmu Pengetahuan, Teknologi, dan Seni Bernafaskan Islam Ahlussunnah wal Jamaah.', 'Jl. AP. Pettarani No.24, Labuang, Kec. Banggae Tim., Kabupaten Majene, Sulawesi Barat 91412', 'Banggae', 'Kab. Majene', 'Sulawesi Barat', '+62 821-8444-3004', 'info@staiddimajene.ac.id', 'https://staiddimajene.ac.id/', 'https://maps.app.goo.gl/xMHZpruBkf1CS9kf8', '1796746061_f65b115ebafcc96eb1dd.jpeg', '2026-12-08 18:48:24');

-- --------------------------------------------------------

--
-- Struktur dari tabel `program_studi`
--

DROP TABLE IF EXISTS `program_studi`;
CREATE TABLE IF NOT EXISTS `program_studi` (
  `id_prodi` int NOT NULL AUTO_INCREMENT,
  `kode_prodi` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenjang` enum('S1','S2','D3') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'S1',
  `gelar_lulusan` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_prodi` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `akreditasi_prodi` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Baik',
  `ketua_prodi` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `profil_lulusan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `gambar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_prodi`),
  UNIQUE KEY `idx_slug_prodi` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `program_studi`
--

INSERT INTO `program_studi` (`id_prodi`, `kode_prodi`, `jenjang`, `gelar_lulusan`, `nama_prodi`, `slug`, `akreditasi_prodi`, `ketua_prodi`, `deskripsi`, `profil_lulusan`, `gambar`, `icon`, `status`, `created_at`) VALUES
(1, 'PAI', 'S1', 'S.Pd', 'Pendidikan Agama Islam', 'pendidikan-agama-islam', 'Baik', 'Ketua Prodi PAI', 'Program Studi Pendidikan Agama Islam (PAI) mencetak sarjana pendidikan Islam yang profesional, inovatif, dan berkarakter.', 'Guru Pendidikan Agama Islam, Peneliti Pendidikan, Penyuluh Agama, Pengelola Lembaga Pendidikan Islam.', NULL, '', 'Aktif', '2026-12-01 10:05:38'),
(2, 'HES', 'S1', NULL, 'Hukum Ekonomi Syariah (Muamalah)', 'hukum-ekonomi-syariah', 'Baik', 'Ketua Prodi HES', 'Program Studi Hukum Ekonomi Syariah fokus pada kajian hukum bisnis Islam, perbankan syariah, dan penyelesaian sengketa ekonomi syariah.', 'Praktisi Perbankan & Keuangan Syariah, Konsultan Hukum Bisnis Syariah, Panitera/Hakim Pengadilan Agama.', NULL, NULL, 'Aktif', '2026-12-01 10:05:38');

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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `slider`
--

INSERT INTO `slider` (`id`, `judul`, `deskripsi`, `gambar`, `link`, `urutan`, `status`, `created_at`, `updated_at`) VALUES
(2, 'Selamat Datang | Audensi Gubernur Sulawesi Barat', 'Selamat Datang | Audensi Gubernur Sulawesi Barat', '1796760121_23a9b4713009206a91be.jpg', NULL, 1, 'aktif', '2026-12-08 20:02:01', '2026-12-08 20:02:01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `struktur_pejabat`
--

DROP TABLE IF EXISTS `struktur_pejabat`;
CREATE TABLE IF NOT EXISTS `struktur_pejabat` (
  `id_pejabat` int NOT NULL AUTO_INCREMENT,
  `nidn_nip` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_lengkap` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori_level` enum('Pimpinan Utama','Wakil Ketua','Ketua Program Studi','Kepala Lembaga & UPT','Staf Pimpinan') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Pimpinan Utama',
  `periode` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '2024-2028',
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkedin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scholar_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `urutan` int DEFAULT '1',
  `status` enum('Aktif','Nonaktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pejabat`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `struktur_pejabat`
--

INSERT INTO `struktur_pejabat` (`id_pejabat`, `nidn_nip`, `nama_lengkap`, `jabatan`, `kategori_level`, `periode`, `foto`, `facebook`, `instagram`, `linkedin`, `scholar_url`, `email`, `urutan`, `status`, `created_at`) VALUES
(1, '0900000', 'Dr. (H.C.) Zainuddin, S.Pd.I., M.Pd. ', 'Ketua STAI ', 'Pimpinan Utama', '2024-2028', '1796758200_f1534ad836493bbdb31d.jpg', '', '', '', '', '', 1, 'Aktif', '2026-12-08 19:30:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ukm_organisasi`
--

DROP TABLE IF EXISTS `ukm_organisasi`;
CREATE TABLE IF NOT EXISTS `ukm_organisasi` (
  `id_ukm` int NOT NULL AUTO_INCREMENT,
  `nama_ukm` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` enum('BEM & DEMA','HMPS','Unit Kegiatan Mahasiswa') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Unit Kegiatan Mahasiswa',
  `pembina` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ketua_umum` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_ukm`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `ukm_organisasi`
--

INSERT INTO `ukm_organisasi` (`id_ukm`, `nama_ukm`, `kategori`, `pembina`, `ketua_umum`, `deskripsi`, `foto`, `status`, `created_at`) VALUES
(1, 'Dewan Eksekutif Mahasiswa (DEMA)', 'BEM & DEMA', 'Wakil Ketua III Bidang Kemahasiswaan', 'Presiden Mahasiswa', 'Organisasi eksekutif tertinggi mahasiswa di tingkat kampus STAI DDI Majene.', 'dema_stai.jpeg', 'Aktif', '2026-12-01 12:34:33'),
(2, 'UKM LDK & Seni Islami', 'Unit Kegiatan Mahasiswa', 'Dosen Pembina UKM', 'Ketua UKM', 'Wadah pengembangan dakwah kampus, tilawah, dan seni budaya Islam mahasiswa.', 'ukm_ldk.jpeg', 'Aktif', '2026-12-01 12:34:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('Super Admin','Admin Akademik','Humas & Berita','Panitia PMB','Operator Prodi') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Humas & Berita',
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Aktif',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `idx_username` (`username`),
  UNIQUE KEY `idx_email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `nama_lengkap`, `username`, `email`, `password`, `role`, `foto`, `status`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'Administrator STAI DDI Majene', 'admin', 'admin@staiddimajene.ac.id', '$2y$10$qbe0Q4PibK6QeXOidSmV7ePMIOrp0wrD8j9hffSi7uv7jDMG4iL9y', 'Super Admin', '1796758267_80844cb050b541d2e2fe.jpeg', 'Aktif', '2026-12-08 19:36:39', '2026-12-08 07:30:00', '2026-12-08 19:36:39'),
(2, 'Operator Akademik & PMB', 'akademik', 'akademik@staiddimajene.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin Akademik', NULL, 'Aktif', NULL, '2026-12-08 07:30:00', '2026-12-08 15:38:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `visi_misi_tujuan`
--

DROP TABLE IF EXISTS `visi_misi_tujuan`;
CREATE TABLE IF NOT EXISTS `visi_misi_tujuan` (
  `id_visi` int NOT NULL AUTO_INCREMENT,
  `visi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `misi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `tujuan` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_visi`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `visi_misi_tujuan`
--

INSERT INTO `visi_misi_tujuan` (`id_visi`, `visi`, `misi`, `tujuan`, `created_at`, `updated_at`) VALUES
(1, 'Menjadi Perguruan Tinggi Keagamaan Islam yang Unggul dalam Pengembangan Ilmu Pengetahuan, Teknologi, dan Seni Bernafaskan Islam Ahlussunnah wal Jamaah.', '1. Menyelenggarakan pendidikan dan pengajaran yang berkualitas berbasis nilai-nilai keislaman dan keindonesiaan.\r\n2. Melaksanakan penelitian ilmiah yang inovatif dan relevan dengan kebutuhan masyarakat.\r\n3. Melaksanakan pengabdian kepada masyarakat sebagai wujud tanggung jawab sosial perguruan tinggi.\r\n4. Mengembangkan tata kelola kelembagaan yang profesional, akuntabel, dan berdaya saing.', '1. Menghasilkan lulusan yang berakhlak karimah, moderat, dan kompeten di bidangnya.\r\n2. Meningkatkan kualitas dan kuantitas karya ilmiah dosen dan mahasiswa.\r\n3. Terwujudnya kemitraan strategis dengan berbagai instansi pemerintah maupun swasta.', '2026-12-08 16:05:51', '2026-12-08 16:05:51');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
