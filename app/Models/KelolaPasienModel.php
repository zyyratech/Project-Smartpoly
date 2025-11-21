<?php

namespace App\Models;

use CodeIgniter\Model;

class KelolaPasienModel extends Model
{

    protected $table = 'pasien'; // Nama tabel di database
    protected $primaryKey = 'id'; // Primary key tabel
    protected $allowedFields = ['user_id', 'nama', 'alamat', 'no_ktp', 'no_hp', 'no_rm']; // Kolom yang dapat diisi

    // Fungsi untuk menyimpan data pasien
    public function savePasien($data)
    {
        return $this->insert($data);
    }
}
