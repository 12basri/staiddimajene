<?php

namespace App\Models;

use CodeIgniter\Model;

class StrukturPejabatModel extends Model
{
    protected $table            = 'struktur_pejabat';
    protected $primaryKey       = 'id_pejabat';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'nidn_nip',
        'nama_lengkap',
        'jabatan',
        'kategori_level',
        'periode',
        'foto',
        'facebook',
        'instagram',
        'linkedin',
        'scholar_url',
        'email',
        'urutan',
        'status',
    ];
}
