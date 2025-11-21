<?php

namespace App\Models;

use CodeIgniter\Model;

class DashboardDokterModel extends Model
{
    protected $table = ''; // Kosongkan karena akan menggunakan query langsung.

    // Menghitung jumlah dokter
    public function countDokter()
    {
        return $this->db->table('dokter')->countAllResults();
    }

    // Menghitung jumlah pasien
    public function countPasien()
    {
        return $this->db->table('pasien')->countAllResults();
    }

    // Menghitung jumlah poli
    public function countPoli()
    {
        return $this->db->table('poli')->countAllResults();
    }

    // Menghitung jumlah obat
    public function countObat()
    {
        return $this->db->table('obat')->countAllResults();
    }



    // Fungsi untuk mengambil jadwal periksa beserta nama dokter dan poli
    public function getJadwalWithDokterAndPoli()
    {
        $builder = $this->db->table('jadwal_periksa');
        $builder->select('jadwal_periksa.id, dokter.nama AS nama_dokter, poli.nama_poli, jadwal_periksa.hari, jadwal_periksa.jam_mulai, jadwal_periksa.jam_selesai, jadwal_periksa.status');
        $builder->join('dokter', 'dokter.id = jadwal_periksa.id_dokter');
        $builder->join('poli', 'poli.id = dokter.id_poli');
        $builder->orderBy('jadwal_periksa.hari', 'ASC');
        $builder->orderBy('jadwal_periksa.jam_mulai', 'ASC');

        $query = $builder->get(); // Eksekusi query

        return $query->getResultArray(); // Mengambil hasil query sebagai array
    }
}
