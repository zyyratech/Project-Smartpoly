<?= $this->extend('dokter/layout') ?>
<?= $this->section('content') ?>

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Profile</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('/dokter/dashboard'); ?>">Home</a></li>
                        <li class="breadcrumb-item active">Profile</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">Profile Anda</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Nama Dokter</th>
                            <td style="text-align: center; "><?= $profile['nama'] ?></td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td style="text-align: center; "><?= $profile['alamat'] ?></td>
                        </tr>
                        <tr>
                            <th>Telepon</th>
                            <td style="text-align: center; "><?= $profile['no_hp'] ?></td>
                        </tr>
                        <tr>
                            <th>Poli</th>
                            <td style="text-align: center;"><?= $profile['nama_poli'] ?></td>
                        </tr>

                    </table>
                    <button class="btn btn-primary mt-3" onclick="showEditModal()">Edit Profile</button>
                </div>
            </div>
        </div>
    </section>
</div>


<!-- Modal Edit Data Dokter -->
<div class="modal fade" id="editDokterModal" tabindex="-1" role="dialog" aria-labelledby="editDokterModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white" id="editDokterModalLabel">Edit Data Dokter</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('/dokter/dashboard/update-profile'); ?>" method="post">
                <div class="modal-body">
                    <!-- Hidden ID -->
                    <input type="hidden" name="id" value="<?= $profile['id']; ?>">

                    <div class="form-group">
                        <label for="nama_dokter">Nama Dokter</label>
                        <input type="text" name="nama_dokter" id="nama_dokter" class="form-control" value="<?= $profile['nama']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="alamat_dokter">Alamat Dokter</label>
                        <input type="text" name="alamat_dokter" id="alamat_dokter" class="form-control" value="<?= $profile['alamat']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="telepon_dokter">Telepon Dokter</label>
                        <input type="text" name="telepon_dokter" id="telepon_dokter" class="form-control" value="<?= $profile['no_hp']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="id_poli">Poli</label>
                        <select name="id_poli" id="id_poli" class="form-control" required>
                            <?php foreach ($poli as $poli) : ?>
                                <option value="<?= $poli['id']; ?>" <?= ($poli['id'] == $profile['id_poli']) ? 'selected' : ''; ?>>
                                    <?= $poli['nama_poli']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" name="username" id="username" class="form-control" value="<?= $profile['username']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password (Biarkan kosong jika tidak ingin diubah)</label>
                        <input type="password" name="password" id="password" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success"><i class="fas fa-check"></i> Simpan</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times"></i> Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>





<script>
    function showEditModal() {
        const modal = new bootstrap.Modal(document.getElementById('editDokterModal'));
        modal.show();
    }
</script>

<?= $this->endSection() ?>