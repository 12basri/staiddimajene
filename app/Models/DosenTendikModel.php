<?php

namespace App\Models;

use CodeIgniter\Model;

class DosenTendikModel extends Model
{
    protected $table            = 'dosen_tendik';
    protected $primaryKey       = 'id_pegawai';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'nidn_nuptk',
        'nama',
        'kategori',
        'jabatan_homebase',
        'pendidikan_terakhir',
        'foto',
        'urutan',
        'status',
    ];
}
