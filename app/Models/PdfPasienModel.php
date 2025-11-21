<?php

namespace App\Models;

use CodeIgniter\Model;

class PdfPasienModel extends Model
{
    protected $table = 'periksa';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_daftar_poli', 'tgl_periksa', 'catatan', 'biaya_periksa'];

    public function savePeriksa($data)
    {
        return $this->insert($data);
    }

    public function getRiwayatPeriksaSiPasien($daftar_poli_id)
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
