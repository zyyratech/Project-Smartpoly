<?= $this->extend('dokter/layout') ?>
<?= $this->section('content') ?>

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Dashboard</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('/dokter/dashboard'); ?>">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Small boxes (Stat box) -->
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3><?= esc($jumlahDokter) ?></h3>
                            <p>Dokter</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-ios-medkit"></i>
                        </div>
                        <a href="#" class="small-box-footer"><i class="fas"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3><?= esc($jumlahPasien) ?></h3>
                            <p>Pasien</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-ios-people"></i>
                        </div>
                        <a href="#" class="small-box-footer"><i class="fas"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3><?= esc($jumlahPoli) ?></h3>
                            <p>Poli</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-ios-home"></i>
                        </div>
                        <a href="#" class="small-box-footer"><i class="fas"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3><?= esc($jumlahObat) ?></h3>
                            <p>Obat-obatan</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-ios-flask"></i>
                        </div>
                        <a href="#" class="small-box-footer"><i class="fas"></i></a>
                    </div>
                </div>
            </div>

            <!-- /.row -->

            <!-- Daftar Jadwal Periksa -->
            <div class="card mt-4">
                <div class="card-header">
                    <h3 class="card-title">Jadwal Dokter</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr class="text-center">
                                <th>No</th>
                                <th>Nama Dokter</th>
                                <th>Poli</th>
                                <th>Hari</th>
                                <th>Jam Mulai</th>
                                <th>Jam Selesai</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($jadwalPeriksa)): ?>
                                <?php foreach ($jadwalPeriksa as $index => $jadwal): ?>
                                    <tr>
                                        <td style="text-align: center;"><?= $index + 1 ?></td>
                                        <td><?= esc($jadwal['nama_dokter']) ?></td>
                                        <td><?= esc($jadwal['nama_poli']) ?></td>
                                        <td><?= esc($jadwal['hari']) ?></td>
                                        <td><?= date('H:i', strtotime($jadwal['jam_mulai'])) ?></td>
                                        <td><?= date('H:i', strtotime($jadwal['jam_selesai'])) ?></td>
                                        <td style="text-align: center;">
                                            <?php if ($jadwal['status'] === 'aktif'): ?>
                                                <span class="badge badge-success">Aktif</span>
                                            <?php else: ?>
                                                <span class="badge badge-secondary">Tidak Aktif</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center;">Tidak ada jadwal periksa tersedia.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
    <!-- /.content -->
</div>

<?= $this->endSection() ?>