<?php

namespace App\Models;

use CodeIgniter\Model;

class VisiMisiModel extends Model
{
    protected $table            = 'visi_misi_tujuan'; // Sesuai nama tabel di DB
    protected $primaryKey       = 'id_visi';          // Sesuai primary key di DB
    protected $allowedFields    = ['visi', 'misi', 'tujuan']; // Tambahkan 'tujuan'
    protected $useTimestamps    = false;              // Set false karena hanya ada created_at
}
