<?php

namespace App\Controllers\Dokter;

use App\Controllers\BaseController;
use App\Models\DaftarPoliModel;
use App\Models\PasienModel;
use App\Models\PeriksaModel;
use App\Models\KelolaObatModel;
use App\Models\DetailPeriksaModel;

class Pemeriksaan extends BaseController
{
    public function daftarPeriksa()
    {

        $id_dokter = session()->get('id_dokter'); // Ambil id_dokter dari sesion
        $daftarPoliModel = new DaftarPoliModel();
        $data['daftarPeriksa'] = $daftarPoliModel->getDaftarPeriksa($id_dokter);

        return view('dokter/dashboard/periksa_pasien', $data);
    }

    public function formPeriksa($id)
    {
        $daftarPoliModel = new DaftarPoliModel();
        $pasienModel = new PasienModel();
        $kelolaObatModel = new KelolaObatModel(); // Tambahkan model obat

        // Ambil data daftar poli berdasarkan ID
        $daftarPoli = $daftarPoliModel->find($id);

        if (!$daftarPoli) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Data dengan ID $id tidak ditemukan");
        }

        // Ambil data pasien berdasarkan ID
        $pasien = $pasienModel->find($daftarPoli['id_pasien']);

        // Set locale untuk bahasa Indonesia
        setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'indonesia');

        // Format tanggal hari ini
        $tanggalHariIni = strftime('%A, %d %B %Y', time());

        // Ambil data obat
        $obatList = $kelolaObatModel->findAll();

        $data = [
            'daftarPoli' => $daftarPoli,
            'pasien' => $pasien,

            'no_antrian' => $daftarPoli['no_antrian'], // Tambahkan no_antrian
            'no_rm' => $pasien['no_rm'],             // Tambahkan no_rm
            'nama' => $pasien['nama'],               // Tambahkan nama
            'keluhan' => $daftarPoli['keluhan'],     // Tambahkan keluhan
            'status' => $daftarPoli['status'],       // Tambahkan status
            'tanggal' => $tanggalHariIni,            // Tanggal dalam format Indonesia
            'obatList' => $obatList, // Tambahkan data obat ke view

        ];

        return view('dokter/dashboard/form_periksa', $data);
    }

    public function getPilihObat($id)
    {
        $kelolaObatModel = new \App\Models\KelolaObatModel();
        $obat = $kelolaObatModel->find($id);

        if (!$obat) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Obat tidak ditemukan'
            ]);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'data' =>  [
                'kemasan' => $obat['kemasan'],
                'harga' => $obat['harga']
            ]
        ]);
    }

    public function simpanPemeriksaan()
    {
        // Ambil data dari form
        $id_daftar_poli = $this->request->getPost('id_daftar_poli');  // ID dari daftar poli
        $catatan = $this->request->getPost('catatan');
        $obat_pilihan = $this->request->getPost('obat'); // Obat yang dipilih
        $total_biaya = str_replace([',', '.'], '', $this->request->getPost('biaya_periksa')); // Total biaya yang dihitung

        // Siapkan data untuk disimpan di tabel 'periksa'
        $data_periksa = [
            'id_daftar_poli' => $id_daftar_poli,
            'tgl_periksa' => date('Y-m-d H:i:s'),
            'catatan' => $catatan,
            'biaya_periksa' => $total_biaya
        ];

        // Simpan data ke tabel 'periksa'
        $periksaModel = new PeriksaModel();
        $periksaModel->savePeriksa($data_periksa);

        // // Ambil ID dari periksa yang baru saja disimpan
        $id_periksa = $periksaModel->getInsertID();

        // Siapkan data untuk disimpan di tabel 'detail_periksa'
        $detail_periksa_data = [];
        if (!empty($obat_pilihan)) {
            foreach ($obat_pilihan as $obat_id) {
                $detail_periksa_data[] = [
                    'id_periksa' => $id_periksa,
                    'id_obat' => $obat_id
                ];
            }
        } else {
            throw new \Exception('Tidak ada obat yang dipilih.');
        }

        // Simpan data ke tabel 'detail_periksa'
        $detailPeriksaModel = new DetailPeriksaModel();
        $detailPeriksaModel->saveDetail($detail_periksa_data);
        // Create an instance of DaftarPoliModel
        $daftarPoliModel = new DaftarPoliModel();
        $daftarPoliModel->update($id_daftar_poli, ['status' => 'Selesai']);

        // Redirect atau tampilkan pesan sukses
        return redirect()->to('/dokter/dashboard/periksa-pasien')->with('success', 'Pemeriksaan berhasil disimpan!');
    }


    public function editPeriksa($id)
    {
        $daftarPoliModel = new DaftarPoliModel();
        $pasienModel = new PasienModel();
        $kelolaObatModel = new KelolaObatModel();
        $periksaModel = new PeriksaModel();
        $detailPeriksaModel = new DetailPeriksaModel();

        // Get periksa data
        $periksa = $periksaModel->where('id_daftar_poli', $id)->first();
        if (!$periksa) {
            return redirect()->back()->with('error', 'Data pemeriksaan tidak ditemukan');
        }

        // Get daftar poli data
        $daftarPoli = $daftarPoliModel->find($id);
        if (!$daftarPoli) {
            return redirect()->back()->with('error', 'Data daftar poli tidak ditemukan');
        }

        // Get patient data
        $pasien = $pasienModel->find($daftarPoli['id_pasien']);

        // Get selected medicines
        $selectedObat = $detailPeriksaModel->where('id_periksa', $periksa['id'])
            ->join('obat', 'obat.id = detail_periksa.id_obat')
            ->select('obat.*')
            ->findAll();

        // Get all medicines for dropdown
        $obatList = $kelolaObatModel->findAll();

        // Format date to Indonesian
        setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'indonesia');
        $tanggalHariIni = strftime('%A, %d %B %Y', time());

        $data = [
            'periksa' => $periksa,
            'daftarPoli' => $daftarPoli,
            'pasien' => $pasien,
            'selectedObat' => $selectedObat,
            'obatList' => $obatList,
            'tanggal' => $tanggalHariIni
        ];

        return view('dokter/dashboard/edit_periksa', $data);
    }

    public function updatePeriksa()
    {
        $periksaModel = new PeriksaModel();
        $detailPeriksaModel = new DetailPeriksaModel();
        $daftarPoliModel = new DaftarPoliModel();

        // Get form data
        $id_periksa = $this->request->getPost('id');
        $catatan = $this->request->getPost('catatan');
        $obat_pilihan = $this->request->getPost('obat');
        $biaya_periksa = str_replace([',', '.'], '', $this->request->getPost('biaya_periksa'));

        // Begin transaction
        $db = db_connect();
        $db->transBegin();

        try {
            // Update periksa data
            $periksaModel->update($id_periksa, [
                'catatan' => $catatan,
                'biaya_periksa' => $biaya_periksa
            ]);

            // Delete existing detail periksa
            $detailPeriksaModel->where('id_periksa', $id_periksa)->delete();

            // Insert new detail periksa
            if (!empty($obat_pilihan)) {
                $detail_data = [];
                foreach ($obat_pilihan as $obat_id) {
                    $detail_data[] = [
                        'id_periksa' => $id_periksa,
                        'id_obat' => $obat_id
                    ];
                }
                $detailPeriksaModel->insertBatch($detail_data);
            }

            // Get periksa data to update daftar_poli status
            $periksa = $periksaModel->find($id_periksa);
            if ($periksa) {
                $daftarPoliModel->update($periksa['id_daftar_poli'], ['status' => 'Selesai']);
            }

            $db->transCommit();
            return redirect()->to('/dokter/dashboard/periksa-pasien')
                ->with('success', 'Data pemeriksaan berhasil diperbarui');
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage());
        }
    }

    public function getSelectedObat($id_periksa)
    {
        $detailPeriksaModel = new DetailPeriksaModel();
        $selectedObat = $detailPeriksaModel->where('id_periksa', $id_periksa)
            ->join('obat', 'obat.id = detail_periksa.id_obat')
            ->select('obat.*')
            ->findAll();

        return $this->response->setJSON([
            'status' => 'success',
            'data' => $selectedObat
        ]);
    }
}
