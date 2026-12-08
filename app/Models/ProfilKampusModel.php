<?php

namespace App\Models;

use CodeIgniter\Model;

class ProfilKampusModel extends Model
{
    protected $table            = 'profil_kampus';
    protected $primaryKey       = 'id_profil';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'kode_pt',
        'nama_kampus',
        'akreditasi',
        'ketua_stai',
        'foto_ketua',
        'sambutan_ketua',
        'sejarah',
        'visi_misi',
        'alamat',
        'kecamatan',
        'kabupaten_kota',
        'provinsi',
        'telepon',
        'email',
        'website',
        'maps',
        'logo',
    ];
}
