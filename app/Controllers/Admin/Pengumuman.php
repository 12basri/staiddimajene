<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PengumumanModel;

class Pengumuman extends BaseController
{
    protected PengumumanModel $pengumumanModel;

    public function __construct()
    {
        $this->pengumumanModel = new PengumumanModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title'      => 'Pengumuman & Edaran Akademik - STAI DDI Majene',
            'pengumuman' => $this->pengumumanModel->orderBy('tanggal', 'DESC')->orderBy('id_pengumuman', 'DESC')->findAll(),
        ];

        return view('admin/pengumuman/index', $data);
    }

    public function tambah()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Tambah Pengumuman - STAI DDI Majene',
        ];

        return view('admin/pengumuman/tambah', $data);
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $judul = (string) $this->request->getPost('judul');
        $slug  = url_title($judul, '-', true) . '-' . time();

        $dataSimpan = [
            'judul'   => $judul,
            'slug'    => $slug,
            'isi'     => $this->request->getPost('isi'),
            'penulis' => $this->request->getPost('penulis') ?: (session()->get('nama_lengkap') ?? 'Bagian Akademik'),
            'tanggal' => $this->request->getPost('tanggal') ?: date('Y-m-d'),
            'status'  => $this->request->getPost('status') ?: 'Publish',
        ];

        $fileLampiran = $this->request->getFile('file_lampiran');
        if ($fileLampiran && $fileLampiran->isValid() && !$fileLampiran->hasMoved()) {
            $namaFile = $fileLampiran->getRandomName();
            $fileLampiran->move('uploads/pengumuman', $namaFile);
            $dataSimpan['file_lampiran'] = $namaFile;
        }

        $this->pengumumanModel->insert($dataSimpan);

        return redirect()->to('/admin/pengumuman')->with('success', 'Pengumuman berhasil diterbitkan.');
    }

    public function edit($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $pengumuman = $this->pengumumanModel->find($id);
        if (!$pengumuman) {
            return redirect()->to('/admin/pengumuman')->with('error', 'Data pengumuman tidak ditemukan.');
        }

        $data = [
            'title'      => 'Edit Pengumuman - STAI DDI Majene',
            'pengumuman' => $pengumuman,
        ];

        return view('admin/pengumuman/edit', $data);
    }

    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $pengumuman = $this->pengumumanModel->find($id);
        if (!$pengumuman) {
            return redirect()->to('/admin/pengumuman')->with('error', 'Data pengumuman tidak ditemukan.');
        }

        $judul = (string) $this->request->getPost('judul');
        $slug  = ($judul !== $pengumuman['judul']) ? url_title($judul, '-', true) . '-' . time() : $pengumuman['slug'];

        $dataUpdate = [
            'judul'   => $judul,
            'slug'    => $slug,
            'isi'     => $this->request->getPost('isi'),
            'penulis' => $this->request->getPost('penulis'),
            'tanggal' => $this->request->getPost('tanggal'),
            'status'  => $this->request->getPost('status') ?: 'Publish',
        ];

        $fileLampiran = $this->request->getFile('file_lampiran');
        if ($fileLampiran && $fileLampiran->isValid() && !$fileLampiran->hasMoved()) {
            $namaFile = $fileLampiran->getRandomName();
            $fileLampiran->move('uploads/pengumuman', $namaFile);
            $dataUpdate['file_lampiran'] = $namaFile;

            if (!empty($pengumuman['file_lampiran']) && file_exists('uploads/pengumuman/' . $pengumuman['file_lampiran'])) {
                @unlink('uploads/pengumuman/' . $pengumuman['file_lampiran']);
            }
        }

        $this->pengumumanModel->update($id, $dataUpdate);

        return redirect()->to('/admin/pengumuman')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $pengumuman = $this->pengumumanModel->find($id);
        if ($pengumuman) {
            if (!empty($pengumuman['file_lampiran']) && file_exists('uploads/pengumuman/' . $pengumuman['file_lampiran'])) {
                @unlink('uploads/pengumuman/' . $pengumuman['file_lampiran']);
            }
            $this->pengumumanModel->delete($id);
        }

        return redirect()->to('/admin/pengumuman')->with('success', 'Pengumuman berhasil dihapus.');
    }
}
