<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BeritaModel;

class Berita extends BaseController
{
    protected BeritaModel $beritaModel;

    public function __construct()
    {
        $this->beritaModel = new BeritaModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title'  => 'Kelola Berita Kampus - STAI DDI Majene',
            'berita' => $this->beritaModel->orderBy('tanggal', 'DESC')->orderBy('id_berita', 'DESC')->findAll(),
        ];

        return view('admin/berita/index', $data);
    }

    public function tambah()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Tulis Berita Baru - STAI DDI Majene',
        ];

        return view('admin/berita/tambah', $data);
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $judul = (string) $this->request->getPost('judul');
        $slug  = url_title($judul, '-', true) . '-' . time();

        $dataSimpan = [
            'judul'    => $judul,
            'slug'     => $slug,
            'kategori' => $this->request->getPost('kategori') ?: 'Berita Kampus',
            'isi'      => $this->request->getPost('isi'),
            'penulis'  => $this->request->getPost('penulis') ?: (session()->get('nama_lengkap') ?? 'Humas STAI DDI Majene'),
            'tanggal'  => $this->request->getPost('tanggal') ?: date('Y-m-d'),
            'views'    => 0,
            'status'   => $this->request->getPost('status') ?: 'Publish',
        ];

        $fileGambar = $this->request->getFile('gambar');
        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('uploads/berita', $namaGambar);
            $dataSimpan['gambar'] = $namaGambar;
        }

        $this->beritaModel->insert($dataSimpan);

        return redirect()->to('/admin/berita')->with('success', 'Berita kampus berhasil diterbitkan.');
    }

    public function edit($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $berita = $this->beritaModel->find($id);
        if (!$berita) {
            return redirect()->to('/admin/berita')->with('error', 'Data berita tidak ditemukan.');
        }

        $data = [
            'title'  => 'Edit Berita Kampus - STAI DDI Majene',
            'berita' => $berita,
        ];

        return view('admin/berita/edit', $data);
    }

    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $berita = $this->beritaModel->find($id);
        if (!$berita) {
            return redirect()->to('/admin/berita')->with('error', 'Data berita tidak ditemukan.');
        }

        $judul = (string) $this->request->getPost('judul');
        $slug  = ($judul !== $berita['judul']) ? url_title($judul, '-', true) . '-' . time() : $berita['slug'];

        $dataUpdate = [
            'judul'    => $judul,
            'slug'     => $slug,
            'kategori' => $this->request->getPost('kategori') ?: 'Berita Kampus',
            'isi'      => $this->request->getPost('isi'),
            'penulis'  => $this->request->getPost('penulis'),
            'tanggal'  => $this->request->getPost('tanggal'),
            'status'   => $this->request->getPost('status') ?: 'Publish',
        ];

        $fileGambar = $this->request->getFile('gambar');
        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('uploads/berita', $namaGambar);
            $dataUpdate['gambar'] = $namaGambar;

            if (!empty($berita['gambar']) && file_exists('uploads/berita/' . $berita['gambar'])) {
                @unlink('uploads/berita/' . $berita['gambar']);
            }
        }

        $this->beritaModel->update($id, $dataUpdate);

        return redirect()->to('/admin/berita')->with('success', 'Berita kampus berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $berita = $this->beritaModel->find($id);
        if ($berita) {
            if (!empty($berita['gambar']) && file_exists('uploads/berita/' . $berita['gambar'])) {
                @unlink('uploads/berita/' . $berita['gambar']);
            }
            $this->beritaModel->delete($id);
        }

        return redirect()->to('/admin/berita')->with('success', 'Berita kampus berhasil dihapus.');
    }
}
