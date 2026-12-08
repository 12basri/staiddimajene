<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GaleriModel;

class Galeri extends BaseController
{
    protected GaleriModel $galeriModel;

    public function __construct()
    {
        $this->galeriModel = new GaleriModel();
    }

    /**
     * Mengonversi URL YouTube biasa (watch?v= atau youtu.be/) menjadi URL Embed
     */
    private function formatEmbedUrl(string $url): string
    {
        $url = trim($url);
        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }
        return $url;
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title'  => 'Galeri Foto & Video - STAI DDI Majene',
            'galeri' => $this->galeriModel->orderBy('tanggal', 'DESC')->orderBy('id_galeri', 'DESC')->findAll(),
        ];

        return view('admin/galeri/index', $data);
    }

    public function tambah()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Tambah Galeri Foto / Video - STAI DDI Majene',
        ];

        return view('admin/galeri/tambah', $data);
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $tipe        = $this->request->getPost('tipe') ?: 'Foto';
        $fileAtauUrl = '';

        if ($tipe === 'Video') {
            $rawUrl      = (string) $this->request->getPost('embed_url');
            $fileAtauUrl = $this->formatEmbedUrl($rawUrl);
        } else {
            $fileFoto = $this->request->getFile('file_foto');
            if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
                $namaFoto = $fileFoto->getRandomName();
                $fileFoto->move('uploads/galeri', $namaFoto);
                $fileAtauUrl = $namaFoto;
            }
        }

        if (empty($fileAtauUrl)) {
            return redirect()->back()->withInput()->with('error', 'Harap unggah file foto atau masukkan URL Embed video terlebih dahulu.');
        }

        $this->galeriModel->insert([
            'judul'         => $this->request->getPost('judul'),
            'tipe'          => $tipe,
            'file_atau_url' => $fileAtauUrl,
            'keterangan'    => $this->request->getPost('keterangan'),
            'tanggal'       => $this->request->getPost('tanggal') ?: date('Y-m-d'),
        ]);

        return redirect()->to('/admin/galeri')->with('success', 'Item galeri berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $galeri = $this->galeriModel->find($id);
        if (!$galeri) {
            return redirect()->to('/admin/galeri')->with('error', 'Data galeri tidak ditemukan.');
        }

        $data = [
            'title'  => 'Edit Galeri - STAI DDI Majene',
            'galeri' => $galeri,
        ];

        return view('admin/galeri/edit', $data);
    }

    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $galeri = $this->galeriModel->find($id);
        if (!$galeri) {
            return redirect()->to('/admin/galeri')->with('error', 'Data galeri tidak ditemukan.');
        }

        $tipe        = $this->request->getPost('tipe') ?: 'Foto';
        $fileAtauUrl = $galeri['file_atau_url'];

        if ($tipe === 'Video') {
            $rawUrl = (string) $this->request->getPost('embed_url');
            if (!empty($rawUrl)) {
                $fileAtauUrl = $this->formatEmbedUrl($rawUrl);
            }
            // Hapus file foto lama jika sebelumnya bertipe Foto
            if ($galeri['tipe'] === 'Foto' && !empty($galeri['file_atau_url']) && file_exists('uploads/galeri/' . $galeri['file_atau_url'])) {
                @unlink('uploads/galeri/' . $galeri['file_atau_url']);
            }
        } else {
            $fileFoto = $this->request->getFile('file_foto');
            if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
                $namaFoto = $fileFoto->getRandomName();
                $fileFoto->move('uploads/galeri', $namaFoto);
                $fileAtauUrl = $namaFoto;

                if ($galeri['tipe'] === 'Foto' && !empty($galeri['file_atau_url']) && file_exists('uploads/galeri/' . $galeri['file_atau_url'])) {
                    @unlink('uploads/galeri/' . $galeri['file_atau_url']);
                }
            }
        }

        $this->galeriModel->update($id, [
            'judul'         => $this->request->getPost('judul'),
            'tipe'          => $tipe,
            'file_atau_url' => $fileAtauUrl,
            'keterangan'    => $this->request->getPost('keterangan'),
            'tanggal'       => $this->request->getPost('tanggal'),
        ]);

        return redirect()->to('/admin/galeri')->with('success', 'Item galeri berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $galeri = $this->galeriModel->find($id);
        if ($galeri) {
            if ($galeri['tipe'] === 'Foto' && !empty($galeri['file_atau_url']) && file_exists('uploads/galeri/' . $galeri['file_atau_url'])) {
                @unlink('uploads/galeri/' . $galeri['file_atau_url']);
            }
            $this->galeriModel->delete($id);
        }

        return redirect()->to('/admin/galeri')->with('success', 'Item galeri berhasil dihapus.');
    }
}
