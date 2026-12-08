<?php

namespace App\Models;

use CodeIgniter\Model;

class BeritaModel extends Model
{
    protected $table            = 'berita';
    protected $primaryKey       = 'id_berita';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'judul',
        'slug',
        'kategori',
        'isi',
        'gambar',
        'penulis',
        'tanggal',
        'views',
        'status',
    ];
}
