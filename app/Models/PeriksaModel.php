<?php

namespace App\Models;

use CodeIgniter\Model;

class PeriksaModel extends Model
{
    protected $table = 'periksa';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_daftar_poli', 'tgl_periksa', 'catatan', 'biaya_periksa'];

    public function savePeriksa($data)
    {
        return $this->insert($data);
    }


    public function getDetailRiwayatPasien($dokter_id)
    {
        return $this->select('
                periksa.id,
                periksa.tgl_periksa,
                pasien.nama AS nama_pasien,
                dokter.nama AS nama_dokter,
                daftar_poli.keluhan,
                periksa.catatan,
                GROUP_CONCAT(obat.nama_obat SEPARATOR ", ") AS resep_obat,
                periksa.biaya_periksa
            ')
            ->join('daftar_poli', 'daftar_poli.id = periksa.id_daftar_poli')
            ->join('pasien', 'pasien.id = daftar_poli.id_pasien')
            ->join('jadwal_periksa', 'jadwal_periksa.id = daftar_poli.id_jadwal')
            ->join('dokter', 'dokter.id = jadwal_periksa.id_dokter')
            ->join('detail_periksa', 'detail_periksa.id_periksa = periksa.id')
            ->join('obat', 'obat.id = detail_periksa.id_obat')
            ->where('jadwal_periksa.id_dokter', $dokter_id)
            ->groupBy('periksa.id, periksa.tgl_periksa, pasien.nama, dokter.nama, daftar_poli.keluhan, periksa.catatan, periksa.biaya_periksa')
            ->orderBy('periksa.tgl_periksa', 'DESC')
            ->findAll();
    }


    public function getRiwayatPeriksaById($daftar_poli_id)
    {
        return $this->select('
        periksa.*,
        daftar_poli.keluhan,
        daftar_poli.id_pasien,
        pasien.nama as nama_pasien,
        pasien.no_rm,
        GROUP_CONCAT(CONCAT_WS("|", obat.nama_obat, obat.kemasan, obat.harga) SEPARATOR "||") as obat_detail
    ')
            ->join('daftar_poli', 'daftar_poli.id = periksa.id_daftar_poli')
            ->join('pasien', 'pasien.id = daftar_poli.id_pasien')
            ->join('detail_periksa', 'detail_periksa.id_periksa = periksa.id', 'left')
            ->join('obat', 'obat.id = detail_periksa.id_obat', 'left')
            ->where('periksa.id_daftar_poli', $daftar_poli_id)
            ->groupBy('periksa.id')
            ->first();
    }
}
