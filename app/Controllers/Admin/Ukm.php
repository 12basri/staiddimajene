<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UkmOrganisasiModel;

class Ukm extends BaseController
{
    protected UkmOrganisasiModel $ukmModel;

    public function __construct()
    {
        $this->ukmModel = new UkmOrganisasiModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Data UKM & Organisasi Mahasiswa - STAI DDI Majene',
            'ukm'   => $this->ukmModel->orderBy('id_ukm', 'ASC')->findAll(),
        ];

        return view('admin/ukm/index', $data);
    }

    public function tambah()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Tambah UKM / Organisasi Mahasiswa - STAI DDI Majene',
        ];

        return view('admin/ukm/tambah', $data);
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $dataSimpan = [
            'nama_ukm'   => $this->request->getPost('nama_ukm'),
            'kategori'   => $this->request->getPost('kategori') ?: 'Unit Kegiatan Mahasiswa',
            'pembina'    => $this->request->getPost('pembina'),
            'ketua_umum' => $this->request->getPost('ketua_umum'),
            'deskripsi'  => $this->request->getPost('deskripsi'),
            'status'     => $this->request->getPost('status') ?: 'Aktif',
        ];

        $fileFoto = $this->request->getFile('foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/ukm', $namaFoto);
            $dataSimpan['foto'] = $namaFoto;
        }

        $this->ukmModel->insert($dataSimpan);

        return redirect()->to('/admin/ukm')->with('success', 'Data UKM / Organisasi Mahasiswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $ukm = $this->ukmModel->find($id);
        if (!$ukm) {
            return redirect()->to('/admin/ukm')->with('error', 'Data UKM / Organisasi tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit UKM / Organisasi Mahasiswa - STAI DDI Majene',
            'ukm'   => $ukm,
        ];

        return view('admin/ukm/edit', $data);
    }

    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $ukm = $this->ukmModel->find($id);
        if (!$ukm) {
            return redirect()->to('/admin/ukm')->with('error', 'Data UKM / Organisasi tidak ditemukan.');
        }

        $dataUpdate = [
            'nama_ukm'   => $this->request->getPost('nama_ukm'),
            'kategori'   => $this->request->getPost('kategori') ?: 'Unit Kegiatan Mahasiswa',
            'pembina'    => $this->request->getPost('pembina'),
            'ketua_umum' => $this->request->getPost('ketua_umum'),
            'deskripsi'  => $this->request->getPost('deskripsi'),
            'status'     => $this->request->getPost('status') ?: 'Aktif',
        ];

        $fileFoto = $this->request->getFile('foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/ukm', $namaFoto);
            $dataUpdate['foto'] = $namaFoto;

            if (!empty($ukm['foto']) && file_exists('uploads/ukm/' . $ukm['foto'])) {
                @unlink('uploads/ukm/' . $ukm['foto']);
            }
        }

        $this->ukmModel->update($id, $dataUpdate);

        return redirect()->to('/admin/ukm')->with('success', 'Data UKM / Organisasi Mahasiswa berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $ukm = $this->ukmModel->find($id);
        if ($ukm) {
            if (!empty($ukm['foto']) && file_exists('uploads/ukm/' . $ukm['foto'])) {
                @unlink('uploads/ukm/' . $ukm['foto']);
            }
            $this->ukmModel->delete($id);
        }

        return redirect()->to('/admin/ukm')->with('success', 'Data UKM / Organisasi Mahasiswa berhasil dihapus.');
    }
}
