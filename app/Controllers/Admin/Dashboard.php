<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DashboardDokterModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{


    //Ini adalah Mengarahkan halaman Dashboard Admin
    public function dashboard()
    {
        if (session()->get('role') != 'admin') {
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

        return view('admin/dashboard/index', $data);
    }
}
