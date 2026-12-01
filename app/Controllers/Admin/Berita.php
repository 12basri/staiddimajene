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
            'title'      => 'Berita & Artikel - SMK YPPP Wonomulyo',
            'beritaList' => $this->beritaModel->orderBy('tanggal', 'DESC')->orderBy('id_berita', 'DESC')->findAll(),
        ];

        return view('admin/berita', $data);
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $judul = $this->request->getPost('judul');
        $slug  = url_title($judul, '-', true) . '-' . substr(uniqid(), -4);

        $dataSimpan = [
            'judul'    => $judul,
            'slug'     => $slug,
            'kategori' => $this->request->getPost('kategori') ?? 'Berita Sekolah',
            'isi'      => $this->request->getPost('isi'),
            'tanggal'  => $this->request->getPost('tanggal') ?: date('Y-m-d'),
            'penulis'  => session()->get('nama_lengkap') ?? 'Admin',
            'status'   => $this->request->getPost('status') ?? 'Publish',
        ];

        $fileGambar = $this->request->getFile('gambar');
        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('uploads/berita', $namaGambar);
            $dataSimpan['gambar'] = $namaGambar;
        }

        $this->beritaModel->insert($dataSimpan);

        return redirect()->to('/admin/berita')->with('success', 'Berita baru berhasil diterbitkan.');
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

        $judul = $this->request->getPost('judul');
        $slug  = ($berita['judul'] === $judul)
            ? $berita['slug']
            : url_title($judul, '-', true) . '-' . substr(uniqid(), -4);

        $dataUpdate = [
            'judul'    => $judul,
            'slug'     => $slug,
            'kategori' => $this->request->getPost('kategori') ?? 'Berita Sekolah',
            'isi'      => $this->request->getPost('isi'),
            'tanggal'  => $this->request->getPost('tanggal') ?: $berita['tanggal'],
            'status'   => $this->request->getPost('status') ?? 'Publish',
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

        return redirect()->to('/admin/berita')->with('success', 'Berita berhasil diperbarui.');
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

        return redirect()->to('/admin/berita')->with('success', 'Berita berhasil dihapus.');
    }
}
