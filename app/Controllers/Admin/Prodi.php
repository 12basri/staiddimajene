<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProgramStudiModel;

class Prodi extends BaseController
{
    protected ProgramStudiModel $prodiModel;

    public function __construct()
    {
        $this->prodiModel = new ProgramStudiModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Data Program Studi - STAI DDI Majene',
            'prodi' => $this->prodiModel->orderBy('id_prodi', 'ASC')->findAll(),
        ];

        return view('admin/prodi/index', $data);
    }

    public function tambah()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Tambah Program Studi - STAI DDI Majene',
        ];

        return view('admin/prodi/tambah', $data);
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $namaProdi = (string) $this->request->getPost('nama_prodi');
        $slug      = url_title($namaProdi, '-', true);

        $dataSimpan = [
            'kode_prodi'       => $this->request->getPost('kode_prodi'),
            'jenjang'          => $this->request->getPost('jenjang') ?: 'S1',
            'gelar_lulusan'    => $this->request->getPost('gelar_lulusan'),
            'nama_prodi'       => $namaProdi,
            'slug'             => $slug,
            'akreditasi_prodi' => $this->request->getPost('akreditasi_prodi') ?: 'Baik',
            'ketua_prodi'      => $this->request->getPost('ketua_prodi'),
            'deskripsi'        => $this->request->getPost('deskripsi'),
            'profil_lulusan'   => $this->request->getPost('profil_lulusan'),
            'icon'             => $this->request->getPost('icon'),
            'status'           => $this->request->getPost('status') ?: 'Aktif',
        ];

        // Upload Gambar Prodi
        $fileGambar = $this->request->getFile('gambar');
        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('uploads/prodi', $namaGambar);
            $dataSimpan['gambar'] = $namaGambar;
        }

        $this->prodiModel->insert($dataSimpan);

        return redirect()->to('/admin/prodi')->with('success', 'Program Studi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $prodi = $this->prodiModel->find($id);
        if (!$prodi) {
            return redirect()->to('/admin/prodi')->with('error', 'Data Program Studi tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Program Studi - STAI DDI Majene',
            'prodi' => $prodi,
        ];

        return view('admin/prodi/edit', $data);
    }

    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $prodi = $this->prodiModel->find($id);
        if (!$prodi) {
            return redirect()->to('/admin/prodi')->with('error', 'Data Program Studi tidak ditemukan.');
        }

        $namaProdi = (string) $this->request->getPost('nama_prodi');
        $slug      = ($namaProdi !== $prodi['nama_prodi']) ? url_title($namaProdi, '-', true) : $prodi['slug'];

        $dataUpdate = [
            'kode_prodi'       => $this->request->getPost('kode_prodi'),
            'jenjang'          => $this->request->getPost('jenjang') ?: 'S1',
            'gelar_lulusan'    => $this->request->getPost('gelar_lulusan'),
            'nama_prodi'       => $namaProdi,
            'slug'             => $slug,
            'akreditasi_prodi' => $this->request->getPost('akreditasi_prodi') ?: 'Baik',
            'ketua_prodi'      => $this->request->getPost('ketua_prodi'),
            'deskripsi'        => $this->request->getPost('deskripsi'),
            'profil_lulusan'   => $this->request->getPost('profil_lulusan'),
            'icon'             => $this->request->getPost('icon'),
            'status'           => $this->request->getPost('status') ?: 'Aktif',
        ];

        // Update Gambar Prodi
        $fileGambar = $this->request->getFile('gambar');
        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('uploads/prodi', $namaGambar);
            $dataUpdate['gambar'] = $namaGambar;

            if (!empty($prodi['gambar']) && file_exists('uploads/prodi/' . $prodi['gambar'])) {
                @unlink('uploads/prodi/' . $prodi['gambar']);
            }
        }

        $this->prodiModel->update($id, $dataUpdate);

        return redirect()->to('/admin/prodi')->with('success', 'Program Studi berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $prodi = $this->prodiModel->find($id);
        if ($prodi) {
            if (!empty($prodi['gambar']) && file_exists('uploads/prodi/' . $prodi['gambar'])) {
                @unlink('uploads/prodi/' . $prodi['gambar']);
            }
            $this->prodiModel->delete($id);
        }

        return redirect()->to('/admin/prodi')->with('success', 'Program Studi berhasil dihapus.');
    }
}
