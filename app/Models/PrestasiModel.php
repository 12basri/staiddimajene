<?php

namespace App\Models;

use CodeIgniter\Model;

class PrestasiModel extends Model
{
    protected $table            = 'prestasi';
    protected $primaryKey       = 'id_prestasi';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'judul_prestasi',
        'nama_peraih',
        'kategori_peraih',
        'tingkat',
        'peringkat',
        'tahun',
        'deskripsi',
        'foto',
    ];
}
