<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KelolaObatModel;

class KelolaObat extends BaseController
{

    protected $kelolaObatModel;

    public function __construct()
    {
        $this->kelolaObatModel = new KelolaObatModel();
    }

    public function kelolaObat()
    {
        $data['obats'] = $this->kelolaObatModel->findAll();
        return view('admin/dashboard/kelola_obat', $data);
    }

    public function tambahObat()
    {

        $this->validate([
            'nama_obat' => 'required',
            'kemasan' => 'required',
            'harga' => 'required',
        ]);

        $data = [
            'nama_obat' => $this->request->getPost('nama_obat'),
            'kemasan' => $this->request->getPost('kemasan'),
            'harga' => $this->request->getPost('harga'),
        ];

        $kelolaObatModel = new KelolaObatModel();
        $kelolaObatModel->insert($data);

        return redirect()->to('/admin/dashboard/kelola-obat')->with('success', 'Obat berhasil ditambahkan.');
    }





    // Fungsi untuk mengambil data yang akan diedit
    public function editObat($id)
    {
        // Mengambil data berdasarkan ID untuk diedit
        $data['obat'] = $this->kelolaObatModel->find($id);  // Ini menyimpan data yang akan diedit

        // Tambahkan baris ini untuk mengirimkan semua data polis
        $data['obats'] = $this->kelolaObatModel->findAll();

        // Pastikan data ditemukan
        if (!$data['obat']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Data Poli dengan ID $id tidak ditemukan");
        }

        // Kirimkan data ke view
        return view('admin/dashboard/kelola_obat', $data);
    }
    // Fungsi untuk update data
    public function updateObat($id)
    {
        // Validasi input
        $this->validate([
            'nama_obat' => 'required',
            'kemasan' => 'required',
            'harga' => 'required',
        ]);

        // Ambil data dari form
        $data = [
            'nama_obat' => $this->request->getPost('nama_obat'),
            'kemasan' => $this->request->getPost('kemasan'),
            'harga' => $this->request->getPost('harga'),

        ];

        // Update data pada database berdasarkan ID
        $this->kelolaObatModel->update($id, $data);

        // Redirect ke halaman kelola poli setelah mengupdate data
        return redirect()->to('/admin/dashboard/kelola-obat');
    }







    public function hapusObat($id)
    {
        // Menghapus data berdasarkan id
        $this->kelolaObatModel->delete($id);

        // Redirect ke halaman kelola poli setelah menghapus data
        return redirect()->to('/admin/dashboard/kelola-obat')->with('success', 'Data berhasil dihapus');
    }
}
