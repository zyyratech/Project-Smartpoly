<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>


<!-- Isi Konten Kelola Dokter -->

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Kelola Dokter</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('/admin/dashboard'); ?>">Home</a></li>
                        <li class="breadcrumb-item active">Kelola Dokter</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <section class="content">
        <div class="container-fluid">
            <!-- Form Tambah Dokter -->
            <!-- Form Tambah/Edit Dokter -->
            <?php $isEdit = isset($editDokter); ?>
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><?= $isEdit ? 'Form Edit Dokter' : 'Form Tambah Dokter' ?></h3>
                </div>
                <div class="card-body">
                    <form action="<?= $isEdit ? base_url('admin/dashboard/kelola-dokter/update/' . $editDokter['id']) : base_url('admin/dashboard/kelola-dokter/simpan') ?>" method="post">
                        <?= csrf_field() ?>
                        <?php if ($isEdit): ?>
                            <input type="hidden" name="id" value="<?= $editDokter['id'] ?>">
                            <input type="hidden" name="user_id" value="<?= $editDokter['user_id'] ?>">
                        <?php endif; ?>

                        <div class="form-group">
                            <label for="nama">Nama Dokter</label>
                            <input type="text" name="nama" class="form-control" id="nama" value="<?= $isEdit ? $editDokter['nama'] : '' ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <input type="text" name="alamat" class="form-control" id="alamat" value="<?= $isEdit ? $editDokter['alamat'] : '' ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="no_hp">No. HP</label>
                            <input type="text" name="no_hp" class="form-control" id="no_hp" value="<?= $isEdit ? $editDokter['no_hp'] : '' ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="id_poli">Poli</label>
                            <select name="id_poli" id="id_poli" class="form-control" required>
                                <option value="">Pilih Poli</option>
                                <?php foreach ($poli as $p) : ?>
                                    <option value="<?= $p['id'] ?>" <?= $isEdit && $editDokter['id_poli'] == $p['id'] ? 'selected' : '' ?>>
                                        <?= esc($p['nama_poli']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" name="username" class="form-control" id="username" value="<?= $isEdit ? $editDokter['username'] : '' ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" name="password" class="form-control" id="password" <?= $isEdit ? '' : 'required' ?>>
                            <?php if ($isEdit): ?>
                                <small class="text-muted">Kosongkan jika tidak ingin mengubah password.</small>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Simpan Perubahan' : 'Tambah Dokter' ?></button>
                        <?php if ($isEdit): ?>
                            <a href="<?= base_url('admin/dashboard/kelola-dokter') ?>" class="btn btn-secondary">Batal</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <!-- Tabel Daftar Dokter -->
            <div class="card mt-4">
                <div class="card-header">
                    <h3 class="card-title">Daftar Dokter</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th style="text-align: center;">No</th>
                                <th style="text-align: center;">Nama Dokter</th>
                                <th style="text-align: center;">Alamat</th>
                                <th style="text-align: center;">No. HP</th>
                                <th style="text-align: center;">Nama Poli</th>
                                <th style="text-align: center;">Kelola</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($dokter)) : ?>
                                <?php foreach ($dokter as $index => $row) : ?>
                                    <tr>
                                        <td style="text-align: center;"><?= $index + 1 ?></td>
                                        <td><?= esc($row['nama']) ?></td>
                                        <td><?= esc($row['alamat']) ?></td>
                                        <td><?= esc($row['no_hp']) ?></td>
                                        <td><?= esc($row['nama_poli']) ?></td>
                                        <td style="text-align: center;">
                                            <a href="<?= base_url('admin/dashboard/kelola-dokter/edit/' . $row['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <a href="<?= base_url('admin/dashboard/kelola-dokter/hapus/' . $row['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="6" class="text-center">Data dokter tidak tersedia</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
</div>


<?= $this->endSection() ?>