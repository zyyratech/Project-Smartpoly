<?php

namespace App\Controllers\Pasien;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\ProfilePasienModel;

class ManageProfilePasien extends BaseController
{
    protected $profilePasienModel;

    public function __construct()
    {
        $this->profilePasienModel = new ProfilePasienModel();
    }

    //Ini adalah Mengarahkan halaman Dashboard Admin
    public function profilePasien()
    {

        // Ambil ID user dari session
        $userId = session()->get('user_id');

        // Ambil data profil berdasarkan user ID
        $data['profilePasien'] = $this->profilePasienModel->getProfilePasien($userId);

        return view('pasien/dashboard/profile_pasien', $data);
    }

    public function updateProfilePasien()
    {
        // Ambil data dari form
        $id = $this->request->getPost('id');
        $data = [
            'nama' => $this->request->getPost('nama_pasien'),
            'alamat' => $this->request->getPost('alamat_pasien'),
            'no_ktp' => $this->request->getPost('ktp_pasien'),
            'no_hp' => $this->request->getPost('telepon_pasien'),
        ];

        // Update data dokter
        $this->profilePasienModel->updateProfilePasien($id, $data);

        // Update data user (username & password)
        $userModel = model('UserModel');
        $userData = [
            'username' => $this->request->getPost('username'),
        ];

        // Jika password tidak kosong, tambahkan ke data yang diupdate
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $userData['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $userModel->update(session()->get('user_id'), $userData);

        return redirect()->to('/pasien/dashboard/manage-profile-pasien')->with('success', 'Data berhasil diperbarui!');
    }
}
