<?php

namespace App\Models;

use CodeIgniter\Model;

class GtkModel extends Model
{
    protected $table            = 'gtk';
    protected $primaryKey       = 'id_gtk';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'nip_nuptk',
        'nama',
        'kategori',
        'jabatan_mapel',
        'pendidikan_terakhir',
        'foto',
        'urutan',
        'status'
    ];
}
