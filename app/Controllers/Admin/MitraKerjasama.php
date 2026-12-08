<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MitraKerjasamaModel;

class MitraKerjasama extends BaseController
{
    protected MitraKerjasamaModel $mitraModel;

    public function __construct()
    {
        $this->mitraModel = new MitraKerjasamaModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Mitra Kerjasama (MoU/MoA) - STAI DDI Majene',
            'mitra' => $this->mitraModel->orderBy('id_mitra', 'DESC')->findAll(),
        ];

        return view('admin/mitra/index', $data);
    }

    public function tambah()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Tambah Mitra Kerjasama - STAI DDI Majene',
        ];

        return view('admin/mitra/tambah', $data);
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $dataSimpan = [
            'nama_instansi'    => $this->request->getPost('nama_instansi'),
            'bidang_instansi'  => $this->request->getPost('bidang_instansi'),
            'kota'             => $this->request->getPost('kota'),
            'bentuk_kerjasama' => $this->request->getPost('bentuk_kerjasama'),
            'website'          => $this->request->getPost('website'),
        ];

        $fileLogo = $this->request->getFile('logo');
        if ($fileLogo && $fileLogo->isValid() && !$fileLogo->hasMoved()) {
            $namaLogo = $fileLogo->getRandomName();
            $fileLogo->move('uploads/mitra', $namaLogo);
            $dataSimpan['logo'] = $namaLogo;
        }

        $this->mitraModel->insert($dataSimpan);

        return redirect()->to('/admin/mitra')->with('success', 'Data Mitra Kerjasama berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $mitra = $this->mitraModel->find($id);
        if (!$mitra) {
            return redirect()->to('/admin/mitra')->with('error', 'Data mitra tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Mitra Kerjasama - STAI DDI Majene',
            'mitra' => $mitra,
        ];

        return view('admin/mitra/edit', $data);
    }

    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $mitra = $this->mitraModel->find($id);
        if (!$mitra) {
            return redirect()->to('/admin/mitra')->with('error', 'Data mitra tidak ditemukan.');
        }

        $dataUpdate = [
            'nama_instansi'    => $this->request->getPost('nama_instansi'),
            'bidang_instansi'  => $this->request->getPost('bidang_instansi'),
            'kota'             => $this->request->getPost('kota'),
            'bentuk_kerjasama' => $this->request->getPost('bentuk_kerjasama'),
            'website'          => $this->request->getPost('website'),
        ];

        $fileLogo = $this->request->getFile('logo');
        if ($fileLogo && $fileLogo->isValid() && !$fileLogo->hasMoved()) {
            $namaLogo = $fileLogo->getRandomName();
            $fileLogo->move('uploads/mitra', $namaLogo);
            $dataUpdate['logo'] = $namaLogo;

            if (!empty($mitra['logo']) && file_exists('uploads/mitra/' . $mitra['logo'])) {
                @unlink('uploads/mitra/' . $mitra['logo']);
            }
        }

        $this->mitraModel->update($id, $dataUpdate);

        return redirect()->to('/admin/mitra')->with('success', 'Data Mitra Kerjasama berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $mitra = $this->mitraModel->find($id);
        if ($mitra) {
            if (!empty($mitra['logo']) && file_exists('uploads/mitra/' . $mitra['logo'])) {
                @unlink('uploads/mitra/' . $mitra['logo']);
            }
            $this->mitraModel->delete($id);
        }

        return redirect()->to('/admin/mitra')->with('success', 'Data Mitra Kerjasama berhasil dihapus.');
    }
}
