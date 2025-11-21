<?php

namespace App\Models;

use CodeIgniter\Model;

class KelolaObatModel extends Model
{
    protected $table = 'obat';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_obat', 'kemasan', 'harga'];

    public function getAllObat()
    {
        return $this->findAll();
    }

    public function getObatById($id)
    {
        return $this->find($id);
    }
}
