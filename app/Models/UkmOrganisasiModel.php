<?php

namespace App\Models;

use CodeIgniter\Model;

class UkmOrganisasiModel extends Model
{
    protected $table            = 'ukm_organisasi';
    protected $primaryKey       = 'id_ukm';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'nama_ukm',
        'kategori',
        'pembina',
        'ketua_umum',
        'deskripsi',
        'foto',
        'status',
    ];
}
