<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GtkModel;

class Gtk extends BaseController
{
    protected GtkModel $gtkModel;

    public function __construct()
    {
        $this->gtkModel = new GtkModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title'   => 'Guru & Tenaga Kependidikan (GTK) - SMK YPPP Wonomulyo',
            'gtkList' => $this->gtkModel->orderBy('urutan', 'ASC')->orderBy('nama', 'ASC')->findAll(),
        ];

        return view('admin/profil/gtk', $data);
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $dataSimpan = [
            'nip_nuptk'           => $this->request->getPost('nip_nuptk'),
            'nama'                => $this->request->getPost('nama'),
            'kategori'            => $this->request->getPost('kategori'),
            'jabatan_mapel'       => $this->request->getPost('jabatan_mapel'),
            'pendidikan_terakhir' => $this->request->getPost('pendidikan_terakhir'),
            'urutan'              => $this->request->getPost('urutan') ?: 1,
            'status'              => $this->request->getPost('status') ?? 'Aktif',
        ];

        $fileFoto = $this->request->getFile('foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/gtk', $namaFoto);
            $dataSimpan['foto'] = $namaFoto;
        }

        $this->gtkModel->insert($dataSimpan);

        return redirect()->to('/admin/profil/gtk')->with('success', 'Data Guru / Staf berhasil ditambahkan.');
    }

    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $gtk = $this->gtkModel->find($id);
        if (!$gtk) {
            return redirect()->to('/admin/profil/gtk')->with('error', 'Data tidak ditemukan.');
        }

        $dataUpdate = [
            'nip_nuptk'           => $this->request->getPost('nip_nuptk'),
            'nama'                => $this->request->getPost('nama'),
            'kategori'            => $this->request->getPost('kategori'),
            'jabatan_mapel'       => $this->request->getPost('jabatan_mapel'),
            'pendidikan_terakhir' => $this->request->getPost('pendidikan_terakhir'),
            'urutan'              => $this->request->getPost('urutan') ?: 1,
            'status'              => $this->request->getPost('status') ?? 'Aktif',
        ];

        $fileFoto = $this->request->getFile('foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/gtk', $namaFoto);
            $dataUpdate['foto'] = $namaFoto;

            if (!empty($gtk['foto']) && file_exists('uploads/gtk/' . $gtk['foto'])) {
                @unlink('uploads/gtk/' . $gtk['foto']);
            }
        }

        $this->gtkModel->update($id, $dataUpdate);

        return redirect()->to('/admin/profil/gtk')->with('success', 'Data Guru / Staf berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $gtk = $this->gtkModel->find($id);
        if ($gtk) {
            if (!empty($gtk['foto']) && file_exists('uploads/gtk/' . $gtk['foto'])) {
                @unlink('uploads/gtk/' . $gtk['foto']);
            }
            $this->gtkModel->delete($id);
        }

        return redirect()->to('/admin/profil/gtk')->with('success', 'Data Guru / Staf berhasil dihapus.');
    }
}
