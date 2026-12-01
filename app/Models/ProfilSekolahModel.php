<?php

namespace App\Models;

use CodeIgniter\Model;

class ProfilSekolahModel extends Model
{
    protected $table            = 'profil_sekolah';
    protected $primaryKey       = 'id_profil';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'npsn',
        'nama_sekolah',
        'akreditasi',
        'kepala_sekolah',
        'foto_kepsek',
        'sambutan_kepsek',
        'sejarah',
        'alamat',
        'kecamatan',
        'kabupaten_kota',
        'provinsi',
        'telepon',
        'email',
        'website',
        'maps',
        'logo'
    ];
    protected $useTimestamps    = true;
    protected $createdField     = ''; // Tidak ada kolom created_at di tabel ini
    protected $updatedField     = 'updated_at';
}
