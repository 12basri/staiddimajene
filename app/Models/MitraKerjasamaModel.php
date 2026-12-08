<?php

namespace App\Models;

use CodeIgniter\Model;

class MitraKerjasamaModel extends Model
{
    protected $table            = 'mitra_kerjasama';
    protected $primaryKey       = 'id_mitra';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'nama_instansi',
        'bidang_instansi',
        'kota',
        'bentuk_kerjasama',
        'logo',
        'website',
    ];
}
