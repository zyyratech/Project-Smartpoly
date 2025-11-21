<?php

namespace App\Models;

use CodeIgniter\Model;

class ProfileModel extends Model
{
    protected $table = 'dokter';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'alamat', 'no_hp', 'user_id', 'id_poli'];


    public function getProfile($userId)
    {
        return $this->db->table($this->table)
            ->select('dokter.*, users.username, users.password, poli.nama_poli')
            ->join('users', 'users.id = dokter.user_id')
            ->join('poli', 'poli.id = dokter.id_poli')
            ->where('users.id', $userId)
            ->get()
            ->getRowArray();
    }

    public function updateProfile($id, $data)
    {
        return $this->update($id, $data);
    }
}
