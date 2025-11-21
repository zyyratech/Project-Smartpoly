<?= $this->extend('dokter/layout') ?>
<?= $this->section('content') ?>

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Pemeriksaan Pasien</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('/dokter/dashboard'); ?>">Home</a></li>
                        <li class="breadcrumb-item active">Pemeriksaan Pasien</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Pemeriksaan Pasien</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr style="text-align: center;">
                                <th>No. Antrian</th>
                                <th>Nama Pasien</th>
                                <th>No. Rekam Medis</th>
                                <th>Keluhan</th>
                                <th>Status</th>
                                <th>Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($daftarPeriksa as $periksa): ?>
                                <tr>
                                    <td style="text-align: center;"><?= $periksa['no_antrian']; ?></td>
                                    <td><?= $periksa['nama']; ?></td>
                                    <td style="text-align: center;"><?= $periksa['no_rm']; ?></td>
                                    <td><?= $periksa['keluhan']; ?></td>
                                    <td style="text-align: center;">
                                        <?php if ($periksa['status'] === 'Menunggu'): ?>
                                            <span class="badge bg-secondary">Menunggu</span>
                                        <?php elseif ($periksa['status'] === 'Sedang Diperiksa'): ?>
                                            <span class="badge bg-warning">Sedang Diperiksa</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Selesai</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="text-align: center;">
                                        <?php if ($periksa['status'] === 'Menunggu'): ?>
                                            <a href="<?= base_url('/dokter/dashboard/periksa-pasien/periksa/' . $periksa['id']) ?>" class="btn btn-primary btn-sm"><i class="fas fa-stethoscope"></i> Periksa</a>
                                        <?php elseif ($periksa['status'] === 'Sedang Diperiksa'): ?>
                                            <a href="#" class="btn btn-success btn-sm"><i class="fas fa-arrow-right"></i> Lanjutkan</a>
                                        <?php else: ?>
                                            <a href="<?= base_url('/dokter/dashboard/periksa-pasien/edit-periksa/' . $periksa['id']) ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Edit</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div><!-- /.container-fluid -->
    </section>


    <!-- /.content -->

</div>

<?= $this->endSection() ?>