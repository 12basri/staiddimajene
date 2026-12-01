<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\FasilitasModel;

class Fasilitas extends BaseController
{
    protected FasilitasModel $fasilitasModel;

    public function __construct()
    {
        $this->fasilitasModel = new FasilitasModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title'         => 'Sarana & Prasarana - SMK YPPP Wonomulyo',
            'fasilitasList' => $this->fasilitasModel->orderBy('id_fasilitas', 'DESC')->findAll(),
        ];

        return view('admin/profil/fasilitas', $data);
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $dataSimpan = [
            'nama_fasilitas' => $this->request->getPost('nama_fasilitas'),
            'kategori'       => $this->request->getPost('kategori') ?? 'Lainnya',
            'jumlah'         => $this->request->getPost('jumlah') ?: 1,
            'kondisi'        => $this->request->getPost('kondisi') ?? 'Baik',
            'deskripsi'      => $this->request->getPost('deskripsi'),
        ];

        $fileFoto = $this->request->getFile('foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/fasilitas', $namaFoto);
            $dataSimpan['foto'] = $namaFoto;
        }

        $this->fasilitasModel->insert($dataSimpan);

        return redirect()->to('/admin/profil/fasilitas')->with('success', 'Data sarana & prasarana berhasil ditambahkan.');
    }

    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $fasilitas = $this->fasilitasModel->find($id);
        if (!$fasilitas) {
            return redirect()->to('/admin/profil/fasilitas')->with('error', 'Data fasilitas tidak ditemukan.');
        }

        $dataUpdate = [
            'nama_fasilitas' => $this->request->getPost('nama_fasilitas'),
            'kategori'       => $this->request->getPost('kategori') ?? 'Lainnya',
            'jumlah'         => $this->request->getPost('jumlah') ?: 1,
            'kondisi'        => $this->request->getPost('kondisi') ?? 'Baik',
            'deskripsi'      => $this->request->getPost('deskripsi'),
        ];

        $fileFoto = $this->request->getFile('foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/fasilitas', $namaFoto);
            $dataUpdate['foto'] = $namaFoto;

            if (!empty($fasilitas['foto']) && file_exists('uploads/fasilitas/' . $fasilitas['foto'])) {
                @unlink('uploads/fasilitas/' . $fasilitas['foto']);
            }
        }

        $this->fasilitasModel->update($id, $dataUpdate);

        return redirect()->to('/admin/profil/fasilitas')->with('success', 'Data sarana & prasarana berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $fasilitas = $this->fasilitasModel->find($id);
        if ($fasilitas) {
            if (!empty($fasilitas['foto']) && file_exists('uploads/fasilitas/' . $fasilitas['foto'])) {
                @unlink('uploads/fasilitas/' . $fasilitas['foto']);
            }
            $this->fasilitasModel->delete($id);
        }

        return redirect()->to('/admin/profil/fasilitas')->with('success', 'Data sarana & prasarana berhasil dihapus.');
    }
}
