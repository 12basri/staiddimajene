<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PmbPendaftarModel;

class Pmb extends BaseController
{
    protected PmbPendaftarModel $pmbModel;

    public function __construct()
    {
        $this->pmbModel = new PmbPendaftarModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $statusFilter = $this->request->getGet('status');
        $builder      = $this->pmbModel->select('pmb_pendaftar.*, p1.nama_prodi as nama_prodi_1, p2.nama_prodi as nama_prodi_2')
            ->join('program_studi p1', 'p1.id_prodi = pmb_pendaftar.id_prodi_pilihan1', 'left')
            ->join('program_studi p2', 'p2.id_prodi = pmb_pendaftar.id_prodi_pilihan2', 'left')
            ->orderBy('pmb_pendaftar.id_pendaftar', 'DESC');

        if (!empty($statusFilter)) {
            $builder->where('pmb_pendaftar.status_seleksi', $statusFilter);
        }

        $data = [
            'title'         => 'Data Pendaftar PMB - STAI DDI Majene',
            'pendaftar'     => $builder->findAll(),
            'statusFilter'  => $statusFilter,
            'totalSemua'    => $this->pmbModel->countAllResults(),
            'totalMenunggu' => $this->pmbModel->where('status_seleksi', 'Menunggu Verifikasi')->countAllResults(),
            'totalLulus'    => $this->pmbModel->where('status_seleksi', 'Lulus')->countAllResults(),
        ];

        return view('admin/pmb/index', $data);
    }

    public function detail($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $pendaftar = $this->pmbModel->select('pmb_pendaftar.*, p1.nama_prodi as nama_prodi_1, p2.nama_prodi as nama_prodi_2')
            ->join('program_studi p1', 'p1.id_prodi = pmb_pendaftar.id_prodi_pilihan1', 'left')
            ->join('program_studi p2', 'p2.id_prodi = pmb_pendaftar.id_prodi_pilihan2', 'left')
            ->where('pmb_pendaftar.id_pendaftar', $id)
            ->first();

        if (!$pendaftar) {
            return redirect()->to('/admin/pmb')->with('error', 'Data pendaftar tidak ditemukan.');
        }

        $data = [
            'title'     => 'Detail Pendaftar PMB - STAI DDI Majene',
            'pendaftar' => $pendaftar,
        ];

        return view('admin/pmb/detail', $data);
    }

    public function verifikasi($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $pendaftar = $this->pmbModel->find($id);
        if (!$pendaftar) {
            return redirect()->to('/admin/pmb')->with('error', 'Data pendaftar tidak ditemukan.');
        }

        $this->pmbModel->update($id, [
            'status_seleksi' => $this->request->getPost('status_seleksi'),
        ]);

        return redirect()->to('/admin/pmb/detail/' . $id)->with('success', 'Status seleksi calon mahasiswa berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        if ($this->pmbModel->find($id)) {
            $this->pmbModel->delete($id);
        }

        return redirect()->to('/admin/pmb')->with('success', 'Data pendaftar PMB berhasil dihapus.');
    }
}
