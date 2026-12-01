<?php

namespace App\Models;

use CodeIgniter\Model;

class MitraIndustriModel extends Model
{
    protected $table            = 'mitra_industri';
    protected $primaryKey       = 'id_mitra';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'nama_perusahaan',
        'bidang_usaha',
        'kota',
        'bentuk_kerjasama',
        'logo',
        'website'
    ];
}
