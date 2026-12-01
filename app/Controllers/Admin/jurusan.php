<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\JurusanModel;

class Jurusan extends BaseController
{
    protected JurusanModel $jurusanModel;

    public function __construct()
    {
        $this->jurusanModel = new JurusanModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title'       => 'Kompetensi Keahlian (Jurusan) - SMK YPPP Wonomulyo',
            'jurusanList' => $this->jurusanModel->orderBy('id_jurusan', 'ASC')->findAll(),
        ];

        return view('admin/jurusan/index', $data);
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $namaJurusan = $this->request->getPost('nama_jurusan');
        $slug        = url_title($namaJurusan, '-', true) . '-' . substr(uniqid(), -4);

        $dataSimpan = [
            'kode_jurusan'  => strtoupper($this->request->getPost('kode_jurusan')),
            'nama_jurusan'  => $namaJurusan,
            'slug'          => $slug,
            'ketua_jurusan' => $this->request->getPost('ketua_jurusan'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'prospek_kerja' => $this->request->getPost('prospek_kerja'),
            'icon'          => $this->request->getPost('icon'),
            'status'        => $this->request->getPost('status') ?? 'Aktif',
        ];

        $fileGambar = $this->request->getFile('gambar');
        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('uploads/jurusan', $namaGambar);
            $dataSimpan['gambar'] = $namaGambar;
        }

        $this->jurusanModel->insert($dataSimpan);

        return redirect()->to('/admin/jurusan')->with('success', 'Kompetensi keahlian berhasil ditambahkan.');
    }

    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $jurusan = $this->jurusanModel->find($id);
        if (!$jurusan) {
            return redirect()->to('/admin/jurusan')->with('error', 'Data jurusan tidak ditemukan.');
        }

        $namaJurusan = $this->request->getPost('nama_jurusan');
        $slug        = ($jurusan['nama_jurusan'] === $namaJurusan)
            ? $jurusan['slug']
            : url_title($namaJurusan, '-', true) . '-' . substr(uniqid(), -4);

        $dataUpdate = [
            'kode_jurusan'  => strtoupper($this->request->getPost('kode_jurusan')),
            'nama_jurusan'  => $namaJurusan,
            'slug'          => $slug,
            'ketua_jurusan' => $this->request->getPost('ketua_jurusan'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'prospek_kerja' => $this->request->getPost('prospek_kerja'),
            'icon'          => $this->request->getPost('icon'),
            'status'        => $this->request->getPost('status') ?? 'Aktif',
        ];

        $fileGambar = $this->request->getFile('gambar');
        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('uploads/jurusan', $namaGambar);
            $dataUpdate['gambar'] = $namaGambar;

            if (!empty($jurusan['gambar']) && file_exists('uploads/jurusan/' . $jurusan['gambar'])) {
                @unlink('uploads/jurusan/' . $jurusan['gambar']);
            }
        }

        $this->jurusanModel->update($id, $dataUpdate);

        return redirect()->to('/admin/jurusan')->with('success', 'Kompetensi keahlian berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $jurusan = $this->jurusanModel->find($id);
        if ($jurusan) {
            if (!empty($jurusan['gambar']) && file_exists('uploads/jurusan/' . $jurusan['gambar'])) {
                @unlink('uploads/jurusan/' . $jurusan['gambar']);
            }
            $this->jurusanModel->delete($id);
        }

        return redirect()->to('/admin/jurusan')->with('success', 'Kompetensi keahlian berhasil dihapus.');
    }
}
