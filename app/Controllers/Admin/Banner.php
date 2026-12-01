<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BannerModel;

class Banner extends BaseController
{
    protected BannerModel $bannerModel;

    public function __construct()
    {
        $this->bannerModel = new BannerModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title'      => 'Banner Informasi & Promosi - SMK YPPP Wonomulyo',
            'bannerList' => $this->bannerModel->orderBy('id', 'DESC')->findAll(),
        ];

        return view('admin/banner/index', $data);
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $dataSimpan = [
            'judul'      => $this->request->getPost('judul'),
            'posisi'     => $this->request->getPost('posisi') ?? 'Beranda',
            'link'       => $this->request->getPost('link'),
            'keterangan' => $this->request->getPost('keterangan'),
            'status'     => $this->request->getPost('status') ?? 'Aktif',
        ];

        $fileGambar = $this->request->getFile('gambar');
        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('uploads/banner', $namaGambar);
            $dataSimpan['gambar'] = $namaGambar;
        }

        $this->bannerModel->insert($dataSimpan);

        return redirect()->to('/admin/banner')->with('success', 'Banner baru berhasil ditambahkan.');
    }

    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $banner = $this->bannerModel->find($id);
        if (!$banner) {
            return redirect()->to('/admin/banner')->with('error', 'Data banner tidak ditemukan.');
        }

        $dataUpdate = [
            'judul'      => $this->request->getPost('judul'),
            'posisi'     => $this->request->getPost('posisi') ?? 'Beranda',
            'link'       => $this->request->getPost('link'),
            'keterangan' => $this->request->getPost('keterangan'),
            'status'     => $this->request->getPost('status') ?? 'Aktif',
        ];

        $fileGambar = $this->request->getFile('gambar');
        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('uploads/banner', $namaGambar);
            $dataUpdate['gambar'] = $namaGambar;

            if (!empty($banner['gambar']) && file_exists('uploads/banner/' . $banner['gambar'])) {
                @unlink('uploads/banner/' . $banner['gambar']);
            }
        }

        $this->bannerModel->update($id, $dataUpdate);

        return redirect()->to('/admin/banner')->with('success', 'Banner berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $banner = $this->bannerModel->find($id);
        if ($banner) {
            if (!empty($banner['gambar']) && file_exists('uploads/banner/' . $banner['gambar'])) {
                @unlink('uploads/banner/' . $banner['gambar']);
            }
            $this->bannerModel->delete($id);
        }

        return redirect()->to('/admin/banner')->with('success', 'Banner berhasil dihapus.');
    }
}