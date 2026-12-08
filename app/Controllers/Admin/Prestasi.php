<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PrestasiModel;

class Prestasi extends BaseController
{
    protected PrestasiModel $prestasiModel;

    public function __construct()
    {
        $this->prestasiModel = new PrestasiModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title'    => 'Data Prestasi & Penghargaan - STAI DDI Majene',
            'prestasi' => $this->prestasiModel->orderBy('tahun', 'DESC')->orderBy('id_prestasi', 'DESC')->findAll(),
        ];

        return view('admin/prestasi/index', $data);
    }

    public function tambah()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Tambah Prestasi - STAI DDI Majene',
        ];

        return view('admin/prestasi/tambah', $data);
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $dataSimpan = [
            'judul_prestasi'  => $this->request->getPost('judul_prestasi'),
            'nama_peraih'     => $this->request->getPost('nama_peraih'),
            'kategori_peraih' => $this->request->getPost('kategori_peraih') ?: 'Mahasiswa',
            'tingkat'         => $this->request->getPost('tingkat') ?: 'Provinsi',
            'peringkat'       => $this->request->getPost('peringkat'),
            'tahun'           => $this->request->getPost('tahun') ?: date('Y'),
            'deskripsi'       => $this->request->getPost('deskripsi'),
        ];

        $fileFoto = $this->request->getFile('foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/prestasi', $namaFoto);
            $dataSimpan['foto'] = $namaFoto;
        }

        $this->prestasiModel->insert($dataSimpan);

        return redirect()->to('/admin/prestasi')->with('success', 'Data Prestasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $prestasi = $this->prestasiModel->find($id);
        if (!$prestasi) {
            return redirect()->to('/admin/prestasi')->with('error', 'Data prestasi tidak ditemukan.');
        }

        $data = [
            'title'    => 'Edit Prestasi - STAI DDI Majene',
            'prestasi' => $prestasi,
        ];

        return view('admin/prestasi/edit', $data);
    }

    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $prestasi = $this->prestasiModel->find($id);
        if (!$prestasi) {
            return redirect()->to('/admin/prestasi')->with('error', 'Data prestasi tidak ditemukan.');
        }

        $dataUpdate = [
            'judul_prestasi'  => $this->request->getPost('judul_prestasi'),
            'nama_peraih'     => $this->request->getPost('nama_peraih'),
            'kategori_peraih' => $this->request->getPost('kategori_peraih') ?: 'Mahasiswa',
            'tingkat'         => $this->request->getPost('tingkat') ?: 'Provinsi',
            'peringkat'       => $this->request->getPost('peringkat'),
            'tahun'           => $this->request->getPost('tahun') ?: date('Y'),
            'deskripsi'       => $this->request->getPost('deskripsi'),
        ];

        $fileFoto = $this->request->getFile('foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/prestasi', $namaFoto);
            $dataUpdate['foto'] = $namaFoto;

            if (!empty($prestasi['foto']) && file_exists('uploads/prestasi/' . $prestasi['foto'])) {
                @unlink('uploads/prestasi/' . $prestasi['foto']);
            }
        }

        $this->prestasiModel->update($id, $dataUpdate);

        return redirect()->to('/admin/prestasi')->with('success', 'Data Prestasi berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $prestasi = $this->prestasiModel->find($id);
        if ($prestasi) {
            if (!empty($prestasi['foto']) && file_exists('uploads/prestasi/' . $prestasi['foto'])) {
                @unlink('uploads/prestasi/' . $prestasi['foto']);
            }
            $this->prestasiModel->delete($id);
        }

        return redirect()->to('/admin/prestasi')->with('success', 'Data Prestasi berhasil dihapus.');
    }
}
