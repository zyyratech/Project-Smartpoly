<?php

namespace App\Models;

use CodeIgniter\Model;

class ProfilePasienModel extends Model
{
    protected $table = 'pasien';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'nama', 'alamat', 'no_ktp', 'no_hp', 'no_rm'];

    public function getProfilePasien($userId)
    {
        return $this->db->table($this->table)
            ->select('pasien.*, users.username, users.password')
            ->join('users', 'users.id = pasien.user_id')
            ->where('users.id', $userId)
            ->get()
            ->getRowArray();
    }


    public function updateProfilePasien($id, $data)
    {
        return $this->update($id, $data);
    }
}
