<?php

namespace App\Controllers\Humas;

use App\Controllers\BaseController;
use App\Models\BeritaModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $beritaModel = new BeritaModel();
        $namaPenulis = session()->get('nama_lengkap') ?? '';

        $data = [
            'title'          => 'Dashboard Humas & Redaksi - SMK YPPP Wonomulyo',
            'total_berita'   => $beritaModel->countAllResults(),
            'berita_publish' => $beritaModel->where('status', 'Publish')->countAllResults(),
            'berita_draft'   => $beritaModel->where('status', 'Draft')->countAllResults(),
            'berita_saya'    => $beritaModel->where('penulis', $namaPenulis)->countAllResults(),
            'berita_terbaru' => $beritaModel->orderBy('tanggal', 'DESC')->orderBy('id_berita', 'DESC')->findAll(6),
        ];

        return view('humas/dashboard', $data);
    }
}
