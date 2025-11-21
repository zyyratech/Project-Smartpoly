<?php

namespace App\Models;

use CodeIgniter\Model;

class DaftarPoliModel extends Model
{
    protected $table = 'daftar_poli';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_pasien', 'id_jadwal', 'no_antrian', 'keluhan', 'status'];

    public function getDaftarPeriksa($id_dokter)
    {
        return $this->db->table($this->table)
            ->select('daftar_poli.id, daftar_poli.no_antrian, pasien.nama, pasien.no_rm, daftar_poli.keluhan, daftar_poli.status')
            ->join('pasien', 'daftar_poli.id_pasien = pasien.id')
            ->join('jadwal_periksa', 'daftar_poli.id_jadwal = jadwal_periksa.id') // Ganti 'jadwal' menjadi 'jadwal_periksa'
            ->where('jadwal_periksa.id_dokter', $id_dokter) // Ganti 'jadwal' menjadi 'jadwal_periksa'

            ->get()
            ->getResultArray();
    }

    public function getRiwayatPendaftaran($id_pasien)
    {
        return $this->db->table($this->table)
            ->select('
            daftar_poli.id,
            poli.nama_poli as nama_poli,
            dokter.nama as nama_dokter,
            jadwal_periksa.hari,
            jadwal_periksa.jam_mulai,
            jadwal_periksa.jam_selesai,
            daftar_poli.no_antrian,
            daftar_poli.status,
            daftar_poli.keluhan,
            daftar_poli.created_at,
            pasien.nama as nama_pasien
        ')
            ->join('jadwal_periksa', 'daftar_poli.id_jadwal = jadwal_periksa.id')
            ->join('dokter', 'jadwal_periksa.id_dokter = dokter.id')
            ->join('poli', 'dokter.id_poli = poli.id')
            ->join('pasien', 'daftar_poli.id_pasien = pasien.id')
            ->where('daftar_poli.id_pasien', $id_pasien)
            ->orderBy('daftar_poli.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }


    public function getNextAntrian($id_jadwal)
    {
        $lastAntrian = $this->where('id_jadwal', $id_jadwal)
            ->selectMax('no_antrian')
            ->get()
            ->getRow();

        return $lastAntrian ? ($lastAntrian->no_antrian + 1) : 1;
    }

    // Method untuk menyimpan pendaftaran baru
    public function savePendaftaran($data)
    {
        $data['status'] = 'Menunggu';
        $data['no_antrian'] = $this->getNextAntrian($data['id_jadwal']);
        return $this->insert($data);
    }
}
