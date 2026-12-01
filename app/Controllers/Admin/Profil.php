<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProfilSekolahModel;
use App\Models\VisiMisiModel;

class Profil extends BaseController
{
    protected ProfilSekolahModel $profilModel;
    protected VisiMisiModel $visiMisiModel;

    public function __construct()
    {
        $this->profilModel   = new ProfilSekolahModel();
        $this->visiMisiModel = new VisiMisiModel();
    }

    // ==========================================
    // IDENTITAS & SAMBUTAN KEPALA SEKOLAH
    // ==========================================

    public function identitas()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $profil = $this->profilModel->first();

        // Jika data belum ada di tabel profil_sekolah, buat baris default
        if (!$profil) {
            $this->profilModel->insert([
                'nama_sekolah'   => 'SMK YPPP Wonomulyo',
                'akreditasi'     => 'A',
                'kecamatan'      => 'Wonomulyo',
                'kabupaten_kota' => 'Kab. Polewali Mandar',
                'provinsi'       => 'Sulawesi Barat',
            ]);
            $profil = $this->profilModel->first();
        }

        $data = [
            'title'  => 'Identitas & Sambutan Sekolah - SMK YPPP Wonomulyo',
            'profil' => $profil,
        ];

        return view('admin/profil/identitas', $data);
    }

    public function updateIdentitas()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $profil = $this->profilModel->first();
        $id     = $profil['id_profil'] ?? 1;

        $dataUpdate = [
            'npsn'            => $this->request->getPost('npsn'),
            'nama_sekolah'    => $this->request->getPost('nama_sekolah'),
            'akreditasi'      => $this->request->getPost('akreditasi'),
            'kepala_sekolah'  => $this->request->getPost('kepala_sekolah'),
            'sambutan_kepsek' => $this->request->getPost('sambutan_kepsek'),
            'sejarah'         => $this->request->getPost('sejarah'),
            'alamat'          => $this->request->getPost('alamat'),
            'kecamatan'       => $this->request->getPost('kecamatan'),
            'kabupaten_kota'  => $this->request->getPost('kabupaten_kota'),
            'provinsi'        => $this->request->getPost('provinsi'),
            'telepon'         => $this->request->getPost('telepon'),
            'email'           => $this->request->getPost('email'),
            'website'         => $this->request->getPost('website'),
            'maps'            => $this->request->getPost('maps'),
        ];

        // Upload Logo Sekolah (jika ada file baru)
        $fileLogo = $this->request->getFile('logo');
        if ($fileLogo && $fileLogo->isValid() && !$fileLogo->hasMoved()) {
            $namaLogo = $fileLogo->getRandomName();
            $fileLogo->move('uploads/profil', $namaLogo);
            $dataUpdate['logo'] = $namaLogo;

            if (!empty($profil['logo']) && file_exists('uploads/profil/' . $profil['logo'])) {
                @unlink('uploads/profil/' . $profil['logo']);
            }
        }

        // Upload Foto Kepala Sekolah (jika ada file baru)
        $fileKepsek = $this->request->getFile('foto_kepsek');
        if ($fileKepsek && $fileKepsek->isValid() && !$fileKepsek->hasMoved()) {
            $namaKepsek = $fileKepsek->getRandomName();
            $fileKepsek->move('uploads/profil', $namaKepsek);
            $dataUpdate['foto_kepsek'] = $namaKepsek;

            if (!empty($profil['foto_kepsek']) && file_exists('uploads/profil/' . $profil['foto_kepsek'])) {
                @unlink('uploads/profil/' . $profil['foto_kepsek']);
            }
        }

        $this->profilModel->update($id, $dataUpdate);

        return redirect()->to('/admin/profil/identitas')->with('success', 'Identitas dan profil sekolah berhasil diperbarui.');
    }

    // ==========================================
    // VISI, MISI & TUJUAN
    // ==========================================

    public function visiMisi()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $visiMisi = $this->visiMisiModel->orderBy('id_visi', 'DESC')->first();

        $data = [
            'title'     => 'Visi, Misi & Tujuan - SMK YPPP Wonomulyo',
            'visi_misi' => $visiMisi,
        ];

        return view('admin/profil/visi_misi', $data);
    }

    public function updateVisiMisi()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $visiMisi = $this->visiMisiModel->orderBy('id_visi', 'DESC')->first();

        $dataSimpan = [
            'visi'   => $this->request->getPost('visi'),
            'misi'   => $this->request->getPost('misi'),
            'tujuan' => $this->request->getPost('tujuan'),
        ];

        if ($visiMisi) {
            $this->visiMisiModel->update($visiMisi['id_visi'], $dataSimpan);
        } else {
            $this->visiMisiModel->insert($dataSimpan);
        }

        return redirect()->to('/admin/profil/visi-misi')->with('success', 'Visi, Misi & Tujuan sekolah berhasil disimpan.');
    }
}
