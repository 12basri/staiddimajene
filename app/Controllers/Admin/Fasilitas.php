<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\FasilitasModel;

class Fasilitas extends BaseController
{
    protected FasilitasModel $fasilitasModel;

    public function __construct()
    {
        $this->fasilitasModel = new FasilitasModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title'     => 'Sarana & Prasarana Kampus - STAI DDI Majene',
            'fasilitas' => $this->fasilitasModel->orderBy('id_fasilitas', 'DESC')->findAll(),
        ];

        return view('admin/fasilitas/index', $data); // Diubah ke 'admin/fasilitas/index'
    }

    public function tambah()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Tambah Sarana & Prasarana - STAI DDI Majene',
        ];

        return view('admin/fasilitas/tambah', $data); // Diubah ke 'admin/fasilitas/tambah'
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $dataSimpan = [
            'nama_fasilitas' => $this->request->getPost('nama_fasilitas'),
            'kategori'       => $this->request->getPost('kategori') ?: 'Ruang Kuliah',
            'jumlah'         => $this->request->getPost('jumlah') ?: 1,
            'kondisi'        => $this->request->getPost('kondisi') ?: 'Baik',
            'deskripsi'      => $this->request->getPost('deskripsi'),
        ];

        $fileFoto = $this->request->getFile('foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/fasilitas', $namaFoto);
            $dataSimpan['foto'] = $namaFoto;
        }

        $this->fasilitasModel->insert($dataSimpan);

        return redirect()->to('/admin/profil/fasilitas')->with('success', 'Data Sarana & Prasarana berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $fasilitas = $this->fasilitasModel->find($id);
        if (!$fasilitas) {
            return redirect()->to('/admin/profil/fasilitas')->with('error', 'Data fasilitas tidak ditemukan.');
        }

        $data = [
            'title'     => 'Edit Sarana & Prasarana - STAI DDI Majene',
            'fasilitas' => $fasilitas,
        ];

        return view('admin/fasilitas/edit', $data); // Diubah ke 'admin/fasilitas/edit'
    }

    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $fasilitas = $this->fasilitasModel->find($id);
        if (!$fasilitas) {
            return redirect()->to('/admin/profil/fasilitas')->with('error', 'Data fasilitas tidak ditemukan.');
        }

        $dataUpdate = [
            'nama_fasilitas' => $this->request->getPost('nama_fasilitas'),
            'kategori'       => $this->request->getPost('kategori') ?: 'Ruang Kuliah',
            'jumlah'         => $this->request->getPost('jumlah') ?: 1,
            'kondisi'        => $this->request->getPost('kondisi') ?: 'Baik',
            'deskripsi'      => $this->request->getPost('deskripsi'),
        ];

        $fileFoto = $this->request->getFile('foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/fasilitas', $namaFoto);
            $dataUpdate['foto'] = $namaFoto;

            if (!empty($fasilitas['foto']) && file_exists('uploads/fasilitas/' . $fasilitas['foto'])) {
                @unlink('uploads/fasilitas/' . $fasilitas['foto']);
            }
        }

        $this->fasilitasModel->update($id, $dataUpdate);

        return redirect()->to('/admin/profil/fasilitas')->with('success', 'Data Sarana & Prasarana berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $fasilitas = $this->fasilitasModel->find($id);
        if ($fasilitas) {
            if (!empty($fasilitas['foto']) && file_exists('uploads/fasilitas/' . $fasilitas['foto'])) {
                @unlink('uploads/fasilitas/' . $fasilitas['foto']);
            }
            $this->fasilitasModel->delete($id);
        }

        return redirect()->to('/admin/profil/fasilitas')->with('success', 'Data Sarana & Prasarana berhasil dihapus.');
    }
}
