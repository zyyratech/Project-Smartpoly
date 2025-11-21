<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Detail Pemeriksaan Pasien</title>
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
            width: 35%;
        }

        .status-badge {
            background-color: #ffc107;
            color: #000;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>Detail Pemeriksaan Pasien</h2>
    </div>

    <table>
        <tr>
            <th>Nama Pasien</th>
            <td><?= $riwayat['nama_pasien'] ?></td>
        </tr>
        <tr>
            <th>No. Rekam Medis</th>
            <td><?= $riwayat['no_rm'] ?></td>
        </tr>
        <tr>
            <th>No. Antrian</th>
            <td><?= $riwayat['no_antrian'] ?></td>
        </tr>
        <tr>
            <th>Keluhan</th>
            <td><?= $riwayat['keluhan'] ?></td>
        </tr>
        <tr>
            <th>Poli</th>
            <td><?= $riwayat['nama_poli'] ?></td>
        </tr>
        <tr>
            <th>Dokter</th>
            <td><?= $riwayat['nama_dokter'] ?></td>
        </tr>
        <tr>
            <th>Jadwal</th>
            <td><?= $riwayat['hari'] ?>, <?= $riwayat['jam_mulai'] ?> - <?= $riwayat['jam_selesai'] ?></td>
        </tr>
        <tr>
            <th>Status</th>
            <td><span class="status-badge"><?= $riwayat['status'] ?></span></td>
        </tr>
        <tr>
            <th>Waktu Pendaftaran</th>
            <td><?= date('d/m/Y | H:i', strtotime($riwayat['created_at'])) ?></td>
        </tr>
    </table>
</body>

</html>