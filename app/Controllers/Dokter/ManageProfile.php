<?php

namespace App\Controllers\Dokter;

use App\Controllers\BaseController;
use App\Models\ProfileModel;
use App\Models\KelolaPoliModel;
use App\Models\DashboardDokterModel;
use App\Models\UserModel;
use App\Models\DokterModel;

class ManageProfile extends BaseController
{
    protected $profileModel;
    protected $pilihPoli;

    public function __construct()
    {
        $this->profileModel = new ProfileModel();
        $this->pilihPoli = new KelolaPoliModel();
    }

    public function profile()
    {
        // Ambil ID user dari session
        $userId = session()->get('user_id');

        // Ambil data profil berdasarkan user ID
        $data['profile'] = $this->profileModel->getProfile($userId);
        $data['poli'] = $this->pilihPoli->getAllPoli(); // Ambil semua data poli

        return view('dokter/dashboard/manage_profile', $data);
    }

    public function update()
    {
        // Ambil data dari form
        $id = $this->request->getPost('id');
        $data = [
            'nama' => $this->request->getPost('nama_dokter'),
            'alamat' => $this->request->getPost('alamat_dokter'),
            'no_hp' => $this->request->getPost('telepon_dokter'),
            'id_poli' => $this->request->getPost('id_poli'),
        ];

        // Update data dokter
        $this->profileModel->updateProfile($id, $data);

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

        return redirect()->to('/dokter/dashboard/manage-profile')->with('success', 'Data berhasil diperbarui!');
    }
}
