<?php

namespace App\Models;

use CodeIgniter\Model;

class LembagaUnitModel extends Model
{
    protected $table            = 'lembaga_unit';
    protected $primaryKey       = 'id_lembaga';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'jenis',
        'nama_lembaga',
        'slug',
        'ketua',
        'deskripsi_singkat',
        'nomor_sk',
        'periode',
        'urutan',
        'status',
    ];
}
