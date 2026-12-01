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
            'title'       => 'Dokumen & Arsip Sekolah - SMK YPPP Wonomulyo',
            'dokumenList' => $this->dokumenModel->orderBy('id_dokumen', 'DESC')->findAll(),
        ];

        return view('admin/dokumen_arsip/index', $data);
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $dataSimpan = [
            'judul'      => $this->request->getPost('judul'),
            'kategori'   => $this->request->getPost('kategori') ?? 'Dokumen Umum',
            'keterangan' => $this->request->getPost('keterangan'),
            'status'     => $this->request->getPost('status') ?? 'Publik',
        ];

        $fileDok = $this->request->getFile('file_dokumen');
        if ($fileDok && $fileDok->isValid() && !$fileDok->hasMoved()) {
            $namaFile = $fileDok->getRandomName();
            $fileDok->move('uploads/dokumen', $namaFile);
            $dataSimpan['file_dokumen'] = $namaFile;
        }

        $this->dokumenModel->insert($dataSimpan);

        return redirect()->to('/admin/dokumen_arsip')->with('success', 'Dokumen berhasil diunggah.');
    }

    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $dokumen = $this->dokumenModel->find($id);
        if (!$dokumen) {
            return redirect()->to('/admin/dokumen_arsip')->with('error', 'Data dokumen tidak ditemukan.');
        }

        $dataUpdate = [
            'judul'      => $this->request->getPost('judul'),
            'kategori'   => $this->request->getPost('kategori') ?? 'Dokumen Umum',
            'keterangan' => $this->request->getPost('keterangan'),
            'status'     => $this->request->getPost('status') ?? 'Publik',
        ];

        $fileDok = $this->request->getFile('file_dokumen');
        if ($fileDok && $fileDok->isValid() && !$fileDok->hasMoved()) {
            $namaFile = $fileDok->getRandomName();
            $fileDok->move('uploads/dokumen', $namaFile);
            $dataUpdate['file_dokumen'] = $namaFile;

            if (!empty($dokumen['file_dokumen']) && file_exists('uploads/dokumen/' . $dokumen['file_dokumen'])) {
                @unlink('uploads/dokumen/' . $dokumen['file_dokumen']);
            }
        }

        $this->dokumenModel->update($id, $dataUpdate);

        return redirect()->to('/admin/dokumen_arsip')->with('success', 'Data dokumen berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $dokumen = $this->dokumenModel->find($id);
        if ($dokumen) {
            if (!empty($dokumen['file_dokumen']) && file_exists('uploads/dokumen/' . $dokumen['file_dokumen'])) {
                @unlink('uploads/dokumen/' . $dokumen['file_dokumen']);
            }
            $this->dokumenModel->delete($id);
        }

        return redirect()->to('/admin/dokumen_arsip')->with('success', 'Dokumen berhasil dihapus.');
    }
}
