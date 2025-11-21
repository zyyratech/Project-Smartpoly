<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>


<!-- ini adalah isi Konten Kelola Obat -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Kelola Obat</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('/admin/dashboard'); ?>">Home</a></li>
                        <li class="breadcrumb-item active">Kelola Obat</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">

            <div class="row">
                <!-- Form Input untuk tambah Obat -->
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><?= isset($obat) ? 'Edit Data Obat' : 'Form Tambah Obat' ?></h3>
                        </div>
                        <div class="card-body">
                            <form action="<?= isset($obat) ? base_url('/admin/dashboard/update-obat/' . $obat['id']) : base_url('/admin/dashboard/tambah-obat') ?>" method="POST">
                                <div class="mb-3">
                                    <label for="nama_obat" class="form-label">Nama Obat</label>
                                    <input type="text" class="form-control" id="nama_obat" name="nama_obat" value="<?= isset($obat) ? $obat['nama_obat'] : '' ?> " required>
                                </div>
                                <div class="mb-3">
                                    <label for="kemasan" class="form-label">Kemasan</label>
                                    <input type="text" class="form-control" id="kemasan" name="kemasan" value="<?= isset($obat) ? $obat['kemasan'] : '' ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="harga" class="form-label">Harga</label>
                                    <input type="number" class="form-control" id="harga" name="harga" value="<?= isset($obat) ? $obat['harga'] : '' ?>" required>
                                </div>


                                <?php if (isset($obat)): ?>
                                    <!-- Tombol untuk update dan batal -->
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                    <a href="<?= base_url('/admin/dashboard/kelola-obat') ?>" class="btn btn-secondary">Batal</a>
                                <?php else: ?>
                                    <!-- Tombol untuk tambah poli -->
                                    <button type="submit" class="btn btn-primary">Tambah</button>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Tabel Daftar Obat -->
                <div class="col-12 mt-4">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Daftar Obat</h3>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th style="width: 10px">No</th>
                                        <th style="text-align: center;">Nama Obat</th>
                                        <th style="text-align: center;">Kemasan</th>
                                        <th style="text-align: center;">Harga</th>
                                        <th style="text-align: center;">Kelola</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($obats as $obat) : ?>
                                        <tr>
                                            <td style="text-align: center;"><?= $no++; ?></td>
                                            <td><?= $obat['nama_obat']; ?></td>
                                            <td><?= $obat['kemasan']; ?></td>
                                            <td>Rp <?= number_format($obat['harga'], 0, ',', '.'); ?></td>
                                            <td style="text-align: center;">
                                                <a href="<?= base_url(' /admin/dashboard/edit-obat/' . $obat['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                                                <a href="<?= base_url('/admin/dashboard/hapus-obat/' . $obat['id']) ?>" class="btn btn-danger btn-sm">Hapus</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>


                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
    </section>
    <!-- /.content -->
</div>


<?= $this->endSection() ?>