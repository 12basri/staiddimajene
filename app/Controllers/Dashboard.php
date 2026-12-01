<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Dashboard extends BaseController
{
    public function index()
    {
        // Proteksi halaman dashboard (wajib login)
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();

        // Mengambil data ringkas statistik dari database SMK YPPP Wonomulyo
        $data = [
            'title'          => 'Dashboard Administrator - SMK YPPP Wonomulyo',
            'total_jurusan'  => $db->table('jurusan')->countAllResults(),
            'total_gtk'      => $db->table('gtk')->countAllResults(),
            'total_ppdb'     => $db->table('ppdb_pendaftar')->countAllResults(),
            'total_ekskul'   => $db->table('ekstrakurikuler')->countAllResults(),
            'total_prestasi' => $db->table('prestasi')->countAllResults(),
            'total_berita'   => $db->table('berita')->countAllResults(),
            'total_dokumen'  => $db->table('dokumen_arsip')->countAllResults(),
            'total_users'    => $db->table('users')->countAllResults(),
            'berita_terbaru' => $db->table('berita')->orderBy('id_berita', 'DESC')->limit(5)->get()->getResultArray(),
            'ppdb_terbaru'   => $db->table('ppdb_pendaftar')
                ->select('ppdb_pendaftar.*, jurusan.nama_jurusan')
                ->join('jurusan', 'jurusan.id_jurusan = ppdb_pendaftar.id_jurusan_pilihan1', 'left')
                ->orderBy('id_pendaftar', 'DESC')
                ->limit(5)
                ->get()
                ->getResultArray(),
        ];

        return view('admin/dashboard', $data);
    }
}
