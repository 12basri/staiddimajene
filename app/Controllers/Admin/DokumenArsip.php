<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DokumenArsipModel;

class DokumenArsip extends BaseController
{
    protected DokumenArsipModel $dokumenModel;

    public function __construct()
    {
        $this->dokumenModel = new DokumenArsipModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title'   => 'Dokumen & Arsip Kampus - STAI DDI Majene',
            'dokumen' => $this->dokumenModel->orderBy('tanggal_upload', 'DESC')->orderBy('id_dokumen', 'DESC')->findAll(),
        ];

        return view('admin/dokumen/index', $data);
    }

    public function tambah()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Unggah Dokumen / Arsip - STAI DDI Majene',
        ];

        return view('admin/dokumen/tambah', $data);
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $file = $this->request->getFile('nama_file');
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return redirect()->back()->withInput()->with('error', 'Harap pilih file dokumen (PDF/DOCX/XLSX) terlebih dahulu.');
        }

        $uploadPath = FCPATH . 'uploads/dokumen';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0775, true);
        }

        $ukuranKb   = round($file->getSizeByUnit('kb'), 2) . ' KB';
        $ekstensi   = strtoupper($file->getClientExtension());
        $namaSimpan = $file->getRandomName();
        $file->move($uploadPath, $namaSimpan);

        $this->dokumenModel->insert([
            'judul'          => $this->request->getPost('judul'),
            'nomor_dokumen'  => $this->request->getPost('nomor_dokumen'),
            'kategori'       => $this->request->getPost('kategori') ?: 'Akademik',
            'nama_file'      => $namaSimpan,
            'ukuran_file'    => $ukuranKb,
            'tipe_file'      => $ekstensi,
            'tanggal_upload' => $this->request->getPost('tanggal_upload') ?: date('Y-m-d'),
            'akses'          => $this->request->getPost('akses') ?: 'Publik',
            'deskripsi'      => $this->request->getPost('deskripsi'),
        ]);

        return redirect()->to('/admin/dokumen')->with('success', 'Dokumen arsip berhasil diunggah.');
    }

    public function edit($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $dokumen = $this->dokumenModel->find($id);
        if (!$dokumen) {
            return redirect()->to('/admin/dokumen')->with('error', 'Data dokumen tidak ditemukan.');
        }

        $data = [
            'title'   => 'Edit Dokumen / Arsip - STAI DDI Majene',
            'dokumen' => $dokumen,
        ];

        return view('admin/dokumen/edit', $data);
    }

    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $dokumen = $this->dokumenModel->find($id);
        if (!$dokumen) {
            return redirect()->to('/admin/dokumen')->with('error', 'Data dokumen tidak ditemukan.');
        }

        $dataUpdate = [
            'judul'          => $this->request->getPost('judul'),
            'nomor_dokumen'  => $this->request->getPost('nomor_dokumen'),
            'kategori'       => $this->request->getPost('kategori') ?: 'Akademik',
            'tanggal_upload' => $this->request->getPost('tanggal_upload'),
            'akses'          => $this->request->getPost('akses') ?: 'Publik',
            'deskripsi'      => $this->request->getPost('deskripsi'),
        ];

        $file = $this->request->getFile('nama_file');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $uploadPath = FCPATH . 'uploads/dokumen';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0775, true);
            }

            $dataUpdate['ukuran_file'] = round($file->getSizeByUnit('kb'), 2) . ' KB';
            $dataUpdate['tipe_file']   = strtoupper($file->getClientExtension());

            $namaSimpan = $file->getRandomName();
            $file->move($uploadPath, $namaSimpan);
            $dataUpdate['nama_file'] = $namaSimpan;

            if (!empty($dokumen['nama_file']) && file_exists($uploadPath . '/' . $dokumen['nama_file'])) {
                @unlink($uploadPath . '/' . $dokumen['nama_file']);
            }
        }

        $this->dokumenModel->update($id, $dataUpdate);

        return redirect()->to('/admin/dokumen')->with('success', 'Dokumen arsip berhasil diperbarui.');
    }

    public function download($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $dokumen = $this->dokumenModel->find($id);
        if (!$dokumen || empty($dokumen['nama_file'])) {
            return redirect()->to('/admin/dokumen')->with('error', 'Data dokumen tidak ditemukan.');
        }

        $filePath = FCPATH . 'uploads/dokumen/' . $dokumen['nama_file'];
        if (!file_exists($filePath)) {
            return redirect()->to('/admin/dokumen')->with('error', 'File fisik tidak ditemukan di server.');
        }

        $ext          = pathinfo($dokumen['nama_file'], PATHINFO_EXTENSION);
        $downloadName = url_title($dokumen['judul'], '-', true) . '.' . $ext;

        return $this->response->download($filePath, null)->setFileName($downloadName);
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $dokumen = $this->dokumenModel->find($id);
        if ($dokumen) {
            $filePath = FCPATH . 'uploads/dokumen/' . $dokumen['nama_file'];
            if (!empty($dokumen['nama_file']) && file_exists($filePath)) {
                @unlink($filePath);
            }
            $this->dokumenModel->delete($id);
        }

        return redirect()->to('/admin/dokumen')->with('success', 'Dokumen arsip berhasil dihapus.');
    }
}
