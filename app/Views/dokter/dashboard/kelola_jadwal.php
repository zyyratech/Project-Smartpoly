    <?= $this->extend('dokter/layout') ?>
    <?= $this->section('content') ?>

    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Jadwal Periksa</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="<?php echo base_url('/dokter/dashboard'); ?>">Home</a></li>
                            <li class="breadcrumb-item active">Jadwal Periksa</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Daftar Jadwal Periksa</h3>
                        <button type="button" class="btn btn-primary float-right" data-toggle="modal" data-target="#tambahJadwalModal">
                            <i class="fas fa-plus"></i> Tambah Jadwal
                        </button>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th style="text-align: center;">No</th>
                                    <th style="text-align: center;">Nama Dokter</th>
                                    <th style="text-align: center;">Poli</th>
                                    <th style="text-align: center;">Hari</th>
                                    <th style="text-align: center;">Jam Mulai</th>
                                    <th style="text-align: center;">Jam Selesai</th>
                                    <th style="text-align: center;">Status</th>
                                    <th style="text-align: center;">Kelola</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($jadwal)) : ?>
                                    <?php $no = 1; ?>
                                    <?php foreach ($jadwal as $item) : ?>
                                        <tr>
                                            <td style="text-align: center;"><?= $no++; ?></td>
                                            <td><?= esc($item['nama_dokter']); ?></td>
                                            <td><?= esc($item['nama_poli']); ?></td>
                                            <td><?= esc($item['hari']); ?></td>
                                            <td><?= date('H:i', strtotime($item['jam_mulai'])); ?></td>
                                            <td><?= date('H:i', strtotime($item['jam_selesai'])); ?></td>
                                            <td style="text-align: center;">
                                                <span class="badge <?= $item['status'] == 'aktif' ? 'badge-success' : 'badge-secondary'; ?>">
                                                    <?= ucfirst($item['status']); ?>
                                                </span>
                                            </td>
                                            <td style="text-align: center;">
                                                <button type="button" class="btn btn-sm btn-primary edit-jadwal-btn"
                                                    data-id="<?= $item['id']; ?>"
                                                    data-hari="<?= $item['hari']; ?>"
                                                    data-jammulai="<?= date('H:i', strtotime($item['jam_mulai'])); ?>"
                                                    data-jamselesai="<?= date('H:i', strtotime($item['jam_selesai'])); ?>"
                                                    data-status="<?= $item['status']; ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <!-- <a href="<?= base_url('/dokter/dashboard/hapus-jadwal/' . $item['id']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?');">
                                                    <i class="fas fa-trash"></i>
                                                </a> -->
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="8" style="text-align: center;">Data jadwal periksa tidak ditemukan.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Modal Tambah Jadwal -->
    <div class="modal fade" id="tambahJadwalModal" tabindex="-1" role="dialog" aria-labelledby="tambahJadwalModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title" id="tambahJadwalModalLabel">Tambah Jadwal</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?= base_url('/dokter/dashboard/tambah-jadwal'); ?>" method="post">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="hari">Hari</label>
                            <select name="hari" id="hari" class="form-control" required>
                                <option value="">Pilih Hari</option>
                                <option value="Senin">Senin</option>
                                <option value="Selasa">Selasa</option>
                                <option value="Rabu">Rabu</option>
                                <option value="Kamis">Kamis</option>
                                <option value="Jumat">Jumat</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="jam_mulai">Jam Mulai</label>
                            <input type="time" name="jam_mulai" id="jam_mulai" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="jam_selesai">Jam Selesai</label>
                            <input type="time" name="jam_selesai" id="jam_selesai" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="">Pilih Status</option>
                                <option value="aktif">Aktif</option>
                                <option value="tidak aktif">Tidak Aktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success"><i class="fas fa-check"></i> Tambah</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times"></i> Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Jadwal -->
    <div class="modal fade" id="editJadwalModal" tabindex="-1" role="dialog" aria-labelledby="editJadwalModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title" id="editJadwalModalLabel">Edit Jadwal</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?= base_url('/dokter/dashboard/edit-jadwal'); ?>" method="post">
                    <div class="modal-body">
                        <input type="hidden" name="jadwal_id" id="edit_jadwal_id">
                        <div class="form-group">
                            <label for="edit_hari">Hari</label>
                            <select name="hari" id="edit_hari" class="form-control" required>
                                <option value="">Pilih Hari</option>
                                <option value="Senin">Senin</option>
                                <option value="Selasa">Selasa</option>
                                <option value="Rabu">Rabu</option>
                                <option value="Kamis">Kamis</option>
                                <option value="Jumat">Jumat</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="edit_jam_mulai">Jam Mulai</label>
                            <input type="time" name="jam_mulai" id="edit_jam_mulai" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_jam_selesai">Jam Selesai</label>
                            <input type="time" name="jam_selesai" id="edit_jam_selesai" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_status">Status</label>
                            <select name="status" id="edit_status" class="form-control" required>
                                <option value="">Pilih Status</option>
                                <option value="aktif">Aktif</option>
                                <option value="tidak aktif">Tidak Aktif</option>
                            </select>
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

    <!-- Script -->
    <?= $this->section('scripts') ?>
    <script>
        $(document).ready(function() {
            // Debug: memastikan script berjalan
            console.log('Script loaded');

            $('.edit-jadwal-btn').on('click', function(e) {
                // Debug: memastikan event click terdeteksi
                console.log('Edit button clicked');

                e.preventDefault();

                // Ambil data dari tombol
                var id = $(this).data('id');
                var hari = $(this).data('hari');
                var jamMulai = $(this).data('jammulai');
                var jamSelesai = $(this).data('jamselesai');
                var status = $(this).data('status');

                // Debug: memastikan data terambil
                console.log('ID:', id);
                console.log('Hari:', hari);
                console.log('Jam Mulai:', jamMulai);
                console.log('Jam Selesai:', jamSelesai);
                console.log('Status:', status);

                // Set nilai ke form
                $('#edit_jadwal_id').val(id);
                $('#edit_hari').val(hari);
                $('#edit_jam_mulai').val(jamMulai);
                $('#edit_jam_selesai').val(jamSelesai);
                $('#edit_status').val(status);

                // Tampilkan modal
                $('#editJadwalModal').modal('show');
            });
        });


        $(document).ready(function() {
            // Function to validate hari selection
            function validateHari(hariSelect, jadwalId = null) {
                const hari = $(hariSelect).val();
                const submitBtn = $(hariSelect).closest('form').find('button[type="submit"]');
                const errorDiv = $('<div class="invalid-feedback">').insertAfter(hariSelect);

                if (!hari) {
                    submitBtn.prop('disabled', false);
                    errorDiv.hide();
                    return;
                }

                $.ajax({
                    url: '<?= base_url('/dokter/dashboard/check-hari') ?>',
                    type: 'POST',
                    data: {
                        hari: hari,
                        jadwal_id: jadwalId
                    },
                    success: function(response) {
                        if (response.exists) {
                            $(hariSelect).addClass('is-invalid');
                            errorDiv.text('Hari yang dipilih sudah memiliki jadwal!').show();
                            submitBtn.prop('disabled', true)
                                .css('opacity', '0.65');
                        } else {
                            $(hariSelect).removeClass('is-invalid');
                            errorDiv.hide();
                            submitBtn.prop('disabled', false)
                                .css('opacity', '1');
                        }
                    },
                    error: function() {
                        console.error('Error checking schedule');
                    }
                });
            }

            // Validate on hari selection change for tambah jadwal
            $('#hari').on('change', function() {
                validateHari(this);
            });

            // Validate on hari selection change for edit jadwal
            $('#edit_hari').on('change', function() {
                validateHari(this, $('#edit_jadwal_id').val());
            });

            // Add validation when edit modal opens
            $('.edit-jadwal-btn').on('click', function() {
                const jadwalId = $(this).data('id');
                setTimeout(() => {
                    validateHari($('#edit_hari'), jadwalId);
                }, 500);
            });
        });
    </script>
    <?= $this->endSection() ?>

    <?= $this->endSection() ?>