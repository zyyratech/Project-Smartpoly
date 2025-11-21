<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KelolaPoliModel;

class KelolaPoli extends BaseController
{



    //Ini adalah Mengarahkan halaman Konten Kelola Dokter di dashboard admin
    protected $kelolaPoliModel;

    /**
     * Constructor untuk membuat instance model KelolaPoliModel.
     * Digunakan untuk mengambil data poli dari database.
     */
    public function __construct()
    {
        // Membuat instance dari model KelolaPoliModel
        $this->kelolaPoliModel = new KelolaPoliModel();
    }

    // Menampilkan halaman Kelola Poli
    public function kelolaPoli()
    {
        // Mengambil semua data poli dari model
        $data['polis'] = $this->kelolaPoliModel->findAll();

        // Mengirimkan data ke tampilan (view)
        return view('admin/dashboard/kelola_poli', $data);
    }

    // Mengambil data untuk di edit
    public function tambahPoli()
    {
        // Validasi input
        $this->validate([
            'nama_poli' => 'required',
            'keterangan' => 'required',
        ]);

        // Ambil data dari form
        $data = [
            'nama_poli' => $this->request->getPost('nama_poli'),
            'keterangan' => $this->request->getPost('keterangan'),
        ];

        // Simpan data ke database
        $kelolaPoliModel = new KelolaPoliModel();
        $kelolaPoliModel->insert($data);

        // Redirect ke halaman kelola poli setelah menyimpan data
        return redirect()->to('/admin/dashboard/kelola-poli');
    }


    // Fungsi untuk mengambil data yang akan diedit
    public function editPoli($id)
    {
        // Mengambil data berdasarkan ID untuk diedit
        $data['poli'] = $this->kelolaPoliModel->find($id);  // Ini menyimpan data yang akan diedit

        // Tambahkan baris ini untuk mengirimkan semua data polis
        $data['polis'] = $this->kelolaPoliModel->findAll();

        // Pastikan data ditemukan
        if (!$data['poli']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Data Poli dengan ID $id tidak ditemukan");
        }

        // Kirimkan data ke view
        return view('admin/dashboard/kelola_poli', $data);
    }
    // Fungsi untuk update data
    public function updatePoli($id)
    {
        // Validasi input
        $this->validate([
            'nama_poli' => 'required',
            'keterangan' => 'required',
        ]);

        // Ambil data dari form
        $data = [
            'nama_poli' => $this->request->getPost('nama_poli'),
            'keterangan' => $this->request->getPost('keterangan'),
        ];

        // Update data pada database berdasarkan ID
        $this->kelolaPoliModel->update($id, $data);

        // Redirect ke halaman kelola poli setelah mengupdate data
        return redirect()->to('/admin/dashboard/kelola-poli');
    }



    // Fungsi untuk menghapus data
    public function hapusPoli($id)
    {
        // Menghapus data berdasarkan id
        $this->kelolaPoliModel->delete($id);

        // Redirect ke halaman kelola poli setelah menghapus data
        return redirect()->to('/admin/dashboard/kelola-poli')->with('success', 'Data berhasil dihapus');
    }
}
