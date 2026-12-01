<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MitraIndustriModel;

class MitraIndustri extends BaseController
{
    protected MitraIndustriModel $mitraModel;

    public function __construct()
    {
        $this->mitraModel = new MitraIndustriModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title'     => 'Mitra Industri & BKK - SMK YPPP Wonomulyo',
            'mitraList' => $this->mitraModel->orderBy('nama_perusahaan', 'ASC')->findAll(),
        ];

        return view('admin/mitra/index', $data);
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $dataSimpan = [
            'nama_perusahaan' => $this->request->getPost('nama_perusahaan'),
            'bidang_usaha'    => $this->request->getPost('bidang_usaha'),
            'jenis_kerjasama' => $this->request->getPost('jenis_kerjasama') ?? 'Prakerin & Rekrutmen',
            'alamat'          => $this->request->getPost('alamat'),
            'website'         => $this->request->getPost('website'),
            'tahun_mou'       => $this->request->getPost('tahun_mou') ?: date('Y'),
            'status'          => $this->request->getPost('status') ?? 'Aktif',
        ];

        $fileLogo = $this->request->getFile('logo');
        if ($fileLogo && $fileLogo->isValid() && !$fileLogo->hasMoved()) {
            $namaLogo = $fileLogo->getRandomName();
            $fileLogo->move('uploads/mitra', $namaLogo);
            $dataSimpan['logo'] = $namaLogo;
        }

        $this->mitraModel->insert($dataSimpan);

        return redirect()->to('/admin/mitra')->with('success', 'Data mitra industri berhasil ditambahkan.');
    }

    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $mitra = $this->mitraModel->find($id);
        if (!$mitra) {
            return redirect()->to('/admin/mitra')->with('error', 'Data mitra industri tidak ditemukan.');
        }

        $dataUpdate = [
            'nama_perusahaan' => $this->request->getPost('nama_perusahaan'),
            'bidang_usaha'    => $this->request->getPost('bidang_usaha'),
            'jenis_kerjasama' => $this->request->getPost('jenis_kerjasama') ?? 'Prakerin & Rekrutmen',
            'alamat'          => $this->request->getPost('alamat'),
            'website'         => $this->request->getPost('website'),
            'tahun_mou'       => $this->request->getPost('tahun_mou') ?: date('Y'),
            'status'          => $this->request->getPost('status') ?? 'Aktif',
        ];

        $fileLogo = $this->request->getFile('logo');
        if ($fileLogo && $fileLogo->isValid() && !$fileLogo->hasMoved()) {
            $namaLogo = $fileLogo->getRandomName();
            $fileLogo->move('uploads/mitra', $namaLogo);
            $dataUpdate['logo'] = $namaLogo;

            if (!empty($mitra['logo']) && file_exists('uploads/mitra/' . $mitra['logo'])) {
                @unlink('uploads/mitra/' . $mitra['logo']);
            }
        }

        $this->mitraModel->update($id, $dataUpdate);

        return redirect()->to('/admin/mitra')->with('success', 'Data mitra industri berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $mitra = $this->mitraModel->find($id);
        if ($mitra) {
            if (!empty($mitra['logo']) && file_exists('uploads/mitra/' . $mitra['logo'])) {
                @unlink('uploads/mitra/' . $mitra['logo']);
            }
            $this->mitraModel->delete($id);
        }

        return redirect()->to('/admin/mitra')->with('success', 'Data mitra industri berhasil dihapus.');
    }
}
