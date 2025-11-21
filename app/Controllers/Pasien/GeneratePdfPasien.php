<?php
// GeneratePdfPasien.php
namespace App\Controllers\Pasien;

use App\Controllers\BaseController;
use App\Models\PdfPasienModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class GeneratePdfPasien extends BaseController
{
    public function generatePdf()
    {
        $daftar_poli_id = $this->request->getPost('id');
        $pdfModel = new PdfPasienModel();

        $riwayat = $pdfModel->getRiwayatPeriksaSiPasien($daftar_poli_id);

        if ($riwayat) {
            // Process obat details
            $obatList = [];
            if ($riwayat['obat_detail']) {
                $obatItems = explode('||', $riwayat['obat_detail']);
                foreach ($obatItems as $item) {
                    list($nama, $kemasan, $harga) = explode('|', $item);
                    $obatList[] = [
                        'nama_obat' => $nama,
                        'kemasan' => $kemasan,
                        'harga' => (int)$harga
                    ];
                }
            }

            $totalObat = array_sum(array_column($obatList, 'harga'));
            $biayaPeriksa = 150000; // Fixed consultation fee

            $data = [
                'riwayat' => $riwayat,
                'obatList' => $obatList,
                'totalObat' => $totalObat,
                'biayaPeriksa' => $biayaPeriksa,
                'totalKeseluruhan' => $biayaPeriksa + $totalObat
            ];

            // Initialize Dompdf
            $options = new Options();
            $options->set('isHtml5ParserEnabled', true);
            $options->set('isPhpEnabled', true);

            $dompdf = new Dompdf($options);

            // Load the view into PDF
            $html = view('pasien/dashboard/cetak_riwayat', $data);

            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            // Generate PDF filename
            $filename = 'Riwayat_Periksa_' . $riwayat['no_rm'] . '_' . date('Y-m-d') . '.pdf';

            // Download the PDF
            return $dompdf->stream($filename, ['Attachment' => true]);
        }

        return $this->response->setJSON(['error' => 'Data not found']);
    }
}
