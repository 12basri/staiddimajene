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

        return view('admin/slider/index', [
            'title'  => 'Slider Utama Beranda - STAI DDI Majene',
            'slider' => $this->sliderModel->orderBy('urutan', 'ASC')->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function tambah()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        return view('admin/slider/tambah', [
            'title' => 'Tambah Slider - STAI DDI Majene',
        ]);
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $file = $this->request->getFile('gambar');
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return redirect()->back()->withInput()->with('error', 'Gambar slider wajib diunggah.');
        }

        if (!in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return redirect()->back()->withInput()->with('error', 'Format gambar harus JPG, JPEG, PNG, atau WEBP.');
        }

        $uploadDir = FCPATH . 'uploads/slider';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $namaFile = $file->getRandomName();
        $file->move($uploadDir, $namaFile);

        $this->sliderModel->insert([
            'judul'     => $this->request->getPost('judul'),
            'deskripsi' => $this->request->getPost('deskripsi') ?: null,
            'gambar'    => $namaFile,
            'link'      => $this->request->getPost('link') ?: null,
            'urutan'    => (int) ($this->request->getPost('urutan') ?? 0),
            'status'    => $this->request->getPost('status') ?? 'aktif',
        ]);

        return redirect()->to('/admin/slider')->with('success', 'Slider berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $slider = $this->sliderModel->find($id);
        if (!$slider) {
            return redirect()->to('/admin/slider')->with('error', 'Data slider tidak ditemukan.');
        }

        return view('admin/slider/edit', [
            'title'  => 'Edit Slider - STAI DDI Majene',
            'slider' => $slider,
        ]);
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
            'deskripsi' => $this->request->getPost('deskripsi') ?: null,
            'link'      => $this->request->getPost('link') ?: null,
            'urutan'    => (int) ($this->request->getPost('urutan') ?? 0),
            'status'    => $this->request->getPost('status') ?? 'aktif',
        ];

        $file = $this->request->getFile('gambar');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            if (!in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'webp'], true)) {
                return redirect()->back()->withInput()->with('error', 'Format gambar harus JPG, JPEG, PNG, atau WEBP.');
            }

            $uploadDir = FCPATH . 'uploads/slider';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            $namaFile = $file->getRandomName();
            $file->move($uploadDir, $namaFile);
            $dataUpdate['gambar'] = $namaFile;

            if (!empty($slider['gambar'])) {
                if (is_file($uploadDir . '/' . $slider['gambar'])) {
                    @unlink($uploadDir . '/' . $slider['gambar']);
                }
                if (is_file(FCPATH . 'uploads/banner/' . $slider['gambar'])) {
                    @unlink(FCPATH . 'uploads/banner/' . $slider['gambar']);
                }
            }
        }

        $this->sliderModel->update($id, $dataUpdate);

        return redirect()->to('/admin/slider')->with('success', 'Slider berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $slider = $this->sliderModel->find($id);
        if ($slider) {
            if (!empty($slider['gambar'])) {
                $pathSlider = FCPATH . 'uploads/slider/' . $slider['gambar'];
                $pathBanner = FCPATH . 'uploads/banner/' . $slider['gambar'];
                if (is_file($pathSlider)) {
                    @unlink($pathSlider);
                }
                if (is_file($pathBanner)) {
                    @unlink($pathBanner);
                }
            }
            $this->sliderModel->delete($id);
        }

        return redirect()->to('/admin/slider')->with('success', 'Slider berhasil dihapus.');
    }
}
