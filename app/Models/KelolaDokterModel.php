<?php

namespace App\Models;

use CodeIgniter\Model;

class KelolaDokterModel extends Model
{
    protected $table = 'dokter'; // Nama tabel di database
    protected $primaryKey = 'id'; // Primary key tabel
    protected $allowedFields = ['user_id', 'nama', 'alamat', 'no_hp', 'id_poli']; // Kolom yang dapat diisi

    // Fungsi untuk mengambil data dokter beserta nama poli
    public function getDokterWithPoli()
    {
        return $this->select('dokter.id, dokter.nama, dokter.alamat, dokter.no_hp, poli.nama_poli')
            ->join('poli', 'poli.id = dokter.id_poli') // Join dengan tabel poli
            ->orderBy('dokter.id', 'ASC')
            ->findAll(); // Ambil semua data
    }

    // Fungsi untuk menyimpan data dokter
    public function saveDokter($data)
    {
        return $this->insert($data);
    }
}
