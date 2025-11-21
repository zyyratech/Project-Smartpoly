<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\PasienModel;
use App\Models\DokterModel;

class Auth extends BaseController
{

    protected $userModel;
    protected $pasienModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->pasienModel = new PasienModel();
    }

    //Ini adalah halaman Login
    public function loginpage()
    {
        return view('auth/login');
    }

    //Fungsi Proses Login
    public function doLogin()
    {
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        $user = $this->userModel->findByUsername($username);



        if ($user && password_verify($password, $user['password'])) {


            // Cek apakah role adalah dokter
            if ($user['role'] == 'dokter') {
                // Ambil data dokter berdasarkan user_id
                $dokterModel = new DokterModel(); // Pastikan Anda punya model untuk dokter
                $dokter = $dokterModel->where('user_id', $user['id'])->first(); // Mengambil data dokter berdasarkan user_id
                if ($dokter) {
                    session()->set([
                        'dokter_nama' => $dokter['nama'], // Simpan nama dokter di session
                        'id_dokter' => $dokter['id']     // Simpan id_dokter di session
                    ]);
                }
            }

            // Cek apakah role adalah pasien
            if ($user['role'] == 'pasien') {
                // Ambil data pasien berdasarkan user_id
                $pasienModel = new PasienModel();
                $pasien = $pasienModel->where('user_id', $user['id'])->first();  // Ambil data pasien berdasarkan user_id
                if ($pasien) {
                    session()->set([
                        'pasien_nama' => $pasien['nama'], // Simpan nama pasien di
                        'id_pasien' => $pasien['id']     // Simpan id_pasien
                    ]);
                }
            }

            session()->set([
                'user_id' => $user['id'],
                'role' => $user['role'],
                'isLoggedIn' => true
            ]);

            // Redirect sesuai role
            if ($user['role'] == 'admin') {
                return redirect()->to('/admin/dashboard');
            } elseif ($user['role'] == 'dokter') {
                return redirect()->to('/dokter/dashboard');
            } elseif ($user['role'] == 'pasien') {
                return redirect()->to('/pasien/dashboard');
            }
        }

        return redirect()->back()->with('error', 'Username atau Password salah');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }

    //Ini adalah halaman Register
    public function registerpage()
    {
        return view('auth/register');
    }


    public function doRegister()
    {
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');
        $nama = $this->request->getVar('nama');
        $alamat = $this->request->getVar('alamat');
        $no_ktp = $this->request->getVar('no_ktp');
        $no_hp = $this->request->getVar('no_hp');

        // Simpan data pengguna terlebih dahulu
        $userData = [
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'pasien'
        ];

        // Masukkan data ke tabel 'users' dan dapatkan user_id
        $this->userModel->insert($userData);
        $userId = $this->userModel->getInsertID(); // Mendapatkan ID pengguna yang baru saja disimpan

        // Membuat nomor rekam medis berdasarkan format yyyymm-xxx
        $bulanTahun = date('Ym'); // Format: 202412 (tahun-bulan)
        $lastPasien = $this->pasienModel->orderBy('id', 'DESC')->first(); // Ambil pasien terakhir
        $nomorUrut = $lastPasien ? (int) substr($lastPasien['no_rm'], -3) + 1 : 1; // Jika ada, ambil nomor pasien terakhir, jika tidak mulai dari 1
        $noRm = $bulanTahun . '-' . str_pad($nomorUrut, 3, '0', STR_PAD_LEFT); // Format: 202412-001

        // Simpan data pasien ke tabel 'pasien'
        $pasienData = [
            'user_id' => $userId,
            'nama' => $nama,
            'alamat' => $alamat,
            'no_ktp' => $no_ktp,
            'no_hp' => $no_hp,
            'no_rm' => $noRm
        ];

        $this->pasienModel->insert($pasienData);

        // Setelah register, arahkan ke login
        return redirect()->to('/auth/login')->with('success', 'Akun berhasil dibuat, silakan login');
    }
}
