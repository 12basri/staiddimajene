<?php

namespace App\Models;

use CodeIgniter\Model;

class BannerModel extends Model
{
    protected $table            = 'banner';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $allowedFields    = [
        'judul',
        'subjudul',
        'deskripsi',
        'gambar',
        'link',
        'posisi',
        'urutan',
        'status',
    ];

    public function getBannerAktif(?string $posisi = null)
    {
        $db     = \Config\Database::connect();
        $fields = $db->getFieldNames($this->table);
        $pk     = in_array('id', $fields, true) ? 'id' : (in_array('id_banner', $fields, true) ? 'id_banner' : $fields[0]);

        $builder = $this->builder();

        if (in_array('status', $fields, true)) {
            $builder->where('status', 'aktif');
        }

        if ($posisi !== null && in_array('posisi', $fields, true)) {
            $builder->where('posisi', $posisi);
        }

        if (in_array('urutan', $fields, true)) {
            $builder->orderBy('urutan', 'ASC');
        }

        return $builder->orderBy($pk, 'DESC')
            ->get()
            ->getResultArray();
    }
}
