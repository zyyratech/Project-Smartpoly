<?php

namespace App\Models;

use CodeIgniter\Model;

class PasienModel extends Model
{
    protected $table = 'pasien';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'nama', 'alamat', 'no_ktp', 'no_hp', 'no_rm'];

    // Fungsi untuk mendapatkan data pasien berdasarkan id
    public function getPasienById($id_pasien)
    {
        return $this->where('id', $id_pasien)->first();
    }
}
