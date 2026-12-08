<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LembagaUnitModel;

class Lembaga extends BaseController
{
    protected LembagaUnitModel $lembagaModel;

    public function __construct()
    {
        $this->lembagaModel = new LembagaUnitModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title'   => 'Lembaga & Unit Pelaksana Teknis - STAI DDI Majene',
            'lembaga' => $this->lembagaModel->orderBy('urutan', 'ASC')->orderBy('id_lembaga', 'DESC')->findAll(),
        ];

        return view('admin/lembaga/index', $data);
    }

    public function tambah()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Tambah Lembaga / Unit - STAI DDI Majene',
        ];

        return view('admin/lembaga/tambah', $data);
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $nama = (string) $this->request->getPost('nama_lembaga');
        $slug = url_title($nama, '-', true) . '-' . rand(100, 999);

        $this->lembagaModel->insert([
            'jenis'             => $this->request->getPost('jenis') ?: 'Lembaga',
            'nama_lembaga'      => $nama,
            'slug'              => $slug,
            'ketua'             => $this->request->getPost('ketua'),
            'deskripsi_singkat' => $this->request->getPost('deskripsi_singkat'),
            'nomor_sk'          => $this->request->getPost('nomor_sk'),
            'periode'           => $this->request->getPost('periode'),
            'urutan'            => $this->request->getPost('urutan') ?: 1,
            'status'            => $this->request->getPost('status') ?: 'aktif',
        ]);

        return redirect()->to('/admin/profil/lembaga')->with('success', 'Data Lembaga / Unit berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $lembaga = $this->lembagaModel->find($id);
        if (!$lembaga) {
            return redirect()->to('/admin/profil/lembaga')->with('error', 'Data lembaga tidak ditemukan.');
        }

        $data = [
            'title'   => 'Edit Lembaga / Unit - STAI DDI Majene',
            'lembaga' => $lembaga,
        ];

        return view('admin/lembaga/edit', $data);
    }

    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $lembaga = $this->lembagaModel->find($id);
        if (!$lembaga) {
            return redirect()->to('/admin/profil/lembaga')->with('error', 'Data lembaga tidak ditemukan.');
        }

        $nama = (string) $this->request->getPost('nama_lembaga');
        $slug = ($nama !== $lembaga['nama_lembaga'])
            ? url_title($nama, '-', true) . '-' . rand(100, 999)
            : $lembaga['slug'];

        $this->lembagaModel->update($id, [
            'jenis'             => $this->request->getPost('jenis') ?: 'Lembaga',
            'nama_lembaga'      => $nama,
            'slug'              => $slug,
            'ketua'             => $this->request->getPost('ketua'),
            'deskripsi_singkat' => $this->request->getPost('deskripsi_singkat'),
            'nomor_sk'          => $this->request->getPost('nomor_sk'),
            'periode'           => $this->request->getPost('periode'),
            'urutan'            => $this->request->getPost('urutan') ?: 1,
            'status'            => $this->request->getPost('status') ?: 'aktif',
        ]);

        return redirect()->to('/admin/profil/lembaga')->with('success', 'Data Lembaga / Unit berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $this->lembagaModel->delete($id);

        return redirect()->to('/admin/profil/lembaga')->with('success', 'Data Lembaga / Unit berhasil dihapus.');
    }
}
