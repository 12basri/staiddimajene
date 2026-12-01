<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\JurusanModel;
use App\Models\PpdbModel;

class Ppdb extends BaseController
{
    protected PpdbModel $ppdbModel;
    protected JurusanModel $jurusanModel;

    public function __construct()
    {
        $this->ppdbModel    = new PpdbModel();
        $this->jurusanModel = new JurusanModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $statusFilter  = $this->request->getGet('status');
        $jurusanFilter = $this->request->getGet('jurusan');
        $keyword       = $this->request->getGet('q');

        $builder = $this->ppdbModel
            ->select('ppdb_pendaftar.*, j1.nama_jurusan AS jurusan_1, j1.kode_jurusan AS kode_j1, j2.nama_jurusan AS jurusan_2, j2.kode_jurusan AS kode_j2')
            ->join('jurusan j1', 'j1.id_jurusan = ppdb_pendaftar.id_jurusan_pilihan1', 'left')
            ->join('jurusan j2', 'j2.id_jurusan = ppdb_pendaftar.id_jurusan_pilihan2', 'left');

        if (!empty($statusFilter)) {
            $builder->where('ppdb_pendaftar.status_seleksi', $statusFilter);
        }

        if (!empty($jurusanFilter)) {
            $builder->where('ppdb_pendaftar.id_jurusan_pilihan1', $jurusanFilter);
        }

        if (!empty($keyword)) {
            $builder->groupStart()
                ->like('ppdb_pendaftar.no_pendaftaran', $keyword)
                ->orLike('ppdb_pendaftar.nisn', $keyword)
                ->orLike('ppdb_pendaftar.nama_lengkap', $keyword)
                ->orLike('ppdb_pendaftar.asal_sekolah', $keyword)
                ->groupEnd();
        }

        $data = [
            'title'         => 'Data Pendaftar PPDB - SMK YPPP Wonomulyo',
            'pendaftarList' => $builder->orderBy('ppdb_pendaftar.id_pendaftar', 'DESC')->findAll(),
            'jurusanList'   => $this->jurusanModel->orderBy('nama_jurusan', 'ASC')->findAll(),
            'filterStatus'  => $statusFilter,
            'filterJurusan' => $jurusanFilter,
            'keyword'       => $keyword,
        ];

        return view('admin/ppdb/index', $data);
    }

    public function verifikasi($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $pendaftar = $this->ppdbModel->find($id);
        if (!$pendaftar) {
            return redirect()->to('/admin/ppdb')->with('error', 'Data pendaftar tidak ditemukan.');
        }

        $statusBaru = $this->request->getPost('status_seleksi');
        if (in_array($statusBaru, ['Menunggu Verifikasi', 'Diterima', 'Cadangan', 'Ditolak'], true)) {
            $this->ppdbModel->update($id, ['status_seleksi' => $statusBaru]);
            return redirect()->to('/admin/ppdb')->with('success', 'Status seleksi pendaftar berhasil diperbarui.');
        }

        return redirect()->to('/admin/ppdb')->with('error', 'Status seleksi tidak valid.');
    }

    public function export()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $dataPpdb = $this->ppdbModel
            ->select('ppdb_pendaftar.*, j1.nama_jurusan AS jurusan_1, j2.nama_jurusan AS jurusan_2')
            ->join('jurusan j1', 'j1.id_jurusan = ppdb_pendaftar.id_jurusan_pilihan1', 'left')
            ->join('jurusan j2', 'j2.id_jurusan = ppdb_pendaftar.id_jurusan_pilihan2', 'left')
            ->orderBy('ppdb_pendaftar.id_pendaftar', 'ASC')
            ->findAll();

        $filename = 'data_ppdb_smk_yppp_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        fputcsv($output, [
            'No Pendaftaran',
            'NISN',
            'Nama Lengkap',
            'L/P',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Asal Sekolah',
            'Pilihan 1',
            'Pilihan 2',
            'No HP Siswa',
            'Nama Orang Tua',
            'No HP Ortu',
            'Alamat',
            'Status Seleksi',
            'Tahun Ajaran',
            'Tanggal Daftar'
        ]);

        foreach ($dataPpdb as $row) {
            fputcsv($output, [
                $row['no_pendaftaran'],
                "'" . $row['nisn'],
                $row['nama_lengkap'],
                $row['jenis_kelamin'],
                $row['tempat_lahir'],
                $row['tanggal_lahir'],
                $row['asal_sekolah'],
                $row['jurusan_1'],
                $row['jurusan_2'] ?? '-',
                $row['no_hp_siswa'],
                $row['nama_orang_tua'],
                $row['no_hp_ortu'],
                $row['alamat'],
                $row['status_seleksi'],
                $row['tahun_ajaran'],
                $row['created_at'],
            ]);
        }

        fclose($output);
        exit;
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        if ($this->ppdbModel->find($id)) {
            $this->ppdbModel->delete($id);
        }

        return redirect()->to('/admin/ppdb')->with('success', 'Data pendaftar PPDB berhasil dihapus.');
    }
}
