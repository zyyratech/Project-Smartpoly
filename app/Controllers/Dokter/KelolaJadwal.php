<?php

namespace App\Controllers\Dokter;

use App\Controllers\BaseController;
use App\Models\KelolaJadwalModel;
use App\Models\UserModel;

class KelolaJadwal extends BaseController
{
    protected $kelolaJadwalModel;
    protected $jadwalModel;

    public function __construct()
    {
        $this->jadwalModel = new KelolaJadwalModel();
        $this->kelolaJadwalModel = new KelolaJadwalModel();
    }

    public function kelolaJadwal()
    {
        // Ambil ID dokter dari session
        $id_dokter = session()->get('id_dokter');

        if (!$id_dokter) {
            // Jika dokter tidak ditemukan dalam session, redirect ke login
            session()->setFlashdata('error', 'Anda belum login sebagai dokter.');
            return redirect()->to(base_url('/auth/login'));
        }

        // Ambil jadwal berdasarkan ID dokter yang sedang login
        $data['jadwal'] = $this->jadwalModel->getJadwalByDokter($id_dokter);

        return view('dokter/dashboard/kelola_jadwal', $data);
    }

    public function hapusJadwal($id)
    {
        $jadwal = $this->jadwalModel->find($id);
        $id_dokter = session()->get('id_dokter');

        if ($jadwal && $jadwal['id_dokter'] == $id_dokter) {
            $this->jadwalModel->delete($id);
            session()->setFlashdata('success', 'Jadwal berhasil dihapus.');
        } else {
            session()->setFlashdata('error', 'Jadwal tidak ditemukan atau Anda tidak memiliki hak akses untuk menghapusnya.');
        }

        return redirect()->to(base_url('/dokter/dashboard/kelola-jadwal'));
    }

    public function tambahJadwal()
    {
        // Ambil ID dokter dari session
        $id_dokter = session()->get('id_dokter');

        if (!$id_dokter) {
            session()->setFlashdata('error', 'Anda belum login sebagai dokter.');
            return redirect()->to(base_url('/auth/login'));
        }

        $hari = $this->request->getPost('hari');
        $existing = $this->jadwalModel->checkExistingJadwal($hari, $id_dokter);

        if (!empty($existing)) {
            session()->setFlashdata('error', 'Jadwal untuk hari yang dipilih sudah ada.');
            return redirect()->to(base_url('/dokter/dashboard/kelola-jadwal'));
        }

        // Ambil data dari input form
        $status = $this->request->getPost('status');

        // Ambil data dari formulir input
        $data = [
            'id_dokter' => $id_dokter,
            'hari' => $this->request->getPost('hari'),
            'jam_mulai' => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai'),
            'status' => $this->request->getPost('status'),
        ];

        // Jika status adalah "aktif", ubah jadwal lain menjadi "tidak aktif"
        if ($status === 'aktif') {
            $this->jadwalModel->where('id_dokter', $id_dokter)->set(['status' => 'tidak aktif'])->update();
        }

        if ($this->jadwalModel->insert($data)) {
            session()->setFlashdata('success', 'Jadwal berhasil ditambahkan.');
        } else {
            session()->setFlashdata('error', 'Gagal menambahkan jadwal.');
        }

        return redirect()->to(base_url('/dokter/dashboard/kelola-jadwal'));
    }

    public function editJadwal()
    {

        $jadwal_id = $this->request->getPost('jadwal_id');
        $hari = $this->request->getPost('hari');
        $id_dokter = session()->get('id_dokter');

        $existing = $this->jadwalModel->checkExistingJadwal($hari, $id_dokter, $jadwal_id);

        if (!empty($existing)) {
            session()->setFlashdata('error', 'Jadwal untuk hari yang dipilih sudah ada.');
            return redirect()->to(base_url('/dokter/dashboard/kelola-jadwal'));
        }


        $rules = [
            'jadwal_id' => 'required|numeric',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'status' => 'required'
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', 'Validasi gagal. Pastikan semua field terisi dengan benar.');
            return redirect()->to(base_url('/dokter/dashboard/kelola-jadwal'));
        }

        $jadwalId = $this->request->getPost('jadwal_id');
        $jadwal = $this->jadwalModel->find($jadwalId);
        $loggedInDokterId = session()->get('id_dokter');

        if (!$jadwal || $jadwal['id_dokter'] != $loggedInDokterId) {
            session()->setFlashdata('error', 'Jadwal tidak ditemukan atau Anda tidak memiliki akses untuk mengedit jadwal ini.');
            return redirect()->to(base_url('/dokter/dashboard/kelola-jadwal'));
        }

        $status = $this->request->getPost('status');
        $data = [
            'hari' => $this->request->getPost('hari'),
            'jam_mulai' => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai'),
            'status' => $this->request->getPost('status')
        ];

        // Jika status adalah "aktif", ubah jadwal lain menjadi "tidak aktif"
        if ($status === 'aktif') {
            $this->jadwalModel->where('id_dokter', $loggedInDokterId)->set(['status' => 'tidak aktif'])->update();
        }

        if ($this->jadwalModel->update($jadwalId, $data)) {
            session()->setFlashdata('success', 'Jadwal berhasil diperbarui.');
        } else {
            session()->setFlashdata('error', 'Gagal memperbarui jadwal.');
        }

        return redirect()->to(base_url('/dokter/dashboard/kelola-jadwal'));
    }

    public function checkHari()
    {
        if ($this->request->isAJAX()) {
            $hari = $this->request->getPost('hari');
            $jadwal_id = $this->request->getPost('jadwal_id'); // For edit mode
            $id_dokter = session()->get('id_dokter');

            $existing = $this->jadwalModel->checkExistingJadwal($hari, $id_dokter, $jadwal_id);

            return $this->response->setJSON([
                'exists' => !empty($existing)
            ]);
        }
    }
}
