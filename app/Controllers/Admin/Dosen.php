<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DosenTendikModel;

class Dosen extends BaseController
{
    protected DosenTendikModel $dosenModel;

    public function __construct()
    {
        $this->dosenModel = new DosenTendikModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Data Dosen & Tendik - STAI DDI Majene',
            'dosen' => $this->dosenModel->orderBy('urutan', 'ASC')->orderBy('id_pegawai', 'DESC')->findAll(),
        ];

        return view('admin/dosen/index', $data); // Diubah dari 'admin/profil/dosen/index'
    }

    public function tambah()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Tambah Dosen / Tendik - STAI DDI Majene',
        ];

        return view('admin/dosen/tambah', $data); // Diubah dari 'admin/profil/dosen/tambah'
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $dataSimpan = [
            'nidn_nuptk'          => $this->request->getPost('nidn_nuptk'),
            'nama'                => $this->request->getPost('nama'),
            'kategori'            => $this->request->getPost('kategori'),
            'jabatan_homebase'    => $this->request->getPost('jabatan_homebase'),
            'pendidikan_terakhir' => $this->request->getPost('pendidikan_terakhir'),
            'urutan'              => $this->request->getPost('urutan') ?: 1,
            'status'              => $this->request->getPost('status') ?: 'Aktif',
        ];

        $fileFoto = $this->request->getFile('foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/dosen', $namaFoto);
            $dataSimpan['foto'] = $namaFoto;
        }

        $this->dosenModel->insert($dataSimpan);

        return redirect()->to('/admin/profil/dosen')->with('success', 'Data Dosen / Tendik berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $pegawai = $this->dosenModel->find($id);
        if (!$pegawai) {
            return redirect()->to('/admin/profil/dosen')->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'title'   => 'Edit Dosen / Tendik - STAI DDI Majene',
            'pegawai' => $pegawai,
        ];

        return view('admin/dosen/edit', $data); // Diubah dari 'admin/profil/dosen/edit'
    }

    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $pegawai = $this->dosenModel->find($id);
        if (!$pegawai) {
            return redirect()->to('/admin/profil/dosen')->with('error', 'Data tidak ditemukan.');
        }

        $dataUpdate = [
            'nidn_nuptk'          => $this->request->getPost('nidn_nuptk'),
            'nama'                => $this->request->getPost('nama'),
            'kategori'            => $this->request->getPost('kategori'),
            'jabatan_homebase'    => $this->request->getPost('jabatan_homebase'),
            'pendidikan_terakhir' => $this->request->getPost('pendidikan_terakhir'),
            'urutan'              => $this->request->getPost('urutan') ?: 1,
            'status'              => $this->request->getPost('status') ?: 'Aktif',
        ];

        $fileFoto = $this->request->getFile('foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/dosen', $namaFoto);
            $dataUpdate['foto'] = $namaFoto;

            if (!empty($pegawai['foto']) && file_exists('uploads/dosen/' . $pegawai['foto'])) {
                @unlink('uploads/dosen/' . $pegawai['foto']);
            }
        }

        $this->dosenModel->update($id, $dataUpdate);

        return redirect()->to('/admin/profil/dosen')->with('success', 'Data Dosen / Tendik berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $pegawai = $this->dosenModel->find($id);
        if ($pegawai) {
            if (!empty($pegawai['foto']) && file_exists('uploads/dosen/' . $pegawai['foto'])) {
                @unlink('uploads/dosen/' . $pegawai['foto']);
            }
            $this->dosenModel->delete($id);
        }

        return redirect()->to('/admin/profil/dosen')->with('success', 'Data Dosen / Tendik berhasil dihapus.');
    }
}
