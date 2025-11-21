<?php

namespace App\Controllers\Dokter;

use App\Controllers\BaseController;
use App\Models\DashboardDokterModel;
use App\Models\UserModel;
use App\Models\DokterModel;

class Dokter extends BaseController
{


    //Ini adalah Mengarahkan halaman Dashboard Admin
    public function dokter()
    {
        if (session()->get('role') != 'dokter') {
            return redirect()->to('/auth/login');
        }

        // Load model
        $dashboardModel = new DashboardDokterModel();

        // Ambil data jumlah dari masing-masing tabel
        $data['jumlahDokter'] = $dashboardModel->countDokter();
        $data['jumlahPasien'] = $dashboardModel->countPasien();
        $data['jumlahPoli'] = $dashboardModel->countPoli();
        $data['jumlahObat'] = $dashboardModel->countObat();
        // Ambil data jadwal periksa
        $data['jadwalPeriksa'] = $dashboardModel->getJadwalWithDokterAndPoli();

        return view('dokter/dashboard/index', $data);
    }
}
