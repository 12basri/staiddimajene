<?php

namespace App\Models;

use CodeIgniter\Model;

class VisiMisiModel extends Model
{
    protected $table            = 'visi_misi_tujuan';
    protected $primaryKey       = 'id_visi';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['visi', 'misi', 'tujuan'];
}
