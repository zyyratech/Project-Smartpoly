<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KelolaDokterModel;
use App\Models\UserModel;

class KelolaDokter extends BaseController
{
    protected $kelolaDokterModel;
    protected $userModel;

    public function __construct()
    {
        $this->kelolaDokterModel = new KelolaDokterModel();
        $this->userModel = new UserModel();
    }

    // Menampilkan halaman Kelola Dokter
    public function kelolaDokter()
    {
        $db = \Config\Database::connect();
        $data['dokter'] = $this->kelolaDokterModel->getDokterWithPoli();
        $data['poli'] = $db->table('poli')->get()->getResultArray(); // Tambahkan data poli
        return view('admin/dashboard/kelola_dokter', $data);
    }

    // Menampilkan form tambah dokter
    public function tambahDokter()
    {
        // Ambil data poli untuk dropdown select
        $db = \Config\Database::connect();
        $data['poli'] = $db->table('poli')->get()->getResultArray();
        return view('admin/dashboard/tambah_dokter', $data);
    }

    // Menyimpan data dokter dan user baru
    public function simpanDokter()
    {
        $postData = $this->request->getPost();

        // Simpan akun dokter ke tabel users
        $username = $postData['username'];
        $password = password_hash($postData['password'], PASSWORD_DEFAULT); // Enkripsi password
        $role = 'dokter';

        $userId = $this->userModel->saveUser([
            'username' => $username,
            'password' => $password,
            'role' => $role,
        ]);

        // Simpan data dokter ke tabel dokter
        $this->kelolaDokterModel->saveDokter([
            'user_id' => $userId,
            'nama' => $postData['nama'],
            'alamat' => $postData['alamat'],
            'no_hp' => $postData['no_hp'],
            'id_poli' => $postData['id_poli'],
        ]);

        return redirect()->to('/admin/dashboard/kelola-dokter')->with('success', 'Data dokter berhasil ditambahkan!');
    }




    public function editDokter($id)
    {
        $dokter = $this->kelolaDokterModel->find($id);
        if (!$dokter) {
            return redirect()->to('/admin/dashboard/kelola-dokter')->with('error', 'Data dokter tidak ditemukan!');
        }

        $user = $this->userModel->find($dokter['user_id']);
        if (!$user) {
            return redirect()->to('/admin/dashboard/kelola-dokter')->with('error', 'Akun dokter tidak ditemukan!');
        }

        $data = [
            'editDokter' => array_merge($dokter, ['username' => $user['username']]),
            'poli' => \Config\Database::connect()->table('poli')->get()->getResultArray(),
            'dokter' => $this->kelolaDokterModel->getDokterWithPoli()
        ];

        return view('admin/dashboard/kelola_dokter', $data);
    }

    public function updateDokter()
    {
        $postData = $this->request->getPost();

        // Update data dokter
        $this->kelolaDokterModel->update($postData['id'], [
            'nama' => $postData['nama'],
            'alamat' => $postData['alamat'],
            'no_hp' => $postData['no_hp'],
            'id_poli' => $postData['id_poli']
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

        return redirect()->to('/admin/dashboard/kelola-dokter')->with('success', 'Data dokter berhasil diperbarui!');
    }


    // Menghapus data dokter
    public function hapusDokter($id)
    {
        // Dapatkan informasi dokter berdasarkan ID
        $dokter = $this->kelolaDokterModel->find($id);

        if (!$dokter) {
            return redirect()->to('/admin/dashboard/kelola-dokter')->with('error', 'Data dokter tidak ditemukan!');
        }

        // Hapus data dokter dari tabel dokter
        $this->kelolaDokterModel->delete($id);

        // Hapus akun user dokter dari tabel users
        $this->userModel->where('id', $dokter['user_id'])->delete();

        // Redirect dengan pesan sukses
        return redirect()->to('/admin/dashboard/kelola-dokter')->with('success', 'Data dokter dan akun pengguna berhasil dihapus!');
    }
}
