<?php

namespace App\Models;

use CodeIgniter\Model;

class PpdbModel extends Model
{
    protected $table            = 'ppdb_pendaftar';
    protected $primaryKey       = 'id_pendaftar';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'no_pendaftaran',
        'nisn',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'asal_sekolah',
        'id_jurusan_pilihan1',
        'id_jurusan_pilihan2',
        'no_hp_siswa',
        'nama_orang_tua',
        'no_hp_ortu',
        'alamat',
        'status_seleksi',
        'tahun_ajaran'
    ];
}
