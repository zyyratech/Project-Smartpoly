<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>


<!-- Isi Konten Kelola Pasien -->

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Kelola Pasien</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url('/admin/dashboard'); ?>">Home</a></li>
                        <li class="breadcrumb-item active">Kelola Pasien</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <section class="content">
        <div class="container-fluid">
            <!-- Form Tambah Pasien -->
            <!-- Form Tambah/Edit Pasien -->
            <?php $isEdit = isset($editPasien); ?>
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><?= $isEdit ? 'Form Edit Pasien' : 'Form Tambah Pasien' ?></h3>
                </div>
                <div class="card-body">
                    <form action="<?= $isEdit ? base_url('admin/dashboard/kelola-pasien/update/' . $editPasien['id']) : base_url('admin/dashboard/kelola-pasien/tambah/') ?>" method="post">
                        <?= csrf_field() ?>
                        <?php if ($isEdit): ?>
                            <input type="hidden" name="id" value="<?= $editPasien['id'] ?>">
                            <input type="hidden" name="user_id" value="<?= $editPasien['user_id'] ?>">
                        <?php endif; ?>

                        <div class="form-group">
                            <label for="nama_pasien">Nama Pasien</label>
                            <input type="text" name="nama" class="form-control" id="nama_pasien" value="<?= $isEdit ? $editPasien['nama'] : '' ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <input type="text" name="alamat" class="form-control" id="alamat" value="<?= $isEdit ? $editPasien['alamat'] : '' ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="no_ktp">No. KTP</label>
                            <input type="number" name="no_ktp" class="form-control" id="no_ktp" value="<?= $isEdit ? $editPasien['no_ktp'] : '' ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="no_telepon">No. Telepon</label>
                            <input type="number" name="no_hp" class="form-control" id="no_telepon" value="<?= $isEdit ? $editPasien['no_hp'] : '' ?>" required>
                        </div>

                        <?php if ($isEdit): ?>
                            <div class="form-group">
                                <label for="no_rekam_medis">No. Rekam Medis</label>
                                <input type="text" name="no_rm" class="form-control" id="no_rm" value="<?= $editPasien['no_rm'] ?>" readonly>
                            </div>
                        <?php endif; ?>

                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" name="username" class="form-control" id="username" value="<?= $isEdit ? $editPasien['username'] : '' ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" name="password" class="form-control" id="password" <?= $isEdit ? '' : 'required' ?>>
                            <?php if ($isEdit): ?>
                                <small class="text-muted">Kosongkan jika tidak ingin mengubah password.</small>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Simpan Perubahan' : 'Tambah Pasien' ?></button>
                        <?php if ($isEdit): ?>
                            <a href="<?= base_url('admin/dashboard/kelola-pasien') ?>" class="btn btn-secondary">Batal</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>


            <!-- Tabel Daftar Pasien -->
            <div class="card mt-4">
                <div class="card-header">
                    <h3 class="card-title">Daftar Pasien</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th style="text-align: center;">No</th>
                                <th style="text-align: center;">Nama Pasien</th>
                                <th style="text-align: center;">Alamat</th>
                                <th style="text-align: center;">No. KTP</th>
                                <th style="text-align: center;">No. Telepon</th>
                                <th style="text-align: center;">No. Rekam Medis</th>
                                <th style="text-align: center;">Kelola</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($pasien)) : ?>
                                <?php foreach ($pasien as $index => $row) : ?>
                                    <tr>
                                        <td style="text-align: center;"><?= $index + 1 ?></td>
                                        <td><?= esc($row['nama']) ?></td>
                                        <td><?= esc($row['alamat']) ?></td>
                                        <td><?= esc($row['no_ktp']) ?></td>
                                        <td><?= esc($row['no_hp']) ?></td>
                                        <td><?= esc($row['no_rm']) ?></td>
                                        <td style="text-align: center;">
                                            <a href="<?= base_url('admin/dashboard/kelola-pasien/edit/' . $row['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <a href="<?= base_url('admin/dashboard/kelola-pasien/hapus/' . $row['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="7" class="text-center">Data pasien tidak tersedia</td>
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