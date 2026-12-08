<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProfilKampusModel;
use App\Models\VisiMisiModel;

class Profil extends BaseController
{
    protected ProfilKampusModel $profilModel;
    protected VisiMisiModel $visiMisiModel;

    public function __construct()
    {
        $this->profilModel   = new ProfilKampusModel();
        $this->visiMisiModel = new VisiMisiModel();
    }

    // ==========================================
    // IDENTITAS & SAMBUTAN KETUA STAI
    // ==========================================

    public function identitas()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $profil = $this->profilModel->first();

        if (!$profil) {
            $this->profilModel->insert([
                'kode_pt'        => '213049',
                'nama_kampus'    => 'STAI DDI Majene',
                'akreditasi'     => 'Baik',
                'kecamatan'      => 'Banggae',
                'kabupaten_kota' => 'Kab. Majene',
                'provinsi'       => 'Sulawesi Barat',
            ]);
            $profil = $this->profilModel->first();
        }

        $data = [
            'title'  => 'Identitas & Sambutan Kampus - STAI DDI Majene',
            'profil' => $profil,
        ];

        return view('admin/profil/identitas', $data);
    }

    public function updateIdentitas()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $db     = \Config\Database::connect();
        $table  = $this->profilModel->table; // otomatis mengikuti nama tabel di Model
        $fields = $db->getFieldNames($table);
        $profil = $db->table($table)->get()->getRowArray();

        // Nilai dari form (mendukung name baru maupun lama)
        $kodePt    = $this->request->getPost('kode_pt') ?? $this->request->getPost('npsn');
        $namaKamp  = $this->request->getPost('nama_kampus') ?? $this->request->getPost('nama_sekolah');
        $ketua     = $this->request->getPost('ketua_stai') ?? $this->request->getPost('nama_ketua') ?? $this->request->getPost('kepala_sekolah');
        $sambutan  = $this->request->getPost('sambutan_ketua') ?? $this->request->getPost('sambutan_kepsek');

        // Peta kandidat nama kolom di database
        $kandidatData = [
            'kode_pt'         => $kodePt,
            'npsn'            => $kodePt,
            'nama_kampus'     => $namaKamp,
            'nama_sekolah'    => $namaKamp,
            'akreditasi'      => $this->request->getPost('akreditasi'),
            'ketua_stai'      => $ketua,
            'nama_ketua'      => $ketua,
            'kepala_sekolah'  => $ketua,
            'sambutan_ketua'  => $sambutan,
            'sambutan_kepsek' => $sambutan,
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

        // Upload Logo Kampus (jika ada file baru)
        $fileLogo = $this->request->getFile('logo');
        if ($fileLogo && $fileLogo->isValid() && !$fileLogo->hasMoved()) {
            $namaLogo = $fileLogo->getRandomName();
            $fileLogo->move(FCPATH . 'uploads/profil', $namaLogo);
            $kandidatData['logo'] = $namaLogo;

            if (!empty($profil['logo']) && is_file(FCPATH . 'uploads/profil/' . $profil['logo'])) {
                @unlink(FCPATH . 'uploads/profil/' . $profil['logo']);
            }
        }

        // Upload Foto Ketua STAI (mendukung name="foto_ketua" maupun name="foto_kepsek")
        $fileKetua = $this->request->getFile('foto_ketua');
        if (!$fileKetua || !$fileKetua->isValid()) {
            $fileKetua = $this->request->getFile('foto_kepsek');
        }

        if ($fileKetua && $fileKetua->isValid() && !$fileKetua->hasMoved()) {
            $namaKetua = $fileKetua->getRandomName();
            $fileKetua->move(FCPATH . 'uploads/profil', $namaKetua);
            $kandidatData['foto_ketua']  = $namaKetua;
            $kandidatData['foto_kepsek'] = $namaKetua;

            $fotoLama = $profil['foto_ketua'] ?? $profil['foto_kepsek'] ?? '';
            if (!empty($fotoLama) && is_file(FCPATH . 'uploads/profil/' . $fotoLama)) {
                @unlink(FCPATH . 'uploads/profil/' . $fotoLama);
            }
        }

        // Filter hanya kolom yang benar-benar ada di tabel database
        $dataUpdate = [];
        foreach ($kandidatData as $kolom => $nilai) {
            if (in_array($kolom, $fields, true) && $nilai !== null) {
                $dataUpdate[$kolom] = $nilai;
            }
        }

        if ($profil) {
            $pk = in_array('id_profil', $fields, true) ? 'id_profil' : ($fields[0] ?? 'id');
            $db->table($table)->where($pk, $profil[$pk])->update($dataUpdate);
        } else {
            $db->table($table)->insert($dataUpdate);
        }

        return redirect()->to('/admin/profil/identitas')->with('success', 'Identitas dan profil kampus berhasil diperbarui.');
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
            'title'     => 'Visi, Misi & Tujuan - STAI DDI Majene',
            'visi_misi' => $visiMisi,
        ];

        return view('admin/profil/visi_misi', $data);
    }

    public function updateVisiMisi()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $db       = \Config\Database::connect();
        $table    = $this->visiMisiModel->table;
        $fields   = $db->getFieldNames($table);
        $pk       = in_array('id_visi', $fields, true) ? 'id_visi' : ($fields[0] ?? 'id');
        $visiMisi = $db->table($table)->orderBy($pk, 'DESC')->get()->getRowArray();

        $kandidatSimpan = [
            'visi'   => $this->request->getPost('visi'),
            'misi'   => $this->request->getPost('misi'),
            'tujuan' => $this->request->getPost('tujuan'),
        ];

        $dataSimpan = [];
        foreach ($kandidatSimpan as $kolom => $nilai) {
            if (in_array($kolom, $fields, true) && $nilai !== null) {
                $dataSimpan[$kolom] = $nilai;
            }
        }

        if ($visiMisi) {
            $db->table($table)->where($pk, $visiMisi[$pk])->update($dataSimpan);
        } else {
            $db->table($table)->insert($dataSimpan);
        }

        return redirect()->to('/admin/profil/visi-misi')->with('success', 'Visi, Misi & Tujuan kampus berhasil disimpan.');
    }
}
