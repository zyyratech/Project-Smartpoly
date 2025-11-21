<?php

namespace App\Controllers;

class Pages extends BaseController
{
    //Ini adalah Halaman Utama awal akses masuk website
    public function welcomepage()
    {
        return view('welcome_page');
    }

    //Ini adalah halaman Prelogin Untuk memilih Login sebagai Dokter atau Pasien nya
    public function preloginpage()
    {
        return view('prelogin_page');
    }
}
