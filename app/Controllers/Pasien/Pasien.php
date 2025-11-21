<?php

namespace App\Controllers\Pasien;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Pasien extends BaseController
{


    //Ini adalah Mengarahkan halaman Dashboard Admin
    public function pasien()
    {
        if (session()->get('role') != 'pasien') {
            return redirect()->to('/auth/login');
        }

        return view('pasien/dashboard/index');
    }
}
