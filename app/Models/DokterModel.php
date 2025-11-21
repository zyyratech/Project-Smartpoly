<?php

namespace App\Models;

use CodeIgniter\Model;

class DokterModel extends Model
{
    protected $table = 'dokter'; // Nama tabel yang akan diakses
    protected $primaryKey = 'id'; // Primary key untuk tabel
    protected $allowedFields = ['user_id', 'nama', 'alamat', 'no_hp', 'id_poli']; // Kolom yang boleh diupdate atau disimpan
    protected $useTimestamps = false; // Menggunakan timestamp created_at dan updated_at

    // Fungsi untuk mengambil semua data dokter
    public function getAllDokters()
    {
        return $this->findAll(); // Mengambil semua data dokter
    }
}
