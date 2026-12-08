<?php

namespace App\Models;

use CodeIgniter\Model;

class PmbPendaftarModel extends Model
{
    protected $table            = 'pmb_pendaftar';
    protected $primaryKey       = 'id_pendaftar';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'no_pendaftaran',
        'nik_nisn',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'asal_sekolah_madrasah',
        'id_prodi_pilihan1',
        'id_prodi_pilihan2',
        'jalur_masuk',
        'no_hp_mahasiswa',
        'nama_orang_tua',
        'no_hp_ortu',
        'alamat',
        'status_seleksi',
        'tahun_akademik',
    ];
}
