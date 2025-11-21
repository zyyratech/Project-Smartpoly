<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Riwayat Pemeriksaan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table,
        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        th {
            background-color: #f4f4f4;
            font-weight: bold;
        }

        .section-title {
            margin-top: 20px;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .total-row {
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>Riwayat Pemeriksaan Pasien</h2>
    </div>

    <div class="section-title">Informasi Pasien</div>
    <table>
        <tr>
            <th width="30%">Nama Pasien</th>
            <td><?= $riwayat['nama_pasien'] ?></td>
        </tr>
        <tr>
            <th>No. RM</th>
            <td><?= $riwayat['no_rm'] ?></td>
        </tr>
    </table>

    <div class="section-title">Informasi Pemeriksaan</div>
    <table>
        <tr>
            <th width="30%" style="text-align: left;">Tanggal Periksa</th>
            <td><?= date('d/m/Y', strtotime($riwayat['tgl_periksa'])) ?></td>
        </tr>
        <tr>
            <th style="text-align: left;">Keluhan</th>
            <td><?= $riwayat['keluhan'] ?></td>
        </tr>
        <tr>
            <th style="text-align: left;">Catatan</th>
            <td><?= $riwayat['catatan'] ?></td>
        </tr>
        <tr>
            <th style="text-align: left;">Biaya Pemeriksaan</th>
            <td>Rp <?= number_format($biayaPeriksa, 0, ',', '.') ?></td>
        </tr>
    </table>

    <div class="section-title">Obat yang Diberikan</div>
    <table>
        <thead>
            <tr>
                <th width="10%">No</th>
                <th width="35%">Nama Obat</th>
                <th width="25%">Kemasan</th>
                <th width="30%">Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            foreach ($obatList as $obat): ?>
                <tr>
                    <td style="text-align: center;"><?= $no++ ?></td>
                    <td><?= $obat['nama_obat'] ?></td>
                    <td><?= $obat['kemasan'] ?></td>
                    <td>Rp <?= number_format($obat['harga'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
            <tr class="total-row">
                <td colspan="3" style="text-align: center;">Total Biaya Obat</td>
                <td>Rp <?= number_format($totalObat, 0, ',', '.') ?></td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">Total Biaya Keseluruhan</div>
    <table>
        <tr>
            <th width="70%" style="text-align: left;">Biaya Pemeriksaan</th>
            <td>Rp <?= number_format($biayaPeriksa, 0, ',', '.') ?></td>
        </tr>
        <tr>
            <th style="text-align: left;">Total Biaya Obat</th>
            <td>Rp <?= number_format($totalObat, 0, ',', '.') ?></td>
        </tr>
        <tr class="total-row">
            <th style="text-align: left;">Total Keseluruhan</th>
            <td>Rp <?= number_format($totalKeseluruhan, 0, ',', '.') ?></td>
        </tr>
    </table>
</body>

</html>