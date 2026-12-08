<?php

namespace App\Models;

use CodeIgniter\Model;

class SliderModel extends Model
{
    protected $table            = 'slider';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $allowedFields    = [
        'judul',
        'deskripsi',
        'gambar',
        'link',
        'urutan',
        'status',
    ];

    public function getSliderAktif()
    {
        return $this->where('status', 'aktif')
            ->orderBy('urutan', 'ASC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }
}
