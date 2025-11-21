<?php

namespace App\Models;

use CodeIgniter\Model;

class DaftarRiwayatModel extends Model
{
    protected $table = 'daftar_poli';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_pasien', 'id_jadwal', 'keluhan', 'status', 'no_antrian'];

    // Fungsi untuk mendapatkan riwayat pasien yang mendaftar pada jadwal dokter tertentu
    public function getDaftarRiwayat($dokterId)
    {
        return $this->select('MIN(daftar_poli.id) AS daftar_id, daftar_poli.id_pasien AS pasien_id, pasien.no_rm, pasien.nama AS nama_pasien, pasien.no_hp')
            ->join('pasien', 'pasien.id = daftar_poli.id_pasien')
            ->join('jadwal_periksa', 'jadwal_periksa.id = daftar_poli.id_jadwal')
            ->where('jadwal_periksa.id_dokter', $dokterId)
            ->groupBy('daftar_poli.id_pasien, pasien.no_rm, pasien.nama, pasien.no_hp')
            ->findAll();
    }


    public function getDetailRiwayat($pasienId, $dokterId)
    {
        return $this->db->table('periksa')
            ->select('
                periksa.tgl_periksa,
                pasien.nama AS nama_pasien,
                dokter.nama AS nama_dokter,
                daftar_poli.keluhan,
                periksa.catatan,
                GROUP_CONCAT(obat.nama_obat) AS resep_obat,
                periksa.biaya_periksa
            ')
            ->join('daftar_poli', 'daftar_poli.id = periksa.id_daftar_poli')
            ->join('pasien', 'pasien.id = daftar_poli.id_pasien')
            ->join('jadwal_periksa', 'jadwal_periksa.id = daftar_poli.id_jadwal')
            ->join('dokter', 'dokter.id = jadwal_periksa.id_dokter')
            ->join('detail_periksa', 'detail_periksa.id_periksa = periksa.id', 'left')
            ->join('obat', 'obat.id = detail_periksa.id_obat', 'left')
            ->where('pasien.id', $pasienId)
            ->where('dokter.id', $dokterId)
            ->groupBy('periksa.id')
            ->get()
            ->getResultArray();
    }
}
