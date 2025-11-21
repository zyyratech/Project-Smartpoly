<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KelolaPasienModel;
use App\Models\UserModel;

class KelolaPasien extends BaseController
{
    protected $kelolaPasienModel;
    protected $userModel;

    public function __construct()
    {
        $this->kelolaPasienModel = new KelolaPasienModel();
        $this->userModel = new UserModel();
    }

    public function kelolaPasien()
    {
        // Ambil semua data pasien dari database
        $data['pasien'] = $this->kelolaPasienModel->findAll();

        // Load view dengan data pasien
        return view('admin/dashboard/kelola_pasien', $data);
    }


    // Fungsi untuk menambahkan pasien
    public function tambahPasien()
    {
        // Ambil data input dari form
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');
        $nama = $this->request->getVar('nama');
        $alamat = $this->request->getVar('alamat');
        $no_ktp = $this->request->getVar('no_ktp');
        $no_hp = $this->request->getVar('no_hp');

        // Simpan data pengguna ke tabel 'users'
        $userData = [
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'pasien'
        ];
        $this->userModel->insert($userData);
        $userId = $this->userModel->getInsertID(); // ID pengguna yang baru dibuat

        // Membuat nomor rekam medis (format yyyymm-xxx)
        $bulanTahun = date('Ym'); // Contoh: 202412
        $lastPasien = $this->kelolaPasienModel->orderBy('id', 'DESC')->first(); // Pasien terakhir
        $nomorUrut = $lastPasien ? (int) substr($lastPasien['no_rm'], -3) + 1 : 1;
        $noRm = $bulanTahun . '-' . str_pad($nomorUrut, 3, '0', STR_PAD_LEFT);

        // Simpan data pasien ke tabel 'pasien'
        $pasienData = [
            'user_id' => $userId,
            'nama' => $nama,
            'alamat' => $alamat,
            'no_ktp' => $no_ktp,
            'no_hp' => $no_hp,
            'no_rm' => $noRm
        ];
        $this->kelolaPasienModel->insert($pasienData);

        // Redirect ke halaman daftar pasien dengan pesan sukses
        return redirect()->to('/admin/dashboard/kelola-pasien')->with('success', 'Data pasien berhasil ditambahkan.');
    }



    public function simpanPasien()
    {
        $postData = $this->request->getPost();

        // Simpan akun pasien ke tabel users
        $username = $postData['username'];
        $password = password_hash($postData['password'], PASSWORD_DEFAULT); // Enkripsi password
        $role = 'pasien';

        $userId = $this->userModel->saveUser([
            'username' => $username,
            'password' => $password,
            'role' => $role,
        ]);

        if (!$userId) {
            return redirect()->back()->with('error', 'Gagal menyimpan akun pasien!');
        }

        // Simpan data pasien ke tabel pasien
        $this->kelolaPasienModel->save([
            'user_id' => $userId,
            'nama' => $postData['nama'],
            'alamat' => $postData['alamat'],
            'no_hp' => $postData['no_hp'],
        ]);

        return redirect()->to('/admin/dashboard/kelola-pasien')->with('success', 'Data pasien berhasil disimpan!');
    }







    public function editPasien($id)
    {
        $pasien = $this->kelolaPasienModel->find($id);
        if (!$pasien) {
            return redirect()->to('/admin/dashboard/kelola-pasien')->with('error', 'Data pasien tidak ditemukan!');
        }

        $user = $this->userModel->find($pasien['user_id']);
        if (!$user) {
            return redirect()->to('/admin/dashboard/kelola-pasien')->with('error', 'Akun pasien tidak ditemukan!');
        }

        $data = [
            'editPasien' => array_merge($pasien, [
                'username' => $user['username'],
                'no_rm' => $pasien['no_rm']
            ]),
            'pasien' => $this->kelolaPasienModel->findAll()
        ];

        return view('admin/dashboard/kelola_pasien', $data);
    }




    public function updatePasien()
    {
        $postData = $this->request->getPost();

        // Update data pasien
        $this->kelolaPasienModel->update($postData['id'], [
            'nama' => $postData['nama'],
            'alamat' => $postData['alamat'],
            'no_ktp' => $postData['no_ktp'],
            'no_hp' => $postData['no_hp'],
        ]);

        // Cek apakah password baru diinput
        if (!empty($postData['password'])) {
            // Jika ada password baru, hash dan update
            $hashedPassword = password_hash($postData['password'], PASSWORD_DEFAULT);
            $this->userModel->update($postData['user_id'], [
                'password' => $hashedPassword
            ]);
        }

        // Update akun user
        $this->userModel->update($postData['user_id'], [
            'username' => $postData['username']
        ]);

        return redirect()->to('/admin/dashboard/kelola-pasien')->with('success', 'Data pasien berhasil diperbarui!');
    }












    // Menghapus data pasien
    public function hapusPasien($id)
    {
        // Dapatkan informasi pasien berdasarkan ID
        $pasien = $this->kelolaPasienModel->find($id);

        if (!$pasien) {
            return redirect()->to('/admin/dashboard/kelola-pasien')->with('error', 'Data pasien tidak ditemukan!');
        }

        // Hapus data pasien dari tabel pasien
        $this->kelolaPasienModel->delete($id);

        // Hapus akun user pasien dari tabel users
        $this->userModel->where('id', $pasien['user_id'])->delete();

        // Redirect dengan pesan sukses
        return redirect()->to('/admin/dashboard/kelola-pasien')->with('success', 'Data pasien dan akun pengguna berhasil dihapus!');
    }
}
