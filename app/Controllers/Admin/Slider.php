<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SliderModel;

class Slider extends BaseController
{
    protected SliderModel $sliderModel;

    public function __construct()
    {
        $this->sliderModel = new SliderModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title'      => 'Hero Slider Beranda - SMK YPPP Wonomulyo',
            'sliderList' => $this->sliderModel->orderBy('urutan', 'ASC')->orderBy('id', 'DESC')->findAll(),
        ];

        return view('admin/slider/index', $data);
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $dataSimpan = [
            'judul'     => $this->request->getPost('judul'),
            'deskripsi' => $this->request->getPost('deskripsi') ?? $this->request->getPost('subjudul'),
            'link'      => $this->request->getPost('link') ?? $this->request->getPost('link_tombol'),
            'urutan'    => (int) ($this->request->getPost('urutan') ?: 1),
            'status'    => strtolower($this->request->getPost('status') ?? 'aktif'),
        ];

        $fileGambar = $this->request->getFile('gambar');
        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move(FCPATH . 'uploads/slider', $namaGambar);
            $dataSimpan['gambar'] = $namaGambar;
        }

        $this->sliderModel->insert($dataSimpan);

        return redirect()->to('/admin/slider')->with('success', 'Hero slider baru berhasil ditambahkan.');
    }

    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $slider = $this->sliderModel->find($id);
        if (!$slider) {
            return redirect()->to('/admin/slider')->with('error', 'Data slider tidak ditemukan.');
        }

        $dataUpdate = [
            'judul'     => $this->request->getPost('judul'),
            'deskripsi' => $this->request->getPost('deskripsi') ?? $this->request->getPost('subjudul'),
            'link'      => $this->request->getPost('link') ?? $this->request->getPost('link_tombol'),
            'urutan'    => (int) ($this->request->getPost('urutan') ?: 1),
            'status'    => strtolower($this->request->getPost('status') ?? 'aktif'),
        ];

        $fileGambar = $this->request->getFile('gambar');
        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move(FCPATH . 'uploads/slider', $namaGambar);
            $dataUpdate['gambar'] = $namaGambar;

            if (!empty($slider['gambar']) && is_file(FCPATH . 'uploads/slider/' . $slider['gambar'])) {
                @unlink(FCPATH . 'uploads/slider/' . $slider['gambar']);
            }
        }

        $this->sliderModel->update($id, $dataUpdate);

        return redirect()->to('/admin/slider')->with('success', 'Hero slider berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $slider = $this->sliderModel->find($id);
        if ($slider) {
            if (!empty($slider['gambar']) && is_file(FCPATH . 'uploads/slider/' . $slider['gambar'])) {
                @unlink(FCPATH . 'uploads/slider/' . $slider['gambar']);
            }
            $this->sliderModel->delete($id);
        }

        return redirect()->to('/admin/slider')->with('success', 'Hero slider berhasil dihapus.');
    }
}
