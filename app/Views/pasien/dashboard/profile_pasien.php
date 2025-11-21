<?= $this->extend('pasien/layout') ?>
<?= $this->section('content') ?>


<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Profile Pasien</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('/pasien/dashboard'); ?>">Home</a></li>
                        <li class="breadcrumb-item active">Profile</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">Profile Anda</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 30%; ">No. Rekam Medis</th>
                            <td style="text-align: center; "><?= $profilePasien['no_rm'] ?></td>
                        </tr>
                        <tr>
                            <th style="width: 30%;">Nama</th>
                            <td style="text-align: center; "><?= $profilePasien['nama'] ?></td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td style="text-align: center; "><?= $profilePasien['alamat'] ?></td>
                        </tr>
                        <tr>
                            <th>Nomor KTP</th>
                            <td style="text-align: center; "><?= $profilePasien['no_ktp'] ?></td>
                        <tr>
                            <th>Telepon</th>
                            <td style="text-align: center; "><?= $profilePasien['no_hp'] ?></td>
                        </tr>
                    </table>
                    <button class="btn btn-primary mt-3" data-toggle="modal" data-target="#editProfileModal">Edit Profile</button>
                </div>
            </div>
        </div>
    </section>


    <!-- Modal Pop-up -->
    <div class="modal fade" id="editProfileModal" tabindex="-1" role="dialog" aria-labelledby="editProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="editProfileModalLabel">Edit Profile</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="<?= base_url('/pasien/dashboard/update-profile-pasien'); ?>" method="post">

                        <!-- Hidden ID -->
                        <input type="hidden" name="id" value="<?= $profilePasien['id']; ?>">

                        <div class="form-group">
                            <label for="noRekamMedis">No. Rekam Medis</label>
                            <input type="text" class="form-control" id="noRekamMedis" value="<?= $profilePasien['no_rm'] ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label for="nama">Nama</label>
                            <input type="text" class="form-control" name="nama_pasien" id="nama_pasien" value="<?= $profilePasien['nama'] ?>">
                        </div>
                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <input type="text" class="form-control" name="alamat_pasien" id="alamat_pasien" value="<?= $profilePasien['alamat'] ?>">
                        </div>
                        <div class="form-group">
                            <label for="noKTP">Nomor KTP</label>
                            <input type="text" class="form-control" name="ktp_pasien" id="ktp_pasien" value="<?= $profilePasien['no_ktp'] ?>">
                        </div>
                        <div class="form-group">
                            <label for="telepon">Telepon</label>
                            <input type="text" class="form-control" name="telepon_pasien" id="telepon_pasien" value="<?= $profilePasien['no_hp'] ?>">
                        </div>
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" class="form-control" name="username" id="username" value="<?= $profilePasien['username'] ?>">
                        </div>
                        <div class="form-group">
                            <label for="password">Password (Biarkan kosong jika tidak ingin diubah)</label>
                            <input type="password" class="form-control" name="password" id="password" placeholder="Masukkan password baru">
                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success"><i class="fas fa-check"></i> Simpan</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times"></i> Batal</button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
    <!-- /.Modal -->

    <!-- /.content -->
</div>


<?= $this->endSection() ?>