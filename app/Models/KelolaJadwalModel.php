<?php

namespace App\Models;

use CodeIgniter\Model;

class KelolaJadwalModel extends Model
{
    protected $table = 'jadwal_periksa';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_dokter', 'hari', 'jam_mulai', 'jam_selesai', 'status'];

    // Menambahkan parameter id_dokter untuk mengambil jadwal dokter tertentu
    public function getJadwalByDokter($id_dokter)
    {
        return $this->select('jadwal_periksa.*, dokter.nama as nama_dokter, poli.nama_poli')
            ->join('dokter', 'jadwal_periksa.id_dokter = dokter.id')
            ->join('poli', 'dokter.id_poli = poli.id')
            ->where('jadwal_periksa.id_dokter', $id_dokter) // Menambahkan filter berdasarkan ID dokter
            ->findAll();
    }



    public function getJadwalByPoli($id_poli)
    {
        return $this->db->table($this->table)
            ->select('jadwal_periksa.id, jadwal_periksa.hari, jadwal_periksa.jam_mulai, 
                     jadwal_periksa.jam_selesai, dokter.nama as nama_dokter')
            ->join('dokter', 'jadwal_periksa.id_dokter = dokter.id')
            ->where('dokter.id_poli', $id_poli)
            ->where('jadwal_periksa.status', 'aktif')
            ->get()
            ->getResultArray();
    }

    public function checkExistingJadwal($hari, $id_dokter, $jadwal_id = null)
    {
        $builder = $this->db->table($this->table);
        $builder->where('hari', $hari);
        $builder->where('id_dokter', $id_dokter);

        // If editing, exclude current jadwal
        if ($jadwal_id) {
            $builder->where('id !=', $jadwal_id);
        }

        return $builder->get()->getResult();
    }
}
