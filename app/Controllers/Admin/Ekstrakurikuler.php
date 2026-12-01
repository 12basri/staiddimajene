<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EkstrakurikulerModel;

class Ekstrakurikuler extends BaseController
{
    protected EkstrakurikulerModel $ekskulModel;

    public function __construct()
    {
        $this->ekskulModel = new EkstrakurikulerModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title'      => 'Ekstrakurikuler - SMK YPPP Wonomulyo',
            'ekskulList' => $this->ekskulModel->orderBy('nama_ekskul', 'ASC')->findAll(),
        ];

        return view('admin/ekskul/index', $data);
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $dataSimpan = [
            'nama_ekskul'    => $this->request->getPost('nama_ekskul'),
            'pembina'        => $this->request->getPost('pembina'),
            'jadwal_latihan' => $this->request->getPost('jadwal_latihan'),
            'deskripsi'      => $this->request->getPost('deskripsi'),
            'status'         => $this->request->getPost('status') ?? 'Aktif',
        ];

        $fileFoto = $this->request->getFile('foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/ekskul', $namaFoto);
            $dataSimpan['foto'] = $namaFoto;
        }

        $this->ekskulModel->insert($dataSimpan);

        return redirect()->to('/admin/ekskul')->with('success', 'Data ekstrakurikuler berhasil ditambahkan.');
    }

    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $ekskul = $this->ekskulModel->find($id);
        if (!$ekskul) {
            return redirect()->to('/admin/ekskul')->with('error', 'Data ekstrakurikuler tidak ditemukan.');
        }

        $dataUpdate = [
            'nama_ekskul'    => $this->request->getPost('nama_ekskul'),
            'pembina'        => $this->request->getPost('pembina'),
            'jadwal_latihan' => $this->request->getPost('jadwal_latihan'),
            'deskripsi'      => $this->request->getPost('deskripsi'),
            'status'         => $this->request->getPost('status') ?? 'Aktif',
        ];

        $fileFoto = $this->request->getFile('foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/ekskul', $namaFoto);
            $dataUpdate['foto'] = $namaFoto;

            if (!empty($ekskul['foto']) && file_exists('uploads/ekskul/' . $ekskul['foto'])) {
                @unlink('uploads/ekskul/' . $ekskul['foto']);
            }
        }

        $this->ekskulModel->update($id, $dataUpdate);

        return redirect()->to('/admin/ekskul')->with('success', 'Data ekstrakurikuler berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $ekskul = $this->ekskulModel->find($id);
        if ($ekskul) {
            if (!empty($ekskul['foto']) && file_exists('uploads/ekskul/' . $ekskul['foto'])) {
                @unlink('uploads/ekskul/' . $ekskul['foto']);
            }
            $this->ekskulModel->delete($id);
        }

        return redirect()->to('/admin/ekskul')->with('success', 'Data ekstrakurikuler berhasil dihapus.');
    }
}
