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

        $db     = \Config\Database::connect();
        $fields = $db->getFieldNames('banner');
        $pk     = in_array('id', $fields, true) ? 'id' : (in_array('id_banner', $fields, true) ? 'id_banner' : $fields[0]);

        $query = $db->table('banner');
        if (in_array('urutan', $fields, true)) {
            $query->orderBy('urutan', 'ASC');
        }
        $query->orderBy($pk, 'DESC');

        return view('admin/banner/index', [
            'title'  => 'Banner Informasi - STAI DDI Majene',
            'banner' => $query->get()->getResultArray(),
        ]);
    }

    public function tambah()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        return view('admin/banner/tambah', [
            'title' => 'Tambah Banner - STAI DDI Majene',
        ]);
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $file = $this->request->getFile('gambar');
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return redirect()->back()->withInput()->with('error', 'Gambar banner wajib diunggah.');
        }

        if (!in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return redirect()->back()->withInput()->with('error', 'Format gambar harus JPG, JPEG, PNG, atau WEBP.');
        }

        $uploadDir = FCPATH . 'uploads/banner';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $namaFile = $file->getRandomName();
        $file->move($uploadDir, $namaFile);

        $db     = \Config\Database::connect();
        $fields = $db->getFieldNames('banner');

        $kandidatData = [
            'judul'     => $this->request->getPost('judul'),
            'subjudul'  => $this->request->getPost('subjudul') ?: null,
            'deskripsi' => $this->request->getPost('subjudul') ?: null,
            'gambar'    => $namaFile,
            'link'      => $this->request->getPost('link') ?: null,
            'posisi'    => $this->request->getPost('posisi') ?? 'tengah',
            'urutan'    => (int) ($this->request->getPost('urutan') ?? 0),
            'status'    => $this->request->getPost('status') ?? 'aktif',
        ];

        // Hanya simpan kolom yang benar-benar ada di tabel `banner`
        $dataSimpan = [];
        foreach ($kandidatData as $kolom => $nilai) {
            if (in_array($kolom, $fields, true)) {
                $dataSimpan[$kolom] = $nilai;
            }
        }

        $db->table('banner')->insert($dataSimpan);

        return redirect()->to('/admin/banner')->with('success', 'Banner berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $db     = \Config\Database::connect();
        $fields = $db->getFieldNames('banner');
        $pk     = in_array('id', $fields, true) ? 'id' : (in_array('id_banner', $fields, true) ? 'id_banner' : $fields[0]);

        $banner = $db->table('banner')->where($pk, $id)->get()->getRowArray();
        if (!$banner) {
            return redirect()->to('/admin/banner')->with('error', 'Data banner tidak ditemukan.');
        }

        return view('admin/banner/edit', [
            'title'  => 'Edit Banner - STAI DDI Majene',
            'banner' => $banner,
        ]);
    }

    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $db     = \Config\Database::connect();
        $fields = $db->getFieldNames('banner');
        $pk     = in_array('id', $fields, true) ? 'id' : (in_array('id_banner', $fields, true) ? 'id_banner' : $fields[0]);

        $banner = $db->table('banner')->where($pk, $id)->get()->getRowArray();
        if (!$banner) {
            return redirect()->to('/admin/banner')->with('error', 'Data banner tidak ditemukan.');
        }

        $kandidatData = [
            'judul'     => $this->request->getPost('judul'),
            'subjudul'  => $this->request->getPost('subjudul') ?: null,
            'deskripsi' => $this->request->getPost('subjudul') ?: null,
            'link'      => $this->request->getPost('link') ?: null,
            'posisi'    => $this->request->getPost('posisi') ?? 'tengah',
            'urutan'    => (int) ($this->request->getPost('urutan') ?? 0),
            'status'    => $this->request->getPost('status') ?? 'aktif',
        ];

        $file = $this->request->getFile('gambar');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            if (!in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'webp'], true)) {
                return redirect()->back()->withInput()->with('error', 'Format gambar harus JPG, JPEG, PNG, atau WEBP.');
            }

            $uploadDir = FCPATH . 'uploads/banner';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            $namaFile = $file->getRandomName();
            $file->move($uploadDir, $namaFile);
            $kandidatData['gambar'] = $namaFile;

            if (!empty($banner['gambar']) && is_file($uploadDir . '/' . $banner['gambar'])) {
                @unlink($uploadDir . '/' . $banner['gambar']);
            }
        }

        $dataUpdate = [];
        foreach ($kandidatData as $kolom => $nilai) {
            if (in_array($kolom, $fields, true)) {
                $dataUpdate[$kolom] = $nilai;
            }
        }

        $db->table('banner')->where($pk, $id)->update($dataUpdate);

        return redirect()->to('/admin/banner')->with('success', 'Banner berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $db     = \Config\Database::connect();
        $fields = $db->getFieldNames('banner');
        $pk     = in_array('id', $fields, true) ? 'id' : (in_array('id_banner', $fields, true) ? 'id_banner' : $fields[0]);

        $banner = $db->table('banner')->where($pk, $id)->get()->getRowArray();
        if ($banner) {
            $pathFile = FCPATH . 'uploads/banner/' . ($banner['gambar'] ?? '');
            if (!empty($banner['gambar']) && is_file($pathFile)) {
                @unlink($pathFile);
            }
            $db->table('banner')->where($pk, $id)->delete();
        }

        return redirect()->to('/admin/banner')->with('success', 'Banner berhasil dihapus.');
    }
}
