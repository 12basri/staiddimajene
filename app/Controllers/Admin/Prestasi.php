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
            'title'        => 'Prestasi Siswa & Sekolah - SMK YPPP Wonomulyo',
            'prestasiList' => $this->prestasiModel->orderBy('tahun', 'DESC')->orderBy('id_prestasi', 'DESC')->findAll(),
        ];

        return view('admin/prestasi/index', $data);
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $dataSimpan = [
            'judul_prestasi' => $this->request->getPost('judul_prestasi'),
            'nama_peraih'    => $this->request->getPost('nama_peraih'),
            'tingkat'        => $this->request->getPost('tingkat') ?? 'Kabupaten',
            'peringkat'      => $this->request->getPost('peringkat'),
            'tahun'          => $this->request->getPost('tahun') ?: date('Y'),
            'deskripsi'      => $this->request->getPost('deskripsi'),
        ];

        $fileFoto = $this->request->getFile('foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/prestasi', $namaFoto);
            $dataSimpan['foto'] = $namaFoto;
        }

        $this->prestasiModel->insert($dataSimpan);

        return redirect()->to('/admin/prestasi')->with('success', 'Data prestasi berhasil ditambahkan.');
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
            'judul_prestasi' => $this->request->getPost('judul_prestasi'),
            'nama_peraih'    => $this->request->getPost('nama_peraih'),
            'tingkat'        => $this->request->getPost('tingkat') ?? 'Kabupaten',
            'peringkat'      => $this->request->getPost('peringkat'),
            'tahun'          => $this->request->getPost('tahun') ?: date('Y'),
            'deskripsi'      => $this->request->getPost('deskripsi'),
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

        return redirect()->to('/admin/prestasi')->with('success', 'Data prestasi berhasil diperbarui.');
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

        return redirect()->to('/admin/prestasi')->with('success', 'Data prestasi berhasil dihapus.');
    }
}
