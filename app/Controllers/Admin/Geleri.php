<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GaleriModel;

class Galeri extends BaseController
{
    protected GaleriModel $galeriModel;

    public function __construct()
    {
        $this->galeriModel = new GaleriModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title'      => 'Galeri Foto & Video - SMK YPPP Wonomulyo',
            'galeriList' => $this->galeriModel->orderBy('tanggal', 'DESC')->orderBy('id_galeri', 'DESC')->findAll(),
        ];

        return view('admin/galeri/index', $data);
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $tipe = $this->request->getPost('tipe') ?? 'Foto';

        $dataSimpan = [
            'judul'      => $this->request->getPost('judul'),
            'kategori'   => $this->request->getPost('kategori') ?? 'Kegiatan Sekolah',
            'tipe'       => $tipe,
            'link_video' => ($tipe === 'Video') ? $this->request->getPost('link_video') : null,
            'keterangan' => $this->request->getPost('keterangan'),
            'tanggal'    => $this->request->getPost('tanggal') ?: date('Y-m-d'),
        ];

        $fileMedia = $this->request->getFile('file_media');
        if ($fileMedia && $fileMedia->isValid() && !$fileMedia->hasMoved()) {
            $namaFile = $fileMedia->getRandomName();
            $fileMedia->move('uploads/galeri', $namaFile);
            $dataSimpan['file_media'] = $namaFile;
        }

        $this->galeriModel->insert($dataSimpan);

        return redirect()->to('/admin/galeri')->with('success', 'Dokumentasi galeri berhasil ditambahkan.');
    }

    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $galeri = $this->galeriModel->find($id);
        if (!$galeri) {
            return redirect()->to('/admin/galeri')->with('error', 'Data galeri tidak ditemukan.');
        }

        $tipe = $this->request->getPost('tipe') ?? 'Foto';

        $dataUpdate = [
            'judul'      => $this->request->getPost('judul'),
            'kategori'   => $this->request->getPost('kategori') ?? 'Kegiatan Sekolah',
            'tipe'       => $tipe,
            'link_video' => ($tipe === 'Video') ? $this->request->getPost('link_video') : null,
            'keterangan' => $this->request->getPost('keterangan'),
            'tanggal'    => $this->request->getPost('tanggal') ?: $galeri['tanggal'],
        ];

        $fileMedia = $this->request->getFile('file_media');
        if ($fileMedia && $fileMedia->isValid() && !$fileMedia->hasMoved()) {
            $namaFile = $fileMedia->getRandomName();
            $fileMedia->move('uploads/galeri', $namaFile);
            $dataUpdate['file_media'] = $namaFile;

            if (!empty($galeri['file_media']) && file_exists('uploads/galeri/' . $galeri['file_media'])) {
                @unlink('uploads/galeri/' . $galeri['file_media']);
            }
        }

        $this->galeriModel->update($id, $dataUpdate);

        return redirect()->to('/admin/galeri')->with('success', 'Dokumentasi galeri berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $galeri = $this->galeriModel->find($id);
        if ($galeri) {
            if (!empty($galeri['file_media']) && file_exists('uploads/galeri/' . $galeri['file_media'])) {
                @unlink('uploads/galeri/' . $galeri['file_media']);
            }
            $this->galeriModel->delete($id);
        }

        return redirect()->to('/admin/galeri')->with('success', 'Dokumentasi galeri berhasil dihapus.');
    }
}
