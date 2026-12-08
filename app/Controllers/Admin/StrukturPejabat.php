<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\StrukturPejabatModel;

class StrukturPejabat extends BaseController
{
    protected StrukturPejabatModel $pejabatModel;

    public function __construct()
    {
        $this->pejabatModel = new StrukturPejabatModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title'   => 'Struktur Pejabat Kampus - STAI DDI Majene',
            'pejabat' => $this->pejabatModel->orderBy('urutan', 'ASC')->orderBy('id_pejabat', 'ASC')->findAll(),
        ];

        return view('admin/pejabat/index', $data);
    }

    public function tambah()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Tambah Pejabat Kampus - STAI DDI Majene',
        ];

        return view('admin/pejabat/tambah', $data);
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $dataSimpan = [
            'nidn_nip'       => $this->request->getPost('nidn_nip'),
            'nama_lengkap'   => $this->request->getPost('nama_lengkap'),
            'jabatan'        => $this->request->getPost('jabatan'),
            'kategori_level' => $this->request->getPost('kategori_level') ?: 'Pimpinan Utama',
            'periode'        => $this->request->getPost('periode') ?: '2024-2028',
            'facebook'       => $this->request->getPost('facebook'),
            'instagram'      => $this->request->getPost('instagram'),
            'linkedin'       => $this->request->getPost('linkedin'),
            'scholar_url'    => $this->request->getPost('scholar_url'),
            'email'          => $this->request->getPost('email'),
            'urutan'         => (int) ($this->request->getPost('urutan') ?: 1),
            'status'         => $this->request->getPost('status') ?: 'Aktif',
        ];

        $fileFoto = $this->request->getFile('foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $uploadPath = FCPATH . 'uploads/pejabat';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0775, true);
            }
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move($uploadPath, $namaFoto);
            $dataSimpan['foto'] = $namaFoto;
        }

        $this->pejabatModel->insert($dataSimpan);

        return redirect()->to('/admin/pejabat')->with('success', 'Data pejabat struktural berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $pejabat = $this->pejabatModel->find($id);
        if (!$pejabat) {
            return redirect()->to('/admin/pejabat')->with('error', 'Data pejabat tidak ditemukan.');
        }

        $data = [
            'title'   => 'Edit Pejabat Kampus - STAI DDI Majene',
            'pejabat' => $pejabat,
        ];

        return view('admin/pejabat/edit', $data);
    }

    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $pejabat = $this->pejabatModel->find($id);
        if (!$pejabat) {
            return redirect()->to('/admin/pejabat')->with('error', 'Data pejabat tidak ditemukan.');
        }

        $dataUpdate = [
            'nidn_nip'       => $this->request->getPost('nidn_nip'),
            'nama_lengkap'   => $this->request->getPost('nama_lengkap'),
            'jabatan'        => $this->request->getPost('jabatan'),
            'kategori_level' => $this->request->getPost('kategori_level') ?: 'Pimpinan Utama',
            'periode'        => $this->request->getPost('periode'),
            'facebook'       => $this->request->getPost('facebook'),
            'instagram'      => $this->request->getPost('instagram'),
            'linkedin'       => $this->request->getPost('linkedin'),
            'scholar_url'    => $this->request->getPost('scholar_url'),
            'email'          => $this->request->getPost('email'),
            'urutan'         => (int) ($this->request->getPost('urutan') ?: 1),
            'status'         => $this->request->getPost('status') ?: 'Aktif',
        ];

        $fileFoto = $this->request->getFile('foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $uploadPath = FCPATH . 'uploads/pejabat';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0775, true);
            }
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move($uploadPath, $namaFoto);
            $dataUpdate['foto'] = $namaFoto;

            if (!empty($pejabat['foto']) && file_exists($uploadPath . '/' . $pejabat['foto'])) {
                @unlink($uploadPath . '/' . $pejabat['foto']);
            }
        }

        $this->pejabatModel->update($id, $dataUpdate);

        return redirect()->to('/admin/pejabat')->with('success', 'Data pejabat struktural berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $pejabat = $this->pejabatModel->find($id);
        if ($pejabat) {
            $filePath = FCPATH . 'uploads/pejabat/' . $pejabat['foto'];
            if (!empty($pejabat['foto']) && file_exists($filePath)) {
                @unlink($filePath);
            }
            $this->pejabatModel->delete($id);
        }

        return redirect()->to('/admin/pejabat')->with('success', 'Data pejabat struktural berhasil dihapus.');
    }
}
