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

        // Mengambil data ringkas statistik dari database STAI DDI Majene
        $data = [
            'title'          => 'Dashboard Administrator - STAI DDI Majene',
            'total_prodi'    => $db->table('program_studi')->countAllResults(),
            'total_dosen'    => $db->table('dosen_tendik')->countAllResults(),
            'total_pmb'      => $db->table('pmb_pendaftar')->countAllResults(),
            'total_ukm'      => $db->table('ukm_organisasi')->countAllResults(),
            'total_prestasi' => $db->table('prestasi')->countAllResults(),
            'total_berita'   => $db->table('berita')->countAllResults(),
            'total_dokumen'  => $db->table('dokumen_arsip')->countAllResults(),
            'total_users'    => $db->table('users')->countAllResults(),
            'berita_terbaru' => $db->table('berita')
                ->orderBy('id_berita', 'DESC')
                ->limit(5)
                ->get()
                ->getResultArray(),
            'pmb_terbaru'    => $db->table('pmb_pendaftar')
                ->select('pmb_pendaftar.*, program_studi.nama_prodi, program_studi.jenjang')
                ->join('program_studi', 'program_studi.id_prodi = pmb_pendaftar.id_prodi_pilihan1', 'left')
                ->orderBy('id_pendaftar', 'DESC')
                ->limit(5)
                ->get()
                ->getResultArray(),
        ];

        return view('admin/dashboard', $data);
    }
}
