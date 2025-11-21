<?php

namespace App\Models;

use CodeIgniter\Model;

class KelolaPoliModel extends Model
{
    protected $table = 'poli';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_poli', 'keterangan'];


    public function getAllPoli()
    {
        return $this->findAll();
    }
}
