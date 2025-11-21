<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailPeriksaModel extends Model
{
    protected $table = 'detail_periksa';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_periksa', 'id_obat'];

    // Fungsi untuk menyimpan detail periksa
    public function saveDetail($data)
    {
        return $this->insertBatch($data);  // Menyimpan beberapa data sekaligus
    }
}
