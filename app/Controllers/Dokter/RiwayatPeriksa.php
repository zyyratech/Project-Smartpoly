<?php

namespace App\Controllers\Dokter;

use App\Controllers\BaseController;
use App\Models\DaftarRiwayatModel;
use App\Models\PeriksaModel;


class RiwayatPeriksa extends BaseController
{
    protected $daftarRiwayatModel;


    public function __construct()
    {
        $this->daftarRiwayatModel = new DaftarRiwayatModel();
    }
    public function daftarRiwayat()
    {
        // Ambil ID dokter dari session
        $id_dokter = session()->get('id_dokter');

        if (!$id_dokter) {
            // Jika dokter tidak ditemukan dalam session, redirect ke login
            session()->setFlashdata('error', 'Anda belum login sebagai dokter.');
            return redirect()->to(base_url('/auth/login'));
        }

        // Ambil daftar riwayat berdasarkan ID dokter yang sedang login
        $data['riwayat'] = $this->daftarRiwayatModel->getDaftarRiwayat($id_dokter);

        return view('dokter/dashboard/riwayat_periksa', $data);
    }


    public function getDetailRiwayat()
    {
        $pasienId = $this->request->getPost('pasien_id');
        $dokterId = session()->get('id_dokter');

        $detailRiwayat = $this->daftarRiwayatModel->getDetailRiwayat($pasienId, $dokterId);

        return $this->response->setJSON([
            'success' => true,
            'data' => $detailRiwayat
        ]);
    }
}
