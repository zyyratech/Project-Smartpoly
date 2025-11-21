<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>


<!-- ini adalah isi Konten Kelola Poli -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Kelola Poli</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('/admin/dashboard'); ?>">Home</a></li>
                        <li class="breadcrumb-item active">Kelola Poli</li>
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
                <!-- Form Input untuk tambah atau edit Poli -->
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><?= isset($poli) ? 'Edit Poli' : 'Form Tambah Poli' ?></h3>
                        </div>
                        <div class="card-body">
                            <form action="<?= isset($poli) ? base_url('/admin/dashboard/update-poli/' . $poli['id']) : base_url('/admin/dashboard/tambah-poli') ?>" method="POST">
                                <div class="mb-3">
                                    <label for="nama_poli" class="form-label">Nama Poli</label>
                                    <input type="text" class="form-control" id="nama_poli" name="nama_poli" value="<?= isset($poli) ? $poli['nama_poli'] : '' ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="keterangan" class="form-label">Keterangan</label>
                                    <input type="text" class="form-control" id="keterangan" name="keterangan" value="<?= isset($poli) ? $poli['keterangan'] : '' ?>" required>
                                </div>

                                <?php if (isset($poli)): ?>
                                    <!-- Tombol untuk update dan batal -->
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                    <a href="<?= base_url('/admin/dashboard/kelola-poli') ?>" class="btn btn-secondary">Batal</a>
                                <?php else: ?>
                                    <!-- Tombol untuk tambah poli -->
                                    <button type="submit" class="btn btn-primary">Tambah</button>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Tabel Daftar Poli -->
                <div class="col-12 mt-4">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Daftar Poli</h3>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th style="width: 10px">No</th>
                                        <th style="text-align: center;">Nama Poli</th>
                                        <th style="text-align: center;">Keterangan</th>
                                        <th style="text-align: center;">Kelola</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($polis as $poli): ?>
                                        <tr>
                                            <td style="text-align: center;"><?= $no++ ?>.</td>
                                            <td><?= $poli['nama_poli'] ?></td>
                                            <td><?= $poli['keterangan'] ?></td>
                                            <td style="text-align: center;">
                                                <a href="<?= base_url(' /admin/dashboard/edit-poli/' . $poli['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                                                <a href="<?= base_url('/admin/dashboard/hapus-poli/' . $poli['id']) ?>" class="btn btn-danger btn-sm">Hapus</a>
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