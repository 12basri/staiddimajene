<?php

namespace App\Models;

use CodeIgniter\Model;

class ProgramStudiModel extends Model
{
    protected $table            = 'program_studi';
    protected $primaryKey       = 'id_prodi';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'kode_prodi',
        'jenjang',
        'gelar_lulusan',
        'nama_prodi',
        'slug',
        'akreditasi_prodi',
        'ketua_prodi',
        'deskripsi',
        'profil_lulusan',
        'gambar',
        'icon',
        'status',
    ];
}
