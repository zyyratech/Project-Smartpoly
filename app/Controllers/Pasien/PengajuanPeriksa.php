<?php

namespace App\Controllers\Pasien;

use App\Controllers\BaseController;
use App\Models\DaftarPoliModel;
use App\Models\KelolaJadwalModel;
use App\Models\KelolaPoliModel;
use App\Models\PasienModel;
use App\Models\PeriksaModel;

class PengajuanPeriksa extends BaseController
{

    protected $daftarPoliModel;
    protected $poliModel;
    protected $jadwalModel;
    protected $pasienModel;

    public function __construct()
    {
        $this->daftarPoliModel = new DaftarPoliModel();
        $this->poliModel = new KelolaPoliModel();
        $this->jadwalModel = new KelolaJadwalModel();
        $this->pasienModel = new PasienModel();
    }


    public function pengajuanPeriksa()
    {
        // Ambil id_pasien dari sesi login
        $id_pasien = session()->get('id_pasien'); // Sesuaikan dengan struktur sesi Anda
        // Ambil data pasien
        $dataPasien = $this->pasienModel->find($id_pasien);

        // Cek apakah data pasien ditemukan
        if (!$dataPasien) {
            return redirect()->to('/auth/login')->with('error', 'Data pasien tidak ditemukan');
        }


        $data = [

            'riwayatPendaftaran' => $this->daftarPoliModel->getRiwayatPendaftaran($id_pasien),
            'poliList' => $this->poliModel->getAllPoli(),
            'no_rm' => $dataPasien['no_rm'],
            'nama' => $dataPasien['nama'],

        ];

        return view('pasien/dashboard/pengajuan_periksa', $data);
    }


    public function getJadwalByPoli()
    {
        $id_poli = $this->request->getGet('id_poli');
        $jadwalList = $this->jadwalModel->getJadwalByPoli($id_poli);

        return $this->response->setJSON($jadwalList);
    }

    public function savePendaftaran()
    {
        $id_pasien = session()->get('id_pasien');

        $data = [
            'id_pasien' => $id_pasien,
            'id_jadwal' => $this->request->getPost('jadwal'),
            'keluhan' => $this->request->getPost('keluhan')
        ];

        if ($this->daftarPoliModel->savePendaftaran($data)) {
            return redirect()->back()->with('success', 'Pendaftaran berhasil');
        }

        return redirect()->back()->with('error', 'Pendaftaran gagal');
    }


    public function getRiwayatDetail()
    {
        $daftar_poli_id = $this->request->getPost('id');
        $periksaModel = new PeriksaModel();

        $riwayat = $periksaModel->getRiwayatPeriksaById($daftar_poli_id);

        if ($riwayat) {
            // Process obat details
            $obatList = [];
            if ($riwayat['obat_detail']) {
                $obatItems = explode('||', $riwayat['obat_detail']);
                foreach ($obatItems as $item) {
                    list($nama, $kemasan, $harga) = explode('|', $item);
                    $obatList[] = [
                        'nama_obat' => $nama,
                        'kemasan' => $kemasan,
                        'harga' => (int)$harga
                    ];
                }
            }

            $totalObat = array_sum(array_column($obatList, 'harga'));
            $biayaPeriksa = 150000; // Fixed consultation fee

            $response = [
                'nama_pasien' => $riwayat['nama_pasien'],
                'no_rm' => $riwayat['no_rm'],
                'tgl_periksa' => date('d/m/Y', strtotime($riwayat['tgl_periksa'])),
                'keluhan' => $riwayat['keluhan'],
                'catatan' => $riwayat['catatan'],
                'biaya_periksa' => $biayaPeriksa,
                'obat_list' => $obatList,
                'total_obat' => $totalObat,
                'total_keseluruhan' => $biayaPeriksa + $totalObat
            ];

            return $this->response->setJSON($response);
        }

        return $this->response->setJSON(['error' => 'Data not found']);
    }
}
