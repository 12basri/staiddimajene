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

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title'      => 'Manajemen Galeri - SMK YPPP Wonomulyo',
            'galeriList' => $this->galeriModel->orderBy('tanggal', 'DESC')->orderBy('id_galeri', 'DESC')->findAll(),
        ];

        return view('admin/galeri/index', $data);
    }

    public function tambah()
    {
        return redirect()->to('/admin/galeri');
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $tipe        = $this->request->getPost('tipe') ?? 'Foto';
        $fileAtauUrl = '';

        if ($tipe === 'Video') {
            $fileAtauUrl = trim((string) $this->request->getPost('url_video'));
            if ($fileAtauUrl === '') {
                return redirect()->to('/admin/galeri')->with('error', 'URL video wajib diisi untuk tipe Video.');
            }
        } else {
            $fileFoto = $this->request->getFile('file_foto');
            if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
                $fileAtauUrl = $fileFoto->getRandomName();
                $fileFoto->move('uploads/galeri', $fileAtauUrl);
            } else {
                return redirect()->to('/admin/galeri')->with('error', 'Silakan pilih file foto yang valid.');
            }
        }

        $this->galeriModel->insert([
            'judul'         => trim((string) $this->request->getPost('judul')),
            'tipe'          => $tipe,
            'file_atau_url' => $fileAtauUrl,
            'keterangan'    => trim((string) $this->request->getPost('keterangan')) ?: null,
            'tanggal'       => $this->request->getPost('tanggal') ?: date('Y-m-d'),
        ]);

        return redirect()->to('/admin/galeri')->with('success', 'Item galeri berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return redirect()->to('/admin/galeri');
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

        $tipe        = $this->request->getPost('tipe') ?? $galeri['tipe'];
        $fileAtauUrl = $galeri['file_atau_url'];

        if ($tipe === 'Video') {
            $urlBaru = trim((string) $this->request->getPost('url_video'));
            if ($urlBaru !== '') {
                if (($galeri['tipe'] ?? '') === 'Foto' && !empty($galeri['file_atau_url']) && is_file('uploads/galeri/' . $galeri['file_atau_url'])) {
                    @unlink('uploads/galeri/' . $galeri['file_atau_url']);
                }
                $fileAtauUrl = $urlBaru;
            }
        } else {
            $fileFoto = $this->request->getFile('file_foto');
            if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
                $namaBaru = $fileFoto->getRandomName();
                $fileFoto->move('uploads/galeri', $namaBaru);

                if (($galeri['tipe'] ?? '') === 'Foto' && !empty($galeri['file_atau_url']) && is_file('uploads/galeri/' . $galeri['file_atau_url'])) {
                    @unlink('uploads/galeri/' . $galeri['file_atau_url']);
                }
                $fileAtauUrl = $namaBaru;
            }
        }

        $this->galeriModel->update($id, [
            'judul'         => trim((string) $this->request->getPost('judul')),
            'tipe'          => $tipe,
            'file_atau_url' => $fileAtauUrl,
            'keterangan'    => trim((string) $this->request->getPost('keterangan')) ?: null,
            'tanggal'       => $this->request->getPost('tanggal') ?: ($galeri['tanggal'] ?? date('Y-m-d')),
        ]);

        return redirect()->to('/admin/galeri')->with('success', 'Data galeri berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $galeri = $this->galeriModel->find($id);
        if ($galeri) {
            if (($galeri['tipe'] ?? '') === 'Foto' && !empty($galeri['file_atau_url']) && is_file('uploads/galeri/' . $galeri['file_atau_url'])) {
                @unlink('uploads/galeri/' . $galeri['file_atau_url']);
            }
            $this->galeriModel->delete($id);
        }

        return redirect()->to('/admin/galeri')->with('success', 'Data galeri berhasil dihapus.');
    }
}
